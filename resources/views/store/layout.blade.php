<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'YellowTech Hardware — Premium Electronics')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter+Tight:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{--bg:#FFFFFF;--bg-2:#F4F4F2;--surface:#FFFFFF;--ink:#111111;--ink-2:#262624;--muted:#6B6A66;--muted-2:#A1A09B;--line:#ECECE8;--line-2:#DEDDD8;--accent:#FFD400;--accent-ink:#111111;--accent-shadow:rgba(255,212,0,.35);--danger:#B33A1A;--ok:#1F6F47;--radius-sm:6px;--radius:10px;--radius-lg:18px;--shadow-card:0 1px 0 rgba(20,19,14,.04),0 8px 24px -16px rgba(20,19,14,.18);--shadow-pop:0 24px 60px -24px rgba(20,19,14,.25);--font-sans:'Inter Tight',system-ui,-apple-system,sans-serif;--font-mono:'JetBrains Mono',ui-monospace,monospace}
*{box-sizing:border-box}html,body{margin:0;padding:0;background:var(--bg);color:var(--ink);font-family:var(--font-sans);-webkit-font-smoothing:antialiased}
a{color:inherit;text-decoration:none}button{font-family:inherit;cursor:pointer}img{display:block;max-width:100%}
.mono{font-family:var(--font-mono)}.eyebrow{font-family:var(--font-mono);font-size:11px;text-transform:uppercase;letter-spacing:.12em;color:var(--muted)}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;height:44px;padding:0 22px;border-radius:999px;border:1px solid transparent;font-size:14px;font-weight:500;letter-spacing:-.005em;transition:transform .15s,background .2s,border-color .2s,color .2s;white-space:nowrap;text-decoration:none}
.btn:active{transform:translateY(1px)}
.btn-primary{background:var(--ink);color:var(--bg)}.btn-primary:hover{background:#000}
.btn-accent{background:var(--accent);color:var(--ink);box-shadow:0 8px 28px -10px var(--accent-shadow)}.btn-accent:hover{filter:brightness(.96)}
.btn-ghost{background:transparent;color:var(--ink);border-color:var(--line-2)}.btn-ghost:hover{background:var(--bg-2)}
.btn-sm{height:36px;padding:0 16px;font-size:13px}.btn-lg{height:52px;padding:0 28px;font-size:15px}
.input{height:44px;padding:0 16px;border-radius:999px;border:1px solid var(--line-2);background:var(--surface);font-family:inherit;font-size:14px;color:var(--ink);outline:none;width:100%}.input:focus{border-color:var(--ink)}
.card{background:var(--surface);border-radius:var(--radius-lg);border:1px solid var(--line)}
.container{max-width:1320px;margin:0 auto;padding:0 32px}
/* Topbar */
.topbar{background:var(--ink);color:var(--bg-2);font-family:var(--font-mono);font-size:11px;letter-spacing:.08em;text-transform:uppercase}
.topbar-inner{display:flex;align-items:center;justify-content:space-between;height:36px}
.topbar a,.topbar span{opacity:.85}.topbar a:hover{color:var(--accent);opacity:1}
/* Header */
.header{position:sticky;top:0;z-index:50;background:rgba(255,255,255,.92);backdrop-filter:saturate(140%) blur(14px);border-bottom:1px solid var(--line)}
.header-inner{display:grid;grid-template-columns:auto 1fr auto;align-items:center;gap:32px;height:76px}
.logo{display:flex;align-items:center;gap:10px;font-weight:600;font-size:18px;letter-spacing:-.02em}
.logo-mark{width:32px;height:32px;border-radius:8px;background:var(--accent);display:grid;place-items:center;font-weight:700;font-size:15px;color:var(--ink);flex-shrink:0}
.logo-name b{font-weight:700}.logo-name span{color:var(--muted);font-weight:400;margin-left:2px}
.header-search{display:flex;align-items:center;gap:10px;height:44px;padding:0 8px 0 18px;border-radius:999px;background:var(--surface);border:1px solid var(--line);flex:1;max-width:460px;position:relative}
.header-search input{flex:1;border:0;background:transparent;font-family:inherit;font-size:14px;color:var(--ink);outline:none}.header-search input::placeholder{color:var(--muted-2)}
.header-search .search-go{height:32px;padding:0 14px;border-radius:999px;border:0;background:var(--ink);color:var(--bg);font-size:12px;font-family:var(--font-mono);letter-spacing:.06em;text-transform:uppercase}
.search-dropdown{position:absolute;top:52px;left:0;right:0;background:var(--surface);border:1px solid var(--line);border-radius:var(--radius-lg);box-shadow:var(--shadow-pop);padding:12px;z-index:60;max-height:380px;overflow-y:auto;display:none}
.search-result{display:flex;align-items:center;gap:12px;padding:10px;border-radius:10px;cursor:pointer;text-decoration:none;color:inherit}.search-result:hover{background:var(--bg-2)}
.search-result .img{width:40px;height:40px;border-radius:8px;background:var(--bg-2);overflow:hidden;flex-shrink:0}.search-result .img img{width:100%;height:100%;object-fit:cover}
.search-result .nm{font-size:13px;font-weight:500;flex:1}.search-result .pr{font-size:13px;color:var(--muted)}
.nav{display:flex;align-items:center;gap:28px}.nav a{font-size:14px;color:var(--ink-2);transition:color .2s;position:relative;padding:6px 0}.nav a:hover{color:var(--ink)}
.nav a.active::after{content:'';position:absolute;left:0;right:0;bottom:-2px;height:2px;background:var(--accent);border-radius:2px}
.header-actions{display:flex;align-items:center;gap:6px}
.icon-btn{width:40px;height:40px;display:grid;place-items:center;border-radius:999px;border:1px solid transparent;background:transparent;color:var(--ink);position:relative}.icon-btn:hover{background:var(--bg-2)}
.badge{position:absolute;top:2px;right:2px;min-width:18px;height:18px;border-radius:999px;background:var(--accent);color:var(--ink);font-size:10px;font-weight:700;display:none;place-items:center;padding:0 4px;border:2px solid var(--bg)}
/* Crumb */
.crumb{display:flex;gap:6px;font-family:var(--font-mono);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);padding:24px 0 8px}
.crumb a:hover{color:var(--ink)}.crumb .sep{color:var(--muted-2)}
/* Product card */
.product-card{display:flex;flex-direction:column;background:var(--surface);border:1px solid var(--line);border-radius:var(--radius-lg);overflow:hidden;transition:border-color .2s;position:relative}
.product-card:hover{border-color:var(--line-2)}
.product-card .media{aspect-ratio:1/1;background:var(--bg-2);overflow:hidden;position:relative}
.product-card .media img{width:100%;height:100%;object-fit:cover;transition:transform .5s}.product-card:hover .media img{transform:scale(1.03)}
.product-card .body{padding:18px 18px 20px;display:flex;flex-direction:column;gap:6px;flex:1}
.product-card .pcat{font-family:var(--font-mono);font-size:10px;letter-spacing:.12em;text-transform:uppercase;color:var(--muted)}
.product-card .pname{font-size:15px;font-weight:500;line-height:1.3;letter-spacing:-.01em;min-height:40px}
.product-card .price-row{display:flex;align-items:baseline;gap:8px;margin-top:6px}
.product-card .price{font-weight:600;font-size:16px}.product-card .price-old{color:var(--muted);text-decoration:line-through;font-size:13px}
.product-card .ptag{position:absolute;top:14px;left:14px;padding:5px 9px;border-radius:999px;font-family:var(--font-mono);font-size:10px;letter-spacing:.1em;text-transform:uppercase;font-weight:600;background:var(--accent);color:var(--ink)}
.product-card .ptag.hot{background:var(--ink);color:var(--bg)}
.product-card .quick{position:absolute;top:14px;right:14px;width:36px;height:36px;border-radius:999px;background:var(--surface);border:1px solid var(--line);display:grid;place-items:center;opacity:0;transform:translateY(-4px);transition:opacity .2s,transform .2s}
.product-card:hover .quick{opacity:1;transform:translateY(0)}
.product-card .add-row{display:flex;border-top:1px solid var(--line);margin-top:auto}
.product-card .add-row button{flex:1;height:46px;background:transparent;border:0;font-family:inherit;font-size:13px;color:var(--ink);transition:background .2s;cursor:pointer}.product-card .add-row button:hover{background:var(--bg-2)}
.product-card .add-row .add{font-weight:600;border-right:1px solid var(--line)}
.grid-products{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:24px}
/* Section */
.section{padding:80px 0}
.section-head{display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:32px;gap:24px}
.section-head h2{margin:0;font-size:clamp(28px,3vw,40px);letter-spacing:-.02em;font-weight:600;line-height:1.05}
/* Empty */
.empty{padding:80px 0;text-align:center;color:var(--muted)}.empty h3{color:var(--ink);font-size:22px;font-weight:600;margin:0 0 8px}
/* Values */
.values{display:grid;grid-template-columns:repeat(4,1fr);gap:24px;padding:32px;background:var(--surface);border:1px solid var(--line);border-radius:var(--radius-lg)}
.value{display:flex;align-items:center;gap:14px}
.value .ico{width:44px;height:44px;border-radius:12px;background:var(--bg-2);display:grid;place-items:center;flex-shrink:0}
.value h4{margin:0;font-size:14px;font-weight:600}.value p{margin:2px 0 0;font-size:12px;color:var(--muted)}
/* Footer */
.footer{background:var(--ink);color:var(--bg-2);padding:72px 0 32px;margin-top:80px}
.footer-grid{display:grid;grid-template-columns:1.5fr 1fr 1fr 1fr 1fr;gap:40px;padding-bottom:56px;border-bottom:1px solid rgba(244,244,242,.08)}
.footer h5{margin:0 0 16px;font-size:12px;font-family:var(--font-mono);letter-spacing:.12em;text-transform:uppercase;color:var(--accent)}
.footer ul{list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:10px}
.footer a{font-size:13px;color:rgba(244,244,242,.7)}.footer a:hover{color:var(--bg)}
.footer-base{display:flex;justify-content:space-between;align-items:center;padding-top:24px;font-family:var(--font-mono);font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:rgba(244,244,242,.5)}
/* Cart drawer */
.drawer-backdrop{position:fixed;inset:0;background:rgba(20,19,14,.4);backdrop-filter:blur(4px);z-index:100;opacity:0;pointer-events:none;transition:opacity .25s}
.drawer-backdrop.open{opacity:1;pointer-events:auto}
.drawer{position:fixed;top:0;right:0;bottom:0;width:440px;max-width:90vw;background:var(--bg);z-index:101;transform:translateX(100%);transition:transform .3s cubic-bezier(.2,.8,.2,1);display:flex;flex-direction:column}
.drawer.open{transform:translateX(0)}
.drawer-head{display:flex;align-items:center;justify-content:space-between;padding:24px 28px;border-bottom:1px solid var(--line)}
.drawer-head h3{margin:0;font-size:18px;letter-spacing:-.01em;font-weight:600}
.drawer-body{flex:1;overflow-y:auto;padding:20px 28px}.drawer-foot{padding:20px 28px 28px;border-top:1px solid var(--line);background:var(--bg)}
.drawer-foot .dtotal{display:flex;justify-content:space-between;font-size:14px;margin-bottom:14px}.drawer-foot .dtotal.big{font-size:20px;font-weight:600;letter-spacing:-.01em}.drawer-foot .ship{color:var(--muted)}
.cart-line{display:grid;grid-template-columns:80px 1fr auto;gap:16px;padding:16px 0;border-bottom:1px solid var(--line)}
.cart-line .thumb{width:80px;height:80px;border-radius:12px;overflow:hidden;background:var(--bg-2)}.cart-line .thumb img{width:100%;height:100%;object-fit:cover}
.cart-line .meta .nm{font-size:14px;font-weight:500}.cart-line .meta .prc{font-size:13px;color:var(--muted);margin-top:4px}
.cart-line .meta .qty-mini{display:inline-flex;align-items:center;border:1px solid var(--line);border-radius:999px;margin-top:8px}
.cart-line .meta .qty-mini button{width:28px;height:28px;border:0;background:transparent;cursor:pointer}.cart-line .meta .qty-mini span{width:28px;text-align:center;font-size:13px}
.cart-line .right{display:flex;flex-direction:column;align-items:flex-end;gap:8px}
.cart-line .right .pr{font-weight:600;font-size:14px}.cart-line .right .rm{font-size:11px;color:var(--muted);background:transparent;border:0;cursor:pointer}.cart-line .right .rm:hover{color:var(--danger)}
/* Toast */
.toast{position:fixed;bottom:32px;left:50%;transform:translateX(-50%) translateY(20px);background:var(--ink);color:var(--bg);padding:14px 20px;border-radius:999px;font-size:13px;z-index:200;display:flex;align-items:center;gap:10px;box-shadow:var(--shadow-pop);opacity:0;pointer-events:none;transition:all .25s}
.toast.show{opacity:1;transform:translateX(-50%) translateY(0)}.toast .dot{width:6px;height:6px;border-radius:999px;background:var(--accent)}
/* Responsive */
@media(max-width:1100px){.footer-grid{grid-template-columns:1fr 1fr}.values{grid-template-columns:1fr 1fr}}
@media(max-width:640px){.container{padding:0 16px}.nav{gap:16px}.nav a{font-size:13px}}
</style>
@yield('styles')
</head>
<body>
<!-- Topbar -->
<div class="topbar"><div class="container topbar-inner"><div style="display:flex;gap:24px"><span>Free shipping over $99</span><span style="opacity:.5">·</span><span>30-day returns</span><span style="opacity:.5">·</span><span>Pro support</span></div><div style="display:flex;gap:18px;align-items:center"><a href="#">EN · USD</a><a href="#">Track Order</a><a href="#">Help</a></div></div></div>

