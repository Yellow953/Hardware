<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Admin') — YellowTech</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<style>
:root{--bg:#F5F5F3;--surface:#FFFFFF;--surface-2:#F0F0EE;--line:#E8E8E4;--line-2:#DDDDD8;--ink:#111111;--ink-2:#262624;--muted:#6B6A66;--muted-2:#A1A09B;--accent:#FFD400;--accent-ink:#111111;--danger:#C0392B;--ok:#1A7A49;--warn:#C47B0A;--radius:8px;--radius-lg:12px;--font-sans:'Inter Tight',system-ui,sans-serif;--font-mono:'JetBrains Mono',monospace;--sidebar:240px;--sidebar-bg:#111111;--sidebar-surface:#1C1C19;--sidebar-line:rgba(255,255,255,.08);--sidebar-ink:#FFFFFF;--sidebar-muted:rgba(255,255,255,.45);--sidebar-muted-2:rgba(255,255,255,.22)}
*{box-sizing:border-box}html,body{margin:0;padding:0;background:var(--bg);color:var(--ink);font-family:var(--font-sans);-webkit-font-smoothing:antialiased;font-size:14px}
a{color:inherit;text-decoration:none}button{font-family:inherit;cursor:pointer}img{display:block;max-width:100%}
.mono{font-family:var(--font-mono)}
/* Layout */
.admin-wrap{min-height:100vh}
/* Sidebar — stays dark */
.sidebar{background:var(--sidebar-bg);border-right:1px solid var(--sidebar-line);display:flex;flex-direction:column;position:fixed;top:0;left:0;bottom:0;width:var(--sidebar);z-index:10;overflow-y:auto}
.sidebar-logo{display:flex;align-items:center;gap:10px;padding:22px 20px 18px;border-bottom:1px solid var(--sidebar-line)}
.logo-mark{width:30px;height:30px;border-radius:7px;background:var(--accent);display:grid;place-items:center;font-weight:700;font-size:14px;color:#111;flex-shrink:0}
.sidebar-logo .name{font-size:15px;font-weight:700;letter-spacing:-.02em;color:var(--sidebar-ink)}
.sidebar-logo .sub{font-size:10px;font-family:var(--font-mono);letter-spacing:.1em;text-transform:uppercase;color:var(--sidebar-muted)}
.nav-section{padding:16px 12px 8px}
.nav-label{font-family:var(--font-mono);font-size:9px;letter-spacing:.14em;text-transform:uppercase;color:var(--sidebar-muted-2);padding:0 8px;margin-bottom:4px}
.nav-item{display:flex;align-items:center;gap:10px;padding:9px 10px;border-radius:var(--radius);color:var(--sidebar-muted);font-size:13px;font-weight:500;transition:background .15s,color .15s;margin-bottom:2px}
.nav-item:hover{background:var(--sidebar-surface);color:rgba(255,255,255,.8)}
.nav-item.active{background:var(--sidebar-surface);color:var(--sidebar-ink)}
.nav-item .ico{width:18px;display:grid;place-items:center;flex-shrink:0;opacity:.6}
.nav-item.active .ico,.nav-item:hover .ico{opacity:1}
.nav-item .badge{margin-left:auto;font-family:var(--font-mono);font-size:10px;padding:2px 7px;border-radius:999px;background:var(--accent);color:#111;font-weight:700}
.sidebar-foot{margin-top:auto;padding:12px;border-top:1px solid var(--sidebar-line)}
.sidebar-user{display:flex;align-items:center;gap:10px;padding:10px;border-radius:var(--radius);color:var(--sidebar-muted)}
.user-avatar{width:32px;height:32px;border-radius:999px;background:rgba(255,255,255,.1);display:grid;place-items:center;font-size:12px;font-weight:700;color:#fff;flex-shrink:0}
.sidebar-user .uname{font-size:13px;font-weight:500;color:rgba(255,255,255,.85)}
.sidebar-user .urole{font-size:11px;font-family:var(--font-mono);color:var(--sidebar-muted);text-transform:uppercase;letter-spacing:.06em}
/* Main */
.admin-main{margin-left:var(--sidebar);width:calc(100% - var(--sidebar));min-height:100vh;display:flex;flex-direction:column;background:var(--bg)}
.topbar{display:flex;align-items:center;justify-content:space-between;height:60px;padding:0 32px;border-bottom:1px solid var(--line);background:var(--surface);position:sticky;top:0;z-index:5;box-shadow:0 1px 0 var(--line)}
.topbar h1{margin:0;font-size:18px;font-weight:700;letter-spacing:-.02em}
.topbar-actions{display:flex;align-items:center;gap:10px}
.page-body{padding:32px;flex:1}
/* Buttons */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;height:36px;padding:0 16px;border-radius:var(--radius);border:1px solid transparent;font-size:13px;font-weight:500;letter-spacing:-.005em;transition:all .15s;white-space:nowrap;cursor:pointer}
.btn-primary{background:var(--ink);color:var(--bg);border-color:var(--ink)}.btn-primary:hover{background:var(--ink-2)}
.btn-accent{background:var(--accent);color:#111;border-color:var(--accent)}.btn-accent:hover{filter:brightness(.95)}
.btn-ghost{background:transparent;color:var(--ink-2);border-color:var(--line-2)}.btn-ghost:hover{background:var(--surface-2)}
.btn-danger{background:transparent;color:var(--danger);border-color:var(--danger)}.btn-danger:hover{background:rgba(192,57,43,.1)}
.btn-sm{height:30px;padding:0 12px;font-size:12px}
/* Cards */
.card{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius-lg);padding:24px}
/* Stats */
.stats-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px;margin-bottom:28px}
.stat-card{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius-lg);padding:20px 24px}
.stat-card .label{font-family:var(--font-mono);font-size:10px;letter-spacing:.12em;text-transform:uppercase;color:var(--muted);margin-bottom:10px}
.stat-card .value{font-size:30px;font-weight:700;letter-spacing:-.03em;line-height:1}
.stat-card .sub{font-size:12px;color:var(--muted);margin-top:6px}
/* Table */
.table-wrap{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius-lg);overflow:hidden}
table{width:100%;border-collapse:collapse}
thead{background:var(--surface-2)}
th{padding:11px 16px;text-align:left;font-family:var(--font-mono);font-size:10px;letter-spacing:.12em;text-transform:uppercase;color:var(--muted);font-weight:500;border-bottom:1px solid var(--line)}
td{padding:13px 16px;border-bottom:1px solid var(--line);vertical-align:middle;font-size:13px}
tr:last-child td{border-bottom:0}
tr:hover td{background:#FAFAF8}
/* Status pill */
.status{display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:999px;font-family:var(--font-mono);font-size:10px;letter-spacing:.08em;text-transform:uppercase;font-weight:600}
.status::before{content:'';width:5px;height:5px;border-radius:999px;background:currentColor;flex-shrink:0}
.status-pending{color:var(--warn);background:rgba(232,160,32,.12)}
.status-processing{color:#5B8FD6;background:rgba(91,143,214,.12)}
.status-shipped{color:var(--ok);background:rgba(26,122,73,.12)}
.status-delivered{color:var(--ok);background:rgba(26,122,73,.12)}
.status-cancelled{color:var(--danger);background:rgba(192,57,43,.12)}
/* Form */
.form-grid{display:grid;gap:18px}
.form-grid.two{grid-template-columns:1fr 1fr}
.field-group label{display:block;font-family:var(--font-mono);font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:7px}
.field-group input,.field-group select,.field-group textarea{width:100%;padding:0 14px;border-radius:var(--radius);border:1px solid var(--line-2);background:var(--surface-2);color:var(--ink);font-family:inherit;font-size:14px;outline:none;transition:border-color .2s}
.field-group input,.field-group select{height:40px}
.field-group textarea{padding:12px 14px;resize:vertical;min-height:90px;line-height:1.5}
.field-group input:focus,.field-group select:focus,.field-group textarea:focus{border-color:var(--accent)}
/* Toggle */
.toggle{position:relative;width:38px;height:22px;flex-shrink:0}
.toggle input{opacity:0;width:0;height:0;position:absolute}
.toggle-track{display:block;width:38px;height:22px;background:var(--line-2);border-radius:999px;cursor:pointer;transition:background .2s}
.toggle input:checked + .toggle-track{background:var(--ok)}
.toggle-track::after{content:'';position:absolute;top:3px;left:3px;width:16px;height:16px;border-radius:999px;background:#fff;transition:transform .2s}
.toggle input:checked + .toggle-track::after{transform:translateX(16px)}
/* Flash */
.flash{padding:12px 18px;border-radius:var(--radius);font-size:13px;margin-bottom:20px;border:1px solid}
.flash-success{background:rgba(26,122,73,.1);border-color:rgba(26,122,73,.3);color:var(--ok)}
.flash-error{background:rgba(192,57,43,.1);border-color:rgba(192,57,43,.3);color:var(--danger)}
/* Search input */
.search-input{height:36px;padding:0 14px;border-radius:var(--radius);border:1px solid var(--line-2);background:var(--surface-2);color:var(--ink);font-size:13px;font-family:inherit;outline:none;width:240px}
.search-input:focus{border-color:var(--accent)}
/* Pagination */
.pagination{display:flex;gap:4px;justify-content:center;padding-top:20px}
.pagination a,.pagination span{display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:var(--radius);border:1px solid var(--line);font-size:12px;font-family:var(--font-mono);color:var(--muted);transition:all .15s}
.pagination a:hover{border-color:var(--line-2);color:var(--ink)}
.pagination span.active{background:var(--accent);border-color:var(--accent);color:#111;font-weight:700}
/* Product thumb */
.prod-thumb{width:44px;height:44px;border-radius:8px;overflow:hidden;background:var(--surface-2);flex-shrink:0}
.prod-thumb img{width:100%;height:100%;object-fit:cover}
/* Tag chip */
.tag-chip{display:inline-block;padding:2px 8px;border-radius:4px;font-family:var(--font-mono);font-size:10px;letter-spacing:.06em;background:var(--surface-2);color:var(--muted)}
</style>
@yield('styles')
</head>
<body>
<div class="admin-wrap">
  {{-- Sidebar --}}
  <aside class="sidebar">
    <div class="sidebar-logo">
      <div class="logo-mark">Y</div>
      <div><div class="name">YellowTech</div><div class="sub">Admin</div></div>
    </div>

    <div class="nav-section">
      <div class="nav-label">Main</div>
      <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active':'' }}">
        <span class="ico">{!! svgi('globe',16) !!}</span> Dashboard
      </a>
    </div>

    <div class="nav-section">
      <div class="nav-label">Catalog</div>
      <a href="{{ route('admin.products.index') }}" class="nav-item {{ request()->routeIs('admin.products.*') ? 'active':'' }}">
        <span class="ico">{!! svgi('cart',16) !!}</span> Products
      </a>
    </div>

    <div class="nav-section">
      <div class="nav-label">Commerce</div>
      <a href="{{ route('admin.orders.index') }}" class="nav-item {{ request()->routeIs('admin.orders.*') ? 'active':'' }}">
        <span class="ico">{!! svgi('truck',16) !!}</span> Orders
        @php $pending = \App\Models\Order::where('status','pending')->count(); @endphp
        @if($pending)<span class="badge">{{ $pending }}</span>@endif
      </a>
    </div>

    <div class="nav-section" style="margin-top:auto">
      <a href="{{ route('store.home') }}" class="nav-item">
        <span class="ico">{!! svgi('arrow',16) !!}</span> View Store
      </a>
    </div>

    <div class="sidebar-foot">
      <div class="sidebar-user">
        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
        <div>
          <div class="uname">{{ auth()->user()->name }}</div>
          <div class="urole">Admin</div>
        </div>
      </div>
      <form action="{{ route('logout') }}" method="POST" style="margin-top:6px">
        @csrf
        <button type="submit" class="btn btn-sm" style="width:100%;justify-content:center;background:rgba(255,255,255,.07);color:rgba(255,255,255,.6);border-color:rgba(255,255,255,.1)">Sign out</button>
      </form>
    </div>
  </aside>

  {{-- Main --}}
  <main class="admin-main">
    <div class="topbar">
      <h1>@yield('page-title', 'Dashboard')</h1>
      <div class="topbar-actions">@yield('topbar-actions')</div>
    </div>
    <div class="page-body">
      @if(session('success'))
        <div class="flash flash-success">{{ session('success') }}</div>
      @endif
      @if(session('error'))
        <div class="flash flash-error">{{ session('error') }}</div>
      @endif
      @yield('content')
    </div>
  </main>
</div>
@yield('scripts')
</body>
</html>
