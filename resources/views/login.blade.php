<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In — Fixify</title>
  <meta name="description" content="Login to your Fixify account">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-split-body">

<div class="auth-split-wrapper">

  <!-- LEFT SIDE: IMAGE CONTENT (Image Left) -->
  <div class="auth-image-side anim-slide-left">
    <div class="auth-image-content">
      <div class="auth-logo-icon" style="margin-bottom: 24px;"><i class="fa-solid fa-shield-halved"></i></div>
      <h2 class="delay-1">Excellence in Every Detail</h2>
      <p class="delay-2">Welcome to Pakistan's premier platform for elite service professionals and discerning customers.</p>
    </div>
  </div>

  <!-- RIGHT SIDE: FORM CONTENT (Form Right) -->
  <div class="auth-form-side anim-slide-right">
    <div class="auth-form-container">
      <a href="{{ route('home') }}" class="auth-back-home" style="position:static;margin-bottom:40px;display:inline-block;font-weight:600;font-size:0.85rem"><i class="fa-solid fa-arrow-left"></i> BACK TO HOME</a>
      
      <div class="auth-logo" style="text-align:left;margin-bottom:48px">
        <h1 style="color:var(--charcoal);margin:0;font-size:2rem;letter-spacing:-1px">Fixify</h1>
        <p style="color:var(--muted);font-size:1rem;margin-top:4px">Sign in to your professional workspace</p>
      </div>

      @if(session('error'))
        <div style="background:rgba(239,68,68,0.05);border-radius:12px;padding:16px;font-size:0.85rem;color:var(--danger);display:flex;gap:10px;align-items:center;margin-bottom:28px;border:1px solid rgba(239,68,68,0.1)">
          <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
        </div>
      @endif

      @if(session('success'))
        <div style="background:rgba(34,197,94,0.05);border-radius:12px;padding:16px;font-size:0.85rem;color:var(--success);display:flex;gap:10px;align-items:center;margin-bottom:28px;border:1px solid rgba(34,197,94,0.1)">
          <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
      @endif

      <form method="POST" action="{{ route('login.store') }}" id="login-form">
        @csrf
        @if(request()->has('redirect'))
            <input type="hidden" name="redirect" value="{{ request('redirect') }}">
        @endif

        <div class="auth-form-group" style="margin-bottom: 24px;">
          <label class="auth-label" style="text-transform:uppercase;letter-spacing:1px;font-size:0.7rem;color:var(--muted)">Email Address</label>
          <div class="auth-input-wrap has-icon">
            <input type="email" name="email" id="login-email" class="auth-input" placeholder="name@company.com" value="{{ old('email') }}" required data-validate="true" autocomplete="email" style="height:52px;background:#f9f9f9">
            <span class="auth-input-icon"><i class="fa-solid fa-envelope"></i></span>
          </div>
          @error('email')
            <div class="auth-hint error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
          @enderror
        </div>

        <div class="auth-form-group" style="margin-bottom: 24px;">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
            <label class="auth-label" style="margin-bottom:0;text-transform:uppercase;letter-spacing:1px;font-size:0.7rem;color:var(--muted)">Password</label>
            <a href="#" style="font-size:0.75rem;color:var(--mustard-dark);font-weight:600">Forgot?</a>
          </div>
          <div class="auth-input-wrap has-icon">
            <input type="password" name="password" id="login-password" class="auth-input" placeholder="••••••••" required autocomplete="current-password" style="height:52px;background:#f9f9f9">
            <span class="auth-input-icon pw-toggle" style="cursor:pointer">
              <i class="fa-solid fa-eye"></i>
            </span>
          </div>
          @error('password')
            <div class="auth-hint error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>
          @enderror
        </div>

        <div style="display:flex;align-items:center;gap:10px;margin-bottom:32px">
          <input type="checkbox" id="remember-me" name="remember" style="width:18px;height:18px;accent-color:var(--mustard);cursor:pointer">
          <label for="remember-me" style="font-size:0.9rem;color:var(--muted);cursor:pointer">Keep me signed in</label>
        </div>

        <button type="submit" class="auth-btn auth-btn-primary" style="width:100%;justify-content:center;margin-bottom:24px;height:56px;font-size:1rem;font-weight:700;border-radius:12px;">
          Sign In to Fixify
        </button>
      </form>

      <!-- Social Login -->
      <div class="social-login-container" style="display:flex; gap:12px; margin-bottom: 24px;">
        <a href="{{ route('auth.google') }}" class="auth-btn auth-btn-secondary" style="flex:1; display:flex; align-items:center; justify-content:center; gap:8px; text-decoration:none; padding:10px; font-size:0.9rem;">
                    <i class="fa-brands fa-google" style="color:#DB4437;"></i> Sign in with Google
                </a>
      </div>
      
      <div style="display:flex; align-items:center; text-align:center; margin-bottom:24px;">
         <hr style="flex:1; border:none; border-top:1px solid #e5e7eb;">
         <span style="padding:0 12px; color:var(--muted); font-size:0.8rem; font-weight:500;">or continue with email</span>
         <hr style="flex:1; border:none; border-top:1px solid #e5e7eb;">
      </div>

      <!-- Security Trust Badge -->
      <div style="display:flex;align-items:center;justify-content:center;gap:12px;color:rgba(0,0,0,0.3);font-size:0.7rem;margin-bottom:32px;text-transform:uppercase;letter-spacing:1px">
        <span><i class="fa-solid fa-lock"></i> Encrypted</span>
        <span><i class="fa-solid fa-shield-check"></i> Verified</span>
      </div>

      <div class="auth-footer" style="text-align:center;font-size:0.95rem;padding-top:24px;border-top:1px solid #eee">
        New here? <a href="{{ route('signup') }}" style="color:var(--mustard-dark);font-weight:700">Create professional account</a>
      </div>
    </div>
  </div>
