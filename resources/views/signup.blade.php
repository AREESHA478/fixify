<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Join Fixify — Secure Registration</title>
  <meta name="description" content="Create your Fixify account — Users and Service Providers">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></link>
  <script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>
</head>
<body class="auth-split-body">

<div class="auth-split-wrapper auth-reverse-wrapper">

  <!-- RIGHT SIDE: IMAGE CONTENT (Image Right) -->
  <div class="auth-image-side anim-slide-right">
    <div class="auth-image-content">
      <div class="auth-logo-icon" style="margin-bottom: 24px;"><i class="fa-solid fa-shield-halved"></i></div>
      <h2 class="delay-1">Build Your Legacy with Fixify</h2>
      <p class="delay-2">Scale your professional services or find the perfect help. Join Pakistan's fastest growing community.</p>
    </div>
  </div>

  <!-- LEFT SIDE: FORM CONTENT (Form Left) -->
  <div class="auth-form-side anim-slide-left">
    <div class="auth-form-container">
      <a href="{{ route('home') }}" class="auth-back-home" style="position:static;margin-bottom:40px;display:inline-block;font-weight:600;font-size:0.85rem"><i class="fa-solid fa-arrow-left"></i> BACK TO HOME</a>
      
      <div class="auth-logo" style="text-align:left;margin-bottom:48px">
        <h1 style="color:var(--charcoal);margin:0;font-size:2rem;letter-spacing:-1px">Fixify</h1>
        <p style="color:var(--muted);font-size:1rem;margin-top:4px">Pakistan's Trusted Service Marketplace</p>
      </div>

      @if ($errors->any())
        <div class="auth-alert" style="margin-bottom:32px; padding:16px; border-radius:12px; background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.2); color:#e11d48; font-size:0.85rem;">
          <div style="display:flex; gap:12px; align-items:start; margin-bottom:10px;">
            <i class="fa-solid fa-circle-exclamation" style="margin-top:2px"></i>
            <div style="font-weight:600;">Registration could not be completed. Please check the following errors:</div>
          </div>
          <ul style="margin:0; padding-left:20px;">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif


      <!-- ══ ROLE SELECTION PAGE ══ -->
      <div id="role-select-page" style="{{ $errors->any() ? 'display:none' : 'display:block' }}">
        <div style="margin-bottom:28px">
          <h2 style="font-family:var(--font-h);font-size:1.5rem;font-weight:700;margin-bottom:8px;color:var(--charcoal)">Create Your Account</h2>
          <p style="color:var(--muted);font-size:0.9rem">Choose how you want to join the platform</p>
        </div>
        
        <div class="role-selector">
          <div class="role-card" data-role="customer">
            <div class="role-check"><i class="fa-solid fa-check"></i></div>
            <div class="role-icon"><i class="fa-solid fa-user"></i></div>
            <h4>I'm a Customer</h4>
            <p>Book trusted services at home</p>
          </div>
          <div class="role-card" data-role="service_provider">
            <div class="role-check"><i class="fa-solid fa-check"></i></div>
            <div class="role-icon"><i class="fa-solid fa-helmet-safety"></i></div>
            <h4>I'm a Provider</h4>
            <p>Offer services & earn money</p>
          </div>
        </div>

        <p style="text-align:center;font-size:0.75rem;color:var(--muted);margin-top:20px;display:flex;align-items:center;justify-content:center;gap:6px">
          <i class="fa-solid fa-shield-check" style="color:var(--mustard)"></i> Your data is protected by 256-bit encryption
        </p>
        <div class="auth-footer" style="margin-top:24px;text-align:center;font-size:0.9rem">
          Already have an account? <a href="{{ route('login') }}" style="color:var(--mustard-dark);font-weight:700">Sign In</a>
        </div>
      </div>


  @php
      $userStartStep = 1;
      if($errors->has('name') || $errors->has('email') || $errors->has('password')) $userStartStep = 1;
      elseif($errors->has('phone') || $errors->has('city') || $errors->has('area')) $userStartStep = 2;
  @endphp
  <!-- ══ USER REGISTRATION (3 Steps) ══ -->
  <div id="user-form-page" style="{{ (old('role') == 'customer' && $errors->any()) ? 'display:block' : 'display:none' }}" data-start-step="{{ $userStartStep }}">


      <!-- Step Progress -->
      <div class="step-progress">
        <div class="step-progress-track">
          <div class="step-item active" data-step="1">
            <div class="step-circle"><span class="step-num">1</span></div>
            <div class="step-label">Basic Info</div>
          </div>
          <div class="step-item" data-step="2">
            <div class="step-circle"><span class="step-num">2</span></div>
            <div class="step-label">Contact</div>
          </div>
          <div class="step-item" data-step="3">
            <div class="step-circle"><span class="step-num">3</span></div>
            <div class="step-label">Confirm</div>
          </div>
        </div>
      </div>

      <form id="user-signup-form" method="POST" action="{{ route('register.store') }}">
        @csrf
        <input type="hidden" name="role" value="customer">

        <!-- STEP 1 — Basic Info -->
        <div class="form-step-view active" data-step="1">
          <div class="step-heading">
            <div class="step-badge"><i class="fa-solid fa-user"></i> Step 1 of 3</div>
            <h3>Personal Information</h3>
            <p>Create your secure account credentials</p>
          </div>

          <!-- Social Signup Buttons -->
          <div class="social-login-container" style="display:flex; gap:12px; margin-bottom: 24px;">
            <a href="{{ route('auth.google') }}" class="auth-btn auth-btn-secondary" style="flex:1; display:flex; align-items:center; justify-content:center; gap:8px; text-decoration:none; padding:10px; font-size:0.9rem;">
                    <i class="fa-brands fa-google" style="color:#DB4437;"></i> Continue with Google
                </a>
          </div>
          
          <div style="display:flex; align-items:center; text-align:center; margin-bottom:24px;">
             <hr style="flex:1; border:none; border-top:1px solid #e5e7eb;">
             <span style="padding:0 12px; color:var(--muted); font-size:0.8rem; font-weight:500;">OR SIGN UP WITH EMAIL</span>
             <hr style="flex:1; border:none; border-top:1px solid #e5e7eb;">
          </div>

          <div class="auth-form-group">
            <label class="auth-label">Full Name <span class="required">*</span></label>
            <div class="auth-input-wrap has-icon">
              <input type="text" id="u-name" name="name" class="auth-input" placeholder="Enter your full name" value="{{ old('name') }}" required data-validate="true">
              <span class="auth-input-icon"><i class="fa-solid fa-user"></i></span>
            </div>
            @error('name')<div class="auth-hint error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>@enderror
          </div>
          <div class="auth-form-group">
            <label class="auth-label">Email Address <span class="required">*</span></label>
            <div class="auth-input-wrap has-icon">
              <input type="email" id="u-email" name="email" class="auth-input" placeholder="your@email.com" value="{{ old('email') }}" required data-validate="true">
              <span class="auth-input-icon"><i class="fa-solid fa-envelope"></i></span>
            </div>
            @error('email')<div class="auth-hint error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>@enderror
          </div>
          <div class="auth-form-row">
            <div class="auth-form-group">
              <label class="auth-label">Password <span class="required">*</span></label>
              <div class="auth-input-wrap has-icon">
                <input type="password" id="u-password" name="password" class="auth-input" placeholder="Create password" required>
                <span class="auth-input-icon pw-toggle" title="Show/Hide"><i class="fa-solid fa-eye"></i></span>
              </div>
              <div class="pw-strength-wrap">
                <div class="pw-strength-bar" id="u-pw-bar"><div class="pw-strength-fill"></div></div>
                <div class="pw-strength-label" id="u-pw-label"></div>
              </div>
            </div>
            <div class="auth-form-group">
              <label class="auth-label">Confirm Password <span class="required">*</span></label>
              <div class="auth-input-wrap has-icon">
                <input type="password" id="u-confirm-password" name="password_confirmation" class="auth-input" placeholder="Re-enter password" required>
                <span class="auth-input-icon pw-toggle"><i class="fa-solid fa-eye"></i></span>
              </div>
            </div>
          </div>
          <div class="pw-requirements" id="u-pw-reqs">
            <div class="pw-req" data-req="length"><i class="fa-solid fa-circle-check"></i> 8+ chars</div>
            <div class="pw-req" data-req="upper"><i class="fa-solid fa-circle-check"></i> Uppercase</div>
            <div class="pw-req" data-req="lower"><i class="fa-solid fa-circle-check"></i> Lowercase</div>
            <div class="pw-req" data-req="number"><i class="fa-solid fa-circle-check"></i> Number</div>
            <div class="pw-req" data-req="special"><i class="fa-solid fa-circle-check"></i> Special char</div>
          </div>
          @error('password')<div class="auth-hint error mt-8"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>@enderror
          @error('password_confirmation')<div class="auth-hint error mt-8"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>@enderror
        </div>

        <!-- STEP 2 — Contact & Address -->
        <div class="form-step-view" data-step="2">
          <div class="step-heading">
            <div class="step-badge"><i class="fa-solid fa-phone"></i> Step 2 of 3</div>
            <h3>Contact & Location</h3>
            <p>Help providers reach you easily</p>
          </div>
          <div class="auth-form-group">
            <label class="auth-label">Phone Number <span class="required">*</span></label>
            <div class="phone-row">
              <div class="auth-form-group" style="margin-bottom:0">
                <div class="auth-input-wrap has-icon">
                  <input type="tel" id="u-phone" name="phone" class="auth-input" placeholder="03XXXXXXXXX" maxlength="11" required>
                  <span class="auth-input-icon"><i class="fa-solid fa-mobile-alt"></i></span>
                </div>
                <div class="auth-hint"><i class="fa-solid fa-circle-info"></i> Format: 03XXXXXXXXX (11 digits)</div>
              </div>
              <button type="button" class="send-otp-btn" id="u-send-otp"><i class="fa-solid fa-paper-plane"></i> Send OTP</button>
            </div>
          </div>
          <div class="otp-section" id="u-otp-section">
            <h6><i class="fa-solid fa-lock"></i> Verify Your Phone</h6>
            <p>Enter the 6-digit code sent to your phone</p>
            <div class="otp-inputs" id="u-otp-inputs">
              <input class="otp-input" maxlength="1" inputmode="numeric">
              <input class="otp-input" maxlength="1" inputmode="numeric">
              <input class="otp-input" maxlength="1" inputmode="numeric">
              <input class="otp-input" maxlength="1" inputmode="numeric">
              <input class="otp-input" maxlength="1" inputmode="numeric">
              <input class="otp-input" maxlength="1" inputmode="numeric">
            </div>
            <div class="otp-actions">
              <span class="otp-timer" id="u-otp-timer"></span>
              <div style="display:flex;gap:8px">
                <button type="button" class="auth-btn auth-btn-secondary" style="flex:none;padding:8px 14px;font-size:0.75rem" id="u-otp-resend" disabled>Resend</button>
                <button type="button" class="auth-btn auth-btn-primary" style="flex:none;padding:8px 18px;font-size:0.75rem" id="u-verify-otp"><i class="fa-solid fa-check"></i> Verify</button>
              </div>
            </div>
          </div>
          <div class="otp-verified" id="u-otp-verified"><i class="fa-solid fa-circle-check" style="font-size:18px"></i> Phone number verified successfully!</div>

          <div class="section-divider">Address Details</div>
          <div class="auth-form-row">
            <div class="auth-form-group">
              <label class="auth-label">City <span class="required">*</span></label>
              <select name="city" class="auth-select" required>
                <option value="">Select city</option>
                <option value="Karachi">Karachi</option>
                <option value="Lahore">Lahore</option>
                <option value="Islamabad">Islamabad</option>
                <option value="Rawalpindi">Rawalpindi</option>
                <option value="Faisalabad">Faisalabad</option>
                <option value="Peshawar">Peshawar</option>
                <option value="Quetta">Quetta</option>
                <option value="Multan">Multan</option>
                <option value="Other">Other</option>
              </select>
            </div>
            <div class="auth-form-group">
              <label class="auth-label">Area / Locality</label>
              <input type="text" name="area" class="auth-input" placeholder="e.g. DHA, Gulberg">
            </div>
          </div>
          <div class="auth-form-group">
            <label class="auth-label">Full Address</label>
            <textarea name="address" class="auth-textarea" placeholder="House/flat number, street, locality..."></textarea>
          </div>
        </div>

        <!-- STEP 3 — Confirm & Submit -->
        <div class="form-step-view" data-step="3">
          <div class="step-heading">
            <div class="step-badge"><i class="fa-solid fa-check-double"></i> Step 3 of 3</div>
            <h3>Almost Done!</h3>
            <p>Review your information and create your account</p>
          </div>
          <div class="info-alert">
            <i class="fa-solid fa-circle-info"></i>
            <span>Your account will be created immediately. You can start booking services right away after login.</span>
          </div>
          <div class="summary-card" style="margin-bottom:16px">
            <div style="font-size:0.72rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:1px;margin-bottom:10px">Account Summary</div>
            <div class="summary-grid">
              <div class="summary-item"><span>Full Name</span><strong id="user-sum-name">—</strong></div>
              <div class="summary-item"><span>Email</span><strong id="user-sum-email">—</strong></div>
              <div class="summary-item"><span>Phone</span><strong id="user-sum-phone">—</strong></div>
              <div class="summary-item"><span>City</span><strong id="user-sum-city">—</strong></div>
            </div>
          </div>
          <div class="agreement-check" id="user-agree-row">
            <input type="checkbox" id="user-agree">
            <label for="user-agree">I confirm that all provided information is correct and I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a> of Fixify.</label>
          </div>
        </div>

        @if(session('error'))
          <div class="auth-hint error" style="margin-bottom:12px"><i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}</div>
        @endif
      </form>

      <!-- Buttons -->
      <div class="auth-btn-row">
        <button type="button" class="auth-btn auth-btn-secondary" id="user-prev-btn" style="display:none"><i class="fa-solid fa-arrow-left"></i> Back</button>
        <button type="button" class="auth-btn auth-btn-primary" id="user-next-btn">Continue <i class="fa-solid fa-arrow-right"></i></button>
      </div>
      <div class="auth-footer" style="margin-top:16px">
        <span class="back-to-role" style="cursor:pointer"><i class="fa-solid fa-arrow-left"></i> Switch role</span> &nbsp;|&nbsp;
        Already have an account? <a href="{{ route('login') }}">Sign In</a>
      </div>
    </div>
  </div>

  <!-- ══ PROVIDER REGISTRATION (4 Steps) ══ -->
  @php
      $provStartStep = 1;
      if($errors->has('name') || $errors->has('email') || $errors->has('password')) $provStartStep = 1;
      elseif($errors->has('phone') || $errors->has('city') || $errors->has('area') || $errors->has('latitude') || $errors->has('longitude') || $errors->has('address')) $provStartStep = 2;
      elseif($errors->has('service_category') || $errors->has('experience') || $errors->has('price_range') || $errors->has('profile_picture')) $provStartStep = 3;
  @endphp
  <div id="provider-form-page" style="{{ (old('role') == 'service_provider' && $errors->any()) ? 'display:block' : 'display:none' }}" data-start-step="{{ $provStartStep }}">


      <!-- Step Progress -->
      <div class="step-progress">
        <div class="step-progress-track">
          <div class="step-item active" data-step="1">
            <div class="step-circle"><span class="step-num">1</span></div>
            <div class="step-label">Personal</div>
          </div>
          <div class="step-item" data-step="2">
            <div class="step-circle"><span class="step-num">2</span></div>
            <div class="step-label">Contact</div>
          </div>
          <div class="step-item" data-step="3">
            <div class="step-circle"><span class="step-num">3</span></div>
            <div class="step-label">Services</div>
          </div>
          <div class="step-item" data-step="4">
            <div class="step-circle"><span class="step-num">4</span></div>
            <div class="step-label">Confirm</div>
          </div>
        </div>
      </div>

      <form id="provider-signup-form" method="POST" action="{{ route('register.store') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="role" value="service_provider">
    <input type="hidden" id="p-latitude" name="latitude" value="{{ old('latitude') }}">
    <input type="hidden" id="p-longitude" name="longitude" value="{{ old('longitude') }}">

        <!-- STEP 1 — Personal Info -->
        <div class="form-step-view active" data-step="1">
          <div class="step-heading">
            <div class="step-badge"><i class="fa-solid fa-id-card"></i> Step 1 of 4</div>
            <h3>Personal Information</h3>
            <p>Set up your provider account credentials</p>
          </div>
          <div class="auth-form-group">
            <label class="auth-label">Full Name <span class="required">*</span></label>
            <div class="auth-input-wrap has-icon">
              <input type="text" id="p-name" name="name" class="auth-input" placeholder="Your legal full name" value="{{ old('name') }}" required data-validate="true">
              <span class="auth-input-icon"><i class="fa-solid fa-user"></i></span>
            </div>
            @error('name')<div class="auth-hint error mt-8"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>@enderror
          </div>
          <div class="auth-form-group">
            <label class="auth-label">Email Address <span class="required">*</span></label>
            <div class="auth-input-wrap has-icon">
              <input type="email" id="p-email" name="email" class="auth-input" placeholder="your@email.com" value="{{ old('email') }}" required data-validate="true">
              <span class="auth-input-icon"><i class="fa-solid fa-envelope"></i></span>
            </div>
            @error('email')<div class="auth-hint error mt-8"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>@enderror
          </div>
          <div class="auth-form-row">
            <div class="auth-form-group">
              <label class="auth-label">Password <span class="required">*</span></label>
              <div class="auth-input-wrap has-icon">
                <input type="password" id="p-password" name="password" class="auth-input" placeholder="Create password" required>
                <span class="auth-input-icon pw-toggle"><i class="fa-solid fa-eye"></i></span>
              </div>
              <div class="pw-strength-wrap">
                <div class="pw-strength-bar" id="p-pw-bar"><div class="pw-strength-fill"></div></div>
                <div class="pw-strength-label" id="p-pw-label"></div>
              </div>
            </div>
            <div class="auth-form-group">
              <label class="auth-label">Confirm Password <span class="required">*</span></label>
              <div class="auth-input-wrap has-icon">
                <input type="password" id="p-confirm-password" name="password_confirmation" class="auth-input" placeholder="Re-enter password" required>
                <span class="auth-input-icon pw-toggle"><i class="fa-solid fa-eye"></i></span>
              </div>
            </div>
          </div>
          <div class="pw-requirements" id="p-pw-reqs">
            <div class="pw-req"><i class="fa-solid fa-circle-check"></i> 8+ chars</div>
            <div class="pw-req"><i class="fa-solid fa-circle-check"></i> Uppercase</div>
            <div class="pw-req"><i class="fa-solid fa-circle-check"></i> Lowercase</div>
            <div class="pw-req"><i class="fa-solid fa-circle-check"></i> Number</div>
            <div class="pw-req"><i class="fa-solid fa-circle-check"></i> Special char</div>
          </div>
          @error('password')<div class="auth-hint error mt-8"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>@enderror
          @error('password_confirmation')<div class="auth-hint error mt-8"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>@enderror
        </div>

        <!-- STEP 2 — Contact Info + OTP -->
        <div class="form-step-view" data-step="2">
          <div class="step-heading">
            <div class="step-badge"><i class="fa-solid fa-phone-flip"></i> Step 2 of 4</div>
            <h3>Contact Information</h3>
            <p>Verify your phone number and add your service location</p>
          </div>
          <div class="auth-form-group">
            <label class="auth-label">Phone Number <span class="required">*</span></label>
            <div class="phone-row">
              <div class="auth-form-group" style="margin-bottom:0;flex:1">
                <div class="auth-input-wrap has-icon">
                  <input type="tel" id="p-phone" name="phone" class="auth-input" placeholder="03XXXXXXXXX" maxlength="11" value="{{ old('phone') }}" required>
                  <span class="auth-input-icon"><i class="fa-solid fa-mobile-alt"></i></span>
                </div>
              </div>
              <button type="button" class="send-otp-btn" id="p-send-otp"><i class="fa-solid fa-paper-plane"></i> Send OTP</button>
            </div>
            <div class="auth-hint"><i class="fa-solid fa-circle-info"></i> Pakistani format: 03XXXXXXXXX</div>
            @error('phone')<div class="auth-hint error mt-8"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>@enderror
          </div>
          <div class="otp-section" id="p-otp-section">
            <h6><i class="fa-solid fa-lock"></i> Phone Verification</h6>
            <p>Enter the 6-digit code sent to your number • Demo code: <strong>1 2 3 4 5 6</strong></p>
            <div class="otp-inputs" id="p-otp-inputs">
              <input class="otp-input" maxlength="1" inputmode="numeric">
              <input class="otp-input" maxlength="1" inputmode="numeric">
              <input class="otp-input" maxlength="1" inputmode="numeric">
              <input class="otp-input" maxlength="1" inputmode="numeric">
              <input class="otp-input" maxlength="1" inputmode="numeric">
              <input class="otp-input" maxlength="1" inputmode="numeric">
            </div>
            <div class="otp-actions">
              <span class="otp-timer" id="p-otp-timer"></span>
              <div style="display:flex;gap:8px">
                <button type="button" class="auth-btn auth-btn-secondary" style="flex:none;padding:8px 14px;font-size:0.75rem" id="p-otp-resend" disabled>Resend</button>
                <button type="button" class="auth-btn auth-btn-primary" style="flex:none;padding:8px 18px;font-size:0.75rem" id="p-verify-otp"><i class="fa-solid fa-check"></i> Verify OTP</button>
              </div>
            </div>
          </div>
          <div class="otp-verified" id="p-otp-verified"><i class="fa-solid fa-circle-check" style="font-size:18px"></i> Phone verified! You can proceed to next step.</div>

          <div class="section-divider">Service Location</div>
          <div class="auth-form-row">
            <div class="auth-form-group">
              <label class="auth-label">City <span class="required">*</span></label>
              <select id="p-city" name="city" class="auth-select" required>
                <option value="">Select city</option>
                <option value="Karachi" selected>Karachi</option>
              </select>
            </div>
            <div class="auth-form-group">
              <label class="auth-label">Service Area <span class="required">*</span></label>
              <input type="text" id="p-area" name="area" class="auth-input" placeholder="e.g. DHA, Gulberg, F-7" value="{{ old('area') }}" required>
            </div>
          </div>
          <div class="auth-form-group">
            <label class="auth-label">Full Address</label>
            <div class="address-field-wrapper" id="address-field-wrapper" style="position:relative;">
              <textarea name="address" id="p-address" class="auth-textarea" placeholder="Click to select your address on the map..." readonly style="cursor:pointer;">{{ old('address') }}</textarea>
              <div class="map-icon-overlay" style="position:absolute;right:12px;top:12px;font-size:1.2rem;color:var(--mustard-dark);pointer-events:none;">
                <i class="fa-solid fa-map-marker-alt"></i>
              </div>
            </div>
          </div>
        </div>

        <!-- STEP 3 — Service Details (CNIC removed) -->
        <div class="form-step-view" data-step="3">
          <div class="step-heading">
            <div class="step-badge"><i class="fa-solid fa-screwdriver-wrench"></i> Step 3 of 4</div>
            <h3>Service Details</h3>
            <p>Tell customers about your skills and experience</p>
          </div>
          <div class="auth-form-group" style="margin-bottom:20px">
        <label class="auth-label" style="font-size:0.75rem">Profile Picture <span class="required">*</span></label>
        <div class="cnic-upload-zone" id="p-profile-pic-zone" onclick="document.getElementById('p-profile-pic').click()">
          <img id="p-profile-pic-preview" class="cnic-preview">
          <div class="cnic-upload-icon"><i class="fa-solid fa-user"></i></div>
          <div class="cnic-upload-label">Profile Picture</div>
          <div class="cnic-upload-note">Clear Photo</div>
          <input type="file" id="p-profile-pic" name="profile_picture" accept="image/*" style="display:none">
        </div>
      </div>
          <div class="auth-form-row">
            <div class="auth-form-group">
        <label class="auth-label">Service Categories <span class="required">*</span> <small style="color:var(--muted); font-weight:400;">(Select one or two)</small></label>
        
        <!-- Searchable Dropdown -->
        <div class="searchable-dropdown" id="service-category-dropdown" style="position:relative;">
          <div class="dropdown-trigger" id="dropdown-trigger" style="width:100%;padding:12px 16px;border:1px solid #e5e7eb;border-radius:12px;cursor:pointer;display:flex;flex-wrap:wrap;gap:6px;align-items:center;min-height:48px;background:#fff;">
            <div id="selected-categories" class="selected-categories" style="display:flex;flex-wrap:wrap;gap:6px;"></div>
            <input type="text" id="category-search" class="category-search-input" placeholder="Search services..." style="border:none;outline:none;flex:1;min-width:120px;background:transparent;">
            <i class="fa-solid fa-chevron-down" style="color:#9ca3af;"></i>
          </div>
          <div class="dropdown-menu" id="dropdown-menu" style="position:absolute;top:calc(100% + 8px);left:0;right:0;max-height:240px;overflow-y:auto;background:#fff;border:1px solid #e5e7eb;border-radius:12px;box-shadow:0 10px 25px rgba(0,0,0,0.1);z-index:1000;display:none;">
            @php
                $categories = [
                    ['name' => 'Electrician', 'coming_soon' => false],
                    ['name' => 'Plumber', 'coming_soon' => false],
                    ['name' => 'Carpenter', 'coming_soon' => false],
                    ['name' => 'Painter', 'coming_soon' => false],
                    ['name' => 'AC Technician', 'coming_soon' => true],
                    ['name' => 'Home Cleaning', 'coming_soon' => false],
                    ['name' => 'Washing Machine Repair', 'coming_soon' => true],
                    ['name' => 'Movers & Packers', 'coming_soon' => false]
                ];
                $old_cats = (array) old('service_category', []);
            @endphp
            @foreach($categories as $cat)
                <div class="dropdown-item {{ $cat['coming_soon'] ? 'disabled' : '' }}" data-value="{{ $cat['name'] }}" data-coming-soon="{{ $cat['coming_soon'] ? 'true' : 'false' }}" style="padding:10px 16px;cursor:{{ $cat['coming_soon'] ? 'not-allowed' : 'pointer' }};display:flex;align-items:center;gap:10px;transition:background 0.2s;{{ $cat['coming_soon'] ? 'opacity:0.6;' : '' }}">
                    <input type="checkbox" class="category-checkbox" id="cat-{{ $loop->index }}" name="service_category[]" value="{{ $cat['name'] }}" {{ $cat['coming_soon'] ? 'disabled' : '' }} {{ in_array($cat['name'], $old_cats) ? 'checked' : '' }}>
                    <label for="cat-{{ $loop->index }}" style="margin:0;flex:1;cursor:{{ $cat['coming_soon'] ? 'not-allowed' : 'pointer' }};">{{ $cat['name'] }}</label>
                    @if($cat['coming_soon'])
                        <span class="coming-soon-label" style="font-size:0.7rem;color:#f59e0b;font-weight:600;display:none;">Coming Soon</span>
                    @endif
                </div>
            @endforeach
          </div>
        </div>

        <div class="auth-hint" style="margin-top:8px;"><i class="fa-solid fa-circle-info"></i> You can pick one or two categories. You may add or change them later from the dashboard.</div>
        <div id="category-limit-hint" class="auth-hint error mt-2" style="display:none;"><i class="fa-solid fa-circle-exclamation"></i> You can select a maximum of 2 service categories.</div>
        @error('service_category')<div class="auth-hint error mt-8"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>@enderror
      </div>
            <div class="auth-form-group">
              <label class="auth-label">Experience (years) <span class="required">*</span></label>
              <select id="p-experience" name="experience" class="auth-select" required>
                <option value="">Select</option>
                <option {{ old('experience') == 'Less than 1' ? 'selected' : '' }}>Less than 1</option>
                <option {{ old('experience') == '1-2' ? 'selected' : '' }}>1-2</option>
                <option {{ old('experience') == '3-5' ? 'selected' : '' }}>3-5</option>
                <option {{ old('experience') == '6-10' ? 'selected' : '' }}>6-10</option>
                <option {{ old('experience') == '10+' ? 'selected' : '' }}>10+</option>
              </select>
              @error('experience')<div class="auth-hint error mt-8"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</div>@enderror
            </div>
          </div>
          <div class="auth-form-group">
            <label class="auth-label">Price Range (per job)</label>
            <select id="p-price-range" name="price_range" class="auth-select">
              <option value="">Select range</option>
              <option>Rs. 500 – 1,000</option>
              <option>Rs. 1,000 – 2,500</option>
              <option>Rs. 2,500 – 5,000</option>
              <option>Rs. 5,000 – 10,000</option>
              <option>Rs. 10,000+</option>
            </select>
          </div>
        </div>

        <!-- STEP 4 — Summary + Agreement -->
        <div class="form-step-view" data-step="4">
          <div class="step-heading">
            <div class="step-badge"><i class="fa-solid fa-clipboard-check"></i> Step 4 of 4</div>
            <h3>Review & Confirm</h3>
            <p>Verify your information before submitting</p>
          </div>
          <div class="summary-pending">
            <i class="fa-solid fa-clock"></i>
            Your account will be reviewed by admin within 24–48 hours before activation.
          </div>
          <div class="summary-card">
            <div class="summary-card-head">
              <div class="summary-avatar"><i class="fa-solid fa-helmet-safety"></i></div>
              <div>
                <div class="summary-name" id="sum-name-display">Provider</div>
                <div class="summary-role">Service Provider • Pending Verification</div>
              </div>
            </div>
            <div class="summary-grid">
              <div class="summary-item"><span>Full Name</span><strong id="sum-name">—</strong></div>
              <div class="summary-item"><span>Email</span><strong id="sum-email">—</strong></div>
              <div class="summary-item"><span>Phone</span><strong id="sum-phone">—</strong></div>
              <div class="summary-item"><span>City</span><strong id="sum-city">—</strong></div>
              <div class="summary-item"><span>Service Area</span><strong id="sum-area">—</strong></div>
              <div class="summary-item"><span>Services</span><strong id="sum-service">—</strong></div>
              <div class="summary-item"><span>Experience</span><strong id="sum-exp">—</strong></div>
              <div class="summary-item"><span>Price Range</span><strong id="sum-price">—</strong></div>
            </div>
          </div>
          <div class="agreement-box">
            By registering as a Service Provider on Fixify, I confirm that:
            (1) All information provided is accurate and truthful.
            (2) I agree to comply with Fixify's Service Provider Code of Conduct.
            (3) I understand my account remains pending until admin verification is complete.
            (4) Providing false information may result in permanent account suspension.
          </div>
          <div class="agreement-check" id="prov-agree-row">
            <input type="checkbox" id="p-agree" name="agreed">
            <label for="p-agree">I confirm all information provided is correct and I agree to the platform's <a href="#">Terms & Conditions</a> and <a href="#">Service Policies</a>.</label>
          </div>
        </div>

        @if(session('error'))
          <div class="auth-hint error" style="margin-bottom:12px"><i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}</div>
        @endif
      </form>

      <!-- Buttons -->
      <div class="auth-btn-row" style="margin-top:20px">
        <button type="button" class="auth-btn auth-btn-secondary" id="prov-prev-btn" style="display:none"><i class="fa-solid fa-arrow-left"></i> Back</button>
        <button type="button" class="auth-btn auth-btn-primary" id="prov-next-btn">Continue <i class="fa-solid fa-arrow-right"></i></button>
      </div>
      <div class="auth-footer" style="margin-top:16px">
        <span class="back-to-role" style="cursor:pointer"><i class="fa-solid fa-arrow-left"></i> Switch role</span> &nbsp;|&nbsp;
        Already have an account? <a href="{{ route('login') }}">Sign In</a>
      </div>
    </div>
  </div>

    </div><!-- /auth-form-container -->
  </div><!-- /auth-form-side -->
