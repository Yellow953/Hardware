@extends('admin.layout')
@section('title', 'Edit — ' . $product->name)
@section('page-title', 'Edit Product')

@section('topbar-actions')
  <a href="{{ route('admin.products.index') }}" class="btn btn-ghost btn-sm">← Back to products</a>
  <a href="{{ route('store.product', $product->id) }}" target="_blank" class="btn btn-ghost btn-sm">View on store {!! svgi('arrow_se',12) !!}</a>
@endsection

@section('content')
<div style="display:grid;grid-template-columns:1fr 320px;gap:24px;align-items:start">

  {{-- Form --}}
  <form method="POST" action="{{ route('admin.products.update', $product->id) }}">
    @csrf @method('PUT')

    @if($errors->any())
    <div class="flash flash-error">
      @foreach($errors->all() as $err)<div>{{ $err }}</div>@endforeach
    </div>
    @endif

    <div class="card" style="margin-bottom:16px">
      <h3 style="margin:0 0 20px;font-size:15px;font-weight:700;letter-spacing:-.01em">Basic info</h3>
      <div class="form-grid">
        <div class="field-group">
          <label>Product name</label>
          <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
        </div>
        <div class="field-group">
          <label>Category</label>
          <select name="cat">
            @foreach($categories as $cat)
            <option value="{{ $cat['id'] }}" {{ old('cat',$product->cat)===$cat['id'] ? 'selected':'' }}>{{ $cat['name'] }}</option>
            @endforeach
          </select>
        </div>
        <div class="field-group">
          <label>Description</label>
          <textarea name="desc">{{ old('desc', $product->desc) }}</textarea>
        </div>
        <div class="field-group">
          <label>Tag (e.g. NEW, BESTSELLER, HOT)</label>
          <input type="text" name="tag" value="{{ old('tag', $product->tag) }}" placeholder="Leave blank for none">
        </div>
      </div>
    </div>

    <div class="card" style="margin-bottom:16px">
      <h3 style="margin:0 0 20px;font-size:15px;font-weight:700;letter-spacing:-.01em">Pricing & inventory</h3>
      <div class="form-grid two">
        <div class="field-group">
          <label>Price ($)</label>
          <input type="number" name="price" value="{{ old('price', $product->price) }}" min="0" required>
        </div>
        <div class="field-group">
          <label>Original price / "Was" ($)</label>
          <input type="number" name="was" value="{{ old('was', $product->was) }}" min="0" placeholder="Leave blank if no sale">
        </div>
        <div class="field-group">
          <label>Stock quantity</label>
          <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required>
        </div>
      </div>
    </div>

    <div class="card" style="margin-bottom:16px">
      <h3 style="margin:0 0 20px;font-size:15px;font-weight:700;letter-spacing:-.01em">Visibility</h3>
      <div style="display:flex;align-items:center;gap:14px">
        <label class="toggle">
          <input type="checkbox" name="active" value="1" {{ old('active', $product->active) ? 'checked':'' }}>
          <span class="toggle-track"></span>
        </label>
        <div>
          <div style="font-weight:500;font-size:13px">Active listing</div>
          <div style="font-size:12px;color:var(--muted);margin-top:2px">Visible in the store when enabled</div>
        </div>
      </div>
    </div>

    <div style="display:flex;gap:10px">
      <button type="submit" class="btn btn-accent">Save changes</button>
      <a href="{{ route('admin.products.index') }}" class="btn btn-ghost">Cancel</a>
    </div>
  </form>

  {{-- Preview sidebar --}}
  <div>
    <div class="card" style="margin-bottom:16px">
      <div style="aspect-ratio:1/1;background:var(--surface-2);border-radius:8px;overflow:hidden;margin-bottom:14px">
        <img id="previewImg" src="{{ $product->primary_image }}" alt="" style="width:100%;height:100%;object-fit:cover">
      </div>
      <div style="font-size:11px;font-family:var(--font-mono);color:var(--muted);margin-bottom:10px;text-transform:uppercase;letter-spacing:.1em">Product images</div>
      <div style="display:flex;gap:6px;flex-wrap:wrap">
        @foreach($product->images ?? [] as $img)
        <div onclick="document.getElementById('previewImg').src='{{ $img }}'" style="width:48px;height:48px;border-radius:6px;overflow:hidden;cursor:pointer;border:2px solid var(--line);transition:border-color .2s" onmouseover="this.style.borderColor='var(--accent)'" onmouseout="this.style.borderColor='var(--line)'">
          <img src="{{ $img }}" alt="" style="width:100%;height:100%;object-fit:cover">
        </div>
        @endforeach
      </div>
    </div>
    <div class="card">
      <div style="font-size:11px;font-family:var(--font-mono);color:var(--muted);margin-bottom:12px;text-transform:uppercase;letter-spacing:.1em">Product info</div>
      <div style="display:flex;flex-direction:column;gap:8px;font-size:12px">
        <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">ID</span><span class="mono">{{ $product->id }}</span></div>
        <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">Rating</span><span class="mono">{{ $product->rating }} ★</span></div>
        <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">Reviews</span><span class="mono">{{ number_format($product->reviews) }}</span></div>
        <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">Colors</span><div style="display:flex;gap:4px">@foreach($product->colors ?? [] as $c)<span style="width:14px;height:14px;border-radius:999px;background:{{ $c }};border:1px solid rgba(255,255,255,.15)"></span>@endforeach</div></div>
        <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">Created</span><span class="mono">{{ $product->created_at->format('M j, Y') }}</span></div>
      </div>
    </div>
  </div>

</div>
@endsection
