@extends('layouts.admin')

@section('title', 'Admin Settings')
@section('page_title', 'Settings')

@push('styles')
<style>
  .settings-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
  }
  @media (max-width: 991px) {
    .settings-grid {
      grid-template-columns: 1fr;
    }
  }
  .form-group {
    margin-bottom: 20px;
  }
  .form-label {
    display: block;
    font-size: 0.82rem;
    font-weight: 600;
    color: var(--charcoal);
    margin-bottom: 6px;
  }
  .form-control {
    width: 100%;
    height: 42px;
    padding: 10px 14px;
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    font-family: inherit;
    font-size: 0.85rem;
    outline: none;
    transition: border-color var(--transition);
  }
  .form-control:focus {
    border-color: var(--mustard);
  }
  .btn-submit {
    background: var(--mustard);
    color: white;
    font-weight: 600;
    padding: 10px 20px;
    border-radius: var(--radius-sm);
    cursor: pointer;
    font-size: 0.85rem;
    transition: background var(--transition);
  }
  .btn-submit:hover {
    background: var(--mustard-dark);
  }
  
  .alert-box {
    padding: 12px 16px;
    border-radius: var(--radius-sm);
    font-size: 0.82rem;
    margin-bottom: 20px;
  }
  .alert-box.success { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
  .alert-box.danger { background: #fef2f2; color: #b91c1c; border: 1px solid #fca5a5; }
</style>
@endpush

@section('content')
<div class="settings-grid">
  
  <!-- Profile Settings -->
  <div class="adm-card">
    <div class="card-header">
      <span class="card-title"><i class="fa-solid fa-user-gear" style="color:var(--mustard);margin-right:8px"></i> Profile Information</span>
    </div>
    <div class="card-body">
      @if(session('success'))
        <div class="alert-box success">{{ session('success') }}</div>
      @endif
      @if($errors->any())
        <div class="alert-box danger">
          <ul style="margin: 0; padding-left: 15px;">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
          <label class="form-label">Full Name</label>
          <input type="text" class="form-control" name="name" value="{{ old('name', auth()->user()->name) }}" required>
        </div>
        <div class="form-group">
          <label class="form-label">Email Address</label>
          <input type="email" class="form-control" name="email" value="{{ old('email', auth()->user()->email) }}" required>
        </div>
        <div class="form-group">
          <label class="form-label">Phone Number (Format: 03XXXXXXXXX)</label>
          <input type="text" class="form-control" name="phone" value="{{ old('phone', auth()->user()->phone ?? '03001234567') }}" placeholder="03001234567" required>
        </div>
        <div class="form-group">
          <label class="form-label">City</label>
          <input type="text" class="form-control" name="city" value="{{ old('city', auth()->user()->city) }}">
        </div>
        <div class="form-group">
          <label class="form-label">Area</label>
          <input type="text" class="form-control" name="area" value="{{ old('area', auth()->user()->area) }}">
        </div>
        <div class="form-group">
          <label class="form-label">Complete Address</label>
          <textarea class="form-control" name="address" style="height: 80px; resize: none;">{{ old('address', auth()->user()->address) }}</textarea>
        </div>
        <button type="submit" class="btn-submit">Save Profile</button>
      </form>
    </div>
  </div>

  <div>
    <!-- Security settings -->
    <div class="adm-card" style="margin-bottom: 25px;">
      <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-lock" style="color:var(--mustard);margin-right:8px"></i> Change Password</span>
      </div>
      <div class="card-body">
        <div id="password-alert" class="alert-box" style="display: none;"></div>
        
        <form id="change-password-form">
          <div class="form-group">
            <label class="form-label">Current Password</label>
            <input type="password" class="form-control" id="current_password" required>
          </div>
          <div class="form-group">
            <label class="form-label">New Password</label>
            <input type="password" class="form-control" id="new_password" required>
          </div>
          <div class="form-group">
            <label class="form-label">Confirm New Password</label>
            <input type="password" class="form-control" id="new_password_confirmation" required>
          </div>
          <button type="submit" class="btn-submit">Update Password</button>
        </form>
      </div>
    </div>

    <!-- Theme Preferences -->
    <div class="adm-card">
      <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-palette" style="color:var(--mustard);margin-right:8px"></i> Preferences</span>
      </div>
      <div class="card-body">
        <div id="preferences-alert" class="alert-box" style="display: none;"></div>
        
        <form id="preferences-form">
          <div class="form-group">
            <label class="form-label">Theme Mode</label>
            <select class="form-control" id="dark_theme_select">
              <option value="0" {{ !auth()->user()->dark_theme ? 'selected' : '' }}>Light Theme</option>
              <option value="1" {{ auth()->user()->dark_theme ? 'selected' : '' }}>Dark Theme (Premium)</option>
            </select>
          </div>
          <button type="submit" class="btn-submit">Save Preferences</button>
        </form>
      </div>
    </div>
  </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  // Handle password change form via AJAX
  const passwordForm = document.getElementById('change-password-form');
  const passwordAlert = document.getElementById('password-alert');

  if (passwordForm) {
    passwordForm.addEventListener('submit', function (e) {
      e.preventDefault();
      passwordAlert.style.display = 'none';

      const current_password = document.getElementById('current_password').value;
      const new_password = document.getElementById('new_password').value;
      const confirm = document.getElementById('new_password_confirmation').value;

      if (new_password !== confirm) {
        passwordAlert.className = "alert-box danger";
        passwordAlert.textContent = "New passwords do not match.";
        passwordAlert.style.display = "block";
        return;
      }

      fetch('/profile/change-password', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
          'Accept': 'application/json'
        },
        body: JSON.stringify({
          current_password: current_password,
          new_password: new_password,
          new_password_confirmation: confirm
        })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          passwordAlert.className = "alert-box success";
          passwordAlert.textContent = data.message;
          passwordAlert.style.display = "block";
          passwordForm.reset();
        } else {
          passwordAlert.className = "alert-box danger";
          passwordAlert.textContent = data.message || "An error occurred.";
          passwordAlert.style.display = "block";
        }
      })
      .catch(() => {
        passwordAlert.className = "alert-box danger";
        passwordAlert.textContent = "Server error. Please try again.";
        passwordAlert.style.display = "block";
      });
    });
  }

  // Handle Preferences change
  const prefForm = document.getElementById('preferences-form');
  const prefAlert = document.getElementById('preferences-alert');

  if (prefForm) {
    prefForm.addEventListener('submit', function (e) {
      e.preventDefault();
      prefAlert.style.display = 'none';

      const dark_theme = document.getElementById('dark_theme_select').value;

      fetch('/save-preferences', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
          'Accept': 'application/json'
        },
        body: JSON.stringify({
          dark_theme: dark_theme === "1" ? 1 : 0
        })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          prefAlert.className = "alert-box success";
          prefAlert.textContent = "Theme preference updated! Reloading to apply...";
          prefAlert.style.display = "block";
          setTimeout(() => {
            window.location.reload();
          }, 1000);
        } else {
          prefAlert.className = "alert-box danger";
          prefAlert.textContent = data.message || "An error occurred.";
          prefAlert.style.display = "block";
        }
      })
      .catch(() => {
        prefAlert.className = "alert-box danger";
        prefAlert.textContent = "Server error. Please try again.";
        prefAlert.style.display = "block";
      });
    });
  }
});
</script>
@endpush
