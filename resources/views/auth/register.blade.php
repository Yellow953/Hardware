<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create account — YellowTech Hardware</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}html,body{margin:0;padding:0;font-family:'Inter Tight',system-ui,sans-serif;-webkit-font-smoothing:antialiased}
a{color:inherit;text-decoration:none}button,input{font-family:inherit}
.auth-wrap{display:grid;grid-template-columns:1fr 1fr;min-height:100vh}
.auth-panel{display:flex;flex-direction:column;justify-content:center;align-items:center;padding:48px 40px;background:#fff}
.auth-visual{background:linear-gradient(135deg,#0F3460 0%,#16213E 50%,#1A1A2E 100%);position:relative;overflow:hidden;display:flex;flex-direction:column;justify-content:flex-end;padding:56px}
.auth-visual::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse 60% 50% at 70% 25%,rgba(255,212,0,.12),transparent);z-index:1}
.auth-visual img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.2;mix-blend-mode:luminosity}
.auth-visual .quote{position:relative;z-index:2;max-width:400px}
.auth-visual .quote p{font-size:clamp(24px,2.8vw,38px);font-weight:700;color:#fff;line-height:1.1;letter-spacing:-.03em;margin:0 0 18px}
.auth-visual .quote p em{font-style:normal;color:#FFD400}
.auth-visual .quote span{font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.35)}
.auth-logo{display:flex;align-items:center;gap:10px;margin-bottom:36px}
.logo-mark{width:34px;height:34px;border-radius:9px;background:#FFD400;display:grid;place-items:center;font-weight:800;font-size:15px;color:#111;flex-shrink:0;font-family:'JetBrains Mono',monospace}
.auth-logo .name{font-size:17px;font-weight:700;letter-spacing:-.02em;color:#111}
.auth-card{width:100%;max-width:380px}
.auth-card h1{font-size:30px;font-weight:700;letter-spacing:-.03em;margin:0 0 6px;color:#111}
.auth-card .sub{font-size:14px;color:#6B6A66;margin:0 0 28px}
.field-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.field-group{margin-bottom:14px}
.field-group label{display:block;font-family:'JetBrains Mono',monospace;font-size:10px;letter-spacing:.12em;text-transform:uppercase;color:#6B6A66;margin-bottom:7px}
.field-group input{width:100%;height:46px;padding:0 16px;border-radius:10px;border:1px solid #DEDDD8;background:#fff;font-size:14px;color:#111;outline:none;transition:border-color .2s}
.field-group input:focus{border-color:#111}
.field-group input.is-invalid{border-color:#B33A1A}
.invalid-feedback{font-size:12px;color:#B33A1A;margin-top:5px}
.btn-submit{width:100%;height:50px;border-radius:999px;background:#FFD400;color:#111;border:0;font-size:15px;font-weight:600;letter-spacing:-.01em;cursor:pointer;transition:filter .2s;margin-top:6px;margin-bottom:18px}
.btn-submit:hover{filter:brightness(.96)}
.auth-alt{text-align:center;font-size:13px;color:#6B6A66}
.auth-alt a{color:#111;font-weight:500;text-decoration:underline;text-underline-offset:3px}
.nav-back{display:inline-flex;align-items:center;gap:6px;font-size:13px;color:#6B6A66;margin-bottom:36px;transition:color .2s}
.nav-back:hover{color:#111}
.perks{display:flex;flex-direction:column;gap:10px;margin-bottom:24px}
.perk{display:flex;align-items:center;gap:8px;font-size:13px;color:#6B6A66}
.perk-dot{width:6px;height:6px;border-radius:999px;background:#FFD400;flex-shrink:0}
@media(max-width:768px){.auth-visual{display:none}.auth-wrap{grid-template-columns:1fr}}
</style>
</head>
<body>
<div class="auth-wrap">
  <div class="auth-panel">
    <div class="auth-card">
      <a href="{{ route('store.home') }}" class="nav-back">← Back to store</a>
      <div class="auth-logo">
        <div class="logo-mark">Y</div>
        <span class="name">YellowTech Hardware</span>
      </div>
      <h1>Create account</h1>
      <p class="sub">Join thousands of tech enthusiasts.</p>

      <div class="perks">
        <div class="perk"><div class="perk-dot"></div>Order tracking & history</div>
        <div class="perk"><div class="perk-dot"></div>Exclusive member deals</div>
        <div class="perk"><div class="perk-dot"></div>Priority support access</div>
      </div>

      <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="field-group">
          <label>Full name</label>
          <input type="text" name="name" value="{{ old('name') }}" placeholder="John Doe" autocomplete="name" class="{{ $errors->has('name') ? 'is-invalid':'' }}" required autofocus>
          @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="field-group">
          <label>Email address</label>
          <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" class="{{ $errors->has('email') ? 'is-invalid':'' }}" required>
          @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="field-row">
          <div class="field-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="••••••••" autocomplete="new-password" class="{{ $errors->has('password') ? 'is-invalid':'' }}" required>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>
          <div class="field-group">
            <label>Confirm password</label>
            <input type="password" name="password_confirmation" placeholder="••••••••" autocomplete="new-password" required>
          </div>
        </div>
        <button type="submit" class="btn-submit">Create account →</button>
      </form>
      <div class="auth-alt">Already have an account? <a href="{{ route('login') }}">Sign in</a></div>
    </div>
  </div>

  <div class="auth-visual">
    <img src="https://images.unsplash.com/photo-1592750475338-74b7b21085ab?w=1200&q=80&auto=format&fit=crop" alt="">
    <div class="quote">
      <p>Gear up for<br><em>what's next.</em></p>
      <span>YellowTech Hardware · Est. 2020</span>
    </div>
  </div>
</div>
</body>
</html>