</div><!-- /auth-split-wrapper -->


<script src="{{ asset('js/auth.js') }}"></script>
<script>
function simulateSocialLogin() {
  const providerColor = '#DB4437';
  const providerName = 'Google';
  
  // Create a more professional 'Popup' simulation
  const modal = document.createElement('div');
  modal.style.cssText = 'position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);backdrop-filter:blur(8px);display:flex;align-items:center;justify-content:center;z-index:999999;animation:fadeIn 0.2s ease;';
  
  const content = `
    <div style="background:#fff;width:100%;max-width:400px;border-radius:24px;overflow:hidden;box-shadow:0 25px 50px rgba(0,0,0,0.2);animation:slideUp 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);">
      <div style="padding:40px 32px;text-align:center;">
        <div style="width:64px;height:64px;background:#f8f9fa;border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 24px;border:1px solid #eee">
          <i class="fa-brands fa-google" style="font-size:32px;color:${providerColor}"></i>
        </div>
        <h2 style="margin:0 0 8px;font-size:1.5rem;font-weight:800;color:#111827">Sign in with ${providerName}</h2>
        <p style="margin:0 0 32px;color:#6B7280;font-size:0.95rem">Choose an account to continue to <strong>Fixify</strong></p>
        
        <div style="display:flex;flex-direction:column;gap:12px;text-align:left;">
          <button class="social-account-btn" data-name="Hamza Ahmed" data-email="hamza.ahmed@gmail.com">
            <img src="https://ui-avatars.com/api/?name=Hamza+Ahmed&background=random" style="width:36px;height:36px;border-radius:50%">
            <div style="flex:1">
              <div style="font-weight:700;font-size:0.9rem;color:#111827">Hamza Ahmed</div>
              <div style="font-size:0.8rem;color:#6B7280">hamza.ahmed@gmail.com</div>
            </div>
          </button>
          
          <button class="social-account-btn" data-name="Sara Khan" data-email="sara.k@outlook.com">
            <img src="https://ui-avatars.com/api/?name=Sara+Khan&background=random" style="width:36px;height:36px;border-radius:50%">
            <div style="flex:1">
              <div style="font-weight:700;font-size:0.9rem;color:#111827">Sara Khan</div>
              <div style="font-size:0.8rem;color:#6B7280">sara.k@outlook.com</div>
            </div>
          </button>
          
          <button class="social-account-btn" style="justify-content:center;background:#f9fafb;border-color:#e5e7eb;">
            <i class="fa-solid fa-user-plus" style="font-size:0.9rem;color:#6B7280"></i>
            <span style="font-weight:600;font-size:0.9rem;color:#374151">Use another account</span>
          </button>
        </div>
      </div>
      
      <div style="padding:20px 32px;background:#F9FAFB;border-top:1px solid #F3F4F6;font-size:0.75rem;color:#9CA3AF;line-height:1.5;text-align:center">
        By continuing, ${providerName} will share your name, email address, and profile picture with Fixify. See our <a href="#" style="color:${providerColor};text-decoration:none;font-weight:600">Privacy Policy</a>.
      </div>
    </div>
    
    <style>
      @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
      @keyframes slideUp { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
      .social-account-btn {
        display:flex;align-items:center;gap:12px;width:100%;padding:14px 16px;border:1.5px solid #E5E7EB;border-radius:16px;background:#fff;cursor:pointer;transition:all 0.2s ease;
      }
      .social-account-btn:hover {
        border-color:${providerColor};background:${providerColor}05;transform:translateY(-1px);box-shadow:0 4px 12px rgba(0,0,0,0.05);
      }
    </style>
  `;
  
  modal.innerHTML = content;
  document.body.appendChild(modal);
  
  // Handle account selection
  modal.querySelectorAll('.social-account-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      const name = this.getAttribute('data-name');
      const email = this.getAttribute('data-email');
      
      if (!name) {
        // Handle 'Use another account' - just close for now or show toast
        modal.remove();
        return;
      }
      
      // Close modal with a quick animation
      modal.style.opacity = '0';
      modal.style.transition = 'opacity 0.2s ease';
      
      setTimeout(() => {
        modal.remove();
        
        // Show success loading state
        const overlay = document.createElement('div');
        overlay.style.cssText = 'position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(255,255,255,0.8);backdrop-filter:blur(5px);display:flex;flex-direction:column;align-items:center;justify-content:center;z-index:99999;';
        overlay.innerHTML = `
          <div style="text-align:center;">
            <div style="font-size:3rem;margin-bottom:20px;color:${providerColor}"><i class="fa-solid fa-circle-notch fa-spin"></i></div>
            <h3 style="margin:0;font-weight:700">Linking your account...</h3>
          </div>
        `;
        document.body.appendChild(overlay);
        
        setTimeout(() => {
          overlay.remove();
          
          // Fill form
          document.getElementById('u-name').value = name;
          document.getElementById('u-email').value = email;
          document.getElementById('u-password').value = 'SecurePass@123';
          document.getElementById('u-confirm-password').value = 'SecurePass@123';
          
          // Trigger events
          ['u-name', 'u-email', 'u-password', 'u-confirm-password'].forEach(id => {
            const el = document.getElementById(id);
            el.dispatchEvent(new Event('input'));
            el.dispatchEvent(new Event('blur'));
          });
          
          // Toast
          const toastContainer = document.getElementById('auth-toast-container') || (() => {
            const div = document.createElement('div');
            div.id = 'auth-toast-container';
            div.style.cssText = 'position:fixed;top:20px;right:20px;z-index:999999;display:flex;flex-direction:column;gap:8px;';
            document.body.appendChild(div);
            return div;
          })();
          
          const toast = document.createElement('div');
          toast.style.cssText = `background:#1F1F1F;color:#fff;padding:12px 18px;border-radius:12px;font-size:0.85rem;font-weight:600;box-shadow:0 10px 30px rgba(0,0,0,0.2);border-left:4px solid #22C55E;min-width:280px;display:flex;align-items:center;gap:12px;animation:slideInRight 0.3s ease;`;
          toast.innerHTML = `<i class="fa-brands fa-google" style="color:${providerColor};font-size:1.1rem"></i> Successfully linked ${providerName} account!`;
          toastContainer.appendChild(toast);
          setTimeout(() => toast.remove(), 4000);
          
        }, 1500);
      }, 200);
    });
  });
  
  // Close on click outside modal content
  modal.addEventListener('click', (e) => {
    if (e.target === modal) modal.remove();
  });
}

