<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            <x-icon name="pencil" size="18" /> Edit Product — {{ $product->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 gap-6">

                        <!-- Name -->
                        <div>
                            <x-input-label for="name" :value="__('Product Name')" />
                            <x-text-input id="name" name="name" type="text"
                                class="block mt-1 w-full" :value="old('name', $product->name)" required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Category -->
                        <div>
                            <x-input-label for="category" :value="__('Category')" />
                            <select id="category" name="category"
                                class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                                @foreach(['Surgical Equipment','Diagnostic Tools','PPE','Laboratory','Mobility Aids','First Aid','Monitoring Equipment','Other'] as $cat)
                                    <option value="{{ $cat }}" {{ $product->category == $cat ? 'selected' : '' }}>
                                        {{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('category')" class="mt-2" />
                        </div>

                        <!-- Description -->
                        <div>
                            <x-input-label for="description" :value="__('Description')" />
                            <textarea id="description" name="description" rows="4"
                                class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">{{ old('description', $product->description) }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <!-- Prices -->
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <x-input-label for="price_personal" :value="__('Personal Price (KES)')" />
                                <x-text-input id="price_personal" name="price_personal" type="number"
                                    step="0.01" class="block mt-1 w-full" :value="old('price_personal', $product->price_personal)" required />
                                <x-input-error :messages="$errors->get('price_personal')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="price_retailer" :value="__('Retailer Price (KES)')" />
                                <x-text-input id="price_retailer" name="price_retailer" type="number"
                                    step="0.01" class="block mt-1 w-full" :value="old('price_retailer', $product->price_retailer)" required />
                                <x-input-error :messages="$errors->get('price_retailer')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="price_hospital" :value="__('Hospital Price (KES)')" />
                                <x-text-input id="price_hospital" name="price_hospital" type="number"
                                    step="0.01" class="block mt-1 w-full" :value="old('price_hospital', $product->price_hospital)" required />
                                <x-input-error :messages="$errors->get('price_hospital')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Stock -->
                        <div>
                            <x-input-label for="stock" :value="__('Stock Quantity')" />
                            <x-text-input id="stock" name="stock" type="number"
                                class="block mt-1 w-full" :value="old('stock', $product->stock)" required />
                            <x-input-error :messages="$errors->get('stock')" class="mt-2" />
                        </div>

                        <!-- Current Image -->
                        @if($product->image)
                            <div>
                                <p class="text-sm text-gray-500 mb-2">Current Image:</p>
                                <img src="{{ Storage::url($product->image) }}"
                                    alt="{{ $product->name }}"
                                    class="h-32 w-32 object-cover rounded-lg">
                            </div>
                        @endif

                        <!-- New Image -->
                        <div>
                            <x-input-label for="image" :value="__('Replace Image (optional)')" />
                            <input id="image" name="image" type="file" accept="image/*"
                                class="block mt-1 w-full text-gray-500 dark:text-gray-400" />
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>

                        <!-- Active Status -->
                        <div class="flex items-center gap-3">
                            <input type="checkbox" id="is_active" name="is_active" value="1"
                                {{ $product->is_active ? 'checked' : '' }}
                                class="rounded border-gray-300">
                            <x-input-label for="is_active" :value="__('Product is Active')" />
                        </div>

                    </div>

                    <div class="flex justify-end gap-4 mt-6">
                        <a href="{{ route('products.index') }}"
                            class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300">
                            Cancel
                        </a>
                        <x-primary-button>
                            Update Product
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