</div>

<script src="{{ asset('js/auth.js') }}"></script>
<script>
function simulateSocialLogin() {
  // Show a loading overlay
  const overlay = document.createElement('div');
  overlay.style.cssText = 'position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(255,255,255,0.8);backdrop-filter:blur(5px);display:flex;flex-direction:column;align-items:center;justify-content:center;z-index:99999;transition:opacity 0.3s ease';
  overlay.innerHTML = `
    <div style="background:#fff;padding:32px;border-radius:20px;box-shadow:0 20px 50px rgba(0,0,0,0.1);text-align:center;max-width:320px">
      <div style="font-size:3rem;margin-bottom:20px;color:#DB4437">
        <i class="fa-brands fa-google fa-spin"></i>
      </div>
      <h3 style="margin:0 0 10px;font-weight:700">Connecting to Google...</h3>
      <p style="margin:0;color:var(--muted);font-size:0.85rem">Please wait while we secure your connection.</p>
    </div>
  `;
  document.body.appendChild(overlay);

  // Simulate authentication delay
  setTimeout(() => {
    overlay.style.opacity = '0';
    setTimeout(() => {
      overlay.remove();
      
      const email = 'customer.google@example.com';
      
      // Check if user exists (in real app, this would be a backend call)
      // For demo, we just pre-fill and show a message
      document.getElementById('login-email').value = email;
      document.getElementById('login-password').value = 'StrongPass@123';
      
      // Toast notification
      const toastContainer = document.getElementById('auth-toast-container') || (() => {
        const div = document.createElement('div');
        div.id = 'auth-toast-container';
        div.style.cssText = 'position:fixed;top:20px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:8px;pointer-events:none';
        document.body.appendChild(div);
        return div;
      })();
      
      const toast = document.createElement('div');
      toast.style.cssText = `background:#1F1F1F;color:#fff;padding:12px 18px;border-radius:10px;font-size:0.82rem;font-weight:600;box-shadow:0 8px 24px rgba(0,0,0,0.25);border-left:4px solid #22C55E;min-width:240px;animation:slideInRight 0.3s ease;pointer-events:all`;
      toast.innerHTML = `<i class="fa-brands fa-google" style="color:#DB4437; margin-right:8px"></i> Successfully authenticated with Google. Redirecting...`;
      toastContainer.appendChild(toast);
      
      setTimeout(() => {
        // In a real app, we'd submit the form or redirect
        // For demo, we'll just show the toast and fill the form
        // document.getElementById('login-form').submit();
      }, 1500);
      
      setTimeout(() => toast.remove(), 4000);
    }, 300);
  }, 2000);
}
</script>
</body>
</html>


