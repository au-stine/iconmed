<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Safaricom Daraja — Lipa Na M-Pesa Online (STK Push).
 *
 * Deliberately thin: obtain a token, push a prompt, query a result. Anything
 * that decides what a result *means* for an order lives in the controller.
 *
 * Nothing here logs credentials, the OAuth token, or the STK password.
 */
class MpesaService
{
    private const TOKEN_CACHE_KEY = 'mpesa.access_token';

    public function __construct(private ?array $config = null)
    {
        $this->config = $config ?? config('services.mpesa');
    }

    /**
     * Whether real credentials are present. Everything else no-ops without
     * this, so the app stays usable before Daraja is set up.
     */
    public function isConfigured(): bool
    {
        return filled($this->config['consumer_key'] ?? null)
            && filled($this->config['consumer_secret'] ?? null);
    }

    public function baseUrl(): string
    {
        return ($this->config['env'] ?? 'sandbox') === 'production'
            ? 'https://api.safaricom.co.ke'
            : 'https://sandbox.safaricom.co.ke';
    }

    /**
     * Normalise any Kenyan mobile format to Daraja's 2547XXXXXXXX / 2541XXXXXXXX.
     *
     * Accepts 07..., 7..., +2547..., 2547..., and tolerates spaces/dashes.
     * Returns null when the input cannot be a Kenyan mobile number, so the
     * caller can fail fast rather than have Safaricom reject it.
     */
    public function normalisePhone(?string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        if ($digits === '') {
            return null;
        }

        // 0712345678 -> 712345678
        if (str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        // 254712345678 -> 712345678
        if (str_starts_with($digits, '254')) {
            $digits = substr($digits, 3);
        }

        // Kenyan mobile subscriber numbers are 9 digits starting 7 or 1.
        if (! preg_match('/^[71]\d{8}$/', $digits)) {
            return null;
        }

        return '254'.$digits;
    }

    /**
     * OAuth token, cached just under Safaricom's one-hour expiry.
     */
    public function accessToken(): string
    {
        return Cache::remember(self::TOKEN_CACHE_KEY, now()->addMinutes(50), function () {
            $response = $this->http()
                ->withBasicAuth($this->config['consumer_key'], $this->config['consumer_secret'])
                ->get($this->baseUrl().'/oauth/v1/generate', ['grant_type' => 'client_credentials']);

            if (! $response->successful() || blank($response->json('access_token'))) {
                Log::error('M-Pesa OAuth failed', ['status' => $response->status()]);
                throw new RuntimeException('Could not authenticate with M-Pesa.');
            }

            return $response->json('access_token');
        });
    }

    /**
     * Trigger the payment prompt on the customer's handset.
     *
     * @return array{checkout_request_id:string, merchant_request_id:string, customer_message:string}
     */
    public function stkPush(Order $order, string $phone): array
    {
        $timestamp = now()->format('YmdHis');
        $shortcode = $this->config['shortcode'];

        $payload = [
            'BusinessShortCode' => $shortcode,
            'Password'          => base64_encode($shortcode.$this->config['passkey'].$timestamp),
            'Timestamp'         => $timestamp,
            'TransactionType'   => 'CustomerPayBillOnline',
            // Daraja rejects decimals; KES is charged in whole shillings.
            'Amount'            => (int) ceil((float) $order->total),
            'PartyA'            => $phone,
            'PartyB'            => $shortcode,
            'PhoneNumber'       => $phone,
            'CallBackURL'       => $this->config['callback_url'] ?: url('/mpesa/callback'),
            'AccountReference'  => substr($order->order_number, 0, 12),
            'TransactionDesc'   => 'Payment for '.$order->order_number,
        ];

        $response = $this->http()
            ->withToken($this->accessToken())
            ->post($this->baseUrl().'/mpesa/stkpush/v1/processrequest', $payload);

        // ResponseCode "0" means the prompt was accepted for delivery — not
        // that the customer has paid. That only arrives via callback or query.
        if (! $response->successful() || $response->json('ResponseCode') !== '0') {
            $message = $response->json('errorMessage')
                ?? $response->json('ResponseDescription')
                ?? 'M-Pesa did not accept the payment request.';

            Log::warning('M-Pesa STK push rejected', [
                'order'  => $order->order_number,
                'status' => $response->status(),
                'code'   => $response->json('errorCode'),
            ]);

            throw new RuntimeException($message);
        }

        return [
            'checkout_request_id' => $response->json('CheckoutRequestID'),
            'merchant_request_id' => $response->json('MerchantRequestID'),
            'customer_message'    => $response->json('CustomerMessage') ?? 'Check your phone to authorise payment.',
        ];
    }

    /**
     * Authoritative status for a push.
     *
     * This is what makes the callback safe to accept: the callback endpoint is
     * unauthenticated and unsigned by Safaricom, so rather than trusting its
     * body we re-ask Daraja what actually happened.
     *
     * @return array{status:'paid'|'failed'|'pending', code:?string, description:?string}
     */
    public function queryStatus(string $checkoutRequestId): array
    {
        $timestamp = now()->format('YmdHis');
        $shortcode = $this->config['shortcode'];

        $response = $this->http()
            ->withToken($this->accessToken())
            ->post($this->baseUrl().'/mpesa/stkpushquery/v1/query', [
                'BusinessShortCode' => $shortcode,
                'Password'          => base64_encode($shortcode.$this->config['passkey'].$timestamp),
                'Timestamp'         => $timestamp,
                'CheckoutRequestID' => $checkoutRequestId,
            ]);

        $code = $response->json('ResultCode');
        $description = $response->json('ResultDesc');

        // 500.001.1001 = "transaction is being processed" — still in flight.
        if (! $response->successful() && $response->json('errorCode') !== '500.001.1001') {
            return ['status' => 'pending', 'code' => $response->json('errorCode'), 'description' => $description];
        }

        return match ((string) $code) {
            '0'     => ['status' => 'paid', 'code' => '0', 'description' => $description],
            ''      => ['status' => 'pending', 'code' => null, 'description' => $description],
            default => ['status' => 'failed', 'code' => (string) $code, 'description' => $description],
        };
    }

    private function http(): PendingRequest
    {
        return Http::timeout($this->config['timeout'] ?? 30)
            ->acceptJson()
            ->asJson();
    }
}
