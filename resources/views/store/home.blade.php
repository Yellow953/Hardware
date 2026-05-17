@extends('store.layout')
@section('title', 'YellowTech Hardware — Premium Electronics')

@section('styles')
<style>
/* ── Hero ─────────────────────────────────────────────────────── */
.hero{display:grid;grid-template-columns:1fr 380px;gap:16px;padding:24px 0 0}
.hero-main{border-radius:var(--radius-lg);overflow:hidden;position:relative;background:linear-gradient(135deg,#1A1A2E 0%,#16213E 50%,#0F3460 100%);min-height:480px;display:flex;flex-direction:column;justify-content:flex-end;padding:48px}
.hero-main::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse 80% 60% at 70% 40%,rgba(255,212,0,.12),transparent),radial-gradient(ellipse 40% 40% at 30% 80%,rgba(179,58,26,.15),transparent);pointer-events:none}
.hero-main img.bg{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.28;mix-blend-mode:luminosity}
.hero-main .content{position:relative;z-index:2;max-width:520px}
.hero-main .eyebrow{color:var(--accent);margin-bottom:12px}
.hero-main h1{margin:0 0 16px;font-size:clamp(36px,4.5vw,58px);line-height:1.0;font-weight:700;letter-spacing:-.03em;color:#fff}
.hero-main h1 em{font-style:normal;color:var(--accent)}
.hero-main p{margin:0 0 28px;font-size:16px;color:rgba(255,255,255,.7);line-height:1.55;max-width:380px}
.hero-stack{display:flex;flex-direction:column;gap:16px}
.hero-card{border-radius:var(--radius-lg);overflow:hidden;position:relative;flex:1;min-height:0;display:flex;flex-direction:column;justify-content:flex-end;padding:24px}
.hero-card img.bg{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.35;mix-blend-mode:luminosity}
.hero-card .content{position:relative;z-index:2}
.hero-card .eyebrow{color:rgba(255,255,255,.7);margin-bottom:6px}
.hero-card h3{margin:0 0 12px;font-size:22px;font-weight:700;color:#fff;letter-spacing:-.02em;line-height:1.1}
/* ── Values ───────────────────────────────────────────────────── */
.values-strip{padding:24px 0}
/* ── Categories Bento ─────────────────────────────────────────── */
.cat-bento{display:grid;grid-template-columns:repeat(3,1fr);grid-template-rows:220px 220px;gap:16px}
.cat-tile{border-radius:var(--radius-lg);overflow:hidden;position:relative;display:flex;flex-direction:column;justify-content:flex-end;padding:24px;cursor:pointer;text-decoration:none;color:inherit;background:#1a1a1a}
.cat-tile img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .5s}
.cat-tile:hover img{transform:scale(1.05)}
.cat-tile::after{content:'';position:absolute;inset:0;background:linear-gradient(0deg,rgba(10,10,10,.75) 0%,rgba(10,10,10,.1) 55%,transparent 100%)}
.cat-tile .info{position:relative;z-index:2}
.cat-tile .info .mono{color:rgba(255,255,255,.55);font-size:10px;letter-spacing:.14em;text-transform:uppercase;font-family:'JetBrains Mono',monospace}
.cat-tile .info h3{margin:4px 0 0;font-size:18px;font-weight:700;color:#fff;letter-spacing:-.02em}
.cat-tile.wide{grid-column:span 2}
/* ── Deal Countdown ───────────────────────────────────────────── */
.deal-section{background:var(--ink);border-radius:var(--radius-lg);overflow:hidden;display:grid;grid-template-columns:1fr 1fr;min-height:480px}
.deal-img{background:var(--bg-2);position:relative;overflow:hidden}
.deal-img img{width:100%;height:100%;object-fit:cover}
.deal-content{padding:56px 48px;display:flex;flex-direction:column;justify-content:center;color:var(--bg)}
.deal-content .eyebrow{color:var(--accent)}
.deal-content h2{margin:12px 0 8px;font-size:clamp(28px,3vw,42px);font-weight:700;letter-spacing:-.03em;line-height:1.05;color:#fff}
.deal-content .desc{color:rgba(244,244,242,.65);font-size:15px;line-height:1.6;margin:0 0 28px}
.clock{display:flex;gap:16px;margin-bottom:28px}
.clock-unit{text-align:center}
.clock-unit .num{font-family:var(--font-mono);font-size:40px;font-weight:600;color:var(--accent);line-height:1;min-width:52px}
.clock-unit .lab{font-family:var(--font-mono);font-size:9px;letter-spacing:.14em;text-transform:uppercase;color:rgba(244,244,242,.4);margin-top:4px}
.clock-sep{font-family:var(--font-mono);font-size:32px;color:rgba(244,244,242,.3);align-self:flex-start;padding-top:4px}
.deal-price-row{display:flex;align-items:baseline;gap:14px;margin-bottom:28px}
.deal-price{font-size:36px;font-weight:700;color:#fff;letter-spacing:-.02em}
.deal-was{font-size:18px;color:rgba(244,244,242,.4);text-decoration:line-through}
.deal-save{padding:6px 14px;border-radius:999px;background:var(--danger);color:#fff;font-family:var(--font-mono);font-size:12px;letter-spacing:.08em;text-transform:uppercase}
/* ── Editorial ────────────────────────────────────────────────── */
.editorial{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.ed-card{border-radius:var(--radius-lg);overflow:hidden;position:relative;min-height:320px;display:flex;flex-direction:column;justify-content:flex-end;padding:36px;text-decoration:none;color:inherit}
.ed-card img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.ed-card::after{content:'';position:absolute;inset:0;background:linear-gradient(0deg,rgba(10,10,10,.8) 0%,rgba(10,10,10,.2) 60%,transparent 100%)}
.ed-card .content{position:relative;z-index:2}
.ed-card .eyebrow{color:rgba(255,255,255,.55);margin-bottom:8px}
.ed-card h3{margin:0 0 10px;font-size:28px;font-weight:700;color:#fff;letter-spacing:-.02em}
.ed-card p{margin:0 0 18px;font-size:14px;color:rgba(255,255,255,.65);line-height:1.5;max-width:320px}
/* ── Brands ───────────────────────────────────────────────────── */
.brands{border:1px solid var(--line);border-radius:var(--radius-lg);padding:36px;display:flex;align-items:center;justify-content:space-around;flex-wrap:wrap;gap:24px}
.brand-name{font-family:var(--font-mono);font-size:14px;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:var(--muted-2);transition:color .2s;cursor:default}
.brand-name:hover{color:var(--ink)}
</style>
@endsection

@section('content')

{{-- Hero --}}
<div class="container">
<div class="hero">
  {{-- Main hero --}}
  <div class="hero-main">
    <img class="bg" src="https://images.unsplash.com/photo-1592750475338-74b7b21085ab?w=1200&q=80&auto=format&fit=crop" alt="">
    <div class="content">
      <div class="eyebrow">New arrival · Aether 15 Pro</div>
      <h1>Forged in<br><em>Titanium.</em></h1>
      <p>Grade-5 titanium chassis. 6.7" Liquid Retina XDR. The toughest phone we've ever made.</p>
      <div style="display:flex;gap:12px;flex-wrap:wrap">
        <a href="{{ route('store.product','p-01') }}" class="btn btn-accent btn-lg">Shop Now →</a>
        <a href="{{ route('store.category','phones') }}" class="btn btn-lg" style="background:rgba(255,255,255,.1);color:#fff;border-color:rgba(255,255,255,.2)">Explore Phones</a>
      </div>
    </div>
  </div>

  {{-- Promo stack --}}
  <div class="hero-stack">
    <div class="hero-card" style="background:linear-gradient(135deg,#B33A1A,#7A2410)">
      <img class="bg" src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600&q=80&auto=format&fit=crop" alt="">
      <div class="content">
        <div class="eyebrow">Audio · Deal of the week</div>
        <h3>Halo Over-Ear<br>ANC Headphones</h3>
        <a href="{{ route('store.product','a-01') }}" class="btn btn-sm" style="background:rgba(255,255,255,.15);color:#fff;border-color:rgba(255,255,255,.25)">Shop $349 →</a>
      </div>
    </div>
    <div class="hero-card" style="background:linear-gradient(135deg,#2C4A6B,#1A2D43)">
      <img class="bg" src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=600&q=80&auto=format&fit=crop" alt="">
      <div class="content">
        <div class="eyebrow">Laptops · New</div>
        <h3>Mesa 14 Pro<br>M3 Max · 22-hr battery</h3>
        <a href="{{ route('store.product','l-01') }}" class="btn btn-sm" style="background:rgba(255,255,255,.15);color:#fff;border-color:rgba(255,255,255,.25)">Shop $2,499 →</a>
      </div>
    </div>
  </div>
</div>
</div>

{{-- Values --}}
<div class="container values-strip">
  <div class="values">
    <div class="value"><div class="ico">{!! svgi('truck',22) !!}</div><div><h4>Free Shipping</h4><p>On all orders over $99</p></div></div>
    <div class="value"><div class="ico">{!! svgi('refresh',22) !!}</div><div><h4>30-Day Returns</h4><p>No questions asked</p></div></div>
    <div class="value"><div class="ico">{!! svgi('shield',22) !!}</div><div><h4>2-Year Warranty</h4><p>On every product</p></div></div>
    <div class="value"><div class="ico">{!! svgi('headset',22) !!}</div><div><h4>Pro Support</h4><p>24/7 expert help</p></div></div>
  </div>
</div>

{{-- Categories --}}
<div class="container section">
  <div class="section-head">
    <div><div class="eyebrow" style="margin-bottom:8px">Browse by category</div><h2>Find your<br>perfect gear</h2></div>
    <a href="{{ route('store.shop') }}" class="btn btn-ghost">All products →</a>
  </div>
  <div class="cat-bento">
    @php
    $tiles = [
      ['id'=>'phones',     'label'=>'Phones & Tablets', 'count'=>142, 'img'=>'1592750475338-74b7b21085ab', 'wide'=>true],
      ['id'=>'audio',      'label'=>'Audio',            'count'=>73,  'img'=>'1505740420928-5e560c06d30e', 'wide'=>false],
      ['id'=>'laptops',    'label'=>'Laptops',          'count'=>86,  'img'=>'1517336714731-489689fd1ca8', 'wide'=>false],
      ['id'=>'gaming',     'label'=>'Gaming',           'count'=>64,  'img'=>'1606144042614-b2417e99c4e3', 'wide'=>false],
      ['id'=>'components', 'label'=>'PC Components',    'count'=>198, 'img'=>'1518770660439-4636190af475', 'wide'=>false],
      ['id'=>'wearables',  'label'=>'Wearables',        'count'=>41,  'img'=>'1546435770-a3e426bf472b',   'wide'=>true],
    ];
    @endphp
    @foreach($tiles as $tile)
    <a href="{{ route('store.category', $tile['id']) }}" class="cat-tile {{ $tile['wide'] ? 'wide' : '' }}">
      <img src="https://images.unsplash.com/photo-{{ $tile['img'] }}?w=800&q=80&auto=format&fit=crop" alt="{{ $tile['label'] }}">
      <div class="info">
        <div class="mono">{{ $tile['count'] }} products</div>
        <h3>{{ $tile['label'] }}</h3>
      </div>
    </a>
    @endforeach
  </div>
</div>

{{-- Featured Products --}}
<div class="container section" style="padding-top:0">
  <div class="section-head">
    <div><div class="eyebrow" style="margin-bottom:8px">New arrivals</div><h2>Featured picks</h2></div>
    <a href="{{ route('store.shop') }}" class="btn btn-ghost">View all →</a>
  </div>
  <div class="grid-products">
    @foreach($featured as $p)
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
</div>

{{-- Deal of the Week --}}
<div class="container" style="padding-bottom:80px">
  <div class="deal-section">
    <div class="deal-img">
      <img src="{{ $deal['images'][0] }}" alt="{{ $deal['name'] }}">
    </div>
    <div class="deal-content">
      <div class="eyebrow">Deal of the week</div>
      <h2>{{ $deal['name'] }}</h2>
      <p class="desc">{{ $deal['desc'] }}</p>
      <div class="clock">
        <div class="clock-unit"><div class="num" id="cd-h">12</div><div class="lab">Hours</div></div>
        <div class="clock-sep">:</div>
        <div class="clock-unit"><div class="num" id="cd-m">00</div><div class="lab">Mins</div></div>
        <div class="clock-sep">:</div>
        <div class="clock-unit"><div class="num" id="cd-s">00</div><div class="lab">Secs</div></div>
      </div>
      <div class="deal-price-row">
        <span class="deal-price">${{ number_format($deal['price']) }}</span>
        @if($deal['was'])<span class="deal-was">${{ number_format($deal['was']) }}</span>@endif
        @if($deal['was'])<span class="deal-save">SAVE ${{ number_format($deal['was'] - $deal['price']) }}</span>@endif
      </div>
      <div style="display:flex;gap:12px">
        <button class="btn btn-accent btn-lg" onclick="addToCartById('{{ $deal['id'] }}',1,'','')">Add to cart</button>
        <a href="{{ route('store.product',$deal['id']) }}" class="btn btn-lg" style="background:rgba(255,255,255,.08);color:#fff;border-color:rgba(255,255,255,.15)">View product</a>
      </div>
    </div>
  </div>
</div>

{{-- Editorial --}}
<div class="container" style="padding-bottom:80px">
  <div class="editorial">
    <a href="{{ route('store.category','components') }}" class="ed-card">
      <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=900&q=80&auto=format&fit=crop" alt="">
      <div class="content">
        <div class="eyebrow">Build your rig</div>
        <h3>PC Components<br>& Beyond</h3>
        <p>GPUs, CPUs, motherboards and SSDs — everything to build or upgrade your workstation.</p>
        <span class="btn btn-accent btn-sm" style="display:inline-flex">Browse Components →</span>
      </div>
    </a>
    <a href="#" class="ed-card">
      <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?w=900&q=80&auto=format&fit=crop" alt="">
      <div class="content">
        <div class="eyebrow">For professionals</div>
        <h3>YellowTech<br>Pro Program</h3>
        <p>Exclusive discounts, dedicated account management and priority shipping for businesses.</p>
        <span class="btn btn-sm" style="display:inline-flex;background:rgba(255,255,255,.15);color:#fff;border-color:rgba(255,255,255,.25)">Learn More →</span>
      </div>
    </a>
  </div>
</div>

{{-- Popular Products --}}
<div class="container section" style="padding-top:0">
  <div class="section-head">
    <div><div class="eyebrow" style="margin-bottom:8px">Top rated</div><h2>Popular right now</h2></div>
    <a href="{{ route('store.shop','?sort=rating') }}" class="btn btn-ghost">See more →</a>
  </div>
  <div class="grid-products">
    @foreach($popular as $p)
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
</div>

{{-- Brand Families --}}
<div class="container" style="padding-bottom:80px">
  <div class="brands">
    @foreach(['AETHER','MESA AIR','HALO','FORGE','APEX','SLATE','VAULT','TITAN'] as $b)
    <div class="brand-name">{{ $b }}</div>
    @endforeach
  </div>
</div>

@endsection

@section('scripts')
<script>
// Countdown timer — resets to 12h from page load
(function(){
  const end = Date.now() + 12 * 3600 * 1000;
  function tick(){
    const diff = Math.max(0, end - Date.now());
    const h = Math.floor(diff/3600000);
    const m = Math.floor((diff%3600000)/60000);
    const s = Math.floor((diff%60000)/1000);
    const pad = n => String(n).padStart(2,'0');
    const hEl = document.getElementById('cd-h');
    const mEl = document.getElementById('cd-m');
    const sEl = document.getElementById('cd-s');
    if(hEl) hEl.textContent = pad(h);
    if(mEl) mEl.textContent = pad(m);
    if(sEl) sEl.textContent = pad(s);
    if(diff > 0) requestAnimationFrame(tick);
  }
  tick();
})();
</script>
@endsection