document.addEventListener('DOMContentLoaded', function() {
    // ── Step summary population logic ──
    const userNextOrig = document.getElementById('user-next-btn');
    if (userNextOrig) {
        userNextOrig.addEventListener('click', function() {
            setTimeout(() => {
                const s3 = document.querySelector('#user-form-page .form-step-view[data-step="3"]');
                if (s3 && s3.classList.contains('active')) {
                    const f = id => { const el = document.getElementById(id); return el ? el.value : ''; };
                    const set = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v || '—'; };
                    set('user-sum-name', f('u-name'));
                    set('user-sum-email', f('u-email'));
                    set('user-sum-phone', f('u-phone'));
                    const cityEl = document.querySelector('#user-form-page select[name="city"]');
                    set('user-sum-city', cityEl ? cityEl.value : '—');
                }
            }, 60);
        });
    }
    // ── User agreement checkbox ──
    const userAgree = document.getElementById('user-agree');
    const userAgreeRow = document.getElementById('user-agree-row');
    if (userAgree && userAgreeRow) {
        userAgree.addEventListener('change', () => userAgreeRow.classList.toggle('checked', userAgree.checked));
    }

    // ── Map functionality for provider registration ──
    let map = null;
    let marker = null;
    let selectedAddress = '';
    let selectedLatLng = null;

    // Karachi coordinates (default center)
    const KARACHI_LAT = 24.8607;
    const KARACHI_LNG = 67.0011;

    const mapModal = document.getElementById('map-modal');
    const addressField = document.getElementById('p-address');
    const addressFieldWrapper = document.getElementById('address-field-wrapper');
    const closeMapModalBtn = document.getElementById('close-map-modal');
    const useMyLocationBtn = document.getElementById('use-my-location-btn');
    const confirmAddressBtn = document.getElementById('confirm-address-btn');
    const selectedAddressPreview = document.getElementById('selected-address-preview');
    const mapSearchInput = document.getElementById('map-search-input');
    const mapSearchBtn = document.getElementById('map-search-btn');
    const mapSearchResults = document.getElementById('map-search-results');

    function initMap() {
        if (map) {
            map.remove();
        }

        map = L.map('map-container').setView([KARACHI_LAT, KARACHI_LNG], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Add marker at center if no previous selection
        if (!selectedLatLng) {
            selectedLatLng = [KARACHI_LAT, KARACHI_LNG];
            marker = L.marker(selectedLatLng, { draggable: true }).addTo(map);
            reverseGeocode(selectedLatLng[0], selectedLatLng[1]);
        } else {
            marker = L.marker(selectedLatLng, { draggable: true }).addTo(map);
            map.setView(selectedLatLng, 15);
        }

        // Update marker and address on map click, then confirm and close
        map.on('click', function(e) {
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;
            updateMarker(lat, lng);
            // After a short delay, confirm and close
            setTimeout(() => {
                confirmAndClose();
            }, 500);
        });

        // Update marker and address on drag
        marker.on('dragend', function(e) {
            const lat = e.target.getLatLng().lat;
            const lng = e.target.getLatLng().lng;
            reverseGeocode(lat, lng);
        });
    }

    function updateMarker(lat, lng) {
        selectedLatLng = [lat, lng];
        if (marker) {
            marker.setLatLng([lat, lng]);
        } else {
            marker = L.marker([lat, lng], { draggable: true }).addTo(map);
            marker.on('dragend', function(e) {
                const lat = e.target.getLatLng().lat;
                const lng = e.target.getLatLng().lng;
                reverseGeocode(lat, lng);
            });
        }
        map.setView([lat, lng], 15);
        reverseGeocode(lat, lng);
    }

    // Reverse geocode using Nominatim
    async function reverseGeocode(lat, lng) {
        try {
            const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`);
            const data = await response.json();
            if (data.display_name) {
                selectedAddress = data.display_name;
                selectedAddressPreview.innerHTML = `<i class="fa-solid fa-map-marker-alt" style="color:var(--mustard-dark);margin-right:8px;"></i> ${selectedAddress}`;
            } else {
                selectedAddress = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
                selectedAddressPreview.innerHTML = `<i class="fa-solid fa-map-marker-alt" style="color:var(--mustard-dark);margin-right:8px;"></i> ${selectedAddress}`;
            }
        } catch (error) {
            console.error('Reverse geocoding failed:', error);
            selectedAddress = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
            selectedAddressPreview.innerHTML = `<i class="fa-solid fa-map-marker-alt" style="color:var(--mustard-dark);margin-right:8px;"></i> ${selectedAddress}`;
        }
    }

    // Search for address using Nominatim
    async function searchAddress(query) {
        try {
            const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=5`);
            const data = await response.json();
            if (data.length > 0) {
                mapSearchResults.innerHTML = '';
                mapSearchResults.style.display = 'block';
                data.forEach(function(item) {
                    const resultDiv = document.createElement('div');
                    resultDiv.style.cssText = 'padding:10px;border-bottom:1px solid #eee;cursor:pointer;transition:background 0.2s;';
                    resultDiv.innerHTML = `<i class="fa-solid fa-map-marker-alt" style="color:var(--mustard-dark);margin-right:8px;"></i> ${item.display_name}`;
                    resultDiv.addEventListener('click', function() {
                        updateMarker(parseFloat(item.lat), parseFloat(item.lon));
                        confirmAndClose();
                    });
                    mapSearchResults.appendChild(resultDiv);
                });
            } else {
                mapSearchResults.innerHTML = '<div style="padding:10px;color:#666;">No results found</div>';
                mapSearchResults.style.display = 'block';
            }
        } catch (error) {
            console.error('Search failed:', error);
            mapSearchResults.innerHTML = '<div style="padding:10px;color:#dc2626;">Search failed</div>';
            mapSearchResults.style.display = 'block';
        }
    }

    // Confirm and close the modal
    function confirmAndClose() {
        if (addressField) {
            addressField.value = selectedAddress;
        }
        if (selectedLatLng) {
            document.getElementById('p-latitude').value = selectedLatLng[0];
            document.getElementById('p-longitude').value = selectedLatLng[1];
        }
        mapModal.style.display = 'none';
        mapSearchResults.style.display = 'none';
        mapSearchInput.value = '';
    }

    // Open map modal
    if (addressFieldWrapper) {
        addressFieldWrapper.addEventListener('click', function() {
            mapModal.style.display = 'flex';
            setTimeout(() => {
                initMap();
            }, 100); // Small delay to ensure modal is visible before initializing map
        });
    }

    // Close map modal
    if (closeMapModalBtn) {
        closeMapModalBtn.addEventListener('click', function() {
            mapModal.style.display = 'none';
        });
    }

    // Close modal when clicking outside content
    if (mapModal) {
        mapModal.addEventListener('click', function(e) {
            if (e.target === mapModal) {
                mapModal.style.display = 'none';
            }
        });
    }

    // Use current location
    if (useMyLocationBtn) {
        useMyLocationBtn.addEventListener('click', function() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        updateMarker(lat, lng);
                    },
                    function(error) {
                        alert('Could not get your location. Please select it manually on the map.');
                        console.error('Geolocation error:', error);
                    }
                );
            } else {
                alert('Geolocation is not supported by your browser. Please select your location manually on the map.');
            }
        });
    }

    // Confirm address
    if (confirmAddressBtn) {
        confirmAddressBtn.addEventListener('click', function() {
            confirmAndClose();
        });
    }

    // Search button click
    if (mapSearchBtn) {
        mapSearchBtn.addEventListener('click', function() {
            const query = mapSearchInput.value.trim();
            if (query) {
                searchAddress(query);
            }
        });
    }

    // Search input enter key
    if (mapSearchInput) {
        mapSearchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const query = mapSearchInput.value.trim();
                if (query) {
                    searchAddress(query);
                }
            }
        });
    }
    // ── Provider next/prev buttons delegate to auth.js matching IDs ──
    // IDs already match: prov-next-btn, prov-prev-btn used in both HTML and auth.js
});
</script>

