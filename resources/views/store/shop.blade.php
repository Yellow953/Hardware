@extends('store.layout')
@section('title', ($currentCat ? $currentCat['name'] : 'All Products') . ' — YellowTech Hardware')

@section('styles')
<style>
.shop-layout{display:grid;grid-template-columns:256px 1fr;gap:40px;padding-top:32px;padding-bottom:80px;align-items:start}
/* Sidebar */
.sidebar{position:sticky;top:140px;background:var(--surface);border:1px solid var(--line);border-radius:var(--radius-lg);padding:0}
.sidebar-section{padding:22px 24px;border-bottom:1px solid var(--line)}
.sidebar-section:last-child{border-bottom:0}
.sidebar-section h4{margin:0 0 14px;font-size:12px;font-family:var(--font-mono);letter-spacing:.12em;text-transform:uppercase;color:var(--muted)}
.cat-link{display:flex;align-items:center;justify-content:space-between;padding:9px 0;font-size:14px;color:var(--ink-2);cursor:pointer;text-decoration:none;border-bottom:1px solid var(--line);transition:color .2s}
.cat-link:last-child{border-bottom:0}
.cat-link:hover{color:var(--ink)}
.cat-link.active{color:var(--ink);font-weight:600}
.cat-link .cnt{font-family:var(--font-mono);font-size:11px;color:var(--muted-2)}
.price-inputs{display:flex;gap:8px;align-items:center}
.price-inputs input{width:80px;height:36px;padding:0 12px;border-radius:8px;border:1px solid var(--line-2);font-size:13px;font-family:var(--font-mono);color:var(--ink);background:var(--surface);outline:none}
.price-inputs input:focus{border-color:var(--ink)}
.price-inputs span{color:var(--muted);font-size:13px}
.price-apply{margin-top:10px;height:34px;padding:0 16px;border-radius:999px;background:var(--ink);color:var(--bg);font-size:12px;font-family:var(--font-mono);letter-spacing:.06em;border:0;cursor:pointer;text-transform:uppercase}
/* Toolbar */
.toolbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;gap:16px}
.toolbar .count{font-family:var(--font-mono);font-size:12px;color:var(--muted);letter-spacing:.06em;text-transform:uppercase}
.sort-row{display:flex;align-items:center;gap:8px;font-size:13px;color:var(--muted)}
.sort-row select{height:36px;padding:0 12px;border-radius:999px;border:1px solid var(--line-2);font-size:13px;font-family:inherit;color:var(--ink);background:var(--surface);outline:none;cursor:pointer}
/* Active filters */
.active-filters{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px}
.filter-tag{display:inline-flex;align-items:center;gap:6px;height:28px;padding:0 12px;border-radius:999px;background:var(--ink);color:var(--bg);font-family:var(--font-mono);font-size:11px;letter-spacing:.08em;text-transform:uppercase;text-decoration:none}
.filter-tag .rm{opacity:.6;cursor:pointer}.filter-tag .rm:hover{opacity:1}
</style>
@endsection

