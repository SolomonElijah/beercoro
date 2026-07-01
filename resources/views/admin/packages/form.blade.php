@extends('layouts.admin')
@section('title', $package->exists ? 'Edit Package' : 'Add Package')
@section('page-title', $package->exists ? 'Edit Package' : 'Add Package')
@section('content')

<div style="margin-bottom:20px">
    <a href="{{ route('admin.packages.index') }}" style="display:inline-flex;align-items:center;gap:6px;font-size:13px;color:var(--t3);text-decoration:none">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
        Back to Packages
    </a>
</div>

<div style="max-width:560px">
    <div class="a-card" style="padding:24px">
        <form method="POST"
              action="{{ $package->exists ? route('admin.packages.update',$package) : route('admin.packages.store') }}"
              enctype="multipart/form-data"
              style="display:flex;flex-direction:column;gap:16px">
            @csrf
            @if($package->exists) @method('PUT') @endif

            <div>
                <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Package Name</label>
                <input type="text" name="name" value="{{ old('name',$package->name) }}" required
                       class="a-input" style="width:100%" placeholder="e.g. BW Gold Package">
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Tier</label>
                    <select name="tier" class="a-input" style="width:100%">
                        <option value="vip"  {{ old('tier',$package->tier)==='vip'  ? 'selected' : '' }}>VIP</option>
                        <option value="svip" {{ old('tier',$package->tier)==='svip' ? 'selected' : '' }}>SVIP</option>
                    </select>
                </div>
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order',$package->sort_order ?? 0) }}"
                           class="a-input" style="width:100%">
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Price (USD)</label>
                    <input type="number" step="0.01" name="price_usd" value="{{ old('price_usd',$package->price_usd) }}" required
                           class="a-input" style="width:100%" placeholder="0.00">
                </div>
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Daily Income (USD)</label>
                    <input type="number" step="0.01" name="daily_income_usd" value="{{ old('daily_income_usd',$package->daily_income_usd) }}" required
                           class="a-input" style="width:100%" placeholder="0.00">
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Validity (days)</label>
                    <input type="number" name="validity_days" value="{{ old('validity_days',$package->validity_days) }}" required
                           class="a-input" style="width:100%" placeholder="30">
                </div>
                <div>
                    <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Total Income (USD)</label>
                    <input type="number" step="0.01" name="total_income_usd" value="{{ old('total_income_usd',$package->total_income_usd) }}" required
                           class="a-input" style="width:100%" placeholder="0.00">
                </div>
            </div>

            <div>
                <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Description</label>
                <textarea name="description" rows="2" class="a-input" style="width:100%;resize:vertical" placeholder="Short description for users">{{ old('description',$package->description) }}</textarea>
            </div>

            <div>
                <label style="font-size:11.5px;font-weight:700;color:var(--t3);text-transform:uppercase;letter-spacing:0.6px;display:block;margin-bottom:7px">Package Image</label>
                @if($package->image)
                <div style="margin-bottom:8px">
                    <img src="{{ asset('storage/'.$package->image) }}" style="width:64px;height:64px;border-radius:10px;object-fit:contain;border:1px solid var(--border)">
                </div>
                @endif
                <input type="file" name="image" accept="image/*"
                       style="width:100%;padding:10px;border-radius:10px;background:rgba(255,255,255,0.03);border:1px dashed var(--border);color:var(--t2);font-size:13px;cursor:pointer">
            </div>

            <div>
                <label style="display:flex;align-items:center;gap:10px;cursor:pointer">
                    <input type="checkbox" name="is_active" value="1" class="toggle toggle-sm" {{ old('is_active', $package->is_active ?? true) ? 'checked' : '' }}>
                    <div>
                        <div style="font-size:13.5px;font-weight:700">Active</div>
                        <div style="font-size:11.5px;color:var(--t3)">Visible to users when enabled</div>
                    </div>
                </label>
            </div>

            <button type="submit" class="btn-primary" style="width:100%;padding:13px">
                {{ $package->exists ? 'Update Package' : 'Create Package' }}
            </button>
        </form>
    </div>
</div>

@endsection
