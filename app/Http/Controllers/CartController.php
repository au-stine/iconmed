<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display the active procurement cart.
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        
        // Calculate totals dynamically for the index view
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += ($item['price'] ?? 0) * ($item['quantity'] ?? 1);
        }

        return view('cart.index', compact('cart', 'subtotal'));
    }

    /**
     * Add a product to the procurement cart.
     */
    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        // Determine logged-in user's role (defaults to 'personal')
        $userRole = strtolower(auth()->user()->role ?? 'personal');

        // Dynamically assign correct price based on database schema tiers
        if (in_array($userRole, ['admin', 'hospital'])) {
            $price = $product->price_hospital;
        } elseif ($userRole === 'retailer') {
            $price = $product->price_retailer;
        } else {
            $price = $product->price_personal;
        }

        // Fallback safety if specific price column is null or empty
        $price = $price ?? $product->price_personal ?? 0;

        // If item already exists in cart, increment quantity; otherwise add new entry
        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += (int) $request->input('quantity', 1);
        } else {
            $cart[$id] = [
                'name'     => $product->name,
                'quantity' => (int) $request->input('quantity', 1),
                'price'    => (float) $price,
                'category' => $product->category,
                'image'    => $product->image,
            ];
        }

        // Save back to session and force explicit disk write before redirecting
        session()->put('cart', $cart);
        session()->save();

        return redirect()->route('cart.index')->with('success', 'Product added to procurement cart!');
    }

    /**
     * Update the quantity of a cart item.
     */
    public function update(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = max(1, (int) $request->input('quantity', 1));
            session()->put('cart', $cart);
            session()->save();
        }

        return redirect()->route('cart.index')->with('success', 'Cart updated successfully!');
    }

    /**
     * Remove an item from the cart.
     */
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
            session()->save();
        }

        return redirect()->route('cart.index')->with('success', 'Item removed from procurement cart!');
    }

    /**
     * Clear all items from the cart.
     */
    public function clear()
    {
        session()->forget('cart');
        session()->save();

        return redirect()->route('cart.index')->with('success', 'Procurement cart cleared.');
    }
}