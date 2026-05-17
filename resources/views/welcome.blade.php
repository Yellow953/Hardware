<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>YellowTech Hardware — Premium Electronics</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter+Tight:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{--bg:#FFFFFF;--bg-2:#F4F4F2;--surface:#FFFFFF;--ink:#111111;--ink-2:#262624;--muted:#6B6A66;--muted-2:#A1A09B;--line:#ECECE8;--line-2:#DEDDD8;--accent:#FFD400;--accent-ink:#111111;--accent-shadow:rgba(255,212,0,.35);--danger:#B33A1A;--ok:#1F6F47;--radius-sm:6px;--radius:10px;--radius-lg:18px;--shadow-card:0 1px 0 rgba(20,19,14,.04),0 8px 24px -16px rgba(20,19,14,.18);--shadow-pop:0 24px 60px -24px rgba(20,19,14,.25);--font-sans:'Inter Tight',system-ui,-apple-system,sans-serif;--font-mono:'JetBrains Mono',ui-monospace,monospace}
*{box-sizing:border-box}html,body{margin:0;padding:0;background:var(--bg);color:var(--ink);font-family:var(--font-sans);-webkit-font-smoothing:antialiased}
a{color:inherit;text-decoration:none}button{font-family:inherit;cursor:pointer}img{display:block;max-width:100%}
.mono{font-family:var(--font-mono);letter-spacing:.02em}
.eyebrow{font-family:var(--font-mono);font-size:11px;text-transform:uppercase;letter-spacing:.12em;color:var(--muted)}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;height:44px;padding:0 22px;border-radius:999px;border:1px solid transparent;font-size:14px;font-weight:500;letter-spacing:-.005em;transition:transform .15s,background .2s,border-color .2s,color .2s;white-space:nowrap}
.btn:active{transform:translateY(1px)}
.btn-primary{background:var(--ink);color:var(--bg)}.btn-primary:hover{background:#000}
.btn-accent{background:var(--accent);color:var(--ink);box-shadow:0 8px 28px -10px var(--accent-shadow)}.btn-accent:hover{filter:brightness(.96)}
.btn-ghost{background:transparent;color:var(--ink);border-color:var(--line-2)}.btn-ghost:hover{background:var(--bg-2)}
.btn-sm{height:36px;padding:0 16px;font-size:13px}.btn-lg{height:52px;padding:0 28px;font-size:15px}
.input{height:44px;padding:0 16px;border-radius:999px;border:1px solid var(--line-2);background:var(--surface);font-family:inherit;font-size:14px;color:var(--ink);outline:none}.input:focus{border-color:var(--ink)}
.card{background:var(--surface);border-radius:var(--radius-lg);border:1px solid var(--line)}
.container{max-width:1320px;margin:0 auto;padding:0 32px}
.topbar{background:var(--ink);color:var(--bg-2);font-family:var(--font-mono);font-size:11px;letter-spacing:.08em;text-transform:uppercase}
.topbar-inner{display:flex;align-items:center;justify-content:space-between;height:36px}
.topbar a,.topbar span{opacity:.85}.topbar a:hover{color:var(--accent);opacity:1}
.header{position:sticky;top:0;z-index:50;background:rgba(255,255,255,.92);backdrop-filter:saturate(140%) blur(14px);-webkit-backdrop-filter:saturate(140%) blur(14px);border-bottom:1px solid var(--line)}
.header-inner{display:grid;grid-template-columns:auto 1fr auto;align-items:center;gap:32px;height:76px}
.logo{display:flex;align-items:center;gap:10px;font-weight:600;font-size:18px;letter-spacing:-.02em}
.logo-mark{width:32px;height:32px;border-radius:8px;background:var(--accent);display:grid;place-items:center;font-weight:700;font-size:15px;color:var(--ink)}
.logo-name b{font-weight:700}.logo-name span{color:var(--muted);font-weight:400;margin-left:2px}
.nav{display:flex;align-items:center;gap:28px}.nav a{font-size:14px;color:var(--ink-2);transition:color .2s;position:relative;padding:6px 0}.nav a:hover{color:var(--ink)}
.nav a.active::after{content:'';position:absolute;left:0;right:0;bottom:-2px;height:2px;background:var(--accent);border-radius:2px}
.header-actions{display:flex;align-items:center;gap:6px}
.icon-btn{width:40px;height:40px;display:grid;place-items:center;border-radius:999px;border:1px solid transparent;background:transparent;color:var(--ink);position:relative}.icon-btn:hover{background:var(--bg-2)}
.icon-btn .badge{position:absolute;top:2px;right:2px;min-width:18px;height:18px;border-radius:999px;background:var(--accent);color:var(--ink);font-size:10px;font-weight:700;display:grid;place-items:center;padding:0 4px;border:2px solid var(--bg)}
.header-search{display:flex;align-items:center;gap:10px;height:44px;padding:0 8px 0 18px;border-radius:999px;background:var(--surface);border:1px solid var(--line);flex:1;max-width:460px;position:relative}
.header-search input{flex:1;border:0;background:transparent;font-family:inherit;font-size:14px;color:var(--ink);outline:none}.header-search input::placeholder{color:var(--muted-2)}
.header-search .search-go{height:32px;padding:0 14px;border-radius:999px;border:0;background:var(--ink);color:var(--bg);font-size:12px;font-family:var(--font-mono);letter-spacing:.06em;text-transform:uppercase}
.search-results{position:absolute;top:56px;left:0;right:0;background:var(--surface);border:1px solid var(--line);border-radius:var(--radius-lg);box-shadow:var(--shadow-pop);padding:12px;z-index:60;max-height:420px;overflow-y:auto}
.search-result{display:flex;align-items:center;gap:12px;padding:10px;border-radius:10px;cursor:pointer}.search-result:hover{background:var(--bg-2)}
.search-result .img{width:40px;height:40px;border-radius:8px;background:var(--bg-2);overflow:hidden;flex-shrink:0}.search-result .img img{width:100%;height:100%;object-fit:cover}
.search-result .nm{font-size:13px;font-weight:500;flex:1}.search-result .pr{font-size:13px;color:var(--muted)}
.section{padding:80px 0}
.section-head{display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:32px;gap:24px}
.section-head h2{margin:0;font-size:clamp(28px,3vw,40px);letter-spacing:-.02em;font-weight:600;line-height:1.05}
.product-card{display:flex;flex-direction:column;background:var(--surface);border:1px solid var(--line);border-radius:var(--radius-lg);overflow:hidden;transition:border-color .2s;position:relative;cursor:pointer}
.product-card:hover{border-color:var(--line-2)}
.product-card .media{aspect-ratio:1/1;background:var(--bg-2);position:relative;overflow:hidden}
.product-card .media img{width:100%;height:100%;object-fit:cover;transition:transform .5s}.product-card:hover .media img{transform:scale(1.03)}
.product-card .body{padding:18px 18px 20px;display:flex;flex-direction:column;gap:6px}
.product-card .cat{font-family:var(--font-mono);font-size:10px;letter-spacing:.12em;text-transform:uppercase;color:var(--muted)}
.product-card .name{font-size:15px;font-weight:500;line-height:1.3;letter-spacing:-.01em;min-height:40px}
.product-card .price-row{display:flex;align-items:baseline;gap:8px;margin-top:6px}
.product-card .price{font-weight:600;font-size:16px}.product-card .price-old{color:var(--muted);text-decoration:line-through;font-size:13px}
.product-card .tag{position:absolute;top:14px;left:14px;padding:5px 9px;border-radius:999px;font-family:var(--font-mono);font-size:10px;letter-spacing:.1em;text-transform:uppercase;font-weight:600;background:var(--accent);color:var(--ink)}
.product-card .tag.hot{background:var(--ink);color:var(--bg)}
.product-card .quick{position:absolute;top:14px;right:14px;width:36px;height:36px;border-radius:999px;background:var(--surface);border:1px solid var(--line);display:grid;place-items:center;opacity:0;transform:translateY(-4px);transition:opacity .2s,transform .2s}
.product-card:hover .quick{opacity:1;transform:translateY(0)}
.product-card .add-row{display:flex;border-top:1px solid var(--line);margin-top:16px}
.product-card .add-row button{flex:1;height:46px;background:transparent;border:0;font-family:inherit;font-size:13px;color:var(--ink);transition:background .2s}.product-card .add-row button:hover{background:var(--bg-2)}
.product-card .add-row .add{font-weight:600}
.grid-products{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:24px}
.hero{display:grid;grid-template-columns:1.55fr 1fr;gap:16px;padding-top:28px}
.hero .promo-main{position:relative;border-radius:28px;overflow:hidden;min-height:540px;color:#FFF;background-color:#2A0F5C;background-image:url('https://images.unsplash.com/photo-1605236453806-6ff36851218e?w=1400&q=85&auto=format&fit=crop');background-size:cover;background-position:70% center;isolation:isolate;display:flex;flex-direction:column;justify-content:space-between}
.hero .promo-main::before{content:'';position:absolute;inset:0;background:linear-gradient(95deg,rgba(42,15,92,.97) 0%,rgba(61,26,126,.92) 38%,rgba(94,46,170,.55) 62%,rgba(94,46,170,.15) 100%),radial-gradient(70% 80% at 0% 50%,rgba(255,212,0,.08),transparent 60%);z-index:1}
.hero .promo-main>*{position:relative;z-index:2}
.hero .promo-main .copy{padding:48px 48px 0;max-width:58%}
.hero .promo-main .copy .eyebrow{color:var(--accent);letter-spacing:.14em}
.hero .promo-main h1{margin:18px 0 16px;font-size:clamp(42px,4.4vw,68px);line-height:.98;letter-spacing:-.035em;font-weight:600;color:#FFF}
.hero .promo-main h1 em{font-style:normal;background:linear-gradient(90deg,var(--accent),#FFA200);-webkit-background-clip:text;background-clip:text;color:transparent}
.hero .promo-main p{font-size:15px;line-height:1.55;color:rgba(255,255,255,.78);max-width:380px;margin:0 0 24px}
.hero .promo-main .actions{display:flex;gap:10px;padding:0 48px 48px}
.hero .promo-main .price-tag{position:absolute;right:48px;top:48px;font-family:var(--font-mono);text-align:right;z-index:3}
.hero .promo-main .price-tag .pre{color:rgba(255,255,255,.6);font-size:10px;letter-spacing:.18em;text-transform:uppercase}
.hero .promo-main .price-tag .val{color:var(--accent);font-size:30px;font-weight:600;letter-spacing:-.02em}
.hero .promo-stack{display:grid;grid-template-rows:1fr 1fr;gap:16px}
.promo-mini{border-radius:24px;padding:28px;position:relative;overflow:hidden;display:flex;flex-direction:column;justify-content:space-between;min-height:262px;background-size:cover;background-position:right center;isolation:isolate;cursor:pointer}
.promo-mini::before{content:'';position:absolute;inset:0;z-index:1}
.promo-mini>*{position:relative;z-index:2}
.promo-mini.coral{background-image:url('https://images.unsplash.com/photo-1583394838336-acd977736f90?w=900&q=85&auto=format&fit=crop');color:#2A0F0A}
.promo-mini.coral::before{background:linear-gradient(95deg,rgba(255,196,178,.97) 0%,rgba(244,154,130,.92) 40%,rgba(233,121,97,.55) 65%,rgba(233,121,97,.05) 100%)}
.promo-mini.cobalt{background-image:url('https://images.unsplash.com/photo-1593305841991-05c297ba4575?w=900&q=85&auto=format&fit=crop');color:#FFF}
.promo-mini.cobalt::before{background:linear-gradient(95deg,rgba(45,78,224,.97) 0%,rgba(79,123,255,.92) 40%,rgba(79,123,255,.5) 65%,rgba(79,123,255,.05) 100%)}
.promo-mini h3{margin:10px 0 6px;font-size:24px;letter-spacing:-.02em;line-height:1.1;font-weight:600;max-width:72%}
.promo-mini .eyebrow{font-family:var(--font-mono);font-size:10px;letter-spacing:.14em;text-transform:uppercase;font-weight:500}
.promo-mini.coral .eyebrow{color:rgba(42,15,10,.68)}.promo-mini.cobalt .eyebrow{color:rgba(255,255,255,.72)}
.promo-mini p{margin:0;font-size:13px;max-width:65%;line-height:1.5}
.promo-mini.coral p{color:rgba(42,15,10,.66)}.promo-mini.cobalt p{color:rgba(255,255,255,.74)}
.promo-mini .arrow{width:44px;height:44px;border-radius:999px;display:grid;place-items:center;align-self:flex-start;margin-top:14px;transition:transform .25s}
.promo-mini.coral .arrow{background:#2A0F0A;color:#FFC4B2}.promo-mini.cobalt .arrow{background:var(--accent);color:var(--ink)}
.promo-mini:hover .arrow{transform:translate(2px,-2px) rotate(-12deg)}
.mini-img{position:absolute;right:0;bottom:0;object-fit:contain;max-height:80%;pointer-events:none}
.values{display:grid;grid-template-columns:repeat(4,1fr);gap:24px;padding:32px;background:var(--surface);border:1px solid var(--line);border-radius:var(--radius-lg)}
.value{display:flex;align-items:center;gap:14px}
.value .ico{width:44px;height:44px;border-radius:12px;background:var(--bg-2);display:grid;place-items:center;color:var(--ink)}
.value h4{margin:0;font-size:14px;font-weight:600;letter-spacing:-.01em}.value p{margin:2px 0 0;font-size:12px;color:var(--muted)}
.cat-bento{display:grid;grid-template-columns:repeat(3,1fr);grid-auto-rows:240px;gap:14px}
.cat-card{position:relative;overflow:hidden;background:var(--surface);border:1px solid var(--line);border-radius:20px;cursor:pointer;transition:border-color .25s;display:flex;flex-direction:column;justify-content:space-between;padding:24px;isolation:isolate}
.cat-card:hover{border-color:var(--ink)}.cat-card:hover .cat-bg{transform:scale(1.04)}.cat-card:hover .cat-go{background:var(--accent);color:var(--ink);transform:rotate(-45deg)}
.cat-card .cat-bg{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:-1;transition:transform .5s}
.cat-card .cat-bg-tint{position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,0) 35%,rgba(17,17,17,.78) 100%);z-index:-1}
.cat-card .cat-top{display:flex;justify-content:space-between;align-items:flex-start;z-index:1}
.cat-card .cat-count{display:inline-flex;padding:5px 11px;border-radius:999px;background:rgba(255,255,255,.94);color:var(--ink);font-family:var(--font-mono);font-size:10px;letter-spacing:.08em;text-transform:uppercase;font-weight:500;white-space:nowrap}
.cat-card .cat-go{width:40px;height:40px;border-radius:999px;background:rgba(255,255,255,.94);color:var(--ink);display:grid;place-items:center;transition:all .25s}
.cat-card .cat-bottom{z-index:1;color:var(--bg)}
.cat-card .cat-meta{font-family:var(--font-mono);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:rgba(244,244,242,.72);margin-bottom:6px}
.cat-card .cat-name{font-size:24px;font-weight:600;letter-spacing:-.02em;line-height:1.05;color:var(--bg)}
.cat-card.lede{background:var(--ink);color:var(--bg);padding:32px;cursor:default}.cat-card.lede:hover{border-color:var(--line)}
.cat-card.lede .eyebrow{color:var(--accent);margin-bottom:14px}
.cat-card.lede h2{margin:0;font-size:clamp(24px,2.2vw,32px);font-weight:600;letter-spacing:-.025em;line-height:1.1}
.cat-card.lede h2 em{font-style:normal;color:var(--accent)}
.cat-card.lede p{color:rgba(244,244,242,.6);font-size:13px;line-height:1.55;margin:16px 0 0}
.cat-card.lede .lede-foot{display:inline-flex;align-items:center;gap:8px;font-family:var(--font-mono);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--accent)}
.cat-card.lede .lede-foot .dot{width:6px;height:6px;border-radius:999px;background:var(--accent);animation:pulse 1.6s ease-in-out infinite}
@keyframes pulse{0%,100%{opacity:.4}50%{opacity:1}}
.cat-bento .span-lede{grid-column:1;grid-row:span 2}.cat-bento .span-tile-2-1{grid-column:2;grid-row:1}.cat-bento .span-tile-3-1{grid-column:3;grid-row:1}
.cat-bento .span-tile-2-2{grid-column:2;grid-row:2}.cat-bento .span-tile-3-2{grid-column:3;grid-row:2}
.cat-bento .span-wide-r3{grid-column:1/span 2;grid-row:3}.cat-bento .span-tile-3-3{grid-column:3;grid-row:3}
.brands{border-top:1px solid var(--line);border-bottom:1px solid var(--line);padding:48px 0;margin:56px 0}
.brands-head{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:32px;gap:24px}
.brands-head h3{margin:0;font-size:22px;letter-spacing:-.02em;font-weight:600}.brands-head p{color:var(--muted);font-size:13px;margin:0}
.brand-grid{display:grid;grid-template-columns:repeat(8,1fr);gap:8px}
.brand-tile{height:84px;display:grid;place-items:center;border:1px solid var(--line);border-radius:14px;background:var(--surface);color:var(--ink);transition:all .25s;cursor:pointer}
.brand-tile:hover{border-color:var(--ink);transform:translateY(-2px)}.brand-tile svg{display:block}
.dotw{display:grid;grid-template-columns:1fr 1.5fr;background:var(--surface);border:1px solid var(--line);border-radius:24px;overflow:hidden}
.dotw .left{padding:40px;background:var(--ink);color:var(--bg);display:flex;flex-direction:column;justify-content:space-between;min-height:360px}
.dotw .left .eyebrow{color:var(--accent)}.dotw .left h3{margin:12px 0 16px;font-size:36px;letter-spacing:-.02em;line-height:1.05;font-weight:600}.dotw .left p{color:rgba(244,244,242,.7);font-size:14px;max-width:320px}
.dotw .countdown{display:flex;gap:10px;margin:24px 0}
.dotw .cd-box{background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:12px;padding:14px 16px;text-align:center;min-width:64px}
.dotw .cd-box .v{font-size:24px;font-weight:600;font-variant-numeric:tabular-nums}
.dotw .cd-box .l{font-family:var(--font-mono);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:rgba(244,244,242,.5)}
.dotw .right{display:grid;grid-template-columns:1fr 1fr;padding:24px;gap:24px;align-items:center}
.crumb{display:flex;gap:6px;font-family:var(--font-mono);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);padding:24px 0 8px}
.crumb a:hover{color:var(--ink)}.crumb .sep{color:var(--muted-2)}
.cat-layout{display:grid;grid-template-columns:260px 1fr;gap:40px;padding:24px 0 80px}
.filters{position:sticky;top:96px;align-self:start;display:flex;flex-direction:column;gap:28px}
.filter-group h4{margin:0 0 14px;font-size:13px;font-weight:600}.filter-group .opt{display:flex;align-items:center;gap:10px;padding:7px 0;font-size:13px;cursor:pointer}
.filter-group .opt input{accent-color:var(--ink)}.filter-group .opt .ct{color:var(--muted-2);font-family:var(--font-mono);font-size:11px;margin-left:auto}
.filter-group .swatches{display:flex;gap:8px;flex-wrap:wrap}.filter-group .swatch{width:28px;height:28px;border-radius:999px;border:1px solid var(--line);cursor:pointer}
.toolbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px}
.toolbar .count{font-family:var(--font-mono);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted)}
.toolbar select{height:38px;padding:0 14px;border-radius:999px;border:1px solid var(--line-2);background:var(--surface);font-family:inherit;font-size:13px;color:var(--ink)}
.empty{padding:80px 0;text-align:center;color:var(--muted)}.empty h3{color:var(--ink);font-size:22px;font-weight:600;margin:0 0 8px}
.pdp{display:grid;grid-template-columns:1.1fr 1fr;gap:64px;padding:24px 0 80px}
.pdp .gallery{display:grid;grid-template-columns:80px 1fr;gap:16px}
.pdp .gallery .thumbs{display:flex;flex-direction:column;gap:12px}
.pdp .gallery .thumb{width:80px;height:80px;border-radius:12px;border:1px solid var(--line);overflow:hidden;cursor:pointer;background:var(--bg-2)}.pdp .gallery .thumb.active{border-color:var(--ink)}
.pdp .gallery .thumb img{width:100%;height:100%;object-fit:cover}
.pdp .gallery .main{aspect-ratio:1/1;border-radius:24px;background:var(--bg-2);overflow:hidden;position:relative}
.pdp .gallery .main img{width:100%;height:100%;object-fit:cover}
.pdp .info h1{font-size:clamp(32px,3vw,44px);letter-spacing:-.025em;font-weight:600;line-height:1.05;margin:12px 0 16px}
.pdp .info .ratings{display:flex;align-items:center;gap:12px;margin-bottom:24px;font-size:13px;color:var(--muted)}
.pdp .price-block{display:flex;align-items:baseline;gap:12px;padding:20px 0;border-top:1px solid var(--line);border-bottom:1px solid var(--line)}
.pdp .price-block .now{font-size:32px;font-weight:600;letter-spacing:-.02em}.pdp .price-block .was{color:var(--muted);text-decoration:line-through;font-size:16px}
.pdp .price-block .save{margin-left:auto;padding:6px 12px;border-radius:999px;background:var(--accent);color:var(--ink);font-family:var(--font-mono);font-size:11px;letter-spacing:.1em;text-transform:uppercase;font-weight:600}
.pdp .desc{margin:20px 0;color:var(--ink-2);font-size:14px;line-height:1.6}
.pdp .opts{display:flex;flex-direction:column;gap:20px;margin:24px 0}
.pdp .opts .label{font-size:13px;color:var(--muted);margin-bottom:10px;font-family:var(--font-mono);letter-spacing:.06em;text-transform:uppercase}
.pdp .opts .row{display:flex;gap:8px;flex-wrap:wrap}
.pdp .opts .chip{padding:10px 16px;border:1px solid var(--line-2);border-radius:999px;font-size:13px;cursor:pointer;background:var(--surface);transition:all .2s}.pdp .opts .chip.active{border-color:var(--ink);background:var(--ink);color:var(--bg)}.pdp .opts .chip:hover:not(.active){border-color:var(--ink)}
.pdp .qty{display:inline-flex;align-items:center;border:1px solid var(--line-2);border-radius:999px;overflow:hidden}
.pdp .qty button{width:44px;height:44px;border:0;background:transparent;color:var(--ink)}.pdp .qty span{width:44px;text-align:center;font-weight:500}
.pdp .cta-row{display:flex;gap:10px;margin-top:28px}.pdp .cta-row .btn-accent{flex:1}
.pdp .features{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:32px;padding-top:28px;border-top:1px solid var(--line)}
.pdp .features .feat{display:flex;gap:12px;align-items:flex-start}.pdp .features .feat .ico{color:var(--ink);margin-top:2px}
.pdp .features .feat h5{margin:0;font-size:13px;font-weight:600}.pdp .features .feat p{margin:2px 0 0;font-size:12px;color:var(--muted)}
@keyframes fadeIn{from{opacity:0}to{opacity:1}}
.drawer-backdrop{position:fixed;inset:0;background:rgba(20,19,14,.4);backdrop-filter:blur(4px);z-index:100;opacity:0;pointer-events:none;transition:opacity .25s}
.drawer-backdrop.open{opacity:1;pointer-events:auto}
.drawer{position:fixed;top:0;right:0;bottom:0;width:440px;max-width:90vw;background:var(--bg);z-index:101;transform:translateX(100%);transition:transform .3s cubic-bezier(.2,.8,.2,1);display:flex;flex-direction:column}
.drawer.open{transform:translateX(0)}
.drawer-head{display:flex;align-items:center;justify-content:space-between;padding:24px 28px;border-bottom:1px solid var(--line)}
.drawer-head h3{margin:0;font-size:18px;letter-spacing:-.01em;font-weight:600}
.drawer-body{flex:1;overflow-y:auto;padding:20px 28px}.drawer-foot{padding:20px 28px 28px;border-top:1px solid var(--line);background:var(--bg)}
.drawer-foot .total{display:flex;justify-content:space-between;font-size:14px;margin-bottom:14px}.drawer-foot .total.big{font-size:20px;font-weight:600;letter-spacing:-.01em}.drawer-foot .ship{color:var(--muted)}
.cart-line{display:grid;grid-template-columns:80px 1fr auto;gap:16px;padding:16px 0;border-bottom:1px solid var(--line)}
.cart-line .thumb{width:80px;height:80px;border-radius:12px;background:var(--bg-2);overflow:hidden}.cart-line .thumb img{width:100%;height:100%;object-fit:cover}
.cart-line .meta{display:flex;flex-direction:column;gap:4px}.cart-line .meta .nm{font-size:14px;font-weight:500}.cart-line .meta .var{font-size:12px;color:var(--muted);font-family:var(--font-mono)}
.cart-line .meta .qty-mini{display:inline-flex;align-items:center;border:1px solid var(--line);border-radius:999px;width:fit-content;margin-top:8px}
.cart-line .meta .qty-mini button{width:28px;height:28px;border:0;background:transparent}.cart-line .meta .qty-mini span{width:28px;text-align:center;font-size:13px}
.cart-line .right{display:flex;flex-direction:column;align-items:flex-end;gap:8px}.cart-line .right .pr{font-weight:600;font-size:14px}
.cart-line .right .rm{font-size:11px;color:var(--muted);background:transparent;border:0;padding:4px;cursor:pointer}.cart-line .right .rm:hover{color:var(--danger)}
.cart-page{display:grid;grid-template-columns:1.6fr 1fr;gap:40px;padding:32px 0 80px}
.cart-table{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius-lg);padding:8px 28px}
.cart-row{display:grid;grid-template-columns:100px 1fr 120px 120px 30px;gap:20px;align-items:center;padding:20px 0;border-bottom:1px solid var(--line)}.cart-row:last-child{border-bottom:0}
.cart-row .img{width:100px;height:100px;border-radius:12px;background:var(--bg-2);overflow:hidden}.cart-row .img img{width:100%;height:100%;object-fit:cover}
.cart-row .meta .nm{font-size:15px;font-weight:500}.cart-row .meta .var{font-size:12px;color:var(--muted);font-family:var(--font-mono);margin-top:4px}.cart-row .price-col{font-weight:600}
.summary{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius-lg);padding:28px;height:fit-content;position:sticky;top:96px}
.summary h3{margin:0 0 20px;font-size:18px;font-weight:600}.summary .row{display:flex;justify-content:space-between;padding:10px 0;font-size:14px}
.summary .row.total{font-size:18px;font-weight:600;border-top:1px solid var(--line);padding-top:16px;margin-top:8px}.summary .promo{display:flex;gap:8px;margin:16px 0}.summary .promo input{flex:1}
.checkout{display:grid;grid-template-columns:1.4fr 1fr;gap:56px;padding:32px 0 80px}
.checkout-steps{display:flex;gap:24px;margin-bottom:32px}
.step{display:flex;align-items:center;gap:10px;font-family:var(--font-mono);font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted)}
.step .n{width:24px;height:24px;border-radius:999px;background:var(--bg-2);border:1px solid var(--line);display:grid;place-items:center;color:var(--muted);font-size:11px}
.step.active{color:var(--ink)}.step.active .n{background:var(--accent);color:var(--ink);border-color:var(--accent)}.step.done .n{background:var(--ink);color:var(--bg);border-color:var(--ink)}
.form-block{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius-lg);padding:28px;margin-bottom:20px}.form-block h3{margin:0 0 20px;font-size:16px;font-weight:600}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}.field{display:flex;flex-direction:column;gap:6px}
.field label{font-size:12px;color:var(--muted);font-family:var(--font-mono);letter-spacing:.06em;text-transform:uppercase}
.field input,.field select{height:46px;padding:0 14px;border-radius:10px;border:1px solid var(--line-2);background:var(--surface);font-family:inherit;font-size:14px;color:var(--ink);outline:none}.field input:focus,.field select:focus{border-color:var(--ink)}.field.wide{grid-column:1/-1}
.pay-options{display:flex;flex-direction:column;gap:10px}
.pay-option{display:flex;align-items:center;gap:14px;padding:16px 18px;border:1px solid var(--line-2);border-radius:12px;cursor:pointer;transition:border-color .15s,background .15s}.pay-option:hover{border-color:var(--ink)}.pay-option.active{border-color:var(--ink);background:var(--bg-2)}
.pay-option input{accent-color:var(--ink)}.pay-option .nm{flex:1;font-size:14px;font-weight:500}.pay-option .badge{font-family:var(--font-mono);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted)}
.toast{position:fixed;bottom:32px;left:50%;transform:translateX(-50%) translateY(20px);background:var(--ink);color:var(--bg);padding:14px 20px;border-radius:999px;font-size:13px;z-index:200;display:flex;align-items:center;gap:10px;box-shadow:var(--shadow-pop);opacity:0;pointer-events:none;transition:all .25s}
.toast.show{opacity:1;transform:translateX(-50%) translateY(0)}.toast .dot{width:6px;height:6px;border-radius:999px;background:var(--accent)}
.confirm-card{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius-lg);padding:56px;text-align:center;max-width:600px;margin:40px auto}
.confirm-card .check{width:64px;height:64px;border-radius:999px;background:var(--accent);margin:0 auto 24px;display:grid;place-items:center;color:var(--ink)}
.confirm-card h1{font-size:32px;letter-spacing:-.02em;margin:0 0 12px;font-weight:600}.confirm-card .order-num{font-family:var(--font-mono);color:var(--muted);margin-bottom:28px;letter-spacing:.08em}
.confirm-card .summary-mini{background:var(--bg-2);border-radius:12px;padding:20px;margin:24px 0;text-align:left}
.footer{background:var(--ink);color:var(--bg-2);padding:72px 0 32px;margin-top:80px}
.footer-grid{display:grid;grid-template-columns:1.5fr 1fr 1fr 1fr 1fr;gap:40px;padding-bottom:56px;border-bottom:1px solid rgba(244,244,242,.08)}
.footer h5{margin:0 0 16px;font-size:12px;font-family:var(--font-mono);letter-spacing:.12em;text-transform:uppercase;color:var(--accent)}
.footer ul{list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:10px}
.footer a{font-size:13px;color:rgba(244,244,242,.7)}.footer a:hover{color:var(--bg)}
.footer-base{display:flex;justify-content:space-between;align-items:center;padding-top:24px;font-family:var(--font-mono);font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:rgba(244,244,242,.5)}
@media(max-width:1100px){.hero{grid-template-columns:1fr}.pdp{grid-template-columns:1fr;gap:32px}.cart-page,.checkout{grid-template-columns:1fr}.footer-grid{grid-template-columns:1fr 1fr}.cat-layout{grid-template-columns:1fr}.filters{position:static}.brand-grid{grid-template-columns:repeat(4,1fr)}}
@media(max-width:880px){.cat-bento{grid-template-columns:repeat(2,1fr);grid-auto-rows:200px}.cat-bento .span-lede,.cat-bento .span-wide-r3{grid-column:1/-1;grid-row:auto}.cat-bento [class*='span-tile']{grid-column:auto;grid-row:auto}.values{grid-template-columns:1fr 1fr}}
@media(max-width:640px){.container{padding:0 16px}.nav{gap:16px}.nav a{font-size:13px}}
</style>
</head>
<body>
<div class="topbar"><div class="container topbar-inner"><div style="display:flex;gap:24px"><span>Free shipping over $99</span><span style="opacity:.5">·</span><span>30-day returns</span><span style="opacity:.5">·</span><span>Pro support</span></div><div style="display:flex;gap:18px;align-items:center"><a href="#">EN · USD</a><a href="#">Track Order</a><a href="#">Help</a></div></div></div>
<header class="header">
  <div class="container header-inner">
    <a class="logo" href="#" onclick="navigate('home');return false"><div class="logo-mark">Y</div><div class="logo-name"><b>YellowTech</b><span>Hardware</span></div></a>
    <div style="display:flex;justify-content:center"><div class="header-search"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg><input id="search-input" placeholder="Search 800+ products…" oninput="onSearchInput(this.value)" onfocus="onSearchFocus()" onblur="onSearchBlur()"><button class="search-go" onclick="doSearch()">SEARCH</button><div class="search-results" id="search-dropdown" style="display:none"></div></div></div>
    <div class="header-actions">
      <button class="icon-btn"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg></button>
      <button class="icon-btn"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg><span id="wl-badge" class="badge" style="display:none">0</span></button>
      <button class="icon-btn" onclick="openCart()"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h2l2.4 12.2a2 2 0 0 0 2 1.8h8.2a2 2 0 0 0 2-1.6L21 8H6"/><circle cx="9" cy="21" r="1.4"/><circle cx="18" cy="21" r="1.4"/></svg><span id="cart-badge" class="badge" style="display:none">0</span></button>
    </div>
  </div>
  <div class="container" style="display:flex;align-items:center;justify-content:space-between;height:48px;border-top:1px solid var(--line)">
    <nav class="nav" id="main-nav">
      <a href="#" onclick="navigate('home');return false" data-nav="home">Home</a>
      <a href="#" onclick="navigate('category','phones');return false" data-nav="phones">Phones & Tablets</a>
      <a href="#" onclick="navigate('category','laptops');return false" data-nav="laptops">Laptops</a>
      <a href="#" onclick="navigate('category','audio');return false" data-nav="audio">Audio</a>
      <a href="#" onclick="navigate('category','gaming');return false" data-nav="gaming">Gaming</a>
      <a href="#" onclick="navigate('category','components');return false" data-nav="components">Components</a>
      <a href="#">Deals</a><a href="#">Support</a>
    </nav>
    <div style="display:flex;align-items:center;gap:10px;font-size:12px;color:var(--muted)"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 1 18 0"/><path d="M3 12v4a3 3 0 0 0 3 3"/><path d="M21 12v4a3 3 0 0 1-3 3h-2"/></svg><span class="mono" style="letter-spacing:.06em">+1 (800) 555-0142</span></div>
  </div>
