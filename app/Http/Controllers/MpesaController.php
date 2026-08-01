<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MpesaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class MpesaController extends Controller
{
    public function __construct(private MpesaService $mpesa)
    {
    }

    /**
     * Safaricom's asynchronous result callback.
     *
     * Unauthenticated by necessity — Safaricom calls it — and Daraja does not
     * sign its callbacks, so the body cannot be trusted on its own. We use it
     * only as a nudge: look up the order by CheckoutRequestID and then ask
     * Daraja directly what happened. A forged POST therefore cannot mark an
     * order paid.
     *
     * Always answers 200, because Safaricom retries anything else.
     */
    public function callback(Request $request)
    {
        $checkoutRequestId = data_get($request->all(), 'Body.stkCallback.CheckoutRequestID');

        if (blank($checkoutRequestId)) {
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
        }

        $order = Order::where('mpesa_checkout_request_id', $checkoutRequestId)->first();

        // Unknown ID: nothing to do, and we deliberately do not say so.
        if (! $order || $order->payment_status === 'paid') {
            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
        }

        // The receipt number only ever appears in the callback body, never in
        // the query response — so take it from here, but let the query decide
        // whether the order is actually paid.
        $receipt = collect(data_get($request->all(), 'Body.stkCallback.CallbackMetadata.Item', []))
            ->firstWhere('Name', 'MpesaReceiptNumber')['Value'] ?? null;

        try {
            $this->settle($order, $receipt);
        } catch (RuntimeException $e) {
            Log::warning('M-Pesa callback verification failed', [
                'order' => $order->order_number,
                'error' => $e->getMessage(),
            ]);
        }

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }

    /**
     * Poll endpoint for the browser. Also the primary status mechanism while
     * no public callback URL is configured.
     */
    public function status(Order $order)
    {
        Gate::authorize('view', $order);

        if ($order->payment_status === 'pending' && filled($order->mpesa_checkout_request_id)) {
            try {
                $this->settle($order);
            } catch (RuntimeException $e) {
                // Still in flight, or Daraja unreachable. Leave it pending.
            }
        }

        return response()->json([
            'payment_status' => $order->payment_status,
            'receipt'        => $order->mpesa_receipt,
            'reason'         => $order->payment_failure_reason,
            'settled'        => in_array($order->payment_status, ['paid', 'failed'], true),
        ]);
    }

    /**
     * Ask Daraja for the authoritative outcome and record it.
     */
    private function settle(Order $order, ?string $receipt = null): void
    {
        if (! $this->mpesa->isConfigured()) {
            return;
        }

        $result = $this->mpesa->queryStatus($order->mpesa_checkout_request_id);

        if ($result['status'] === 'paid') {
            $order->markPaid($receipt);
        } elseif ($result['status'] === 'failed') {
            $order->markPaymentFailed($result['description'] ?: 'Payment was not completed.');
        }
    }
}
