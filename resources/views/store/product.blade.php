@extends('store.layout')
@section('title', $product['name'] . ' — YellowTech Hardware')

@section('styles')
<style>
.pdp{display:grid;grid-template-columns:1fr 440px;gap:56px;padding:32px 0 80px;align-items:start}
/* Gallery */
.gallery{display:grid;grid-template-columns:72px 1fr;gap:14px;position:sticky;top:140px}
.thumbs{display:flex;flex-direction:column;gap:8px}
.thumb-btn{width:72px;height:72px;border-radius:10px;overflow:hidden;border:2px solid transparent;cursor:pointer;background:var(--bg-2);padding:0;transition:border-color .2s}
.thumb-btn img{width:100%;height:100%;object-fit:cover}
.thumb-btn.active{border-color:var(--ink)}
.main-img-wrap{border-radius:var(--radius-lg);overflow:hidden;background:var(--bg-2);aspect-ratio:1/1}
.main-img-wrap img{width:100%;height:100%;object-fit:cover;transition:opacity .3s}
/* Product info */
.pdp-info{}
.pdp-info .eyebrow{margin-bottom:8px}
.pdp-info h1{margin:0 0 14px;font-size:clamp(26px,3vw,38px);font-weight:700;letter-spacing:-.03em;line-height:1.05}
.rating-bar{display:flex;align-items:center;gap:10px;margin-bottom:20px}
.rating-bar .score{font-family:var(--font-mono);font-size:13px;font-weight:600}
.rating-bar .revs{font-size:13px;color:var(--muted)}
.price-block{display:flex;align-items:baseline;gap:12px;padding:18px 0;border-top:1px solid var(--line);border-bottom:1px solid var(--line);margin-bottom:24px}
.price-block .now{font-size:36px;font-weight:700;letter-spacing:-.025em}
.price-block .was{font-size:18px;color:var(--muted);text-decoration:line-through}
.price-block .save{padding:5px 12px;border-radius:999px;background:color-mix(in srgb,var(--ok) 15%,transparent);color:var(--ok);font-family:var(--font-mono);font-size:11px;letter-spacing:.08em;font-weight:600}
/* Color swatches */
.swatch-label{font-size:13px;font-weight:500;margin-bottom:10px}
.swatches{display:flex;gap:8px;margin-bottom:22px}
.swatch{width:28px;height:28px;border-radius:999px;cursor:pointer;border:2px solid transparent;transition:transform .15s,border-color .15s;position:relative}
.swatch.active{border-color:var(--ink);transform:scale(1.1)}
.swatch::after{content:'';position:absolute;inset:-4px;border-radius:999px;border:1px solid transparent;transition:border-color .15s}
.swatch.active::after{border-color:var(--ink)}
/* Qty */
.qty-wrap{display:flex;align-items:center;gap:16px;margin-bottom:20px}
.qty-ctrl{display:inline-flex;align-items:center;border:1px solid var(--line-2);border-radius:999px;height:46px}
.qty-ctrl button{width:46px;height:44px;border:0;background:transparent;cursor:pointer;font-size:18px;color:var(--ink);display:grid;place-items:center}
.qty-ctrl span{min-width:36px;text-align:center;font-size:15px;font-weight:500;font-family:var(--font-mono)}
.stock-note{font-size:12px;font-family:var(--font-mono);letter-spacing:.06em}
.stock-note.low{color:var(--danger)}
.stock-note.ok{color:var(--ok)}
/* Add CTA */
.add-cta{display:flex;gap:10px;margin-bottom:24px}
.add-cta .main-btn{flex:1;height:52px;border-radius:999px;background:var(--accent);color:var(--ink);font-size:15px;font-weight:600;border:0;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:filter .2s}
.add-cta .main-btn:hover{filter:brightness(.96)}
.add-cta .wish-btn{width:52px;height:52px;border-radius:999px;border:1px solid var(--line-2);background:transparent;display:grid;place-items:center;cursor:pointer;transition:background .2s}
.add-cta .wish-btn:hover{background:var(--bg-2)}
/* Perks */
.perks{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:24px}
.perk{display:flex;align-items:center;gap:8px;font-size:12px;color:var(--muted)}
/* Tabs */
.tabs{display:flex;gap:0;border-bottom:1px solid var(--line);margin-bottom:28px}
.tab-btn{padding:14px 20px;border:0;background:transparent;font-family:inherit;font-size:14px;font-weight:500;color:var(--muted);cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-1px;transition:color .2s,border-color .2s}
.tab-btn.active{color:var(--ink);border-color:var(--ink)}
.tab-pane{display:none;font-size:14px;color:var(--muted);line-height:1.7}
.tab-pane.active{display:block}
.tab-pane p{margin:0 0 12px}
.spec-row{display:grid;grid-template-columns:160px 1fr;gap:8px;padding:10px 0;border-bottom:1px solid var(--line);font-size:13px}
.spec-row:last-child{border-bottom:0}
.spec-row .key{font-weight:500;color:var(--ink)}
/* Reviews */
.review-card{padding:20px 0;border-bottom:1px solid var(--line)}
.review-card:last-child{border-bottom:0}
.review-meta{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px}
.reviewer{font-size:13px;font-weight:500}.review-date{font-size:11px;font-family:var(--font-mono);color:var(--muted)}
.review-body{font-size:14px;color:var(--muted);line-height:1.6}
</style>
@endsection