<!-- Header -->
<header class="header">
  <div class="container header-inner">
    <a href="{{ route('store.home') }}" class="logo"><div class="logo-mark">Y</div><div class="logo-name"><b>YellowTech</b><span>Hardware</span></div></a>
    <div style="display:flex;justify-content:center">
      <form action="{{ route('store.shop') }}" method="GET" style="position:relative">
        <div class="header-search">{!! svgi('search', 16) !!}<input name="q" placeholder="Search 800+ products…" autocomplete="off" oninput="liveSearch(this.value)" onfocus="liveSearch(this.value)" onblur="setTimeout(()=>document.getElementById('srDrop').style.display='none',200)"><button type="submit" class="search-go">SEARCH</button></div>
        <div id="srDrop" class="search-dropdown"></div>
      </form>
    </div>
    <div class="header-actions">
      <button class="icon-btn">{!! svgi('user') !!}</button>
      <button class="icon-btn">{!! svgi('heart') !!}</button>
      <button class="icon-btn" onclick="openCart()">{!! svgi('cart') !!}<span class="badge" id="cart-badge" style="display:none">0</span></button>
    </div>
  </div>
  <div class="container" style="display:flex;align-items:center;justify-content:space-between;height:48px;border-top:1px solid var(--line)">
    <nav class="nav">
      <a href="{{ route('store.home') }}" class="{{ request()->routeIs('store.home') ? 'active' : '' }}">Home</a>
      <a href="{{ route('store.category', 'phones') }}" class="{{ request()->is('shop/phones') ? 'active' : '' }}">Phones & Tablets</a>
      <a href="{{ route('store.category', 'laptops') }}" class="{{ request()->is('shop/laptops') ? 'active' : '' }}">Laptops</a>
      <a href="{{ route('store.category', 'audio') }}" class="{{ request()->is('shop/audio') ? 'active' : '' }}">Audio</a>
      <a href="{{ route('store.category', 'gaming') }}" class="{{ request()->is('shop/gaming') ? 'active' : '' }}">Gaming</a>
      <a href="{{ route('store.category', 'components') }}" class="{{ request()->is('shop/components') ? 'active' : '' }}">Components</a>
      <a href="{{ route('store.shop') }}">All Products</a>
    </nav>
    <div style="display:flex;align-items:center;gap:10px;font-size:12px;color:var(--muted)">{!! svgi('headset', 14) !!}<span class="mono" style="letter-spacing:.06em">+1 (800) 555-0142</span></div>
  </div>
