@extends('pdf.partials.layout')

@section('stamp')
    <span class="stamp">Paid</span>
@endsection

@section('content')
    @php
        $company  = config('company');
        $currency = $company['currency'];
        $subtotal = $order->computedTotal();
    @endphp

    <table class="panels">
        <tr>
            <td>
                <div class="panel-label">Received From</div>
                <div class="panel-body">
                    <strong>{{ $order->user->name }}</strong><br>
                    @if($order->user->organization)
                        {{ $order->user->organization }}<br>
                    @endif
                    {{ $order->user->email }}<br>
                    {{ $order->phone }}
                </div>
            </td>
            <td>
                <div class="panel-label">Payment Details</div>
                <div class="panel-body">
                    Order No: <strong>{{ $order->order_number }}</strong><br>
                    Paid By: {{ $order->paymentMethodLabel() }}<br>
                    Sale Date: {{ $order->created_at->format('d M Y') }}<br>
                    Served By: {{ $company['name'] }}
                </div>
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th style="width:5%;">#</th>
                <th style="width:53%;">Item</th>
                <th style="width:9%;" class="center">Qty</th>
                <th style="width:16%;" class="num">Unit Price</th>
                <th style="width:17%;" class="num">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->product->name ?? 'Item removed from catalog' }}</td>
                    <td class="center">{{ $item->quantity }}</td>
                    <td class="num">{{ number_format($item->price, 2) }}</td>
                    <td class="num">{{ number_format($item->subtotal(), 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr class="grand">
            <td>Total Paid</td>
            <td class="num">{{ $currency }} {{ number_format($subtotal, 2) }}</td>
        </tr>
    </table>

    <div class="note">
        Received the sum of <strong>{{ $currency }} {{ number_format($subtotal, 2) }}</strong>
        in settlement of order <strong>{{ $order->order_number }}</strong>.
        Goods once sold are subject to the return policy in force at the date of sale.
    </div>

    <table class="sign-row">
        <tr>
            <td>
                <div class="sign-line"></div>
                Cashier / Authorised Signatory
            </td>
            <td>
                <div class="sign-line"></div>
                Customer Signature
            </td>
        </tr>
    </table>
@endsection
