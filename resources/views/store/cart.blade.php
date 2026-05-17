@extends('store.layout')
@section('title', 'Your Cart — YellowTech Hardware')

@section('styles')
<style>
.cart-layout{display:grid;grid-template-columns:1fr 360px;gap:40px;padding:32px 0 80px;align-items:start}
/* Cart table */
.cart-table{}
.cart-table-head{display:grid;grid-template-columns:1fr 120px 120px 80px;gap:16px;padding:0 0 14px;border-bottom:1px solid var(--line);font-family:var(--font-mono);font-size:10px;letter-spacing:.12em;text-transform:uppercase;color:var(--muted)}
.cart-row{display:grid;grid-template-columns:1fr 120px 120px 80px;gap:16px;padding:24px 0;border-bottom:1px solid var(--line);align-items:center}
.cart-row .product-col{display:flex;align-items:center;gap:18px}
.cart-row .img{width:90px;height:90px;border-radius:12px;overflow:hidden;background:var(--bg-2);flex-shrink:0}
.cart-row .img img{width:100%;height:100%;object-fit:cover}
.cart-row .product-info .name{font-size:15px;font-weight:500;letter-spacing:-.01em}
.cart-row .product-info .meta{font-size:12px;color:var(--muted);margin-top:4px;font-family:var(--font-mono)}
.cart-row .product-info .rm-link{font-size:12px;color:var(--muted);background:none;border:0;cursor:pointer;padding:0;margin-top:8px;text-decoration:underline;text-underline-offset:3px}
.cart-row .product-info .rm-link:hover{color:var(--danger)}
.qty-ctrl-full{display:inline-flex;align-items:center;border:1px solid var(--line-2);border-radius:999px;height:38px}
.qty-ctrl-full button{width:38px;height:36px;border:0;background:transparent;cursor:pointer;font-size:16px;display:grid;place-items:center}
.qty-ctrl-full span{min-width:32px;text-align:center;font-size:14px;font-family:var(--font-mono)}
.cart-row .price-col{font-size:14px;color:var(--muted)}
.cart-row .total-col{font-size:15px;font-weight:600}
/* Summary sidebar */
.summary-card{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius-lg);padding:28px;position:sticky;top:140px}
.summary-card h3{margin:0 0 22px;font-size:18px;font-weight:700;letter-spacing:-.02em}
.summary-row{display:flex;justify-content:space-between;font-size:14px;margin-bottom:12px;align-items:center}
.summary-row.total{font-size:20px;font-weight:700;letter-spacing:-.02em;padding-top:16px;border-top:1px solid var(--line);margin-top:4px}
.summary-row .muted{color:var(--muted)}
/* Promo */
.promo-form{display:flex;gap:8px;margin:20px 0}
.promo-form input{flex:1;height:40px;padding:0 14px;border-radius:999px;border:1px solid var(--line-2);font-size:13px;font-family:inherit;color:var(--ink);background:var(--surface);outline:none}
.promo-form input:focus{border-color:var(--ink)}
.promo-form button{height:40px;padding:0 16px;border-radius:999px;background:var(--ink);color:var(--bg);border:0;font-size:13px;cursor:pointer;font-family:var(--font-mono);letter-spacing:.06em;text-transform:uppercase}
/* Trust badges */
.trust{display:flex;flex-direction:column;gap:8px;margin-top:20px;padding-top:20px;border-top:1px solid var(--line)}
.trust-item{display:flex;align-items:center;gap:8px;font-size:12px;color:var(--muted)}
/* Empty */
.cart-empty{text-align:center;padding:80px 0}
.cart-empty .icon{width:64px;height:64px;border-radius:20px;background:var(--bg-2);display:grid;place-items:center;margin:0 auto 24px}
</style>
@endsection

