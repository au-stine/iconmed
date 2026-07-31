@extends('layouts.app')

@section('content')
<div class="orders-header">
    <div class="orders-title">
        <h1>Add New Medical Supply</h1>
        <p>Register a new clinical instrument or consumable batch into the enterprise catalog.</p>
    </div>
    <a href="{{ route('products.index') }}" class="browse-btn" style="background: var(--surface0); color: var(--text);">
        <x-icon name="arrow-back" size="14" /> Back to Catalog
    </a>
</div>

<div class="order-card" style="max-width: 800px; margin: 20px auto 0 auto; padding: 30px;">
    
    @if ($errors->any())
        <div style="background: rgba(243, 139, 168, 0.15); border-left: 4px solid var(--red); padding: 12px; border-radius: 6px; margin-bottom: 24px;">
            <p style="color: var(--red); font-weight: bold; margin-bottom: 6px; font-size: 14px;">Please correct the errors below:</p>
            <ul style="color: var(--text); font-size: 13px; padding-left: 20px; margin: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 20px;">
        @csrf

        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 280px; display: flex; flex-direction: column; gap: 8px;">
                <label style="color: var(--subtext); font-size: 13px; font-weight: 600;">Product Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g., Clinical Nitrile Gloves" 
                       style="background: var(--base); border: 1px solid var(--surface0); color: var(--text); padding: 12px; border-radius: 8px; font-family: var(--font); font-size: 13px;">
            </div>

            <div style="flex: 1; min-width: 280px; display: flex; flex-direction: column; gap: 8px;">
                <label style="color: var(--subtext); font-size: 13px; font-weight: 600;">Classification Category *</label>
                <select name="category" required 
                        style="background: var(--base); border: 1px solid var(--surface0); color: var(--text); padding: 12px; border-radius: 8px; font-family: var(--font); font-size: 13px; cursor: pointer;">
                    <option value="" disabled selected>Select Classification</option>
                    <option value="Surgical Equipment" {{ old('category') == 'Surgical Equipment' ? 'selected' : '' }}>Surgical Equipment</option>
                    <option value="Laboratory" {{ old('category') == 'Laboratory' ? 'selected' : '' }}>Laboratory</option>
                    <option value="Diagnostics" {{ old('category') == 'Diagnostics' ? 'selected' : '' }}>Diagnostics</option>
                    <option value="Consumables" {{ old('category') == 'Consumables' ? 'selected' : '' }}>Consumables</option>
                </select>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 8px;">
            <label style="color: var(--subtext); font-size: 13px; font-weight: 600;">Technical Description</label>
            <textarea name="description" rows="4" placeholder="Enter detailed technical specifications, certifications, standards, or general use cases..." 
                      style="background: var(--base); border: 1px solid var(--surface0); color: var(--text); padding: 12px; border-radius: 8px; font-family: var(--font); font-size: 13px; resize: vertical;">{{ old('description') }}</textarea>
        </div>

        <div style="display: flex; gap: 16px; flex-wrap: wrap; background: var(--crust); padding: 16px; border-radius: 8px; border: 1px solid var(--surface0);">
            <div style="flex: 1; min-width: 180px; display: flex; flex-direction: column; gap: 8px;">
                <label style="color: var(--subtext); font-size: 13px; font-weight: 600;">Personal Price (KES) *</label>
                <input type="number" step="0.01" name="price_personal" value="{{ old('price_personal') }}" required placeholder="0.00" 
                       style="background: var(--base); border: 1px solid var(--surface0); color: var(--text); padding: 12px; border-radius: 8px; font-family: var(--font); font-size: 13px;">
            </div>

            <div style="flex: 1; min-width: 180px; display: flex; flex-direction: column; gap: 8px;">
                <label style="color: var(--subtext); font-size: 13px; font-weight: 600;">Retailer Price (KES) *</label>
                <input type="number" step="0.01" name="price_retailer" value="{{ old('price_retailer') }}" required placeholder="0.00" 
                       style="background: var(--base); border: 1px solid var(--surface0); color: var(--text); padding: 12px; border-radius: 8px; font-family: var(--font); font-size: 13px;">
            </div>

            <div style="flex: 1; min-width: 180px; display: flex; flex-direction: column; gap: 8px;">
                <label style="color: var(--subtext); font-size: 13px; font-weight: 600;">Hospital Price (KES) *</label>
                <input type="number" step="0.01" name="price_hospital" value="{{ old('price_hospital') }}" required placeholder="0.00" 
                       style="background: var(--base); border: 1px solid var(--surface0); color: var(--text); padding: 12px; border-radius: 8px; font-family: var(--font); font-size: 13px;">
            </div>
        </div>

        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
            <div style="flex: 1; min-width: 200px; display: flex; flex-direction: column; gap: 8px;">
                <label style="color: var(--subtext); font-size: 13px; font-weight: 600;">Stock Quantity *</label>
                <input type="number" name="stock" value="{{ old('stock', 0) }}" required min="0" placeholder="0" 
                       style="background: var(--base); border: 1px solid var(--surface0); color: var(--text); padding: 12px; border-radius: 8px; font-family: var(--font); font-size: 13px;">
            </div>

            <div style="flex: 2; min-width: 280px; display: flex; flex-direction: column; gap: 8px;">
                <label style="color: var(--subtext); font-size: 13px; font-weight: 600;">Product Image</label>
                <input type="file" name="image" accept="image/*" 
                       style="background: var(--base); border: 1px solid var(--surface0); color: var(--subtext); padding: 9px; border-radius: 8px; font-family: var(--font); font-size: 13px;">
                <small style="color: var(--overlay1); font-size: 11px;">PNG, JPG or JPEG. Max size: 2MB.</small>
            </div>
        </div>

        <button type="submit" class="browse-btn" style="width: 100%; justify-content: center; border: none; cursor: pointer; padding: 14px; font-size: 14px; margin-top: 10px; background: var(--mauve); color: var(--crust);">
            <x-icon name="save" size="15" /> Save Product & Add to Catalog
        </button>
    </form>
</div>
@endsection