</header>

@yield('content')

<!-- Cart Drawer -->
<div class="drawer-backdrop" id="drawerBg" onclick="closeCart()"></div>
<aside class="drawer" id="cartDrawer">
  <div class="drawer-head"><h3>Your cart · <span id="drawerCount" style="color:var(--muted);font-family:var(--font-mono);font-size:14px">0 items</span></h3><button class="icon-btn" onclick="closeCart()">{!! svgi('close') !!}</button></div>
  <div class="drawer-body" id="drawerBody"></div>
  <div id="drawerFoot"></div>
</aside>

<!-- Toast -->
<div class="toast" id="toastEl"><span class="dot"></span><span id="toastMsg"></span></div>

<!-- Footer -->
<footer class="footer"><div class="container"><div class="footer-grid">
  <div><a href="{{ route('store.home') }}" class="logo" style="color:var(--bg)"><div class="logo-mark">Y</div><div class="logo-name" style="color:var(--bg)"><b>YellowTech</b><span style="color:rgba(244,244,242,.6)">Hardware</span></div></a><p style="color:rgba(250,248,242,.6);font-size:13px;line-height:1.6;max-width:280px;margin-top:16px">Premium electronics & hardware, hand-picked and engineered to last.</p><div style="margin-top:20px;display:flex;gap:8px"><input class="input" placeholder="Your email" style="background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.1);color:var(--bg);border-radius:999px;width:auto;flex:1"><button class="btn btn-accent">Subscribe</button></div></div>
  <div><h5>Shop</h5><ul><li><a href="{{ route('store.category','phones') }}">Phones & Tablets</a></li><li><a href="{{ route('store.category','laptops') }}">Laptops</a></li><li><a href="{{ route('store.category','audio') }}">Audio</a></li><li><a href="{{ route('store.category','gaming') }}">Gaming</a></li><li><a href="{{ route('store.category','components') }}">Components</a></li></ul></div>
  <div><h5>Service</h5><ul><li><a href="#">Track Order</a></li><li><a href="#">Returns</a></li><li><a href="#">Warranty</a></li><li><a href="#">Trade-In</a></li></ul></div>
  <div><h5>Company</h5><ul><li><a href="#">About</a></li><li><a href="#">Stores</a></li><li><a href="#">Pro Program</a></li><li><a href="#">Careers</a></li></ul></div>
  <div><h5>Connect</h5><ul><li><a href="#">Instagram</a></li><li><a href="#">YouTube</a></li><li><a href="#">TikTok</a></li><li><a href="#">Newsletter</a></li></ul></div>
