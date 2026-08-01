@extends('pdf.partials.layout')

@section('stamp')
    @if($order->status === 'delivered')
        <span class="stamp">Fulfilled</span>
    @elseif($order->payment_method === 'invoice')
        <span class="stamp stamp-muted">Payment Due</span>
    @endif
@endsection

@section('content')
    @php
        // Sections are evaluated in the child's scope, before the layout runs,
        // so the layout's $company is not visible here.
        $company  = config('company');
        $currency = $company['currency'];
        $subtotal = $order->computedTotal();
    @endphp

    <table class="panels">
        <tr>
            <td>
                <div class="panel-label">Billed To</div>
                <div class="panel-body">
                    <strong>{{ $order->user->name }}</strong><br>
                    @if($order->user->organization)
                        {{ $order->user->organization }}<br>
                    @endif
                    {{ $order->user->email }}<br>
                    {{ $order->phone }}<br>
                    {{ $order->shipping_address }}
                </div>
            </td>
            <td>
                <div class="panel-label">Order Details</div>
                <div class="panel-body">
                    Order No: <strong>{{ $order->order_number }}</strong><br>
                    Order Date: {{ $order->created_at->format('d M Y') }}<br>
                    Payment Method: {{ $order->paymentMethodLabel() }}<br>
                    Account Type: {{ ucfirst($order->user->role) }}<br>
                    Status: {{ ucfirst($order->status) }}
                </div>
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th style="width:5%;">#</th>
                <th style="width:43%;">Description</th>
                <th style="width:18%;">Category</th>
                <th style="width:8%;" class="center">Qty</th>
                <th style="width:13%;" class="num">Unit Price</th>
                <th style="width:13%;" class="num">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->product->name ?? 'Item removed from catalog' }}</td>
                    <td class="muted">{{ $item->product->category ?? '—' }}</td>
                    <td class="center">{{ $item->quantity }}</td>
                    <td class="num">{{ number_format($item->price, 2) }}</td>
                    <td class="num">{{ number_format($item->subtotal(), 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td>Subtotal</td>
            <td class="num">{{ $currency }} {{ number_format($subtotal, 2) }}</td>
        </tr>
        <tr>
            <td>Delivery</td>
            <td class="num">{{ $currency }} 0.00</td>
        </tr>
        <tr class="grand">
            <td>Total Due</td>
            <td class="num">{{ $currency }} {{ number_format($subtotal, 2) }}</td>
        </tr>
    </table>

    @if($order->notes)
        <div class="note"><strong>Notes:</strong> {{ $order->notes }}</div>
    @endif

    <div class="note">
        <strong>Payment:</strong>
        {{ $company['bank']['name'] }},
        A/C {{ $company['bank']['account'] }},
        {{ $company['bank']['branch'] }} branch.
        Please quote order number <strong>{{ $order->order_number }}</strong> as the payment reference.
    </div>

    <table class="sign-row">
        <tr>
            <td>
                <div class="sign-line"></div>
                Authorised by ({{ $company['name'] }})
            </td>
            <td>
                <div class="sign-line"></div>
                Received by (Customer)
            </td>
        </tr>
    </table>
@endsection
