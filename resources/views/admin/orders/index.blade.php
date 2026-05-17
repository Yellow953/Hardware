@extends('admin.layout')
@section('title', 'Orders')
@section('page-title', 'Orders')

@section('topbar-actions')
  <form method="GET" style="display:flex;gap:8px">
    <input class="search-input" name="q" value="{{ request('q') }}" placeholder="Order #, name or email…">
    <select name="status" style="height:36px;padding:0 12px;border-radius:8px;border:1px solid var(--line-2);background:var(--surface-2);color:var(--ink);font-family:inherit;font-size:13px;outline:none" onchange="this.form.submit()">
      <option value="">All statuses</option>
      @foreach(['pending','processing','shipped','delivered','cancelled'] as $s)
      <option value="{{ $s }}" {{ request('status')===$s ? 'selected':'' }}>{{ ucfirst($s) }}</option>
      @endforeach
    </select>
    <button type="submit" class="btn btn-ghost">Filter</button>
    @if(request('q') || request('status'))
    <a href="{{ route('admin.orders.index') }}" class="btn btn-ghost">Clear</a>
    @endif
  </form>
@endsection

@section('content')
<div class="table-wrap">
  <table>
    <thead>
      <tr>
        <th>Order</th>
        <th>Customer</th>
        <th>Date</th>
        <th>Items</th>
        <th>Total</th>
        <th>Payment</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($orders as $order)
      <tr>
        <td><a href="{{ route('admin.orders.show', $order) }}" class="mono" style="color:var(--accent);font-size:12px">{{ $order->order_number }}</a></td>
        <td>
          <div style="font-weight:500">{{ $order->customer_name }}</div>
          <div style="font-size:11px;color:var(--muted)">{{ $order->customer_email }}</div>
        </td>
        <td><span class="mono" style="font-size:11px;color:var(--muted)">{{ $order->created_at->format('M j, Y') }}</span></td>
        <td><span class="mono" style="color:var(--muted)">{{ $order->items->count() }}</span></td>
        <td style="font-weight:600">${{ number_format($order->total) }}</td>
        <td><span style="font-size:12px;color:var(--muted)">{{ ucfirst($order->payment_method) }}</span></td>
        <td>
          <form method="POST" action="{{ route('admin.orders.status', $order) }}" style="display:flex;align-items:center;gap:6px">
            @csrf
            <select name="status" class="mono" style="height:28px;padding:0 8px;border-radius:6px;border:1px solid var(--line-2);background:var(--surface-2);color:var(--ink);font-size:11px;letter-spacing:.04em;outline:none" onchange="this.form.submit()">
              @foreach(['pending','processing','shipped','delivered','cancelled'] as $s)
              <option value="{{ $s }}" {{ $order->status===$s ? 'selected':'' }}>{{ ucfirst($s) }}</option>
              @endforeach
            </select>
          </form>
        </td>
        <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-ghost btn-sm">View</a></td>
      </tr>
      @empty
      <tr><td colspan="8" style="text-align:center;color:var(--muted);padding:40px">No orders found.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@if($orders->hasPages())
<div class="pagination">{!! $orders->links() !!}</div>
@endif
@endsection
