@extends('admin.layout')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('topbar-actions')
  <a href="{{ route('admin.orders.index') }}?status=pending" class="btn btn-accent btn-sm">{{ $stats['pending_orders'] }} pending orders</a>
@endsection

@section('content')

{{-- Stats --}}
<div class="stats-grid">
  <div class="stat-card">
    <div class="label">Total Revenue</div>
    <div class="value">${{ number_format($stats['total_revenue'] / 100, 0) }}k</div>
    <div class="sub">All time</div>
  </div>
  <div class="stat-card">
    <div class="label">Total Orders</div>
    <div class="value">{{ number_format($stats['total_orders']) }}</div>
    <div class="sub"><span style="color:var(--warn)">{{ $stats['pending_orders'] }}</span> pending</div>
  </div>
  <div class="stat-card">
    <div class="label">Products</div>
    <div class="value">{{ $stats['total_products'] }}</div>
    <div class="sub">{{ $stats['active_products'] }} active</div>
  </div>
  <div class="stat-card">
    <div class="label">Customers</div>
    <div class="value">{{ number_format($stats['total_customers']) }}</div>
    <div class="sub">Registered accounts</div>
  </div>
</div>

{{-- Two column --}}
<div style="display:grid;grid-template-columns:1fr 340px;gap:24px;align-items:start">

  {{-- Recent Orders --}}
  <div>
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
      <h2 style="margin:0;font-size:16px;font-weight:700;letter-spacing:-.02em">Recent Orders</h2>
      <a href="{{ route('admin.orders.index') }}" class="btn btn-ghost btn-sm">View all →</a>
    </div>
    <div class="table-wrap">
      @if($recentOrders->isEmpty())
      <div style="padding:40px;text-align:center;color:var(--muted)">No orders yet.</div>
      @else
      <table>
        <thead>
          <tr>
            <th>Order</th>
            <th>Customer</th>
            <th>Items</th>
            <th>Total</th>
            <th>Status</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @foreach($recentOrders as $order)
          <tr>
            <td><span class="mono" style="font-size:12px;color:var(--accent)">{{ $order->order_number }}</span></td>
            <td>
              <div style="font-weight:500">{{ $order->customer_name }}</div>
              <div style="font-size:11px;color:var(--muted)">{{ $order->customer_email }}</div>
            </td>
            <td><span class="mono" style="color:var(--muted)">{{ $order->items->count() }}</span></td>
            <td style="font-weight:600">${{ number_format($order->total) }}</td>
            <td><span class="status status-{{ $order->status }}">{{ $order->status }}</span></td>
            <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-ghost btn-sm">View</a></td>
          </tr>
          @endforeach
        </tbody>
      </table>
      @endif
    </div>
  </div>

  {{-- Top products --}}
  <div>
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px">
      <h2 style="margin:0;font-size:16px;font-weight:700;letter-spacing:-.02em">Top Products</h2>
      <a href="{{ route('admin.products.index') }}" class="btn btn-ghost btn-sm">Manage →</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>Product</th><th>Reviews</th><th>Stock</th></tr>
        </thead>
        <tbody>
          @foreach($topProducts as $p)
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:10px">
                <div class="prod-thumb"><img src="{{ $p->primary_image }}" alt=""></div>
                <div style="font-size:12px;font-weight:500;line-height:1.3">{{ Str::limit($p->name, 28) }}</div>
              </div>
            </td>
            <td><span class="mono" style="color:var(--muted);font-size:12px">{{ number_format($p->reviews) }}</span></td>
            <td>
              <span class="mono" style="font-size:12px;color:{{ $p->stock <= 5 ? 'var(--danger)' : 'var(--ok)' }}">{{ $p->stock }}</span>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

</div>
@endsection