@section('content')
<div class="container">
  <div class="crumb">
    <a href="{{ route('store.home') }}">Home</a>
    <span class="sep">/</span>
    <span>Cart</span>
  </div>
  <h1 style="margin:0 0 6px;font-size:clamp(24px,3vw,36px);font-weight:700;letter-spacing:-.025em">Your cart</h1>

  {{-- Populated by JS --}}
  <div id="cartPageContent" class="cart-layout" style="display:none">
    {{-- Items column --}}
    <div>
      <div class="cart-table-head">
        <span>Product</span><span>Price</span><span>Quantity</span><span>Total</span>
      </div>
      <div id="cartRows"></div>
      <div style="display:flex;justify-content:space-between;padding-top:20px">
        <a href="{{ route('store.shop') }}" class="btn btn-ghost btn-sm">← Continue shopping</a>
        <button class="btn btn-ghost btn-sm" onclick="Cart.clear();renderCartPage()">Clear cart</button>
      </div>
    </div>

    {{-- Summary sidebar --}}
    <div class="summary-card">
      <h3>Order summary</h3>
      <div class="summary-row"><span class="muted">Subtotal</span><span id="summarySubtotal">$0</span></div>
      <div class="summary-row"><span class="muted">Shipping</span><span id="summaryShipping">—</span></div>
      <div class="summary-row"><span class="muted">Tax (est.)</span><span id="summaryTax">—</span></div>
      <div class="summary-row total"><span>Total</span><span id="summaryTotal">$0</span></div>
      <div class="promo-form">
        <input type="text" placeholder="Promo code" id="promoInput">
        <button onclick="applyPromo()">Apply</button>
      </div>
      <a href="{{ route('store.checkout') }}" class="btn btn-accent btn-lg" style="width:100%;display:flex;margin-bottom:10px">
        {!! svgi('lock',16) !!} Checkout securely →
      </a>
      <div class="trust">
        <div class="trust-item">{!! svgi('shield',14) !!} SSL encrypted checkout</div>
        <div class="trust-item">{!! svgi('refresh',14) !!} 30-day hassle-free returns</div>
        <div class="trust-item">{!! svgi('truck',14) !!} Free shipping on orders over $99</div>
      </div>
    </div>
  </div>

  {{-- Empty state --}}
  <div id="cartEmpty" class="cart-empty" style="display:none">
    <div class="icon">{!! svgi('cart',28) !!}</div>
    <h3 style="font-size:22px;font-weight:700;margin:0 0 8px;letter-spacing:-.02em">Your cart is empty</h3>
    <p style="color:var(--muted);margin:0 0 24px">Looks like you haven't added anything yet.</p>
    <a href="{{ route('store.shop') }}" class="btn btn-primary btn-lg">Start shopping →</a>
  </div>
</div>
@endsection

@section('scripts')
<script>
function renderCartPage() {
  const items = Cart.get();
  const content = document.getElementById('cartPageContent');
  const empty   = document.getElementById('cartEmpty');

  if (!items.length) {
    content.style.display = 'none';
    empty.style.display   = 'block';
    return;
  }
  content.style.display = 'grid';
  empty.style.display   = 'none';

  document.getElementById('cartRows').innerHTML = items.map(l => `
    <div class="cart-row">
      <div class="product-col">
        <a href="/product/${l.id}" class="img"><img src="${l.image}" alt="${l.name}"></a>
        <div class="product-info">
          <a href="/product/${l.id}" class="name" style="color:inherit;text-decoration:none">${l.name}</a>
          ${l.opts && l.opts.color ? `<div class="meta">Color: ${l.opts.color}</div>` : ''}
          <button class="rm-link" onclick="Cart.remove('${l.key}');renderCartPage()">Remove</button>
        </div>
      </div>
      <div class="price-col">$${l.price.toLocaleString()}</div>
      <div>
        <div class="qty-ctrl-full">
          <button onclick="Cart.updateQty('${l.key}',${Math.max(1,l.qty-1)});renderCartPage()">−</button>
          <span>${l.qty}</span>
          <button onclick="Cart.updateQty('${l.key}',${l.qty+1});renderCartPage()">+</button>
        </div>
      </div>
      <div class="total-col">$${(l.price*l.qty).toLocaleString()}</div>
    </div>`).join('');

  const sub  = Cart.total();
  const ship = sub > 99 ? 0 : 8;
  const tax  = Math.round(sub * 0.08);
  document.getElementById('summarySubtotal').textContent = '$' + sub.toLocaleString();
  document.getElementById('summaryShipping').textContent = ship === 0 ? 'Free' : '$' + ship;
  document.getElementById('summaryTax').textContent      = '$' + tax.toLocaleString();
  document.getElementById('summaryTotal').textContent    = '$' + (sub + ship + tax).toLocaleString();
}

function applyPromo() {
  const code = document.getElementById('promoInput').value.trim().toUpperCase();
  if (code === 'YELLOW10') {
    showToast('Promo applied — 10% off!');
  } else {
    showToast('Invalid promo code.');
  }
}

document.addEventListener('DOMContentLoaded', renderCartPage);
</script>
@endsection
