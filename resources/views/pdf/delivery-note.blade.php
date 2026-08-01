@extends('pdf.partials.layout')

@section('stamp')
    @if($order->status === 'delivered')
        <span class="stamp">Delivered</span>
    @elseif($order->status === 'shipped')
        <span class="stamp stamp-muted">In Transit</span>
    @endif
@endsection

@section('content')
    @php
        $company = config('company');
        $totalUnits = $order->items->sum('quantity');
    @endphp

    <table class="panels">
        <tr>
            <td>
                <div class="panel-label">Deliver To</div>
                <div class="panel-body">
                    <strong>{{ $order->user->name }}</strong><br>
                    @if($order->user->organization)
                        {{ $order->user->organization }}<br>
                    @endif
                    {{ $order->shipping_address }}<br>
                    Tel: {{ $order->phone }}
                </div>
            </td>
            <td>
                <div class="panel-label">Consignment</div>
                <div class="panel-body">
                    Order No: <strong>{{ $order->order_number }}</strong><br>
                    Order Date: {{ $order->created_at->format('d M Y') }}<br>
                    Line Items: {{ $order->items->count() }}<br>
                    Total Units: {{ $totalUnits }}
                </div>
            </td>
        </tr>
    </table>

    {{-- No prices on a delivery note: it travels with the goods and is signed
         by whoever receives them, who is not necessarily the buyer. --}}
    <table class="items">
        <thead>
            <tr>
                <th style="width:5%;">#</th>
                <th style="width:50%;">Item Description</th>
                <th style="width:22%;">Category</th>
                <th style="width:11%;" class="center">Qty</th>
                <th style="width:12%;" class="center">Received</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->product->name ?? 'Item removed from catalog' }}</td>
                    <td class="muted">{{ $item->product->category ?? '—' }}</td>
                    <td class="center">{{ $item->quantity }}</td>
                    <td class="center" style="color:#BBB;">☐</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="note">
        Please check all items against this note before signing. Shortages or damage
        must be reported to {{ $company['name'] }} within 48 hours of delivery,
        quoting order number <strong>{{ $order->order_number }}</strong>.
        <strong>This document is not a tax invoice and shows no prices.</strong>
    </div>

    <table class="sign-row">
        <tr>
            <td>
                <div class="sign-line"></div>
                Dispatched by &nbsp;·&nbsp; Date: ____________
            </td>
            <td>
                <div class="sign-line"></div>
                Received in good order &nbsp;·&nbsp; Name / Date
            </td>
        </tr>
    </table>
@endsection
