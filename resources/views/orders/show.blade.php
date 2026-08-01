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
                        @can('updateStatus', $order)
                            <form method="POST" action="{{ route('orders.updateStatus', $order) }}"
                                class="mt-4 flex gap-3 items-center flex-wrap">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select" style="max-width:200px;">
                                    @foreach(\App\Models\Order::STATUSES as $status)
                                        <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>
                                            {{ ucfirst($status) }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-mauve">Update status</button>
                                @if(! $order->isApproved() && ! $order->isCancelled())
                                    <span class="text-sm text-gray-500">
                                        Set to <strong>confirmed</strong> to release documents to the customer.
                                    </span>
                                @endif
                            </form>
                        @endcan
                    </div>

                    <!-- Documents -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                        <h3 class="font-bold text-gray-800 dark:text-gray-200 mb-1">Documents</h3>

                        @if($order->isCancelled())
                            <p class="text-sm text-gray-500">
                                This order was cancelled. No documents are issued for cancelled orders.
                            </p>
                        @elseif($order->isApproved())
                            <p class="text-sm text-gray-500 mb-4">
                                Approved on {{ $order->updated_at->format('d M Y') }}. Each downloads as a PDF.
                            </p>
                            <div class="flex gap-3 flex-wrap">
                                <a href="{{ route('orders.invoice', $order) }}" class="btn btn-mauve">
                                    <x-icon name="document" size="14" /> Invoice
                                </a>
                                <a href="{{ route('orders.cash-sale', $order) }}" class="btn btn-surface">
                                    <x-icon name="cash" size="14" /> Cash sale
                                </a>
                                <a href="{{ route('orders.delivery-note', $order) }}" class="btn btn-surface">
                                    <x-icon name="truck" size="14" /> Delivery note
                                </a>
                            </div>
                        @else
                            <p class="text-sm text-gray-500">
                                <x-icon name="warning" size="14" />
                                Awaiting administrator approval. The invoice, cash sale and delivery note
                                become available once this order is confirmed.
                            </p>
                            @can('updateStatus', $order)
                                <p class="text-sm text-gray-500 mt-3">
                                    As an administrator you can still preview them:
                                </p>
                                <div class="flex gap-3 flex-wrap mt-2">
                                    <a href="{{ route('orders.invoice', $order) }}" class="btn btn-surface">
                                        <x-icon name="document" size="14" /> Preview invoice
                                    </a>
                                    <a href="{{ route('orders.cash-sale', $order) }}" class="btn btn-surface">
                                        <x-icon name="cash" size="14" /> Preview cash sale
                                    </a>
                                    <a href="{{ route('orders.delivery-note', $order) }}" class="btn btn-surface">
                                        <x-icon name="truck" size="14" /> Preview delivery note
                                    </a>
                                </div>
                            @endcan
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