</header>
<div id="app"></div>
<div class="drawer-backdrop" id="drawer-backdrop" onclick="closeCart()"></div>
<aside class="drawer" id="cart-drawer"><div class="drawer-head"><h3>Your cart · <span id="drawer-count" style="color:var(--muted);font-family:var(--font-mono);font-size:14px">0 items</span></h3><button class="icon-btn" onclick="closeCart()"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 6 12 12"/><path d="m18 6-12 12"/></svg></button></div><div class="drawer-body" id="drawer-body"></div><div id="drawer-foot"></div></aside>
<div class="toast" id="toast"><span class="dot"></span><span id="toast-msg"></span></div>
<footer class="footer"><div class="container"><div class="footer-grid"><div><a class="logo" href="#" onclick="navigate('home');return false" style="color:var(--bg)"><div class="logo-mark">Y</div><div class="logo-name" style="color:var(--bg)"><b>YellowTech</b><span style="color:rgba(244,244,242,.6)">Hardware</span></div></a><p style="color:rgba(250,248,242,.6);font-size:13px;line-height:1.6;max-width:280px;margin-top:16px">Premium electronics & hardware, hand-picked and engineered to last. Free shipping on orders over $99.</p><div style="margin-top:20px;display:flex;gap:8px"><input class="input" placeholder="Your email" style="background:rgba(255,255,255,.06);border-color:rgba(255,255,255,.1);color:var(--bg)"><button class="btn btn-accent">Subscribe</button></div></div><div><h5>Shop</h5><ul><li><a href="#" onclick="navigate('category','phones');return false">Phones & Tablets</a></li><li><a href="#" onclick="navigate('category','laptops');return false">Laptops</a></li><li><a href="#" onclick="navigate('category','audio');return false">Audio</a></li><li><a href="#" onclick="navigate('category','gaming');return false">Gaming</a></li><li><a href="#" onclick="navigate('category','components');return false">Components</a></li></ul></div><div><h5>Service</h5><ul><li><a href="#">Track Order</a></li><li><a href="#">Returns</a></li><li><a href="#">Warranty</a></li><li><a href="#">Trade-In</a></li><li><a href="#">Repair</a></li></ul></div><div><h5>Company</h5><ul><li><a href="#">About</a></li><li><a href="#">Stores</a></li><li><a href="#">Pro Program</a></li><li><a href="#">Press</a></li><li><a href="#">Careers</a></li></ul></div><div><h5>Connect</h5><ul><li><a href="#">Instagram</a></li><li><a href="#">YouTube</a></li><li><a href="#">TikTok</a></li><li><a href="#">Newsletter</a></li></ul></div></div><div class="footer-base"><span>© 2026 YellowTech Hardware Inc.</span><span>Designed in Brooklyn · Built for everywhere</span></div></div></footer>
<script>
// ── DATA ──────────────────────────────────────────────────────────────
const CATS=[
  {id:'phones',name:'Phones & Tablets',count:142},
  {id:'laptops',name:'Laptops & Desktops',count:86},
  {id:'audio',name:'Audio',count:73},
  {id:'gaming',name:'Gaming',count:64},
  {id:'components',name:'PC Components',count:198},
  {id:'wearables',name:'Wearables',count:41},
];
const UN=(id,w=800)=>`https://images.unsplash.com/photo-${id}?w=${w}&q=80&auto=format&fit=crop`;
const PRODUCTS=[
  {id:'p-01',cat:'phones',name:'Aether 15 Pro — Titanium',price:1199,was:1299,rating:4.8,reviews:1284,tag:'NEW',images:[UN('1592750475338-74b7b21085ab'),UN('1511707171634-5f897ff02aa9'),UN('1601784551446-20c9e07cdbdb'),UN('1605236453806-6ff36851218e')],colors:['#2A281F','#FAF8F2','#A38C5C','#B33A1A'],desc:'Forged in Grade-5 titanium. 6.7" Liquid Retina XDR display. The Aether 15 Pro is engineered for those who refuse to compromise.',stock:24},
  {id:'p-02',cat:'phones',name:'Aether 15 — Skyline Blue',price:899,rating:4.7,reviews:942,tag:'BESTSELLER',images:[UN('1601784551446-20c9e07cdbdb'),UN('1605236453806-6ff36851218e'),UN('1592286927505-1def25115558')],colors:['#2C4A6B','#FAF8F2','#2A281F'],desc:'Lighter, faster, brighter. Ceramic Shield protection and a new dual-camera system.',stock:56},
  {id:'p-03',cat:'phones',name:'Slate Tab 13" — M3',price:1099,rating:4.6,reviews:384,images:[UN('1561154464-82e9adf32764'),UN('1585790050230-5dd28404ccb9'),UN('1542751110-97427bbecf20')],colors:['#2A281F','#9C988A','#FAF8F2'],desc:'A tablet that thinks it\'s a workstation. 13-inch tandem OLED, M3 silicon.',stock:12},
  {id:'p-04',cat:'phones',name:'Mini Phone — Compact 5G',price:549,was:649,rating:4.5,reviews:612,tag:'SAVE 15%',images:[UN('1592286927505-1def25115558'),UN('1574755393849-623942496936')],colors:['#FAF8F2','#2A281F'],desc:'One-hand. All hours.',stock:38},
  {id:'l-01',cat:'laptops',name:'Mesa 14 Pro — M3 Max',price:2499,rating:4.9,reviews:521,tag:'NEW',images:[UN('1517336714731-489689fd1ca8'),UN('1496181133206-80ce9b88a853'),UN('1593642632559-0c6d3fc62b89'),UN('1611078489935-0cb964de46d6')],colors:['#2A281F','#9C988A'],desc:'Studio-grade performance in a 14-inch chassis. Up to 22 hours of battery life.',stock:8},
  {id:'l-02',cat:'laptops',name:'Mesa Air 13 — Stargazer',price:1199,was:1299,rating:4.8,reviews:1856,images:[UN('1496181133206-80ce9b88a853'),UN('1517336714731-489689fd1ca8'),UN('1611078489935-0cb964de46d6')],colors:['#2A281F','#FAF8F2','#A38C5C'],desc:'Thin. Light. Fanless. The Mesa Air redefines portable computing.',stock:31},
  {id:'l-03',cat:'laptops',name:'Workshop Mini — Compact PC',price:799,rating:4.6,reviews:218,images:[UN('1593642632559-0c6d3fc62b89'),UN('1593305841991-05c297ba4575')],colors:['#FAF8F2','#2A281F'],desc:'Pocket-sized workstation. Surprising power.',stock:22},
  {id:'l-04',cat:'laptops',name:'Forge 16 — Gaming Notebook',price:1899,rating:4.7,reviews:432,tag:'HOT',images:[UN('1603302576837-37561b2e2302'),UN('1611078489935-0cb964de46d6'),UN('1541140532154-b024d705b90a')],colors:['#2A281F'],desc:'RTX 4080. 240Hz QHD+. Vapor chamber cooling.',stock:14},
  {id:'a-01',cat:'audio',name:'Halo Over-Ear — ANC',price:349,was:399,rating:4.8,reviews:2103,tag:'BESTSELLER',images:[UN('1505740420928-5e560c06d30e'),UN('1583394838336-acd977736f90'),UN('1545127398-14699f92334b'),UN('1546435770-a3e426bf472b')],colors:['#2A281F','#FAF8F2','#A38C5C'],desc:'30 hours. World-class noise cancellation. Studio-tuned drivers.',stock:64},
  {id:'a-02',cat:'audio',name:'Halo Buds Pro 2',price:199,rating:4.7,reviews:1432,images:[UN('1606220588913-b3aacb4d2f46'),UN('1572569511254-d8f925fe2cbb'),UN('1590658268037-6bf12165a8df')],colors:['#FAF8F2','#2A281F'],desc:'True wireless. Spatial audio. 8-hour battery.',stock:102},
  {id:'a-03',cat:'audio',name:'Boom Lab Speaker — Cobalt',price:279,rating:4.6,reviews:488,images:[UN('1608043152269-423dbba4e7e1'),UN('1545454675-3531b543be5d'),UN('1558537348-c0f8e733989d')],colors:['#2C4A6B','#2A281F','#FAF8F2'],desc:'Room-filling sound, room-filling style.',stock:27},
  {id:'a-04',cat:'audio',name:'Studio Monitor — XLR Pair',price:599,rating:4.9,reviews:192,tag:'PRO',images:[UN('1558379850-46c2ca81a05f'),UN('1487215078519-e21cc028cb29')],colors:['#2A281F'],desc:'Reference-grade studio monitors for serious work.',stock:9},
  {id:'g-01',cat:'gaming',name:'Aether Console — Bundle',price:549,rating:4.8,reviews:982,tag:'BUNDLE',images:[UN('1606144042614-b2417e99c4e3'),UN('1612287230202-1ff1d85d1bdf'),UN('1592840496694-26d035b52b48')],colors:['#FAF8F2','#2A281F'],desc:'Next-gen console with two controllers and three blockbuster titles.',stock:18},
  {id:'g-02',cat:'gaming',name:'Pulse Controller — Wireless',price:79,rating:4.7,reviews:1322,images:[UN('1592840496694-26d035b52b48'),UN('1580327344181-c1163234e5a0'),UN('1593305841991-05c297ba4575')],colors:['#FAF8F2','#2A281F','#B33A1A'],desc:'Haptic triggers. Adaptive feedback. 24-hour battery.',stock:87},
  {id:'g-03',cat:'gaming',name:'Forge Mechanical Keyboard 75%',price:169,was:199,rating:4.8,reviews:743,tag:'SAVE 15%',images:[UN('1587829741301-dc798b83add3'),UN('1595044426077-d36d9236d54a'),UN('1541140532154-b024d705b90a')],colors:['#2A281F','#FAF8F2'],desc:'Hot-swap switches. Aluminum chassis. Customizable RGB.',stock:42},
  {id:'g-04',cat:'gaming',name:'Apex Mouse — 8K Hz',price:149,rating:4.7,reviews:588,images:[UN('1527814050087-3793815479db'),UN('1615663245857-ac93bb7c39e7')],colors:['#2A281F','#FAF8F2'],desc:'8000Hz polling. 30K DPI sensor. 58g.',stock:64},
  {id:'c-01',cat:'components',name:'Titan GPU — 16GB',price:899,rating:4.6,reviews:312,tag:'NEW',images:[UN('1591488320449-011701bb6704'),UN('1587202372634-32705e3bf49c'),UN('1555680202-c86f0e12f086')],colors:['#2A281F'],desc:'Cool, quiet, and capable. Ray tracing without the heat.',stock:11},
  {id:'c-02',cat:'components',name:'Forge Motherboard X870E',price:449,rating:4.7,reviews:187,images:[UN('1518770660439-4636190af475'),UN('1555680202-c86f0e12f086')],colors:['#2A281F'],desc:'PCIe 5.0. DDR5-8000. Three M.2 slots.',stock:23},
  {id:'c-03',cat:'components',name:'Core CPU — 16-Thread',price:379,was:429,rating:4.8,reviews:522,images:[UN('1555680202-c86f0e12f086'),UN('1591488320449-011701bb6704')],colors:['#FAF8F2'],desc:'16 threads of pure throughput. AM5 socket.',stock:38},
  {id:'c-04',cat:'components',name:'Vault SSD 4TB Gen5',price:499,rating:4.9,reviews:412,images:[UN('1597872200969-2b65d56bd16b'),UN('1601737487795-dab272f52420')],colors:['#2A281F'],desc:'14,000 MB/s reads. 12,500 MB/s writes.',stock:47},
  {id:'w-01',cat:'wearables',name:'Halo Watch Sport — 45mm',price:429,rating:4.7,reviews:1188,images:[UN('1546435770-a3e426bf472b'),UN('1523275335684-37898b6baf30'),UN('1579586337278-3befd40fd17a')],colors:['#2A281F','#FAF8F2','#A38C5C'],desc:'GPS. ECG. Always-on Retina. Built for the run.',stock:52},
  {id:'w-02',cat:'wearables',name:'Ring Pulse — Titanium',price:299,rating:4.5,reviews:273,tag:'NEW',images:[UN('1611591437281-460bfbe1220a')],colors:['#2A281F','#A38C5C'],desc:'Sleep, recovery, and HR — invisibly worn.',stock:26},
];