</div><div class="footer-base"><span>© 2026 YellowTech Hardware Inc.</span><span>Designed in Brooklyn · Built for everywhere</span></div></div></footer>

<script>
// ── PRODUCT DATA (for cart display) ──────────────────────────────────
const ALL_PRODUCTS = @json(\App\Data\StoreData::products());

// ── CART (localStorage) ───────────────────────────────────────────────
const Cart = {
  key: 'yt_cart',
  get()  { try { return JSON.parse(localStorage.getItem(this.key) || '[]'); } catch(e){ return []; } },
  save(items) { localStorage.setItem(this.key, JSON.stringify(items)); },
  add(product, qty = 1, opts = {}) {
    const items = this.get();
    const k = product.id + '|' + (opts.color||'') + '|' + (opts.variant||'');
    const ex = items.find(i => i.key === k);
    if (ex) { ex.qty += qty; }
    else { items.push({ key: k, id: product.id, name: product.name, price: product.price, image: product.images[0], qty, opts }); }
    this.save(items);
    this.badge();
    showToast(product.name + ' added to cart');
    renderDrawer();
  },
  remove(k) { this.save(this.get().filter(i => i.key !== k)); this.badge(); renderDrawer(); },
  updateQty(k, qty) { const items = this.get(); const i = items.find(x => x.key === k); if(i) { i.qty = qty; this.save(items); } this.badge(); renderDrawer(); },
  count()  { return this.get().reduce((n, i) => n + i.qty, 0); },
  total()  { return this.get().reduce((s, i) => s + i.price * i.qty, 0); },
  clear()  { localStorage.removeItem(this.key); this.badge(); },
  badge()  {
    const n = this.count();
    const el = document.getElementById('cart-badge');
    if (!el) return;
    el.textContent = n;
    el.style.display = n ? 'grid' : 'none';
  },
};

