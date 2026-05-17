@extends('store.layout')
@section('title', 'Order Confirmed — YellowTech Hardware')

@section('styles')
<style>
.confirm-wrap{max-width:640px;margin:0 auto;padding:64px 0 120px;text-align:center}
.confirm-icon{width:80px;height:80px;border-radius:24px;background:color-mix(in srgb,var(--ok) 12%,transparent);display:grid;place-items:center;margin:0 auto 32px;color:var(--ok)}
.confirm-wrap h1{font-size:clamp(28px,4vw,48px);font-weight:700;letter-spacing:-.03em;margin:0 0 12px}
.confirm-wrap .sub{font-size:16px;color:var(--muted);line-height:1.6;margin:0 0 36px;max-width:440px;margin-left:auto;margin-right:auto}
.order-badge{display:inline-flex;align-items:center;gap:10px;padding:14px 24px;border-radius:12px;background:var(--bg-2);border:1px solid var(--line);margin-bottom:40px}
.order-badge .label{font-family:var(--font-mono);font-size:10px;letter-spacing:.14em;text-transform:uppercase;color:var(--muted)}
.order-badge .number{font-family:var(--font-mono);font-size:22px;font-weight:600;color:var(--ink);letter-spacing:.06em}
.timeline{text-align:left;background:var(--surface);border:1px solid var(--line);border-radius:var(--radius-lg);padding:32px;margin-bottom:36px}
.timeline h3{margin:0 0 24px;font-size:15px;font-weight:700;letter-spacing:-.01em}
.tl-item{display:flex;gap:16px;position:relative}
.tl-item + .tl-item{margin-top:0}
.tl-left{display:flex;flex-direction:column;align-items:center;width:32px;flex-shrink:0}
.tl-dot{width:32px;height:32px;border-radius:999px;display:grid;place-items:center;flex-shrink:0}
.tl-dot.done{background:color-mix(in srgb,var(--ok) 15%,transparent);color:var(--ok)}
.tl-dot.pending{background:var(--bg-2);color:var(--muted-2)}
.tl-dot.active{background:color-mix(in srgb,var(--accent) 20%,transparent);color:var(--ink)}
.tl-line{width:2px;flex:1;background:var(--line);margin:4px 0}
.tl-right{padding:4px 0 28px;flex:1}
.tl-right .tl-title{font-size:14px;font-weight:600;margin-bottom:3px}
.tl-right .tl-desc{font-size:12px;color:var(--muted);line-height:1.5}
.tl-right .tl-date{font-family:var(--font-mono);font-size:11px;color:var(--muted-2);margin-top:4px}
.confirm-actions{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}
</style>
@endsection

@section('content')
<div class="container">
  <div class="confirm-wrap">
    {{-- Success icon --}}
    <div class="confirm-icon">
      <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
    </div>

    <h1>Order confirmed!</h1>
    <p class="sub">Thank you for shopping with YellowTech Hardware. We've received your order and will email you when it ships.</p>

    <div class="order-badge">
      <div>
        <div class="label">Order number</div>
        <div class="number">{{ $order }}</div>
      </div>
    </div>

    {{-- Delivery timeline --}}
    <div class="timeline">
      <h3>What happens next</h3>

      <div class="tl-item">
        <div class="tl-left">
          <div class="tl-dot done">{!! svgi('check',14,2.5) !!}</div>
          <div class="tl-line"></div>
        </div>
        <div class="tl-right">
          <div class="tl-title">Order received</div>
          <div class="tl-desc">Your order has been placed and payment confirmed.</div>
          <div class="tl-date">Today, {{ now()->format('M j, Y') }}</div>
        </div>
      </div>

      <div class="tl-item">
        <div class="tl-left">
          <div class="tl-dot active">{!! svgi('refresh',14) !!}</div>
          <div class="tl-line"></div>
        </div>
        <div class="tl-right">
          <div class="tl-title">Processing</div>
          <div class="tl-desc">We're picking and packing your items at our warehouse.</div>
          <div class="tl-date">{{ now()->addDay()->format('M j, Y') }}</div>
        </div>
      </div>

      <div class="tl-item">
        <div class="tl-left">
          <div class="tl-dot pending">{!! svgi('truck',14) !!}</div>
          <div class="tl-line"></div>
        </div>
        <div class="tl-right">
          <div class="tl-title">Shipped</div>
          <div class="tl-desc">You'll receive a tracking number via email once your order is on its way.</div>
          <div class="tl-date">Est. {{ now()->addDays(2)->format('M j, Y') }}</div>
        </div>
      </div>

      <div class="tl-item">
        <div class="tl-left">
          <div class="tl-dot pending">{!! svgi('check',14) !!}</div>
        </div>
        <div class="tl-right" style="padding-bottom:0">
          <div class="tl-title">Delivered</div>
          <div class="tl-desc">Estimated delivery to your door.</div>
          <div class="tl-date">Est. {{ now()->addDays(5)->format('M j, Y') }}</div>
        </div>
      </div>
    </div>

    {{-- Actions --}}
    <div class="confirm-actions">
      <a href="{{ route('store.home') }}" class="btn btn-accent btn-lg">Continue shopping →</a>
      <a href="#" class="btn btn-ghost btn-lg">Track order</a>
    </div>

    <p style="margin-top:32px;font-size:13px;color:var(--muted)">
      Questions? Contact us at <a href="mailto:support@yellowtech.com" style="color:var(--ink);text-decoration:underline;text-underline-offset:3px">support@yellowtech.com</a> or call <span style="font-family:var(--font-mono)">+1 (800) 555-0142</span>
    </p>
  </div>
</div>
@endsection