// ── STATE ─────────────────────────────────────────────────────────────
const S={
  route:{page:'home'},
  cart:[],
  wishlistCount:0,
  cartOpen:false,
  pdp:{img:0,color:'',variant:'256GB',qty:1,tab:'overview'},
  cat:{sort:'featured',price:'all',cats:[],ratings:[]},
  checkout:{step:1,pay:'card'},
  cd:{d:2,h:14,m:32,s:18},
  cdTimer:null,
  toastTimer:null,
};

// ── HELPERS ───────────────────────────────────────────────────────────
const pad=n=>String(n).padStart(2,'0');
const $ =id=>document.getElementById(id);

const ICON_PATHS={
  search:`<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>`,
  cart:`<path d="M3 4h2l2.4 12.2a2 2 0 0 0 2 1.8h8.2a2 2 0 0 0 2-1.6L21 8H6"/><circle cx="9" cy="21" r="1.4"/><circle cx="18" cy="21" r="1.4"/>`,
  heart:`<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>`,
  close:`<path d="m6 6 12 12"/><path d="m18 6-12 12"/>`,
  plus:`<path d="M12 5v14"/><path d="M5 12h14"/>`,
  minus:`<path d="M5 12h14"/>`,
  arrow:`<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>`,
  arrow_se:`<path d="M7 17 17 7"/><path d="M8 7h9v9"/>`,
  check:`<path d="m5 12 5 5L20 7"/>`,
  star:`<path d="m12 2 3 7 7 .6-5.3 4.6L18 22l-6-3.5L6 22l1.3-7.8L2 9.6 9 9z" fill="currentColor" stroke="none"/>`,
  truck:`<rect x="1" y="6" width="14" height="11" rx="1"/><path d="M15 9h4l3 3v5h-7"/><circle cx="6" cy="19" r="2"/><circle cx="18" cy="19" r="2"/>`,
  shield:`<path d="M12 3 4 6v5c0 5 3.5 9 8 11 4.5-2 8-6 8-11V6l-8-3z"/>`,
  headset:`<path d="M3 12a9 9 0 1 1 18 0"/><path d="M3 12v4a3 3 0 0 0 3 3"/><path d="M21 12v4a3 3 0 0 1-3 3h-2"/>`,
  card:`<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/>`,
  chevron:`<path d="m9 6 6 6-6 6"/>`,
  refresh:`<path d="M21 12a9 9 0 1 1-3-6.7L21 8"/><path d="M21 3v5h-5"/>`,
  lock:`<rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>`,
};
function ico(name,size=18,sw=1.5){
  return `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="${sw}" stroke-linecap="round" stroke-linejoin="round">${ICON_PATHS[name]||''}</svg>`;
}
function stars(rating,size=12){
  const full=Math.floor(rating);
  return `<span style="display:inline-flex;gap:2px">${[0,1,2,3,4].map(i=>`<span style="color:${i<full?'#E8B43A':'var(--line-2)'}">${ico('star',size,0)}</span>`).join('')}</span>`;
}
function catName(catId){return(CATS.find(c=>c.id===catId)||{}).name||'';}
function pById(id){return PRODUCTS.find(p=>p.id===id);}
function colorLabel(c){return({'#2A281F':'Graphite','#FAF8F2':'Starlight','#A38C5C':'Bronze','#B33A1A':'Crimson','#2C4A6B':'Skyline','#9C988A':'Stone','#FFD400':'Citron'})[c]||'Default';}

