@extends('admin.layout')
@section('title', 'Products')
@section('page-title', 'Products')

@section('topbar-actions')
  <form method="GET" style="display:flex;gap:8px">
    <input class="search-input" name="q" value="{{ request('q') }}" placeholder="Search products…">
    <select name="cat" style="height:36px;padding:0 12px;border-radius:8px;border:1px solid var(--line-2);background:var(--surface-2);color:var(--ink);font-family:inherit;font-size:13px;outline:none" onchange="this.form.submit()">
      <option value="">All categories</option>
      @foreach($categories as $cat)
      <option value="{{ $cat['id'] }}" {{ request('cat')===$cat['id'] ? 'selected':'' }}>{{ $cat['name'] }}</option>
      @endforeach
    </select>
    <button type="submit" class="btn btn-ghost">Filter</button>
    @if(request('q') || request('cat'))
    <a href="{{ route('admin.products.index') }}" class="btn btn-ghost">Clear</a>
    @endif
  </form>
@endsection

@section('content')
<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>Product</th>
        <th>Category</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Rating</th>
        <th>Tag</th>
        <th>Active</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @foreach($products as $p)
      <tr>
        <td>
          <div style="display:flex;align-items:center;gap:12px">
            <div class="prod-thumb"><img src="{{ $p->primary_image }}" alt=""></div>
            <div>
              <div style="font-weight:500;font-size:13px">{{ $p->name }}</div>
              <div class="mono" style="font-size:10px;color:var(--muted)">{{ $p->id }}</div>
            </div>
          </div>
        </td>
        <td style="color:var(--muted)">{{ $p->cat }}</td>
        <td>
          <span class="mono">${{ number_format($p->price) }}</span>
          @if($p->was)
          <span class="mono" style="color:var(--muted-2);text-decoration:line-through;font-size:11px;margin-left:4px">${{ number_format($p->was) }}</span>
          @endif
        </td>
        <td>
          <span class="mono" style="color:{{ $p->stock <= 5 ? 'var(--danger)' : ($p->stock <= 15 ? 'var(--warn)':'var(--ok)') }}">
            {{ $p->stock }}
          </span>
        </td>
        <td>
          <span class="mono" style="font-size:12px">{{ $p->rating }} ⭐ ({{ number_format($p->reviews) }})</span>
        </td>
        <td>
          @if($p->tag)<span class="tag-chip">{{ $p->tag }}</span>@else<span style="color:var(--muted-2)">—</span>@endif
        </td>
        <td>
          <form method="POST" action="{{ route('admin.products.toggle', $p->id) }}">
            @csrf
            <button type="submit" class="toggle" title="{{ $p->active ? 'Deactivate':'Activate' }}">
              <input type="checkbox" {{ $p->active ? 'checked':'' }}>
              <span class="toggle-track"></span>
            </button>
          </form>
        </td>
        <td>
          <div style="display:flex;gap:6px">
            <a href="{{ route('admin.products.edit', $p->id) }}" class="btn btn-ghost btn-sm">Edit</a>
            <a href="{{ route('store.product', $p->id) }}" target="_blank" class="btn btn-ghost btn-sm" title="View on store">{!! svgi('arrow_se',13) !!}</a>
            <form method="POST" action="{{ route('admin.products.destroy', $p->id) }}" onsubmit="return confirm('Delete {{ addslashes($p->name) }}?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">{!! svgi('close',13) !!}</button>
            </form>
          </div>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

@if($products->hasPages())
<div class="pagination">
  {!! $products->links() !!}
</div>
@endif
@endsection
