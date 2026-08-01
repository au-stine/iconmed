<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /** Owners and admins can open an order. */
    public function view(User $user, Order $order): bool
    {
        return $user->isAdmin() || $order->user_id === $user->id;
    }

    /** Only admins move an order through its statuses. */
    public function updateStatus(User $user, Order $order): bool
    {
        return $user->isAdmin();
    }

    /**
     * Documents are gated on BOTH ownership and approval: a customer may only
     * download their own order, and only once an admin has approved it.
     *
     * Admins are exempt from the approval gate so they can inspect paperwork
     * before releasing it to the customer.
     */
    public function downloadDocuments(User $user, Order $order): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $order->user_id === $user->id && $order->isApproved();
    }
}