function productCard(p){
  return `<div class="product-card" onclick="navigate('product',null,'${p.id}')">
  <div class="media"><img src="${p.images[0]}" alt="${p.name}" loading="lazy">
    ${p.tag?`<span class="tag${p.tag==='HOT'?' hot':''}">${p.tag}</span>`:''}
    <button class="quick" onclick="event.stopPropagation();addToWishlist('${p.id}')">${ico('heart',14)}</button>
  </div>
  <div class="body">
    <div class="cat">${catName(p.cat)}</div>
    <div class="name">${p.name}</div>
    <div class="price-row"><span class="price">$${p.price.toLocaleString()}</span>${p.was?`<span class="price-old">$${p.was.toLocaleString()}</span>`:''}<span style="margin-left:auto">${stars(p.rating)}</span></div>
    <div class="add-row" onclick="event.stopPropagation()">
      <button class="add" onclick="addToCart('${p.id}')">Add to cart</button>
      <button onclick="navigate('product',null,'${p.id}')">Details</button>
    </div>
  </div>
</div>`;}

// ── BRAND LOGOS ───────────────────────────────────────────────────────
const BRAND_SVGS={
  aether:`<svg viewBox="0 0 140 36" width="120" height="32" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="2" fill="currentColor" stroke="none"/><text x="0" y="30" font-family="'Inter Tight',sans-serif" font-size="20" font-weight="700" letter-spacing="0.18em" fill="currentColor" stroke="none">AETHER</text></svg>`,
  mesa:`<svg viewBox="0 0 140 36" width="100" height="32"><path d="M2 14 L20 14 L24 8 L40 8 L44 14 L62 14" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/><text x="64" y="26" font-family="'Inter Tight',sans-serif" font-size="22" font-weight="800" letter-spacing="-0.02em" fill="currentColor">MESA</text></svg>`,
  halo:`<svg viewBox="0 0 140 36" width="110" height="32" fill="none"><circle cx="13" cy="18" r="11" stroke="currentColor" stroke-width="2"/><text x="0" y="25" font-family="'Inter Tight',sans-serif" font-size="22" font-weight="600" letter-spacing="0.06em" fill="currentColor">HALO</text></svg>`,
  forge:`<svg viewBox="0 0 140 36" width="110" height="32"><text x="0" y="26" font-family="'JetBrains Mono',monospace" font-size="20" font-weight="700" letter-spacing="0.04em" fill="currentColor">FORGE</text><rect x="0" y="30" width="14" height="3" fill="currentColor"/><rect x="64" y="30" width="14" height="3" fill="currentColor"/></svg>`,
  pulse:`<svg viewBox="0 0 140 36" width="120" height="32" fill="none"><path d="M0 18 Q 8 8, 16 18 T 32 18" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" fill="none"/><text x="36" y="26" font-family="'Inter Tight',sans-serif" font-size="22" font-weight="600" font-style="italic" letter-spacing="-0.01em" fill="currentColor">PULSE</text></svg>`,
  slate:`<svg viewBox="0 0 140 36" width="110" height="32" fill="none"><text x="0" y="26" font-family="'Inter Tight',sans-serif" font-size="22" font-weight="500" letter-spacing="0.12em" fill="none" stroke="currentColor" stroke-width="1.5">SLATE</text></svg>`,
  vault:`<svg viewBox="0 0 140 36" width="110" height="32" fill="none"><rect x="2" y="6" width="22" height="22" rx="3" stroke="currentColor" stroke-width="2"/><path d="M8 12 L13 22 L18 12" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" fill="none"/><text x="30" y="26" font-family="'Inter Tight',sans-serif" font-size="20" font-weight="700" letter-spacing="0.1em" fill="currentColor">AULT</text></svg>`,
  boom:`<svg viewBox="0 0 140 36" width="110" height="32"><text x="0" y="27" font-family="'Inter Tight',sans-serif" font-size="24" font-weight="800" letter-spacing="-0.04em" fill="currentColor">BOOM</text><circle cx="76" cy="10" r="3" fill="currentColor"/><g stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><line x1="76" y1="2" x2="76" y2="5"/><line x1="83" y1="10" x2="86" y2="10"/><line x1="69" y1="10" x2="66" y2="10"/><line x1="81" y1="5" x2="84" y2="2"/><line x1="71" y1="5" x2="68" y2="2"/></g></svg>`,
};

