<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            <x-icon name="clipboard" size="18" /> Checkout
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Checkout Form -->
                <div class="lg:col-span-2">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                        <h3 class="font-bold text-lg text-gray-800 dark:text-gray-200 mb-6">
                            Delivery & Payment Details
                        </h3>

                        @error('cart')
                            <div class="alert alert-error">{{ $message }}</div>
                        @enderror

                        <form method="POST" action="{{ route('checkout.store') }}">
                            @csrf

                            <!-- Shipping Address -->
                            <div class="mb-4">
                                <x-input-label for="shipping_address" :value="__('Delivery Address')" />
                                <textarea id="shipping_address" name="shipping_address" rows="3"
                                    class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm"
                                    required>{{ old('shipping_address', auth()->user()->organization) }}</textarea>
                                <x-input-error :messages="$errors->get('shipping_address')" class="mt-2" />
                            </div>

                            <!-- Phone -->
                            <div class="mb-4">
                                <x-input-label for="phone" :value="__('Phone Number')" />
                                <x-text-input id="phone" name="phone" type="text"
                                    class="block mt-1 w-full"
                                    :value="old('phone', auth()->user()->phone)" required />
                                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                            </div>

                            <!-- Payment Method -->
                            <div class="mb-4">
                                <x-input-label for="payment_method" :value="__('Payment Method')" />
                                <select id="payment_method" name="payment_method"
                                    class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                                    <option value="mpesa">M-Pesa</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                    @if(auth()->user()->role === 'hospital' || auth()->user()->role === 'retailer')
                                        <option value="invoice">Invoice (Pay Later)</option>
                                    @endif
                                    <option value="cash">Cash on Delivery</option>
                                </select>
                                <x-input-error :messages="$errors->get('payment_method')" class="mt-2" />
                            </div>

                            <!-- Notes -->
                            <div class="mb-6">
                                <x-input-label for="notes" :value="__('Additional Notes (optional)')" />
                                <textarea id="notes" name="notes" rows="2"
                                    class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">{{ old('notes') }}</textarea>
                                <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                            </div>

                            <x-primary-button class="w-full justify-center py-3">
                                <x-icon name="check-circle" size="15" /> Place Order
                            </x-primary-button>
                        </form>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 h-fit">
                    <h3 class="font-bold text-lg text-gray-800 dark:text-gray-200 mb-4">
                        Order Summary
                    </h3>

                    <div class="space-y-3">
                        @foreach($cart as $item)
                            <div class="flex justify-between text-sm">
                                <div>
                                    <p class="text-gray-800 dark:text-gray-200 font-medium">
                                        {{ $item['name'] }}
                                    </p>
                                    <p class="text-gray-500">x{{ $item['quantity'] }}</p>
                                </div>
                                <span class="text-gray-800 dark:text-gray-200 font-semibold">
                                    KES {{ number_format($item['price'] * $item['quantity'], 2) }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t dark:border-gray-700 mt-4 pt-4">
                        <div class="flex justify-between font-bold text-gray-800 dark:text-gray-200 text-lg">
                            <span>Total</span>
                            <span>KES {{ number_format($subtotal, 2) }}</span>
                        </div>
                    </div>

                    <a href="{{ route('cart.index') }}"
                        class="mt-4 block text-center text-indigo-600 hover:underline text-sm">
                        <x-icon name="arrow-left" size="14" /> Edit Cart
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>