<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            🛒 My Cart
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6">
                    {{ session('error') }}
                </div>
            @endif

            @if($cart->items->isEmpty())
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-12 text-center">
                    <p class="text-6xl mb-4">🛒</p>
                    <p class="text-gray-500 text-lg mb-4">Your cart is empty.</p>
                    <a href="{{ route('products.index') }}"
                        class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
                        Browse Products
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    <!-- Cart Items -->
                    <div class="lg:col-span-2 space-y-4">
                        @foreach($cart->items as $item)
                            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 flex gap-4 items-center">

                                <!-- Product Image -->
                                <div class="w-20 h-20 bg-gray-100 dark:bg-gray-700 rounded-lg flex items-center justify-center flex-shrink-0">
                                    @if($item->product->image)
                                        <img src="{{ Storage::url($item->product->image) }}"
                                            alt="{{ $item->product->name }}"
                                            class="w-full h-full object-cover rounded-lg">
                                    @else
                                        <span class="text-3xl">🩺</span>
                                    @endif
                                </div>

                                <!-- Product Info -->
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-800 dark:text-gray-200">
                                        {{ $item->product->name }}
                                    </h3>
                                    <p class="text-sm text-gray-500">{{ $item->product->category }}</p>
                                    <p class="text-indigo-600 font-semibold mt-1">
                                        KES {{ number_format($item->price, 2) }} each
                                    </p>
                                </div>

                                <!-- Quantity -->
                                <form method="POST" action="{{ route('cart.update', $item) }}"
                                    class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity"
                                        value="{{ $item->quantity }}"
                                        min="1" max="{{ $item->product->stock }}"
                                        class="w-16 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm text-center">
                                    <button type="submit"
                                        class="bg-indigo-600 text-white px-3 py-1 rounded text-sm hover:bg-indigo-700">
                                        Update
                                    </button>
                                </form>

                                <!-- Subtotal -->
                                <div class="text-right">
                                    <p class="font-bold text-gray-800 dark:text-gray-200">
                                        KES {{ number_format($item->subtotal(), 2) }}
                                    </p>
                                </div>

                                <!-- Remove -->
                                <form method="POST" action="{{ route('cart.remove', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-red-500 hover:text-red-700 text-xl"
                                        onclick="return confirm('Remove this item?')">
                                        🗑
                                    </button>
                                </form>
                            </div>
                        @endforeach

                        <!-- Clear Cart -->
                        <form method="POST" action="{{ route('cart.clear') }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-red-500 hover:underline text-sm"
                                onclick="return confirm('Clear entire cart?')">
                                🗑 Clear Cart
                            </button>
                        </form>
                    </div>

                    <!-- Order Summary -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 h-fit">
                        <h3 class="font-bold text-lg text-gray-800 dark:text-gray-200 mb-4">
                            Order Summary
                        </h3>

                        <div class="space-y-2 text-sm text-gray-600 dark:text-gray-400">
                            @foreach($cart->items as $item)
                                <div class="flex justify-between">
                                    <span>{{ $item->product->name }} x{{ $item->quantity }}</span>
                                    <span>KES {{ number_format($item->subtotal(), 2) }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="border-t dark:border-gray-700 mt-4 pt-4">
                            <div class="flex justify-between font-bold text-gray-800 dark:text-gray-200">
                                <span>Total</span>
                                <span>KES {{ number_format($cart->total(), 2) }}</span>
                            </div>
                        </div>

                        <a href="{{ route('checkout.index') }}"
                            class="mt-6 block text-center bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 font-semibold">
                            Proceed to Checkout →
                        </a>

                        <a href="{{ route('products.index') }}"
                            class="mt-3 block text-center text-indigo-600 hover:underline text-sm">
                            ← Continue Shopping
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