// ── TOAST ─────────────────────────────────────────────────────────────
function showToast(msg){
  $('toast-msg').textContent=msg;
  const t=$('toast');
  t.classList.add('show');
  clearTimeout(S.toastTimer);
  S.toastTimer=setTimeout(()=>t.classList.remove('show'),2800);
}

// ── CART ──────────────────────────────────────────────────────────────
function addToCart(id,qty=1,opts={}){
  const p=pById(id);if(!p)return;
  const key=id+'|'+(opts.color||'')+'|'+(opts.variant||'');
  const ex=S.cart.find(l=>l.key===key);
  if(ex)ex.qty+=qty;
  else S.cart.push({key,product:p,qty,opts});
  updateCartUI();
  showToast(`${p.name} added to cart`);
}
function removeFromCart(key){S.cart=S.cart.filter(l=>l.key!==key);updateCartUI();}
function updateCartQty(key,qty){const l=S.cart.find(x=>x.key===key);if(l)l.qty=qty;updateCartUI();}
function addToWishlist(id){S.wishlistCount++;updateBadges();showToast('Added to wishlist');}
function cartTotal(){return S.cart.reduce((s,l)=>s+l.product.price*l.qty,0);}
function cartCount(){return S.cart.reduce((n,l)=>n+l.qty,0);}
function updateBadges(){
  const n=cartCount();
  $('cart-badge').style.display=n?'grid':'none';
  $('cart-badge').textContent=n;
  $('wl-badge').style.display=S.wishlistCount?'grid':'none';
  $('wl-badge').textContent=S.wishlistCount;
}
function updateCartUI(){updateBadges();renderDrawer();}
function renderDrawer(){
  const n=cartCount();
  $('drawer-count').textContent=`${n} ${n===1?'item':'items'}`;
  if(S.cart.length===0){
    $('drawer-body').innerHTML=`<div class="empty" style="padding:40px 0"><h3>Your cart is empty</h3><p>Find something worth saving for.</p><button class="btn btn-primary" style="margin-top:16px" onclick="closeCart();navigate('home')">Start shopping</button></div>`;
    $('drawer-foot').innerHTML='';return;
  }
  $('drawer-body').innerHTML=S.cart.map(l=>`<div class="cart-line">
    <div class="thumb"><img src="${l.product.images[0]}" alt=""></div>
    <div class="meta"><div class="nm">${l.product.name}</div>${l.opts&&l.opts.variant?`<div class="var">${l.opts.variant}</div>`:''}<div class="qty-mini"><button onclick="updateCartQty('${l.key}',${Math.max(1,l.qty-1)})">${ico('minus',12)}</button><span>${l.qty}</span><button onclick="updateCartQty('${l.key}',${l.qty+1})">${ico('plus',12)}</button></div></div>
    <div class="right"><div class="pr">$${(l.product.price*l.qty).toLocaleString()}</div><button class="rm" onclick="removeFromCart('${l.key}')">Remove</button></div>
  </div>`).join('');
  const sub=cartTotal();
  $('drawer-foot').innerHTML=`<div class="drawer-foot"><div class="total"><span class="ship">Shipping</span><span>${sub>99?'Free':'$8.00'}</span></div><div class="total big"><span>Subtotal</span><span>$${sub.toLocaleString()}</span></div><button class="btn btn-accent btn-lg" style="width:100%;margin-top:8px" onclick="closeCart();navigate('cart')">View cart &amp; checkout ${ico('arrow',14)}</button><button class="btn btn-ghost btn-sm" style="width:100%;margin-top:8px" onclick="closeCart()">Continue shopping</button></div>`;
}
function openCart(){S.cartOpen=true;$('cart-drawer').classList.add('open');$('drawer-backdrop').classList.add('open');}
function closeCart(){S.cartOpen=false;$('cart-drawer').classList.remove('open');$('drawer-backdrop').classList.remove('open');}

// ── SEARCH ────────────────────────────────────────────────────────────
function onSearchInput(q){
  if(!q.trim()){$('search-dropdown').style.display='none';return;}
  const res=PRODUCTS.filter(p=>p.name.toLowerCase().includes(q.toLowerCase())).slice(0,6);
  if(!res.length){$('search-dropdown').style.display='none';return;}
  $('search-dropdown').innerHTML=res.map(p=>`<div class="search-result" onmousedown="navigate('product',null,'${p.id}');$('search-input').value='';$('search-dropdown').style.display='none'"><div class="img"><img src="${p.images[0]}" alt=""></div><div class="nm">${p.name}</div><div class="pr">$${p.price.toLocaleString()}</div></div>`).join('');
  $('search-dropdown').style.display='block';
}
function onSearchFocus(){if($('search-input').value)onSearchInput($('search-input').value);}
function onSearchBlur(){setTimeout(()=>$('search-dropdown').style.display='none',200);}
function doSearch(){const q=$('search-input').value.trim();if(q){$('search-dropdown').style.display='none';navigate('category',null,null,q);}}

// ── COUNTDOWN ─────────────────────────────────────────────────────────
function startCountdown(){
  if(S.cdTimer)clearInterval(S.cdTimer);
  S.cdTimer=setInterval(()=>{
    let{d,h,m,s}=S.cd;s--;
    if(s<0){s=59;m--;}if(m<0){m=59;h--;}if(h<0){h=23;d--;}if(d<0){d=2;h=14;m=32;s=18;}
    S.cd={d,h,m,s};
    const boxes=document.querySelectorAll('.cd-box .v');
    if(boxes.length===4){boxes[0].textContent=pad(d);boxes[1].textContent=pad(h);boxes[2].textContent=pad(m);boxes[3].textContent=pad(s);}
  },1000);
}

// ── NAV ACTIVE STATE ──────────────────────────────────────────────────
function updateNav(){
  document.querySelectorAll('#main-nav [data-nav]').forEach(a=>{
    const key=a.dataset.nav;
    const r=S.route;
    const active=(key==='home'&&r.page==='home')||(r.page==='category'&&r.cat===key);
    a.classList.toggle('active',active);
  });
}

// ── ROUTER ────────────────────────────────────────────────────────────
function navigate(page,cat,id,query,order){
  S.route={page,cat:cat||null,id:id||null,query:query||null,order:order||null};
  if(page==='product'){S.pdp={img:0,color:(pById(id)||{colors:['#111']}).colors[0],variant:'256GB',qty:1,tab:'overview'};}
  if(page==='category'){S.cat={sort:'featured',price:'all',cats:cat?[cat]:[],ratings:[]};}
  render();
  window.scrollTo(0,0);
}

