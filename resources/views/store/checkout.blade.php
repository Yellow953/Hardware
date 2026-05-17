@extends('store.layout')
@section('title', 'Checkout — YellowTech Hardware')

@section('styles')
<style>
.checkout-layout{display:grid;grid-template-columns:1fr 400px;gap:48px;padding:32px 0 80px;align-items:start}
/* Steps */
.steps{display:flex;align-items:center;gap:0;margin-bottom:40px}
.step-item{display:flex;align-items:center;gap:0;flex:1}
.step-dot{width:32px;height:32px;border-radius:999px;display:grid;place-items:center;font-family:var(--font-mono);font-size:12px;font-weight:600;flex-shrink:0;border:2px solid var(--line-2);background:var(--bg);color:var(--muted);transition:all .3s}
.step-dot.active{background:var(--ink);border-color:var(--ink);color:var(--bg)}
.step-dot.done{background:var(--ok);border-color:var(--ok);color:#fff}
.step-label{font-size:12px;font-family:var(--font-mono);letter-spacing:.08em;text-transform:uppercase;color:var(--muted);margin-left:10px;white-space:nowrap}
.step-label.active{color:var(--ink);font-weight:600}
.step-line{flex:1;height:1px;background:var(--line);margin:0 12px}
/* Form sections */
.form-section{margin-bottom:36px}
.form-section h3{font-size:16px;font-weight:700;letter-spacing:-.01em;margin:0 0 18px}
.field-row{display:grid;gap:14px;margin-bottom:14px}
.field-row.two{grid-template-columns:1fr 1fr}
.field-row.three{grid-template-columns:1fr 1fr 80px}
.field-group label{display:block;font-size:12px;font-family:var(--font-mono);letter-spacing:.08em;text-transform:uppercase;color:var(--muted);margin-bottom:6px}
.field-group input,.field-group select{width:100%;height:46px;padding:0 16px;border-radius:10px;border:1px solid var(--line-2);font-size:14px;font-family:inherit;color:var(--ink);background:var(--surface);outline:none;transition:border-color .2s}
.field-group input:focus,.field-group select:focus{border-color:var(--ink)}
/* Shipping options */
.ship-options{display:flex;flex-direction:column;gap:10px}
.ship-opt{display:flex;align-items:center;justify-content:space-between;padding:16px 18px;border:2px solid var(--line);border-radius:12px;cursor:pointer;transition:border-color .2s}
.ship-opt:hover{border-color:var(--line-2)}
.ship-opt.selected{border-color:var(--ink);background:rgba(17,17,17,.02)}
.ship-opt .left{display:flex;align-items:center;gap:14px}
.ship-opt .radio{width:18px;height:18px;border-radius:999px;border:2px solid var(--line-2);flex-shrink:0;position:relative;transition:border-color .2s}
.ship-opt.selected .radio{border-color:var(--ink)}
.ship-opt.selected .radio::after{content:'';position:absolute;inset:3px;border-radius:999px;background:var(--ink)}
.ship-opt .ship-name{font-size:14px;font-weight:500}
.ship-opt .ship-eta{font-size:12px;color:var(--muted);margin-top:2px}
.ship-opt .ship-price{font-size:14px;font-weight:600;font-family:var(--font-mono)}
/* Payment methods */
.pay-tabs{display:flex;gap:10px;margin-bottom:20px;flex-wrap:wrap}
.pay-tab{padding:10px 18px;border:2px solid var(--line);border-radius:10px;cursor:pointer;font-size:13px;font-weight:500;transition:border-color .2s;display:flex;align-items:center;gap:8px}
.pay-tab:hover{border-color:var(--line-2)}
.pay-tab.active{border-color:var(--ink);background:rgba(17,17,17,.02)}
.pay-tab .icon{width:24px;height:16px;background:var(--bg-2);border-radius:3px;display:grid;place-items:center;font-size:8px;font-weight:700;font-family:var(--font-mono);color:var(--muted)}
/* Order summary sidebar */
.order-summary{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius-lg);padding:28px;position:sticky;top:140px}
.order-summary h3{margin:0 0 22px;font-size:18px;font-weight:700;letter-spacing:-.02em}
.order-item{display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid var(--line)}
.order-item:last-of-type{border-bottom:0}
.order-item .thumb{width:56px;height:56px;border-radius:8px;overflow:hidden;background:var(--bg-2);flex-shrink:0;position:relative}
.order-item .thumb img{width:100%;height:100%;object-fit:cover}
.order-item .thumb .qty-badge{position:absolute;top:-6px;right:-6px;min-width:18px;height:18px;border-radius:999px;background:var(--ink);color:#fff;font-size:10px;font-weight:700;display:grid;place-items:center;padding:0 4px}
.order-item .item-name{font-size:13px;font-weight:500;flex:1;line-height:1.3}
.order-item .item-price{font-size:14px;font-weight:600;font-family:var(--font-mono);white-space:nowrap}
.summary-totals{padding-top:18px;border-top:1px solid var(--line);margin-top:6px}
.summary-line{display:flex;justify-content:space-between;font-size:13px;margin-bottom:10px;color:var(--muted)}
.summary-line.big{font-size:17px;font-weight:700;color:var(--ink);padding-top:10px;border-top:1px solid var(--line)}
</style>
@endsection

@section('content')
<div class="container">
  <div class="crumb">
    <a href="{{ route('store.home') }}">Home</a>
    <span class="sep">/</span>
    <a href="{{ route('store.cart') }}">Cart</a>
    <span class="sep">/</span>
    <span>Checkout</span>
  </div>
  <h1 style="margin:0 0 32px;font-size:clamp(24px,3vw,36px);font-weight:700;letter-spacing:-.025em">Checkout</h1>

  {{-- Step indicator --}}
  <div class="steps">
    <div class="step-item">
      <div class="step-dot active" id="dot-1">1</div>
      <span class="step-label active" id="lbl-1">Contact</span>
    </div>
    <div class="step-line" id="line-1"></div>
    <div class="step-item">
      <div class="step-dot" id="dot-2">2</div>
      <span class="step-label" id="lbl-2">Shipping</span>
    </div>
    <div class="step-line" id="line-2"></div>
    <div class="step-item">
      <div class="step-dot" id="dot-3">3</div>
      <span class="step-label" id="lbl-3">Payment</span>
    </div>
  </div>

  <div class="checkout-layout">
    {{-- Left: form --}}
    <div>
      {{-- Step 1: Contact --}}
      <div id="step1">
        <div class="form-section">
          <h3>Contact information</h3>
          <div class="field-row two">
            <div class="field-group"><label>First name</label><input type="text" placeholder="John"></div>
            <div class="field-group"><label>Last name</label><input type="text" placeholder="Doe"></div>
          </div>
          <div class="field-row">
            <div class="field-group"><label>Email address</label><input type="email" placeholder="john@example.com"></div>
          </div>
          <div class="field-row">
            <div class="field-group"><label>Phone</label><input type="tel" placeholder="+1 (555) 000-0000"></div>
          </div>
        </div>
        <button class="btn btn-accent btn-lg" onclick="goToStep(2)" style="width:100%;display:flex;justify-content:center">Continue to shipping →</button>
      </div>

      {{-- Step 2: Shipping --}}
      <div id="step2" style="display:none">
        <div class="form-section">
          <h3>Shipping address</h3>
          <div class="field-row">
            <div class="field-group"><label>Address</label><input type="text" placeholder="123 Main Street"></div>
          </div>
          <div class="field-row">
            <div class="field-group"><label>Apartment, suite, etc. (optional)</label><input type="text" placeholder="Apt 4B"></div>
          </div>
          <div class="field-row three">
            <div class="field-group" style="grid-column:span 1"><label>City</label><input type="text" placeholder="Brooklyn"></div>
            <div class="field-group"><label>State</label><select><option>NY</option><option>CA</option><option>TX</option><option>FL</option><option>WA</option></select></div>
            <div class="field-group"><label>ZIP</label><input type="text" placeholder="11201"></div>
          </div>
        </div>

        <div class="form-section">
          <h3>Shipping method</h3>
          <div class="ship-options">
            <div class="ship-opt selected" onclick="selectShip(this,'free')">
              <div class="left">
                <div class="radio"></div>
                <div>
                  <div class="ship-name">Standard Shipping</div>
                  <div class="ship-eta">3–5 business days</div>
                </div>
              </div>
              <span class="ship-price" id="std-price">Free</span>
            </div>
            <div class="ship-opt" onclick="selectShip(this,'express')">
              <div class="left">
                <div class="radio"></div>
                <div>
                  <div class="ship-name">Express Shipping</div>
                  <div class="ship-eta">1–2 business days</div>
                </div>
              </div>
              <span class="ship-price">$14.99</span>
            </div>
          </div>
        </div>

        <div style="display:flex;gap:12px">
          <button class="btn btn-ghost btn-lg" onclick="goToStep(1)">← Back</button>
          <button class="btn btn-accent btn-lg" onclick="goToStep(3)" style="flex:1;display:flex;justify-content:center">Continue to payment →</button>
        </div>
      </div>

      {{-- Step 3: Payment --}}
      <div id="step3" style="display:none">
        <div class="form-section">
          <h3>Payment method</h3>
          <div class="pay-tabs">
            <div class="pay-tab active" onclick="selectPay(this,'card')">
              <div class="icon">CC</div> Credit Card
            </div>
            <div class="pay-tab" onclick="selectPay(this,'apple')">
              <div class="icon">⌘</div> Apple Pay
            </div>
            <div class="pay-tab" onclick="selectPay(this,'affirm')">
              <div class="icon">$</div> Affirm
            </div>
          </div>

          <div id="pay-card">
            <div class="field-row">
              <div class="field-group"><label>Card number</label><input type="text" placeholder="•••• •••• •••• ••••" maxlength="19"></div>
            </div>
            <div class="field-row two">
              <div class="field-group"><label>Expiry</label><input type="text" placeholder="MM / YY"></div>
              <div class="field-group"><label>CVC</label><input type="text" placeholder="•••" maxlength="4"></div>
            </div>
            <div class="field-row">
              <div class="field-group"><label>Name on card</label><input type="text" placeholder="John Doe"></div>
            </div>
          </div>

          <div id="pay-apple" style="display:none;text-align:center;padding:28px 0">
            <div style="width:64px;height:64px;background:var(--ink);border-radius:16px;display:grid;place-items:center;margin:0 auto 16px;font-size:28px;color:#fff">⌘</div>
            <p style="font-size:14px;color:var(--muted);margin:0 0 16px">Touch ID or Face ID to pay with Apple Pay</p>
            <button class="btn btn-primary btn-lg" onclick="placeOrder()">Pay with Apple Pay</button>
          </div>

          <div id="pay-affirm" style="display:none;text-align:center;padding:28px 0">
            <p style="font-size:15px;font-weight:500;margin:0 0 8px">Pay over time with Affirm</p>
            <p style="font-size:13px;color:var(--muted);margin:0 0 20px">0% APR for 6 months on orders over $500. No hidden fees.</p>
            <button class="btn btn-primary btn-lg" onclick="placeOrder()">Continue with Affirm →</button>
          </div>
        </div>

        <div style="display:flex;gap:12px">
          <button class="btn btn-ghost btn-lg" onclick="goToStep(2)">← Back</button>
          <button class="btn btn-accent btn-lg" onclick="placeOrder()" style="flex:1;display:flex;justify-content:center;gap:8px">{!! svgi('lock',16) !!} Place order →</button>
        </div>
      </div>
    </div>

    {{-- Right: order summary --}}
    <div class="order-summary">
      <h3>Order summary</h3>
      <div id="checkoutItems">
        <div style="color:var(--muted);font-size:13px;padding:12px 0">Loading cart…</div>
      </div>
      <div class="summary-totals">
        <div class="summary-line"><span>Subtotal</span><span id="co-sub">—</span></div>
        <div class="summary-line"><span>Shipping</span><span id="co-ship">—</span></div>
        <div class="summary-line"><span>Tax (est.)</span><span id="co-tax">—</span></div>
        <div class="summary-line big"><span>Total</span><span id="co-total">—</span></div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
let currentStep = 1;
let shipCost = 0;

function goToStep(n) {
  document.getElementById('step' + currentStep).style.display = 'none';
  document.getElementById('step' + n).style.display = 'block';

  [1,2,3].forEach(i => {
    const dot = document.getElementById('dot-' + i);
    const lbl = document.getElementById('lbl-' + i);
    if (i < n) {
      dot.classList.remove('active'); dot.classList.add('done'); dot.textContent = '✓';
      lbl.classList.remove('active');
    } else if (i === n) {
      dot.classList.remove('done'); dot.classList.add('active'); dot.textContent = i;
      lbl.classList.add('active');
    } else {
      dot.classList.remove('active','done'); dot.textContent = i;
      lbl.classList.remove('active');
    }
  });
  if (i = document.getElementById('line-1')) i.style.background = n > 1 ? 'var(--ok)' : 'var(--line)';
  if (i = document.getElementById('line-2')) i.style.background = n > 2 ? 'var(--ok)' : 'var(--line)';
  currentStep = n;
}

function selectShip(el, type) {
  document.querySelectorAll('.ship-opt').forEach(o => o.classList.remove('selected'));
  el.classList.add('selected');
  shipCost = type === 'express' ? 14.99 : (Cart.total() > 99 ? 0 : 8);
  updateTotals();
}

function selectPay(el, type) {
  document.querySelectorAll('.pay-tab').forEach(t => t.classList.remove('active'));
  el.classList.add('active');
  document.getElementById('pay-card').style.display   = type === 'card'   ? 'block' : 'none';
  document.getElementById('pay-apple').style.display  = type === 'apple'  ? 'block' : 'none';
  document.getElementById('pay-affirm').style.display = type === 'affirm' ? 'block' : 'none';
}

function updateTotals() {
  const sub  = Cart.total();
  const ship = shipCost !== undefined ? shipCost : (sub > 99 ? 0 : 8);
  const tax  = Math.round(sub * 0.08);
  document.getElementById('co-sub').textContent   = '$' + sub.toLocaleString();
  document.getElementById('co-ship').textContent  = ship === 0 ? 'Free' : '$' + ship.toFixed(2);
  document.getElementById('co-tax').textContent   = '$' + tax.toLocaleString();
  document.getElementById('co-total').textContent = '$' + (sub + ship + tax).toLocaleString();
}

function placeOrder() {
  Cart.clear();
  const order = 'YT' + Math.random().toString(36).substring(2,8).toUpperCase();
  window.location = '{{ route('store.confirm') }}?order=' + order;
}

document.addEventListener('DOMContentLoaded', () => {
  const items = Cart.get();
  const sub   = Cart.total();
  document.getElementById('checkoutItems').innerHTML = items.length
    ? items.map(l => `
      <div class="order-item">
        <div class="thumb"><img src="${l.image}" alt=""><span class="qty-badge">${l.qty}</span></div>
        <div class="item-name">${l.name}</div>
        <div class="item-price">$${(l.price * l.qty).toLocaleString()}</div>
      </div>`).join('')
    : '<div style="color:var(--muted);font-size:13px;padding:12px 0">Your cart is empty.</div>';
  shipCost = sub > 99 ? 0 : 8;
  updateTotals();
});
</script>
@endsection
