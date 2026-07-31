<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            <x-icon name="storefront" size="18" /> Retailer Dashboard — {{ auth()->user()->organization }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-2">
                    Retailer Orders & Pricing
                </h3>
                <p class="text-gray-500">Products and bulk pricing coming soon...</p>
            </div>
        </div>
    </div>
</x-app-layout>