<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 dark:text-gray-200">
                    🏥 Medical Supplies Catalog
                </h2>
                <p class="text-sm text-gray-500 mt-1">Certified equipment for Kenya's healthcare sector</p>
            </div>
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('products.create') }}" 
                   class="inline-flex items-center bg-iconmed-600 text-white px-4 py-2 rounded-lg hover:bg-iconmed-700 transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Add Product
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <x-toast type="success">{{ session('success') }}</x-toast>
            @endif

            <!-- Filters -->
            <x-card class="mb-6">
                <form method="GET" class="flex flex-wrap gap-4 items-end">
                    <div class="flex-1 min-w-">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Search products..."
                               class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Category</label>
                        <select name="category" class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-900">
                            <option value="">All Categories</option>
                            <option value="Laboratory" @selected(request('category') == 'Laboratory')>Laboratory</option>
                            <option value="Surgical" @selected(request('category') == 'Surgical')>Surgical</option>
                            <option value="PPE" @selected(request('category') == 'PPE')>PPE</option>
                        </select>
                    </div>
                    <button type="submit" class="bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 px-4 py-2 rounded-lg">
                        Filter
                    </button>
                </form>
            </x-card>

            <!-- Product Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($products as $product)
                    <x-card class="group hover:shadow-lg transition duration-200 flex flex-col">
                        <!-- Image -->
                        <div class="aspect-square bg-gray-100 dark:bg-gray-700 rounded-lg mb-4 flex items-center justify-center overflow-hidden">
                            @if($product->image)
                                <img src="{{ Storage::url($product->image) }}" 
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-200">
                            @else
                                <span class="text-5xl">🩺</span>
                            @endif
                        </div>

                        <!-- Info -->
                        <div class="flex-1">
                            <div class="flex items-start justify-between mb-2">
                                <h3 class="font-semibold text-gray-900 dark:text-gray-100 line-clamp-2">{{ $product->name }}</h3>
                                <x-badge color="blue">{{ $product->category }}</x-badge>
                            </div>
                            
                            <p class="text-sm text-gray-500 mb-3 line-clamp-2">{{ $product->description }}</p>

                            <!-- Price based on role -->
                            <div class="mb-3">
                                <p class="text-lg font-bold text-iconmed-600">
                                    KES {{ number_format($product->{ 'price_' . auth()->user()->role } ?? $product->price_personal, 2) }}
                                </p>
                                <p class="text-xs text-gray-500">Stock: {{ $product->stock }}</p>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex gap-2 mt-auto">
                            <a href="{{ route('products.show', $product) }}" 
                               class="flex-1 text-center bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 py-2 rounded-lg text-sm hover:bg-gray-200 transition">
                                View
                            </a>
                            <form method="POST" action="{{ route('cart.add', $product) }}" 
                                    x-data="{ loading: false }" 
                                    @submit="loading = true"
                                    class="flex-1">
                                    @csrf
                                    <button type="submit"
                                        :disabled="loading || {{ $product->stock <= 0 ? 'true' : 'false' }}"
                                        class="w-full bg-iconmed-600 text-white py-2 rounded-lg text-sm hover:bg-iconmed-700 disabled:opacity-50 disabled:cursor-not-allowed transition flex items-center justify-center gap-2">
                                        
                                        <svg x-show="loading" class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        
                                        <span x-show="!loading">
                                            {{ $product->stock <= 0 ? 'Out of Stock' : '🛒 Add to Cart' }}
                                        </span>
                                        <span x-show="loading">Adding...</span>
                                    </button>
                                </form>
                        </div>
                    </x-card>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</x-app-layout>