@section('content')
<div class="container">
  {{-- Breadcrumb --}}
  <div class="crumb">
    <a href="{{ route('store.home') }}">Home</a>
    <span class="sep">/</span>
    @if($currentCat)
    <a href="{{ route('store.shop') }}">All Products</a>
    <span class="sep">/</span>
    <span>{{ $currentCat['name'] }}</span>
    @else
    <span>All Products</span>
    @endif
  </div>

  <div class="shop-layout">
    {{-- Sidebar --}}
    <aside class="sidebar">
      <div class="sidebar-section">
        <h4>Categories</h4>
        <a href="{{ route('store.shop') }}" class="cat-link {{ !$catId ? 'active':'' }}">
          <span>All Products</span>
          <span class="cnt">{{ count(\App\Data\StoreData::products()) }}</span>
        </a>
        @foreach($categories as $cat)
        <a href="{{ route('store.category', $cat['id']) }}" class="cat-link {{ $catId===$cat['id'] ? 'active':'' }}">
          <span>{{ $cat['name'] }}</span>
          <span class="cnt">{{ $cat['count'] }}</span>
        </a>
        @endforeach
      </div>

      <div class="sidebar-section">
        <h4>Price Range</h4>
        <form method="GET" action="{{ route('store.shop') }}" id="priceForm">
          @if($catId)<input type="hidden" name="cat" value="{{ $catId }}">@endif
          @if($query)<input type="hidden" name="q" value="{{ $query }}">@endif
          <input type="hidden" name="sort" value="{{ $sort }}">
          <div class="price-inputs">
            <input type="number" name="min" value="{{ $minPrice > 0 ? $minPrice : '' }}" placeholder="$0" min="0">
            <span>–</span>
            <input type="number" name="max" value="{{ $maxPrice < 99999 ? $maxPrice : '' }}" placeholder="$9999" max="99999">
          </div>
          <button type="submit" class="price-apply">Apply</button>
        </form>
      </div>

      <div class="sidebar-section">
        <h4>Sort By</h4>
        @php $sorts = ['featured'=>'Featured','price-asc'=>'Price: Low to High','price-desc'=>'Price: High to Low','rating'=>'Highest Rated','newest'=>'Newest First']; @endphp
        @foreach($sorts as $val => $label)
        <a href="{{ route('store.shop') }}?{{ http_build_query(['cat'=>$catId,'q'=>$query,'sort'=>$val,'min'=>$minPrice>0?$minPrice:'','max'=>$maxPrice<99999?$maxPrice:'']) }}" class="cat-link {{ $sort===$val ? 'active':'' }}">{{ $label }}</a>
        @endforeach
      </div>
    </aside>

    {{-- Main --}}
    <div>
      {{-- Page heading --}}
      <h1 style="margin:0 0 6px;font-size:clamp(24px,3vw,36px);font-weight:700;letter-spacing:-.025em">
        {{ $currentCat ? $currentCat['name'] : 'All Products' }}
      </h1>
      @if($currentCat)
      <p style="margin:0 0 24px;font-size:14px;color:var(--muted)">{{ $currentCat['count'] }} products available</p>
      @endif

      {{-- Toolbar --}}
      <div class="toolbar">
        <span class="count">{{ count($products) }} {{ count($products)===1 ? 'product':'products' }}</span>
        <div class="sort-row">
          <span>Sort:</span>
          <select onchange="window.location='{{ route('store.shop') }}?'+new URLSearchParams({cat:'{{ $catId }}',q:'{{ $query }}',sort:this.value}).toString()">
            @foreach($sorts as $val => $label)
            <option value="{{ $val }}" {{ $sort===$val ? 'selected':'' }}>{{ $label }}</option>
            @endforeach
          </select>
        </div>
      </div>

      {{-- Active filter chips --}}
      @if($query || $catId || $minPrice > 0 || $maxPrice < 99999)
      <div class="active-filters">
        @if($query)<a href="{{ route('store.shop') }}?{{ http_build_query(['cat'=>$catId,'sort'=>$sort]) }}" class="filter-tag">Search: "{{ $query }}" <span class="rm">✕</span></a>@endif
        @if($catId)<a href="{{ route('store.shop') }}?{{ http_build_query(['q'=>$query,'sort'=>$sort]) }}" class="filter-tag">{{ $currentCat['name'] }} <span class="rm">✕</span></a>@endif
        @if($minPrice > 0 || $maxPrice < 99999)<a href="{{ route('store.shop') }}?{{ http_build_query(['cat'=>$catId,'q'=>$query,'sort'=>$sort]) }}" class="filter-tag">Price filtered <span class="rm">✕</span></a>@endif
        <a href="{{ route('store.shop') }}" class="filter-tag" style="background:var(--bg-2);color:var(--ink)">Clear all</a>
      </div>
      @endif

      {{-- Product grid --}}
      @if(count($products))
      <div class="grid-products">
        @foreach($products as $p)
        <a href="{{ route('store.product',$p['id']) }}" class="product-card">
          <div class="media">
            <img src="{{ $p['images'][0] }}" alt="{{ $p['name'] }}" loading="lazy">
            @if($p['tag'])
            <span class="ptag {{ in_array($p['tag'],['HOT','PRO']) ? 'hot':'' }}">{{ $p['tag'] }}</span>
            @endif
            <button class="quick" onclick="event.preventDefault();addToCartById('{{ $p['id'] }}',1,'','')" title="Quick add">{!! svgi('plus',16) !!}</button>
          </div>
          <div class="body">
            <div class="pcat">{{ collect($categories)->firstWhere('id',$p['cat'])['name'] ?? '' }}</div>
            <div class="pname">{{ $p['name'] }}</div>
            <div style="display:flex;align-items:center;gap:6px">
              {!! starsHtml($p['rating']) !!}
              <span style="font-family:var(--font-mono);font-size:11px;color:var(--muted)">{{ number_format($p['rating'],1) }} ({{ number_format($p['reviews']) }})</span>
            </div>
            <div class="price-row">
              <span class="price">${{ number_format($p['price']) }}</span>
              @if($p['was'])<span class="price-old">${{ number_format($p['was']) }}</span>@endif
            </div>
          </div>
          <div class="add-row">
            <button class="add" onclick="event.preventDefault();addToCartById('{{ $p['id'] }}',1,'','')">Add to cart</button>
            <button onclick="event.preventDefault();window.location='{{ route('store.product',$p['id']) }}'">{!! svgi('arrow',16) !!}</button>
          </div>
        </a>
        @endforeach
      </div>
      @else
      <div class="empty">
        <h3>No products found</h3>
        <p>Try adjusting your filters or search term.</p>
        <a href="{{ route('store.shop') }}" class="btn btn-primary" style="margin-top:16px;display:inline-flex">Browse all products</a>
      </div>
      @endif
    </div>
  </div>
</div>
@endsection
