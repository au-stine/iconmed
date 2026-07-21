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
        // Retrieve cart items from session (default to an empty array)
        $cartItems = session()->get('cart', []);
        
        return view('cart.index', compact('cartItems'));
    }

    /**
     * Add a product to the procurement cart.
     */
    public function add(Request $request, $productId)
    {
        // Find the product or throw a 404 if it doesn't exist
        $product = Product::findOrFail($productId);
        
        // Get existing cart from session
        $cart = session()->get('cart', []);

        // If the product is already in the cart, increment its quantity
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity']++;
        } else {
            // Otherwise, add it as a new item
            $cart[$productId] = [
                "name"     => $product->name,
                "quantity" => 1,
                "price"    => $product->price,
                "category" => $product->category ?? 'General'
            ];
        }

        // Save the updated cart back to the session
        session()->put('cart', $cart);

        // Redirect directly to the cart page with a success toast/message
        return redirect()->route('cart.index')->with('success', 'Product successfully added to your cart!');
    }

    /**
     * Update the quantity of an item in the cart.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:100',
        ]);

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = (int) $request->quantity;
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Cart updated successfully.');
    }

    /**
     * Remove an item from the cart entirely.
     */
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Item removed from cart.');
    }
}