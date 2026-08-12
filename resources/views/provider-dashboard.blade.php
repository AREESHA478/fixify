@extends('layouts.dashboard')
@section('title', 'Provider Dashboard')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/provider-dashboard.css') }}">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    .pd-status-badge.pending { background: #fef3c7; color: #d97706; }
    .pd-status-badge.accepted { background: #dbeafe; color: #2563eb; }
    .pd-status-badge.rejected { background: #fee2e2; color: #dc2626; }
    .pd-status-badge.on_the_way { background: #fff7ed; color: #c2410c; }
    .pd-status-badge.in_progress { background: #e0e7ff; color: #4338ca; }
    .pd-status-badge.completed { background: #f0fdf4; color: #16a34a; }

    .tracking-timeline {
        display: flex;
        justify-content: space-between;
        margin-bottom: 25px;
        padding: 15px;
        background: var(--bg-card);
        border-radius: 12px;
        border: 1px solid var(--border-color);
        position: relative;
    }
    .tracking-step { flex: 1; text-align: center; position: relative; z-index: 1; }
    .tracking-step::after { content: ''; position: absolute; top: 15px; left: 50%; width: 100%; height: 2px; background: var(--border-color); z-index: -1; }
    .tracking-step:last-child::after { display: none; }
    .step-dot { width: 30px; height: 30px; background: var(--bg-card); border: 2px solid var(--border-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 5px; color: var(--text-muted); font-size: 0.7rem; }
    .tracking-step.done .step-dot { background: #22c55e; border-color: #22c55e; color: white; }
    .tracking-step.current .step-dot { border-color: #4f46e5; color: #4f46e5; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }
    .tracking-step.done::after { background: #22c55e; }
    .step-label { font-size: 0.65rem; font-weight: 600; color: #64748b; }

    /* ═══════════════════════════════════════════
       TOAST NOTIFICATION SYSTEM (Mobile Style)
       ═══════════════════════════════════════════ */
    .toast-container,
    #toast-container {
        position: fixed;
        top: 16px;
        right: 16px;
        z-index: 999999;
        display: flex;
        flex-direction: column;
        gap: 10px;
        pointer-events: none;
        max-width: 360px;
        width: calc(100% - 32px);
    }
    @media (min-width: 768px) {
        .toast-container, #toast-container { width: 380px; max-width: 380px; }
    }
    @media (max-width: 480px) {
        .toast-container, #toast-container { top: 12px; right: 12px; left: 12px; width: auto; max-width: none; }
    }

    .toast-notification,
    .toast {
        position: relative;
        pointer-events: auto;
        padding: 14px 16px 14px 58px;
        border-radius: 16px;
        background: rgba(255,255,255,0.97);
        -webkit-backdrop-filter: blur(12px);
        backdrop-filter: blur(12px);
        box-shadow:
            0 10px 40px -8px rgba(15, 23, 42, 0.22),
            0 2px 6px rgba(15, 23, 42, 0.08),
            inset 0 1px 0 rgba(255,255,255,0.8);
        border-left: 4px solid #2563eb;
        overflow: hidden;
        transform-origin: top right;
        animation: toast-slide-in 0.32s cubic-bezier(0.22, 1, 0.36, 1) both;
        cursor: pointer;
        user-select: none;
        will-change: transform, opacity;
    }
    .toast-notification.toast-success, .toast.toast-success { border-left-color: #16a34a; }
    .toast-notification.toast-error,   .toast.toast-error   { border-left-color: #dc2626; }
    .toast-notification.toast-warning, .toast.toast-warning { border-left-color: #d97706; }
    .toast-notification.toast-info,    .toast.toast-info    { border-left-color: #2563eb; }

    .toast-notification.toast-hiding,
    .toast.toast-hiding {
        animation: toast-slide-out 0.34s cubic-bezier(0.4, 0, 1, 1) both;
    }

    .toast-notification .toast-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        width: 30px;
        height: 30px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        background: rgba(37, 99, 235, 0.12);
        color: #2563eb;
        flex-shrink: 0;
    }
    .toast-success .toast-icon { background: rgba(22, 163, 74, 0.12); color: #16a34a; }
    .toast-error   .toast-icon { background: rgba(220, 38, 38, 0.12); color: #dc2626; }
    .toast-warning .toast-icon { background: rgba(217, 119, 6, 0.12); color: #d97706; }
    .toast-info    .toast-icon { background: rgba(37, 99, 235, 0.12); color: #2563eb; }

    .toast-content { display: flex; flex-direction: column; min-width: 0; gap: 2px; }
    .toast-title   {
        margin: 0;
        font-size: 0.95rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.25;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .toast-message {
        margin: 0;
        font-size: 0.82rem;
        font-weight: 500;
        color: #475569;
        line-height: 1.4;
        word-break: break-word;
    }
    .toast-notification::after,
    .toast::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: 0;
        height: 3px;
        width: 100%;
        background: currentColor;
        opacity: 0.5;
        transform-origin: left center;
        animation: toast-progress 3.2s linear both;
        pointer-events: none;
    }
    .toast-success::after { color: #16a34a; }
    .toast-error::after   { color: #dc2626; animation-duration: 4.5s; }
    .toast-warning::after { color: #d97706; animation-duration: 4s; }
    .toast-info::after    { color: #2563eb; }

    @keyframes toast-slide-in {
        from { opacity: 0; transform: translateX(26px) scale(0.94); }
        45%  { opacity: 1; }
        to   { opacity: 1; transform: translateX(0) scale(1); }
    }
    @keyframes toast-slide-out {
        from { opacity: 1; transform: translateX(0) scale(1); max-height: 160px; margin-bottom: 10px; }
        55%  { opacity: 0; transform: translateX(30px) scale(0.94); }
        to   { opacity: 0; transform: translateX(40px) scale(0.9); max-height: 0; margin-bottom: 0; padding-top: 0; padding-bottom: 0; }
    }
    @keyframes toast-progress {
        from { transform: scaleX(1); }
        to   { transform: scaleX(0); }
    }
</style>
@endpush

@section('content')
<!-- Toast Container -->
<div id="toast-container"></div>

<div id="pd-overlay" class="pd-sidebar-overlay"></div>
<div id="pd-sidebar-backdrop" class="pd-sidebar-backdrop"></div>

<div class="pd-layout">

  {{-- ═══ SIDEBAR ═══ --}}
  <aside class="pd-sidebar" id="pd-sidebar">
    <a href="{{ route('home') }}" class="pd-brand">
      <i class="fa-solid fa-hammer"></i> FIXIFY
    </a>

    <div class="pd-status-bar {{ !($profile->is_online ?? true) ? 'offline' : '' }}" id="pd-status-bar" style="cursor: pointer;" title="Click to toggle Online/Offline status">
      <span class="pd-status-dot"></span>
      <span id="pd-status-label">{{ ($profile->is_online ?? true) ? 'Available for Jobs' : 'Offline' }}</span>
      <i class="fa-solid fa-chevron-right" style="margin-left:auto;font-size:0.7rem;"></i>
    </div>

    <nav class="pd-nav">
      <button class="pd-nav-item {{ !$selectedBooking ? 'active' : '' }}" data-target="pd-overview" data-i18n="overview"><i class="fa-solid fa-gauge-high"></i> {{ __('dashboard.overview') }}</button>
      <button class="pd-nav-item" data-target="pd-requests" data-i18n="requests"><i class="fa-solid fa-bell-concierge"></i> {{ __('dashboard.requests') }}
        @php $_pending = isset($stats['pending']) ? (int)$stats['pending'] : 0; @endphp
        @if($_pending > 0)<span class="pd-badge pd-badge--has-count" data-initial-count="{{ $_pending }}">{{ $_pending > 99 ? '99+' : $_pending }}</span>@else<span class="pd-badge pd-badge--zero" data-initial-count="0">0</span>@endif
      </button>
      <button class="pd-nav-item" data-target="pd-active-job" data-i18n="active_job"><i class="fa-solid fa-bolt"></i> {{ __('dashboard.active_job') }}</button>
      <button class="pd-nav-item" data-target="pd-earnings" data-i18n="earnings_wallet"><i class="fa-solid fa-wallet"></i> {{ __('dashboard.earnings_wallet') }}</button>
      <button class="pd-nav-item" data-target="pd-reviews" data-i18n="reviews"><i class="fa-solid fa-star-half-stroke"></i> {{ __('dashboard.reviews') }}</button>
      <button class="pd-nav-item {{ $selectedBooking ? 'active' : '' }}" data-target="pd-job-detail" data-i18n="{{ $selectedBooking ? 'job_details' : 'messages' }}"><i class="fa-solid fa-comment-dots"></i> {{ $selectedBooking ? __('dashboard.job_details') : __('dashboard.messages') }}</button>
      <button class="pd-nav-item" data-target="pd-services" data-i18n="my_services"><i class="fa-solid fa-briefcase"></i> {{ __('dashboard.my_services') }}</button>
      <button class="pd-nav-item" data-target="pd-service-areas" data-i18n="service_areas"><i class="fa-solid fa-map-location-dot"></i> Service Areas</button>
      <button class="pd-nav-item" data-target="pd-profile" data-i18n="my_profile"><i class="fa-solid fa-user"></i> {{ __('dashboard.my_profile') }}</button>
      <button class="pd-nav-item" data-target="pd-settings" data-i18n="settings"><i class="fa-solid fa-gear"></i> {{ __('dashboard.settings') }}</button>

      <div class="pd-nav-divider"></div>
    </nav>

    <div class="pd-sidebar-footer">
      <a href="#" class="pd-logout-btn" onclick="event.preventDefault();document.getElementById('pd-logout-form').submit();" data-i18n="logout">
        <i class="fa-solid fa-right-from-bracket"></i> {{ __('dashboard.logout') }}
      </a>
      <form id="pd-logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
      </form>
    </div>
  </aside>

  {{-- ═══ MAIN ═══ --}}
  <main class="pd-main">

    {{-- TOPBAR --}}
    <header class="pd-topbar">
      <div class="pd-topbar-left">
        <button class="pd-mobile-toggle" id="pd-mobile-toggle" onclick="togglePdSidebar()"><i class="fa-solid fa-bars-staggered"></i></button>
        <div style="font-size:0.88rem;color:var(--text-muted);">
          <i class="fa-regular fa-calendar" style="color:var(--primary);margin-right:5px;"></i>
          {{ now()->format('D, d M Y') }}
        </div>
      </div>
      <div class="pd-topbar-right" style="position:relative; display:flex; align-items:center; gap:15px;">
        <a href="{{ route('home') }}" class="pd-btn pd-btn-ghost" style="padding: 8px 15px; font-size: 0.85rem; border: 1px solid var(--border-color); color: var(--text-dark);" data-i18n="go_to_website">
            <i class="fa-solid fa-earth-americas" style="margin-right: 5px;"></i> {{ __('dashboard.go_to_website') }}
        </a>
        <button class="pd-icon-btn" id="pd-notif-btn">
          <i class="fa-regular fa-bell"></i>
          <span class="pd-notif-dot">{{ ($unreadCount ?? 0) > 0 ? (($unreadCount ?? 0) > 99 ? '99+' : $unreadCount) : '' }}</span>
        </button>
        @if(Auth::user()->profile_image)
            <img src="{{ asset(Auth::user()->profile_image) }}" class="pd-topbar-avatar" style="object-fit: cover;" alt="avatar">
        @else
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Provider') }}&background=D4A017&color=fff" class="pd-topbar-avatar" alt="avatar">
        @endif

        {{-- NOTIFICATIONS PANEL --}}
        <div class="pd-notif-panel" id="pd-notif-panel">
          <div style="padding: 20px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
            <h4 style="margin: 0; font-size: 1.1rem;">{{ __('dashboard.notifications') }}</h4>
            @if($unreadCount > 0)
              <span id="pd-notif-count" style="background: var(--primary-light); color: var(--primary-dark); padding: 2px 8px; border-radius: 10px; font-size: 0.8rem; font-weight: 700;">{{ $unreadCount }} {{ __('dashboard.new') }}</span>
            @endif
          </div>
          <div id="pd-notif-list" style="max-height: 350px; overflow-y: auto;">
            @forelse($notifications as $notification)
              <div class="pd-notif-item" data-notif-id="{{ $notification->id }}" style="opacity: {{ $notification->read ? '0.6' : '1' }};">
                <div style="width: 40px; height: 40px; border-radius: 50%; background: {{ $notification->type === 'success' ? '#dcfce7' : ($notification->type === 'error' ? '#eef2ff' : '#e0f2fe') }}; color: {{ $notification->type === 'success' ? '#16a34a' : ($notification->type === 'error' ? '#6366f1' : '#0284c7') }}; display: flex; align-items: center; justify-content: center;">
                  <i class="fa-solid fa-{{ $notification->type === 'success' ? 'check-circle' : ($notification->type === 'error' ? 'info-circle' : 'info-circle') }}"></i>
                </div>
                <div style="flex: 1;">
                  <p style="margin: 0; font-size: 0.95rem; font-weight: 600; color: var(--text-dark);">{{ $notification->title }}</p>
                  <p style="margin: 0; font-size: 0.85rem; color: var(--text-muted);">{{ $notification->message }}</p>
                  <p style="margin: 5px 0 0 0; font-size: 0.75rem; color: #94a3b8;">{{ $notification->created_at->diffForHumans() }}</p>
                </div>
                <div style="display: flex; gap: 10px; align-items: center;">
                  @if(!$notification->read)
                    <button class="pd-mark-read-btn" data-id="{{ $notification->id }}" style="background: none; border: none; color: #0284c7; cursor: pointer; font-size: 0.8rem; font-weight: 600;">{{ __('dashboard.mark_as_read') }}</button>
                  @endif
                  <button class="pd-delete-notif-btn" data-id="{{ $notification->id }}" style="background: none; border: none; color: #64748b; cursor: pointer; font-size: 0.8rem; font-weight: 600;">{{ __('dashboard.delete') }}</button>
                </div>
              </div>
            @empty
              <div style="text-align: center; padding: 40px; color: #94a3b8;">
                <i class="fa-regular fa-bell-slash" style="font-size: 2rem; margin-bottom: 10px;"></i>
                <p>{{ __('dashboard.no_notifications_yet') }}</p>
              </div>
            @endforelse
          </div>
          @if($unreadCount > 0)
          <div id="pd-clear-notifs" style="padding: 16px; text-align: center; border-top: 1px solid var(--border-color);">
            <button id="pd-mark-all-read-btn" style="background: none; border: none; color: var(--primary); text-decoration: none; font-size: 0.9rem; font-weight: 600; cursor: pointer;">{{ __('dashboard.mark_all_as_read') }}</button>
          </div>
          @endif
        </div>
      </div>
    </header>

    {{-- CONTENT --}}
    <div class="pd-content">

      @if(session('success'))
          <div style="background: #dcfce7; color: #16a34a; padding: 15px; border-radius: 12px; margin-bottom: 20px; border: 1px solid #bbf7d0; display: flex; align-items: center; gap: 10px;">
              <i class="fa-solid fa-circle-check"></i>
              <span>{{ session('success') }}</span>
          </div>
      @endif

      @if(session('error') || $errors->any())
          <div style="background: #fef2f2; color: #dc2626; padding: 15px; border-radius: 12px; margin-bottom: 20px; border: 1px solid #fecaca;">
              <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 5px;">
                  <i class="fa-solid fa-triangle-exclamation"></i>
                  <strong>{{ __('dashboard.notification') }}</strong>
              </div>
              <ul style="margin: 0; padding-left: 20px; font-size: 0.85rem;">
                  @if(session('error')) <li>{{ session('error') }}</li> @endif
                  @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
              </ul>
          </div>
      @endif

      @if(session('info'))
          <div id="session-info-banner" style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); color: #1e40af; padding: 16px 18px; border-radius: 16px; margin-bottom: 20px; border: 1px solid #bfdbfe; display: flex; align-items: flex-start; gap: 12px; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.08);">
              <div style="width: 36px; height: 36px; border-radius: 10px; background: rgba(37, 99, 235, 0.12); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                  <i class="fa-solid fa-circle-info" style="font-size: 1rem; color: #2563eb;"></i>
              </div>
              <div style="flex: 1; min-width: 0;">
                  <p style="margin: 0; font-weight: 700; font-size: 0.92rem; letter-spacing: -0.01em; color: #1e3a8a;">Information</p>
                  <p style="margin: 3px 0 0 0; font-size: 0.86rem; line-height: 1.55; color: #1e40af;">{{ session('info') }}</p>
              </div>
              <button type="button" onclick="this.parentElement.style.display='none'" style="background: none; border: none; cursor: pointer; color: #60a5fa; padding: 2px 4px; border-radius: 6px;" aria-label="Dismiss">
                  <i class="fa-solid fa-xmark" style="font-size: 0.95rem;"></i>
              </button>
          </div>
      @endif

      @if(session('info'))
          <div id="pending-flash-toast" data-type="info" data-message="{{ session('info') }}" data-title="Information" style="display:none;"></div>
      @endif

      {{-- ═══════════════════════════════════════
           VIEW 1: OVERVIEW
      ═══════════════════════════════════════ --}}
      <div id="pd-overview" class="pd-view {{ !$selectedBooking ? 'active' : '' }}">

        {{-- TOP SUMMARY CARDS --}}
        <div class="pd-grid-4" style="margin-bottom:24px;">
          <div class="pd-card" style="padding:20px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
              <span style="font-size:0.85rem;color:var(--text-muted);">{{ __('dashboard.total_bookings') }}</span>
              <i class="fa-solid fa-calendar-check" style="color:var(--primary);font-size:1.5rem;"></i>
            </div>
            <h2 style="font-size:1.8rem;font-weight:700;color:var(--text-dark);margin:0;">{{ $stats['total_jobs'] + $stats['pending'] }}</h2>
          </div>
          <div class="pd-card" style="padding:20px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
              <span style="font-size:0.85rem;color:var(--text-muted);">{{ __('dashboard.active_jobs') }}</span>
              <i class="fa-solid fa-briefcase" style="color:#2563eb;font-size:1.5rem;"></i>
            </div>
            <h2 style="font-size:1.8rem;font-weight:700;color:var(--text-dark);margin:0;">{{ $bookings->whereIn('status', ['accepted', 'on_the_way', 'in_progress', 'pending_confirmation', 'pending_payment', 'payment_submitted'])->count() }}</h2>
          </div>
          <div class="pd-card" style="padding:20px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
              <span style="font-size:0.85rem;color:var(--text-muted);">{{ __('dashboard.completed_jobs') }}</span>
              <i class="fa-solid fa-check-double" style="color:#16a34a;font-size:1.5rem;"></i>
            </div>
            <h2 style="font-size:1.8rem;font-weight:700;color:var(--text-dark);margin:0;">{{ $stats['total_jobs'] }}</h2>
          </div>
          <div class="pd-card" style="padding:20px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
              <span style="font-size:0.85rem;color:var(--text-muted);">{{ __('dashboard.pending_requests') }}</span>
              <i class="fa-solid fa-clock" style="color:#f59e0b;font-size:1.5rem;"></i>
            </div>
            <h2 style="font-size:1.8rem;font-weight:700;color:var(--text-dark);margin:0;">{{ $stats['pending'] }}</h2>
          </div>
        </div>

        <div class="pd-grid-2" style="margin-bottom:24px;">
          <div class="pd-card" style="padding:20px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
              <span style="font-size:0.85rem;color:var(--text-muted);">{{ __('dashboard.total_earnings') }}</span>
              <i class="fa-solid fa-sack-dollar" style="color:var(--primary);font-size:1.5rem;"></i>
            </div>
            <h2 style="font-size:1.8rem;font-weight:700;color:var(--text-dark);margin:0;">Rs. {{ number_format($totalEarnings, 0) }}</h2>
          </div>
          <div class="pd-card" style="padding:20px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
              <span style="font-size:0.85rem;color:var(--text-muted);">{{ __('dashboard.average_rating') }}</span>
              <i class="fa-solid fa-star" style="color:#f59e0b;font-size:1.5rem;"></i>
            </div>
            <h2 style="font-size:1.8rem;font-weight:700;color:var(--text-dark);margin:0;">{{ number_format($stats['avg_rating'], 1) }} <span style="font-size:0.8rem;color:#f59e0b;">⭐</span></h2>
          </div>
        </div>

        <div class="pd-grid-2" style="margin-bottom:24px;">
          {{-- RECENT BOOKING REQUESTS --}}
          <div class="pd-card">
            <div class="pd-section-title" style="margin-bottom:16px;">{{ __('dashboard.recent_booking_requests') }}</div>
            <div style="max-height:300px;overflow-y:auto;">
              @forelse($bookings->take(5) as $booking)
                <div style="padding:12px;border-bottom:1px solid var(--border-color);display:flex;justify-content:space-between;align-items:center;gap:12px;">
                  <div style="display:flex;align-items:center;gap:12px;">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($booking->customer->name) }}&background=D4A017&color=fff" style="width:40px;height:40px;border-radius:50%;" alt="">
                    <div>
                      <p style="font-weight:600;color:var(--text-dark);margin:0;">{{ $booking->customer->name }}</p>
                      <p style="font-size:0.8rem;color:var(--text-muted);margin:0;">{{ $booking->service->title }}</p>
                    </div>
                  </div>
                  <div style="text-align:right;">
                    <span class="pd-status-badge {{ $booking->status }}">{{ str_replace('_', ' ', $booking->status) }}</span>
                    <p style="font-size:0.75rem;color:var(--text-muted);margin-top:4px;">{{ \Carbon\Carbon::parse($booking->booking_date)->format('M d') }} · {{ $booking->booking_time }}</p>
                  </div>
                  <a href="{{ route('provider.dashboard', ['booking_id' => $booking->id]) }}" class="pd-btn pd-btn-ghost" style="padding:6px 12px;font-size:0.8rem;">{{ __('dashboard.view') }}</a>
                </div>
              @empty
                <div style="text-align:center;padding:30px;color:var(--text-muted);">{{ __('dashboard.no_recent_requests') }}</div>
              @endforelse
            </div>
          </div>

          {{-- TODAY'S SCHEDULE --}}
          <div class="pd-card">
            <div class="pd-section-title" style="margin-bottom:16px;">{{ __('dashboard.today_schedule') }}</div>
            @php
              $todayBookings = $bookings->filter(function($b) {
                return \Carbon\Carbon::parse($b->booking_date)->isToday();
              });
            @endphp
            <div style="max-height:300px;overflow-y:auto;">
              @forelse($todayBookings as $booking)
                <div style="padding:12px;border-bottom:1px solid var(--border-color);">
                  <div style="display:flex;justify-content:space-between;align-items:center;">
                    <div>
                      <p style="font-weight:600;color:var(--text-dark);margin:0;">{{ $booking->customer->name }}</p>
                      <p style="font-size:0.8rem;color:var(--text-muted);margin:0;">{{ $booking->service->title }} · {{ $booking->area ?? $booking->city }}</p>
                    </div>
                    <span style="font-weight:700;color:var(--primary);">{{ $booking->booking_time }}</span>
                  </div>
                </div>
              @empty
                <div style="text-align:center;padding:30px;color:var(--text-muted);">{{ __('dashboard.no_scheduled_jobs') }}</div>
              @endforelse
            </div>
          </div>
        </div>

        <div class="pd-grid-2" style="margin-bottom:24px;">
          {{-- RECENT REVIEWS --}}
          <div class="pd-card">
            <div class="pd-section-title" style="margin-bottom:16px;">{{ __('dashboard.recent_reviews') }}</div>
            <div style="max-height:300px;overflow-y:auto;">
              @forelse($reviews->take(5) as $review)
                <div style="padding:12px;border-bottom:1px solid var(--border-color);">
                  <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px;">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($review->customer->name) }}&background=16a34a&color=fff" style="width:36px;height:36px;border-radius:50%;" alt="">
                    <div>
                      <p style="font-weight:600;color:var(--text-dark);margin:0;">{{ $review->customer->name }}</p>
                      <div style="color:#f59e0b;font-size:0.8rem;">
                        @for($i=1; $i<=5; $i++)
                          <i class="fa-solid fa-star"></i>
                        @endfor
                      </div>
                    </div>
                    <p style="margin-left:auto;font-size:0.75rem;color:var(--text-muted);">{{ \Carbon\Carbon::parse($review->created_at)->format('M d') }}</p>
                  </div>
                  @if($review->title)
                    <p style="font-weight:600;color:var(--text-dark);margin:0 0 4px 0;">{{ $review->title }}</p>
                  @endif
                  @if($review->comment)
                    <p style="font-size:0.85rem;color:var(--text-muted);margin:0;">{{ $review->comment }}</p>
                  @endif
                </div>
              @empty
                <div style="text-align:center;padding:30px;color:var(--text-muted);">No reviews yet</div>
              @endforelse
            </div>
          </div>

          {{-- MONTHLY EARNINGS CHART --}}
          <div class="pd-card" style="padding:20px;">
            <div class="pd-section-title" style="margin-bottom:16px;">Monthly Earnings</div>
            <div style="display:flex;gap:16px;margin-bottom:16px;">
              <div style="background:var(--primary-light);padding:12px;border-radius:12px;flex:1;text-align:center;">
                <p style="font-size:0.75rem;color:var(--primary-dark);margin:0;">This Month</p>
                <p style="font-weight:700;font-size:1.2rem;color:var(--primary-dark);margin:0;">Rs. {{ number_format($monthlyEarnings[5] ?? 0) }}</p>
              </div>
              <div style="background:#f0fdf4;padding:12px;border-radius:12px;flex:1;text-align:center;">
                <p style="font-size:0.75rem;color:#16a34a;margin:0;">This Week</p>
                <p style="font-weight:700;font-size:1.2rem;color:#16a34a;margin:0;">Rs. {{ number_format(array_sum($weeklyEarnings)) }}</p>
              </div>
              <div style="background:#fff7ed;padding:12px;border-radius:12px;flex:1;text-align:center;">
                <p style="font-size:0.75rem;color:#f59e0b;margin:0;">Today</p>
                <p style="font-weight:700;font-size:1.2rem;color:#f59e0b;margin:0;">Rs. {{ number_format($weeklyEarnings[6] ?? 0) }}</p>
              </div>
            </div>
            <canvas id="pd-earnings-chart" style="width:100%;height:150px;"></canvas>
          </div>
        </div>

        {{-- PERFORMANCE METRICS --}}
        <div class="pd-grid-4" style="margin-bottom:24px;">
          <div class="pd-metric-card">
            <div class="pd-metric-label"><i class="fa-solid fa-stopwatch" style="color:#2563eb;"></i> Avg Response Time</div>
            <div class="pd-metric-value">10<small style="font-size:1rem;">min</small></div>
            <small style="color:var(--text-muted);font-size:0.75rem;">Estimated</small>
          </div>
          <div class="pd-metric-card">
            <div class="pd-metric-label"><i class="fa-solid fa-check-circle" style="color:#16a34a;"></i> Acceptance Rate</div>
            <div class="pd-metric-value">{{ $bookings->count() > 0 ? round(($bookings->whereIn('status', ['accepted', 'on_the_way', 'in_progress', 'pending_confirmation', 'pending_payment', 'payment_submitted', 'completed'])->count() / ($bookings->count())) * 100) : 0 }}<small style="font-size:1rem;">%</small></div>
            <small style="color:var(--text-muted);font-size:0.75rem;">Last 30 days</small>
          </div>
          <div class="pd-metric-card">
            <div class="pd-metric-label"><i class="fa-solid fa-face-smile" style="color:var(--primary);"></i> Customer Satisfaction</div>
            <div class="pd-metric-value">{{ $stats['avg_rating'] * 20 }}<small style="font-size:1rem;">%</small></div>
            <small style="color:var(--text-muted);font-size:0.75rem;">Based on reviews</small>
          </div>
          <div class="pd-metric-card">
            <div class="pd-metric-label"><i class="fa-solid fa-rotate" style="color:#9333ea;"></i> Repeat Customers</div>
            <div class="pd-metric-value">{{ $bookings->groupBy('user_id')->filter(fn($g) => $g->count() > 1)->count() }}<small style="font-size:1rem;"></small></div>
            <small style="color:var(--text-muted);font-size:0.75rem;">Returning clients</small>
          </div>
        </div>


      </div>

      {{-- ═══════════════════════════════════════
           VIEW 2: BOOKING REQUESTS
      ═══════════════════════════════════════ --}}
      <div id="pd-requests" class="pd-view">
        <div class="pd-section-title">Incoming Booking Requests</div>

        @if(session('success'))
            <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 12px; margin-bottom: 25px; border: 1px solid #bbf7d0;">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif

        <div class="pd-request-cards">
          @forelse($bookings as $booking)
            <div class="pd-req-card {{ $booking->status === 'pending' ? 'emergency-booking' : '' }}">
              <div class="pd-req-top">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($booking->customer->name) }}&background=D4A017&color=fff" class="pd-req-avatar" alt="">
                <div class="pd-req-info">
                  <h4>{{ $booking->customer->name }} 
                    <span class="pd-status-badge {{ $booking->status === 'pending' ? 'emergency' : 'active' }}" style="margin-left:8px;">
                        {{ strtoupper($booking->status) }}
                    </span>
                  </h4>
                  <p><i class="fa-solid fa-toolbox" style="color:var(--primary);"></i> {{ $booking->service->title ?? 'Professional Service' }}</p>
                </div>
                <div style="text-align:right;">
                  <p style="font-size:1.1rem;font-weight:700;color:var(--primary-dark);">Rs. {{ number_format($booking->total_price) }}</p>
                  <p style="font-size:0.75rem;color:var(--text-muted);">@if($booking->offered_price) Offered Payout @else Est. Payout @endif</p>
                </div>
              </div>
              <div class="pd-req-meta" style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:12px;">
                <span class="pd-meta-pill"><i class="fa-regular fa-calendar"></i> {{ \Carbon\Carbon::parse($booking->booking_date)->format('M d, Y') }}</span>
                <span class="pd-meta-pill"><i class="fa-solid fa-clock"></i> Slot: {{ $booking->booking_time }}</span>
                <span class="pd-meta-pill"><i class="fa-solid fa-location-dot"></i> {{ $booking->area ?? 'N/A' }}, {{ $booking->city ?? 'N/A' }}</span>
                <span class="pd-meta-pill"><i class="fa-solid fa-credit-card"></i> Pay: {{ ucfirst($booking->payment_method) }}</span>
                @if($booking->status !== 'pending' && $booking->status !== 'rejected')
                    <span class="pd-meta-pill"><i class="fa-solid fa-phone"></i> {{ $booking->customer->phone ?? 'N/A' }}</span>
                @endif
              </div>
              <div class="pd-req-actions">
                @if($booking->status === 'pending')
                    <form action="{{ route('bookings.update-status', $booking->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <input type="hidden" name="status" value="accepted">
                        <button type="submit" class="pd-btn pd-btn-primary pd-btn-accept"><i class="fa-solid fa-check"></i> Accept</button>
                    </form>
                    <form action="{{ route('bookings.update-status', $booking->id) }}" method="POST" style="display:inline; margin-left:10px;">
                        @csrf
                        <input type="hidden" name="status" value="rejected">
                        <button type="submit" class="pd-btn pd-btn-danger pd-btn-reject"><i class="fa-solid fa-xmark"></i> Reject</button>
                    </form>
                @elseif($booking->status === 'accepted' || $booking->status === 'in_progress' || $booking->status === 'pending_confirmation' || $booking->status === 'pending_payment')
                    <button type="button" onclick="showCashConfirmModal({{ $booking->id }}, {{ json_encode($booking->payment_method) }})" class="pd-btn pd-btn-primary" style="background:#22c55e;"><i class="fa-solid fa-flag-checkered"></i> Mark Completed</button>
                @endif
                @if($booking->status !== 'pending' && $booking->status !== 'rejected')
                    <a href="{{ route('provider.dashboard', ['booking_id' => $booking->id]) }}" class="pd-btn pd-btn-ghost" style="color:var(--primary); font-weight:600;"><i class="fa-solid fa-comments"></i> Open Chat</a>
                @endif
                <a href="{{ route('provider.dashboard', ['booking_id' => $booking->id]) }}" class="pd-btn pd-btn-ghost" style="margin-left:auto;"><i class="fa-solid fa-circle-info"></i> Full Details</a>
              </div>
              <div class="pd-req-expand">
                @if(!empty($booking->estimator_details))
                    @php $est = is_string($booking->estimator_details) ? json_decode($booking->estimator_details, true) : $booking->estimator_details; @endphp
                    @if(is_array($est))
                        <div style="background: #0f172a; color: #ffffff; padding: 16px; border-radius: 16px; margin-bottom: 12px; border: 1px solid #1e293b;">
                            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #334155; padding-bottom: 10px; margin-bottom: 12px; flex-wrap: wrap; gap: 8px;">
                                <span style="font-size: 0.8rem; font-weight: 800; color: #ec4899; text-transform: uppercase; letter-spacing: 0.5px;">
                                    <i class="fa-solid fa-calculator" style="margin-right: 6px;"></i> {{ $est['service_category'] ?? 'Service' }} Estimator Details
                                </span>
                                <span style="font-size: 0.85rem; font-weight: 800; color: #fbbf24;">
                                    Est. Budget: {{ $est['estimated_cost_range'] ?? ('Rs ' . number_format($est['estimated_cost_min'] ?? 0) . ' - Rs ' . number_format($est['estimated_cost_max'] ?? 0)) }}
                                </span>
                            </div>
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 10px; font-size: 0.82rem;">
                                @if(!empty($est['cleaning_type'])) <div><span style="color: #94a3b8;">Cleaning Type:</span> <strong style="color: #ffffff;">{{ $est['cleaning_type'] }}</strong></div> @endif
                                @if(!empty($est['painting_service_type'])) <div><span style="color: #94a3b8;">Painting Type:</span> <strong style="color: #ffffff;">{{ $est['painting_service_type'] }}</strong></div> @endif
                                @if(!empty($est['carpenter_service_type'])) <div><span style="color: #94a3b8;">Carpenter Service:</span> <strong style="color: #ffffff;">{{ $est['carpenter_service_type'] }}</strong></div> @endif
                                @if(!empty($est['plumber_problem_type'])) <div><span style="color: #94a3b8;">Problem Type:</span> <strong style="color: #ffffff;">{{ $est['plumber_problem_type'] }}</strong></div> @endif
                                @if(!empty($est['electrician_service_type'])) <div><span style="color: #94a3b8;">Electrical Service:</span> <strong style="color: #ffffff;">{{ $est['electrician_service_type'] }}</strong></div> @endif
                                @if(!empty($est['moving_type'])) <div><span style="color: #94a3b8;">Moving Type:</span> <strong style="color: #ffffff;">{{ $est['moving_type'] }}</strong></div> @endif
                                @if(!empty($est['work_requirement'])) <div><span style="color: #94a3b8;">Work Requirement:</span> <strong style="color: #ffffff;">{{ $est['work_requirement'] }}</strong></div> @endif
                                @if(!empty($est['work_type'])) <div><span style="color: #94a3b8;">Work Type:</span> <strong style="color: #ffffff;">{{ $est['work_type'] }}</strong></div> @endif
                                @if(!empty($est['property_type'])) <div><span style="color: #94a3b8;">Property Type:</span> <strong style="color: #ffffff;">{{ $est['property_type'] }}</strong></div> @endif
                                @if(!empty($est['num_items'])) <div><span style="color: #94a3b8;">Number of Items:</span> <strong style="color: #ffffff;">{{ $est['num_items'] }}</strong></div> @endif
                                @if(!empty($est['size_of_work_area'])) <div><span style="color: #94a3b8;">Work Area Size:</span> <strong style="color: #ffffff;">{{ $est['size_of_work_area'] }}</strong></div> @endif
                                @if(!empty($est['material_type'])) <div><span style="color: #94a3b8;">Material Type:</span> <strong style="color: #ffffff;">{{ $est['material_type'] }}</strong></div> @endif
                                @if(!empty($est['work_condition'])) <div><span style="color: #94a3b8;">Work Condition:</span> <strong style="color: #ffffff;">{{ $est['work_condition'] }}</strong></div> @endif
                                @if(!empty($est['problem_location'])) <div><span style="color: #94a3b8;">Problem Location:</span> <strong style="color: #ffffff;">{{ $est['problem_location'] }}</strong></div> @endif
                                @if(!empty($est['num_fixtures'])) <div><span style="color: #94a3b8;">Fixtures Count:</span> <strong style="color: #ffffff;">{{ $est['num_fixtures'] }}</strong></div> @endif
                                @if(!empty($est['num_points'])) <div><span style="color: #94a3b8;">Electrical Points:</span> <strong style="color: #ffffff;">{{ $est['num_points'] }}</strong></div> @endif
                                @if(!empty($est['moving_to'])) <div><span style="color: #94a3b8;">Moving To:</span> <strong style="color: #ffffff;">{{ $est['moving_to'] }}</strong></div> @endif
                                @if(!empty($est['num_rooms_or_items'])) <div><span style="color: #94a3b8;">Rooms / Items:</span> <strong style="color: #ffffff;">{{ $est['num_rooms_or_items'] }}</strong></div> @endif
                                @if(!empty($est['packing_requirement'])) <div><span style="color: #94a3b8;">Packing Required:</span> <strong style="color: #ffffff;">{{ $est['packing_requirement'] }}</strong></div> @endif
                                @if(!empty($est['floor_number'])) <div><span style="color: #94a3b8;">Floor Number:</span> <strong style="color: #ffffff;">{{ $est['floor_number'] }}</strong></div> @endif
                                @if(!empty($est['lift_available'])) <div><span style="color: #94a3b8;">Lift Available:</span> <strong style="color: #ffffff;">{{ $est['lift_available'] }}</strong></div> @endif
                                @if(!empty($est['additional_services'])) <div><span style="color: #94a3b8;">Additional Work:</span> <strong style="color: #ffffff;">{{ is_array($est['additional_services']) ? implode(', ', $est['additional_services']) : $est['additional_services'] }}</strong></div> @endif
                                @if(!empty($est['additional_requirements'])) <div><span style="color: #94a3b8;">Additional Work:</span> <strong style="color: #ffffff;">{{ is_array($est['additional_requirements']) ? implode(', ', $est['additional_requirements']) : $est['additional_requirements'] }}</strong></div> @endif
                                @if(!empty($est['urgency_level'])) <div><span style="color: #94a3b8;">Urgency Level:</span> <strong style="color: #ffffff;">{{ $est['urgency_level'] }}</strong></div> @endif
                                @if(!empty($est['estimated_duration'])) <div><span style="color: #94a3b8;">Est. Duration:</span> <strong style="color: #ec4899;">{{ $est['estimated_duration'] }}</strong></div> @endif
                            </div>
                        </div>
                    @endif
                @endif
                <p style="font-size:0.85rem;color:var(--text-muted);margin-bottom:12px;">{{ $booking->message ?: 'No additional instructions provided.' }}</p>
                @if($booking->image)
                    <div style="margin-top: 10px;">
                        <p style="font-size:0.75rem; color:var(--primary); font-weight:700; margin-bottom:5px;">ATTACHED IMAGE:</p>
                        <img src="{{ asset($booking->image) }}" style="width: 100%; max-width: 200px; border-radius: 12px; border: 1px solid var(--border-color);" onclick="window.open(this.src)">
                    </div>
                @endif
              </div>
            </div>
          @empty
            <div style="text-align: center; padding: 60px; background: var(--bg-card); border-radius: 20px; border: 1px dashed var(--border-color);">
                <i class="fa-solid fa-calendar-xmark" style="font-size: 3rem; color: #e2e8f0; margin-bottom: 20px;"></i>
                <h4 style="color: #64748b;">No recent job requests</h4>
                <p style="color: #94a3b8;">When customers book your services, they will appear here.</p>
            </div>
          @endforelse
        </div>
      </div>

      {{-- ═══════════════════════════════════════
           VIEW 3: ACTIVE JOB SPOTLIGHT
      ═══════════════════════════════════════ --}}
      <div id="pd-active-job" class="pd-view">
        <div class="pd-section-title">Job Tracking & Management</div>

        @if($activeJob)
        <div class="pd-spotlight">
          <div class="pd-spotlight-badge" style="{{ $activeJob->status === 'in_progress' ? 'background:rgba(37,99,235,0.1);color:#2563eb;' : '' }}">
            <span></span> Live Job: {{ str_replace('_', ' ', $activeJob->status) }}
          </div>
          <div style="display:flex;gap:20px;align-items:center;flex-wrap:wrap;margin-bottom:24px;">
            <img src="https://ui-avatars.com/api/?name={{ urlencode($activeJob->customer->name) }}&background=D4A017&color=fff" style="width:60px;height:60px;border-radius:16px;" alt="">
            <div>
              <h3 style="font-size:1.3rem;font-weight:700;margin-bottom:4px;">{{ $activeJob->customer->name }}</h3>
              <p style="color:var(--text-muted);font-size:0.85rem;">
                <i class="fa-solid {{ $activeJob->service->category->icon ?? 'fa-toolbox' }}" style="color:#2563eb;"></i> 
                {{ $activeJob->service->title }} · {{ $activeJob->address }}
              </p>
            </div>
            <div style="margin-left:auto;text-align:right;">
              <p style="font-size:1.4rem;font-weight:800;color:var(--primary-dark);">Rs. {{ number_format($activeJob->total_price) }}</p>
              <p style="font-size:0.75rem;color:var(--text-muted);">Payout Amount</p>
            </div>
          </div>

          {{-- TIMELINE --}}
          <div class="pd-timeline">
            @php
                $statusOrder = ['accepted', 'on_the_way', 'in_progress', 'pending_confirmation', 'pending_payment', 'payment_submitted', 'completed'];
                $currentIndex = array_search($activeJob->status, $statusOrder);
                if ($currentIndex === false) $currentIndex = -1;
            @endphp
            
            <div class="pd-timeline-step {{ $currentIndex >= 0 ? 'done' : '' }}">
              <div class="pd-timeline-dot"><i class="fa-solid fa-check"></i></div>
              <span class="pd-timeline-label">Accepted</span>
            </div>
            <div class="pd-timeline-step {{ $currentIndex >= 1 ? 'done' : ($currentIndex == 0 ? 'current' : '') }}">
              <div class="pd-timeline-dot"><i class="fa-solid fa-car-side"></i></div>
              <span class="pd-timeline-label">On Way</span>
            </div>
            <div class="pd-timeline-step {{ $currentIndex >= 2 ? 'done' : ($currentIndex == 1 ? 'current' : '') }}">
              <div class="pd-timeline-dot"><i class="fa-solid fa-screwdriver-wrench"></i></div>
              <span class="pd-timeline-label">In Progress</span>
            </div>
            <div class="pd-timeline-step {{ $currentIndex >= 3 ? 'done' : ($currentIndex == 2 ? 'current' : '') }}">
              <div class="pd-timeline-dot"><i class="fa-solid fa-flag-checkered"></i></div>
              <span class="pd-timeline-label">Finished</span>
            </div>
            <div class="pd-timeline-step {{ $currentIndex >= 5 ? 'done' : ($currentIndex >= 3 && $currentIndex < 5 ? 'current' : '') }}">
              <div class="pd-timeline-dot"><i class="fa-solid fa-receipt"></i></div>
              <span class="pd-timeline-label">Payment</span>
            </div>
            <div class="pd-timeline-step {{ $currentIndex >= 6 ? 'done' : ($currentIndex == 5 ? 'current' : '') }}">
              <div class="pd-timeline-dot"><i class="fa-solid fa-circle-check"></i></div>
              <span class="pd-timeline-label">Completed</span>
            </div>
          </div>

          {{-- DYNAMIC ACTIONS BASED ON STATUS --}}
          <div style="display:flex;gap:12px;flex-wrap:wrap;">
            <a href="{{ route('provider.dashboard', ['booking_id' => $activeJob->id]) }}" class="pd-btn pd-btn-primary"><i class="fa-solid fa-comment-dots"></i> Chat with {{ explode(' ', $activeJob->customer->name)[0] }}</a>
            
            @if($activeJob->status === 'accepted')
                <form action="{{ route('bookings.update-status', $activeJob->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="status" value="on_the_way">
                    <button class="pd-btn pd-btn-outline"><i class="fa-solid fa-person-walking-luggage"></i> I am on my way</button>
                </form>
            @elseif($activeJob->status === 'on_the_way')
                <form action="{{ route('bookings.update-status', $activeJob->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="status" value="in_progress">
                    <button class="pd-btn pd-btn-outline"><i class="fa-solid fa-play"></i> Arrived & Start Work</button>
                </form>
            @elseif($activeJob->status === 'in_progress' || $activeJob->status === 'pending_confirmation' || $activeJob->status === 'pending_payment' || $activeJob->status === 'accepted')
                <button type="button" onclick="showCashConfirmModal({{ $activeJob->id }}, {{ json_encode($activeJob->payment_method) }})" class="pd-btn pd-btn-outline" style="border-color:#10b981;color:#10b981;"><i class="fa-solid fa-flag-checkered"></i> Mark as Completed</button>
            @elseif($activeJob->status === 'pending_confirmation')
                <div style="background:rgba(245,158,11,0.1); color:#d97706; padding:12px; border-radius:12px; font-size:0.85rem;">
                    <i class="fa-solid fa-hourglass-half"></i> Waiting for customer to confirm work completion...
                </div>
            @elseif($activeJob->status === 'pending_payment')
                <div style="background:rgba(239,68,68,0.1); color:#ef4444; padding:12px; border-radius:12px; font-size:0.85rem;">
                    <i class="fa-solid fa-wallet"></i> Customer is processing payment...
                </div>
            @elseif($activeJob->status === 'payment_submitted')
                <div style="display:flex; flex-direction:column; gap:10px; width:100%;">
                    <div style="background:rgba(37,99,235,0.1); color:#2563eb; padding:12px; border-radius:12px; font-size:0.85rem;">
                        <i class="fa-solid fa-receipt"></i> Payment screenshot received! Please verify.
                    </div>
                    <div style="display:flex; gap:10px;">
                        <a href="{{ route('provider.dashboard', ['booking_id' => $activeJob->id]) }}#pd-job-detail" class="pd-btn pd-btn-primary" style="flex:1;"><i class="fa-solid fa-magnifying-glass"></i> View Screenshot</a>
                        <form action="{{ route('bookings.confirm-payment', $activeJob->id) }}" method="POST" style="flex:1;">
                            @csrf
                            <button class="pd-btn" style="width:100%; background:#22c55e; color:white; border:none; height:100%; border-radius:12px; font-weight:600;"><i class="fa-solid fa-check-double"></i> Confirm Payment</button>
                        </form>
                    </div>
                </div>
            @endif
          </div>
        </div>

        {{-- SERVICE CHECKLIST --}}
        <div class="pd-grid-2">
          <div class="pd-card">
            <h4 style="font-weight:700;margin-bottom:16px;"><i class="fa-solid fa-list-check" style="color:var(--primary);margin-right:8px;"></i>Service Checklist</h4>
            <div class="pd-checklist">
              <label class="pd-check-item checked"><input type="checkbox" checked onchange="this.closest('.pd-check-item').classList.toggle('checked',this.checked)"> Inspect pipe condition</label>
              <label class="pd-check-item checked"><input type="checkbox" checked onchange="this.closest('.pd-check-item').classList.toggle('checked',this.checked)"> Shut off water supply</label>
              <label class="pd-check-item"><input type="checkbox" onchange="this.closest('.pd-check-item').classList.toggle('checked',this.checked)"> Replace faulty section</label>
              <label class="pd-check-item"><input type="checkbox" onchange="this.closest('.pd-check-item').classList.toggle('checked',this.checked)"> Test for leaks</label>
              <label class="pd-check-item"><input type="checkbox" onchange="this.closest('.pd-check-item').classList.toggle('checked',this.checked)"> Clean work area</label>
              <label class="pd-check-item"><input type="checkbox" onchange="this.closest('.pd-check-item').classList.toggle('checked',this.checked)"> Take after-photo</label>
            </div>
          </div>
          <div class="pd-card">
            <h4 style="font-weight:700;margin-bottom:16px;"><i class="fa-solid fa-camera" style="color:var(--primary);margin-right:8px;"></i>Before / After Photos</h4>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
              <div style="background:var(--bg-body);border-radius:var(--radius-md);height:110px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;border:2px dashed var(--border-color);cursor:pointer;">
                <i class="fa-regular fa-image" style="font-size:1.5rem;color:var(--text-muted);"></i>
                <span style="font-size:0.75rem;color:var(--text-muted);">Before Photo</span>
              </div>
              <div style="background:var(--bg-body);border-radius:var(--radius-md);height:110px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;border:2px dashed var(--border-color);cursor:pointer;">
                <i class="fa-regular fa-image" style="font-size:1.5rem;color:var(--text-muted);"></i>
                <span style="font-size:0.75rem;color:var(--text-muted);">After Photo</span>
              </div>
            </div>
            <div class="pd-form-group" style="margin-top:16px;margin-bottom:0;">
              <label>Service Notes</label>
              <textarea class="pd-textarea" placeholder="Add any notes about this job..." style="min-height:80px;"></textarea>
            </div>
          </div>
        </div>
        @else
        <div style="text-align: center; padding: 100px 20px; background: var(--bg-card); border-radius: 24px; border: 2px dashed var(--border-color);">
            <div style="font-size: 4rem; color: #cbd5e1; margin-bottom: 20px;"><i class="fa-solid fa-briefcase"></i></div>
            <h3 style="color: #475569; margin-bottom: 10px;">No Active Jobs</h3>
            <p style="color: #94a3b8; max-width: 400px; margin: 0 auto 30px;">You don't have any jobs currently in progress. Go to the Requests tab to manage your bookings.</p>
            <button class="pd-nav-item pd-btn pd-btn-primary" data-target="pd-requests">View Requests</button>
        </div>
        @endif
      </div>

      {{-- ═══════════════════════════════════════
           VIEW 4: EARNINGS & WALLET
      ═══════════════════════════════════════ --}}
      <div id="pd-earnings" class="pd-view">
        <div class="pd-earnings-hero">
          <div class="pd-earn-item highlight">
            <p>Total Earnings</p>
            <h2>Rs. {{ number_format($totalEarnings, 2) }}</h2>
            <small style="opacity:0.8;font-size:0.75rem;">After 15% platform fee</small>
          </div>
          <div class="pd-earn-item">
            <p>Pending Payments</p>
            <h2>Rs. {{ number_format($pendingPayments, 2) }}</h2>
            <small style="opacity:0.6;font-size:0.75rem;">{{ $bookings->where('status', 'completed')->where('payment_status', 'pending')->count() }} jobs awaiting confirmation</small>
          </div>
          <div class="pd-earn-item">
            <p>Current Balance</p>
            <h2 id="provider-wallet-balance">Rs. {{ number_format($wallet->balance, 2) }}</h2>
            <button class="pd-btn" style="background: rgba(255,255,255,0.2); color: #fff; margin-top:10px; border:1px solid rgba(255,255,255,0.3); padding:8px 18px;" onclick="window.openWithdrawalModal();">
              <i class="fa-solid fa-arrow-up-from-bracket"></i> Withdraw
            </button>
          </div>
        </div>

        <div class="pd-grid-2" style="margin-top:24px;">
          <div class="pd-card" style="padding:24px;">
            <h4 style="font-weight:700;margin-bottom:18px;">Weekly Earnings</h4>
            <div class="pd-chart-wrap" style="padding:0;"><canvas id="pd-weekly-chart"></canvas></div>
          </div>
          <div class="pd-card" style="padding:24px;">
            <h4 style="font-weight:700;margin-bottom:18px;">Monthly Comparison</h4>
            <div class="pd-chart-wrap" style="padding:0;"><canvas id="pd-monthly-chart"></canvas></div>
          </div>
        </div>



        <div class="pd-card" style="margin-top:24px;">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;flex-wrap:wrap;gap:12px;">
            <h4 style="margin:0;font-weight:700;"><i class="fa-solid fa-clock-rotate-left" style="color:var(--primary);margin-right:8px;"></i>Transaction History</h4>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
              <span style="display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;background:#dcfce7;color:#16a34a;font-size:0.72rem;font-weight:700;"><i class="fa-solid fa-plus"></i> Top-Up</span>
              <span style="display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;background:#fee2e2;color:#dc2626;font-size:0.72rem;font-weight:700;"><i class="fa-solid fa-credit-card"></i> Payment</span>
              <span style="display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;background:#dbeafe;color:#2563eb;font-size:0.72rem;font-weight:700;"><i class="fa-solid fa-hand-holding-dollar"></i> Received</span>
              <span style="display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;background:#fef3c7;color:#d97706;font-size:0.72rem;font-weight:700;"><i class="fa-solid fa-arrow-up-from-bracket"></i> Withdrawal</span>
            </div>
          </div>
          @if($transactions->count() > 0)
            <div style="overflow-x:auto;">
              @foreach($transactions as $tx)
                @php
                  $catColor = $tx->category_color;
                  $statusBadge = $tx->status_badge;
                @endphp
                <div class="pd-tx-row" style="display:grid;grid-template-columns:auto 1fr auto;gap:16px;align-items:center;padding:16px 0;border-bottom:1px solid var(--border-color);">
                  <div style="width:48px;height:48px;border-radius:14px;background:{{ $catColor['bg'] }};border:1px solid {{ $catColor['border'] }};color:{{ $catColor['text'] }};display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="{{ $tx->category_icon }}" style="font-size:1.1rem;"></i>
                  </div>
                  <div style="min-width:0;">
                    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:4px;">
                      <p style="margin:0;font-weight:700;font-size:0.92rem;color:var(--text-dark);">{{ $tx->category_label }}</p>
                      <span style="display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:999px;background:{{ $statusBadge['bg'] }};color:{{ $statusBadge['text'] }};font-size:0.7rem;font-weight:700;">
                        <i class="{{ $statusBadge['icon'] }}"></i> {{ $statusBadge['label'] }}
                      </span>
                    </div>
                    <p style="margin:0 0 4px 0;font-size:0.82rem;color:var(--text-muted);line-height:1.4;">{{ $tx->description }}</p>
                    <div style="display:flex;flex-wrap:wrap;gap:12px;font-size:0.75rem;color:var(--text-muted);">
                      @if($tx->payment_method)
                        <span><i class="fa-solid fa-money-bill-wave" style="color:var(--primary);"></i> {{ $tx->payment_method }}</span>
                      @endif
                      <span><i class="fa-regular fa-calendar" style="color:var(--primary);"></i> {{ $tx->date_label }}</span>
                      <span><i class="fa-regular fa-clock" style="color:var(--primary);"></i> {{ $tx->time_label }}</span>
                      <span><i class="fa-solid fa-hashtag" style="color:var(--primary);"></i> {{ $tx->transaction_id }}</span>
                    </div>
                  </div>
                  <div style="text-align:right;flex-shrink:0;">
                    <h4 style="margin:0 0 4px 0;color:{{ $tx->amount_color }};font-weight:800;font-size:1.05rem;white-space:nowrap;">
                      {{ $tx->amount_signed }}
                    </h4>
                    @if($tx->booking_id)
                      <p style="margin:0;font-size:0.72rem;color:var(--text-muted);">Booking #{{ $tx->booking_id }}</p>
                    @endif
                  </div>
                </div>
              @endforeach
            </div>
          @else
            <div style="text-align:center;padding:60px 20px;color:var(--text-muted);background:var(--bg-body);border-radius:16px;border:1px dashed var(--border-color);">
              <i class="fa-solid fa-receipt" style="font-size:3rem;margin-bottom:16px;opacity:0.4;color:var(--primary);"></i>
              <h4 style="margin:0 0 8px 0;font-weight:700;color:var(--text-dark);">No Transactions Found</h4>
              <p style="margin:0;font-weight:500;font-size:0.9rem;">Your transaction history will appear here once you receive payments or make withdrawals.</p>
            </div>
          @endif
        </div>

        <div class="pd-card" style="margin-top:24px;">
          <h4 style="font-weight:700;margin-bottom:18px;"><i class="fa-solid fa-wallet" style="color:var(--primary);margin-right:8px;"></i>Withdrawal History</h4>
          @foreach($withdrawals as $wd)
          <div style="display:flex;align-items:center;gap:16px;padding:14px 0;border-bottom:1px solid var(--border-color);">
            <div style="width:40px;height:40px;border-radius:12px;background:#e0e7ff;color:#4338ca;display:flex;align-items:center;justify-content:center;">
              <i class="fa-solid fa-arrow-up-from-bracket"></i>
            </div>
            <div style="flex:1;">
              <p style="margin:0;font-weight:600;font-size:0.88rem;">Withdrawal via {{ ucwords(str_replace('_', ' ', $wd->method)) }}</p>
              <p style="margin:0;font-size:0.75rem;color:var(--text-muted);">{{ ucfirst($wd->status) }} · {{ $wd->created_at->format('M d, Y') }}</p>
            </div>
            <strong style="color:#ef4444;">-Rs. {{ number_format($wd->amount, 2) }}</strong>
          </div>
          @endforeach
          @if($withdrawals->isEmpty())
          <div style="text-align: center; padding: 40px; color: var(--text-muted);">
            <i class="fa-solid fa-wallet" style="font-size: 2rem; margin-bottom: 10px;"></i>
            <p>No withdrawal requests yet</p>
          </div>
          @endif
        </div>
      </div>





      {{-- ═══════════════════════════════════════
           VIEW 7: SETTINGS
      ═══════════════════════════════════════ --}}
      {{-- ═══════════════════════════════════════
           VIEW 7: SETTINGS
      ═══════════════════════════════════════ --}}
      <div id="pd-settings" class="pd-view">
        <div class="pd-section-title" data-i18n="account_settings" style="margin-bottom: 24px; font-weight: 800; font-size: 1.4rem; color: var(--text-dark); display: flex; align-items: center; gap: 10px;">
          <i class="fa-solid fa-sliders" style="color: var(--primary);"></i> {{ __('dashboard.account_settings') }}
        </div>

        {{-- CARD 1: PROFILE & PERSONAL DETAILS --}}
        <div class="pd-card" style="margin-bottom: 24px;">
            <h4 style="font-weight: 700; margin-bottom: 18px; font-size: 1.1rem; color: var(--text-dark); border-bottom: 1px solid var(--border-color); padding-bottom: 12px;">
                <i class="fa-solid fa-user-gear" style="color: var(--primary); margin-right: 8px;"></i> Professional Profile Information
            </h4>
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="provider-settings-profile-form">
                @csrf
                <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 24px;">
                    <img src="{{ Auth::user()->profile_image ? asset(Auth::user()->profile_image) : 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&background=D4A017&color=fff' }}" style="width: 76px; height: 76px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary); box-shadow: 0 4px 14px rgba(212,160,23,0.25);" id="settings-avatar-preview">
                    <div>
                        <label style="display: inline-block; background: var(--primary-light); color: var(--primary-dark); border: 1px solid var(--primary); padding: 8px 16px; border-radius: 12px; font-weight: 700; font-size: 0.85rem; cursor: pointer;">
                            <i class="fa-solid fa-camera" style="margin-right: 6px;"></i> Change Profile Photo
                            <input type="file" name="profile_image" accept="image/*" style="display: none;" onchange="if(this.files[0]) document.getElementById('settings-avatar-preview').src = URL.createObjectURL(this.files[0])">
                        </label>
                        <p style="margin: 6px 0 0 0; font-size: 0.78rem; color: var(--text-muted);">Allowed formats: JPG, PNG, WEBP (Max 5MB)</p>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-bottom: 16px;">
                    <div class="pd-form-group">
                        <label style="font-weight: 700; font-size: 0.85rem;">Full Name</label>
                        <input type="text" name="name" class="pd-input" value="{{ Auth::user()->name }}" required>
                    </div>
                    <div class="pd-form-group">
                        <label style="font-weight: 700; font-size: 0.85rem;">Email Address</label>
                        <input type="email" name="email" class="pd-input" value="{{ Auth::user()->email }}" required>
                    </div>
                    <div class="pd-form-group">
                        <label style="font-weight: 700; font-size: 0.85rem;">Phone Number</label>
                        <input type="text" name="phone" class="pd-input" value="{{ Auth::user()->phone }}" placeholder="03XXXXXXXXX" required>
                    </div>
                    <div class="pd-form-group">
                        <label style="font-weight: 700; font-size: 0.85rem;">City</label>
                        <input type="text" name="city" class="pd-input" value="{{ Auth::user()->city ?? Auth::user()->serviceProvider->city ?? '' }}" placeholder="e.g. Karachi">
                    </div>
                    <div class="pd-form-group">
                        <label style="font-weight: 700; font-size: 0.85rem;">Area / Suburb</label>
                        <input type="text" name="area" class="pd-input" value="{{ Auth::user()->area ?? Auth::user()->serviceProvider->area ?? '' }}" placeholder="e.g. Clifton, Gulshan">
                    </div>
                    <div class="pd-form-group">
                        <label style="font-weight: 700; font-size: 0.85rem;">Full Street Address</label>
                        <input type="text" name="address" class="pd-input" value="{{ Auth::user()->address ?? Auth::user()->serviceProvider->complete_address ?? '' }}" placeholder="House/Shop no, Street address">
                    </div>
                </div>
                <button type="submit" class="pd-btn pd-btn-primary" style="padding: 10px 24px; font-weight: 800; border-radius: 12px;">
                    <i class="fa-solid fa-floppy-disk" style="margin-right: 6px;"></i> Save Profile Changes
                </button>
            </form>
        </div>

        {{-- CARD 2: PASSWORD SECURITY --}}
        <div class="pd-card" style="margin-bottom: 24px;">
            <h4 style="font-weight: 700; margin-bottom: 18px; font-size: 1.1rem; color: var(--text-dark); border-bottom: 1px solid var(--border-color); padding-bottom: 12px;" data-i18n="change_password">
                <i class="fa-solid fa-shield-halved" style="color: var(--primary); margin-right: 8px;"></i> {{ __('dashboard.change_password') }}
            </h4>
            <form action="{{ route('password.change') }}" method="POST">
                @csrf
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-bottom: 16px;">
                    <div class="pd-form-group" style="margin-bottom: 0;">
                        <label data-i18n="current_password" style="font-weight: 700; font-size: 0.85rem;">{{ __('dashboard.current_password') }}</label>
                        <input type="password" name="current_password" class="pd-input" data-i18n-placeholder="ph_current_pass" placeholder="{{ __('dashboard.enter_current_password') }}" required>
                    </div>
                    <div class="pd-form-group" style="margin-bottom: 0;">
                        <label data-i18n="new_password" style="font-weight: 700; font-size: 0.85rem;">{{ __('dashboard.new_password') }}</label>
                        <input type="password" name="new_password" class="pd-input" data-i18n-placeholder="ph_new_pass" placeholder="{{ __('dashboard.enter_new_password') }}" required>
                    </div>
                    <div class="pd-form-group" style="margin-bottom: 0;">
                        <label data-i18n="confirm_new_password" style="font-weight: 700; font-size: 0.85rem;">{{ __('dashboard.confirm_new_password') }}</label>
                        <input type="password" name="new_password_confirmation" class="pd-input" data-i18n-placeholder="ph_confirm_pass" placeholder="{{ __('dashboard.confirm_new_password_placeholder') }}" required>
                    </div>
                </div>
                <button type="submit" class="pd-btn pd-btn-primary" style="padding: 10px 24px; font-weight: 800; border-radius: 12px;" data-i18n="update_password">
                    <i class="fa-solid fa-key" style="margin-right: 6px;"></i> {{ __('dashboard.update_password') }}
                </button>
            </form>
        </div>

        {{-- CARD 3: APPEARANCE & REGIONAL --}}
        <div class="pd-card" style="margin-bottom: 24px;">
          <h4 style="font-weight: 700; margin-bottom: 18px; font-size: 1.1rem; color: var(--text-dark); border-bottom: 1px solid var(--border-color); padding-bottom: 12px;" data-i18n="appearance">
            <i class="fa-solid fa-palette" style="color: var(--primary); margin-right: 8px;"></i> {{ __('dashboard.appearance') }} & Preferences
          </h4>
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px;">
              <div class="pd-form-group">
                <label data-i18n="dark_mode" style="font-weight: 700; font-size: 0.85rem;">{{ __('dashboard.dark_mode') }}</label>
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 12px 14px; background: var(--bg-soft); border-radius: 12px; border: 1px solid var(--border-color);">
                  <span data-i18n="enable_dark_theme" style="font-weight: 600; font-size: 0.88rem;">{{ __('dashboard.enable_dark_theme') }}</span>
                  <label class="pd-toggle-wrap">
                    <input type="checkbox" id="provider-dark-toggle" {{ Auth::user()->dark_theme ? 'checked' : '' }}>
                    <span class="pd-toggle-slider"></span>
                  </label>
                </div>
              </div>
              <div class="pd-form-group">
                <label data-i18n="language" style="font-weight: 700; font-size: 0.85rem;">{{ __('dashboard.language') }}</label>
                <select class="pd-select" id="provider-language-select">
                  <option value="en" {{ (Auth::user()->language ?? 'en') === 'en' ? 'selected' : '' }} data-i18n="english">English</option>
                  <option value="ur" {{ (Auth::user()->language ?? 'en') === 'ur' ? 'selected' : '' }} data-i18n="roman_urdu">Roman English</option>
                </select>
              </div>
          </div>
        </div>

        {{-- CARD 4: DANGER ZONE --}}
        <div class="pd-card" style="border: 1px solid #fecaca; background: #fef2f2; border-radius: 20px;">
          <h4 style="font-weight: 800; margin-bottom: 8px; color: #ef4444; font-size: 1.1rem;" data-i18n="delete_account">
            <i class="fa-solid fa-triangle-exclamation" style="margin-right: 8px;"></i> {{ __('dashboard.delete_account') }}
          </h4>
          <p style="color: #7f1d1d; font-size: 0.88rem; margin-bottom: 16px;" data-i18n="delete_account_warning">{{ __('dashboard.delete_account_warning') }}</p>
          <button type="button" class="pd-btn pd-btn-danger" onclick="openDeleteAccountModal()" style="padding: 10px 22px; font-weight: 800; border-radius: 12px; background: #dc2626;" data-i18n="delete_account_confirm">
            <i class="fa-solid fa-trash-can" style="margin-right: 6px;"></i> {{ __('dashboard.delete_account_confirm') }}
          </button>
        </div>
      </div>

      {{-- ═══════════════════════════════════════
           VIEW 8: REVIEWS
      ═══════════════════════════════════════ --}}
      <div id="pd-reviews" class="pd-view">
        <div class="pd-rating-summary">
          <div class="pd-rating-big">
            <h1>{{ number_format($stats['avg_rating'], 1) }}</h1>
            <div class="pd-stars">
              @for($i=1; $i<=5; $i++)
                <i class="fa-{{ $i <= round($stats['avg_rating']) ? 'solid' : 'regular' }} fa-star"></i>
              @endfor
            </div>
            <p style="font-size:0.78rem;color:var(--text-muted);margin-top:4px;">{{ $stats['total_reviews'] }} reviews</p>
          </div>
          <div style="flex:1;">
            @foreach([5,4,3,2,1] as $rating)
            @php
                $count = $stats['rating_breakdown'][$rating] ?? 0;
                $percent = $stats['total_reviews'] > 0 ? round(($count / $stats['total_reviews']) * 100) : 0;
            @endphp
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
              <span style="font-size:0.78rem;font-weight:600;width:12px;">{{ $rating }}</span>
              <i class="fa-solid fa-star" style="color:var(--primary);font-size:0.75rem;"></i>
              <div class="pd-progress-bar" style="flex:1;height:8px;"><div class="pd-progress-fill" data-width="{{ $percent }}" style="width:0%;"></div></div>
              <span style="font-size:0.75rem;color:var(--text-muted);width:50px;">{{ $count }} ({{ $percent }}%)</span>
            </div>
            @endforeach
          </div>
        </div>

        @forelse($reviews as $rv)
        <div class="pd-review-card">
          <div class="pd-review-header">
            <img src="https://ui-avatars.com/api/?name={{ urlencode($rv->customer->name) }}&background=random" class="pd-review-avatar" alt="">
            <div style="flex:1;">
              <p style="margin:0;font-weight:700;font-size:0.9rem;">{{ $rv->customer->name }}</p>
              <p style="margin:0;font-size:0.75rem;color:var(--text-muted);">{{ $rv->created_at->diffForHumans() }}</p>
            </div>
            <div class="pd-stars" style="font-size:0.85rem;">
              @for($i=1; $i<=5; $i++)
                <i class="fa-{{ $i <= $rv->rating ? 'solid' : 'regular' }} fa-star" style="{{ $i > $rv->rating ? 'color:var(--border-color);' : '' }}"></i>
              @endfor
            </div>
          </div>
          <p style="margin:0 0 12px;font-size:0.88rem;color:var(--text-dark);line-height:1.6;">{{ $rv->comment }}</p>
          <button class="pd-btn pd-btn-ghost pd-btn-sm"><i class="fa-solid fa-reply"></i> Reply</button>
        </div>
        @empty
        <div style="text-align: center; padding: 40px; color: var(--text-muted);">
            <i class="fa-solid fa-star-half-stroke" style="font-size: 2rem; margin-bottom: 10px;"></i>
            <p>No reviews received yet.</p>
        </div>
        @endforelse
      </div>

      {{-- ═══════════════════════════════════════
           VIEW 7: CHAT
      ═══════════════════════════════════════ --}}
      {{-- ═══════════════════════════════════════
           VIEW 7: JOB SPOTLIGHT (DETAIL & CHAT)
      ═══════════════════════════════════════ --}}
      <div id="pd-job-detail" class="pd-view {{ $selectedBooking ? 'active' : '' }}">
        @php
          $jobBooking = $selectedBooking ?: ($activeJobDetail ?? null);
        @endphp
        @if($jobBooking)
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3 style="font-weight:700;margin:0;">Job Spotlight #{{ $jobBooking->id }}</h3>
            <span class="pd-status-badge {{ $jobBooking->status }}">{{ str_replace('_', ' ', $jobBooking->status) }}</span>
          </div>

          {{-- Tracking Timeline --}}
          @if($jobBooking->status !== 'rejected')
          <div class="tracking-timeline">
            @php
                $sOrder = ['accepted', 'on_the_way', 'in_progress', 'completed'];
                $cIdx = array_search($jobBooking->status, $sOrder);
                if($cIdx === false) {
                    if($jobBooking->status === 'pending_confirmation') $cIdx = 2;
                    elseif($jobBooking->status === 'completed') $cIdx = 3;
                }
            @endphp
            <div class="tracking-step {{ $cIdx >= 0 ? 'done' : '' }}">
                <div class="step-dot"><i class="fa-solid fa-check"></i></div>
                <span class="step-label">Accepted</span>
            </div>
            <div class="tracking-step {{ $cIdx >= 1 ? 'done' : ($cIdx == 0 ? 'current' : '') }}">
                <div class="step-dot"><i class="fa-solid fa-car-side"></i></div>
                <span class="step-label">On Way</span>
            </div>
            <div class="tracking-step {{ $cIdx >= 2 ? 'done' : ($cIdx == 1 ? 'current' : '') }}">
                <div class="step-dot"><i class="fa-solid fa-tools"></i></div>
                <span class="step-label">Working</span>
            </div>
            <div class="tracking-step {{ $cIdx >= 3 ? 'done' : ($cIdx == 2 ? 'current' : '') }}">
                <div class="step-dot"><i class="fa-solid fa-flag-checkered"></i></div>
                <span class="step-label">Done</span>
            </div>
          </div>
          @endif

          <div style="display:grid; grid-template-columns: 1fr 380px; gap:20px;">
            {{-- Left: Job Info --}}
            <div class="pd-card" style="margin:0;">
              <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:25px;">
                <div style="background:#f8fafc; padding:12px; border-radius:10px; border:1px solid rgba(0,0,0,0.03);">
                  <p style="font-size:0.7rem; color:var(--text-muted); text-transform:uppercase; margin:0 0 4px;">Customer</p>
                  <p style="font-weight:700; margin:0;">{{ $jobBooking->customer->name }}</p>
                </div>
                <div style="background:#f8fafc; padding:12px; border-radius:10px; border:1px solid rgba(0,0,0,0.03);">
                  <p style="font-size:0.7rem; color:var(--text-muted); text-transform:uppercase; margin:0 0 4px;">Service</p>
                  <p style="font-weight:700; margin:0;">{{ $jobBooking->service->title }}</p>
                </div>
                <div style="background:#f8fafc; padding:12px; border-radius:10px; border:1px solid rgba(0,0,0,0.03);">
                  <p style="font-size:0.7rem; color:var(--text-muted); text-transform:uppercase; margin:0 0 4px;">Scheduled At</p>
                  <p style="font-weight:700; margin:0;">{{ \Carbon\Carbon::parse($jobBooking->booking_date)->format('M d, Y') }} at {{ $jobBooking->booking_time }}</p>
                </div>
                <div style="background:#f8fafc; padding:12px; border-radius:10px; border:1px solid rgba(0,0,0,0.03);">
                  <p style="font-size:0.7rem; color:var(--text-muted); text-transform:uppercase; margin:0 0 4px;">Payout Price</p>
                  <p style="font-weight:700; margin:0; color:#10b981;">Rs. {{ number_format($jobBooking->total_price) }} @if($jobBooking->offered_price) (Offered) @endif</p>
                </div>
                <div style="background:#f8fafc; padding:12px; border-radius:10px; border:1px solid rgba(0,0,0,0.03);">
                  <p style="font-size:0.7rem; color:var(--text-muted); text-transform:uppercase; margin:0 0 4px;">Location</p>
                  <p style="font-weight:700; margin:0;">{{ $jobBooking->area ?? 'N/A' }}, {{ $jobBooking->city ?? 'N/A' }}</p>
                </div>
                <div style="background:#f8fafc; padding:12px; border-radius:10px; border:1px solid rgba(0,0,0,0.03);">
                  <p style="font-size:0.7rem; color:var(--text-muted); text-transform:uppercase; margin:0 0 4px;">Payment Method</p>
                  <p style="font-weight:700; margin:0; text-transform:capitalize;">{{ $jobBooking->payment_method }} ({{ $jobBooking->payment_status }})</p>
                </div>
                <div style="background:#f8fafc; padding:12px; border-radius:10px; border:1px solid rgba(0,0,0,0.03); grid-column: span 2;">
                  <p style="font-size:0.7rem; color:var(--text-muted); text-transform:uppercase; margin:0 0 4px;">Customer Contact Details</p>
                  <p style="font-weight:700; margin:0;">
                    <i class="fa-solid fa-phone" style="color:var(--primary); margin-right:5px;"></i> {{ $jobBooking->customer->phone ?? 'N/A' }} 
                    &nbsp;&bull;&nbsp; 
                    <i class="fa-solid fa-envelope" style="color:var(--primary); margin-right:5px;"></i> {{ $jobBooking->customer->email ?? 'N/A' }}
                  </p>
                </div>
              </div>

              <div style="margin-bottom:20px;">
                <h5 style="font-size:0.85rem; font-weight:700; margin-bottom:8px;">Customer Address</h5>
                <p style="font-size:0.88rem; color:var(--text-dark); background:var(--bg-soft); padding:12px; border-radius:10px; border-left:3px solid var(--primary);">
                  {{ $jobBooking->address }}
                </p>
              </div>

              @if(!empty($jobBooking->estimator_details))
                  @php $estDetail = is_string($jobBooking->estimator_details) ? json_decode($jobBooking->estimator_details, true) : $jobBooking->estimator_details; @endphp
                  @if(is_array($estDetail))
                      <div style="background: #0f172a; color: #ffffff; padding: 16px; border-radius: 16px; margin-bottom: 20px; border: 1px solid #1e293b;">
                          <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #334155; padding-bottom: 10px; margin-bottom: 12px; flex-wrap: wrap; gap: 8px;">
                              <span style="font-size: 0.8rem; font-weight: 800; color: #ec4899; text-transform: uppercase;">
                                  <i class="fa-solid fa-calculator" style="margin-right: 6px;"></i> {{ $estDetail['service_category'] ?? 'Service' }} Estimator Requirements
                              </span>
                              <span style="font-size: 0.85rem; font-weight: 800; color: #fbbf24;">
                                  Budget Range: {{ $estDetail['estimated_cost_range'] ?? ('Rs ' . number_format($estDetail['estimated_cost_min'] ?? 0) . ' - Rs ' . number_format($estDetail['estimated_cost_max'] ?? 0)) }}
                              </span>
                          </div>
                          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 10px; font-size: 0.82rem;">
                              @if(!empty($estDetail['cleaning_type'])) <div><span style="color: #94a3b8;">Cleaning Type:</span> <strong style="color: #ffffff;">{{ $estDetail['cleaning_type'] }}</strong></div> @endif
                              @if(!empty($estDetail['painting_service_type'])) <div><span style="color: #94a3b8;">Painting Type:</span> <strong style="color: #ffffff;">{{ $estDetail['painting_service_type'] }}</strong></div> @endif
                              @if(!empty($estDetail['carpenter_service_type'])) <div><span style="color: #94a3b8;">Carpenter Service:</span> <strong style="color: #ffffff;">{{ $estDetail['carpenter_service_type'] }}</strong></div> @endif
                              @if(!empty($estDetail['plumber_problem_type'])) <div><span style="color: #94a3b8;">Problem Type:</span> <strong style="color: #ffffff;">{{ $estDetail['plumber_problem_type'] }}</strong></div> @endif
                              @if(!empty($estDetail['electrician_service_type'])) <div><span style="color: #94a3b8;">Electrical Service:</span> <strong style="color: #ffffff;">{{ $estDetail['electrician_service_type'] }}</strong></div> @endif
                              @if(!empty($estDetail['moving_type'])) <div><span style="color: #94a3b8;">Moving Type:</span> <strong style="color: #ffffff;">{{ $estDetail['moving_type'] }}</strong></div> @endif
                              @if(!empty($estDetail['work_requirement'])) <div><span style="color: #94a3b8;">Work Requirement:</span> <strong style="color: #ffffff;">{{ $estDetail['work_requirement'] }}</strong></div> @endif
                              @if(!empty($estDetail['work_type'])) <div><span style="color: #94a3b8;">Work Type:</span> <strong style="color: #ffffff;">{{ $estDetail['work_type'] }}</strong></div> @endif
                              @if(!empty($estDetail['property_type'])) <div><span style="color: #94a3b8;">Property Type:</span> <strong style="color: #ffffff;">{{ $estDetail['property_type'] }}</strong></div> @endif
                              @if(!empty($estDetail['num_items'])) <div><span style="color: #94a3b8;">Number of Items:</span> <strong style="color: #ffffff;">{{ $estDetail['num_items'] }}</strong></div> @endif
                              @if(!empty($estDetail['size_of_work_area'])) <div><span style="color: #94a3b8;">Work Area Size:</span> <strong style="color: #ffffff;">{{ $estDetail['size_of_work_area'] }}</strong></div> @endif
                              @if(!empty($estDetail['material_type'])) <div><span style="color: #94a3b8;">Material Type:</span> <strong style="color: #ffffff;">{{ $estDetail['material_type'] }}</strong></div> @endif
                              @if(!empty($estDetail['work_condition'])) <div><span style="color: #94a3b8;">Work Condition:</span> <strong style="color: #ffffff;">{{ $estDetail['work_condition'] }}</strong></div> @endif
                              @if(!empty($estDetail['problem_location'])) <div><span style="color: #94a3b8;">Problem Location:</span> <strong style="color: #ffffff;">{{ $estDetail['problem_location'] }}</strong></div> @endif
                              @if(!empty($estDetail['num_fixtures'])) <div><span style="color: #94a3b8;">Fixtures Count:</span> <strong style="color: #ffffff;">{{ $estDetail['num_fixtures'] }}</strong></div> @endif
                              @if(!empty($estDetail['num_points'])) <div><span style="color: #94a3b8;">Electrical Points:</span> <strong style="color: #ffffff;">{{ $estDetail['num_points'] }}</strong></div> @endif
                              @if(!empty($estDetail['moving_to'])) <div><span style="color: #94a3b8;">Moving To:</span> <strong style="color: #ffffff;">{{ $estDetail['moving_to'] }}</strong></div> @endif
                              @if(!empty($estDetail['num_rooms_or_items'])) <div><span style="color: #94a3b8;">Rooms / Items:</span> <strong style="color: #ffffff;">{{ $estDetail['num_rooms_or_items'] }}</strong></div> @endif
                              @if(!empty($estDetail['packing_requirement'])) <div><span style="color: #94a3b8;">Packing Required:</span> <strong style="color: #ffffff;">{{ $estDetail['packing_requirement'] }}</strong></div> @endif
                              @if(!empty($estDetail['floor_number'])) <div><span style="color: #94a3b8;">Floor Number:</span> <strong style="color: #ffffff;">{{ $estDetail['floor_number'] }}</strong></div> @endif
                              @if(!empty($estDetail['lift_available'])) <div><span style="color: #94a3b8;">Lift Available:</span> <strong style="color: #ffffff;">{{ $estDetail['lift_available'] }}</strong></div> @endif
                              @if(!empty($estDetail['additional_services'])) <div><span style="color: #94a3b8;">Additional Work:</span> <strong style="color: #ffffff;">{{ is_array($estDetail['additional_services']) ? implode(', ', $estDetail['additional_services']) : $estDetail['additional_services'] }}</strong></div> @endif
                              @if(!empty($estDetail['additional_requirements'])) <div><span style="color: #94a3b8;">Additional Work:</span> <strong style="color: #ffffff;">{{ is_array($estDetail['additional_requirements']) ? implode(', ', $estDetail['additional_requirements']) : $estDetail['additional_requirements'] }}</strong></div> @endif
                              @if(!empty($estDetail['urgency_level'])) <div><span style="color: #94a3b8;">Urgency:</span> <strong style="color: #ffffff;">{{ $estDetail['urgency_level'] }}</strong></div> @endif
                              @if(!empty($estDetail['estimated_duration'])) <div><span style="color: #94a3b8;">Est. Duration:</span> <strong style="color: #ec4899;">{{ $estDetail['estimated_duration'] }}</strong></div> @endif
                          </div>
                      </div>
                  @endif
              @endif

              <div style="margin-bottom:20px;">
                <h5 style="font-size:0.85rem; font-weight:700; margin-bottom:8px;">Instructions</h5>
                <p style="font-size:0.88rem; color:var(--text-dark);">{{ $jobBooking->message ?: 'No extra instructions.' }}</p>
              </div>

              @if($jobBooking->image)
              <div>
                <h5 style="font-size:0.85rem; font-weight:700; margin-bottom:8px;">Issue Photo</h5>
                <img src="{{ asset($jobBooking->image) }}" style="width:100%; max-height:220px; object-fit:contain; border-radius:12px; background:#f1f5f9;">
              </div>
              @endif

              <div style="margin-top:25px;">
                  @if($jobBooking->status === 'accepted')
                      <form action="{{ route('bookings.update-status', $jobBooking->id) }}" method="POST">
                          @csrf
                          <input type="hidden" name="status" value="on_the_way">
                          <button class="pd-btn pd-btn-primary pd-btn-full"><i class="fa-solid fa-car-side"></i> Mark as "On My Way"</button>
                      </form>
                  @elseif($jobBooking->status === 'on_the_way')
                      <form action="{{ route('bookings.update-status', $jobBooking->id) }}" method="POST">
                          @csrf
                          <input type="hidden" name="status" value="in_progress">
                          <button class="pd-btn pd-btn-primary pd-btn-full" style="background:#f59e0b;"><i class="fa-solid fa-play"></i> Arrived & Start Work</button>
                      </form>
                  @elseif($jobBooking->status === 'in_progress' || $jobBooking->status === 'accepted' || $jobBooking->status === 'pending_confirmation' || $jobBooking->status === 'pending_payment')
                      <button type="button" onclick="showCashConfirmModal({{ $jobBooking->id }}, {{ json_encode($jobBooking->payment_method) }})" class="pd-btn pd-btn-full" style="background:#22c55e; color:white; border:none;"><i class="fa-solid fa-flag-checkered"></i> Mark as Completed</button>
                  @endif
              </div>
            </div>

            {{-- Right: Chat --}}
            <div class="pd-chat-main" style="height:550px; border:1px solid var(--border-color); border-radius:20px; overflow:hidden;">
              <div class="pd-chat-header" style="background:var(--bg-card);">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($jobBooking->customer->name) }}&background=16a34a&color=fff" style="width:35px;height:35px;border-radius:10px;">
                <div style="margin-left:10px;"><h4 style="margin:0;font-size:0.9rem;">{{ $jobBooking->customer->name }}</h4><p style="margin:0;font-size:0.7rem;color:#16a34a;">Customer</p></div>
              </div>
              <div class="pd-messages" id="pd-messages" style="flex:1; padding:15px; background:var(--bg-soft); overflow-y:auto; display:flex; flex-direction:column; gap:10px;">
                @forelse($jobBooking->messages as $msg)
                  <div class="pd-msg {{ $msg->sender_id === Auth::id() ? 'provider-msg' : 'user-msg' }}" style="padding:10px 14px; border-radius:12px; font-size:0.85rem; max-width:85%; {{ $msg->sender_id === Auth::id() ? 'align-self:flex-end; background:var(--primary); color:white;' : 'align-self:flex-start; background:var(--bg-soft); color:var(--text-dark); border:1px solid var(--border-color);' }}">
                    {{ $msg->message }}
                    <div style="font-size:0.6rem; opacity:0.7; margin-top:3px; text-align:right;">{{ $msg->created_at->format('H:i') }}</div>
                  </div>
                @empty
                  <p style="text-align:center; color:var(--text-muted); font-size:0.8rem; margin-top:20px;">No messages yet.</p>
                @endforelse
              </div>
              <div class="pd-chat-input-bar" style="background:white;">
                <input type="hidden" id="pd-current-booking-id" value="{{ $jobBooking->id }}">
                <input type="text" class="pd-chat-input" id="pd-chat-input-dynamic" placeholder="Type..." style="font-size:0.85rem;">
                <button class="pd-btn pd-btn-primary pd-btn-sm" onclick="pdSendMessageDynamic()"><i class="fa-solid fa-paper-plane"></i></button>
              </div>
            </div>
          </div>
        @else
          <div style="text-align:center; padding:100px 20px; background:white; border-radius:20px; border:2px dashed #e2e8f0;">
            <i class="fa-solid fa-comments" style="font-size:3rem; color:#cbd5e1; margin-bottom:20px;"></i>
            <h4 style="color:#475569;">Select a message or job to view details</h4>
            <p style="color:#94a3b8;">Go to "Requests" and click "Full Details" to start chatting.</p>
            <button class="pd-nav-trigger pd-btn pd-btn-primary" data-target="pd-requests" style="margin-top:20px;">Go to Requests</button>
          </div>
        @endif
      </div>

      {{-- ═══════════════════════════════════════
           VIEW 8: SERVICE REQUEST CENTER
      ═══════════════════════════════════════ --}}
      {{-- ═══════════════════════════════════════
           VIEW 8: MY SERVICES & CATEGORY REQUEST CENTER
      ═══════════════════════════════════════ --}}
      <div id="pd-services" class="pd-view">
        {{-- SECTION 1: MY SERVICE OFFERINGS LIST --}}
        <div class="pd-section-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px; margin-bottom:24px;">
          <div>
            <h2 style="font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 1.5rem; margin: 0; color: var(--text-dark);">
              <i class="fa-solid fa-briefcase" style="color: var(--primary); margin-right: 10px;"></i> My Services & Offerings
            </h2>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 4px;">
              Add and manage specific services you offer (with titles, prices & descriptions). These will be visible on your public profile for customers to book!
            </p>
          </div>
          <button class="pd-btn pd-btn-primary" onclick="openAddServiceModal()" style="border-radius:12px; padding:12px 20px; font-weight:700;">
            <i class="fa-solid fa-plus-circle" style="margin-right:8px;"></i> Add New Service
          </button>
        </div>

        <div class="pd-card" style="margin-bottom:32px;">
          @if($services->isEmpty())
            <div style="text-align:center; padding:45px 20px; background:#f8fafc; border-radius:16px; border:2px dashed #cbd5e1;">
              <div style="width:64px; height:64px; background:#fef3c7; color:#d97706; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 16px; font-size:1.8rem;">
                <i class="fa-solid fa-tools"></i>
              </div>
              <h4 style="font-weight:700; color:#1e293b; margin-bottom:8px; font-size:1.1rem;">No Services Added Yet</h4>
              <p style="color:#64748b; font-size:0.9rem; max-width:480px; margin:0 auto 20px; line-height:1.5;">
                Aap ne abhi tak koi specific service add nahi ki. Apni category ki services (jaise DB Box Repair, Wiring Check, Water Leakage Fix) add karein taakay customers aapki profile par unhe dekh kar book kar sakein!
              </p>
              <button class="pd-btn pd-btn-primary" onclick="openAddServiceModal()" style="border-radius:10px; padding:12px 24px; font-weight:700;">
                <i class="fa-solid fa-plus-circle" style="margin-right:6px;"></i> Add Your First Service Now
              </button>
            </div>
          @else
            <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap:20px;">
              @foreach($services as $s)
                <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:20px; display:flex; flex-direction:column; justify-content:space-between; box-shadow:0 4px 12px rgba(0,0,0,0.03); transition:all 0.2s;" onmouseover="this.style.borderColor='var(--primary)';" onmouseout="this.style.borderColor='#e2e8f0';">
                  <div>
                    @if($s->image)
                      <img src="{{ asset($s->image) }}" alt="{{ $s->title }}" style="width:100%; height:140px; object-fit:cover; border-radius:12px; margin-bottom:12px; border:1px solid #f1f5f9;">
                    @endif
                    <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:8px; gap:8px;">
                      <h4 style="font-weight:800; font-size:1.05rem; color:#0f172a; margin:0;">{{ $s->title }}</h4>
                      <span style="background:#fef3c7; color:#92400e; font-size:0.75rem; font-weight:800; padding:4px 10px; border-radius:50px; white-space:nowrap;">
                        Rs. {{ number_format($s->price) }} {{ ucfirst($s->price_type ?? 'fixed') }}
                      </span>
                    </div>
                    @if($s->category)
                      <span style="display:inline-block; background:#f1f5f9; color:#475569; font-size:0.7rem; font-weight:700; text-transform:uppercase; padding:3px 8px; border-radius:6px; margin-bottom:10px;">
                        <i class="fa-solid fa-tag" style="margin-right:4px; font-size:0.65rem;"></i> {{ $s->category->name }}
                      </span>
                    @endif
                    <p style="color:#64748b; font-size:0.85rem; line-height:1.5; margin-bottom:16px; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                      {{ $s->description }}
                    </p>
                  </div>
                  <div style="display:flex; gap:10px; border-top:1px solid #f1f5f9; padding-top:14px; margin-top:auto;">
                    <button type="button" onclick='openEditServiceModal(@json($s))' class="pd-btn" style="flex:1; background:#f8fafc; color:#334155; border:1px solid #cbd5e1; border-radius:8px; padding:8px; font-size:0.82rem; font-weight:700;">
                      <i class="fa-solid fa-pen-to-square"></i> Edit
                    </button>
                    <button type="button" onclick="deleteService({{ $s->id }})" class="pd-btn" style="background:#fef2f2; color:#dc2626; border:1px solid #fca5a5; border-radius:8px; padding:8px 14px; font-size:0.82rem; font-weight:700;">
                      <i class="fa-solid fa-trash-can"></i>
                    </button>
                  </div>
                </div>
              @endforeach
            </div>
          @endif
        </div>

        {{-- SECTION 2: SERVICE CATEGORY REQUEST CENTER --}}
        <div class="pd-section-title" style="margin-bottom:20px; font-size:1.2rem; font-weight:700; color:var(--primary-dark);">
          <i class="fa-solid fa-file-circle-plus" style="color: var(--primary); margin-right:8px;"></i> Category Request Center
        </div>
        
        <div class="pd-card" style="margin-bottom:24px;">
          <h4 style="font-weight:700; margin-bottom:16px; color:var(--primary-dark);"><i class="fa-solid fa-plus" style="color: var(--primary); margin-right:8px;"></i> Request New Service Category</h4>
          
          <form id="service-request-form">
            @csrf
            <div class="pd-grid-2">
              <div class="pd-form-group">
                <label>Current Service Categories</label>
                <div style="display:flex; flex-wrap:wrap; gap:6px; padding:8px 12px; background:#f8fafc; border-radius:8px; min-height:42px; align-items:center;">
                  @php
                    $cats = $profile->service_category;
                    if (is_string($cats)) $cats = [$cats];
                    if (!is_array($cats) || empty($cats)) $cats = [];
                  @endphp
                  @forelse($cats as $cat)
                    <span style="background:var(--primary); color:#fff; padding:4px 10px; border-radius:20px; font-size:0.78rem; font-weight:600;">{{ $cat }}</span>
                  @empty
                    <span style="color: var(--text-muted); font-style: italic;">Not Set</span>
                  @endforelse
                </div>
              </div>
              <div class="pd-form-group">
                <label>Requested Service Category</label>
                <select name="requested_category" class="pd-select" required>
                  <option value="">Select Category</option>
                  <option value="Electrician">Electrician</option>
                  <option value="Plumber">Plumber</option>
                  <option value="Carpenter">Carpenter</option>
                  <option value="Painter">Painter</option>
                  <option value="AC Technician">AC Technician</option>
                  <option value="Home Cleaning">Home Cleaning</option>
                  <option value="Movers & Packers">Movers & Packers</option>
                </select>
              </div>
            </div>
            
            <div class="pd-form-group">
              <label>Request Type</label>
              <div style="display:flex;gap:16px; margin-top:8px;">
                <label style="display:flex;align-items:center; gap:8px; cursor:pointer;">
                  <input type="radio" name="request_type" value="add_new" checked> Add New Category
                </label>
                <label style="display:flex;align-items:center; gap:8px; cursor:pointer;">
                  <input type="radio" name="request_type" value="change_existing"> Change Category
                </label>
              </div>
            </div>
            
            <div class="pd-form-group">
              <label>Reason for Request</label>
              <textarea name="reason" class="pd-textarea" placeholder="Explain why you are requesting this service category change/addition" required></textarea>
            </div>
            
            <div class="pd-form-group">
              <label>Additional Notes (Optional)</label>
              <textarea name="notes" class="pd-textarea" placeholder="Any other details we should know"></textarea>
            </div>
            
            <div style="text-align:right;">
              <button type="submit" class="pd-btn pd-btn-primary"><i class="fa-solid fa-paper-plane"></i> Submit Category Request</button>
            </div>
          </form>
        </div>

        {{-- Display Existing Requests --}}
        <div class="pd-card">
          <h4 style="font-weight:700; margin-bottom:16px; color:var(--primary-dark);"><i class="fa-solid fa-history" style="color: var(--primary); margin-right:8px;"></i> Request History</h4>
          
          @if($serviceRequests->isEmpty())
            <div style="text-align:center; padding:40px 20px; background:#f8fafc; border-radius:12px;">
              <i class="fa-solid fa-inbox" style="font-size: 3rem; color:#cbd5e1; margin-bottom:15px;"></i>
              <h4 style="color:#475569; margin-bottom:8px;">No Requests Yet</h4>
              <p style="color:#94a3b8;">Once you submit a request, you can track its status here.</p>
            </div>
          @else
            <div style="display:flex; flex-direction:column; gap:12px;">
              @foreach($serviceRequests as $req)
                <div style="background:#f8fafc; border-radius:12px; padding:16px;">
                  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap;">
                    <div>
                      <strong style="font-size:0.95rem; color:var(--text-dark);">{{ ucwords(str_replace('_', ' ', $req->request_type)) }}: {{ $req->requested_category }}</strong>
                      <div style="font-size:0.8rem; color:var(--text-muted); margin-top:4px;">
                        <span>Status: </span>
                        @if($req->status == 'pending')
                          <span style="color:#f59e0b;"><i class="fa-solid fa-clock"></i> Pending</span>
                        @elseif($req->status == 'approved')
                          <span style="color:#10b981;"><i class="fa-solid fa-check-circle"></i> Approved</span>
                        @else
                          <span style="color:#ef4444;"><i class="fa-solid fa-times-circle"></i> Rejected</span>
                        @endif
                      </div>
                    </div>
                    <div style="text-align:right; font-size:0.8rem; color:var(--text-muted);">
                      <div>Submitted: {{ $req->created_at->format('M d, Y') }}</div>
                    </div>
                  </div>
                  <div style="margin-top:8px; font-size:0.85rem; color:var(--text-muted);">
                    Reason: {{ $req->reason }}
                  </div>
                  @if($req->admin_note)
                    <div style="margin-top:8px; font-size:0.8rem; background:#e6fffa; padding:8px 12px; border-radius:8px; color:#134e4a;">
                      <i class="fa-solid fa-comment-dots"></i> Admin Note: {{ $req->admin_note }}
                    </div>
                  @endif
                </div>
              @endforeach
            </div>
          @endif
        </div>
      </div>


      {{-- ═══════════════════════════════════════
           VIEW 10: MY PROFILE
      ═══════════════════════════════════════ --}}
      @php
        $provider = Auth::user()->serviceProvider;
      @endphp
      <div id="pd-profile" class="pd-view">
        <div class="pd-section-title">My Profile</div>
        
        {{-- Profile Header --}}
        <div class="pd-card" style="margin-bottom: 24px; padding: 24px; background: linear-gradient(135deg, #fef3c7 0%, #fffbeb 100%); border: none;">
          <div style="display: flex; align-items: center; gap: 24px; flex-wrap: wrap;">
            <div style="position: relative; width: 150px; height: 150px; border-radius: 50%; overflow: hidden; border: 4px solid var(--primary); background: #f1f5f9; box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3);">
                @if(Auth::user()->profile_image)
                  <img src="{{ asset(Auth::user()->profile_image) }}" style="width: 100%; height: 100%; object-fit: cover;" id="provider-preview-img">
                @else
                  <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Provider') }}&background=D4A017&color=fff" style="width: 100%; height: 100%; object-fit: cover;" id="provider-preview-img">
                @endif
            </div>
            <div style="flex:1;">
              <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                <h2 style="margin: 0; font-size: 1.8rem; font-weight: 800; color: #1f2937;">{{ Auth::user()->name }}</h2>
                <span class="provider-online-badge" style="background: {{ ($provider->is_online ?? true) ? '#10b981' : '#64748b' }}; color: white; padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight:700;">
                  <i class="fa-solid fa-circle" style="font-size: 0.55rem; margin-right: 4px;"></i> {{ ($provider->is_online ?? true) ? 'Online' : 'Offline' }}
                </span>
                @if($provider->is_verified ?? false)
                  <span style="background: var(--primary); color: white; padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight:700;"><i class="fa-solid fa-check-circle"></i> Verified</span>
                @endif
              </div>
              <p style="margin: 0 0 8px 0; color: var(--text-muted); font-size: 0.95rem;">
                <i class="fa-solid fa-screwdriver-wrench"></i>
                @php
                  $cats = $provider->service_category;
                  if (is_string($cats)) $cats = [$cats];
                  if (!is_array($cats) || empty($cats)) $cats = [];
                @endphp
                {{ !empty($cats) ? implode(' • ', $cats) : 'Not Set' }}
              </p>
              <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                <div style="display: flex; align-items: center; gap: 6px; color: #f59e0b;">
                  <i class="fa-solid fa-star"></i>
                  <strong style="font-size: 1.1rem;">{{ $stats['avg_rating'] }} <span style="font-size: 0.8rem; color: var(--text-muted);">({{ $stats['total_reviews'] }})</span>
                </div>
                <div style="color: var(--text-dark); font-weight:700;">
                  <i class="fa-solid fa-briefcase"></i> {{ $bookings->where('status', 'completed')->count() }} Jobs Completed
                </div>
                <div style="color: var(--text-muted);">
                  <i class="fa-solid fa-calendar-check"></i> Member since {{ Auth::user()->created_at->format('M Y') }}
                </div>
              </div>
            </div>
          </div>
        </div>

        {{-- Editable & Readonly --}}
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="provider-profile-form">
          @csrf
          
          <div class="pd-grid-2" style="margin-bottom:24px;">
            <div class="pd-card">
              <h4 style="font-weight: 700; margin-bottom: 20px; color: var(--primary-dark);"><i class="fa-solid fa-user-gear" style="color: var(--primary); margin-right:8px;"></i> Edit Personal Details</h4>
              
              <div class="pd-form-group">
                <label>Full Name</label>
                <input type="text" name="name" class="pd-input" value="{{ Auth::user()->name }}" required>
              </div>

              <div class="pd-form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" class="pd-input" value="{{ Auth::user()->phone }}" placeholder="03XXXXXXXXX" required>
              </div>

              <div class="pd-form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="pd-input" value="{{ Auth::user()->email }}" required>
              </div>

              <div style="margin-top:12px;">
                <input type="file" id="provider-file-input" name="profile_image" accept="image/*" style="display: none;">
                <button type="button" class="pd-btn pd-btn-outline" style="padding:8px 16px;" onclick="document.getElementById('provider-file-input').click()">
                  <i class="fa-solid fa-camera"></i> Change Profile Photo
                </button>
                <p style="margin:6px 0 0 0; font-size:0.78rem; color: var(--text-muted);">JPG, JPEG or PNG. Max size 2MB</p>
              </div>
            </div>

            <div class="pd-card">
              <h4 style="font-weight: 700; margin-bottom: 20px; color: var(--primary-dark);"><i class="fa-solid fa-id-card" style="color: var(--primary); margin-right:8px;"></i> Profile Details (Read-only)</h4>
              
              <div class="pd-form-group">
                <label>Service Categories</label>
                <div style="display:flex; flex-wrap:wrap; gap:6px; padding:8px 12px; background:#f8fafc; border-radius:8px; min-height:42px; align-items:center;">
                  @php
                    $cats = $provider->service_category;
                    if (is_string($cats)) $cats = [$cats];
                    if (!is_array($cats) || empty($cats)) $cats = [];
                  @endphp
                  @forelse($cats as $cat)
                    <span style="background:var(--primary); color:#fff; padding:4px 10px; border-radius:20px; font-size:0.78rem; font-weight:600;">{{ $cat }}</span>
                  @empty
                    <span style="color: var(--text-muted); font-style: italic;">Not Set</span>
                  @endforelse
                </div>
              </div>

              <div class="pd-form-group">
                <label>City</label>
                <input type="text" class="pd-input" value="{{ Auth::user()->city ?? 'Not Set' }}" readonly style="background: #f8fafc; opacity:0.8;">
              </div>

              <div class="pd-form-group">
                <label>Area / Locality</label>
                <input type="text" class="pd-input" value="{{ Auth::user()->area ?? 'Not Set' }}" readonly style="background: #f8fafc; opacity:0.8;">
              </div>

              <div class="pd-form-group">
                <label>Complete Address</label>
                <textarea class="pd-textarea" readonly style="background: #f8fafc; opacity:0.8; min-height:60px;">{{ Auth::user()->address ?? 'Not Set' }}</textarea>
              </div>

              <div class="pd-form-group">
                <label>Registration Date</label>
                <input type="text" class="pd-input" value="{{ Auth::user()->created_at->format('M d, Y') }}" readonly style="background: #f8fafc; opacity:0.8;">
              </div>

              <div class="pd-form-group">
                <label>Provider ID</label>
                <input type="text" class="pd-input" value="{{ Auth::user()->id }}" readonly style="background: #f8fafc; opacity:0.8;">
              </div>

            </div>
          </div>

          <div style="text-align: right; margin-bottom:24px;">
            <button type="submit" class="pd-btn pd-btn-primary" style="padding:12px 30px;"><i class="fa-solid fa-circle-check"></i> Save Changes</button>
          </div>
        </form>

        {{-- Availability Management --}}
        <div class="pd-section-title">Availability Management</div>
        <form id="availability-form">
            <div class="pd-grid-2">
              <div>
                <div class="pd-card">
                  <h4 style="font-weight:700; margin-bottom:20px; color:var(--primary-dark);"><i class="fa-solid fa-circle-check" style="color:var(--primary); margin-right:8px;"></i> Current Availability</h4>
                  
                  <div class="pd-avail-row" style="padding: 16px 0; border-bottom:1px solid var(--border-color);">
                    <div class="pd-avail-info">
                      <h5 style="margin-bottom:0;">Availability Status</h5>
                    </div>
                    <select name="availability_status" class="pd-select" style="flex:1; max-width:200px;">
                      <option value="available" {{ ($profile->availability['status'] ?? 'available') === 'available' ? 'selected' : '' }}>🟢 Available for Jobs</option>
                      <option value="busy" {{ ($profile->availability['status'] ?? 'available') === 'busy' ? 'selected' : '' }}>🟡 Busy</option>
                      <option value="offline" {{ ($profile->availability['status'] ?? 'available') === 'offline' ? 'selected' : '' }}>⚫ Offline</option>
                    </select>
                  </div>

                  <div class="pd-avail-row" style="padding: 16px 0;">
                    <div class="pd-avail-info">
                      <h5 style="margin-bottom:0;"><i class="fa-solid fa-umbrella-beach" style="color:#9333ea; margin-right:6px;"></i> Vacation Mode</h5>
                      <p style="font-size:0.8rem; color:var(--text-muted); margin:0;">Pause all new bookings</p>
                    </div>
                    <label class="pd-toggle-wrap">
                      <input type="checkbox" name="vacation_mode" id="vacation-toggle" {{ ($profile->availability['status'] ?? 'available') === 'vacation' ? 'checked' : '' }}>
                      <span class="pd-toggle-slider"></span>
                    </label>
                  </div>
                </div>
              </div>

              <div class="pd-card">
                <h4 style="font-weight:700;margin-bottom:20px; color:var(--primary-dark);"><i class="fa-regular fa-clock" style="color:var(--primary); margin-right:8px;"></i> Working Hours</h4>
                @php
                  $savedHours = $profile->availability['working_hours'] ?? [];
                @endphp
                @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
                  <span style="width:90px;font-size:0.82rem;font-weight:600;color:var(--text-dark);">{{ $day }}</span>
                  <select name="working_hours[{{ $day }}][start]" class="pd-select" style="flex:1;padding:8px 12px;font-size:0.8rem;">
                    <option value="day_off" {{ ($savedHours[$day]['start'] ?? '') === 'day_off' || (in_array($day,['Saturday','Sunday']) && !isset($savedHours[$day]['start'])) ? 'selected' : '' }}>Day Off</option>
                    <option value="8:00 AM" {{ ($savedHours[$day]['start'] ?? '') === '8:00 AM' ? 'selected' : '' }}>8:00 AM</option>
                    <option value="9:00 AM" {{ ($savedHours[$day]['start'] ?? '') === '9:00 AM' || (!in_array($day,['Saturday','Sunday']) && !isset($savedHours[$day]['start'])) ? 'selected' : '' }}>9:00 AM</option>
                    <option value="10:00 AM" {{ ($savedHours[$day]['start'] ?? '') === '10:00 AM' ? 'selected' : '' }}>10:00 AM</option>
                  </select>
                  <select name="working_hours[{{ $day }}][end]" class="pd-select" style="flex:1;padding:8px 12px;font-size:0.8rem;">
                    <option value="6:00 PM" {{ ($savedHours[$day]['end'] ?? '') === '6:00 PM' || (!in_array($day,['Saturday','Sunday']) && !isset($savedHours[$day]['end'])) ? 'selected' : '' }}>6:00 PM</option>
                    <option value="7:00 PM" {{ ($savedHours[$day]['end'] ?? '') === '7:00 PM' ? 'selected' : '' }}>7:00 PM</option>
                    <option value="8:00 PM" {{ ($savedHours[$day]['end'] ?? '') === '8:00 PM' ? 'selected' : '' }}>8:00 PM</option>
                  </select>
                </div>
                @endforeach
                <button type="submit" class="pd-btn pd-btn-primary pd-btn-full" style="margin-top:8px;"><i class="fa-solid fa-save"></i> Save Schedule</button>
              </div>
            </div>
        </form>

      </div>

      <script>
/* ═══ SIDEBAR MOBILE TOGGLE ═══ */
function togglePdSidebar(forceState) {
    var sidebar = document.getElementById('pd-sidebar');
    var backdrop = document.getElementById('pd-sidebar-backdrop');
    var overlay = document.getElementById('pd-overlay');
    if (!sidebar) return;
    var isOpen = sidebar.classList.contains('open');
    var shouldOpen = (typeof forceState === 'boolean') ? forceState : !isOpen;
    if (shouldOpen) {
        sidebar.classList.add('open');
        if (backdrop) backdrop.classList.add('active');
        if (overlay) overlay.classList.add('active');
    } else {
        sidebar.classList.remove('open');
        if (backdrop) backdrop.classList.remove('active');
        if (overlay) overlay.classList.remove('active');
    }
}
document.addEventListener('click', function(e) {
    var backdrop = document.getElementById('pd-sidebar-backdrop');
    var overlay = document.getElementById('pd-overlay');
    if ((backdrop && e.target === backdrop) || (overlay && e.target === overlay)) {
        togglePdSidebar(false);
    }
});
window.addEventListener('resize', function() {
    if (window.innerWidth > 991) {
        var sidebar = document.getElementById('pd-sidebar');
        var backdrop = document.getElementById('pd-sidebar-backdrop');
        var overlay = document.getElementById('pd-overlay');
        if (sidebar) sidebar.classList.remove('open');
        if (backdrop) backdrop.classList.remove('active');
        if (overlay) overlay.classList.remove('active');
    }
});

/* ═══ GLOBAL TOAST NOTIFICATION ENGINE (Mobile style) ═══ */
(function(){
    let toastSeq = 0;
    const TITLES = {
        success: 'Success!',
        error:   'Oops!',
        warning: 'Attention',
        info:    'Information'
    };
    const ICONS = {
        success: 'fa-solid fa-circle-check',
        error:   'fa-solid fa-circle-xmark',
        warning: 'fa-solid fa-triangle-exclamation',
        info:    'fa-solid fa-circle-info'
    };

    window.showToast = function(message, type, title) {
        type = type || 'info';
        if (!TITLES[type]) type = 'info';

        let body = (message || '').toString();
        let header = title || TITLES[type];
        const nlPos = body.indexOf('\n');
        if (!title && nlPos > 0 && nlPos < 80) {
            header = body.substring(0, nlPos).trim();
            body   = body.substring(nlPos + 1).trim();
        }
        const cleanTitle   = header.replace(/^[\u{1F300}-\u{1FAFF}\u{2600}-\u{27BF}\u{2B00}-\u{2BFF}\u{1F100}-\u{1F1FF}\u{2000}-\u{2BFF}\u{1000}-\u{1FFF}\uFE0F\u20E3\u200D]+\s*/gu, '').trim() || TITLES[type];
        const cleanMessage = body.replace(/^[\u{1F300}-\u{1FAFF}\u{2600}-\u{27BF}\u{2B00}-\u{2BFF}\u{1F100}-\u{1F1FF}\u{2000}-\u{2BFF}\u{1000}-\u{1FFF}\uFE0F\u20E3\u200D]+\s*/gu, '').trim() || ' ';

        toastSeq++;
        const id = 'toast-' + toastSeq;

        const wrap = document.createElement('div');
        wrap.id = id;
        wrap.className = 'toast-notification toast-' + type;
        wrap.innerHTML = `
            <div class="toast-icon"><i class="${ICONS[type]}"></i></div>
            <div class="toast-content">
                <p class="toast-title"></p>
                <p class="toast-message"></p>
            </div>
        `;
        wrap.querySelector('.toast-title').textContent   = cleanTitle;
        wrap.querySelector('.toast-message').textContent = cleanMessage;

        let container = document.getElementById('toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toast-container';
            container.className = 'toast-container';
            document.body.appendChild(container);
        }
        container.prepend(wrap);

        const duration = type === 'error' ? 4500 : (type === 'warning' ? 4000 : 3500);
        setTimeout(function () {
            if (!document.getElementById(id)) return;
            wrap.classList.add('toast-hiding');
            setTimeout(function () { wrap.remove && wrap.remove(); }, 360);
        }, duration);

        wrap.addEventListener('click', function () {
            wrap.classList.add('toast-hiding');
            setTimeout(function () { wrap.remove && wrap.remove(); }, 360);
        });
        return id;
    };
})();

document.addEventListener('DOMContentLoaded', function() {
    const provFileInput = document.getElementById('provider-file-input');
    const provPreviewImg = document.getElementById('provider-preview-img');
    if (provFileInput && provPreviewImg) {
        provFileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                if (file.size > 5 * 1024 * 1024) {
                    showToast('Profile image size must not exceed 5MB. Please choose a smaller file.', 'warning', 'File Too Large');
                    this.value = '';
                    return;
                }
                const reader = new FileReader();
                reader.onload = function(e) {
                    provPreviewImg.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    }

    // Add service modal close button
    const closeAddModalBtn = document.getElementById('close-service-modal');
    const serviceModal = document.getElementById('service-modal');
    if (closeAddModalBtn && serviceModal) {
        closeAddModalBtn.addEventListener('click', function() {
            serviceModal.classList.remove('active');
        });
        serviceModal.addEventListener('click', function(e) {
            if (e.target === serviceModal) {
                serviceModal.classList.remove('active');
            }
        });
    }

    // Close edit modal button
    const closeEditModalBtn = document.getElementById('close-edit-service-modal');
    const editModal = document.getElementById('edit-service-modal');
    if (closeEditModalBtn && editModal) {
        closeEditModalBtn.addEventListener('click', function() {
            editModal.classList.remove('active');
        });
        editModal.addEventListener('click', function(e) {
            if (e.target === editModal) {
                editModal.classList.remove('active');
            }
        });
    }

    // Close withdrawal modal button
    const closeWithdrawalModalBtn = document.getElementById('close-withdrawal-modal');
    const withdrawalModal = document.getElementById('withdrawal-modal');
    if (closeWithdrawalModalBtn && withdrawalModal) {
        closeWithdrawalModalBtn.addEventListener('click', function() {
            withdrawalModal.classList.remove('active');
        });
        withdrawalModal.addEventListener('click', function(e) {
            if (e.target === withdrawalModal) {
                withdrawalModal.classList.remove('active');
            }
        });
    }
});

function openAddServiceModal() {
    const modal = document.getElementById('service-modal');
    if (modal) modal.classList.add('active');
}

function openEditServiceModal(service) {
    const editModal = document.getElementById('edit-service-modal');
    const editForm = document.getElementById('edit-service-form');
    
    // Set form action
    editForm.action = `/services/${service.id}`;
    
    // Set form values
    document.getElementById('edit-title').value = service.title;
    document.getElementById('edit-price').value = service.price;
    document.getElementById('edit-price-type').value = service.price_type;
    document.getElementById('edit-description').value = service.description;
    document.getElementById('edit-category').value = service.category_id;
    
    // Show modal
    editModal.classList.add('active');
}

function deleteService(id) {
    if (!confirm('Are you sure you want to delete this service?')) return;

    fetch(`/services/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showToast('Service deleted successfully!', 'success', 'Service Removed');
            setTimeout(function () { window.location.reload(); }, 1100);
        } else {
            showToast(data.message || 'Error deleting service.', 'error', 'Delete Failed');
        }
    })
    .catch(err => {
        console.error(err);
        showToast('Network error while deleting service. Please try again.', 'error', 'Network Error');
    });
}

function openWithdrawalModal() {
    const modal = document.getElementById('withdrawal-modal');
    if (modal) modal.classList.add('active');
}
window.openWithdrawalModal = openWithdrawalModal;

function formatCardNumber(input) {
    let v = input.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '').slice(0, 16);
    const matches = v.match(/\d{4,16}/g);
    const match = matches ? matches[0] : '';
    const parts = [];
    for (let i = 0, len = match.length; i < len; i += 4) {
        parts.push(match.substring(i, i + 4));
    }
    if (parts.length) {
        input.value = parts.join(' ');
    } else {
        input.value = v;
    }
}

function formatCardExpiry(input) {
    let v = input.value.replace(/\D/g, '').slice(0, 4);
    if (v.length >= 3) {
        v = v.substring(0, 2) + '/' + v.substring(2, 4);
    }
    input.value = v;
}

function checkWithdrawalBalance(input, maxBalance) {
    const currentMax = (input && input.max !== undefined && input.max !== '') ? parseFloat(input.max) : maxBalance;
    const val = parseFloat(input.value) || 0;
    const hint = document.getElementById('withdrawal-balance-hint');
    const err = document.getElementById('withdrawal-balance-error');
    if (val > currentMax) {
        if (hint) hint.style.display = 'none';
        if (err) err.style.display = 'block';
        input.style.borderColor = '#ef4444';
    } else {
        if (hint) hint.style.display = 'block';
        if (err) err.style.display = 'none';
        input.style.borderColor = '';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    window._pdSubmitting = {};

    (function showPendingToasts() {
        try {
            var stored = localStorage.getItem('fixify_pending_toast');
            if (stored) {
                var t = JSON.parse(stored);
                localStorage.removeItem('fixify_pending_toast');
                if (window.showToast) {
                    window.showToast(t.message, t.type || 'info', t.title);
                }
            }
        } catch (e) {}
        var flashEl = document.getElementById('pending-flash-toast');
        if (flashEl && window.showToast) {
            var type = flashEl.getAttribute('data-type') || 'info';
            var msg  = flashEl.getAttribute('data-message') || '';
            var title = flashEl.getAttribute('data-title') || 'Information';
            if (msg) {
                setTimeout(function() { window.showToast(msg, type, title); }, 350);
            }
        }
    })();

    function _setBtnLoading(btn, loadingText, originalHTML) {
        if (!btn) return;
        if (!btn.dataset.origHtml) btn.dataset.origHtml = originalHTML || btn.innerHTML;
        btn.disabled = true;
        btn.style.pointerEvents = 'none';
        btn.style.opacity = '0.78';
        btn.innerHTML = `<i class="fa-solid fa-circle-notch fa-spin" style="margin-right:6px;"></i> ${loadingText}`;
    }
    function _resetBtn(btn) {
        if (!btn) return;
        btn.disabled = false;
        btn.style.pointerEvents = '';
        btn.style.opacity = '';
        if (btn.dataset.origHtml) {
            btn.innerHTML = btn.dataset.origHtml;
            delete btn.dataset.origHtml;
        }
    }
    function _validateAmount(amount, minAmount = 100, maxAmount = 9999999) {
        const num = parseFloat(amount);
        if (isNaN(num) || !isFinite(num)) return { valid: false, message: 'Please enter a valid amount.' };
        if (num < minAmount) return { valid: false, message: `Amount must be at least Rs. ${minAmount}.` };
        if (num > maxAmount) return { valid: false, message: `Amount cannot exceed Rs. ${maxAmount.toLocaleString()}.` };
        return { valid: true, value: Math.round(num * 100) / 100 };
    }

    const wdForm = document.getElementById('withdrawal-form');
    if (wdForm) {
        wdForm.addEventListener('submit', function(e) {
            if (window._pdSubmitting.withdrawal) { e.preventDefault(); return false; }
            const maxBal = {{ $wallet->balance ?? 0 }};
            const amountInput = document.getElementById('withdrawal-amount');
            const amountCheck = _validateAmount(amountInput ? amountInput.value : 0, 100, maxBal);
            const cardNo = (document.getElementById('withdrawal-card-number').value || '').replace(/\s+/g, '');
            const expiry = document.getElementById('withdrawal-card-expiry').value || '';
            const cvv = document.getElementById('withdrawal-card-cvv').value || '';

            if (!amountCheck.valid) {
                e.preventDefault();
                alert('\u26A0\uFE0F  ' + amountCheck.message);
                return false;
            }
            if (amountCheck.value > maxBal) {
                e.preventDefault();
                alert('\u26A0\uFE0F  Withdrawal amount cannot exceed your available wallet balance.');
                return false;
            }
            if (cardNo.length < 13 || cardNo.length > 19 || !/^\d+$/.test(cardNo)) {
                e.preventDefault();
                alert('\u26A0\uFE0F  Please enter a valid card number.');
                return false;
            }
            if (!/^\d{2}\/\d{2}$/.test(expiry)) {
                e.preventDefault();
                alert('\u26A0\uFE0F  Please enter expiry date in MM/YY format.');
                return false;
            }
            if (!/^\d{3,4}$/.test(cvv)) {
                e.preventDefault();
                alert('\u26A0\uFE0F  Please enter a valid 3 or 4 digit CVV.');
                return false;
            }
            window._pdSubmitting.withdrawal = true;
            const submitBtn = document.getElementById('withdrawal-submit-btn');
            _setBtnLoading(submitBtn, 'Processing Withdrawal...');
        });
    }

    const cashConfirmModal = document.getElementById('cash-confirm-modal');
    const cashConfirmYes = document.getElementById('cash-confirm-yes');
    const cashConfirmNo = document.getElementById('cash-confirm-no');
    const cashPaidInput = document.getElementById('cash-confirm-paid');
    const cashBookingIdInput = document.getElementById('cash-confirm-booking-id');

    if (cashConfirmModal) {
        cashConfirmModal.addEventListener('click', function(e) {
            if (e.target === cashConfirmModal) {
                cashConfirmModal.classList.remove('active');
            }
        });
    }

    if (cashConfirmYes && cashConfirmModal) {
        cashConfirmYes.addEventListener('click', function() {
            cashPaidInput.value = '1';
            submitCashConfirm();
        });
    }
    if (cashConfirmNo && cashConfirmModal) {
        cashConfirmNo.addEventListener('click', function() {
            cashPaidInput.value = '0';
            submitCashConfirm();
        });
    }

    function submitCashConfirm() {
        const bookingId = cashBookingIdInput.value;
        const cashPaid = cashPaidInput.value === '1';
        if (!bookingId) return;

        const lockKey = `cash_confirm_${bookingId}`;
        if (window._pdSubmitting[lockKey]) return;
        window._pdSubmitting[lockKey] = true;

        const yesOrig = cashConfirmYes ? cashConfirmYes.innerHTML : null;
        const noOrig = cashConfirmNo ? cashConfirmNo.innerHTML : null;
        _setBtnLoading(cashConfirmYes, cashPaid ? 'Confirming...' : 'Skipping...', yesOrig);
        _setBtnLoading(cashConfirmNo, cashPaid ? 'Confirming...' : 'Skipping...', noOrig);

        const formData = new FormData();
        formData.append('cash_paid', cashPaid ? 'true' : 'false');
        formData.append('_token', '{{ csrf_token() }}');

        fetch(`/bookings/${bookingId}/mark-completed`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                var msg = data.message || 'Booking updated successfully.';
                if (data.reference_id) msg += ' — Reference: ' + data.reference_id;
                var toastType = data.payment_confirm_needed ? 'warning' : 'success';
                var toastTitle = data.payment_confirm_needed ? 'Payment Pending' : 'Booking Completed';
                try {
                    localStorage.setItem('fixify_pending_toast', JSON.stringify({ message: msg, type: toastType, title: toastTitle }));
                } catch (e) {}
                window.location.reload();
            } else {
                var errMsg = data.message || 'An error occurred. Please try again.';
                if (window.showToast) {
                    window.showToast(errMsg, 'error', 'Action Failed');
                }
                _resetBtn(cashConfirmYes);
                _resetBtn(cashConfirmNo);
                cashConfirmModal.classList.remove('active');
                window._pdSubmitting[lockKey] = false;
            }
        })
        .catch(err => {
            console.error(err);
            if (window.showToast) {
                window.showToast('Error updating booking. Please check your connection and try again.', 'error', 'Network Error');
            }
            _resetBtn(cashConfirmYes);
            _resetBtn(cashConfirmNo);
            cashConfirmModal.classList.remove('active');
            window._pdSubmitting[lockKey] = false;
        });
    }
    window._submitCashConfirm = submitCashConfirm;
});

let currentCashBookingAmount = 0;
function showCashConfirmModal(bookingId, paymentMethod) {
    const modal = document.getElementById('cash-confirm-modal');
    const title = document.getElementById('cash-confirm-title');
    const subtitle = document.getElementById('cash-confirm-subtitle');
    const infoDiv = document.getElementById('cash-confirm-info');
    const amountEl = document.getElementById('cash-confirm-amount');
    const noteEl = document.getElementById('cash-confirm-note');
    const bookingIdInput = document.getElementById('cash-confirm-booking-id');
    const yesBtn = document.getElementById('cash-confirm-yes');
    const noBtn = document.getElementById('cash-confirm-no');

    if (!modal) return;

    bookingIdInput.value = bookingId;
    if (yesBtn) yesBtn.disabled = false;
    if (noBtn) noBtn.disabled = false;

    const isCard = String(paymentMethod).toLowerCase() === 'card';
    if (isCard) {
        title.textContent = 'Mark Booking as Completed';
        subtitle.textContent = 'Customer paid via wallet card. Confirm work completion.';
        if (infoDiv) infoDiv.style.display = 'none';
        if (noteEl) noteEl.textContent = 'Payment has already been deducted from customer wallet and credited to your wallet upon booking.';
    } else {
        title.textContent = 'Confirm Cash Payment';
        subtitle.textContent = 'Has the customer paid you in cash?';
        if (infoDiv) {
            infoDiv.style.display = 'block';
            if (amountEl && currentCashBookingAmount > 0) {
                amountEl.textContent = 'Booking Amount: Rs. ' + currentCashBookingAmount.toLocaleString();
            }
        }
        if (noteEl) noteEl.textContent = 'For Cash on Service bookings: YES confirms cash received. NO leaves the booking pending for later confirmation.';
    }

    modal.classList.add('active');
}
window.showCashConfirmModal = showCashConfirmModal;
</script>

      {{-- ═══════════════════════════════════════
           VIEW: SERVICE AREAS MANAGEMENT
      ═══════════════════════════════════════ --}}
      <div id="pd-service-areas" class="pd-view">
        <div class="pd-section-header" style="margin-bottom: 25px;">
          <div>
            <h2 style="font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 1.5rem; margin: 0; color: var(--text-dark);">
              <i class="fa-solid fa-map-location-dot" style="color: var(--primary); margin-right: 10px;"></i> Service Areas Management
            </h2>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 4px;">
              Manage the areas where you offer your professional services. Updates here automatically sync with your public profile and customer search results.
            </p>
          </div>
        </div>

        <div style="background: var(--bg-card); border-radius: 20px; padding: 30px; border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
          
          <form id="pd-service-areas-form">
            @csrf
            
            <div style="margin-bottom: 25px;">
              <label style="display: block; font-weight: 700; font-size: 0.95rem; margin-bottom: 8px; color: var(--text-dark);">
                Select Available Service Areas (Karachi)
              </label>
              <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 15px;">
                Click on any area below to add or remove it from your service coverage list.
              </p>

              <!-- Selected Area Chips Container -->
              <div id="pd-selected-chips" style="display: flex; flex-wrap: wrap; gap: 8px; min-height: 48px; padding: 12px; border: 2px dashed var(--border-color); border-radius: 14px; background: rgba(0,0,0,0.02); margin-bottom: 20px;">
                @php $hasAreas = count($savedServiceAreas ?? []) > 0; @endphp
                @foreach(($savedServiceAreas ?? []) as $area)
                  <span class="pd-area-chip active" data-area="{{ $area }}" style="background: var(--primary-light); color: var(--primary-dark); border: 1px solid var(--primary); padding: 6px 14px; border-radius: 50px; font-size: 0.85rem; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                    <i class="fa-solid fa-location-dot"></i> {{ $area }}
                    <i class="fa-solid fa-xmark pd-remove-chip" style="font-size: 0.75rem;"></i>
                    <input type="hidden" name="areas[]" value="{{ $area }}">
                  </span>
                @endforeach
                <span id="pd-no-areas-msg" style="color: var(--text-muted); font-size: 0.85rem; font-style: italic; {{ $hasAreas ? 'display:none;' : '' }}">No service areas selected yet. Pick from below or type a custom area.</span>
              </div>

              <!-- Quick Search / Custom Area Add Input -->
              <div style="display: flex; gap: 10px; margin-bottom: 20px;">
                <div style="flex: 1; position: relative;">
                  <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                  <input type="text" id="pd-area-search-input" class="pd-input" placeholder="Search or type custom Karachi area..." style="padding-left: 45px; border-radius: 12px;">
                </div>
                <button type="button" id="pd-add-custom-area-btn" class="pd-btn pd-btn-ghost" style="border: 1px solid var(--border-color); border-radius: 12px; white-space: nowrap;">
                  <i class="fa-solid fa-plus"></i> Add Area
                </button>
              </div>

              <!-- Master Karachi Areas Grid -->
              @php
                $karachiMasterAreas = [
                  'Clifton', 'DHA Phase 1', 'DHA Phase 2', 'DHA Phase 4', 'DHA Phase 5', 'DHA Phase 6', 'DHA Phase 7', 'DHA Phase 8',
                  'Gulshan-e-Iqbal', 'PECHS', 'North Nazimabad', 'FB Area', 'Saddar', 'Tariq Road', 'Bahadurabad', 'Nazimabad',
                  'Gulberg', 'Malir', 'Korangi', 'Gulistan-e-Johar', 'Defence View', 'Scheme 33', 'North Karachi', 'Garden',
                  'Boat Basin', 'Zamzama', 'Kharadar', 'Mithadar', 'Cantt', 'Shahrah-e-Faisal'
                ];
              @endphp
              
              <div style="max-height: 250px; overflow-y: auto; padding: 10px; border: 1px solid var(--border-color); border-radius: 14px; background: var(--bg-card);">
                <div id="pd-master-areas-grid" style="display: flex; flex-wrap: wrap; gap: 8px;">
                  @foreach($karachiMasterAreas as $kArea)
                    @php $isSel = in_array($kArea, $savedServiceAreas ?? []); @endphp
                    <button type="button" class="pd-master-area-btn {{ $isSel ? 'selected' : '' }}" data-area="{{ $kArea }}" style="padding: 6px 14px; border-radius: 50px; font-size: 0.82rem; font-weight: 600; border: 1px solid {{ $isSel ? 'var(--primary)' : 'var(--border-color)' }}; background: {{ $isSel ? 'var(--primary-light)' : 'transparent' }}; color: {{ $isSel ? 'var(--primary-dark)' : 'var(--text-dark)' }}; cursor: pointer; transition: all 0.2s;">
                      <i class="fa-solid {{ $isSel ? 'fa-check' : 'fa-plus' }}" style="font-size: 0.75rem; margin-right: 4px;"></i> {{ $kArea }}
                    </button>
                  @endforeach
                </div>
              </div>
            </div>

            <div style="display: flex; justify-content: flex-end; border-top: 1px solid var(--border-color); padding-top: 20px;">
              <button type="submit" id="pd-save-service-areas-btn" class="pd-btn pd-btn-primary" style="padding: 12px 30px; font-size: 1rem; border-radius: 12px;">
                <i class="fa-solid fa-floppy-disk" style="margin-right: 8px;"></i> Save Changes
              </button>
            </div>
          </form>

        </div>
      </div>

      {{-- ═══════════════════════════════════════
           VIEW: WORKER PROFILE MANAGEMENT
      ═══════════════════════════════════════ --}}
      <div id="pd-profile" class="pd-view">
        <div class="pd-section-header" style="margin-bottom: 25px;">
          <div>
            <h2 style="font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 1.5rem; margin: 0; color: var(--text-dark);">
              <i class="fa-solid fa-user-gear" style="color: var(--primary); margin-right: 10px;"></i> {{ __('dashboard.my_profile') }}
            </h2>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 4px;">
              Update your public profile details, bio, experience, price estimate, and contact information.
            </p>
          </div>
        </div>

        <div style="background: var(--bg-card); border-radius: 20px; padding: 30px; border: 1px solid var(--border-color); box-shadow: var(--shadow-sm);">
          <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div style="display: flex; flex-direction: row; gap: 24px; margin-bottom: 30px; align-items: center; flex-wrap: wrap;">
              <div style="position: relative; width: 120px; height: 120px; flex-shrink: 0;">
                @if(Auth::user()->profile_image)
                    <img src="{{ asset(Auth::user()->profile_image) }}" id="pd-profile-img-preview" style="width: 120px; height: 120px; border-radius: 24px; object-fit: cover; border: 4px solid var(--primary);" alt="Avatar">
                @else
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=D4A017&color=fff" id="pd-profile-img-preview" style="width: 120px; height: 120px; border-radius: 24px; object-fit: cover; border: 4px solid var(--primary);" alt="Avatar">
                @endif
                <label for="pd-profile-file-input" style="position: absolute; bottom: -8px; right: -8px; width: 36px; height: 36px; background: var(--primary); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; border: 2px solid white; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
                  <i class="fa-solid fa-camera" style="font-size: 0.85rem;"></i>
                </label>
                <input type="file" id="pd-profile-file-input" name="profile_image" accept="image/*" style="display:none;" onchange="const [f]=this.files;if(f){document.getElementById('pd-profile-img-preview').src=URL.createObjectURL(f)}">
              </div>

              <div style="flex: 1; min-width: 220px;">
                <h3 style="font-size: 1.2rem; font-weight: 700; color: var(--text-dark); margin: 0 0 6px;">{{ Auth::user()->name }}</h3>
                <p style="color: var(--primary-dark); font-weight: 600; font-size: 0.9rem; margin: 0 0 8px;">
                  <i class="fa-solid fa-screwdriver-wrench"></i> {{ is_array($profile->service_category ?? null) ? implode(', ', $profile->service_category) : ($profile->service_category ?? 'Service Provider') }}
                </p>
                <span style="display: inline-flex; align-items: center; gap: 6px; background: #dcfce7; color: #16a34a; padding: 4px 12px; border-radius: 50px; font-size: 0.78rem; font-weight: 700;">
                  <i class="fa-solid fa-circle-check"></i> {{ ucfirst($profile->status ?? 'Approved') }} Account
                </span>
              </div>
            </div>

            <div class="pd-grid-2" style="gap: 20px; margin-bottom: 20px;">
              <div>
                <label style="display: block; font-weight: 700; font-size: 0.85rem; margin-bottom: 6px; color: var(--text-dark);">Full Name</label>
                <input type="text" name="name" class="pd-input" value="{{ Auth::user()->name }}" required style="border-radius: 12px;">
              </div>
              <div>
                <label style="display: block; font-weight: 700; font-size: 0.85rem; margin-bottom: 6px; color: var(--text-dark);">Phone Number</label>
                <input type="text" name="phone" class="pd-input" value="{{ Auth::user()->phone }}" required style="border-radius: 12px;">
              </div>
            </div>

            <div class="pd-grid-2" style="gap: 20px; margin-bottom: 20px;">
              <div>
                <label style="display: block; font-weight: 700; font-size: 0.85rem; margin-bottom: 6px; color: var(--text-dark);">Email Address</label>
                <input type="email" name="email" class="pd-input" value="{{ Auth::user()->email }}" required style="border-radius: 12px;">
              </div>
              <div>
                <label style="display: block; font-weight: 700; font-size: 0.85rem; margin-bottom: 6px; color: var(--text-dark);">Years of Experience</label>
                <input type="number" name="experience" class="pd-input" value="{{ $profile->experience ?? 3 }}" min="0" max="50" style="border-radius: 12px;" placeholder="e.g. 5">
              </div>
            </div>

            <div class="pd-grid-2" style="gap: 20px; margin-bottom: 20px;">
              <div>
                <label style="display: block; font-weight: 700; font-size: 0.85rem; margin-bottom: 6px; color: var(--text-dark);">Estimated Price Range</label>
                <input type="text" name="price_range" class="pd-input" value="{{ $profile->price_range ?? 'Rs 500 - Rs 3,000' }}" style="border-radius: 12px;" placeholder="e.g. Rs 1,000 - Rs 4,000">
              </div>
              <div>
                <label style="display: block; font-weight: 700; font-size: 0.85rem; margin-bottom: 6px; color: var(--text-dark);">Primary City</label>
                <input type="text" name="city" class="pd-input" value="{{ $profile->city ?? Auth::user()->city ?? 'Karachi' }}" style="border-radius: 12px;">
              </div>
            </div>

            <div style="margin-bottom: 20px;">
              <label style="display: block; font-weight: 700; font-size: 0.85rem; margin-bottom: 6px; color: var(--text-dark);">Primary Area / Locality</label>
              <input type="text" name="area" class="pd-input" value="{{ $profile->area ?? Auth::user()->area ?? 'Gulshan-e-Iqbal' }}" style="border-radius: 12px;">
            </div>

            <div style="margin-bottom: 20px;">
              <label style="display: block; font-weight: 700; font-size: 0.85rem; margin-bottom: 6px; color: var(--text-dark);">About Me / Professional Bio</label>
              <textarea name="bio" rows="4" class="pd-input" style="border-radius: 12px; height: auto;" placeholder="Write a brief description of your expertise, experience, and commitment to quality service...">{{ $profile->bio ?? '' }}</textarea>
            </div>

            <div style="display: flex; justify-content: flex-end; border-top: 1px solid var(--border-color); padding-top: 20px;">
              <button type="submit" class="pd-btn pd-btn-primary" style="padding: 12px 30px; font-size: 1rem; border-radius: 12px;">
                <i class="fa-solid fa-floppy-disk" style="margin-right: 8px;"></i> Save Profile
              </button>
            </div>
          </form>
        </div>
      </div>

    </div>{{-- /pd-content --}}
  </main>{{-- /pd-main --}}
</div>{{-- /pd-layout --}}

{{-- MOBILE BOTTOM NAV --}}
<nav class="pd-mobile-nav">
  <a class="pd-mobile-nav-item active" data-target="pd-overview" href="#"><i class="fa-solid fa-gauge-high"></i><span>Overview</span></a>
  <a class="pd-mobile-nav-item" data-target="pd-requests" href="#"><i class="fa-solid fa-bell-concierge"></i><span>Requests</span></a>
  <a class="pd-mobile-nav-item" data-target="pd-active-job" href="#">
    <div class="pd-mobile-center-btn"><i class="fa-solid fa-bolt"></i></div>
  </a>
  <a class="pd-mobile-nav-item" data-target="pd-earnings" href="#"><i class="fa-solid fa-wallet"></i><span>Earnings & Wallet</span></a>
  <a class="pd-mobile-nav-item" data-target="pd-chat" href="#"><i class="fa-solid fa-comment-dots"></i><span>Chat</span></a>
</nav>

{{-- WITHDRAWAL MODAL REMOVED: merged to the styled modal below. --}}

{{-- INVOICE MODAL --}}
<div id="pd-invoice-modal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:20px;">
  <div class="pd-invoice-preview">
    <div class="pd-invoice-header">
      <div>
        <h2 style="font-family:'Poppins',sans-serif;font-size:1.5rem;color:var(--primary-dark);margin-bottom:4px;">MAZDOOR</h2>
        <p style="font-size:0.8rem;color:var(--text-muted);">Digital Service Invoice</p>
      </div>
      <div style="text-align:right;">
        <p style="font-weight:700;font-size:0.9rem;">Invoice #INV-0014</p>
        <p style="font-size:0.8rem;color:var(--text-muted);">{{ now()->format('d M, Y') }}</p>
      </div>
    </div>
    <div style="margin-bottom:20px;">
      <p style="font-size:0.8rem;color:var(--text-muted);">Billed To</p>
      <p style="font-weight:700;">Usman Ali</p>
      <p style="font-size:0.82rem;color:var(--text-muted);">Defense Phase 2, Karachi</p>
    </div>
    <div class="pd-invoice-row"><span>Plumbing — Pipe Leak Repair</span><span>Rs. 2,200</span></div>
    <div class="pd-invoice-row"><span>Materials</span><span>Rs. 400</span></div>
    <div class="pd-invoice-row"><span>Platform Fee (5%)</span><span style="color:#ef4444;">-Rs. 130</span></div>
    <div class="pd-invoice-total"><span>Total Payable</span><span>Rs. 2,470</span></div>
    <div style="display:flex;gap:10px;margin-top:20px;">
      <button class="pd-btn pd-btn-primary pd-btn-full" onclick="printInvoice()"><i class="fa-solid fa-print"></i> Print</button>
      <button class="pd-btn pd-btn-ghost" id="pd-invoice-close"><i class="fa-solid fa-xmark"></i> Close</button>
    </div>
  </div>
</div>

{{-- ═══ ADD SERVICE MODAL ═══ --}}
<div class="pd-modal-overlay" id="service-modal">
    <div class="pd-modal-content" style="max-width: 500px;">
        <div class="pd-modal-header">
            <h4 style="margin:0; font-weight: 700;">Add New Service</h4>
            <button class="pd-icon-btn" id="close-service-modal"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="add-service-form" action="{{ route('services.store') }}" method="POST" enctype="multipart/form-data" style="padding: 24px;">
            @csrf
            <div class="pd-form-group">
                <label>Service Category</label>
                <select name="category_id" class="pd-select" required>
                    <option value="">Select Category...</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="pd-form-group">
                <label>Service Title</label>
                <input type="text" name="title" class="pd-input" placeholder="e.g. Complete Room Wiring" required>
            </div>

            <div class="pd-form-group">
                <label>Price (Rs.)</label>
                <input type="number" name="price" class="pd-input" placeholder="e.g. 1500" required>
            </div>

            <div class="pd-form-group">
                <label>Pricing Model</label>
                <select name="price_type" class="pd-select" required>
                    <option value="fixed">Fixed Price</option>
                    <option value="hourly">Hourly Rate</option>
                    <option value="starting">Starting From</option>
                </select>
            </div>

            <div class="pd-form-group">
                <label>Description</label>
                <textarea name="description" class="pd-textarea" placeholder="Detail what you offer in this service..." required></textarea>
            </div>

            <div class="pd-form-group">
                <label>Service Image (Optional)</label>
                <input type="file" name="image" class="pd-input" accept="image/*">
            </div>

            <div style="margin-top: 20px; padding-bottom: 20px;">
                <button type="submit" class="pd-btn pd-btn-primary pd-btn-full" style="padding: 18px; font-size: 1.1rem; border-radius: 12px; box-shadow: var(--shadow-glow);">
                    <i class="fa-solid fa-plus-circle" style="margin-right: 8px;"></i> Add Service Now
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ═══ EDIT SERVICE MODAL ═══ --}}
<div class="pd-modal-overlay" id="edit-service-modal">
    <div class="pd-modal-content" style="max-width: 500px;">
        <div class="pd-modal-header">
            <h4 style="margin:0; font-weight: 700;">Edit Service</h4>
            <button class="pd-icon-btn" id="close-edit-service-modal"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="edit-service-form" method="POST" enctype="multipart/form-data" style="padding: 24px;">
            @csrf
            @method('PUT')
            <div class="pd-form-group">
                <label>Service Category</label>
                <select name="category_id" id="edit-category" class="pd-select" required>
                    <option value="">Select Category...</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="pd-form-group">
                <label>Service Title</label>
                <input type="text" name="title" id="edit-title" class="pd-input" placeholder="e.g. Complete Room Wiring" required>
            </div>

            <div class="pd-form-group">
                <label>Price (Rs.)</label>
                <input type="number" name="price" id="edit-price" class="pd-input" placeholder="e.g. 1500" required>
            </div>

            <div class="pd-form-group">
                <label>Pricing Model</label>
                <select name="price_type" id="edit-price-type" class="pd-select" required>
                    <option value="fixed">Fixed Price</option>
                    <option value="hourly">Hourly Rate</option>
                    <option value="starting">Starting From</option>
                </select>
            </div>

            <div class="pd-form-group">
                <label>Description</label>
                <textarea name="description" id="edit-description" class="pd-textarea" placeholder="Detail what you offer in this service..." required></textarea>
            </div>

            <div class="pd-form-group">
                <label>Service Image (Optional)</label>
                <input type="file" name="image" class="pd-input" accept="image/*">
            </div>

            <div style="margin-top: 20px; padding-bottom: 20px;">
                <button type="submit" class="pd-btn pd-btn-primary pd-btn-full" style="padding: 18px; font-size: 1.1rem; border-radius: 12px; box-shadow: var(--shadow-glow);">
                    <i class="fa-solid fa-save" style="margin-right: 8px;"></i> Update Service
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ═══ WITHDRAWAL MODAL ═══ --}}
<div class="pd-modal-overlay" id="withdrawal-modal">
    <div class="pd-modal-content" style="max-width: 500px;">
        <div class="pd-modal-header">
            <h4 style="margin:0; font-weight: 700;">Request Withdrawal</h4>
            <button class="pd-icon-btn" id="close-withdrawal-modal"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="withdrawal-form" action="{{ route('withdrawals.request') }}" method="POST" style="padding: 24px;">
            @csrf
            <input type="hidden" name="method" value="card">

            <div class="rounded-2xl p-4 mb-5 text-white shadow-lg" style="border-radius: 18px; background: linear-gradient(135deg, #0ea5e9, #6366f1, #8b5cf6);">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 18px;">
                    <div>
                        <p style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.15em; opacity: 0.9; margin: 0;">Transfer To Card</p>
                        <p style="font-size: 0.72rem; font-weight: 700; opacity: 0.95; margin-top: 3px;">Enter your card details</p>
                    </div>
                    <i class="fas fa-credit-card" style="font-size: 1.6rem; opacity: 0.95;"></i>
                </div>
                <p style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 1.05rem; font-weight: 700; letter-spacing: 0.1em; margin-bottom: 14px; opacity: 0.7;">•••• •••• •••• ••••</p>
                <div style="display: flex; justify-content: space-between; align-items: flex-end;">
                    <div>
                        <p style="font-size: 9px; text-transform: uppercase; letter-spacing: 0.1em; opacity: 0.8; margin: 0;">Available Balance</p>
                        <p id="modal-wallet-balance" style="font-size: 0.85rem; font-weight: 700; margin-top: 2px;">Rs. {{ number_format($wallet->balance ?? 0, 2) }}</p>
                    </div>
                </div>
            </div>

            <div class="pd-form-group">
                <label style="font-weight: 600;">Withdrawal Amount (Rs.) <span style="color:#ef4444;">*</span></label>
                <input type="number" id="withdrawal-amount" name="amount" class="pd-input" placeholder="Enter withdrawal amount" min="100" max="{{ $wallet->balance ?? 0 }}" step="1" required oninput="checkWithdrawalBalance(this, {{ $wallet->balance ?? 0 }})">
                <small id="withdrawal-balance-hint" style="color: var(--text-muted); display: block; margin-top: 4px;">Available balance: Rs. {{ number_format($wallet->balance ?? 0, 2) }}</small>
                <small id="withdrawal-balance-error" style="color: #ef4444; display: none; margin-top: 4px; font-weight: 600;"><i class="fa-solid fa-circle-exclamation"></i> Amount cannot exceed available balance.</small>
            </div>

            <div class="pd-form-group">
                <label style="font-weight: 600;">Card Number <span style="color:#ef4444;">*</span></label>
                <input type="text" name="card_number" id="withdrawal-card-number" class="pd-input" maxlength="19" placeholder="4111 1111 1111 1111" required oninput="formatCardNumber(this)">
                <small style="color: var(--text-muted); display: block; margin-top: 4px;">Enter 16-digit card number</small>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                <div class="pd-form-group">
                    <label style="font-weight: 600;">Expiry Date <span style="color:#ef4444;">*</span></label>
                    <input type="text" name="card_expiry" id="withdrawal-card-expiry" class="pd-input" maxlength="5" placeholder="MM/YY" required oninput="formatCardExpiry(this)">
                    <small style="color: var(--text-muted); display: block; margin-top: 4px;">Format: MM/YY</small>
                </div>
                <div class="pd-form-group">
                    <label style="font-weight: 600;">CVV <span style="color:#ef4444;">*</span></label>
                    <input type="password" name="card_cvv" id="withdrawal-card-cvv" class="pd-input" maxlength="4" placeholder="•••" required oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                    <small style="color: var(--text-muted); display: block; margin-top: 4px;">3 or 4 digits</small>
                </div>
            </div>

            <div style="margin-top: 20px; padding-bottom: 20px;">
                <button type="submit" id="withdrawal-submit-btn" class="pd-btn pd-btn-primary pd-btn-full" style="padding: 18px; font-size: 1.1rem; border-radius: 12px; box-shadow: var(--shadow-glow);">
                    <i class="fa-solid fa-paper-plane" style="margin-right: 8px;"></i> Submit Withdrawal Request
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ═══ CASH PAYMENT CONFIRMATION MODAL ═══ --}}
<div class="pd-modal-overlay" id="cash-confirm-modal">
    <div class="pd-modal-content cash-confirm-modal-wrap">
        <div style="background: var(--primary); background-image: linear-gradient(135deg, #D4AF37 0%, #B8960F 100%); color: white; padding: 28px 24px; text-align: center;">
            <div style="width: 56px; height: 56px; border-radius: 16px; background: rgba(255,255,255,0.18); margin: 0 auto 14px; display: flex; align-items: center; justify-content: center; border: 2px solid rgba(255,255,255,0.25);">
                <i class="fa-solid fa-hand-holding-dollar" style="font-size: 1.5rem;"></i>
            </div>
            <h3 id="cash-confirm-title" style="margin: 0 0 6px; font-weight: 800; font-size: 1.25rem; letter-spacing: -0.01em;">Complete Booking?</h3>
            <p id="cash-confirm-subtitle" style="margin: 0; opacity: 0.95; font-size: 0.85rem;">Has the customer paid you in cash?</p>
        </div>
        <form id="cash-confirm-form" action="" method="POST" style="padding: 24px;">
            @csrf
            <input type="hidden" name="cash_paid" id="cash-confirm-paid" value="1">
            <input type="hidden" name="booking_id" id="cash-confirm-booking-id" value="">
            <div id="cash-confirm-info" style="padding: 16px; background: linear-gradient(180deg, #FFFBEB 0%, #FEF3C7 100%); border: 1px solid #FDE68A; border-radius: 14px; margin-bottom: 20px; display: none;">
                <p style="margin: 0 0 8px; font-size: 0.78rem; color: #854D0E; font-weight: 800; letter-spacing: 0.05em; text-transform: uppercase;"><i class="fa-solid fa-receipt" style="margin-right: 6px;"></i> Payment Summary</p>
                <p id="cash-confirm-amount" style="margin: 0; font-weight: 800; color: #713F12; font-size: 1.15rem;">Booking Amount: Rs. 0</p>
            </div>
            <div style="display: flex; gap: 12px; flex-direction: column;">
                <button type="button" id="cash-confirm-yes" class="pd-btn pd-btn-full" style="padding: 14px; border-radius: 14px; background: #16a34a; color: white; border: none; font-weight: 800; font-size: 0.95rem; box-shadow: 0 6px 16px rgba(22,163,74,0.25); letter-spacing: 0.02em;">
                    <i class="fa-solid fa-circle-check" style="margin-right: 8px;"></i> YES — Cash Received
                </button>
                <button type="button" id="cash-confirm-no" class="pd-btn pd-btn-full" style="padding: 13px; border-radius: 14px; background: white; color: #64748b; border: 1.5px solid #E2E8F0; font-weight: 700; font-size: 0.9rem;">
                    <i class="fa-solid fa-clock-rotate-left" style="margin-right: 6px;"></i> NO — Confirm Later
                </button>
            </div>
            <button type="submit" id="cash-confirm-submit" style="display:none;">Submit</button>
            <div style="text-align: center; padding: 14px 18px; margin-top: 18px; border-radius: 12px; background: #F1F5F9; border: 1px solid #E2E8F0;">
                <p id="cash-confirm-note" style="color: #475569; font-size: 0.8rem; margin: 0; line-height: 1.55; font-weight: 500;">
                    <i class="fa-solid fa-circle-info" style="color: #64748b; margin-right: 5px;"></i>
                    For Cash on Service bookings: <strong>YES</strong> confirms cash received. <strong>NO</strong> leaves the booking pending for later confirmation.
                </p>
            </div>
        </form>
    </div>
</div>

@push('styles')
<style>
    .pd-modal-overlay {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(8px);
        display: none; align-items: center; justify-content: center;
        z-index: 9999; animation: fadeIn 0.3s ease;
    }
    .pd-modal-overlay.active { display: flex; }
    .pd-modal-content {
        background: white; width: 92%; max-width: 600px; border-radius: 24px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        overflow-y: auto; max-height: 90vh;
        animation: slideUpModal 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @media (max-width: 640px) {
        .pd-modal-content {
            width: 92%; max-width: 92%;
        }
    }
    .cash-confirm-modal-wrap { padding: 0 !important; overflow: hidden !important; }
    .pd-modal-header {
        padding: 20px 24px; border-bottom: 1px solid var(--border-color);
        display: flex; justify-content: space-between; align-items: center;
    }
    @keyframes slideUpModal {
        from { transform: translateY(30px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
</style>
@endpush

{{-- ═══ DELETE ACCOUNT CONFIRMATION MODAL ═══ --}}
<div class="pd-modal-overlay" id="delete-account-modal">
    <div class="pd-modal-content" style="max-width: 460px; padding: 28px; text-align: center; border-radius: 24px; border: 1px solid rgba(239, 68, 68, 0.2);">
        <div style="width:64px; height:64px; border-radius:50%; background:#fee2e2; color:#ef4444; display:inline-flex; align-items:center; justify-content:center; font-size:1.8rem; margin-bottom:16px; box-shadow:0 10px 20px rgba(239,68,68,0.2);">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h3 style="font-size:1.3rem; font-weight:800; color:#1e293b; margin:0 0 8px 0;" data-i18n="delete_account">Delete Account Permanently?</h3>
        <p style="color:#64748b; font-size:0.9rem; line-height:1.5; margin-bottom:24px;" data-i18n="delete_account_warning">
            This action is permanent and cannot be undone. All your account settings, services, and profile data will be permanently erased.
        </p>
        <div style="display:flex; gap:12px;">
            <button type="button" class="pd-btn pd-btn-ghost" onclick="closeDeleteAccountModal()" style="flex:1; border:1px solid #cbd5e1; border-radius:14px; padding:12px; font-weight:700; color:#475569;">Cancel</button>
            <button type="button" class="pd-btn pd-btn-danger" id="confirm-delete-account-btn" onclick="executeAccountDeletion()" style="flex:1; background:#dc2626; border-radius:14px; padding:12px; font-weight:700; color:white; box-shadow:0 4px 14px rgba(220,38,38,0.3);">Yes, Delete</button>
        </div>
    </div>
</div>

{{-- ═══ MOBILE TOP NOTIFICATION POPUP BANNER ═══ --}}
<div id="fixify-top-notification-banner" class="top-notif-banner" style="display:none;">
    <div class="top-notif-card">
        <div class="top-notif-header">
            <div class="top-notif-app">
                <span class="top-notif-icon-badge">
                    <i class="fa-solid fa-bell"></i>
                </span>
                <span class="top-notif-app-name">FIXIFY</span>
                <span class="top-notif-dot">•</span>
                <span class="top-notif-time" id="top-notif-time-text">Just Now</span>
            </div>
            <button class="top-notif-close" onclick="hideTopNotification()">&times;</button>
        </div>
        <div class="top-notif-content">
            <h5 class="top-notif-title" id="top-notif-title-text">Notification Title</h5>
            <p class="top-notif-body" id="top-notif-body-text">Notification details go here...</p>
        </div>
    </div>
</div>

{{-- LOGOUT FORM --}}

@endsection

@push('scripts')
<script src="{{ asset('js/provider-dashboard.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Overview Monthly Earnings Chart
    const overviewCtx = document.getElementById('pd-earnings-chart');
    if (overviewCtx) {
        const overviewChart = new Chart(overviewCtx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: @json($monthlyLabels),
                datasets: [{
                    label: 'Earnings (Rs.)',
                    data: @json($monthlyEarnings),
                    backgroundColor: 'rgba(212, 160, 23, 0.7)',
                    borderColor: 'rgba(212, 160, 23, 1)',
                    borderWidth: 1,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rs. ' + value;
                            }
                        }
                    }
                }
            }
        });
    }

    // Weekly Earnings Chart
    const weeklyCtx = document.getElementById('pd-weekly-chart');
    if (weeklyCtx) {
        const weeklyChart = new Chart(weeklyCtx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: @json($weeklyLabels),
                datasets: [{
                    label: 'Earnings (Rs.)',
                    data: @json($weeklyEarnings),
                    backgroundColor: 'rgba(212, 160, 23, 0.7)',
                    borderColor: 'rgba(212, 160, 23, 1)',
                    borderWidth: 1,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rs. ' + value;
                            }
                        }
                    }
                }
            }
        });
    }

    // Monthly Comparison Chart
    const monthlyCtx = document.getElementById('pd-monthly-chart');
    if (monthlyCtx) {
        const monthlyChart = new Chart(monthlyCtx.getContext('2d'), {
            type: 'line',
            data: {
                labels: @json($monthlyLabels),
                datasets: [{
                    label: 'Earnings (Rs.)',
                    data: @json($monthlyEarnings),
                    backgroundColor: 'rgba(212, 160, 23, 0.2)',
                    borderColor: 'rgba(212, 160, 23, 1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: 'rgba(212, 160, 23, 1)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rs. ' + value;
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush
