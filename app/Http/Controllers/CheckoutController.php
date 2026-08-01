<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order placed. Documents unlock once an administrator approves it.');
    }
}