// ── PAGE RENDERERS ────────────────────────────────────────────────────
function homePage(){
  const featured=PRODUCTS.slice(0,5);
  const popular=PRODUCTS.slice(5,13);
  const deal=pById('a-01');
  const{d,h,m,s}=S.cd;
  return `<main>
<section class="container">
<div class="hero">
  <div class="promo-main">
    <div class="copy"><div class="eyebrow">New · Aether 15 Pro</div><h1>The phone, <em>reimagined</em> in five new colors.</h1><p>Titanium frame, tandem OLED, and the brightest display we've ever shipped. Order today, in your hands by Friday.</p></div>
    <div class="price-tag"><div class="pre">From</div><div class="val">$1,199</div></div>
    <div class="actions"><button class="btn btn-accent" onclick="navigate('product',null,'p-01')">Shop the Aether ${ico('arrow',14)}</button><button class="btn btn-ghost" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.2);color:#FFF" onclick="navigate('category','phones')">All Phones</button></div>
  </div>
  <div class="promo-stack">
    <div class="promo-mini coral" onclick="navigate('product',null,'a-01')"><div><div class="eyebrow">Save 15% · Halo Over-Ear</div><h3>Thirty hours of silence.</h3><p>Studio-tuned drivers and world-class ANC.</p></div><div class="arrow">${ico('arrow_se',18)}</div></div>
    <div class="promo-mini cobalt" onclick="navigate('product',null,'g-03')"><div><div class="eyebrow">New · Forge 75% Keyboard</div><h3>Hot-swap. RGB. Aluminum.</h3><p>The custom-feel mechanical, out of the box.</p></div><div class="arrow">${ico('arrow_se',18)}</div></div>
  </div>
</div>
</section>
<section class="container" style="margin-top:56px">
<div class="values">
  <div class="value"><div class="ico">${ico('truck')}</div><div><h4>Free shipping</h4><p>On orders over $99 · 2-day delivery</p></div></div>
  <div class="value"><div class="ico">${ico('refresh')}</div><div><h4>30-day returns</h4><p>No questions, no restocking fee</p></div></div>
  <div class="value"><div class="ico">${ico('shield')}</div><div><h4>2-year warranty</h4><p>Plus optional accident coverage</p></div></div>
  <div class="value"><div class="ico">${ico('headset')}</div><div><h4>Pro support</h4><p>Human experts, 7 days a week</p></div></div>
</div>
</section>
<section class="container section">
<div class="cat-bento">
  <div class="cat-card lede span-lede"><div><div class="eyebrow">Shop the catalog</div><h2>Six departments.<br>Hundreds of products.<br><em>Zero filler.</em></h2><p>Every product here passes a 73-point quality protocol. We don't list the ones we wouldn't buy ourselves.</p></div><div class="lede-foot"><span class="dot"></span><span>Updated weekly · 604 items live</span></div></div>
  <div class="cat-card span-tile-2-1" onclick="navigate('category','phones')"><img class="cat-bg" src="${UN('1592750475338-74b7b21085ab')}" alt=""><div class="cat-bg-tint"></div><div class="cat-top"><span class="cat-count">142 items</span><div class="cat-go">${ico('arrow',16)}</div></div><div class="cat-bottom"><div class="cat-meta">01 / Mobile</div><div class="cat-name">Phones & Tablets</div></div></div>
  <div class="cat-card span-tile-3-1" onclick="navigate('category','laptops')"><img class="cat-bg" src="${UN('1517336714731-489689fd1ca8')}" alt=""><div class="cat-bg-tint"></div><div class="cat-top"><span class="cat-count">86 items</span><div class="cat-go">${ico('arrow',16)}</div></div><div class="cat-bottom"><div class="cat-meta">02 / Compute</div><div class="cat-name">Laptops & Desktops</div></div></div>
  <div class="cat-card span-tile-2-2" onclick="navigate('category','audio')"><img class="cat-bg" src="${UN('1505740420928-5e560c06d30e')}" alt=""><div class="cat-bg-tint"></div><div class="cat-top"><span class="cat-count">73 items</span><div class="cat-go">${ico('arrow',16)}</div></div><div class="cat-bottom"><div class="cat-meta">03 / Audio</div><div class="cat-name">Headphones & Speakers</div></div></div>
  <div class="cat-card span-tile-3-2" onclick="navigate('category','gaming')"><img class="cat-bg" src="${UN('1592840496694-26d035b52b48')}" alt=""><div class="cat-bg-tint"></div><div class="cat-top"><span class="cat-count">64 items</span><div class="cat-go">${ico('arrow',16)}</div></div><div class="cat-bottom"><div class="cat-meta">04 / Play</div><div class="cat-name">Gaming</div></div></div>
  <div class="cat-card span-wide-r3" onclick="navigate('category','components')"><img class="cat-bg" src="${UN('1591488320449-011701bb6704',1200)}" alt=""><div class="cat-bg-tint"></div><div class="cat-top"><span class="cat-count">198 items · most-stocked</span><div class="cat-go">${ico('arrow',16)}</div></div><div class="cat-bottom"><div class="cat-meta">05 / Build</div><div class="cat-name" style="font-size:32px">PC Components</div></div></div>
  <div class="cat-card span-tile-3-3" onclick="navigate('category','wearables')"><img class="cat-bg" src="${UN('1546435770-a3e426bf472b')}" alt=""><div class="cat-bg-tint"></div><div class="cat-top"><span class="cat-count">41 items</span><div class="cat-go">${ico('arrow',16)}</div></div><div class="cat-bottom"><div class="cat-meta">06 / Wear</div><div class="cat-name">Watches & Rings</div></div></div>
</div>
</section>
<section class="container section" style="padding-top:0">
<div class="section-head"><div><div class="eyebrow" style="margin-bottom:8px">This Week</div><h2>New &amp; noteworthy</h2></div><a href="#" class="btn btn-ghost btn-sm" onclick="navigate('category',null);return false">View all ${ico('arrow',12)}</a></div>
<div class="grid-products">${featured.map(productCard).join('')}</div>
</section>
<section class="container section" style="padding-top:0">
<div class="dotw">
  <div class="left">
    <div><div class="eyebrow">Deal of the Week</div><h3>Halo Over-Ear ANC — 15% off this week only.</h3><p>Studio-tuned drivers, 30-hour battery, world-class noise cancellation.</p></div>
    <div><div class="countdown"><div class="cd-box"><div class="v">${pad(d)}</div><div class="l">Days</div></div><div class="cd-box"><div class="v">${pad(h)}</div><div class="l">Hours</div></div><div class="cd-box"><div class="v">${pad(m)}</div><div class="l">Mins</div></div><div class="cd-box"><div class="v">${pad(s)}</div><div class="l">Secs</div></div></div>
    <button class="btn btn-accent" onclick="navigate('product',null,'a-01')">Claim the deal ${ico('arrow',14)}</button></div>
  </div>
  <div class="right">
    <div class="product-card" style="border:0;background:transparent"><div class="media" style="border-radius:16px"><img src="${deal.images[0]}" alt="${deal.name}"></div></div>
    <div><div class="eyebrow" style="margin-bottom:8px">Halo · Audio</div><h3 style="font-size:24px;letter-spacing:-.02em;margin:0 0 8px;font-weight:600">${deal.name}</h3><div style="display:flex;align-items:baseline;gap:10px;margin:8px 0 14px"><span style="font-size:28px;font-weight:600">$${deal.price}</span><span style="color:var(--muted);text-decoration:line-through">$${deal.was}</span></div>${stars(deal.rating)}<div style="margin-top:14px;font-size:12px;color:var(--muted)">${deal.reviews.toLocaleString()} reviews</div><div style="display:flex;gap:8px;margin-top:20px"><button class="btn btn-primary" onclick="addToCart('a-01')">Add to cart</button><button class="btn btn-ghost" onclick="navigate('product',null,'a-01')">Details</button></div></div>
  </div>
</div>
</section>
<section class="container section" style="padding-top:0">
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
  <div class="promo-mini" style="min-height:320px;padding:40px;background:#1A1A18;color:#FFF;cursor:default"><div><div class="eyebrow" style="color:rgba(255,255,255,.5)">PC Components</div><h3 style="font-size:36px;max-width:85%;color:#FFF">Build it your way.</h3><p style="max-width:70%;color:rgba(255,255,255,.7)">198 hand-picked components from the brands that actually ship.</p></div><button class="btn btn-accent" style="align-self:flex-start;margin-top:20px" onclick="navigate('category','components')">Shop components ${ico('arrow',14)}</button><img class="mini-img" src="${UN('1591488320449-011701bb6704',600)}" alt="" style="width:55%"></div>
  <div class="promo-mini" style="min-height:320px;padding:40px;background:#F2EFE4;color:var(--ink);cursor:default"><div><div class="eyebrow">Pro Program</div><h3 style="font-size:36px;max-width:85%">Made for makers, freelancers, studios.</h3><p style="max-width:70%">Volume pricing, dedicated rep, NET-30 terms.</p></div><button class="btn btn-primary" style="align-self:flex-start;margin-top:20px">Apply for Pro ${ico('arrow',14)}</button><img class="mini-img" src="${UN('1593642632559-0c6d3fc62b89',600)}" alt="" style="width:50%"></div>
</div>
</section>
<section class="container section" style="padding-top:0">
<div class="section-head"><div><div class="eyebrow" style="margin-bottom:8px">Top sellers</div><h2>Popular this month</h2></div><a href="#" class="btn btn-ghost btn-sm" onclick="navigate('category',null);return false">Browse catalog ${ico('arrow',12)}</a></div>
<div class="grid-products">${popular.map(productCard).join('')}</div>
</section>
<section class="container">
<div class="brands">
  <div class="brands-head"><div><div class="eyebrow" style="margin-bottom:8px">Our families</div><h3>Eight product lines. One engineering bench.</h3></div><p>Every YellowTech family is built around a single principle.</p></div>
  <div class="brand-grid">${['aether','mesa','halo','forge','pulse','slate','vault','boom'].map(n=>`<div class="brand-tile">${BRAND_SVGS[n]}</div>`).join('')}</div>
</div>
</section>
</main>`;}

function categoryPage(){
  const r=S.route;
  const st=S.cat;
  const cat=CATS.find(c=>c.id===r.cat);
  let list=PRODUCTS.slice();
  if(r.query){const t=r.query.toLowerCase();list=list.filter(p=>p.name.toLowerCase().includes(t));}
  if(st.cats.length)list=list.filter(p=>st.cats.includes(p.cat));
  if(st.price!=='all'){const[lo,hi]=st.price.split('-').map(Number);list=list.filter(p=>p.price>=lo&&p.price<=hi);}
  if(st.ratings.length)list=list.filter(p=>st.ratings.some(rv=>Math.floor(p.rating)>=rv));
  if(st.sort==='price-asc')list.sort((a,b)=>a.price-b.price);
  else if(st.sort==='price-desc')list.sort((a,b)=>b.price-a.price);
  else if(st.sort==='rating')list.sort((a,b)=>b.rating-a.rating);
  else if(st.sort==='newest')list.sort((a,b)=>(b.tag==='NEW'?1:0)-(a.tag==='NEW'?1:0));
  const title=r.query?`Results for "${r.query}"`:(cat?cat.name:'All Products');
  const descMap={phones:'Smartphones, tablets, and accessories. Hand-picked for build quality and longevity.',laptops:'Notebooks and compact desktops. From ultraportables to studio-grade workstations.',audio:'Headphones, speakers, and studio gear. Tuned for music, not for boardrooms.',gaming:'Consoles, controllers, and peripherals. Equipment that gets out of your way.',components:'GPUs, CPUs, boards, and storage. Parts we ship, parts we recommend.',wearables:'Watches and rings. Quiet technology for active lives.'};
  return `<main class="container">
<nav class="crumb"><a href="#" onclick="navigate('home');return false">Home</a><span class="sep">/</span><span>${cat?cat.name:(r.query?'Search':'Catalog')}</span></nav>
<header style="padding-top:16px;padding-bottom:24px"><h1 style="font-size:clamp(36px,4vw,52px);margin:0;letter-spacing:-.025em;font-weight:600;line-height:1">${title}</h1>${cat&&descMap[cat.id]?`<p style="color:var(--muted);max-width:580px;margin-top:12px;font-size:15px">${descMap[cat.id]}</p>`:''}</header>
<div class="cat-layout">
  <aside class="filters">
    <div class="filter-group"><h4>Category</h4>${CATS.map(c=>`<label class="opt"><input type="checkbox" ${st.cats.includes(c.id)?'checked':''} onchange="toggleCatFilter('${c.id}')"><span>${c.name}</span><span class="ct">${c.count}</span></label>`).join('')}</div>
    <div class="filter-group"><h4>Price</h4>${[{v:'all',l:'All prices'},{v:'0-200',l:'Under $200'},{v:'200-500',l:'$200 — $500'},{v:'500-1000',l:'$500 — $1,000'},{v:'1000-2500',l:'$1,000 — $2,500'},{v:'2500-99999',l:'$2,500 +'}].map(o=>`<label class="opt"><input type="radio" name="price" ${st.price===o.v?'checked':''} onchange="setPriceFilter('${o.v}')"><span>${o.l}</span></label>`).join('')}</div>
    <div class="filter-group"><h4>Rating</h4>${[4,3].map(rv=>`<label class="opt"><input type="checkbox" ${st.ratings.includes(rv)?'checked':''} onchange="toggleRatingFilter(${rv})">${stars(rv,11)}<span style="font-size:12px;color:var(--muted)">&amp; up</span></label>`).join('')}</div>
    <div class="filter-group"><h4>Color</h4><div class="swatches">${['#2A281F','#FAF8F2','#A38C5C','#2C4A6B','#B33A1A','#9C988A','#FFD400'].map(c=>`<div class="swatch" style="background:${c};border-color:${c==='#FAF8F2'?'var(--line-2)':c}"></div>`).join('')}</div></div>
    <button class="btn btn-ghost btn-sm" style="align-self:flex-start" onclick="resetFilters()">Reset filters</button>
  </aside>
  <div>
    <div class="toolbar"><span class="count">${list.length} ${list.length===1?'product':'products'}</span><div class="sort"><span style="color:var(--muted);font-size:12px">Sort</span><select onchange="setCatSort(this.value)"><option value="featured" ${st.sort==='featured'?'selected':''}>Featured</option><option value="newest" ${st.sort==='newest'?'selected':''}>Newest first</option><option value="price-asc" ${st.sort==='price-asc'?'selected':''}>Price: low to high</option><option value="price-desc" ${st.sort==='price-desc'?'selected':''}>Price: high to low</option><option value="rating" ${st.sort==='rating'?'selected':''}>Highest rated</option></select></div></div>
    ${list.length===0?`<div class="empty"><h3>No products match those filters.</h3><p>Try widening the price range or removing a category.</p></div>`:`<div class="grid-products">${list.map(productCard).join('')}</div>`}
  </div>
</div>
</main>`;}

