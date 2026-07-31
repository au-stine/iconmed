<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ $product->name }}
            </h2>
            <a href="{{ route('products.index') }}"
                class="text-indigo-600 hover:underline text-sm">
                <x-icon name="arrow-left" size="14" /> Back to Catalog
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
                <div class="md:flex">

                    <!-- Image -->
                    <div class="md:w-1/2 h-72 bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}"
                                alt="{{ $product->name }}"
                                class="h-full w-full object-cover">
                        @else
                            <x-icon name="photo" size="96" stroke="1" />
                        @endif
                    </div>

                    <!-- Details -->
                    <div class="md:w-1/2 p-8">
                        <span class="text-xs font-medium text-indigo-600 bg-indigo-50 px-2 py-1 rounded-full">
                            {{ $product->category }}
                        </span>

                        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mt-3">
                            {{ $product->name }}
                        </h1>

                        <p class="text-gray-500 mt-3">{{ $product->description }}</p>

                        <!-- Price -->
                        <div class="mt-6">
                            @if($user->role === 'hospital')
                                <p class="text-3xl font-bold text-indigo-600">
                                    KES {{ number_format($product->price_hospital, 2) }}
                                </p>
                                <p class="text-sm text-gray-400">Hospital Price</p>
                            @elseif($user->role === 'retailer')
                                <p class="text-3xl font-bold text-green-600">
                                    KES {{ number_format($product->price_retailer, 2) }}
                                </p>
                                <p class="text-sm text-gray-400">Retailer Price</p>
                            @elseif($user->role === 'admin')
                                <div class="space-y-2">
                                    <p class="text-sm text-gray-500">Personal: <span class="font-bold text-gray-700 dark:text-gray-300">KES {{ number_format($product->price_personal, 2) }}</span></p>
                                    <p class="text-sm text-gray-500">Retailer: <span class="font-bold text-green-600">KES {{ number_format($product->price_retailer, 2) }}</span></p>
                                    <p class="text-sm text-gray-500">Hospital: <span class="font-bold text-indigo-600">KES {{ number_format($product->price_hospital, 2) }}</span></p>
                                </div>
                            @else
                                <p class="text-3xl font-bold text-gray-800 dark:text-gray-200">
                                    KES {{ number_format($product->price_personal, 2) }}
                                </p>
                            @endif
                        </div>

                        <!-- Stock -->
                        <p class="mt-4 text-sm inline-flex items-center gap-1.5 {{ $product->stock > 0 ? 'text-green-600' : 'text-red-500' }}">
                            @if($product->stock > 0)
                                <x-icon name="check-circle" size="14" /> In Stock — {{ $product->stock }} units available
                            @else
                                <x-icon name="x-circle" size="14" /> Out of Stock
                            @endif
                        </p>

                        <!-- Actions -->
                        <div class="mt-6 flex gap-3">
                            @if($user->role === 'admin')
                                <a href="{{ route('products.edit', $product) }}"
                                    class="bg-yellow-500 text-white px-6 py-2 rounded-lg hover:bg-yellow-600">
                                    <x-icon name="pencil" size="15" /> Edit Product
                                </a>
                            @else
                                @if($product->stock > 0)
                                    <button class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
                                        <x-icon name="cart" size="15" /> Add to Cart
                                    </button>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
