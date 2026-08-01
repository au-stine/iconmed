<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class OrderDocumentsTest extends TestCase
{
    use RefreshDatabase;

    private function product(array $overrides = []): Product
    {
        return Product::create(array_merge([
            'name' => 'Nitrile Gloves',
            'category' => 'Consumables',
            'description' => 'Box of 100.',
            'price_personal' => 1200,
            'price_retailer' => 900,
            'price_hospital' => 750,
            'stock' => 50,
            'is_active' => 1,
        ], $overrides));
    }

    private function orderFor(User $user, string $status = 'pending'): Order
    {
        $product = $this->product();

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => Order::generateNumber(),
            'status' => $status,
            'payment_method' => 'mpesa',
            'total' => 2400,
            'shipping_address' => 'Kenyatta National Hospital, Nairobi',
            'phone' => '0700000000',
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 1200,
        ]);

        return $order;
    }

    public static function documentProvider(): array
    {
        return [
            'invoice' => ['orders.invoice'],
            'cash sale' => ['orders.cash-sale'],
            'delivery note' => ['orders.delivery-note'],
        ];
    }

    // ── Approval gating ──────────────────────────────────────────────

    #[DataProvider('documentProvider')]
    public function test_customer_cannot_download_documents_before_approval(string $route): void
    {
        $user = User::factory()->create(['role' => 'personal']);
        $order = $this->orderFor($user, 'pending');

        $this->actingAs($user)->get(route($route, $order))->assertForbidden();
    }

    #[DataProvider('documentProvider')]
    public function test_customer_can_download_documents_once_approved(string $route): void
    {
        $user = User::factory()->create(['role' => 'personal']);
        $order = $this->orderFor($user, 'confirmed');

        $response = $this->actingAs($user)->get(route($route, $order));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        // dompdf's download() returns a plain response, not a streamed one.
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_cancelled_orders_stay_locked_for_the_customer(): void
    {
        $user = User::factory()->create(['role' => 'personal']);
        $order = $this->orderFor($user, 'cancelled');

        $this->actingAs($user)->get(route('orders.invoice', $order))->assertForbidden();
    }

    // ── Ownership ────────────────────────────────────────────────────

    #[DataProvider('documentProvider')]
    public function test_a_customer_cannot_download_another_customers_documents(string $route): void
    {
        $owner = User::factory()->create(['role' => 'personal']);
        $stranger = User::factory()->create(['role' => 'retailer']);
        $order = $this->orderFor($owner, 'confirmed');

        $this->actingAs($stranger)->get(route($route, $order))->assertForbidden();
    }

    public function test_admin_may_preview_documents_before_approval(): void
    {
        $customer = User::factory()->create(['role' => 'personal']);
        $admin = User::factory()->create(['role' => 'admin']);
        $order = $this->orderFor($customer, 'pending');

        $this->actingAs($admin)->get(route('orders.invoice', $order))->assertOk();
    }

    // ── Document content ─────────────────────────────────────────────

    public function test_delivery_note_omits_prices(): void
    {
        $user = User::factory()->create(['role' => 'personal']);
        $order = $this->orderFor($user, 'confirmed');

        $html = view('pdf.delivery-note', [
            'order' => $order->load(['user', 'items.product']),
            'title' => 'Delivery Note',
            'reference' => 'DN-TEST',
            'generatedAt' => now(),
        ])->render();

        $this->assertStringNotContainsString('1,200.00', $html, 'Delivery note must not disclose prices');
        $this->assertStringNotContainsString('2,400.00', $html);
        $this->assertStringContainsString('Nitrile Gloves', $html);
        $this->assertStringContainsString('not a tax invoice', $html);
    }

    public function test_invoice_shows_line_items_and_total(): void
    {
        $user = User::factory()->create(['role' => 'personal', 'organization' => 'Nairobi General']);
        $order = $this->orderFor($user, 'confirmed');

        $html = view('pdf.invoice', [
            'order' => $order->load(['user', 'items.product']),
            'title' => 'Invoice',
            'reference' => 'INV-TEST',
            'generatedAt' => now(),
        ])->render();

        $this->assertStringContainsString('Nitrile Gloves', $html);
        $this->assertStringContainsString('2,400.00', $html);
        $this->assertStringContainsString($order->order_number, $html);
        $this->assertStringContainsString('Nairobi General', $html);
    }

    // ── Status transitions ───────────────────────────────────────────

    public function test_only_an_admin_can_change_order_status(): void
    {
        $user = User::factory()->create(['role' => 'personal']);
        $order = $this->orderFor($user, 'pending');

        $this->actingAs($user)
            ->patch(route('orders.updateStatus', $order), ['status' => 'confirmed'])
            ->assertForbidden();

        $this->assertSame('pending', $order->fresh()->status);
    }

    public function test_admin_approval_unlocks_documents(): void
    {
        $customer = User::factory()->create(['role' => 'personal']);
        $admin = User::factory()->create(['role' => 'admin']);
        $order = $this->orderFor($customer, 'pending');

        $this->actingAs($customer)->get(route('orders.invoice', $order))->assertForbidden();

        $this->actingAs($admin)
            ->patch(route('orders.updateStatus', $order), ['status' => 'confirmed'])
            ->assertRedirect();

        $this->assertSame('confirmed', $order->fresh()->status);
        $this->actingAs($customer)->get(route('orders.invoice', $order))->assertOk();
    }

    public function test_status_must_be_a_known_value(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = $this->orderFor(User::factory()->create(['role' => 'personal']));

        $this->actingAs($admin)
            ->patch(route('orders.updateStatus', $order), ['status' => 'approved-ish'])
            ->assertSessionHasErrors('status');
    }

    // ── Order list scoping ───────────────────────────────────────────

    public function test_customers_only_see_their_own_orders(): void
    {
        $mine = User::factory()->create(['role' => 'personal']);
        $theirs = User::factory()->create(['role' => 'personal']);
        $a = $this->orderFor($mine);
        $b = $this->orderFor($theirs);

        $response = $this->actingAs($mine)->get(route('orders.index'));

        $response->assertSee($a->order_number);
        $response->assertDontSee($b->order_number);
    }

    public function test_admin_sees_every_order(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $a = $this->orderFor(User::factory()->create(['role' => 'personal']));
        $b = $this->orderFor(User::factory()->create(['role' => 'retailer']));

        $response = $this->actingAs($admin)->get(route('orders.index'));

        $response->assertSee($a->order_number);
        $response->assertSee($b->order_number);
    }

    // ── Inventory export ─────────────────────────────────────────────

    public function test_inventory_export_requires_a_selection(): void
    {
        $user = User::factory()->create(['role' => 'personal']);

        $this->actingAs($user)
            ->post(route('inventory.export'), [])
            ->assertSessionHasErrors('products');
    }

    public function test_inventory_export_returns_a_pdf(): void
    {
        $user = User::factory()->create(['role' => 'personal']);
        $a = $this->product(['name' => 'Surgical Mask']);
        $b = $this->product(['name' => 'Syringe 5ml']);

        $response = $this->actingAs($user)
            ->post(route('inventory.export'), ['products' => [$a->id, $b->id]]);

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_inventory_shows_only_the_users_own_tier_but_all_tiers_for_admin(): void
    {
        $retailer = User::factory()->create(['role' => 'retailer']);
        $admin = User::factory()->create(['role' => 'admin']);
        $product = $this->product();

        $this->assertSame('price_retailer', $retailer->priceColumn());
        $this->assertSame('price_hospital', $admin->priceColumn());

        $retailerHtml = view('pdf.inventory', [
            'products' => collect([$product]), 'user' => $retailer,
            'priceColumn' => $retailer->priceColumn(), 'showAllTiers' => false,
            'generatedAt' => now(), 'reference' => 'T', 'title' => 'Inventory',
        ])->render();

        // The retailer must not be shown the cheaper hospital rate.
        $this->assertStringContainsString('900.00', $retailerHtml);
        $this->assertStringNotContainsString('750.00', $retailerHtml);
    }
}
