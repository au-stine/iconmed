<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    /** Mirrors the enum on the orders table. */
    public const STATUSES = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];

    /**
     * Statuses that count as admin-approved. An order must be in one of these
     * before its invoice, cash sale or delivery note can be downloaded.
     * 'cancelled' is excluded, and 'pending' is the pre-approval state.
     */
    public const APPROVED_STATUSES = ['confirmed', 'processing', 'shipped', 'delivered'];

    protected $fillable = [
        'user_id',
        'order_number',
        'status',
        'payment_method',
        'payment_status',
        'mpesa_checkout_request_id',
        'mpesa_merchant_request_id',
        'mpesa_receipt',
        'mpesa_phone',
        'payment_failure_reason',
        'paid_at',
        'total',
        'shipping_address',
        'phone',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'total'   => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function isAwaitingPayment(): bool
    {
        return $this->payment_status === 'pending';
    }

    /** M-Pesa is the only method settled in-app; the rest are handled offline. */
    public function usesMpesa(): bool
    {
        return $this->payment_method === 'mpesa';
    }

    public function markPaid(?string $receipt = null): void
    {
        $this->forceFill([
            'payment_status'         => 'paid',
            'mpesa_receipt'          => $receipt ?: $this->mpesa_receipt,
            'payment_failure_reason' => null,
            'paid_at'                => now(),
        ])->save();
    }

    public function markPaymentFailed(string $reason): void
    {
        $this->forceFill([
            'payment_status'         => 'failed',
            'payment_failure_reason' => $reason,
        ])->save();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Unique, human-readable order reference: ICM-20260801-A1B2C3.
     * Retries on the (vanishingly unlikely) collision rather than relying on
     * the unique index to blow up mid-transaction.
     */
    public static function generateNumber(): string
    {
        do {
            $number = 'ICM-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
        } while (static::where('order_number', $number)->exists());

        return $number;
    }

    public function isApproved(): bool
    {
        return in_array($this->status, self::APPROVED_STATUSES, true);
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    /** Total recomputed from line items, independent of the stored column. */
    public function computedTotal(): float
    {
        return (float) $this->items->sum(fn ($item) => $item->price * $item->quantity);
    }

    public function paymentMethodLabel(): string
    {
        return match ($this->payment_method) {
            'mpesa'         => 'M-Pesa',
            'bank_transfer' => 'Bank Transfer',
            'invoice'       => 'Invoice (Pay Later)',
            'cash'          => 'Cash on Delivery',
            default         => ucfirst(str_replace('_', ' ', (string) $this->payment_method)),
        };
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'pending'    => 'yellow',
            'confirmed'  => 'blue',
            'processing' => 'mauve',
            'shipped'    => 'peach',
            'delivered'  => 'green',
            'cancelled'  => 'red',
            default      => 'surface',
        };
    }
}
