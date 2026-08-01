<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\MpesaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class MpesaPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('services.mpesa.consumer_key', 'test-key');
        config()->set('services.mpesa.consumer_secret', 'test-secret');
        config()->set('services.mpesa.env', 'sandbox');

        Cache::forget('mpesa.access_token');
    }

    private function product(): Product
    {
        return Product::create([
            'name' => 'Nitrile Gloves', 'category' => 'Consumables',
            'description' => 'Box of 100.', 'price_personal' => 1200,
            'price_retailer' => 900, 'price_hospital' => 750,
            'stock' => 50, 'is_active' => 1,
        ]);
    }

    private function orderFor(User $user, array $overrides = []): Order
    {
        return Order::create(array_merge([
            'user_id' => $user->id,
            'order_number' => Order::generateNumber(),
            'status' => 'pending',
            'payment_method' => 'mpesa',
            'total' => 2400,
            'shipping_address' => 'Nairobi',
            'phone' => '0712345678',
        ], $overrides));
    }

    private function fakeDaraja(array $overrides = []): void
    {
        Http::fake(array_merge([
            '*/oauth/v1/generate*' => Http::response(['access_token' => 'tok', 'expires_in' => '3599']),
            '*/mpesa/stkpush/v1/processrequest' => Http::response([
                'MerchantRequestID' => 'mr-1',
                'CheckoutRequestID' => 'ws_CO_123',
                'ResponseCode' => '0',
                'CustomerMessage' => 'Success. Request accepted for processing',
            ]),
        ], $overrides));
    }

    // ── Phone normalisation ──────────────────────────────────────────

    public static function phoneProvider(): array
    {
        return [
            ['0712345678', '254712345678'],
            ['712345678', '254712345678'],
            ['254712345678', '254712345678'],
            ['+254 712 345 678', '254712345678'],
            ['0110000000', '254110000000'],
            ['0712-345-678', '254712345678'],
            ['12345', null],
            ['0812345678', null],   // 8 is not a Kenyan mobile prefix
            ['', null],
            [null, null],
        ];
    }

    #[DataProvider('phoneProvider')]
    public function test_phone_numbers_are_normalised_for_daraja(?string $input, ?string $expected): void
    {
        $this->assertSame($expected, (new MpesaService())->normalisePhone($input));
    }

    // ── Checkout push ────────────────────────────────────────────────

    public function test_checkout_triggers_an_stk_push_and_records_the_request(): void
    {
        $this->fakeDaraja();
        $user = User::factory()->create(['role' => 'personal']);
        $product = $this->product();

        $this->actingAs($user)
            ->withSession(['cart' => [$product->id => [
                'name' => $product->name, 'quantity' => 2, 'price' => 1200,
                'category' => 'Consumables', 'image' => null,
            ]]])
            ->post(route('checkout.store'), [
                'shipping_address' => 'Nairobi',
                'phone' => '0712345678',
                'payment_method' => 'mpesa',
            ])->assertRedirect();

        $order = Order::latest()->first();
        $this->assertSame('pending', $order->payment_status);
        $this->assertSame('ws_CO_123', $order->mpesa_checkout_request_id);
        $this->assertSame('254712345678', $order->mpesa_phone);

        // Daraja rejects decimal amounts.
        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'processrequest')
                && $request['Amount'] === 2400
                && $request['PhoneNumber'] === '254712345678';
        });
    }

    public function test_a_failed_push_still_leaves_a_usable_order(): void
    {
        $this->fakeDaraja([
            '*/mpesa/stkpush/v1/processrequest' => Http::response([
                'errorCode' => '400.002.02', 'errorMessage' => 'Bad Request - Invalid Amount',
            ], 400),
        ]);

        $user = User::factory()->create(['role' => 'personal']);
        $product = $this->product();

        $this->actingAs($user)
            ->withSession(['cart' => [$product->id => [
                'name' => $product->name, 'quantity' => 1, 'price' => 1200,
                'category' => 'Consumables', 'image' => null,
            ]]])
            ->post(route('checkout.store'), [
                'shipping_address' => 'Nairobi', 'phone' => '0712345678', 'payment_method' => 'mpesa',
            ])->assertRedirect();

        $order = Order::latest()->first();
        $this->assertNotNull($order, 'The order must survive a payment failure');
        $this->assertSame('failed', $order->payment_status);
        $this->assertSame(49, $order->items->first()->product->fresh()->stock);
    }

    public function test_an_invalid_phone_number_does_not_reach_daraja(): void
    {
        $this->fakeDaraja();
        $user = User::factory()->create(['role' => 'personal']);
        $product = $this->product();

        $this->actingAs($user)
            ->withSession(['cart' => [$product->id => [
                'name' => $product->name, 'quantity' => 1, 'price' => 1200,
                'category' => 'Consumables', 'image' => null,
            ]]])
            ->post(route('checkout.store'), [
                'shipping_address' => 'Nairobi', 'phone' => '12345', 'payment_method' => 'mpesa',
            ]);

        $this->assertSame('failed', Order::latest()->first()->payment_status);
        Http::assertNotSent(fn ($r) => str_contains($r->url(), 'processrequest'));
    }

    public function test_non_mpesa_orders_never_trigger_a_push(): void
    {
        $this->fakeDaraja();
        $user = User::factory()->create(['role' => 'hospital']);
        $product = $this->product();

        $this->actingAs($user)
            ->withSession(['cart' => [$product->id => [
                'name' => $product->name, 'quantity' => 1, 'price' => 750,
                'category' => 'Consumables', 'image' => null,
            ]]])
            ->post(route('checkout.store'), [
                'shipping_address' => 'Nairobi', 'phone' => '0712345678', 'payment_method' => 'invoice',
            ]);

        $this->assertSame('unpaid', Order::latest()->first()->payment_status);
        Http::assertNothingSent();
    }

    // ── Callback safety ──────────────────────────────────────────────

    public function test_a_forged_callback_cannot_mark_an_order_paid(): void
    {
        // Daraja says the transaction was cancelled, even though the forged
        // callback body claims success. The query must win.
        $this->fakeDaraja([
            '*/mpesa/stkpushquery/v1/query' => Http::response([
                'ResultCode' => '1032', 'ResultDesc' => 'Request cancelled by user',
            ]),
        ]);

        $order = $this->orderFor(User::factory()->create(['role' => 'personal']), [
            'payment_status' => 'pending',
            'mpesa_checkout_request_id' => 'ws_CO_123',
        ]);

        $this->postJson(route('mpesa.callback'), [
            'Body' => ['stkCallback' => [
                'CheckoutRequestID' => 'ws_CO_123',
                'ResultCode' => 0,
                'ResultDesc' => 'The service request is processed successfully.',
                'CallbackMetadata' => ['Item' => [['Name' => 'MpesaReceiptNumber', 'Value' => 'FORGED123']]],
            ]],
        ])->assertOk();

        $order->refresh();
        $this->assertSame('failed', $order->payment_status);
        $this->assertNull($order->mpesa_receipt);
    }

    public function test_a_genuine_callback_settles_the_order(): void
    {
        $this->fakeDaraja([
            '*/mpesa/stkpushquery/v1/query' => Http::response([
                'ResultCode' => '0', 'ResultDesc' => 'The service request is processed successfully.',
            ]),
        ]);

        $order = $this->orderFor(User::factory()->create(['role' => 'personal']), [
            'payment_status' => 'pending',
            'mpesa_checkout_request_id' => 'ws_CO_123',
        ]);

        $this->postJson(route('mpesa.callback'), [
            'Body' => ['stkCallback' => [
                'CheckoutRequestID' => 'ws_CO_123',
                'ResultCode' => 0,
                'CallbackMetadata' => ['Item' => [['Name' => 'MpesaReceiptMumber', 'Value' => 'X'], ['Name' => 'MpesaReceiptNumber', 'Value' => 'SFF1ABC2DE']]],
            ]],
        ])->assertOk();

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('SFF1ABC2DE', $order->mpesa_receipt);
        $this->assertNotNull($order->paid_at);
    }

    public function test_callback_for_an_unknown_id_is_accepted_without_effect(): void
    {
        $this->fakeDaraja();

        $this->postJson(route('mpesa.callback'), [
            'Body' => ['stkCallback' => ['CheckoutRequestID' => 'ws_CO_nope', 'ResultCode' => 0]],
        ])->assertOk()->assertJson(['ResultCode' => 0]);

        Http::assertNotSent(fn ($r) => str_contains($r->url(), 'query'));
    }

    public function test_callback_is_idempotent_for_an_already_paid_order(): void
    {
        $this->fakeDaraja();
        $order = $this->orderFor(User::factory()->create(['role' => 'personal']), [
            'payment_status' => 'paid',
            'mpesa_checkout_request_id' => 'ws_CO_123',
            'mpesa_receipt' => 'ORIGINAL1',
        ]);

        $this->postJson(route('mpesa.callback'), [
            'Body' => ['stkCallback' => ['CheckoutRequestID' => 'ws_CO_123', 'ResultCode' => 0]],
        ])->assertOk();

        $this->assertSame('ORIGINAL1', $order->fresh()->mpesa_receipt);
        Http::assertNotSent(fn ($r) => str_contains($r->url(), 'query'));
    }

    // ── Status polling ───────────────────────────────────────────────

    public function test_owner_can_poll_payment_status_and_it_settles(): void
    {
        $this->fakeDaraja([
            '*/mpesa/stkpushquery/v1/query' => Http::response(['ResultCode' => '0', 'ResultDesc' => 'ok']),
        ]);

        $user = User::factory()->create(['role' => 'personal']);
        $order = $this->orderFor($user, [
            'payment_status' => 'pending', 'mpesa_checkout_request_id' => 'ws_CO_123',
        ]);

        $this->actingAs($user)
            ->getJson(route('orders.payment-status', $order))
            ->assertOk()
            ->assertJson(['payment_status' => 'paid', 'settled' => true]);
    }

    public function test_a_stranger_cannot_poll_someone_elses_payment(): void
    {
        $this->fakeDaraja();
        $order = $this->orderFor(User::factory()->create(['role' => 'personal']), [
            'payment_status' => 'pending', 'mpesa_checkout_request_id' => 'ws_CO_123',
        ]);

        $this->actingAs(User::factory()->create(['role' => 'personal']))
            ->getJson(route('orders.payment-status', $order))
            ->assertForbidden();
    }

    public function test_a_pending_transaction_stays_pending(): void
    {
        $this->fakeDaraja([
            '*/mpesa/stkpushquery/v1/query' => Http::response([
                'errorCode' => '500.001.1001', 'errorMessage' => 'The transaction is being processed',
            ], 500),
        ]);

        $user = User::factory()->create(['role' => 'personal']);
        $order = $this->orderFor($user, [
            'payment_status' => 'pending', 'mpesa_checkout_request_id' => 'ws_CO_123',
        ]);

        $this->actingAs($user)
            ->getJson(route('orders.payment-status', $order))
            ->assertOk()
            ->assertJson(['payment_status' => 'pending', 'settled' => false]);
    }

    // ── Unconfigured fallback ────────────────────────────────────────

    public function test_without_credentials_checkout_still_works_and_calls_nothing(): void
    {
        config()->set('services.mpesa.consumer_key', null);
        config()->set('services.mpesa.consumer_secret', null);
        Http::fake();

        $user = User::factory()->create(['role' => 'personal']);
        $product = $this->product();

        $this->actingAs($user)
            ->withSession(['cart' => [$product->id => [
                'name' => $product->name, 'quantity' => 1, 'price' => 1200,
                'category' => 'Consumables', 'image' => null,
            ]]])
            ->post(route('checkout.store'), [
                'shipping_address' => 'Nairobi', 'phone' => '0712345678', 'payment_method' => 'mpesa',
            ])->assertRedirect();

        $this->assertSame('unpaid', Order::latest()->first()->payment_status);
        Http::assertNothingSent();
    }
}
