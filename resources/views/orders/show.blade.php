<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                <x-icon name="box" size="18" /> Order {{ $order->order_number }}
            </h2>
            <a href="{{ route('orders.index') }}" class="text-indigo-600 hover:underline text-sm">
                <x-icon name="arrow-left" size="14" /> All Orders
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Order Details -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Status -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm text-gray-500">Order Status</p>
                                <span class="px-3 py-1 rounded-full text-sm font-semibold
                                    bg-{{ $order->statusColor() }}-100
                                    text-{{ $order->statusColor() }}-700">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-500">Order Date</p>
                                <p class="font-semibold text-gray-800 dark:text-gray-200">
                                    {{ $order->created_at->format('M d, Y') }}
                                </p>
                            </div>
                        </div>

                        <!-- Admin Status Update -->
                        @if(auth()->user()->role === 'admin')
                            <form method="POST" action="{{ route('orders.updateStatus', $order) }}"
                                class="mt-4 flex gap-3 items-center">
                                @csrf
                                @method('PATCH')
                                <select name="status"
                                    class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm text-sm">
                                    @foreach(['pending','confirmed','processing','shipped','delivered','cancelled'] as $status)
                                        <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>
                                            {{ ucfirst($status) }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit"
                                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700">
                                    Update Status
                                </button>
                            </form>
                        @endif
                    </div>

                    <!-- Order Items -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                        <h3 class="font-bold text-gray-800 dark:text-gray-200 mb-4">Items Ordered</h3>
                        <div class="space-y-4">
                            @foreach($order->items as $item)
                                <div class="flex gap-4 items-center">
                                    <div class="w-16 h-16 bg-gray-100 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                                        @if($item->product->image)
                                            <img src="{{ Storage::url($item->product->image) }}"
                                                class="w-full h-full object-cover rounded-lg">
                                        @else
                                            <x-icon name="photo" size="24" />
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <p class="font-semibold text-gray-800 dark:text-gray-200">
                                            {{ $item->product->name }}
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            KES {{ number_format($item->price, 2) }} x {{ $item->quantity }}
                                        </p>
                                    </div>
                                    <p class="font-bold text-gray-800 dark:text-gray-200">
                                        KES {{ number_format($item->subtotal(), 2) }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Summary -->
                <div class="space-y-6">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                        <h3 class="font-bold text-gray-800 dark:text-gray-200 mb-4">Order Info</h3>
                        <div class="space-y-3 text-sm">
                            <div>
                                <p class="text-gray-500">Customer</p>
                                <p class="font-semibold text-gray-800 dark:text-gray-200">{{ $order->user->name }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500">Phone</p>
                                <p class="font-semibold text-gray-800 dark:text-gray-200">{{ $order->phone }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500">Payment Method</p>
                                <p class="font-semibold text-gray-800 dark:text-gray-200">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                            </div>
                            <div>
                                <p class="text-gray-500">Delivery Address</p>
                                <p class="font-semibold text-gray-800 dark:text-gray-200">{{ $order->shipping_address }}</p>
                            </div>
                            @if($order->notes)
                                <div>
                                    <p class="text-gray-500">Notes</p>
                                    <p class="font-semibold text-gray-800 dark:text-gray-200">{{ $order->notes }}</p>
                                </div>
                            @endif
                            <div class="border-t dark:border-gray-700 pt-3">
                                <p class="text-gray-500">Total Amount</p>
                                <p class="text-xl font-bold text-indigo-600">KES {{ number_format($order->total, 2) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>