function productPage(){
  const p=pById(S.route.id);
  if(!p)return`<main class="container"><div class="empty"><h3>Product not found.</h3></div></main>`;
  const cat=CATS.find(c=>c.id===p.cat);
  const st=S.pdp;
  const related=PRODUCTS.filter(x=>x.cat===p.cat&&x.id!==p.id).slice(0,4);
  const variants=(p.cat==='phones'||p.cat==='laptops')?['256GB','512GB','1TB','2TB']:(p.cat==='wearables'?['41mm','45mm','49mm']:null);
  const savings=p.was?Math.round(((p.was-p.price)/p.was)*100):0;
  const tabs=['overview','specs','reviews','shipping'];
  let tabContent='';
  if(st.tab==='overview'){
    tabContent=`<div style="display:grid;grid-template-columns:1.4fr 1fr;gap:56px"><div><h3 style="font-size:24px;letter-spacing:-.02em;margin:0 0 16px;font-weight:600">Designed without compromise.</h3><p style="color:var(--ink-2);font-size:15px;line-height:1.7;margin-bottom:24px">Every YellowTech product passes a 73-point quality protocol before it ships. We test for thermals, durability, real-world battery life, and software longevity.</p><p style="color:var(--ink-2);font-size:15px;line-height:1.7">${p.desc}</p></div><div style="background:var(--bg-2);border-radius:16px;padding:28px"><h4 style="margin:0 0 16px;font-size:14px;font-family:var(--font-mono);letter-spacing:.08em;text-transform:uppercase;color:var(--muted)">What's in the box</h4><ul style="margin:0;padding:0;list-style:none;display:flex;flex-direction:column;gap:10px">${['1× '+p.name,'1× USB-C braided cable (2m)','1× Travel pouch','1× Quick-start guide','1× YellowTech sticker pack'].map(item=>`<li style="display:flex;gap:10px;font-size:14px;color:var(--ink-2)"><span style="color:var(--ok)">${ico('check',16)}</span>${item}</li>`).join('')}</ul></div></div>`;
  }else if(st.tab==='specs'){
    tabContent=`<div style="display:grid;grid-template-columns:1fr 1fr;gap:56px">${[{h:'General',rows:[['Brand','YellowTech'],['Model','YT-'+p.id.toUpperCase()],['Released','May 2026'],['Weight','187 g']]},{h:'Performance',rows:[['Processor','YellowTech M3 Bionic'],['Memory','16 GB unified'],['Storage',variants?st.variant:'Single config'],['Battery','Up to 22 hours']]},{h:'Connectivity',rows:[['Wi-Fi','802.11ax (Wi-Fi 6E)'],['Bluetooth','5.3'],['Ports','2× USB-C, 1× 3.5mm']]},{h:'Warranty',rows:[['Warranty','2 years'],['Returns','30 days, free']]}].map(g=>`<div><h4 style="margin:0 0 16px;font-size:14px;font-family:var(--font-mono);letter-spacing:.08em;text-transform:uppercase;color:var(--muted)">${g.h}</h4><table style="width:100%;border-collapse:collapse"><tbody>${g.rows.map(([k,v])=>`<tr style="border-bottom:1px solid var(--line)"><td style="padding:12px 0;font-size:13px;color:var(--muted);width:140px">${k}</td><td style="padding:12px 0;font-size:13px;color:var(--ink);font-weight:500">${v}</td></tr>`).join('')}</tbody></table></div>`).join('')}</div>`;
  }else if(st.tab==='reviews'){
    tabContent=`<div style="display:grid;grid-template-columns:280px 1fr;gap:56px"><div><div style="font-size:56px;font-weight:600;letter-spacing:-.02em;line-height:1">${p.rating}</div>${stars(p.rating,16)}<div style="font-size:13px;color:var(--muted);margin-top:8px">Based on ${p.reviews.toLocaleString()} reviews</div><div style="margin-top:24px;display:flex;flex-direction:column;gap:8px">${[5,4,3,2,1].map(s=>{const w=s===5?78:s===4?16:s===3?4:1;return`<div style="display:flex;align-items:center;gap:10px;font-size:12px"><span style="width:12px">${s}</span><div style="flex:1;height:6px;background:var(--bg-2);border-radius:999px;overflow:hidden"><div style="width:${w}%;height:100%;background:var(--accent)"></div></div><span style="color:var(--muted);width:32px;text-align:right">${w}%</span></div>`}).join('')}</div><button class="btn btn-primary" style="margin-top:24px;width:100%">Write a review</button></div><div style="display:flex;flex-direction:column;gap:20px">${[{n:'Maya R.',d:'May 10, 2026',r:5,t:'Lives up to the spec sheet, somehow.',b:"I've owned the previous generation and was skeptical. The build quality is genuinely better. Highly recommend."},{n:'Devon K.',d:'May 04, 2026',r:5,t:'Best in class, period.',b:'I A/B-tested this against the obvious alternatives. Nothing comes close at this price.'},{n:'Priya S.',d:'Apr 28, 2026',r:4,t:'Excellent, with one small caveat.',b:'Build, performance, software — all top tier. The only nit is the included pouch feels cheap relative to the rest.'}].map(rev=>`<div class="card" style="padding:24px"><div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px"><div><div style="font-weight:600">${rev.n}</div><div style="font-size:12px;color:var(--muted);font-family:var(--font-mono);letter-spacing:.06em">${rev.d}</div></div>${stars(rev.r,12)}</div><h5 style="margin:12px 0 6px;font-size:15px;font-weight:600">${rev.t}</h5><p style="margin:0;font-size:14px;color:var(--ink-2);line-height:1.6">${rev.b}</p></div>`).join('')}</div></div>`;
  }else{
    tabContent=`<div style="max-width:720px;display:flex;flex-direction:column;gap:20px">${[{i:'truck',h:'Free 2-day delivery on orders over $99',b:'Order before 2pm local for same-day dispatch. Tracked end-to-end.'},{i:'refresh',h:'30-day no-fuss returns',b:"Change of mind? We'll send a label and refund within 5 business days."},{i:'shield',h:'Warranty & repair',b:"Manufacturer warranty plus YellowTech's optional Care+ for accidental damage."}].map(x=>`<div class="card" style="padding:24px;display:flex;gap:16px"><div style="color:var(--ink)">${ico(x.i,22)}</div><div><h4 style="margin:0 0 4px;font-size:15px;font-weight:600">${x.h}</h4><p style="margin:0;color:var(--muted);font-size:14px;line-height:1.6">${x.b}</p></div></div>`).join('')}</div>`;
  }
  return `<main class="container">
<nav class="crumb"><a href="#" onclick="navigate('home');return false">Home</a><span class="sep">/</span><a href="#" onclick="navigate('category','${p.cat}');return false">${cat.name}</a><span class="sep">/</span><span>${p.name}</span></nav>
<div class="pdp">
  <div class="gallery">
    <div class="thumbs">${p.images.map((src,i)=>`<div class="thumb${i===st.img?' active':''}" onclick="pdpImg(${i})"><img src="${src}" alt=""></div>`).join('')}</div>
    <div class="main"><img src="${p.images[st.img]}" alt="${p.name}" style="animation:fadeIn .25s ease">${p.tag?`<span class="tag" style="position:absolute;top:24px;left:24px">${p.tag}</span>`:''}</div>
  </div>
  <div class="info">
    <div class="eyebrow">${cat.name} · SKU YT-${p.id.toUpperCase()}</div>
    <h1>${p.name}</h1>
    <div class="ratings">${stars(p.rating,14)}<span style="color:var(--ink);font-weight:500">${p.rating}</span><span>·</span><span>${p.reviews.toLocaleString()} reviews</span><span>·</span><span style="color:${p.stock>20?'var(--ok)':'#B36A1A'}">${p.stock>20?'In stock':`Only ${p.stock} left`}</span></div>
    <div class="price-block"><span class="now">$${p.price.toLocaleString()}</span>${p.was?`<span class="was">$${p.was.toLocaleString()}</span>`:''} ${savings>0?`<span class="save">Save ${savings}%</span>`:''}</div>
    <p class="desc">${p.desc}</p>
    <div class="opts">
      <div><div class="label">Color · <span style="text-transform:none;letter-spacing:0;color:var(--ink)">${colorLabel(st.color)}</span></div><div class="row">${p.colors.map(c=>`<button class="chip" onclick="pdpColor('${c}')" style="width:44px;height:44px;padding:0;border-radius:999px;background:${c};border:${st.color===c?'2px solid var(--ink)':'1px solid var(--line-2)'};box-shadow:${st.color===c?'0 0 0 3px var(--bg),0 0 0 4px var(--ink)':'none'}"></button>`).join('')}</div></div>
      ${variants?`<div><div class="label">Configuration</div><div class="row">${variants.map(v=>`<div class="chip${st.variant===v?' active':''}" onclick="pdpVariant('${v}')">${v}</div>`).join('')}</div></div>`:''}
      <div><div class="label">Quantity</div><div class="qty"><button onclick="pdpQty(${Math.max(1,st.qty-1)})">${ico('minus',14)}</button><span>${st.qty}</span><button onclick="pdpQty(${st.qty+1})">${ico('plus',14)}</button></div></div>
    </div>
    <div class="cta-row"><button class="btn btn-accent btn-lg" onclick="addToCart('${p.id}',${st.qty},{color:'${st.color}',variant:'${st.variant}'})">Add to cart · $${(p.price*st.qty).toLocaleString()}</button><button class="btn btn-ghost btn-lg" onclick="addToWishlist('${p.id}')">${ico('heart',16)}</button></div>
    <div class="features"><div class="feat"><div class="ico">${ico('truck',18)}</div><div><h5>Free 2-day shipping</h5><p>Arrives by Friday, May 22</p></div></div><div class="feat"><div class="ico">${ico('refresh',18)}</div><div><h5>Free 30-day returns</h5><p>Or trade-in for store credit</p></div></div><div class="feat"><div class="ico">${ico('shield',18)}</div><div><h5>2-year YellowTech warranty</h5><p>Extendable to 4 years</p></div></div><div class="feat"><div class="ico">${ico('headset',18)}</div><div><h5>Setup help included</h5><p>Free 30-min onboarding call</p></div></div></div>
  </div>
</div>
<section style="padding:32px 0 64px;border-top:1px solid var(--line)">
  <div style="display:flex;gap:28px;border-bottom:1px solid var(--line);margin-bottom:32px">${tabs.map(t=>`<button onclick="pdpTab('${t}')" style="background:transparent;border:0;padding:14px 0;font-size:14px;font-family:var(--font-mono);letter-spacing:.06em;text-transform:uppercase;color:${st.tab===t?'var(--ink)':'var(--muted)'};font-weight:${st.tab===t?600:400};border-bottom:${st.tab===t?'2px solid var(--accent)':'2px solid transparent'};margin-bottom:-1px;cursor:pointer">${t}</button>`).join('')}</div>
  ${tabContent}
</section>
${related.length?`<section style="padding:0 0 80px"><div class="section-head"><div><div class="eyebrow" style="margin-bottom:8px">You might also like</div><h2>More from ${cat.name}</h2></div><a href="#" class="btn btn-ghost btn-sm" onclick="navigate('category','${p.cat}');return false">See all ${ico('arrow',12)}</a></div><div class="grid-products">${related.map(productCard).join('')}</div></section>`:''}
</main>`;}

