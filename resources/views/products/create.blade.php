<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            ➕ Add New Product
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="grid grid-cols-1 gap-6">

                        <!-- Name -->
                        <div>
                            <x-input-label for="name" :value="__('Product Name')" />
                            <x-text-input id="name" name="name" type="text"
                                class="block mt-1 w-full" :value="old('name')" required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Category -->
                        <div>
                            <x-input-label for="category" :value="__('Category')" />
                            <select id="category" name="category"
                                class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">
                                <option value="Surgical Equipment">Surgical Equipment</option>
                                <option value="Diagnostic Tools">Diagnostic Tools</option>
                                <option value="PPE">PPE</option>
                                <option value="Laboratory">Laboratory</option>
                                <option value="Mobility Aids">Mobility Aids</option>
                                <option value="First Aid">First Aid</option>
                                <option value="Monitoring Equipment">Monitoring Equipment</option>
                                <option value="Other">Other</option>
                            </select>
                            <x-input-error :messages="$errors->get('category')" class="mt-2" />
                        </div>

                        <!-- Description -->
                        <div>
                            <x-input-label for="description" :value="__('Description')" />
                            <textarea id="description" name="description" rows="4"
                                class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm">{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <!-- Prices -->
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <x-input-label for="price_personal" :value="__('Personal Price (KES)')" />
                                <x-text-input id="price_personal" name="price_personal" type="number"
                                    step="0.01" class="block mt-1 w-full" :value="old('price_personal')" required />
                                <x-input-error :messages="$errors->get('price_personal')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="price_retailer" :value="__('Retailer Price (KES)')" />
                                <x-text-input id="price_retailer" name="price_retailer" type="number"
                                    step="0.01" class="block mt-1 w-full" :value="old('price_retailer')" required />
                                <x-input-error :messages="$errors->get('price_retailer')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="price_hospital" :value="__('Hospital Price (KES)')" />
                                <x-text-input id="price_hospital" name="price_hospital" type="number"
                                    step="0.01" class="block mt-1 w-full" :value="old('price_hospital')" required />
                                <x-input-error :messages="$errors->get('price_hospital')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Stock -->
                        <div>
                            <x-input-label for="stock" :value="__('Stock Quantity')" />
                            <x-text-input id="stock" name="stock" type="number"
                                class="block mt-1 w-full" :value="old('stock', 0)" required />
                            <x-input-error :messages="$errors->get('stock')" class="mt-2" />
                        </div>

                        <!-- Image -->
                        <div>
                            <x-input-label for="image" :value="__('Product Image (optional)')" />
                            <input id="image" name="image" type="file" accept="image/*"
                                class="block mt-1 w-full text-gray-500 dark:text-gray-400" />
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>

                    </div>

                    <div class="flex justify-end gap-4 mt-6">
                        <a href="{{ route('products.index') }}"
                            class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300">
                            Cancel
                        </a>
                        <x-primary-button>
                            Add Product
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>