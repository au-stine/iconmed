<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Payment state is tracked separately from fulfilment `status`:
            // an order can be paid but not yet shipped, or approved but unpaid
            // (bank transfer, pay-later invoice).
            $table->enum('payment_status', ['unpaid', 'pending', 'paid', 'failed'])
                ->default('unpaid')
                ->after('payment_method');

            // Daraja correlation IDs. checkout_request_id is what the callback
            // and the status query both key on, so it is indexed.
            $table->string('mpesa_checkout_request_id')->nullable()->after('payment_status');
            $table->string('mpesa_merchant_request_id')->nullable()->after('mpesa_checkout_request_id');
            $table->string('mpesa_receipt')->nullable()->after('mpesa_merchant_request_id');
            $table->string('mpesa_phone')->nullable()->after('mpesa_receipt');
            $table->string('payment_failure_reason')->nullable()->after('mpesa_phone');
            $table->timestamp('paid_at')->nullable()->after('payment_failure_reason');

            $table->index('mpesa_checkout_request_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['mpesa_checkout_request_id']);
            $table->dropColumn([
                'payment_status',
                'mpesa_checkout_request_id',
                'mpesa_merchant_request_id',
                'mpesa_receipt',
                'mpesa_phone',
                'payment_failure_reason',
                'paid_at',
            ]);
        });
    }
};
