@extends('layouts.app')

@section('content')
<div class="orders-header">
    <div class="orders-title">
        <h1>Medical Supplies Catalog</h1>
        <p>Browse, filter, and allocate verified enterprise clinical instrumentation.</p>
    </div>
    <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
        <button type="submit" form="inventory-export-form" class="browse-btn"
                style="border:none; cursor:pointer; background: var(--surface0); color: var(--text);">
            <x-icon name="save" size="14" /> Export inventory (PDF)
        </button>

        @if(auth()->user() && auth()->user()->isAdmin())
            <a href="{{ route('products.create') }}" class="browse-btn">
                <x-icon name="plus" size="14" /> Add New Product
            </a>
        @endif
    </div>
</div>

{{-- Standalone so the per-product checkboxes can associate with it via the
     HTML5 `form` attribute. The product cards already contain add-to-cart
     forms, and nesting forms is invalid. --}}
<form id="inventory-export-form" method="POST" action="{{ route('inventory.export') }}">@csrf</form>

@error('products')
    <div class="alert alert-error">{{ $message }}</div>
@enderror

<!-- Search & Filter Controls -->
<div class="order-card" style="margin-bottom: 8px;">
    <form action="{{ route('products.index') }}" method="GET" style="display: flex; gap: 16px; flex-wrap: wrap; align-items: center; width: 100%;">
        <div style="position: relative; flex: 1; min-width: 260px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search medical supplies..." 
                   style="background: var(--base); border: 1px solid var(--surface0); color: var(--text); padding: 12px 16px; border-radius: 8px; width: 100%; font-family: var(--font); font-size: 13px; outline: none; transition: border-color 0.15s;">
        </div>
        
        <select name="category" onchange="this.form.submit()" 
                style="background: var(--base); border: 1px solid var(--surface0); color: var(--text); padding: 12px 16px; border-radius: 8px; font-family: var(--font); font-size: 13px; outline: none; cursor: pointer; min-width: 200px;">
            <option value="">All Classifications</option>
            <option value="Surgical Equipment" {{ request('category') == 'Surgical Equipment' ? 'selected' : '' }}>Surgical Equipment</option>
            <option value="Laboratory" {{ request('category') == 'Laboratory' ? 'selected' : '' }}>Laboratory</option>
            <option value="Diagnostics" {{ request('category') == 'Diagnostics' ? 'selected' : '' }}>Diagnostics</option>
            <option value="Consumables" {{ request('category') == 'Consumables' ? 'selected' : '' }}>Consumables</option>
        </select>
        
        @if(request()->filled('search') || request()->filled('category'))
            <a href="{{ route('products.index') }}" style="color: var(--red); font-size: 13px; text-decoration: none; font-weight: 600;">Clear Filters</a>
        @endif
    </form>
</div>

@if(isset($products) && $products->count() > 0)
    <!-- Product Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 12px;">
        @foreach($products as $product)
            <div class="order-card" style="display: flex; flex-direction: column; justify-content: space-between; height: 100%;">
                <div>
                    <!-- Product Header -->
                    <div class="order-card-meta">
                        <div style="max-width: 70%; display:flex; gap:10px; align-items:flex-start;">
                            <input type="checkbox" name="products[]" value="{{ $product->id }}"
                                   form="inventory-export-form" class="inventory-pick"
                                   title="Include in inventory export"
                                   style="margin-top:3px; width:15px; height:15px; flex-shrink:0; accent-color: var(--mauve); cursor:pointer;">
                            <div style="min-width:0;">
                                <span class="order-id" style="display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $product->name }}">
                                    {{ $product->name }}
                                </span>
                                <div class="order-date" style="margin-top: 4px;"><x-icon name="folder" size="12" /> {{ $product->category }}</div>
                            </div>
                        </div>
                        <span class="order-status {{ $product->stock > 0 ? 'delivered' : '' }}" style="font-size: 10px; padding: 3px 8px; flex-shrink: 0;">
                            <x-icon name="dot" size="8" /> {{ $product->stock > 0 ? 'In Stock (' . $product->stock . ')' : 'Out of Stock' }}
                        </span>
                    </div>

                    <!-- Product Image Container -->
                    <div style="width: 100%; height: 160px; background: var(--crust); border-radius: 8px; margin: 12px 0; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 1px solid var(--surface0);">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: contain; padding: 8px;">
                        @else
                            <div style="font-size: 48px; opacity: 0.7;"><x-icon name="photo" size="48" stroke="1.2" /></div>
                        @endif
                    </div>

                    <!-- Product Description -->
                    <p style="font-size: 13px; color: var(--subtext); line-height: 1.5; margin-bottom: 16px; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; min-height: 58px;">
                        {{ $product->description ?? 'No description provided for this clinical supply item.' }}
                    </p>
                </div>

                <div>
                    <!-- Dynamic Price Row Based on User Role -->
                    <div class="order-total-row" style="border-top: 1px solid var(--surface0); padding-top: 14px; margin-bottom: 12px;">
                        @php
                            $userRole = strtolower(auth()->user()->role ?? 'personal');
                            
                            if ($userRole === 'admin' || $userRole === 'hospital') {
                                $displayPrice = $product->price_hospital;
                                $priceLabel = 'Hospital Price:';
                            } elseif ($userRole === 'retailer') {
                                $displayPrice = $product->price_retailer;
                                $priceLabel = 'Retailer Price:';
                            } else {
                                $displayPrice = $product->price_personal;
                                $priceLabel = 'Personal Price:';
                            }
                        @endphp

                        <span class="order-total-label">{{ $priceLabel }}</span>
                        <span class="order-total-amount" style="color: var(--green);">
                            KES {{ number_format($displayPrice ?? 0, 2) }}
                        </span>
                    </div>

                    <!-- Action Buttons -->
                    <div style="display: flex; gap: 8px; width: 100%;">
                        @if($product->stock > 0)
                            <form action="{{ route('cart.add', $product->id) }}" method="POST" style="flex: 1;">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="browse-btn" style="width: 100%; justify-content: center; border: none; cursor: pointer; padding: 11px;">
                                    <x-icon name="cart" size="15" /> Add to Cart
                                </button>
                            </form>
                        @else
                            <button disabled style="flex: 1; background: var(--surface0); color: var(--surface2); padding: 11px; border-radius: 8px; border: none; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; gap: 6px; cursor: not-allowed;">
                                <x-icon name="x-circle" size="15" /> Out of Stock
                            </button>
                        @endif

                        @if(auth()->user() && (auth()->user()->role === 'admin' || auth()->user()->role === 'Admin'))
                            <a href="{{ route('products.edit', $product->id) }}" class="topbar-icon" style="width: 40px; height: 40px; flex-shrink: 0; margin-top: 0; display: inline-flex; align-items: center; justify-content: center;" title="Edit Product">
                                <x-icon name="pencil" size="15" />
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination Links -->
    <div style="margin-top: 28px; display: flex; justify-content: center;">
        {{ $products->links() }}
    </div>
@else
    <!-- EMPTY CATALOG STATE -->
    <div class="empty-state">
        <div class="empty-icon"><x-icon name="stethoscope" size="40" stroke="1.4" /></div>
        <h3>No products found</h3>
        <p>We couldn't find any medical supplies matching your selected filters or search terms.</p>
        <a href="{{ route('products.index') }}" class="browse-btn">
            Reset Catalog Filters <x-icon name="arrow-right" size="15" />
        </a>
    </div>
@endif
@endsection