function cartPage(){
  const sub=cartTotal(),ship=sub>99?0:8,tax=Math.round(sub*.0875*100)/100,total=sub+ship+tax;
  if(!S.cart.length)return`<main class="container"><nav class="crumb"><a href="#" onclick="navigate('home');return false">Home</a><span class="sep">/</span><span>Cart</span></nav><header style="padding-top:16px;padding-bottom:24px"><h1 style="font-size:clamp(36px,4vw,52px);margin:0;letter-spacing:-.025em;font-weight:600">Your cart</h1></header><div class="empty" style="padding:80px 0"><h3>Your cart is empty</h3><p>Start with our editor's picks or browse by category.</p><button class="btn btn-primary btn-lg" style="margin-top:16px" onclick="navigate('home')">Browse the catalog</button></div></main>`;
  return`<main class="container"><nav class="crumb"><a href="#" onclick="navigate('home');return false">Home</a><span class="sep">/</span><span>Cart</span></nav><header style="padding-top:16px;padding-bottom:24px"><h1 style="font-size:clamp(36px,4vw,52px);margin:0;letter-spacing:-.025em;font-weight:600">Your cart</h1><p style="color:var(--muted);margin-top:8px">${S.cart.reduce((n,l)=>n+l.qty,0)} items, awaiting checkout.</p></header>
<div class="cart-page"><div class="cart-table">${S.cart.map(l=>`<div class="cart-row"><div class="img"><img src="${l.product.images[0]}" alt=""></div><div class="meta"><div class="nm">${l.product.name}</div><div class="var">SKU YT-${l.product.id.toUpperCase()}${l.opts&&l.opts.variant?' · '+l.opts.variant:''}</div><div style="margin-top:6px;color:var(--ok);font-size:12px;font-family:var(--font-mono);letter-spacing:.06em">● In stock · ships Fri May 22</div></div><div style="display:inline-flex;align-items:center;border:1px solid var(--line-2);border-radius:999px;height:40px"><button style="width:36px;height:36px;border:0;background:transparent" onclick="updateCartQty('${l.key}',${Math.max(1,l.qty-1)})">${ico('minus',12)}</button><span style="width:32px;text-align:center;font-size:14px">${l.qty}</span><button style="width:36px;height:36px;border:0;background:transparent" onclick="updateCartQty('${l.key}',${l.qty+1})">${ico('plus',12)}</button></div><div class="price-col">$${(l.product.price*l.qty).toLocaleString()}</div><button class="icon-btn" onclick="removeFromCart('${l.key}')">${ico('close',16)}</button></div>`).join('')}<div style="display:flex;justify-content:space-between;padding:20px 0"><button class="btn btn-ghost btn-sm" onclick="navigate('home')">← Continue shopping</button></div></div>
<aside class="summary"><h3>Order summary</h3><div class="row"><span>Subtotal</span><span>$${sub.toLocaleString()}</span></div><div class="row"><span>Shipping</span><span>${ship===0?'Free':'$'+ship.toFixed(2)}</span></div><div class="row"><span>Estimated tax</span><span>$${tax.toFixed(2)}</span></div><div class="promo"><input class="input" placeholder="Promo code" style="border-radius:10px"><button class="btn btn-ghost">Apply</button></div><div class="row total"><span>Total</span><span>$${total.toLocaleString(undefined,{minimumFractionDigits:2,maximumFractionDigits:2})}</span></div><button class="btn btn-accent btn-lg" style="width:100%;margin-top:20px" onclick="navigate('checkout')">Proceed to checkout ${ico('arrow',14)}</button><div style="display:flex;gap:8px;margin-top:14px;align-items:center;color:var(--muted);font-size:12px;justify-content:center">${ico('lock',14)} Secure SSL checkout</div><div style="margin-top:24px;padding:16px;background:var(--bg-2);border-radius:12px;font-size:12px;color:var(--muted);line-height:1.6"><strong style="color:var(--ink)">Pay in 4 with Affirm.</strong> 0% APR available for qualified customers.</div></aside></div></main>`;}

function checkoutPage(){
  if(!S.cart.length)return`<main class="container"><div class="empty" style="padding:80px 0"><h3>Your cart is empty</h3><button class="btn btn-primary" style="margin-top:16px" onclick="navigate('home')">Start shopping</button></div></main>`;
  const sub=cartTotal(),ship=sub>99?0:8,tax=Math.round(sub*.0875*100)/100,total=sub+ship+tax;
  const st=S.checkout;
  const stepHTML=(n,label)=>`<div class="step${st.step===n?' active':st.step>n?' done':''}"><div class="n">${st.step>n?ico('check',12):n}</div><span>${label}</span></div>`;
  return`<main class="container"><nav class="crumb"><a href="#" onclick="navigate('home');return false">Home</a><span class="sep">/</span><a href="#" onclick="navigate('cart');return false">Cart</a><span class="sep">/</span><span>Checkout</span></nav><header style="padding-top:16px;padding-bottom:24px"><h1 style="font-size:clamp(32px,3.5vw,44px);margin:0;letter-spacing:-.025em;font-weight:600">Checkout</h1></header>
<div class="checkout-steps">${stepHTML(1,'Contact')}${stepHTML(2,'Shipping')}${stepHTML(3,'Payment')}</div>
<div class="checkout">
<div>
  <div class="form-block"><div style="display:flex;justify-content:space-between;align-items:center"><h3 style="margin:0">Contact</h3>${st.step>1?`<button class="btn btn-ghost btn-sm" onclick="checkoutStep(1)">Edit</button>`:''}</div>${st.step===1?`<div style="margin-top:20px"><div class="form-grid"><div class="field wide"><label>Email</label><input placeholder="you@example.com"></div></div><label style="display:flex;align-items:center;gap:8px;margin-top:14px;font-size:13px;color:var(--muted)"><input type="checkbox" checked> Email me about new arrivals &amp; exclusive deals.</label><button class="btn btn-primary" style="margin-top:20px" onclick="checkoutStep(2)">Continue to shipping</button></div>`:`<p style="margin-top:12px;color:var(--muted);font-size:14px">guest@yellowtech.shop</p>`}</div>
  ${st.step>=2?`<div class="form-block"><div style="display:flex;justify-content:space-between;align-items:center"><h3 style="margin:0">Shipping address</h3>${st.step>2?`<button class="btn btn-ghost btn-sm" onclick="checkoutStep(2)">Edit</button>`:''}</div>${st.step===2?`<div style="margin-top:20px"><div class="form-grid"><div class="field"><label>First name</label><input></div><div class="field"><label>Last name</label><input></div><div class="field wide"><label>Street address</label><input placeholder="123 Main St"></div><div class="field"><label>City</label><input></div><div class="field"><label>ZIP</label><input></div><div class="field wide"><label>Country</label><select><option>United States</option><option>Canada</option><option>United Kingdom</option></select></div></div><h4 style="margin:24px 0 12px;font-size:13px;font-family:var(--font-mono);letter-spacing:.08em;text-transform:uppercase;color:var(--muted)">Shipping method</h4><div style="display:flex;flex-direction:column;gap:8px"><label class="pay-option active"><input type="radio" name="ship" checked><span class="nm">Standard · 2-day</span><span class="badge">FREE over $99</span></label><label class="pay-option"><input type="radio" name="ship"><span class="nm">Express · Next day before noon</span><span class="badge">$18.00</span></label></div><button class="btn btn-primary" style="margin-top:20px" onclick="checkoutStep(3)">Continue to payment</button></div>`:`<p style="margin-top:12px;color:var(--muted);font-size:14px">Your shipping address</p>`}</div>`:''}
  ${st.step===3?`<div class="form-block"><h3 style="margin:0">Payment</h3><div class="pay-options" style="margin-top:20px"><label class="pay-option${st.pay==='card'?' active':''}"><input type="radio" name="pay" ${st.pay==='card'?'checked':''} onchange="checkoutPay('card')">${ico('card')}<span class="nm">Credit / Debit Card</span><span class="badge">Visa · MC · Amex</span></label><label class="pay-option${st.pay==='apple'?' active':''}"><input type="radio" name="pay" ${st.pay==='apple'?'checked':''} onchange="checkoutPay('apple')"><span style="width:18px;font-weight:600;font-size:14px"></span><span class="nm">Apple Pay</span><span class="badge">Touch ID</span></label><label class="pay-option${st.pay==='affirm'?' active':''}"><input type="radio" name="pay" ${st.pay==='affirm'?'checked':''} onchange="checkoutPay('affirm')"><span style="width:18px;font-weight:600;font-size:12px">aff</span><span class="nm">Pay in 4 with Affirm</span><span class="badge">0% APR</span></label></div>${st.pay==='card'?`<div style="margin-top:24px"><div class="form-grid"><div class="field wide"><label>Card number</label><input placeholder="1234 5678 9012 3456"></div><div class="field wide"><label>Name on card</label><input></div><div class="field"><label>Expiry</label><input placeholder="MM/YY"></div><div class="field"><label>CVC</label><input placeholder="123"></div></div></div>`:''}<button class="btn btn-accent btn-lg" style="margin-top:28px;width:100%" onclick="placeOrder()">Place order · $${total.toLocaleString(undefined,{minimumFractionDigits:2,maximumFractionDigits:2})} ${ico('arrow',14)}</button><div style="display:flex;gap:8px;margin-top:14px;align-items:center;color:var(--muted);font-size:12px;justify-content:center">${ico('lock',14)} Your payment is encrypted end-to-end.</div></div>`:''}
</div>
<aside class="summary"><h3>Order summary</h3><div style="display:flex;flex-direction:column;gap:12px;margin-bottom:16px;padding-bottom:16px;border-bottom:1px solid var(--line)">${S.cart.map(l=>`<div style="display:flex;gap:12px;align-items:center"><div style="width:56px;height:56px;border-radius:10px;background:var(--bg-2);overflow:hidden;position:relative;flex-shrink:0"><img src="${l.product.images[0]}" alt="" style="width:100%;height:100%;object-fit:cover"><span style="position:absolute;top:-6px;right:-6px;width:20px;height:20px;border-radius:999px;background:var(--ink);color:var(--bg);font-size:11px;font-weight:600;display:grid;place-items:center;border:2px solid var(--surface)">${l.qty}</span></div><div style="flex:1;font-size:13px"><div style="font-weight:500">${l.product.name}</div>${l.opts&&l.opts.variant?`<div style="color:var(--muted);font-family:var(--font-mono);font-size:11px;margin-top:2px">${l.opts.variant}</div>`:''}</div><div style="font-weight:600;font-size:13px">$${(l.product.price*l.qty).toLocaleString()}</div></div>`).join('')}</div><div class="row"><span>Subtotal</span><span>$${sub.toLocaleString()}</span></div><div class="row"><span>Shipping</span><span>${ship===0?'Free':'$'+ship.toFixed(2)}</span></div><div class="row"><span>Tax</span><span>$${tax.toFixed(2)}</span></div><div class="row total"><span>Total</span><span>$${total.toLocaleString(undefined,{minimumFractionDigits:2,maximumFractionDigits:2})}</span></div></aside>
</div></main>`;}

function confirmPage(){
  const order=S.route.order||'YT0X9P2A';
  return`<main class="container"><div class="confirm-card"><div class="check">${ico('check',32,2.5)}</div><h1>Thank you. Your order is in.</h1><p style="color:var(--muted);max-width:380px;margin:0 auto 8px">We've sent a confirmation to your email. You'll get tracking as soon as your order ships — typically within 24 hours.</p><div class="order-num">Order #${order}</div><div class="summary-mini"><div style="display:flex;justify-content:space-between;margin-bottom:12px"><div><div style="font-family:var(--font-mono);font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:var(--muted)">Estimated delivery</div><div style="font-weight:600;margin-top:4px">Friday, May 22</div></div><div style="text-align:right"><div style="font-family:var(--font-mono);font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:var(--muted)">Method</div><div style="font-weight:600;margin-top:4px">Standard · 2-day</div></div></div></div><div style="display:flex;gap:10px;justify-content:center;margin-top:24px"><button class="btn btn-primary" onclick="navigate('home')">Continue shopping</button><button class="btn btn-ghost">View order status</button></div></div></main>`;}

// ── PDP HANDLERS ──────────────────────────────────────────────────────
function pdpImg(i){S.pdp.img=i;render();}
function pdpColor(c){S.pdp.color=c;render();}
function pdpVariant(v){S.pdp.variant=v;render();}
function pdpQty(q){S.pdp.qty=q;render();}
function pdpTab(t){S.pdp.tab=t;render();}

// ── CATEGORY FILTER HANDLERS ──────────────────────────────────────────
function toggleCatFilter(id){const s=S.cat.cats;S.cat.cats=s.includes(id)?s.filter(x=>x!==id):[...s,id];render();}
function toggleRatingFilter(r){const s=S.cat.ratings;S.cat.ratings=s.includes(r)?s.filter(x=>x!==r):[...s,r];render();}
function setPriceFilter(v){S.cat.price=v;render();}
function setCatSort(v){S.cat.sort=v;render();}
function resetFilters(){S.cat={sort:'featured',price:'all',cats:S.route.cat?[S.route.cat]:[],ratings:[]};render();}

// ── CHECKOUT HANDLERS ─────────────────────────────────────────────────
function checkoutStep(n){S.checkout.step=n;render();}
function checkoutPay(m){S.checkout.pay=m;render();}
function placeOrder(){
  const order='YT'+Math.random().toString(36).slice(2,8).toUpperCase();
  S.cart=[];updateCartUI();
  navigate('confirm',null,null,null,order);
}

// ── MAIN RENDER ───────────────────────────────────────────────────────
function render(){
  const r=S.route;
  let html='';
  if(r.page==='home'){html=homePage();startCountdown();}
  else{if(S.cdTimer){clearInterval(S.cdTimer);S.cdTimer=null;}}
  if(r.page==='category')html=categoryPage();
  else if(r.page==='product')html=productPage();
  else if(r.page==='cart')html=cartPage();
  else if(r.page==='checkout')html=checkoutPage();
  else if(r.page==='confirm')html=confirmPage();
  $('app').innerHTML=html;
  updateNav();
}

// ── INIT ──────────────────────────────────────────────────────────────
render();
renderDrawer();

</script>
</body>
</html>
