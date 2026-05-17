<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign in — YellowTech Hardware</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}html,body{margin:0;padding:0;font-family:'Inter Tight',system-ui,sans-serif;-webkit-font-smoothing:antialiased}
a{color:inherit;text-decoration:none}button,input{font-family:inherit}
.auth-wrap{display:grid;grid-template-columns:1fr 1fr;min-height:100vh}
.auth-panel{display:flex;flex-direction:column;justify-content:center;align-items:center;padding:48px 40px;background:#fff}
.auth-visual{background:linear-gradient(135deg,#111111 0%,#1C1C19 100%);position:relative;overflow:hidden;display:flex;flex-direction:column;justify-content:flex-end;padding:56px}
.auth-visual::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse 70% 60% at 60% 30%,rgba(255,212,0,.15),transparent),radial-gradient(ellipse 50% 40% at 20% 70%,rgba(179,58,26,.12),transparent);z-index:1}
.auth-visual img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.22;mix-blend-mode:luminosity}
.auth-visual .quote{position:relative;z-index:2;max-width:400px}
.auth-visual .quote p{font-size:clamp(24px,2.8vw,38px);font-weight:700;color:#fff;line-height:1.1;letter-spacing:-.03em;margin:0 0 18px}
.auth-visual .quote p em{font-style:normal;color:#FFD400}
.auth-visual .quote span{font-family:'JetBrains Mono',monospace;font-size:11px;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.35)}
.auth-logo{display:flex;align-items:center;gap:10px;margin-bottom:40px}
.logo-mark{width:34px;height:34px;border-radius:9px;background:#FFD400;display:grid;place-items:center;font-weight:800;font-size:15px;color:#111;flex-shrink:0;font-family:'JetBrains Mono',monospace}
.auth-logo .name{font-size:17px;font-weight:700;letter-spacing:-.02em;color:#111}
.auth-card{width:100%;max-width:380px}
.auth-card h1{font-size:30px;font-weight:700;letter-spacing:-.03em;margin:0 0 6px;color:#111}
.auth-card .sub{font-size:14px;color:#6B6A66;margin:0 0 32px}
.field-group{margin-bottom:16px}
.field-group label{display:block;font-family:'JetBrains Mono',monospace;font-size:10px;letter-spacing:.12em;text-transform:uppercase;color:#6B6A66;margin-bottom:7px}
.field-group input{width:100%;height:46px;padding:0 16px;border-radius:10px;border:1px solid #DEDDD8;background:#fff;font-size:14px;color:#111;outline:none;transition:border-color .2s}
.field-group input:focus{border-color:#111}
.field-group input.is-invalid{border-color:#B33A1A}
.invalid-feedback{font-size:12px;color:#B33A1A;margin-top:5px}
.check-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px}
.check-label{display:flex;align-items:center;gap:8px;font-size:13px;color:#6B6A66;cursor:pointer}
.check-label input{width:16px;height:16px;accent-color:#111;cursor:pointer}
.forgot{font-size:13px;color:#6B6A66;text-decoration:underline;text-underline-offset:3px}
.forgot:hover{color:#111}
.btn-submit{width:100%;height:50px;border-radius:999px;background:#FFD400;color:#111;border:0;font-size:15px;font-weight:600;letter-spacing:-.01em;cursor:pointer;transition:filter .2s;margin-bottom:20px}
.btn-submit:hover{filter:brightness(.96)}
.auth-alt{text-align:center;font-size:13px;color:#6B6A66}
.auth-alt a{color:#111;font-weight:500;text-decoration:underline;text-underline-offset:3px}
.nav-back{display:inline-flex;align-items:center;gap:6px;font-size:13px;color:#6B6A66;margin-bottom:40px;transition:color .2s}
.nav-back:hover{color:#111}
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
      <h1>Welcome back</h1>
      <p class="sub">Sign in to your account to continue.</p>

      <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="field-group">
          <label>Email address</label>
          <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" class="{{ $errors->has('email') ? 'is-invalid':'' }}" required autofocus>
          @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="field-group">
          <label>Password</label>
          <input type="password" name="password" placeholder="••••••••" autocomplete="current-password" class="{{ $errors->has('password') ? 'is-invalid':'' }}" required>
          @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="check-row">
          <label class="check-label">
            <input type="checkbox" name="remember" {{ old('remember') ? 'checked':'' }}>
            Remember me
          </label>
          @if(Route::has('password.request'))
          <a href="{{ route('password.request') }}" class="forgot">Forgot password?</a>
          @endif
        </div>
        <button type="submit" class="btn-submit">Sign in →</button>
      </form>
      <div class="auth-alt">Don't have an account? <a href="{{ route('register') }}">Create one free</a></div>
    </div>
  </div>

  <div class="auth-visual">
    <img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=1200&q=80&auto=format&fit=crop" alt="">
    <div class="quote">
      <p>Premium hardware,<br>delivered <em>fast.</em></p>
      <span>YellowTech Hardware · Est. 2020</span>
    </div>
  </div>
</div>
</body>
</html>
