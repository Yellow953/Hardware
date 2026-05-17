@extends('admin.layout')
@section('title', 'Order ' . $order->order_number)
@section('page-title', 'Order ' . $order->order_number)

@section('topbar-actions')
  <a href="{{ route('admin.orders.index') }}" class="btn btn-ghost btn-sm">← Back to orders</a>
@endsection

@section('content')
<div style="display:grid;grid-template-columns:1fr 300px;gap:24px;align-items:start">

  {{-- Left --}}
  <div style="display:flex;flex-direction:column;gap:16px">
    {{-- Items --}}
    <div class="card">
      <h3 style="margin:0 0 18px;font-size:15px;font-weight:700;letter-spacing:-.01em">Order items</h3>
      <table style="width:100%;border-collapse:collapse">
        <thead>
          <tr>
            <th style="text-align:left;font-family:var(--font-mono);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);padding-bottom:10px;border-bottom:1px solid var(--line)">Product</th>
            <th style="text-align:right;font-family:var(--font-mono);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);padding-bottom:10px;border-bottom:1px solid var(--line)">Price</th>
            <th style="text-align:center;font-family:var(--font-mono);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);padding-bottom:10px;border-bottom:1px solid var(--line)">Qty</th>
            <th style="text-align:right;font-family:var(--font-mono);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);padding-bottom:10px;border-bottom:1px solid var(--line)">Total</th>
          </tr>
        </thead>
        <tbody>
          @foreach($order->items as $item)
          <tr>
            <td style="padding:14px 0;border-bottom:1px solid var(--line)">
              <div style="display:flex;align-items:center;gap:12px">
                @if($item->image)
                <div class="prod-thumb"><img src="{{ $item->image }}" alt=""></div>
                @endif
                <div>
                  <div style="font-weight:500;font-size:13px">{{ $item->name }}</div>
                  @if($item->opts && !empty($item->opts['color']))
                  <div style="font-size:11px;color:var(--muted);margin-top:3px">Color: {{ $item->opts['color'] }}</div>
                  @endif
                </div>
              </div>
            </td>
            <td style="padding:14px 0;text-align:right;border-bottom:1px solid var(--line)" class="mono">${{ number_format($item->price) }}</td>
            <td style="padding:14px 0;text-align:center;border-bottom:1px solid var(--line)" class="mono">{{ $item->qty }}</td>
            <td style="padding:14px 0;text-align:right;border-bottom:1px solid var(--line);font-weight:600" class="mono">${{ number_format($item->price * $item->qty) }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
      <div style="display:flex;flex-direction:column;gap:8px;padding-top:16px;text-align:right">
        <div style="display:flex;justify-content:flex-end;gap:40px;font-size:13px;color:var(--muted)"><span>Subtotal</span><span class="mono">${{ number_format($order->subtotal) }}</span></div>
        <div style="display:flex;justify-content:flex-end;gap:40px;font-size:13px;color:var(--muted)"><span>Shipping</span><span class="mono">{{ $order->shipping_cost === 0 ? 'Free' : '$'.$order->shipping_cost }}</span></div>
        <div style="display:flex;justify-content:flex-end;gap:40px;font-size:13px;color:var(--muted)"><span>Tax</span><span class="mono">${{ number_format($order->tax) }}</span></div>
        <div style="display:flex;justify-content:flex-end;gap:40px;font-size:16px;font-weight:700;padding-top:8px;border-top:1px solid var(--line)"><span>Total</span><span class="mono">${{ number_format($order->total) }}</span></div>
      </div>
    </div>

    {{-- Customer --}}
    <div class="card">
      <h3 style="margin:0 0 16px;font-size:15px;font-weight:700;letter-spacing:-.01em">Customer</h3>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        <div>
          <div style="font-family:var(--font-mono);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:6px">Name</div>
          <div style="font-weight:500">{{ $order->customer_name }}</div>
        </div>
        <div>
          <div style="font-family:var(--font-mono);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:6px">Email</div>
          <div>{{ $order->customer_email }}</div>
        </div>
        @if($order->customer_phone)
        <div>
          <div style="font-family:var(--font-mono);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:6px">Phone</div>
          <div class="mono">{{ $order->customer_phone }}</div>
        </div>
        @endif
        @if($order->shipping_address)
        <div>
          <div style="font-family:var(--font-mono);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:6px">Shipping address</div>
          <div style="font-size:13px;line-height:1.5">
            {{ $order->shipping_address['address'] ?? '' }}<br>
            {{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['state'] ?? '' }} {{ $order->shipping_address['zip'] ?? '' }}
          </div>
        </div>
        @endif
      </div>
    </div>
  </div>

  {{-- Right sidebar --}}
  <div style="display:flex;flex-direction:column;gap:16px">
    {{-- Status --}}
    <div class="card">
      <h3 style="margin:0 0 16px;font-size:15px;font-weight:700;letter-spacing:-.01em">Order status</h3>
      <div style="margin-bottom:14px">
        <span class="status status-{{ $order->status }}" style="font-size:12px">{{ $order->status }}</span>
      </div>
      <form method="POST" action="{{ route('admin.orders.status', $order) }}">
        @csrf
        <div class="field-group" style="margin-bottom:10px">
          <label>Update status</label>
          <select name="status">
            @foreach(['pending','processing','shipped','delivered','cancelled'] as $s)
            <option value="{{ $s }}" {{ $order->status===$s ? 'selected':'' }}>{{ ucfirst($s) }}</option>
            @endforeach
          </select>
        </div>
        <button type="submit" class="btn btn-accent" style="width:100%;justify-content:center">Update status</button>
      </form>
    </div>

    {{-- Order details --}}
    <div class="card">
      <h3 style="margin:0 0 16px;font-size:15px;font-weight:700;letter-spacing:-.01em">Details</h3>
      <div style="display:flex;flex-direction:column;gap:10px;font-size:12px">
        <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">Order number</span><span class="mono" style="color:var(--accent)">{{ $order->order_number }}</span></div>
        <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">Date placed</span><span class="mono">{{ $order->created_at->format('M j, Y') }}</span></div>
        <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">Payment</span><span>{{ ucfirst($order->payment_method) }}</span></div>
        <div style="display:flex;justify-content:space-between"><span style="color:var(--muted)">Shipping</span><span>{{ ucfirst($order->shipping_method) }}</span></div>
      </div>
    </div>
  </div>
</div>
@endsection
