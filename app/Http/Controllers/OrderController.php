<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    /**
     * List orders. Admins see everything; everyone else sees only their own.
     */
    public function index()
    {
        $orders = Order::with('user')
            ->withCount('items')
            ->unless(auth()->user()->isAdmin(), fn ($q) => $q->where('user_id', auth()->id()))
            ->latest()
            ->paginate(15);

        return view('orders.index', compact('orders'));
    }

    /**
     * Show a single order.
     */
    public function show(Order $order)
    {
        Gate::authorize('view', $order);

        $order->load(['user', 'items.product']);

        return view('orders.show', compact('order'));
    }

    /**
     * Admin approval and subsequent status transitions.
     */
    public function updateStatus(Request $request, Order $order)
    {
        Gate::authorize('updateStatus', $order);

        $validated = $request->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
        ]);

        $order->update(['status' => $validated['status']]);

        return back()->with('success', "Order {$order->order_number} marked as {$validated['status']}.");
    }
}
