<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\MpesaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    /**
     * Show the checkout form for whatever is in the session cart.
     */
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your procurement cart is empty.');
        }

        $subtotal = collect($cart)->sum(fn ($item) => ($item['price'] ?? 0) * ($item['quantity'] ?? 1));

        return view('checkout.index', compact('cart', 'subtotal'));
    }

    /**
     * Persist the session cart as a real order.
     *
     * Runs in a transaction with the product rows locked, so two concurrent
     * checkouts cannot both pass the stock check and drive stock negative.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'shipping_address' => ['required', 'string', 'max:1000'],
            'phone'            => ['required', 'string', 'max:255'],
            'payment_method'   => ['required', 'in:mpesa,bank_transfer,invoice,cash'],
            'notes'            => ['nullable', 'string', 'max:2000'],
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your procurement cart is empty.');
        }

        $order = DB::transaction(function () use ($cart, $validated) {
            $products = Product::whereIn('id', array_keys($cart))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Re-check availability now the rows are locked. A cart can sit in
            // the session for a long time; stock may have moved underneath it.
            foreach ($cart as $id => $item) {
                $product = $products->get($id);

                if (! $product) {
                    throw ValidationException::withMessages([
                        'cart' => "\"{$item['name']}\" is no longer available.",
                    ]);
                }

                if ($product->stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'cart' => "Only {$product->stock} of \"{$product->name}\" remain in stock.",
                    ]);
                }
            }

            $total = collect($cart)->sum(fn ($item) => ($item['price'] ?? 0) * ($item['quantity'] ?? 1));

            $order = Order::create([
                'user_id'          => auth()->id(),
                'order_number'     => Order::generateNumber(),
                'status'           => 'pending',
                'payment_method'   => $validated['payment_method'],
                'total'            => $total,
                'shipping_address' => $validated['shipping_address'],
                'phone'            => $validated['phone'],
                'notes'            => $validated['notes'] ?? null,
            ]);

            foreach ($cart as $id => $item) {
                $order->items()->create([
                    'product_id' => $id,
                    'quantity'   => $item['quantity'],
                    'price'      => $item['price'],
                ]);

                $products->get($id)->decrement('stock', $item['quantity']);
            }

            return $order;
        });

        session()->forget('cart');
        session()->save();

        $message = 'Order placed. Documents unlock once an administrator approves it.';

        if ($order->usesMpesa()) {
            $message = $this->requestMpesaPayment($order) ?? $message;
        }

        return redirect()->route('orders.show', $order)->with('success', $message);
    }

    /**
     * Fire the STK prompt for an M-Pesa order.
     *
     * Never fatal: the order is already placed and valid, so a failed or
     * unconfigured push leaves it payable by other means rather than losing
     * the sale. Returns a message for the user, or null to use the default.
     */
    private function requestMpesaPayment(Order $order): ?string
    {
        $mpesa = app(MpesaService::class);

        if (! $mpesa->isConfigured()) {
            return 'Order placed. M-Pesa is not yet configured, so pay using the details on your invoice.';
        }

        $phone = $mpesa->normalisePhone($order->phone);

        if (! $phone) {
            $order->markPaymentFailed('The phone number on this order is not a valid Kenyan mobile number.');

            return 'Order placed, but the phone number given is not a valid M-Pesa number, so no prompt was sent.';
        }

        try {
            $push = $mpesa->stkPush($order, $phone);

            $order->forceFill([
                'payment_status'            => 'pending',
                'mpesa_checkout_request_id' => $push['checkout_request_id'],
                'mpesa_merchant_request_id' => $push['merchant_request_id'],
                'mpesa_phone'               => $phone,
            ])->save();

            return $push['customer_message'];
        } catch (\RuntimeException $e) {
            $order->markPaymentFailed($e->getMessage());

            Log::warning('M-Pesa push failed at checkout', [
                'order' => $order->order_number,
                'error' => $e->getMessage(),
            ]);

            return 'Order placed, but the M-Pesa prompt could not be sent. You can still pay using the details on your invoice.';
        }
    }
}