@section('content')
<div class="container">
  {{-- Breadcrumb --}}
  <div class="crumb">
    <a href="{{ route('store.home') }}">Home</a>
    <span class="sep">/</span>
    <a href="{{ route('store.category', $product['cat']) }}">{{ $cat['name'] ?? 'Shop' }}</a>
    <span class="sep">/</span>
    <span>{{ $product['name'] }}</span>
  </div>

  <div class="pdp">
    {{-- Gallery --}}
    <div class="gallery">
      <div class="thumbs" id="thumbsCol">
        @foreach($product['images'] as $i => $img)
        <button class="thumb-btn {{ $i===0 ? 'active':'' }}" onclick="switchImg('{{ $img }}', this)">
          <img src="{{ $img }}" alt="">
        </button>
        @endforeach
      </div>
      <div class="main-img-wrap">
        <img id="mainImg" src="{{ $product['images'][0] }}" alt="{{ $product['name'] }}">
      </div>
    </div>

    {{-- Info --}}
    <div class="pdp-info">
      <div class="eyebrow">{{ $cat['name'] ?? '' }}</div>
      <h1>{{ $product['name'] }}</h1>

      <div class="rating-bar">
        {!! starsHtml($product['rating'], 15) !!}
        <span class="score">{{ number_format($product['rating'],1) }}</span>
        <span class="revs">({{ number_format($product['reviews']) }} reviews)</span>
      </div>

      @if($product['tag'])
      <span style="display:inline-block;padding:5px 12px;border-radius:999px;background:{{ in_array($product['tag'],['HOT','PRO']) ? 'var(--ink)':'var(--accent)' }};color:{{ in_array($product['tag'],['HOT','PRO']) ? '#fff':'var(--ink)' }};font-family:var(--font-mono);font-size:11px;letter-spacing:.1em;text-transform:uppercase;font-weight:600;margin-bottom:16px">{{ $product['tag'] }}</span>
      @endif

      <div class="price-block">
        <span class="now">${{ number_format($product['price']) }}</span>
        @if($product['was'])<span class="was">${{ number_format($product['was']) }}</span>@endif
        @if($product['was'])<span class="save">Save ${{ number_format($product['was'] - $product['price']) }}</span>@endif
      </div>

      {{-- Color Swatches --}}
      @if(!empty($product['colors']))
      <div>
        <div class="swatch-label">Color: <span id="colorLabel" style="color:var(--muted)">Select a color</span></div>
        <div class="swatches" id="swatchRow">
          @foreach($product['colors'] as $color)
          <div class="swatch" style="background:{{ $color }}" onclick="selectColor('{{ $color }}', this)" title="{{ $color }}"></div>
          @endforeach
        </div>
      </div>
      @endif

      {{-- Quantity --}}
      <div class="qty-wrap">
        <div class="qty-ctrl">
          <button onclick="changeQty(-1)">{!! svgi('minus',16) !!}</button>
          <span id="qtyVal">1</span>
          <button onclick="changeQty(1)">{!! svgi('plus',16) !!}</button>
        </div>
        @if($product['stock'] <= 5)
        <span class="stock-note low">Only {{ $product['stock'] }} left in stock</span>
        @elseif($product['stock'] <= 20)
        <span class="stock-note ok">{!! svgi('check',12,2) !!} {{ $product['stock'] }} in stock</span>
        @else
        <span class="stock-note ok">{!! svgi('check',12,2) !!} In stock</span>
        @endif
      </div>

      {{-- CTA --}}
      <div class="add-cta">
        <button class="main-btn" id="addBtn" onclick="doAddToCart()">
          {!! svgi('cart',18) !!}
          Add to cart — ${{ number_format($product['price']) }}
        </button>
        <button class="wish-btn" title="Save to wishlist">{!! svgi('heart',18) !!}</button>
      </div>

      {{-- Buy now --}}
      <a href="{{ route('store.checkout') }}" class="btn btn-ghost" style="width:100%;display:flex;justify-content:center;margin-bottom:24px">Buy now →</a>

      {{-- Perks --}}
      <div class="perks">
        <div class="perk">{!! svgi('truck',14) !!} Free shipping over $99</div>
        <div class="perk">{!! svgi('refresh',14) !!} 30-day returns</div>
        <div class="perk">{!! svgi('shield',14) !!} 2-year warranty</div>
        <div class="perk">{!! svgi('lock',14) !!} Secure checkout</div>
      </div>

      {{-- Tabs --}}
      <div class="tabs">
        <button class="tab-btn active" onclick="switchTab('overview',this)">Overview</button>
        <button class="tab-btn" onclick="switchTab('specs',this)">Specs</button>
        <button class="tab-btn" onclick="switchTab('reviews',this)">Reviews</button>
        <button class="tab-btn" onclick="switchTab('shipping',this)">Shipping</button>
      </div>

      <div id="tab-overview" class="tab-pane active">
        <p>{{ $product['desc'] }}</p>
        <p>Every YellowTech product is backed by our 2-year manufacturer warranty and 30-day hassle-free return policy. Our expert support team is available 24/7 to assist with setup, troubleshooting, and everything in between.</p>
      </div>

      <div id="tab-specs" class="tab-pane">
        @php
        $specMap = [
          'phones'     => [['Model','Aether Series'],['Display','6.7" Liquid Retina XDR, 2796x1290'],['Processor','A17 Pro chip'],['Storage','256GB – 1TB'],['Battery','Up to 29 hours'],['OS','iOS 18']],
          'laptops'    => [['Processor','M3 Max chip'],['Memory','16GB – 128GB unified'],['Storage','512GB – 8TB SSD'],['Display','14" Liquid Retina XDR'],['Battery','Up to 22 hours'],['OS','macOS Sequoia']],
          'audio'      => [['Driver','40mm dynamic'],['Frequency','20Hz – 20kHz'],['Battery','30 hours'],['Charging','USB-C, 10 min → 3 hr'],['Connectivity','Bluetooth 5.3'],['Noise cancellation','Adaptive ANC']],
          'gaming'     => [['Interface','USB 3.2 / Bluetooth'],['Polling rate','Up to 8000Hz'],['Battery','24 hours'],['Weight','58g'],['Compatibility','PC, Mac, Console'],['RGB','16M color zones']],
          'components' => [['Interface','PCIe 5.0 x16'],['Memory','16GB GDDR7'],['TDP','220W'],['Cooling','Triple fan vapor chamber'],['Outputs','3× DP 2.1, 1× HDMI 2.1'],['Power','2× 16-pin EPS']],
          'wearables'  => [['Case size','45mm'],['Display','Always-on Retina'],['Battery','18 hours'],['GPS','L1, L5 precision'],['Health','ECG, SpO2, Temperature'],['OS','watchOS 11']],
        ];
        $specs = $specMap[$product['cat']] ?? [];
        @endphp
        @foreach($specs as [$k,$v])
        <div class="spec-row"><div class="key">{{ $k }}</div><div>{{ $v }}</div></div>
        @endforeach
      </div>

      <div id="tab-reviews" class="tab-pane">
        @php
        $reviews = [
          ['name'=>'Alex T.', 'rating'=>5, 'date'=>'Apr 2026', 'body'=>'Absolutely incredible build quality. Worth every penny — the performance is in a different league from anything I\'ve used before.'],
          ['name'=>'Sam W.', 'rating'=>5, 'date'=>'Mar 2026', 'body'=>'Fast shipping, arrived perfectly packaged. Setup was seamless and the product exceeded my expectations.'],
          ['name'=>'Jordan M.', 'rating'=>4, 'date'=>'Mar 2026', 'body'=>'Great product overall. Slight learning curve but once dialed in it\'s flawless. Customer support was helpful when I had questions.'],
        ];
        @endphp
        @foreach($reviews as $r)
        <div class="review-card">
          <div class="review-meta">
            <div>
              <div class="reviewer">{{ $r['name'] }}</div>
              {!! starsHtml($r['rating'], 12) !!}
            </div>
            <span class="review-date">{{ $r['date'] }}</span>
          </div>
          <div class="review-body">{{ $r['body'] }}</div>
        </div>
        @endforeach
      </div>

      <div id="tab-shipping" class="tab-pane">
        <p><strong style="color:var(--ink)">Free standard shipping</strong> on all orders over $99. Arrives in 3–5 business days.</p>
        <p><strong style="color:var(--ink)">Express shipping</strong> available at checkout for $14.99. Arrives in 1–2 business days.</p>
        <p><strong style="color:var(--ink)">30-day returns:</strong> Return any item in its original condition within 30 days for a full refund. No questions asked.</p>
        <p><strong style="color:var(--ink)">Warranty:</strong> All products include a 2-year manufacturer warranty covering defects in materials and workmanship.</p>
      </div>
    </div>
  </div>

  {{-- Related Products --}}
  @if(count($related))
  <div class="section" style="padding-top:0;border-top:1px solid var(--line);margin-top:0">
    <div class="section-head">
      <div><div class="eyebrow" style="margin-bottom:8px">You might also like</div><h2>Related products</h2></div>
      <a href="{{ route('store.category', $product['cat']) }}" class="btn btn-ghost">See all →</a>
    </div>
    <div class="grid-products">
      @foreach($related as $p)
      <a href="{{ route('store.product',$p['id']) }}" class="product-card">
        <div class="media">
          <img src="{{ $p['images'][0] }}" alt="{{ $p['name'] }}" loading="lazy">
          @if($p['tag'])
          <span class="ptag {{ in_array($p['tag'],['HOT','PRO']) ? 'hot':'' }}">{{ $p['tag'] }}</span>
          @endif
          <button class="quick" onclick="event.preventDefault();addToCartById('{{ $p['id'] }}',1,'','')" title="Quick add">{!! svgi('plus',16) !!}</button>
        </div>
        <div class="body">
          <div class="pcat">{{ $cat['name'] ?? '' }}</div>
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
  @endif
</div>
@endsection

@section('scripts')
<script>
const PRODUCT_ID = '{{ $product['id'] }}';
let selectedColor = '';
let qty = 1;

function switchImg(src, btn) {
  document.getElementById('mainImg').style.opacity = '0';
  setTimeout(() => {
    document.getElementById('mainImg').src = src;
    document.getElementById('mainImg').style.opacity = '1';
  }, 150);
  document.querySelectorAll('.thumb-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
}

function selectColor(color, el) {
  selectedColor = color;
  document.getElementById('colorLabel').textContent = color;
  document.querySelectorAll('.swatch').forEach(s => s.classList.remove('active'));
  el.classList.add('active');
}

function changeQty(delta) {
  qty = Math.max(1, qty + delta);
  document.getElementById('qtyVal').textContent = qty;
}

function doAddToCart() {
  addToCartById(PRODUCT_ID, qty, selectedColor, '');
  openCart();
}

function switchTab(name, btn) {
  document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.getElementById('tab-' + name).classList.add('active');
  btn.classList.add('active');
}
</script>
@endsection
