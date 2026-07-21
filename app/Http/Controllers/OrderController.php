<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index()
    {
        // Retrieve simulated orders from the user's session (defaults to empty list)
        $orders = session()->get('orders_history', []);
        
        // Sort orders so the newest ones appear at the top
        $orders = array_reverse($orders);

        return view('orders.index', compact('orders'));
    }

    /**
     * Store a newly created order from the cart session.
     */
    public function store(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your procurement cart is empty.');
        }

        // Calculate total cost of the items in the cart
        $total = 0;
        $items = [];
        foreach ($cart as $productId => $item) {
            $itemTotal = ($item['price'] ?? 0) * ($item['quantity'] ?? 1);
            $total += $itemTotal;
            
            $items[] = [
                'name'     => $item['name'],
                'quantity' => $item['quantity'],
                'price'    => $item['price']
            ];
        }

        // Create a structured simulated order
        $newOrder = [
            'id'         => rand(100000, 999999), // Generate a random order number
            'created_at' => now()->format('Y-m-d H:i'),
            'status'     => 'pending', // Default status for fresh checkouts
            'items'      => $items,
            'total'      => $total
        ];

        // Retrieve existing order history, add the new order, and save back to session
        $ordersHistory = session()->get('orders_history', []);
        $ordersHistory[] = $newOrder;
        session()->put('orders_history', $ordersHistory);

        // Clear the cart session since it has successfully transitioned to an order
        session()->forget('cart');

        return redirect()->route('orders.index')->with('success', 'Procurement order placed successfully!');
    }

    /**
     * Display the specified order details.
     */
    public function show($id)
    {
        // 1. Try finding the order in the Database
        $order = Order::with(['user', 'items.product'])->find($id);

        if ($order) {
            return view('orders.show', compact('order'));
        }

        // 2. Fallback: Search inside session orders if using simulated orders
        $sessionOrders = session()->get('orders_history', []);
        $foundOrder = collect($sessionOrders)->firstWhere('id', (int) $id);

        if ($foundOrder) {
            // Convert array to object for uniform view rendering
            $order = (object) $foundOrder;
            return view('orders.show', compact('order'));
        }

        // 3. If order not found in DB or Session
        return redirect()->route('orders.index')->with('error', 'Order not found.');
    }
}