function addToCartById(id, qty, color, variant) {
  const p = ALL_PRODUCTS.find(x => x.id === id);
  if (p) Cart.add(p, qty || 1, { color: color || '', variant: variant || '' });
}

// ── DRAWER ────────────────────────────────────────────────────────────
function openCart()  { document.getElementById('cartDrawer').classList.add('open'); document.getElementById('drawerBg').classList.add('open'); renderDrawer(); }
function closeCart() { document.getElementById('cartDrawer').classList.remove('open'); document.getElementById('drawerBg').classList.remove('open'); }

function renderDrawer() {
  const items = Cart.get();
  const n = Cart.count();
  document.getElementById('drawerCount').textContent = n + ' ' + (n === 1 ? 'item' : 'items');
  const body = document.getElementById('drawerBody');
  const foot = document.getElementById('drawerFoot');
  if (!items.length) {
    body.innerHTML = '<div class="empty" style="padding:40px 0"><h3>Your cart is empty</h3><p>Find something worth saving for.</p><a href="{{ route('store.home') }}" class="btn btn-primary" style="margin-top:16px;display:inline-flex" onclick="closeCart()">Start shopping</a></div>';
    foot.innerHTML = '';
    return;
  }
  body.innerHTML = items.map(l => `
    <div class="cart-line">
      <div class="thumb"><img src="${l.image}" alt=""></div>
      <div class="meta">
        <div class="nm">${l.name}</div>
        <div class="prc">$${l.price.toLocaleString()}</div>
        <div class="qty-mini">
          <button onclick="Cart.updateQty('${l.key}',${Math.max(1,l.qty-1)})">−</button>
          <span>${l.qty}</span>
          <button onclick="Cart.updateQty('${l.key}',${l.qty+1})">+</button>
        </div>
      </div>
      <div class="right">
        <div class="pr">$${(l.price*l.qty).toLocaleString()}</div>
        <button class="rm" onclick="Cart.remove('${l.key}')">Remove</button>
      </div>
    </div>`).join('');
  const sub = Cart.total();
  foot.innerHTML = `
    <div class="drawer-foot">
      <div class="dtotal"><span class="ship">Shipping</span><span>${sub > 99 ? 'Free' : '$8.00'}</span></div>
      <div class="dtotal big"><span>Subtotal</span><span>$${sub.toLocaleString()}</span></div>
      <a href="{{ route('store.cart') }}" class="btn btn-accent btn-lg" style="width:100%;margin-top:8px;display:flex" onclick="closeCart()">View cart &amp; checkout →</a>
      <button class="btn btn-ghost btn-sm" style="width:100%;margin-top:8px" onclick="closeCart()">Continue shopping</button>
    </div>`;
}

// ── TOAST ─────────────────────────────────────────────────────────────
let _tt;
function showToast(msg) {
  const el = document.getElementById('toastEl');
  document.getElementById('toastMsg').textContent = msg;
  el.classList.add('show');
  clearTimeout(_tt);
  _tt = setTimeout(() => el.classList.remove('show'), 2800);
}

// ── LIVE SEARCH ───────────────────────────────────────────────────────
function liveSearch(q) {
  const drop = document.getElementById('srDrop');
  if (!q.trim()) { drop.style.display = 'none'; return; }
  const res = ALL_PRODUCTS.filter(p => p.name.toLowerCase().includes(q.toLowerCase())).slice(0, 6);
  if (!res.length) { drop.style.display = 'none'; return; }
  drop.innerHTML = res.map(p => `<a class="search-result" href="/product/${p.id}"><div class="img"><img src="${p.images[0]}" alt=""></div><div class="nm">${p.name}</div><div class="pr">$${p.price.toLocaleString()}</div></a>`).join('');
  drop.style.display = 'block';
}

// ── INIT ──────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => Cart.badge());
</script>
@yield('scripts')
</body>
</html>