<!-- Map Modal -->
<div id="map-modal" style="position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.7);z-index:99999;display:none;align-items:center;justify-content:center;padding:20px;">
  <div style="background:#fff;width:100%;max-width:900px;height:80vh;border-radius:16px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,0.3);display:flex;flex-direction:column;">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid #eee;">
      <div>
        <h3 style="margin:0;font-size:1.1rem;font-weight:700;color:#111;">Select Your Address</h3>
        <p style="margin:4px 0 0;color:#666;font-size:0.85rem;">Search or click on the map to choose your location</p>
      </div>
      <button id="close-map-modal" style="background:transparent;border:none;font-size:1.5rem;cursor:pointer;color:#666;transition:color 0.2s;">
        <i class="fa-solid fa-times"></i>
      </button>
    </div>
    <div style="padding:10px 20px;border-bottom:1px solid #eee;">
      <div style="display:flex;gap:10px;">
        <input type="text" id="map-search-input" class="auth-input" placeholder="Search for an address..." style="flex:1;">
        <button id="map-search-btn" class="auth-btn auth-btn-primary" style="white-space:nowrap;">
          <i class="fa-solid fa-search"></i> Search
        </button>
      </div>
      <div id="map-search-results" style="max-height:150px;overflow-y:auto;margin-top:10px;display:none;"></div>
    </div>
    <div id="map-container" style="flex:1;min-height:400px;"></div>
    <div style="padding:16px 20px;border-top:1px solid #eee;display:flex;flex-direction:column;gap:10px;">
      <div id="selected-address-preview" style="font-size:0.9rem;color:#333;padding:10px;background:#f8f9fa;border-radius:8px;"></div>
      <div style="display:flex;gap:10px;">
        <button id="use-my-location-btn" class="auth-btn auth-btn-secondary" style="flex:1;">
          <i class="fa-solid fa-location-crosshairs"></i> Use My Location
        </button>
        <button id="confirm-address-btn" class="auth-btn auth-btn-primary" style="flex:1;">
          <i class="fa-solid fa-check"></i> Confirm Address
        </button>
      </div>
    </div>
  </div>
</div>

</body>
</html>
