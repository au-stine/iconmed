@extends('pdf.partials.layout')

@section('stamp')
    <span class="stamp stamp-muted">{{ $products->count() }} {{ Str::plural('Item', $products->count()) }}</span>
@endsection

@section('content')
    @php
        $company   = config('company');
        $currency  = $company['currency'];
        $stockUnits = $products->sum('stock');
        $stockValue = $products->sum(fn ($p) => (float) $p->{$priceColumn} * $p->stock);
        $tierLabel = [
            'price_personal' => 'Personal',
            'price_retailer' => 'Retailer',
            'price_hospital' => 'Hospital',
        ][$priceColumn] ?? 'Personal';
    @endphp

    <table class="panels">
        <tr>
            <td>
                <div class="panel-label">Prepared For</div>
                <div class="panel-body">
                    <strong>{{ $user->name }}</strong><br>
                    @if($user->organization)
                        {{ $user->organization }}<br>
                    @endif
                    {{ $user->email }}<br>
                    Account Type: {{ ucfirst($user->role) }}
                </div>
            </td>
            <td>
                <div class="panel-label">Summary</div>
                <div class="panel-body">
                    Products Listed: <strong>{{ $products->count() }}</strong><br>
                    Total Units in Stock: {{ number_format($stockUnits) }}<br>
                    @unless($showAllTiers)
                        Pricing Tier: {{ $tierLabel }}<br>
                    @endunless
                    Valuation: {{ $currency }} {{ number_format($stockValue, 2) }}
                </div>
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th style="width:4%;">#</th>
                <th style="width:{{ $showAllTiers ? '30%' : '40%' }};">Product</th>
                <th style="width:{{ $showAllTiers ? '16%' : '20%' }};">Category</th>
                <th style="width:9%;" class="center">Stock</th>
                @if($showAllTiers)
                    <th style="width:13%;" class="num">Personal</th>
                    <th style="width:13%;" class="num">Retailer</th>
                    <th style="width:15%;" class="num">Hospital</th>
                @else
                    <th style="width:13%;" class="num">Unit Price</th>
                    <th style="width:14%;" class="num">Stock Value</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($products as $i => $product)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $product->name }}</td>
                    <td class="muted">{{ $product->category }}</td>
                    <td class="center">
                        {{ $product->stock }}
                        @if($product->stock === 0)
                            <span class="muted">(out)</span>
                        @endif
                    </td>
                    @if($showAllTiers)
                        <td class="num">{{ number_format($product->price_personal, 2) }}</td>
                        <td class="num">{{ number_format($product->price_retailer, 2) }}</td>
                        <td class="num">{{ number_format($product->price_hospital, 2) }}</td>
                    @else
                        <td class="num">{{ number_format($product->{$priceColumn}, 2) }}</td>
                        <td class="num">{{ number_format($product->{$priceColumn} * $product->stock, 2) }}</td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>

    @unless($showAllTiers)
        <table class="totals">
            <tr class="grand">
                <td>Total Valuation</td>
                <td class="num">{{ $currency }} {{ number_format($stockValue, 2) }}</td>
            </tr>
        </table>
    @endunless

    <div class="note">
        Stock levels and prices are accurate as at {{ $generatedAt->format('d M Y, H:i') }}
        and are subject to change without notice. This sheet is for planning purposes
        and does not constitute a quotation or a reservation of stock.
    </div>
@endsection
