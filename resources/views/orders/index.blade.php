<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            📦 {{ auth()->user()->role === 'admin' ? 'All Orders' : 'My Orders' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if($orders->isEmpty())
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-12 text-center">
                    <p class="text-6xl mb-4">📦</p>
                    <p class="text-gray-500 text-lg">No orders yet.</p>
                    <a href="{{ route('products.index') }}"
                        class="mt-4 inline-block bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
                        Start Shopping
                    </a>
                </div>
            @else
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
                    <table class="w-full text-sm text-left">
                        <thead class="text-gray-500 border-b dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                            <tr>
                                <th class="px-6 py-4">Order #</th>
                                @if(auth()->user()->role === 'admin')
                                    <th class="px-6 py-4">Customer</th>
                                @endif
                                <th class="px-6 py-4">Date</th>
                                <th class="px-6 py-4">Items</th>
                                <th class="px-6 py-4">Total</th>
                                <th class="px-6 py-4">Payment</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-6 py-4 font-semibold text-indigo-600">
                                        {{ $order->order_number }}
                                    </td>
                                    @if(auth()->user()->role === 'admin')
                                        <td class="px-6 py-4 text-gray-800 dark:text-gray-200">
                                            {{ $order->user->name }}
                                            <span class="text-xs text-gray-500 block">{{ $order->user->role }}</span>
                                        </td>
                                    @endif
                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
                                        {{ $order->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
                                        {{ $order->items->count() }} item(s)
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-gray-800 dark:text-gray-200">
                                        KES {{ number_format($order->total, 2) }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
                                        {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                                            bg-{{ $order->statusColor() }}-100
                                            text-{{ $order->statusColor() }}-700">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('orders.show', $order) }}"
                                            class="text-indigo-600 hover:underline">
                                            View →
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>