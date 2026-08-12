@extends('layouts.dashboard')

@section('title', 'Luxury Dashboard')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/user-dashboard.css') }}">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    .st-pending { background: #fef3c7; color: #d97706; }
    .st-accepted { background: #dbeafe; color: #2563eb; }
    .st-rejected { background: #e2e8f0; color: #475569; }
    .st-on_the_way { background: #fff7ed; color: #c2410c; }
    .st-in_progress { background: #e0e7ff; color: #4338ca; }
    .st-pending_confirmation { background: #dcfce7; color: #15803d; border: 1px dashed #22c55e; }
    .st-pending_payment { background: #e0e7ff; color: #4f46e5; }
    .st-payment_submitted { background: #eff6ff; color: #1d4ed8; }
    .st-completed { background: #f0fdf4; color: #16a34a; }
    
    .status-badge {
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
    }
    
    /* Enhanced Dark theme styles */
    body.dark-mode {
        --bg-body: #0f172a;
        --text-dark: #f8fafc;
        --text-muted: #94a3b8;
        --border-color: #334155;
        --bg-card: #1e293b;
        --glass-bg: rgba(30, 41, 59, 0.85);
        --glass-border: rgba(51, 65, 85, 0.5);
        --primary-light: rgba(212, 160, 23, 0.15);
    }
    
    body.dark-mode .tracking-timeline {
        background: var(--bg-card);
        border-color: var(--border-color);
    }

    body.dark-mode .st-pending { background: #451a03; color: #fbbf24; }
    body.dark-mode .st-accepted { background: #1e3a5f; color: #60a5fa; }
    body.dark-mode .st-rejected { background: #1e293b; color: #cbd5e1; }
    body.dark-mode .st-on_the_way { background: #431407; color: #fdba74; }
    body.dark-mode .st-in_progress { background: #1e1b4b; color: #a5b4fc; }
    body.dark-mode .st-pending_confirmation { background: #052e16; color: #4ade80; border-color: #22c55e; }
    body.dark-mode .st-pending_payment { background: #1e1b4b; color: #a5b4fc; }
    body.dark-mode .st-payment_submitted { background: #1e3a8a; color: #93c5fd; }
    body.dark-mode .st-completed { background: #052e16; color: #4ade80; }

    body.dark-mode .ud-alert-success {
        background: #064e3b;
        border-color: #065f46;
        color: #bbf7d0;
    }
    
    body.dark-mode .ud-alert-success .ud-alert-icon {
        background: #065f46;
        color: #34d399;
    }
    
    body.dark-mode .ud-alert-danger {
        background: #450a0a;
        border-color: #7f1d1d;
        color: #fecaca;
    }
    
    body.dark-mode .ud-alert-danger .ud-alert-icon {
        background: #7f1d1d;
        color: #fca5a5;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.2); opacity: 0.7; }
    }
</style>
<style>
    /* Timeline Styles */
    .tracking-timeline {
        display: flex;
        justify-content: space-between;
        margin-bottom: 30px;
        padding: 20px;
        background: var(--bg-card);
        border-radius: 15px;
        border: 1px solid var(--border-color);
        position: relative;
    }

    .tracking-step {
        flex: 1;
        text-align: center;
        position: relative;
        z-index: 1;
    }

    .tracking-step::after {
        content: '';
        position: absolute;
        top: 20px;
        left: 50%;
        width: 100%;
        height: 2px;
        background: #e2e8f0;
        z-index: -1;
    }

    .tracking-step:last-child::after { display: none; }

    .step-dot {
        width: 35px;
        height: 35px;
        background: white;
        border: 2px solid #e2e8f0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 8px;
        color: #94a3b8;
        font-size: 0.8rem;
    }

    .tracking-step.done .step-dot { background: #22c55e; border-color: #22c55e; color: white; }
    .tracking-step.current .step-dot { border-color: #4f46e5; color: #4f46e5; box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1); }
    .tracking-step.done::after { background: #22c55e; }
    .step-label { font-size: 0.7rem; font-weight: 600; color: #64748b; }
</style>
@endpush

@section('content')
<!-- Ambient abstract background shapes -->
<div class="ud-bg-shape ud-bg-shape-1"></div>
<div class="ud-bg-shape ud-bg-shape-2"></div>

<div class="ud-layout {{ auth()->user()->dark_theme ? 'dark-mode' : '' }}" id="ud-layout">
    
    <!-- Floating Sidebar (Desktop) -->
    <aside class="ud-sidebar" id="ud-sidebar">
        <a href="#" class="ud-brand">
            <i class="fa-solid fa-gem"></i> FIXIFY
        </a>
        <nav class="ud-nav">
            <a href="#" class="ud-nav-item {{ !$selectedBooking ? 'active' : '' }}" data-target="dashboard-view" data-i18n="overview">
                <i class="fa-solid fa-layer-group"></i> {{ __('dashboard.overview') }}
            </a>
            <a href="#" class="ud-nav-item" data-target="book-service-view" data-i18n="book_service">
                <i class="fa-solid fa-wand-magic-sparkles"></i> {{ __('dashboard.book_service') }}
            </a>
            <a href="#" class="ud-nav-item" data-target="bookings-view" data-i18n="my_bookings">
                <i class="fa-solid fa-list-check"></i> {{ __('dashboard.my_bookings') }}
            </a>
            <a href="#" class="ud-nav-item {{ $selectedBooking ? 'active' : '' }}" data-target="booking-detail-view" data-i18n="{{ $selectedBooking ? 'job_details' : 'messages' }}">
                <i class="fa-solid fa-comment-dots"></i> {{ $selectedBooking ? __('dashboard.job_details') : __('dashboard.messages') }}
            </a>
            <a href="#" class="ud-nav-item" data-target="reviews-view" data-i18n="my_reviews">
                <i class="fa-solid fa-star"></i> {{ __('dashboard.my_reviews') }}
            </a>
            <a href="#" class="ud-nav-item" data-target="wallet-view" data-i18n="wallet">
                <i class="fa-solid fa-wallet"></i> {{ __('dashboard.wallet') }}
            </a>
            <a href="#" class="ud-nav-item" data-target="profile-view" data-i18n="settings">
                <i class="fa-solid fa-sliders"></i> {{ __('dashboard.settings') }}
            </a>
        </nav>
        
        <!-- Premium Logout Button at bottom of sidebar -->
        <a href="#" class="ud-logout-btn-nav" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" data-i18n="logout">
            <i class="fa-solid fa-right-from-bracket"></i> {{ __('dashboard.logout') }}
        </a>
    </aside>

    <!-- Main Content Flow -->
    <main class="ud-main">
        
        <!-- Header -->
        <header class="ud-header">
            <div class="ud-mobile-menu-btn" id="mobile-menu-toggle">
                <i class="fa-solid fa-bars-staggered"></i>
            </div>
            
            <div class="ud-topbar-actions">
                <a href="{{ route('home') }}" class="ud-btn ud-btn-outline" style="padding: 8px 16px; font-size: 0.85rem; border-radius: 12px; border-color: rgba(0,0,0,0.1); color: var(--text-dark); text-decoration: none; display: flex; align-items: center; gap: 8px;" data-i18n="go_to_website">
                    <i class="fa-solid fa-earth-americas"></i> {{ __('dashboard.go_to_website') }}
                </a>
                <button class="ud-icon-btn" id="notif-toggle">
                    <i class="fa-regular fa-bell"></i>
                    <span class="ud-badge">{{ ($unreadCount ?? 0) > 0 ? (($unreadCount ?? 0) > 99 ? '99+' : $unreadCount) : '' }}</span>
                </button>
                <div class="ud-user-menu">
                    @if(Auth::user()->profile_image)
                        <img src="{{ asset(Auth::user()->profile_image) }}" alt="Profile" class="ud-avatar" style="object-fit: cover;">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'User') }}&background=D4A017&color=fff" alt="Profile" class="ud-avatar">
                    @endif
                </div>
            </div>

            <!-- Slide-in Notifications Panel -->
            <div id="ud-notif-panel" class="ud-notif-panel">
                <div style="padding: 20px; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center;">
                    <h4 style="margin: 0; font-size: 1.1rem;">{{ __('dashboard.notifications') }}</h4>
                    @if($unreadCount > 0)
                        <span style="background: var(--primary-light); color: var(--primary-dark); padding: 2px 8px; border-radius: 10px; font-size: 0.8rem; font-weight: 700;">{{ $unreadCount }} {{ __('dashboard.new') }}</span>
                    @endif
                </div>
                <div style="max-height: 350px; overflow-y: auto;">
                    @forelse($notifications as $notif)
                        <div class="ud-notif-item" style="opacity: {{ $notif->read ? '0.6' : '1' }};" data-notif-id="{{ $notif->id }}">
                            <div style="width: 40px; height: 40px; border-radius: 50%; background: {{ $notif->type === 'success' ? '#dcfce7' : ($notif->type === 'error' ? '#eef2ff' : '#e0f2fe') }}; color: {{ $notif->type === 'success' ? '#16a34a' : ($notif->type === 'error' ? '#6366f1' : '#0284c7') }}; display: flex; align-items: center; justify-content: center;">
                                <i class="fa-solid fa-{{ $notif->type === 'success' ? 'check-circle' : ($notif->type === 'error' ? 'info-circle' : 'info-circle') }}"></i>
                            </div>
                            <div style="flex: 1;">
                                <p style="margin: 0; font-size: 0.95rem; font-weight: 600; color: var(--text-dark);">{{ $notif->title }}</p>
                                <p style="margin: 0; font-size: 0.85rem; color: var(--text-muted);">{{ $notif->message }}</p>
                                <p style="margin: 5px 0 0 0; font-size: 0.75rem; color: #94a3b8;">{{ \Carbon\Carbon::parse($notif->created_at)->diffForHumans() }}</p>
                            </div>
                            <div style="display: flex; gap: 10px; align-items: center;">
                                @if(!$notif->read)
                                    <button class="mark-notif-read" data-id="{{ $notif->id }}" style="background: none; border: none; color: #0284c7; cursor: pointer; font-size: 0.8rem; font-weight: 600;">{{ __('dashboard.mark_as_read') }}</button>
                                @endif
                                <button class="delete-notif" data-id="{{ $notif->id }}" style="background: none; border: none; color: #64748b; cursor: pointer; font-size: 0.8rem; font-weight: 600;">{{ __('dashboard.delete') }}</button>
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
                <div style="padding: 16px; text-align: center; border-top: 1px solid var(--border-color);">
                    <button id="mark-all-read" style="background: none; border: none; color: var(--primary); text-decoration: none; font-size: 0.9rem; font-weight: 600; cursor: pointer;">{{ __('dashboard.mark_all_as_read') }}</button>
                </div>
                @endif
            </div>
        </header>

        <!-- Views Container -->
        <div class="ud-content">
            
            <!-- Global Notifications -->
            @if(session('success'))
                <div class="ud-alert ud-alert-success reveal">
                    <div class="ud-alert-icon"><i class="fa-solid fa-circle-check"></i></div>
                    <div class="ud-alert-body">
                        <h4>{{ __('dashboard.success') }}</h4>
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="ud-alert ud-alert-success reveal" style="border-color: rgba(99,102,241,0.25); background: rgba(99,102,241,0.06);">
                    <div class="ud-alert-icon" style="background: rgba(99,102,241,0.14); color: #4f46e5;"><i class="fa-solid fa-circle-info"></i></div>
                    <div class="ud-alert-body">
                        <h4 style="color: var(--text-dark);">Notice</h4>
                        <p style="color: var(--text-dark);">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="ud-alert ud-alert-success reveal" style="border-color: rgba(99,102,241,0.25); background: rgba(99,102,241,0.06);">
                    <div class="ud-alert-icon" style="background: rgba(99,102,241,0.14); color: #4f46e5;"><i class="fa-solid fa-circle-info"></i></div>
                    <div class="ud-alert-body">
                        <h4 style="color: var(--text-dark);">Please Review</h4>
                        <ul style="margin: 0; padding-left: 20px; font-size: 0.85rem; color: var(--text-dark);">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
            
            <!-- 1. Overview View -->
            <div id="dashboard-view" class="ud-view {{ !$selectedBooking ? 'active' : '' }}">
                
                <!-- Hero Welcome Section -->
                <div class="ud-hero-banner">
                    <div class="ud-hero-text">
                        <h1><span data-i18n="welcome_back">{{ __('dashboard.welcome_back') }}</span>, <span style="color: var(--primary);">{{ explode(' ', Auth::user()->name ?? 'User')[0] }}</span></h1>
                        <p data-i18n="your_premium_home_services">{{ __('dashboard.your_premium_home_services') }}</p>
                    </div>
                    <div class="ud-hero-profile">
                        <div class="ud-hero-avatar-wrap">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'User') }}&background=fff&color=D4A017">
                            <div class="ud-membership-badge" data-i18n="pro">{{ __('dashboard.pro') }}</div>
                        </div>
                        <div class="ud-hero-balance" onclick="openAddFundsModal()" style="cursor: pointer;" title="Click to add funds">
                            <p data-i18n="available_balance">{{ __('dashboard.available_balance') }}</p>
                            <h3 class="wallet-balance-display">Rs. {{ number_format($wallet->balance ?? 0, 2) }}</h3>
                        </div>
                        <button type="button" class="ud-icon-btn" onclick="openAddFundsModal()" title="Add Funds" style="background: rgba(255,255,255,0.2); color: white; border: none; cursor: pointer;">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>
                </div>

                <div class="ud-section-title" data-i18n="overview">{{ __('dashboard.overview') }}</div>

                <!-- Glassmorphism Stats Cards -->
                <div class="ud-stats-grid">
                    <div class="ud-stat-card">
                        <div class="ud-stat-top">
                            <div class="ud-stat-icon-wrap"><i class="fa-solid fa-calendar-check" style="color: #4f46e5;"></i></div>
                        </div>
                        <div class="ud-stat-info">
                            <h3>{{ $stats['total'] }}</h3>
                            <p data-i18n="total_bookings">{{ __('dashboard.total_bookings') }}</p>
                        </div>
                    </div>
                    <div class="ud-stat-card">
                        <div class="ud-stat-top">
                            <div class="ud-stat-icon-wrap"><i class="fa-solid fa-clock" style="color: #d97706;"></i></div>
                        </div>
                        <div class="ud-stat-info">
                            <h3>{{ $stats['pending'] }}</h3>
                            <p data-i18n="pending_bookings">{{ __('dashboard.pending_bookings') }}</p>
                        </div>
                    </div>
                    <div class="ud-stat-card">
                        <div class="ud-stat-top">
                            <div class="ud-stat-icon-wrap"><i class="fa-solid fa-check-double" style="color: #16a34a;"></i></div>
                        </div>
                        <div class="ud-stat-info">
                            <h3>{{ $stats['completed'] }}</h3>
                            <p data-i18n="completed_bookings">{{ __('dashboard.completed_bookings') }}</p>
                        </div>
                    </div>
                    <div class="ud-stat-card">
                        <div class="ud-stat-top">
                            <div class="ud-stat-icon-wrap"><i class="fa-solid fa-xmark" style="color: #64748b;"></i></div>
                        </div>
                        <div class="ud-stat-info">
                            <h3>{{ $stats['cancelled'] }}</h3>
                            <p data-i18n="cancelled_bookings">{{ __('dashboard.cancelled_bookings') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Booking History -->
                @if($recentBookings->count() > 0)
                <div style="margin-bottom: 20px;">
                    <div class="ud-section-title">{{ __('dashboard.recent_booking_history') }}</div>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
                        @foreach($recentBookings as $booking)
                            <div style="background: var(--bg-card); padding: 20px; border-radius: 16px; border: 1px solid var(--border-color);">
                                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px;">
                                    <div style="flex: 1;">
                                        <p style="font-weight: 700; color: var(--text-dark); margin:0;">{{ $booking->service->title }}</p>
                                        <p style="font-size: 0.85rem; color: var(--text-muted); margin:4px 0 0 0;">{{ $booking->provider->name }}</p>
                                    </div>
                                    <span class="status-badge st-{{ $booking->status }}">{{ ucwords(str_replace('_', ' ', $booking->status)) }}</span>
                                </div>
                                <div style="display: flex; gap: 16px; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 12px;">
                                    <span><i class="fa-solid fa-calendar"></i> {{ \Carbon\Carbon::parse($booking->booking_date)->format('M d, Y') }}</span>
                                    <span><i class="fa-solid fa-clock"></i> {{ $booking->booking_time }}</span>
                                </div>
                                <p style="font-weight: 700; color: #16a34a; margin:0;">Rs. {{ number_format($booking->total_price) }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- 2. Book Service View -->
            <div id="book-service-view" class="ud-view">
                <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 22px; padding: 32px;">
                    <div style="max-width: 860px; margin: 0 auto;">
                        <div style="display:flex; align-items:center; gap:14px; margin-bottom: 24px;">
                            <div style="width: 44px; height: 44px; border-radius: 14px; background: rgba(212,160,23,0.14); color: var(--primary); display:flex; align-items:center; justify-content:center;">
                                <i class="fa-solid fa-calendar-check" style="font-size: 1.2rem;"></i>
                            </div>
                            <div>
                                <h2 style="margin: 0; font-size: 1.9rem; font-weight: 900; letter-spacing: -0.6px;">{{ __('dashboard.book_professional') }}</h2>
                                <p style="margin: 4px 0 0 0; color: var(--text-muted); font-weight: 600;">Fill all details below and confirm your booking</p>
                            </div>
                        </div>

                        <form action="{{ route('bookings.store') }}" method="POST" enctype="multipart/form-data" id="dashboard-booking-form" style="display: flex; flex-direction: column; gap: 22px;">
                            @csrf

                            <!-- SECTION 1: PROVIDER + SERVICE + BUDGET -->
                            <div style="padding: 22px; border: 1px solid var(--border-color); border-radius: 18px; background: var(--bg-body);">
                                <div style="display:flex; align-items:center; gap: 10px; margin-bottom: 18px;">
                                    <span style="width: 32px; height: 32px; border-radius: 10px; background: rgba(212,160,23,0.14); color: var(--primary); display:inline-flex; align-items:center; justify-content:center;"><i class="fa-solid fa-user-tie" style="font-size: 0.9rem;"></i></span>
                                    <span style="font-weight: 900; font-size: 1.05rem; color: var(--text-dark);">Provider, Service &amp; Budget</span>
                                </div>

                                <div class="ud-form-group">
                                    <label style="display: block; margin-bottom: 8px; font-weight: 700; color: var(--text-dark);">{{ __('dashboard.choose_service_provider') }}</label>
                                    <select name="provider_id" id="db-provider-select" class="ud-form-control" style="font-size: 1rem; padding: 15px;" required>
                                        <option value="">{{ __('dashboard.select_professional') }}</option>
                                        @foreach($providers as $provider)
                                            @php
                                                $spProfile = $provider->serviceProvider;
                                                $spCats = [];
                                                if ($spProfile) {
                                                    if (method_exists($spProfile, 'getCategoriesAttribute')) {
                                                        $spCats = $spProfile->categories ?? [];
                                                    }
                                                    if (empty($spCats)) {
                                                        $raw = $spProfile->service_category ?? [];
                                                        if (is_string($raw)) {
                                                            $decoded = json_decode($raw, true);
                                                            $spCats = is_array($decoded) ? $decoded : (array)$decoded;
                                                        } elseif (is_array($raw)) {
                                                            $spCats = $raw;
                                                        }
                                                    }
                                                    $spCats = array_values(array_filter(array_map('trim', (array)$spCats)));
                                                }
                                                $spCatLabel = count($spCats) ? implode(' &amp; ', $spCats) : '';
                                            @endphp
                                            <option value="{{ $provider->id }}" data-services='@json($provider->serviceProvider->services ?? [])'>
                                                {{ $provider->name }} @if($spCatLabel) <span style="color: var(--text-muted);">({{ $spCatLabel }})</span>@endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div style="margin-top: 14px;">
                                    <label style="display: block; margin-bottom: 10px; font-weight: 800; color: var(--text-dark);">{{ __('dashboard.select_service') }}</label>
                                    <div id="db-services-grid" style="display:grid; grid-template-columns: 1fr; gap: 12px;"></div>
                                    <div id="db-services-empty" style="margin-top: 10px; padding: 14px; border-radius: 16px; border: 1px dashed var(--border-color); color: var(--text-muted); font-weight: 700; background: var(--bg-card); text-align: center;">
                                        Select a provider first to see available services.
                                    </div>
                                </div>

                                <div style="margin-top: 16px;">
                                    <label style="display: block; margin-bottom: 8px; font-weight: 800; color: var(--text-dark);">{{ __('dashboard.suggest_budget') }} <span style="font-weight: 600; color: var(--text-muted);">(Optional)</span></label>
                                    <div style="position: relative;">
                                        <span style="position:absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-weight: 900;">Rs.</span>
                                        <input type="number" name="offered_price" id="db-offered-price" class="ud-form-control" placeholder="{{ __('dashboard.enter_custom_budget') }}" style="padding: 15px 15px 15px 46px;">
                                    </div>
                                </div>
                            </div>

                            <!-- SECTION 2: DATE / TIME / PHOTO -->
                            <div style="padding: 22px; border: 1px solid var(--border-color); border-radius: 18px; background: var(--bg-body);">
                                <div style="display:flex; align-items:center; gap: 10px; margin-bottom: 18px;">
                                    <span style="width: 32px; height: 32px; border-radius: 10px; background: rgba(37,99,235,0.12); color: #2563eb; display:inline-flex; align-items:center; justify-content:center;"><i class="fa-regular fa-clock" style="font-size: 0.9rem;"></i></span>
                                    <span style="font-weight: 900; font-size: 1.05rem; color: var(--text-dark);">Date, Time &amp; Reference Photo</span>
                                </div>

                                <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px;">
                                    <div class="ud-form-group">
                                        <label style="display: block; margin-bottom: 8px; font-weight: 700; color: var(--text-dark);">{{ __('dashboard.scheduled_date') }}</label>
                                        <input type="date" name="booking_date" id="db-booking-date" class="ud-form-control" required min="{{ date('Y-m-d') }}" style="padding: 15px;">
                                    </div>
                                    <div class="ud-form-group">
                                        <label style="display: block; margin-bottom: 8px; font-weight: 700; color: var(--text-dark);">Booking Time</label>
                                        <div style="position: relative;">
                                            <input type="text" name="booking_time" id="db-booking-time" readonly class="ud-form-control" style="padding: 15px; padding-right: 48px; cursor: pointer;" value="09:00 AM" onclick="dbOpenClockPickerModal()">
                                            <button type="button" onclick="dbOpenClockPickerModal()" style="position:absolute; right: 10px; top: 50%; transform: translateY(-50%); width: 36px; height: 36px; border-radius: 12px; border: 1px solid var(--border-color); background: var(--bg-card); color: var(--text-muted); cursor:pointer;">
                                                <i class="fa-regular fa-clock"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="ud-form-group" style="margin-top: 6px;">
                                    <label style="display: block; margin-bottom: 8px; font-weight: 700; color: var(--text-dark);">Upload Reference Photo <span style="color: var(--text-muted); font-weight: 600;">(Optional)</span></label>
                                    <label style="display:block;">
                                        <div style="display:flex; align-items:center; justify-content:space-between; gap: 12px; width: 100%; padding: 14px; border-radius: 16px; border: 2px dashed rgba(0,0,0,0.18); background: var(--bg-card); cursor: pointer;">
                                            <div style="display:flex; align-items:center; gap: 10px; min-width: 0;">
                                                <div style="width: 38px; height: 38px; border-radius: 14px; background: rgba(37,99,235,0.10); color: #2563eb; display:flex; align-items:center; justify-content:center;">
                                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                                </div>
                                                <div style="min-width: 0;">
                                                    <div id="db-image-label" style="font-weight: 900; color: var(--text-dark); white-space: nowrap; overflow:hidden; text-overflow: ellipsis;">Tap to select image</div>
                                                    <div style="font-size: 0.82rem; color: var(--text-muted); font-weight: 700;">PNG/JPG &le; 5MB</div>
                                                </div>
                                            </div>
                                            <div style="font-size: 0.78rem; font-weight: 900; color: var(--text-muted);">Optional</div>
                                            <input type="file" name="image" id="db-image-input" class="hidden" accept="image/*">
                                        </div>
                                    </label>
                                    <div id="db-image-preview-wrap" style="display:none; margin-top: 12px;">
                                        <div style="display:flex; align-items:center; gap: 12px; padding: 12px; border-radius: 16px; border: 1px solid var(--border-color); background: var(--bg-card);">
                                            <img id="db-image-preview" alt="Selected image preview" style="width: 64px; height: 64px; border-radius: 16px; object-fit: cover; border: 1px solid var(--border-color);">
                                            <div style="flex: 1; min-width: 0;">
                                                <div id="db-image-filename" style="font-weight: 900; color: var(--text-dark); white-space: nowrap; overflow:hidden; text-overflow: ellipsis;">Selected image</div>
                                                <div style="font-size: 0.82rem; color: var(--text-muted); font-weight: 700;">Will be uploaded with your booking</div>
                                            </div>
                                            <button type="button" onclick="dbClearSelectedImage()" style="width: 42px; height: 42px; border-radius: 14px; border: 1px solid var(--border-color); background: var(--bg-card); color: var(--text-muted); cursor:pointer;">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- SECTION 3: ADDRESS + REQUIREMENTS -->
                            <div style="padding: 22px; border: 1px solid var(--border-color); border-radius: 18px; background: var(--bg-body);">
                                <div style="display:flex; align-items:center; gap: 10px; margin-bottom: 18px;">
                                    <span style="width: 32px; height: 32px; border-radius: 10px; background: rgba(16,185,129,0.12); color: #059669; display:inline-flex; align-items:center; justify-content:center;"><i class="fa-solid fa-location-dot" style="font-size: 0.9rem;"></i></span>
                                    <span style="font-weight: 900; font-size: 1.05rem; color: var(--text-dark);">Address &amp; Requirements</span>
                                </div>

                                <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px;">
                                    <div class="ud-form-group">
                                        <label style="display: block; margin-bottom: 8px; font-weight: 700; color: var(--text-dark);">{{ __('dashboard.city') }}</label>
                                        <input type="text" name="city" id="db-city" class="ud-form-control" value="{{ Auth::user()->city }}" placeholder="{{ __('dashboard.e_g_lahore') }}" required style="padding: 15px;">
                                    </div>
                                    <div class="ud-form-group">
                                        <label style="display: block; margin-bottom: 8px; font-weight: 700; color: var(--text-dark);">{{ __('dashboard.area') }}</label>
                                        <input type="text" name="area" id="db-area" class="ud-form-control" value="{{ Auth::user()->area }}" placeholder="{{ __('dashboard.e_g_gulberg') }}" required style="padding: 15px;">
                                    </div>
                                </div>

                                <div class="ud-form-group" style="margin-top: 2px;">
                                    <label style="display: block; margin-bottom: 8px; font-weight: 700; color: var(--text-dark);">Service Address</label>
                                    <textarea name="address" id="db-address" class="ud-form-control" placeholder="House #, Street #, Landmark..." style="min-height: 70px; border-radius: 16px;" required></textarea>
                                </div>

                                <button type="button" id="db-current-loc-btn" onclick="dbUseCurrentLocation()" style="margin-top: 4px; display:inline-flex; align-items:center; gap: 10px; padding: 10px 14px; border-radius: 999px; border: 1px solid rgba(0,0,0,0.10); background: rgba(212,160,23,0.10); color: var(--text-dark); font-weight: 900; cursor:pointer;">
                                    <i class="fa-solid fa-location-arrow" style="color: var(--primary);"></i> Use current location
                                </button>

                                <div class="ud-form-group" style="margin-top: 14px;">
                                    <label style="display: block; margin-bottom: 8px; font-weight: 700; color: var(--text-dark);">Describe your requirements <span style="color: var(--text-muted); font-weight: 600;">(Optional)</span></label>
                                    <textarea name="message" id="db-message" class="ud-form-control" placeholder="Tell us what needs fixing..." style="min-height: 110px; border-radius: 16px;"></textarea>
                                </div>
                            </div>

                            <!-- SECTION 4: PAYMENT METHOD -->
                            <div style="padding: 22px; border: 1px solid var(--border-color); border-radius: 18px; background: var(--bg-body);">
                                <div style="display:flex; align-items:center; gap: 10px; margin-bottom: 18px;">
                                    <span style="width: 32px; height: 32px; border-radius: 10px; background: rgba(79,70,229,0.12); color: #4f46e5; display:inline-flex; align-items:center; justify-content:center;"><i class="fa-solid fa-wallet" style="font-size: 0.9rem;"></i></span>
                                    <span style="font-weight: 900; font-size: 1.05rem; color: var(--text-dark);">Payment Method</span>
                                </div>

                                <div style="display:flex; flex-direction: column; gap: 12px;">
                                    <label style="display:flex; align-items:center; gap: 12px; padding: 14px; border-radius: 18px; border: 1px solid var(--border-color); background: var(--bg-card); cursor:pointer;">
                                        <input type="radio" name="payment_method" value="cash" checked onchange="dbUpdatePaymentUI()" style="width: 18px; height: 18px;">
                                        <div style="width: 42px; height: 42px; border-radius: 16px; background: rgba(22,163,74,0.12); color: #16a34a; display:flex; align-items:center; justify-content:center;">
                                            <i class="fa-solid fa-hand-holding-dollar"></i>
                                        </div>
                                        <div style="flex:1;">
                                            <div style="font-weight: 900; color: var(--text-dark);">Cash on Service</div>
                                            <div style="font-size: 0.82rem; color: var(--text-muted); font-weight: 700;">Pay after job completion</div>
                                        </div>
                                    </label>

                                    <label style="display:flex; align-items:center; gap: 12px; padding: 14px; border-radius: 18px; border: 1px solid var(--border-color); background: var(--bg-card); cursor:pointer;">
                                        <input type="radio" name="payment_method" value="card" onchange="dbUpdatePaymentUI()" style="width: 18px; height: 18px;">
                                        <div style="width: 42px; height: 42px; border-radius: 16px; background: rgba(79,70,229,0.12); color: #4f46e5; display:flex; align-items:center; justify-content:center;">
                                            <i class="fa-solid fa-credit-card"></i>
                                        </div>
                                        <div style="flex:1;">
                                            <div style="font-weight: 900; color: var(--text-dark);">Pay with Card (Wallet)</div>
                                            <div style="font-size: 0.82rem; color: var(--text-muted); font-weight: 700;">Pay from Fixify wallet balance</div>
                                        </div>
                                    </label>
                                </div>

                                <div id="db-demo-card-info" style="display:none; margin-top: 16px;">
                                    <div style="border-radius: 22px; padding: 18px; background: linear-gradient(135deg, #4f46e5, #9333ea, #db2777); color: #fff; box-shadow: 0 14px 40px rgba(79, 70, 229, 0.25); border: 1px solid rgba(255,255,255,0.12);">
                                        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom: 18px;">
                                            <div>
                                                <div style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.18em; opacity: 0.8; font-weight: 900;">Fixify Wallet Card</div>
                                                <div style="font-size: 0.85rem; font-weight: 900; opacity: 0.9; margin-top: 4px;">Demo Platform Card</div>
                                            </div>
                                            <i class="fa-solid fa-credit-card" style="font-size: 1.6rem; opacity: 0.9;"></i>
                                        </div>
                                        <div style="font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 1.15rem; font-weight: 900; letter-spacing: 0.18em; margin-bottom: 16px;">4111  1111  1111  1111</div>
                                        <div style="display:flex; justify-content:space-between; align-items:flex-end;">
                                            <div>
                                                <div style="font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.12em; opacity: 0.7; font-weight: 900;">Card Holder</div>
                                                <div style="font-size: 0.85rem; font-weight: 900;">FIXIFY PLATFORM</div>
                                            </div>
                                            <div style="display:flex; gap: 14px;">
                                                <div>
                                                    <div style="font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.12em; opacity: 0.7; font-weight: 900;">Expires</div>
                                                    <div style="font-size: 0.85rem; font-weight: 900;">12/30</div>
                                                </div>
                                                <div>
                                                    <div style="font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.12em; opacity: 0.7; font-weight: 900;">CVV</div>
                                                    <div style="font-size: 0.85rem; font-weight: 900;">123</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div style="margin-top: 10px; padding: 12px; border-radius: 16px; background: rgba(251,191,36,0.14); border: 1px solid rgba(251,191,36,0.30); color: #92400e; font-weight: 800; font-size: 0.86rem; display:flex; align-items:flex-start; gap: 10px;">
                                        <i class="fa-solid fa-circle-info" style="margin-top: 2px;"></i>
                                        <div>Use your wallet balance for this payment. Ensure sufficient balance before confirming.</div>
                                    </div>
                                    <div style="margin-top: 10px; padding: 12px; border-radius: 16px; background: var(--bg-card); border: 1px solid var(--border-color); display:flex; justify-content:space-between; align-items:center;">
                                        <div style="font-weight: 900; color: var(--text-muted);">Your current wallet balance:</div>
                                        <div style="font-weight: 900; color: var(--text-dark);">Rs. {{ number_format(auth()->user()->wallet->balance ?? 0, 2) }}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- SUBMIT -->
                            <div style="padding: 18px 22px; border: 1px solid var(--border-color); border-radius: 18px; background: linear-gradient(180deg, rgba(212,160,23,0.04), rgba(0,0,0,0)); display:flex; align-items:center; justify-content:space-between; gap: 14px; flex-wrap: wrap;">
                                <div style="min-width: 0;">
                                    <div style="font-size: 0.74rem; text-transform: uppercase; letter-spacing: 0.14em; font-weight: 800; color: var(--text-muted);">Ready to book?</div>
                                    <div style="font-size: 0.9rem; color: var(--text-dark); font-weight: 700;">By confirming, the provider will be notified instantly.</div>
                                </div>
                                <button type="submit" id="db-submit-btn" class="ud-btn ud-btn-primary" style="padding: 14px 22px; border-radius: 16px; font-weight: 900; font-size: 0.96rem;">
                                    Confirm Booking <i class="fa-solid fa-check-double" style="margin-left: 8px;"></i>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


            <!-- Clock Picker Modal -->
            <div id="db-clock-picker-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55); z-index:9999; align-items:center; justify-content:center;">
                <div style="background:#fff; border-radius:24px; padding:26px; width:92%; max-width:360px; box-shadow:0 24px 80px rgba(0,0,0,0.3);">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
                        <div style="font-size:1.1rem; font-weight:900; color:#111;">Select Time</div>
                        <button type="button" onclick="document.getElementById('db-clock-picker-modal').style.display='none'" style="width:36px; height:36px; border-radius:12px; border:1px solid #e5e7eb; background:#fff; cursor:pointer; color:#6b7280;">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                    <div style="background:#f8fafc; border-radius:20px; padding:22px; margin-bottom:18px;">
                        <div id="db-clock-display" style="font-size:2.6rem; font-weight:900; text-align:center; color:#111; letter-spacing:2px; margin-bottom:6px;">09:00</div>
                        <div style="display:flex; justify-content:center; gap:10px; margin-bottom:16px;">
                            <button type="button" id="db-clock-am-btn" onclick="dbSetClockPeriod('AM')" style="padding:8px 22px; border-radius:999px; border:2px solid #d4a017; background:#fff; color:#d4a017; font-weight:900; cursor:pointer;">AM</button>
                            <button type="button" id="db-clock-pm-btn" onclick="dbSetClockPeriod('PM')" style="padding:8px 22px; border-radius:999px; border:2px solid #e5e7eb; background:#fff; color:#6b7280; font-weight:900; cursor:pointer;">PM</button>
                        </div>
                        <div style="display:flex; justify-content:center; gap:14px; margin-bottom:14px;">
                            <button type="button" id="db-clock-hour-btn" onclick="dbSwitchClockView('hour')" style="padding:6px 18px; border-radius:14px; border:none; background:#d4a017; color:#fff; font-weight:900; cursor:pointer;">Hour</button>
                            <button type="button" id="db-clock-min-btn" onclick="dbSwitchClockView('minute')" style="padding:6px 18px; border-radius:14px; border:none; background:#e5e7eb; color:#4b5563; font-weight:900; cursor:pointer;">Minute</button>
                        </div>
                        <div id="db-clock-face-wrap" style="position:relative; width:240px; height:240px; margin:0 auto;">
                            <svg id="db-clock-face" viewBox="0 0 200 200" style="width:100%; height:100%;"></svg>
                        </div>
                    </div>
                    <div style="display:flex; gap:10px;">
                        <button type="button" onclick="document.getElementById('db-clock-picker-modal').style.display='none'" style="flex:1; padding:12px; border-radius:16px; border:1px solid #e5e7eb; background:#fff; color:#4b5563; font-weight:900; cursor:pointer;">Cancel</button>
                        <button type="button" onclick="dbConfirmClockTime()" style="flex:1; padding:12px; border-radius:16px; border:none; background:#d4a017; color:#fff; font-weight:900; cursor:pointer;">Confirm</button>
                    </div>
                </div>
            </div>

            <script>
                let dbClockView = 'hour';
                let dbClockHour = 9;
                let dbClockMinute = 0;
                let dbClockPeriod = 'AM';

                function dbUpdatePaymentUI() {
                    const method = document.querySelector('input[name="payment_method"]:checked').value;
                    const cardInfo = document.getElementById('db-demo-card-info');
                    if (method === 'card') {
                        cardInfo.style.display = 'block';
                    } else {
                        cardInfo.style.display = 'none';
                    }
                }

                function dbClearSelectedImage() {
                    const input = document.getElementById('db-image-input');
                    const previewWrap = document.getElementById('db-image-preview-wrap');
                    const preview = document.getElementById('db-image-preview');
                    const label = document.getElementById('db-image-label');
                    const filename = document.getElementById('db-image-filename');
                    input.value = '';
                    preview.src = '';
                    previewWrap.style.display = 'none';
                    label.textContent = 'Tap to select image';
                    filename.textContent = 'Selected image';
                }

                function dbUseCurrentLocation() {
                    const btn = document.getElementById('db-current-loc-btn');
                    if (!navigator.geolocation) {
                        alert('Geolocation not supported by your browser.');
                        return;
                    }
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin" style="color:#d4a017;"></i> Detecting...';
                    navigator.geolocation.getCurrentPosition(
                        async (pos) => {
                            try {
                                const resp = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${pos.coords.latitude}&lon=${pos.coords.longitude}&addressdetails=1`);
                                const data = await resp.json();
                                const addr = data.address || {};
                                if (addr.city || addr.town || addr.county) {
                                    document.getElementById('db-city').value = addr.city || addr.town || addr.county || '';
                                }
                                if (addr.suburb || addr.neighbourhood || addr.state_district) {
                                    document.getElementById('db-area').value = addr.suburb || addr.neighbourhood || addr.state_district || '';
                                }
                                if (data.display_name) {
                                    const parts = data.display_name.split(',').slice(0, 4).join(', ');
                                    document.getElementById('db-address').value = parts;
                                }
                            } catch (e) {
                                alert('Could not reverse-geocode your location. Please fill manually.');
                            }
                            btn.disabled = false;
                            btn.innerHTML = '<i class="fa-solid fa-location-arrow" style="color:#d4a017;"></i> Use current location';
                        },
                        (err) => {
                            alert('Location permission denied. Please fill address manually.');
                            btn.disabled = false;
                            btn.innerHTML = '<i class="fa-solid fa-location-arrow" style="color:#d4a017;"></i> Use current location';
                        },
                        { enableHighAccuracy: true, timeout: 10000 }
                    );
                }

                function dbValidateForm() {
                    const providerId = document.getElementById('db-provider-select').value;
                    if (!providerId) {
                        alert('Please select a service provider.');
                        document.getElementById('db-provider-select').focus();
                        return false;
                    }

                    const serviceRadios = document.querySelectorAll('input[name="service_id"]');
                    const selectedService = document.querySelector('input[name="service_id"]:checked');
                    if (!selectedService && serviceRadios.length > 0) {
                        serviceRadios[0].checked = true;
                    }

                    const bookingDate = document.getElementById('db-booking-date').value;
                    if (!bookingDate) {
                        alert('Please select a booking date.');
                        document.getElementById('db-booking-date').focus();
                        return false;
                    }

                    const bookingTime = document.getElementById('db-booking-time').value;
                    if (!bookingTime) {
                        alert('Please select a booking time.');
                        document.getElementById('db-booking-time').focus();
                        return false;
                    }

                    const city = document.getElementById('db-city').value.trim();
                    const area = document.getElementById('db-area').value.trim();
                    const address = document.getElementById('db-address').value.trim();

                    if (!city) {
                        alert('Please enter your city.');
                        document.getElementById('db-city').focus();
                        return false;
                    }
                    if (!area) {
                        alert('Please enter your area.');
                        document.getElementById('db-area').focus();
                        return false;
                    }
                    if (!address) {
                        alert('Please enter the full service address.');
                        document.getElementById('db-address').focus();
                        return false;
                    }

                    const method = document.querySelector('input[name="payment_method"]:checked').value;
                    if (method === 'card') {
                        const balance = parseFloat("{{ auth()->user()->wallet->balance ?? 0 }}");
                        const offered = parseFloat(document.getElementById('db-offered-price').value || '0');
                        if (offered > 0 && balance < offered) {
                            alert('Insufficient wallet balance. Please top up your wallet or choose Cash on Service.');
                            return false;
                        }
                    }

                    return true;
                }

                function dbOpenClockPickerModal() {
                    const modal = document.getElementById('db-clock-picker-modal');
                    modal.style.display = 'flex';
                    dbSwitchClockView('hour');
                    dbSetClockPeriod(dbClockPeriod);
                    dbDrawClockFace();
                }

                function dbSwitchClockView(view) {
                    dbClockView = view;
                    const hourBtn = document.getElementById('db-clock-hour-btn');
                    const minBtn = document.getElementById('db-clock-min-btn');
                    if (view === 'hour') {
                        hourBtn.style.background = '#d4a017';
                        hourBtn.style.color = '#fff';
                        minBtn.style.background = '#e5e7eb';
                        minBtn.style.color = '#4b5563';
                    } else {
                        minBtn.style.background = '#d4a017';
                        minBtn.style.color = '#fff';
                        hourBtn.style.background = '#e5e7eb';
                        hourBtn.style.color = '#4b5563';
                    }
                    dbDrawClockFace();
                }

                function dbSetClockPeriod(period) {
                    dbClockPeriod = period;
                    const amBtn = document.getElementById('db-clock-am-btn');
                    const pmBtn = document.getElementById('db-clock-pm-btn');
                    if (period === 'AM') {
                        amBtn.style.borderColor = '#d4a017';
                        amBtn.style.color = '#d4a017';
                        pmBtn.style.borderColor = '#e5e7eb';
                        pmBtn.style.color = '#6b7280';
                    } else {
                        pmBtn.style.borderColor = '#d4a017';
                        pmBtn.style.color = '#d4a017';
                        amBtn.style.borderColor = '#e5e7eb';
                        amBtn.style.color = '#6b7280';
                    }
                    dbUpdateClockDisplay();
                }

                function dbUpdateClockDisplay() {
                    const hh = String(dbClockHour).padStart(2, '0');
                    const mm = String(dbClockMinute).padStart(2, '0');
                    document.getElementById('db-clock-display').textContent = `${hh}:${mm}`;
                }

                function dbSelectClockNumber(val) {
                    if (dbClockView === 'hour') {
                        dbClockHour = val;
                    } else {
                        dbClockMinute = val;
                    }
                    dbUpdateClockDisplay();
                    dbDrawClockFace();
                }

                function dbDrawClockFace() {
                    const svg = document.getElementById('db-clock-face');
                    svg.innerHTML = '';
                    const cx = 100, cy = 100, r = 88;
                    const bgCircle = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
                    bgCircle.setAttribute('cx', cx);
                    bgCircle.setAttribute('cy', cy);
                    bgCircle.setAttribute('r', r);
                    bgCircle.setAttribute('fill', '#ffffff');
                    bgCircle.setAttribute('stroke', '#e5e7eb');
                    bgCircle.setAttribute('stroke-width', '2');
                    svg.appendChild(bgCircle);

                    const numbers = dbClockView === 'hour'
                        ? [12,1,2,3,4,5,6,7,8,9,10,11]
                        : [0,5,10,15,20,25,30,35,40,45,50,55];

                    numbers.forEach((num, i) => {
                        const angle = (i * 30 - 90) * Math.PI / 180;
                        const x = cx + (r - 26) * Math.cos(angle);
                        const y = cy + (r - 26) * Math.sin(angle);
                        const text = document.createElementNS('http://www.w3.org/2000/svg', 'text');
                        text.setAttribute('x', x);
                        text.setAttribute('y', y);
                        text.setAttribute('text-anchor', 'middle');
                        text.setAttribute('dominant-baseline', 'central');
                        text.setAttribute('font-weight', '900');
                        text.setAttribute('font-size', '12');
                        text.setAttribute('fill', '#4b5563');
                        text.setAttribute('style', 'cursor:pointer;');
                        text.textContent = String(num).padStart(dbClockView === 'minute' ? 2 : 1, '0');

                        const selected = dbClockView === 'hour'
                            ? (num === dbClockHour)
                            : (num === dbClockMinute);

                        if (selected) {
                            const dotCircle = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
                            dotCircle.setAttribute('cx', x);
                            dotCircle.setAttribute('cy', y);
                            dotCircle.setAttribute('r', '16');
                            dotCircle.setAttribute('fill', '#d4a017');
                            svg.appendChild(dotCircle);
                            text.setAttribute('fill', '#ffffff');
                        }

                        text.addEventListener('click', () => dbSelectClockNumber(num));
                        svg.appendChild(text);
                    });

                    const centerCircle = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
                    centerCircle.setAttribute('cx', cx);
                    centerCircle.setAttribute('cy', cy);
                    centerCircle.setAttribute('r', '5');
                    centerCircle.setAttribute('fill', '#d4a017');
                    svg.appendChild(centerCircle);
                }

                function dbConfirmClockTime() {
                    const hh = String(dbClockHour).padStart(2, '0');
                    const mm = String(dbClockMinute).padStart(2, '0');
                    document.getElementById('db-booking-time').value = `${hh}:${mm} ${dbClockPeriod}`;
                    document.getElementById('db-clock-picker-modal').style.display = 'none';
                }

                function dbRenderServices(services) {
                    const grid = document.getElementById('db-services-grid');
                    const empty = document.getElementById('db-services-empty');
                    grid.innerHTML = '';
                    if (!services || !services.length) {
                        empty.style.display = 'block';
                        return;
                    }
                    empty.style.display = 'none';
                    services.forEach((svc, idx) => {
                        const label = document.createElement('label');
                        label.style.cssText = 'display:flex; align-items:center; gap:14px; padding:16px; border-radius:18px; border:2px solid var(--border-color); background:var(--bg-card); cursor:pointer; transition:all 0.15s;';
                        label.innerHTML = `
                            <input type="radio" name="service_id" value="${svc.id}" ${idx === 0 ? 'checked' : ''} style="width:20px; height:20px; accent-color:#d4a017;">
                            <div style="flex:1; min-width:0;">
                                <div style="font-weight:900; color:var(--text-dark);">${svc.title || svc.name || 'Service'}</div>
                                ${svc.description ? `<div style="font-size:0.85rem; color:var(--text-muted); font-weight:600; margin-top:2px;">${svc.description}</div>` : ''}
                            </div>
                            ${svc.price ? `<div style="font-weight:900; color:var(--primary);">Rs. ${Number(svc.price).toLocaleString()}</div>` : ''}
                        `;
                        const radio = label.querySelector('input');
                        radio.addEventListener('change', () => {
                            document.querySelectorAll('#db-services-grid label').forEach(l => {
                                l.style.borderColor = 'var(--border-color)';
                                l.style.background = 'var(--bg-card)';
                            });
                            label.style.borderColor = '#d4a017';
                            label.style.background = 'rgba(212,160,23,0.06)';
                        });
                        if (idx === 0) {
                            label.style.borderColor = '#d4a017';
                            label.style.background = 'rgba(212,160,23,0.06)';
                        }
                        grid.appendChild(label);
                    });
                }

                document.addEventListener('DOMContentLoaded', () => {
                    const providerSelect = document.getElementById('db-provider-select');
                    if (providerSelect) {
                        providerSelect.addEventListener('change', (e) => {
                            const option = e.target.selectedOptions[0];
                            if (option && option.dataset.services) {
                                try {
                                    const services = JSON.parse(option.dataset.services);
                                    dbRenderServices(services);
                                } catch (err) {
                                    dbRenderServices([]);
                                }
                            } else {
                                dbRenderServices([]);
                            }
                        });
                    }

                    const imgInput = document.getElementById('db-image-input');
                    if (imgInput) {
                        imgInput.addEventListener('change', (e) => {
                            const file = e.target.files[0];
                            if (!file) return;
                            const label = document.getElementById('db-image-label');
                            const filename = document.getElementById('db-image-filename');
                            const previewWrap = document.getElementById('db-image-preview-wrap');
                            const preview = document.getElementById('db-image-preview');
                            label.textContent = file.name;
                            filename.textContent = file.name;
                            const reader = new FileReader();
                            reader.onload = (ev) => {
                                preview.src = ev.target.result;
                                previewWrap.style.display = 'block';
                            };
                            reader.readAsDataURL(file);
                        });
                    }

                    dbUpdatePaymentUI();
                    dbSetClockPeriod('AM');

                    const form = document.getElementById('dashboard-booking-form');
                    if (form) {
                        form.addEventListener('submit', (e) => {
                            if (!dbValidateForm()) {
                                e.preventDefault();
                                return;
                            }
                            const btn = document.getElementById('db-submit-btn');
                            if (btn) {
                                btn.disabled = true;
                                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin" style="margin-right:8px;"></i> Processing...';
                            }
                        });
                    }
                });
            </script>

            <!-- 3. Bookings View -->
            <div id="bookings-view" class="ud-view">
                <div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 16px;">
                    <div>
                        <h2 style="font-size: 1.8rem; margin-bottom: 6px; font-weight: 900; color: var(--text-dark);">My Bookings</h2>
                        <p style="color: var(--text-muted); margin: 0; font-weight: 600;">Track active, pending, and completed service bookings</p>
                    </div>

                    @php
                        $bActive = $myBookings->whereIn('status', ['accepted', 'on_the_way', 'in_progress', 'pending_confirmation', 'pending_payment', 'payment_submitted']);
                        $bPending = $myBookings->where('status', 'pending');
                        $bFinished = $myBookings->whereIn('status', ['completed', 'cancelled']);
                    @endphp

                    <!-- Booking Filter Tabs -->
                    <div style="display: flex; gap: 8px; flex-wrap: wrap; background: var(--bg-card); padding: 6px; border-radius: 16px; border: 1px solid var(--border-color);">
                        <button type="button" class="booking-tab-btn active" onclick="switchBookingTab('all', this)" style="padding: 8px 16px; border-radius: 12px; border: none; background: var(--primary); color: white; font-weight: 800; font-size: 0.85rem; cursor: pointer; transition: all 0.2s;">
                            All ({{ $myBookings->count() }})
                        </button>
                        <button type="button" class="booking-tab-btn" onclick="switchBookingTab('active', this)" style="padding: 8px 16px; border-radius: 12px; border: none; background: transparent; color: var(--text-dark); font-weight: 700; font-size: 0.85rem; cursor: pointer; transition: all 0.2s;">
                            <i class="fa-solid fa-spinner fa-spin" style="color: #2563eb; margin-right: 4px;"></i> Active ({{ $bActive->count() }})
                        </button>
                        <button type="button" class="booking-tab-btn" onclick="switchBookingTab('pending', this)" style="padding: 8px 16px; border-radius: 12px; border: none; background: transparent; color: var(--text-dark); font-weight: 700; font-size: 0.85rem; cursor: pointer; transition: all 0.2s;">
                            <i class="fa-solid fa-clock" style="color: #d97706; margin-right: 4px;"></i> Pending ({{ $bPending->count() }})
                        </button>
                        <button type="button" class="booking-tab-btn" onclick="switchBookingTab('finished', this)" style="padding: 8px 16px; border-radius: 12px; border: none; background: transparent; color: var(--text-dark); font-weight: 700; font-size: 0.85rem; cursor: pointer; transition: all 0.2s;">
                            <i class="fa-solid fa-circle-check" style="color: #16a34a; margin-right: 4px;"></i> Completed &amp; Cancelled ({{ $bFinished->count() }})
                        </button>
                    </div>
                </div>

                @if($myBookings->count() > 0)
                    <div id="booking-cards-container" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px;">
                        @foreach($myBookings as $booking)
                            @php
                                $tabGroup = 'finished';
                                if ($booking->status === 'pending') {
                                    $tabGroup = 'pending';
                                } elseif (in_array($booking->status, ['accepted', 'on_the_way', 'in_progress', 'pending_confirmation', 'pending_payment', 'payment_submitted'], true)) {
                                    $tabGroup = 'active';
                                }
                            @endphp
                            <div class="booking-card-item" data-group="{{ $tabGroup }}" style="background: var(--bg-card); padding: 22px; border-radius: 18px; border: 1px solid var(--border-color); transition: all 0.2s ease;">
                                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 16px;">
                                    <div style="min-width: 0; flex: 1; margin-right: 12px;">
                                        <p style="font-weight: 800; color: var(--text-dark); margin: 0; font-size: 1.05rem;">{{ $booking->service->title ?? 'Service' }}</p>
                                        <p style="font-size: 0.88rem; color: var(--text-muted); margin: 4px 0 0 0;">{{ $booking->provider->name ?? 'Provider' }}</p>
                                    </div>
                                    <span class="status-badge st-{{ $booking->status }}" style="flex-shrink: 0;">{{ ucwords(str_replace('_', ' ', $booking->status)) }}</span>
                                </div>

                                <div style="display: flex; flex-wrap: wrap; gap: 14px; margin-bottom: 16px; font-size: 0.85rem; color: var(--text-muted);">
                                    <span><i class="fa-solid fa-calendar" style="color: var(--primary);"></i> {{ \Carbon\Carbon::parse($booking->booking_date)->format('M d, Y') }}</span>
                                    <span><i class="fa-solid fa-clock" style="color: var(--primary);"></i> {{ $booking->booking_time }}</span>
                                </div>

                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; padding: 12px 14px; background: var(--bg-body); border-radius: 12px; border: 1px solid var(--border-color);">
                                    <span style="font-size: 0.78rem; color: var(--text-muted); font-weight: 700;">Total Amount</span>
                                    <span style="font-weight: 900; color: #16a34a; font-size: 1.05rem;">Rs. {{ number_format($booking->total_price ?? $booking->offered_price ?? 0) }}</span>
                                </div>

                                <a href="{{ route('bookings.show', $booking->id) }}" class="ud-btn ud-btn-primary" style="width: 100%; display: block; text-align: center; text-decoration: none; box-sizing: border-box; padding: 12px;">
                                    View Details &amp; Chat <i class="fa-solid fa-arrow-right" style="margin-left: 6px;"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>

                    <div id="booking-empty-tab-msg" style="display: none; text-align: center; padding: 60px 40px; background: var(--bg-card); border-radius: 22px; border: 1px dashed var(--border-color); margin-top: 10px;">
                        <i class="fa-solid fa-folder-open" style="font-size: 3rem; color: var(--border-color); margin-bottom: 16px;"></i>
                        <h4 style="color: var(--text-muted); margin-bottom: 6px; font-weight: 800;">No bookings in this category</h4>
                        <p style="color: var(--text-muted); margin: 0; font-size: 0.9rem;">You don't have any bookings matching this tab criteria.</p>
                    </div>
                @else
                    <div style="text-align: center; padding: 80px 40px; background: var(--bg-card); border-radius: 22px; border: 1px dashed var(--border-color);">
                        <i class="fa-solid fa-calendar-xmark" style="font-size: 3.5rem; color: var(--border-color); margin-bottom: 20px;"></i>
                        <h3 style="color: var(--text-muted); margin-bottom: 8px;">No bookings yet</h3>
                        <p style="color: var(--text-muted); margin-bottom: 24px;">Book your first professional service to get started!</p>
                        <a href="#" class="ud-btn ud-btn-primary" data-target="book-service-view">Book a Service</a>
                    </div>
                @endif
            </div>

            <script>
                function switchBookingTab(group, btn) {
                    document.querySelectorAll('.booking-tab-btn').forEach(b => {
                        b.style.background = 'transparent';
                        b.style.color = 'var(--text-dark)';
                        b.classList.remove('active');
                    });
                    btn.style.background = 'var(--primary)';
                    btn.style.color = 'white';
                    btn.classList.add('active');

                    let visibleCount = 0;
                    document.querySelectorAll('.booking-card-item').forEach(card => {
                        if (group === 'all' || card.dataset.group === group) {
                            card.style.display = 'block';
                            visibleCount++;
                        } else {
                            card.style.display = 'none';
                        }
                    });

                    const emptyMsg = document.getElementById('booking-empty-tab-msg');
                    if (emptyMsg) {
                        emptyMsg.style.display = (visibleCount === 0) ? 'block' : 'none';
                    }
                }
            </script>

            <!-- 4. Booking Detail View -->
            <div id="booking-detail-view" class="ud-view {{ $selectedBooking ? 'active' : '' }}">
                @if(isset($selectedBooking))
                    <div style="margin-bottom: 28px;">
                        <a href="{{ route('user.dashboard') }}" style="display: inline-flex; align-items: center; gap: 8px; color: var(--text-muted); font-weight: 700; font-size: 0.9rem; text-decoration: none; margin-bottom: 16px;">
                            <i class="fa-solid fa-arrow-left"></i> Back to Bookings
                        </a>
                        <div style="display: flex; justify-content: space-between; align-items: start; flex-wrap: wrap; gap: 16px;">
                            <div>
                                <h2 style="font-size: 1.8rem; margin: 0 0 6px 0;">Booking Details</h2>
                                <p style="color: var(--text-muted); margin: 0;">Booking ID: #{{ $selectedBooking->id }}</p>
                            </div>
                            <span class="status-badge st-{{ $selectedBooking->status }}" style="font-size: 0.85rem;">{{ ucwords(str_replace('_', ' ', $selectedBooking->status)) }}</span>
                        </div>
                    </div>

                    @php
                        $timelineIndex = 0;
                        if ($selectedBooking->status === 'pending') $timelineIndex = 0;
                        elseif ($selectedBooking->status === 'accepted') $timelineIndex = 1;
                        elseif ($selectedBooking->status === 'on_the_way') $timelineIndex = 2;
                        elseif (in_array($selectedBooking->status, ['in_progress', 'pending_confirmation'], true)) $timelineIndex = 3;
                        elseif (in_array($selectedBooking->status, ['pending_payment', 'payment_submitted'], true)) $timelineIndex = 4;
                        elseif ($selectedBooking->status === 'completed') $timelineIndex = 5;

                        $canChat = !in_array($selectedBooking->status, ['pending', 'rejected', 'cancelled'], true);
                    @endphp

                    @if(!in_array($selectedBooking->status, ['rejected', 'cancelled'], true))
                        <div class="tracking-timeline" style="margin-bottom: 22px;">
                            <div class="tracking-step {{ $timelineIndex > 0 ? 'done' : ($timelineIndex === 0 ? 'current' : '') }}">
                                <div class="step-dot"><i class="fa-solid fa-paper-plane"></i></div>
                                <span class="step-label">Requested</span>
                            </div>
                            <div class="tracking-step {{ $timelineIndex > 1 ? 'done' : ($timelineIndex === 1 ? 'current' : '') }}">
                                <div class="step-dot"><i class="fa-solid fa-check"></i></div>
                                <span class="step-label">Accepted</span>
                            </div>
                            <div class="tracking-step {{ $timelineIndex > 2 ? 'done' : ($timelineIndex === 2 ? 'current' : '') }}">
                                <div class="step-dot"><i class="fa-solid fa-car-side"></i></div>
                                <span class="step-label">On Way</span>
                            </div>
                            <div class="tracking-step {{ $timelineIndex > 3 ? 'done' : ($timelineIndex === 3 ? 'current' : '') }}">
                                <div class="step-dot"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                                <span class="step-label">Working</span>
                            </div>
                            <div class="tracking-step {{ $timelineIndex > 4 ? 'done' : ($timelineIndex === 4 ? 'current' : '') }}">
                                <div class="step-dot"><i class="fa-solid fa-wallet"></i></div>
                                <span class="step-label">Payment</span>
                            </div>
                            <div class="tracking-step {{ $timelineIndex > 5 ? 'done' : ($timelineIndex === 5 ? 'current' : '') }}">
                                <div class="step-dot"><i class="fa-solid fa-circle-check"></i></div>
                                <span class="step-label">Completed</span>
                            </div>
                        </div>
                    @endif

                    <div style="display: grid; grid-template-columns: 1fr 420px; gap: 22px; align-items: start;">
                        <div style="min-width: 0;">
                            <div style="background: var(--bg-card); border-radius: 20px; border: 1px solid var(--border-color); overflow: hidden;">
                                <div style="display: flex; align-items: center; gap: 12px; padding: 16px 18px; border-bottom: 1px solid var(--border-color); background: linear-gradient(180deg, rgba(212,160,23,0.10), rgba(212,160,23,0));">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($selectedBooking->provider->name ?? 'Provider') }}&background=D4A017&color=fff" alt="provider" style="width: 44px; height: 44px; border-radius: 16px; object-fit: cover; border: 2px solid rgba(212,160,23,0.35);">
                                    <div style="min-width: 0; flex: 1;">
                                        <p style="margin: 0; font-weight: 900; color: var(--text-dark); line-height: 1.1;">{{ $selectedBooking->provider->name ?? 'Professional' }}</p>
                                        <p style="margin: 4px 0 0 0; font-size: 0.8rem; color: var(--text-muted); font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                            {{ $selectedBooking->service->title ?? 'Service' }} · #{{ $selectedBooking->id }}
                                        </p>
                                    </div>
                                    <span class="status-badge st-{{ $selectedBooking->status }}" style="font-size: 0.72rem;">{{ ucwords(str_replace('_', ' ', $selectedBooking->status)) }}</span>
                                </div>

                                <div id="ud-chat-messages" style="height: 560px; overflow-y: auto; padding: 16px; background: var(--bg-soft); display: flex; flex-direction: column; gap: 10px;">
                                    @if(isset($selectedBooking->messages) && $selectedBooking->messages->count() > 0)
                                        @foreach($selectedBooking->messages as $msg)
                                            <div style="display: flex; justify-content: {{ $msg->sender_id === auth()->id() ? 'flex-end' : 'flex-start' }};">
                                                <div style="max-width: 82%; padding: 12px 14px; border-radius: 18px; background: {{ $msg->sender_id === auth()->id() ? 'var(--primary)' : 'var(--bg-card)' }}; color: {{ $msg->sender_id === auth()->id() ? 'white' : 'var(--text-dark)' }}; border: {{ $msg->sender_id === auth()->id() ? 'none' : '1px solid var(--border-color)' }};">
                                                    <div style="display: flex; justify-content: space-between; gap: 10px; align-items: baseline; margin-bottom: 6px;">
                                                        <span style="font-size: 0.72rem; font-weight: 900; opacity: 0.85;">{{ $msg->sender->name ?? 'User' }}</span>
                                                        <span style="font-size: 0.68rem; font-weight: 800; opacity: 0.65;">{{ \Carbon\Carbon::parse($msg->created_at)->format('g:i A') }}</span>
                                                    </div>
                                                    <div style="font-size: 0.92rem; font-weight: 600; line-height: 1.45; word-break: break-word;">{{ $msg->message }}</div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div style="margin: auto; text-align: center; padding: 28px 10px; color: var(--text-muted);">
                                            <div style="width: 58px; height: 58px; margin: 0 auto 12px; border-radius: 18px; background: rgba(212,160,23,0.12); color: var(--primary); display: flex; align-items: center; justify-content: center;">
                                                <i class="fa-solid fa-comments" style="font-size: 1.3rem;"></i>
                                            </div>
                                            <p style="margin: 0; font-weight: 800;">No messages yet</p>
                                            <p style="margin: 6px 0 0 0; font-size: 0.88rem; font-weight: 600;">Use chat to coordinate timing, address, and requirements.</p>
                                        </div>
                                    @endif
                                </div>

                                @if($canChat)
                                    <form method="POST" action="{{ route('messages.store', $selectedBooking->id) }}" style="display: flex; gap: 10px; padding: 14px; border-top: 1px solid var(--border-color); background: var(--bg-card);">
                                        @csrf
                                        <input type="text" name="message" required maxlength="2000" placeholder="Type a message..." style="flex: 1; min-width: 0; padding: 10px 14px; border-radius: 14px; border: 1px solid var(--border-color); background: var(--bg-body); color: var(--text-dark); font-weight: 700; outline: none;">
                                        <button type="submit" class="ud-btn ud-btn-primary" style="padding: 10px 16px; border-radius: 14px; font-weight: 900;">
                                            <i class="fa-solid fa-paper-plane"></i>
                                        </button>
                                    </form>
                                @else
                                    <div style="padding: 14px 16px; border-top: 1px solid var(--border-color); background: rgba(217,119,6,0.08); display: flex; gap: 10px; align-items: flex-start;">
                                        <div style="width: 40px; height: 40px; border-radius: 14px; background: rgba(217,119,6,0.15); color: #d97706; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                            <i class="fa-solid fa-lock"></i>
                                        </div>
                                        <div style="min-width: 0;">
                                            <p style="margin: 0; font-weight: 900; color: #92400e;">Chat locked</p>
                                            <p style="margin: 4px 0 0 0; font-size: 0.88rem; font-weight: 700; color: #b45309;">Provider ko booking accept karne dein, phir aap messages send kar sakte hain.</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div style="min-width: 0;">
                            <div style="background: var(--bg-card); padding: 22px; border-radius: 20px; border: 1px solid var(--border-color); margin-bottom: 18px;">
                                <div style="display: grid; grid-template-columns: 1fr; gap: 12px; margin-bottom: 18px;">
                                    <div style="display: flex; justify-content: space-between; gap: 10px; align-items: baseline;">
                                        <p style="margin: 0; font-weight: 900; font-size: 1.05rem; color: var(--text-dark);">{{ $selectedBooking->service->title ?? 'Service' }}</p>
                                        <p style="margin: 0; font-weight: 900; color: #16a34a;">Rs. {{ number_format($selectedBooking->total_price ?? 0) }}</p>
                                    </div>
                                    <p style="margin: 0; font-size: 0.85rem; color: var(--text-muted); font-weight: 700;">
                                        <i class="fa-solid fa-calendar" style="color: var(--primary); margin-right: 6px;"></i>{{ \Carbon\Carbon::parse($selectedBooking->booking_date)->format('M d, Y') }} · {{ $selectedBooking->booking_time }}
                                    </p>
                                </div>

                                <div style="display: grid; grid-template-columns: 1fr; gap: 10px;">
                                    <div style="background: var(--bg-soft); padding: 12px 14px; border-radius: 14px; border: 1px solid var(--border-color);">
                                        <p style="margin: 0 0 6px 0; font-size: 0.72rem; color: var(--text-muted); font-weight: 800; text-transform: uppercase;">Address</p>
                                        <p style="margin: 0; font-weight: 700; font-size: 0.92rem; color: var(--text-dark); line-height: 1.5;">{{ $selectedBooking->address }}</p>
                                    </div>
                                    <div style="background: var(--bg-soft); padding: 12px 14px; border-radius: 14px; border: 1px solid var(--border-color);">
                                        <p style="margin: 0 0 6px 0; font-size: 0.72rem; color: var(--text-muted); font-weight: 800; text-transform: uppercase;">Location</p>
                                        <p style="margin: 0; font-weight: 800;">{{ $selectedBooking->area ?? 'N/A' }}, {{ $selectedBooking->city ?? 'N/A' }}</p>
                                    </div>
                                    <div style="background: var(--bg-soft); padding: 12px 14px; border-radius: 14px; border: 1px solid var(--border-color);">
                                        <p style="margin: 0 0 6px 0; font-size: 0.72rem; color: var(--text-muted); font-weight: 800; text-transform: uppercase;">Payment</p>
                                        <p style="margin: 0; font-weight: 800; text-transform: capitalize;">{{ $selectedBooking->payment_method }} ({{ $selectedBooking->payment_status }})</p>
                                    </div>
                                    <div style="background: var(--bg-soft); padding: 12px 14px; border-radius: 14px; border: 1px solid var(--border-color);">
                                        <p style="margin: 0 0 6px 0; font-size: 0.72rem; color: var(--text-muted); font-weight: 800; text-transform: uppercase;">Requirements</p>
                                        <p style="margin: 0; font-weight: 700; font-size: 0.92rem; line-height: 1.5;">{{ $selectedBooking->message ?: 'No notes.' }}</p>
                                    </div>
                                </div>

                                @if($selectedBooking->image)
                                    <div style="margin-top: 14px;">
                                        <p style="margin: 0 0 8px 0; font-size: 0.72rem; color: var(--text-muted); font-weight: 800; text-transform: uppercase;">Attachment</p>
                                        <img src="{{ asset($selectedBooking->image) }}" style="width: 100%; max-height: 220px; object-fit: contain; border-radius: 14px; border: 1px solid var(--border-color); background: #000;">
                                    </div>
                                @endif
                            </div>

                            @if($selectedBooking->status === 'pending_confirmation' || $selectedBooking->status === 'pending_payment')
                                @php
                                    $payablePrice = $selectedBooking->offered_price ?? $selectedBooking->total_price ?? 0;
                                    if($payablePrice <= 0 && $selectedBooking->service) {
                                        $payablePrice = $selectedBooking->service->price ?? 1000;
                                    }
                                    $userBalance = $wallet->balance ?? 0;
                                    $hasBalance = $userBalance >= $payablePrice;
                                @endphp
                                <div style="margin-bottom: 18px; padding: 18px; background: var(--bg-card); border: 2px solid rgba(22,163,74,0.45); border-radius: 20px;">
                                    <div style="text-align: center; margin-bottom: 14px;">
                                        <span style="background: #dcfce7; color: #16a34a; font-weight: 900; padding: 4px 12px; border-radius: 999px; font-size: 0.78rem; display: inline-flex; align-items: center; gap: 6px;">
                                            <i class="fa-solid fa-circle-check"></i> Job Completed
                                        </span>
                                        <p style="margin: 10px 0 0 0; font-weight: 900; color: var(--text-dark);">Payment Required</p>
                                        <p style="margin: 6px 0 0 0; color: var(--text-muted); font-weight: 700;">Total: <span style="color: var(--primary); font-weight: 900;">Rs. {{ number_format($payablePrice, 2) }}</span></p>
                                    </div>

                                    <div style="background: var(--bg-soft); padding: 12px 14px; border-radius: 14px; border: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 12px;">
                                        <div>
                                            <p style="margin: 0; font-size: 0.76rem; color: var(--text-muted); font-weight: 800;">Wallet Balance</p>
                                            <p style="margin: 2px 0 0 0; font-weight: 900; font-size: 1.05rem; color: {{ $hasBalance ? '#16a34a' : '#6366f1' }};">Rs. {{ number_format($userBalance, 2) }}</p>
                                        </div>
                                        @if(!$hasBalance)
                                            <span style="font-size: 0.78rem; color: #4f46e5; font-weight: 800;">Shortage: Rs. {{ number_format($payablePrice - $userBalance, 2) }}</span>
                                        @endif
                                    </div>

                                    @if($hasBalance)
                                        <button type="button" id="pay-wallet-btn-{{ $selectedBooking->id }}" onclick="payBookingViaWallet({{ $selectedBooking->id }}, {{ $payablePrice }})" class="ud-btn ud-btn-primary" style="width: 100%; padding: 13px; font-weight: 900;">
                                            <i class="fa-solid fa-wallet" style="margin-right: 6px;"></i> Pay from Wallet
                                        </button>
                                    @else
                                        <button type="button" onclick="openAddFundsModal({{ ceil($payablePrice - $userBalance) }})" class="ud-btn" style="width: 100%; padding: 13px; background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; font-weight: 900; border: none; border-radius: 14px; cursor: pointer;">
                                            <i class="fa-solid fa-plus-circle" style="margin-right: 6px;"></i> Add Funds via Card
                                        </button>
                                    @endif
                                </div>
                            @elseif($selectedBooking->status === 'payment_submitted')
                                <div style="margin-bottom: 18px; padding: 16px; background: #eff6ff; border: 1px dashed #1d4ed8; border-radius: 18px; text-align: center;">
                                    <p style="color: #1d4ed8; font-weight: 900; margin: 0;"><i class="fa-solid fa-hourglass-half"></i> Payment submitted. Waiting for provider to confirm.</p>
                                </div>
                            @elseif($selectedBooking->status === 'completed')
                                @if($selectedBooking->review)
                                    <div style="margin-bottom: 18px; background: #dcfce7; border: 1px solid #22c55e; border-radius: 20px; padding: 18px; text-align: center;">
                                        <p style="margin: 0 0 8px 0; font-weight: 900; color: #16a34a;"><i class="fa-solid fa-circle-check"></i> Review Submitted</p>
                                        <div style="color: #f59e0b; font-size: 1.25rem; margin-bottom: 8px;">
                                            @for($i=1; $i<=5; $i++)
                                                @if($i <= $selectedBooking->review->rating)
                                                    <i class="fa-solid fa-star"></i>
                                                @else
                                                    <i class="fa-regular fa-star"></i>
                                                @endif
                                            @endfor
                                        </div>
                                        @if($selectedBooking->review->comment)
                                            <p style="margin: 0; color: #166534; font-weight: 700; font-size: 0.92rem; line-height: 1.5;">{{ $selectedBooking->review->comment }}</p>
                                        @endif
                                    </div>
                                @else
                                    <div style="margin-bottom: 18px; padding: 18px; background: linear-gradient(180deg, rgba(212,160,23,0.08), rgba(212,160,23,0)); border: 1px solid rgba(212,160,23,0.25); border-radius: 20px;">
                                        <p style="margin: 0 0 10px 0; font-weight: 900; color: var(--text-dark); text-align: center;">Leave a review for {{ $selectedBooking->provider->name ?? 'the provider' }}</p>
                                        <a href="{{ route('bookings.show', $selectedBooking->id) }}" class="ud-btn ud-btn-primary" style="width: 100%; display: block; text-align: center; text-decoration: none; box-sizing: border-box;">
                                            <i class="fa-solid fa-pen-to-square" style="margin-right: 6px;"></i> Leave a Review
                                        </a>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>

                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            const box = document.getElementById('ud-chat-messages');
                            if (box) box.scrollTop = box.scrollHeight;
                        });
                    </script>
                @else
                    <div style="text-align: center; padding: 80px 40px;">
                        <i class="fa-solid fa-comment-dots" style="font-size: 3.5rem; color: var(--border-color); margin-bottom: 20px;"></i>
                        <h3 style="color: var(--text-muted); margin-bottom: 8px;">No booking selected</h3>
                        <p style="color: var(--text-muted); margin-bottom: 24px;">Select a booking from My Bookings to view details and messages.</p>
                        <a href="#" class="ud-btn ud-btn-primary" data-target="bookings-view">View My Bookings</a>
                    </div>
                @endif
            </div>

            <!-- 5. Reviews View -->
            <div id="reviews-view" class="ud-view">
                <div style="margin-bottom: 30px;">
                    <h2 style="font-size: 1.8rem; margin-bottom: 8px;">My Reviews</h2>
                    <p style="color: var(--text-muted);">Share feedback and view past reviews</p>
                </div>

                @if($pendingReviews->count() > 0)
                    <div style="margin-bottom: 40px;">
                        <h4 style="font-size: 1.1rem; color: #d97706; margin-bottom: 20px;"><i class="fa-solid fa-hourglass-half"></i> Pending Reviews ({{ $pendingReviews->count() }})</h4>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px;">
                            @foreach($pendingReviews as $booking)
                                <div style="background: var(--bg-card); padding: 20px; border-radius: 16px; border: 1px solid var(--border-color);">
                                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
                                        <div style="min-width: 0; flex: 1; margin-right: 12px;">
                                            <p style="font-weight: 700; color: var(--text-dark); margin: 0;">{{ $booking->service->title ?? 'Service' }}</p>
                                            <p style="font-size: 0.85rem; color: var(--text-muted); margin: 4px 0 0 0;">{{ $booking->provider->name ?? 'Provider' }}</p>
                                        </div>
                                        <span style="background: #fef3c7; color: #d97706; padding: 4px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 700; flex-shrink: 0;">Pending</span>
                                    </div>
                                    <div style="display: flex; gap: 10px; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 15px; flex-wrap: wrap;">
                                        <span><i class="fa-solid fa-calendar"></i> {{ \Carbon\Carbon::parse($booking->booking_date)->format('M d, Y') }}</span>
                                        <span><i class="fa-solid fa-clock"></i> {{ $booking->booking_time }}</span>
                                    </div>
                                    <a href="{{ route('bookings.show', $booking->id) }}" class="ud-btn ud-btn-primary" style="width: 100%; display: block; text-align: center; text-decoration: none; box-sizing: border-box;">Leave a Review</a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($submittedReviews->count() > 0)
                    <div>
                        <h4 style="font-size: 1.1rem; color: #16a34a; margin-bottom: 20px;"><i class="fa-solid fa-circle-check"></i> Submitted Reviews ({{ $submittedReviews->count() }})</h4>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 20px;">
                            @foreach($submittedReviews as $booking)
                                <div style="background: var(--bg-card); padding: 20px; border-radius: 16px; border: 1px solid var(--border-color);">
                                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
                                        <div style="min-width: 0; flex: 1; margin-right: 12px;">
                                            <p style="font-weight: 700; color: var(--text-dark); margin: 0;">{{ $booking->service->title ?? 'Service' }}</p>
                                            <p style="font-size: 0.85rem; color: var(--text-muted); margin: 4px 0 0 0;">{{ $booking->provider->name ?? 'Provider' }}</p>
                                        </div>
                                        <span style="background: #dcfce7; color: #16a34a; padding: 4px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 700; flex-shrink: 0;">Submitted</span>
                                    </div>
                                    <div style="margin-bottom: 10px; color: #f59e0b;">
                                        @for($i=1; $i<=5; $i++)
                                            @if($i <= $booking->review->rating)
                                                <i class="fa-solid fa-star"></i>
                                            @else
                                                <i class="fa-regular fa-star"></i>
                                            @endif
                                        @endfor
                                        <span style="font-weight: 700; margin-left: 5px;">{{ $booking->review->rating }}/5</span>
                                    </div>
                                    @if($booking->review->title)
                                        <p style="font-weight: 700; color: var(--text-dark); margin-bottom: 8px;">{{ $booking->review->title }}</p>
                                    @endif
                                    @if($booking->review->comment)
                                        <p style="font-size: 0.9rem; color: var(--text-muted); margin: 0;">{{ $booking->review->comment }}</p>
                                    @endif
                                    <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 15px;"><i class="fa-solid fa-calendar"></i> Reviewed on {{ \Carbon\Carbon::parse($booking->review->created_at)->format('M d, Y') }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($userBookings->count() === 0)
                    <div style="text-align: center; padding: 60px; background: var(--bg-card); border-radius: 20px; border: 1px dashed var(--border-color);">
                        <i class="fa-solid fa-star" style="font-size: 3rem; color: var(--border-color); margin-bottom: 20px;"></i>
                        <h4 style="color: var(--text-muted);">No reviews yet</h4>
                        <p style="color: var(--text-muted);">Complete a booking to leave a review for your service provider!</p>
                    </div>
                @endif
            </div>

            <!-- 6. Wallet View -->
            <div id="wallet-view" class="ud-view">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-bottom: 40px; align-items: start;">
                    <div class="ud-hero-profile" style="flex-direction: column; align-items: flex-start; gap: 10px; padding: 32px; height: auto;">
                        <p style="margin: 0; opacity: 0.8; font-size: 1.1rem;">Total Wallet Balance</p>
                        <h2 class="wallet-balance-display" style="font-size: 3rem; margin: 0; font-weight: 700;">Rs. {{ number_format($wallet->balance ?? 0, 2) }}</h2>
                        <div style="margin-top: 24px; width: 100%;">
                            <button type="button" onclick="openAddFundsModal()" class="ud-btn" style="background: rgba(255,255,255,0.25); color: white; width: 100%; font-weight: 700; border: 1px solid rgba(255,255,255,0.4);"><i class="fa-solid fa-plus-circle" style="margin-right: 6px;"></i> Add Funds via Card</button>
                        </div>
                    </div>

                    <div class="ud-card" style="margin-bottom: 0;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
                            <h4 style="margin: 0; font-weight: 700;"><i class="fa-solid fa-receipt" style="color: var(--primary); margin-right: 8px;"></i> Transaction History</h4>
                            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                <span style="display:inline-flex; align-items:center; gap:6px; padding: 4px 10px; border-radius: 999px; background: #dcfce7; color: #16a34a; font-size: 0.72rem; font-weight: 700;"><i class="fa-solid fa-plus"></i> Top-Up</span>
                                <span style="display:inline-flex; align-items:center; gap:6px; padding: 4px 10px; border-radius: 999px; background: #e0e7ff; color: #4f46e5; font-size: 0.72rem; font-weight: 700;"><i class="fa-solid fa-credit-card"></i> Payment</span>
                                <span style="display:inline-flex; align-items:center; gap:6px; padding: 4px 10px; border-radius: 999px; background: #dbeafe; color: #2563eb; font-size: 0.72rem; font-weight: 700;"><i class="fa-solid fa-hand-holding-dollar"></i> Received</span>
                                <span style="display:inline-flex; align-items:center; gap:6px; padding: 4px 10px; border-radius: 999px; background: #fef3c7; color: #d97706; font-size: 0.72rem; font-weight: 700;"><i class="fa-solid fa-arrow-up-from-bracket"></i> Withdrawal</span>
                            </div>
                        </div>
                        @if(isset($transactions) && $transactions->count() > 0)
                            <div style="overflow-x: auto;">
                                @foreach($transactions as $tx)
                                    @php
                                        $catColor = $tx->category_color;
                                        $statusBadge = $tx->status_badge;
                                    @endphp
                                    <div class="ud-tx-row" style="display: grid; grid-template-columns: auto 1fr auto; gap: 14px; align-items: center; padding: 16px 0; border-bottom: 1px solid var(--border-color);">
                                        <div style="width: 48px; height: 48px; border-radius: 14px; background: {{ $catColor['bg'] }}; border: 1px solid {{ $catColor['border'] }}; color: {{ $catColor['text'] }}; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                            <i class="{{ $tx->category_icon }}" style="font-size: 1.1rem;"></i>
                                        </div>
                                        <div style="min-width: 0;">
                                            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-bottom: 4px;">
                                                <p style="margin: 0; font-weight: 700; color: var(--text-dark); font-size: 0.92rem;">{{ $tx->category_label }}</p>
                                                <span style="display: inline-flex; align-items: center; gap: 4px; padding: 2px 8px; border-radius: 999px; background: {{ $statusBadge['bg'] }}; color: {{ $statusBadge['text'] }}; font-size: 0.7rem; font-weight: 700;">
                                                    <i class="{{ $statusBadge['icon'] }}"></i> {{ $statusBadge['label'] }}
                                                </span>
                                            </div>
                                            <p style="margin: 0 0 4px 0; font-size: 0.82rem; color: var(--text-muted); line-height: 1.4;">{{ $tx->description }}</p>
                                            <div style="display: flex; flex-wrap: wrap; gap: 12px; font-size: 0.75rem; color: var(--text-muted);">
                                                @if($tx->payment_method)
                                                    <span><i class="fa-solid fa-money-bill-wave" style="color: var(--primary);"></i> {{ $tx->payment_method }}</span>
                                                @endif
                                                <span><i class="fa-regular fa-calendar" style="color: var(--primary);"></i> {{ $tx->date_label }}</span>
                                                <span><i class="fa-regular fa-clock" style="color: var(--primary);"></i> {{ $tx->time_label }}</span>
                                                <span><i class="fa-solid fa-hashtag" style="color: var(--primary);"></i> {{ $tx->transaction_id }}</span>
                                            </div>
                                        </div>
                                        <div style="text-align: right; flex-shrink: 0;">
                                            <h4 style="margin: 0 0 4px 0; color: {{ $tx->amount_color }}; font-weight: 800; font-size: 1.05rem; white-space: nowrap;">
                                                {{ $tx->amount_signed }}
                                            </h4>
                                            @if($tx->booking_id)
                                                <p style="margin: 0; font-size: 0.72rem; color: var(--text-muted);">Booking #{{ $tx->booking_id }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div style="text-align: center; padding: 60px 20px; color: var(--text-muted); background: var(--bg-body); border-radius: 16px; border: 1px dashed var(--border-color);">
                                <i class="fa-solid fa-receipt" style="font-size: 3rem; margin-bottom: 16px; opacity: 0.4; color: var(--primary);"></i>
                                <h4 style="margin: 0 0 8px 0; font-weight: 700; color: var(--text-dark);">No Transactions Found</h4>
                                <p style="margin: 0; font-weight: 500; font-size: 0.9rem;">Your wallet transaction history will appear here once you make a top-up, payment, or withdrawal.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- 6. Professional Settings View -->
            <div id="profile-view" class="ud-view">
                <div class="ud-settings-layout">
                    
                    <!-- Settings Inner Sidebar -->
                    <div class="ud-settings-sidebar">
                        <div class="ud-settings-nav-item active" data-section="set-account" data-i18n="account_profile">
                            <i class="fa-solid fa-user"></i> {{ __('dashboard.account_profile') }}
                        </div>
                        <div class="ud-settings-nav-item" data-section="set-security" data-i18n="security_password">
                            <i class="fa-solid fa-shield-halved"></i> {{ __('dashboard.security_password') }}
                        </div>
                        <div class="ud-settings-nav-item" data-section="set-notifications" data-i18n="notifications_center">
                            <i class="fa-solid fa-bell"></i> {{ __('dashboard.notifications_center') }}
                        </div>
                        <div class="ud-settings-nav-item" data-section="set-billing" data-i18n="billing_payments">
                            <i class="fa-solid fa-credit-card"></i> {{ __('dashboard.billing_payments') }}
                        </div>
                        <div class="ud-settings-nav-item" data-section="set-preferences" data-i18n="app_preferences">
                            <i class="fa-solid fa-sliders"></i> {{ __('dashboard.app_preferences') }}
                        </div>
                    </div>

                    <!-- Settings Content Area -->
                    <div class="ud-settings-content-area">
                        
                        <!-- Account Profile Section -->
                        <div id="set-account" class="ud-settings-section active">
                            <div class="ud-settings-header">
                                <h3 data-i18n="account_profile">Account Profile</h3>
                                <p data-i18n="account_profile_desc">Update your personal information and public avatar.</p>
                            </div>
                            
                            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="user-profile-form" onsubmit="event.preventDefault(); return false;">
                                @csrf
                                <div style="display: flex; align-items: center; gap: 30px; margin-bottom: 40px;">
                                    @if(Auth::user()->profile_image)
                                        <img src="{{ asset(Auth::user()->profile_image) }}" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover;" id="profile-preview-img">
                                    @else
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'User') }}&background=D4A017&color=fff" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover;" id="profile-preview-img">
                                    @endif
                                    <div>
                                        <input type="file" id="profile-file-input" name="profile_image" accept="image/*" style="display: none;">
                                        <button type="button" class="ud-btn ud-btn-outline" style="padding: 8px 16px; font-size: 0.85rem;" onclick="document.getElementById('profile-file-input').click()" data-i18n="upload_new">
                                            <i class="fa-solid fa-upload"></i> Upload New
                                        </button>
                                        <p style="margin: 8px 0 0 0; font-size: 0.8rem; color: var(--text-muted);">JPG, JPEG or PNG. Max size of 2MB</p>
                                    </div>
                                </div>

                                <div class="ud-form-group">
                                    <label data-i18n="full_name">Full Name</label>
                                    <input type="text" name="name" class="ud-form-control" value="{{ Auth::user()->name }}" required>
                                </div>
                                <div class="ud-form-group">
                                    <label data-i18n="email_address">Email Address</label>
                                    <input type="email" name="email" class="ud-form-control" value="{{ Auth::user()->email ?? 'user@example.com' }}" required>
                                </div>
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                                    <div class="ud-form-group">
                                        <label data-i18n="phone_number">Phone Number</label>
                                        <input type="text" name="phone" class="ud-form-control" value="{{ Auth::user()->phone }}" data-i18n-placeholder="ph_phone" placeholder="03XXXXXXXXX" required>
                                    </div>
                                    <div class="ud-form-group">
                                        <label data-i18n="city">City</label>
                                        <select name="city" class="ud-form-control" required style="background: var(--bg-card); border: 1px solid var(--border-color); color: var(--text-dark);">
                                            <option value="" data-i18n="select_city">Select city</option>
                                            @foreach(['Karachi', 'Lahore', 'Islamabad', 'Rawalpindi', 'Faisalabad', 'Peshawar', 'Quetta', 'Multan', 'Other'] as $c)
                                                <option value="{{ $c }}" {{ Auth::user()->city === $c ? 'selected' : '' }}>{{ $c }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="ud-form-group">
                                    <label data-i18n="area_locality">Area / Locality</label>
                                    <input type="text" name="area" class="ud-form-control" value="{{ Auth::user()->area }}" data-i18n-placeholder="ph_area" placeholder="e.g. DHA, Gulberg">
                                </div>
                                <div class="ud-form-group">
                                    <label data-i18n="full_address">Full Address</label>
                                    <textarea name="address" class="ud-form-control" style="min-height: 80px; padding: 12px; font-family: inherit;" data-i18n-placeholder="ph_address" placeholder="Your complete address...">{{ Auth::user()->address }}</textarea>
                                </div>
                                <button type="submit" class="ud-btn ud-btn-primary" style="margin-top: 10px;" data-i18n="save_changes">Save Profile Changes</button>
                            </form>
                        </div>

                        <!-- Security Section -->
                        <div id="set-security" class="ud-settings-section">
                            <div class="ud-settings-header">
                                <h3 data-i18n="security_password">Security & Password</h3>
                                <p data-i18n="security_password_desc">Manage your password and secure your account.</p>
                            </div>
                            <form id="user-change-password-form" action="{{ route('profile.change-password') }}" method="POST">
                                @csrf
                                <div class="ud-form-group">
                                    <label data-i18n="current_password">Current Password</label>
                                    <input type="password" name="current_password" class="ud-form-control" data-i18n-placeholder="ph_current_pass" placeholder="Enter current password" required>
                                </div>
                                <div class="ud-form-group">
                                    <label data-i18n="new_password">New Password</label>
                                    <input type="password" name="new_password" class="ud-form-control" data-i18n-placeholder="ph_new_pass" placeholder="Enter new password (min. 8 chars)" required>
                                </div>
                                <div class="ud-form-group">
                                    <label data-i18n="confirm_new_password">Confirm New Password</label>
                                    <input type="password" name="new_password_confirmation" class="ud-form-control" data-i18n-placeholder="ph_confirm_pass" placeholder="Confirm new password" required>
                                </div>
                                <button type="submit" class="ud-btn ud-btn-primary" style="margin-top: 10px;" data-i18n="update_password">Update Password</button>
                            </form>
                            
                            <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 30px 0;">
                            
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <div>
                                    <strong style="font-size: 1.05rem;">Two-Factor Authentication (2FA)</strong>
                                    <p style="margin: 4px 0 0 0; font-size: 0.85rem; color: var(--text-muted);">Add an extra layer of security to your account.</p>
                                </div>
                                <button class="ud-btn ud-btn-outline" data-i18n="enable_2fa">Enable 2FA</button>
                            </div>
                        </div>

                        <!-- Notifications Section -->
                        <div id="set-notifications" class="ud-settings-section">
                            <div class="ud-settings-header">
                                <h3 data-i18n="notifications_center">Notifications Center</h3>
                                <p data-i18n="notifications_center_desc">Control how and when you are notified about your services.</p>
                            </div>
                            
                            <div style="display: flex; align-items: center; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid rgba(0,0,0,0.05);">
                                <div>
                                    <strong style="font-weight: 600;">Email Notifications</strong>
                                    <p style="margin: 0; font-size: 0.85rem; color: var(--text-muted);">Receive booking receipts and important updates via email.</p>
                                </div>
                                <label style="position: relative; display: inline-block; width: 50px; height: 26px;">
                                    <input type="checkbox" checked style="opacity: 0; width: 0; height: 0;">
                                    <span style="position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: var(--primary); transition: .4s; border-radius: 100px;"></span>
                                    <span style="position: absolute; content: ''; height: 20px; width: 20px; left: 3px; bottom: 3px; background-color: white; transition: .4s; border-radius: 50%; transform: translateX(24px);"></span>
                                </label>
                            </div>

                            <div style="display: flex; align-items: center; justify-content: space-between; padding: 15px 0; border-bottom: 1px solid rgba(0,0,0,0.05);">
                                <div>
                                    <strong style="font-weight: 600;">SMS Alerts</strong>
                                    <p style="margin: 0; font-size: 0.85rem; color: var(--text-muted);">Provider arrival updates and emergency texts.</p>
                                </div>
                                <label style="position: relative; display: inline-block; width: 50px; height: 26px;">
                                    <input type="checkbox" checked style="opacity: 0; width: 0; height: 0;">
                                    <span style="position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: var(--primary); transition: .4s; border-radius: 100px;"></span>
                                    <span style="position: absolute; content: ''; height: 20px; width: 20px; left: 3px; bottom: 3px; background-color: white; transition: .4s; border-radius: 50%; transform: translateX(24px);"></span>
                                </label>
                            </div>
                            
                            <div style="display: flex; align-items: center; justify-content: space-between; padding: 15px 0;">
                                <div>
                                    <strong style="font-weight: 600;">Marketing & Promos</strong>
                                    <p style="margin: 0; font-size: 0.85rem; color: var(--text-muted);">Receive discount codes and new service announcements.</p>
                                </div>
                                <label style="position: relative; display: inline-block; width: 50px; height: 26px;">
                                    <input type="checkbox" style="opacity: 0; width: 0; height: 0;">
                                    <span style="position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #e5e7eb; transition: .4s; border-radius: 100px;"></span>
                                    <span style="position: absolute; content: ''; height: 20px; width: 20px; left: 3px; bottom: 3px; background-color: white; transition: .4s; border-radius: 50%;"></span>
                                </label>
                            </div>
                        </div>

                        <!-- Billing Section -->
                        <div id="set-billing" class="ud-settings-section">
                            <div class="ud-settings-header">
                                <h3 data-i18n="billing_payments">Billing & Payments</h3>
                                <p data-i18n="billing_payments_desc">Manage your saved payment methods and invoices.</p>
                            </div>
                            <div style="background: var(--bg-body); padding: 20px; border-radius: var(--radius-md); border: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
                                <div style="display: flex; align-items: center; gap: 15px;">
                                    <i class="fa-brands fa-cc-visa" style="font-size: 2rem; color: #1a1f71;"></i>
                                    <div>
                                        <strong style="display: block;">Visa Default Card</strong>
                                        <p style="margin: 0; font-size: 0.85rem; color: var(--text-muted);">**** **** **** 4242</p>
                                    </div>
                                </div>
                                <button class="ud-btn ud-btn-outline" style="padding: 6px 14px; font-size: 0.8rem;">Edit</button>
                            </div>
                            <button class="ud-btn" style="background: var(--bg-body); border: 1px dashed var(--border-color); width: 100%;"><i class="fa-solid fa-plus"></i> Add New Payment Method</button>
                        </div>

                        <!-- Preferences Section -->
                        <div id="set-preferences" class="ud-settings-section">
                            <div class="ud-settings-header">
                                <h3 data-i18n="app_preferences">App Preferences</h3>
                                <p data-i18n="app_preferences_desc">Customize your dashboard experience.</p>
                            </div>
                            
                            <!-- Theme Toggle Premium UI -->
                    <div class="ud-form-group" style="display: flex; align-items: center; justify-content: space-between; border: 1px solid var(--border-color); padding: 20px; border-radius: var(--radius-md); margin-top: 10px;">
                        <div>
                            <strong style="color: var(--text-dark); display: block;" data-i18n="premium_dark_interface">Premium Dark Interface</strong>
                            <p style="margin: 4px 0 0 0; font-size: 0.85rem; color: var(--text-muted);" data-i18n="switch_dark_mode_desc">Switch dashboard to elegant charcoal mode</p>
                        </div>
                        <label style="position: relative; display: inline-block; width: 60px; height: 32px;">
                            <input type="checkbox" id="theme-toggle" style="opacity: 0; width: 0; height: 0;" {{ auth()->user()->dark_theme ? 'checked' : '' }}>
                            <span style="position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #e5e7eb; transition: .4s; border-radius: 100px;" id="theme-slider"></span>
                        </label>
                    </div>

                    <div class="ud-form-group" style="display: flex; align-items: center; justify-content: space-between; border: 1px solid var(--border-color); padding: 20px; border-radius: var(--radius-md);">
                        <div>
                            <strong style="color: var(--text-dark); display: block;" data-i18n="language">{{ __('dashboard.language') }}</strong>
                            <p style="margin: 4px 0 0 0; font-size: 0.85rem; color: var(--text-muted);" data-i18n="select_localization_desc">Select localization preference</p>
                        </div>
                        <select class="ud-form-control" id="language-select" style="width: auto; padding: 8px 16px;">
                            <option value="en" {{ (Auth::user()->language ?? 'en') === 'en' ? 'selected' : '' }} data-i18n="english">English</option>
                            <option value="ur" {{ (Auth::user()->language ?? 'en') === 'ur' ? 'selected' : '' }} data-i18n="roman_urdu">Roman English</option>
                        </select>
                    </div>

                    <!-- Danger Zone: Delete Account -->
                    <div style="border: 1px solid #cbd5e1; background: #f1f5f9; border-radius: var(--radius-md); padding: 20px; margin-top: 24px;">
                        <h4 style="font-weight:700; margin-bottom:8px; color:#334155;" data-i18n="delete_account"><i class="fa-solid fa-trash-can" style="margin-right:8px;"></i> Delete Account</h4>
                        <p style="color:#475569; font-size:0.88rem; margin-bottom:16px;" data-i18n="delete_account_warning">Deleting your account will permanently erase your profile and booking history.</p>
                        <button type="button" class="ud-btn" style="background:#475569; color:white; font-weight:700; border-radius:12px; padding: 10px 20px;" onclick="openDeleteAccountModal()" data-i18n="delete_account_confirm">Delete My Account</button>
                    </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </main>
</div>

<!-- Floating Mobile Nav (Luxury Pill Style) -->
<nav class="ud-mobile-nav">
    <a href="#" class="ud-nav-item ud-mobile-nav-item active" data-target="dashboard-view" style="color: var(--primary);">
        <i class="fa-solid fa-layer-group"></i>
    </a>
    <a href="#" class="ud-nav-item ud-mobile-nav-item" data-target="bookings-view" style="color: var(--text-muted);">
        <i class="fa-solid fa-list-check"></i>
    </a>
    <a href="#" class="ud-nav-item ud-mobile-nav-item" data-target="book-service-view" style="color: var(--text-muted);">
        <div style="background: var(--primary-gradient); color: white; width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-top: -30px; box-shadow: var(--shadow-glow);">
            <i class="fa-solid fa-wand-magic-sparkles" style="color: white !important;"></i>
        </div>
    </a>
    <a href="#" class="ud-nav-item ud-mobile-nav-item" data-target="wallet-view" style="color: var(--text-muted);">
        <i class="fa-solid fa-wallet"></i>
    </a>
    <a href="#" class="ud-nav-item ud-mobile-nav-item" data-target="profile-view" style="color: var(--text-muted);">
        <i class="fa-solid fa-sliders"></i>
    </a>
</nav>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>

<style>
/* Inline styling for checkbox dot until handled by JS */
input:checked + #theme-slider { background-color: var(--primary); }
#theme-slider:before { position: absolute; content: ""; height: 24px; width: 24px; left: 4px; bottom: 4px; background-color: white; transition: .4s; border-radius: 50%; }
input:checked + #theme-slider:before { transform: translateX(28px); }

/* Grid adjustments for dynamic responsive layouts */
@media (max-width: 1200px){ .ud-dynamic-grid { grid-template-columns: 1fr; } }

/* ==================== PROFESSIONAL MOBILE-STYLE TOAST NOTIFICATIONS ==================== */
.toast-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 999999;
    display: flex;
    flex-direction: column;
    gap: 12px;
    pointer-events: none;
    max-width: calc(100vw - 40px);
}
@media (max-width: 640px) {
    .toast-container {
        top: 12px;
        right: 12px;
        left: 12px;
        max-width: none;
    }
}
.toast-notification {
    position: relative;
    padding: 16px 18px 16px 54px;
    border-radius: 16px;
    background: #ffffff;
    box-shadow: 0 10px 40px -10px rgba(15, 23, 42, 0.25), 0 4px 12px rgba(15, 23, 42, 0.08);
    border-left: 4px solid var(--primary, #D4A017);
    display: flex;
    align-items: flex-start;
    gap: 12px;
    animation: toast-slide-in 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    backdrop-filter: blur(10px);
    background: rgba(255, 255, 255, 0.98);
    pointer-events: auto;
    overflow: hidden;
    min-width: 280px;
}
.toast-notification::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    height: 3px;
    width: 100%;
    background: currentColor;
    opacity: 0.2;
    transform-origin: left center;
    animation: toast-progress 3.2s linear forwards;
}
.toast-notification.toast-success { border-left-color: #16a34a; color: #16a34a; }
.toast-notification.toast-error   { border-left-color: #6366f1; color: #6366f1; }
.toast-notification.toast-warning { border-left-color: #d97706; color: #d97706; }
.toast-notification.toast-info    { border-left-color: #2563eb; color: #2563eb; }

.toast-notification .toast-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    width: 30px;
    height: 30px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.95rem;
    background: currentColor;
    opacity: 0.12;
    color: inherit;
}
.toast-notification .toast-icon i {
    opacity: 1;
    font-weight: 900;
    color: inherit;
}
.toast-notification .toast-content {
    flex: 1;
    min-width: 0;
}
.toast-notification .toast-title {
    margin: 0 0 3px 0;
    font-size: 0.92rem;
    font-weight: 800;
    color: var(--text-dark, #0f172a);
    line-height: 1.3;
}
.toast-notification .toast-message {
    margin: 0;
    font-size: 0.82rem;
    color: var(--text-muted, #475569);
    line-height: 1.45;
    word-break: break-word;
    white-space: pre-line;
}
.toast-notification.toast-hiding {
    animation: toast-slide-out 0.35s ease-in forwards !important;
}
@keyframes toast-slide-in {
    from { opacity: 0; transform: translateX(60px) scale(0.95); }
    to   { opacity: 1; transform: translateX(0)   scale(1); }
}
@keyframes toast-slide-out {
    from { opacity: 1; transform: translateX(0) scale(1); max-height: 200px; margin-bottom: 12px; padding-top: 16px; padding-bottom: 16px; }
    to   { opacity: 0; transform: translateX(60px) scale(0.95); max-height: 0; margin-bottom: 0; padding-top: 0; padding-bottom: 0; }
}
@keyframes toast-progress {
    from { transform: scaleX(1); }
    to   { transform: scaleX(0); }
}
@media (max-width: 640px) {
    @keyframes toast-slide-in {
        from { opacity: 0; transform: translateY(-60px) scale(0.95); }
        to   { opacity: 1; transform: translateY(0)   scale(1); }
    }
}
</style>

<!-- ==================== DELETE ACCOUNT CONFIRMATION MODAL ==================== -->
<div class="ud-modal-overlay" id="delete-account-modal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.75); backdrop-filter: blur(10px); z-index: 99999; align-items: center; justify-content: center; padding: 20px;">
    <div style="background: var(--bg-card, #ffffff); width: 100%; max-width: 460px; border-radius: 24px; padding: 28px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.35); text-align: center; border: 1px solid rgba(239, 68, 68, 0.2);">
        <div style="width: 64px; height: 64px; border-radius: 50%; background: #e2e8f0; color: #475569; display: inline-flex; align-items: center; justify-content: center; font-size: 1.8rem; margin-bottom: 16px; box-shadow: 0 10px 20px rgba(71,85,105,0.15);">
            <i class="fa-solid fa-circle-info"></i>
        </div>
        <h3 style="font-size: 1.3rem; font-weight: 800; color: var(--text-dark, #0f172a); margin: 0 0 8px 0;" data-i18n="delete_account">Delete Account Permanently?</h3>
        <p style="color: var(--text-muted, #64748b); font-size: 0.9rem; line-height: 1.5; margin-bottom: 24px;" data-i18n="delete_account_warning">
            This action is permanent and cannot be undone. All your bookings, reviews, and account profile data will be permanently erased.
        </p>
        <div style="display: flex; gap: 12px;">
            <button type="button" class="ud-btn ud-btn-outline" onclick="closeDeleteAccountModal()" style="flex: 1; border-radius: 14px; padding: 12px; font-weight: 700;">Cancel</button>
            <button type="button" class="ud-btn" id="confirm-delete-account-btn" onclick="executeAccountDeletion()" style="flex: 1; background: #475569; border-radius: 14px; padding: 12px; font-weight: 700; color: white; box-shadow: 0 4px 14px rgba(71,85,105,0.3);">Yes, Delete</button>
        </div>
    </div>
</div>

<!-- ==================== MOBILE TOP NOTIFICATION POPUP BANNER ==================== -->
<div id="fixify-top-notification-banner" class="top-notif-banner" style="display:none;">
    <div class="top-notif-card">
        <div class="top-notif-header">
            <div class="top-notif-app">
                <span class="top-notif-icon-badge">
                    <i class="fa-solid fa-bell"></i>
                </span>
                <span class="top-notif-app-name">FIXIFY</span>
                <span class="top-notif-dot">&bull;</span>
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

<!-- ==================== ADD FUNDS MODAL (PAY WITH CARD - DEMO) ==================== -->
<div class="ud-modal-overlay" id="add-funds-modal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); backdrop-filter: blur(5px); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: var(--bg-card, #ffffff); width: 90%; max-width: 460px; border-radius: 20px; padding: 28px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2); position: relative; border: 1px solid var(--border-color, #e2e8f0);">
        <button type="button" onclick="closeAddFundsModal()" style="position: absolute; top: 18px; right: 18px; background: transparent; border: none; font-size: 1.2rem; cursor: pointer; color: var(--text-muted, #64748b);"><i class="fa-solid fa-xmark"></i></button>
        
        <div style="text-align: center; margin-bottom: 20px;">
            <div style="width: 54px; height: 54px; border-radius: 50%; background: #eef2ff; color: #6366f1; display: inline-flex; align-items: center; justify-content: center; font-size: 1.6rem; margin-bottom: 10px;">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <h3 style="margin: 0; font-size: 1.3rem; font-weight: 700; color: var(--text-dark, #0f172a);">Add Funds to Wallet</h3>
            <p style="margin: 4px 0 0 0; font-size: 0.85rem; color: var(--text-muted, #64748b);">Pay with Card (Demo Platform Card)</p>
        </div>

        <div class="rounded-2xl p-4 mb-5 bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 text-white shadow-lg" style="border-radius: 18px;">
            <div class="flex justify-between items-start mb-5" style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 18px;">
                <div>
                    <p style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.15em; opacity: 0.85; margin: 0;">Fixify Wallet Card</p>
                    <p style="font-size: 0.72rem; font-weight: 700; opacity: 0.95; margin-top: 3px;">Demo Platform Card</p>
                </div>
                <i class="fas fa-credit-card" style="font-size: 1.6rem; opacity: 0.95;"></i>
            </div>
            <p style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 1.1rem; font-weight: 700; letter-spacing: 0.14em; margin-bottom: 16px;">4111  1111  1111  1111</p>
            <div style="display: flex; justify-content: space-between; align-items: flex-end;">
                <div>
                    <p style="font-size: 9px; text-transform: uppercase; letter-spacing: 0.1em; opacity: 0.75; margin: 0;">Card Holder</p>
                    <p style="font-size: 0.78rem; font-weight: 700; margin-top: 2px;">FIXIFY PLATFORM</p>
                </div>
                <div style="display: flex; gap: 18px;">
                    <div style="text-align: right;">
                        <p style="font-size: 9px; text-transform: uppercase; letter-spacing: 0.1em; opacity: 0.75; margin: 0;">Expires</p>
                        <p style="font-size: 0.78rem; font-weight: 700; margin-top: 2px;">12/30</p>
                    </div>
                    <div style="text-align: right;">
                        <p style="font-size: 9px; text-transform: uppercase; letter-spacing: 0.1em; opacity: 0.75; margin: 0;">CVV</p>
                        <p style="font-size: 0.78rem; font-weight: 700; margin-top: 2px;">123</p>
                    </div>
                </div>
            </div>
        </div>

        <form id="add-funds-form">
            @csrf
            <input type="hidden" name="payment_method" value="card">
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; font-size: 0.88rem; margin-bottom: 8px; color: var(--text-dark, #0f172a);">Amount to Add (PKR) <span style="color:#ef4444;">*</span></label>
                <div style="position: relative;">
                    <span style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); font-weight: 700; color: var(--text-muted, #64748b);">Rs.</span>
                    <input type="number" id="add-funds-amount" name="amount" min="1" step="1" max="9999999" placeholder="Enter any amount" required style="width: 100%; padding: 14px 14px 14px 45px; border-radius: 10px; border: 1px solid var(--border-color, #cbd5e1); font-size: 1.15rem; font-weight: 700; outline: none; background: var(--bg-body, #ffffff); color: var(--text-dark, #0f172a);">
                </div>
                <div style="display: flex; gap: 8px; margin-top: 10px;">
                    <button type="button" onclick="setQuickAmount(500)" style="flex:1; padding: 8px; border: 1px solid var(--border-color, #e2e8f0); border-radius: 8px; background: var(--bg-soft, #f1f5f9); font-size: 0.8rem; font-weight: 600; cursor: pointer; color: var(--text-dark);">+500</button>
                    <button type="button" onclick="setQuickAmount(1000)" style="flex:1; padding: 8px; border: 1px solid var(--border-color, #e2e8f0); border-radius: 8px; background: var(--bg-soft, #f1f5f9); font-size: 0.8rem; font-weight: 600; cursor: pointer; color: var(--text-dark);">+1000</button>
                    <button type="button" onclick="setQuickAmount(2500)" style="flex:1; padding: 8px; border: 1px solid var(--border-color, #e2e8f0); border-radius: 8px; background: var(--bg-soft, #f1f5f9); font-size: 0.8rem; font-weight: 600; cursor: pointer; color: var(--text-dark);">+2500</button>
                    <button type="button" onclick="setQuickAmount(5000)" style="flex:1; padding: 8px; border: 1px solid var(--border-color, #e2e8f0); border-radius: 8px; background: var(--bg-soft, #f1f5f9); font-size: 0.8rem; font-weight: 600; cursor: pointer; color: var(--text-dark);">+5000</button>
                </div>
                <div style="margin-top: 10px; padding: 10px 12px; background: #eef2ff; border: 1px solid #e0e7ff; border-radius: 10px;">
                    <p style="margin: 0; font-size: 0.78rem; color: #4338ca; font-weight: 600; line-height: 1.4;">
                        <i class="fa-solid fa-circle-info" style="margin-right: 4px;"></i>
                        Top-up any amount. Payment will be verified by our admin team shortly after submission.
                    </p>
                </div>
            </div>

            <button type="submit" id="add-funds-submit-btn" style="width: 100%; padding: 14px; border: none; border-radius: 12px; background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; font-size: 1rem; font-weight: 700; cursor: pointer; box-shadow: 0 4px 12px rgba(99,102,241,0.3);">
                <i class="fa-solid fa-plus-circle" style="margin-right: 6px;"></i> Add Funds via Card
            </button>
        </form>
    </div>
</div>

<!-- ==================== TOAST NOTIFICATION CONTAINER (Mobile-Style) ==================== -->
<div id="toast-container" class="toast-container" aria-live="polite" aria-atomic="true"></div>

<script>
/* ==================== GLOBAL TOAST NOTIFICATION ENGINE (Mobile style) ==================== */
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
        error:   'fa-solid fa-circle-info',
        warning: 'fa-solid fa-circle-info',
        info:    'fa-solid fa-circle-info'
    };

    window.showToast = function(message, type, title) {
        type = type || 'info';
        if (!TITLES[type]) type = 'info';

        // Split optional "Title\nMessage" format
        let body = (message || '').toString();
        let header = title || TITLES[type];
        const nlPos = body.indexOf('\n');
        if (!title && nlPos > 0 && nlPos < 80) {
            header = body.substring(0, nlPos).trim();
            body   = body.substring(nlPos + 1).trim();
        }
        // Strip leading emoji / unicode icon prefixes like icon glyphs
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

        // Auto dismiss
        const duration = type === 'error' ? 4500 : (type === 'warning' ? 4000 : 3500);
        setTimeout(function () {
            if (!document.getElementById(id)) return;
            wrap.classList.add('toast-hiding');
            setTimeout(function () { wrap.remove && wrap.remove(); }, 360);
        }, duration);

        // Tap / click to dismiss
        wrap.addEventListener('click', function () {
            wrap.classList.add('toast-hiding');
            setTimeout(function () { wrap.remove && wrap.remove(); }, 360);
        });
        return id;
    };
})();

window._walletSubmitting = {};

function _setButtonLoading(btn, loadingText, originalHTML) {
    if (!btn) return;
    if (!btn.dataset.origHtml) btn.dataset.origHtml = originalHTML || btn.innerHTML;
    btn.disabled = true;
    btn.style.pointerEvents = 'none';
    btn.style.opacity = '0.78';
    btn.innerHTML = `<i class="fa-solid fa-circle-notch fa-spin" style="margin-right:6px;"></i> ${loadingText}`;
}

function _resetButton(btn) {
    if (!btn) return;
    btn.disabled = false;
    btn.style.pointerEvents = '';
    btn.style.opacity = '';
    if (btn.dataset.origHtml) {
        btn.innerHTML = btn.dataset.origHtml;
        delete btn.dataset.origHtml;
    }
}

function _validateAmount(amount, minAmount = 1, maxAmount = 9999999) {
    const num = parseFloat(amount);
    if (isNaN(num) || !isFinite(num)) return { valid: false, message: 'Please enter a valid amount.' };
    if (num < minAmount) return { valid: false, message: `Amount must be at least Rs. ${minAmount}.` };
    if (num > maxAmount) return { valid: false, message: `Amount cannot exceed Rs. ${maxAmount.toLocaleString()}.` };
    return { valid: true, value: Math.round(num * 100) / 100 };
}

function openAddFundsModal(defaultAmount = '') {
    const modal = document.getElementById('add-funds-modal');
    if (modal) {
        modal.style.display = 'flex';
        if (defaultAmount) {
            document.getElementById('add-funds-amount').value = defaultAmount;
        }
    }
}

function closeAddFundsModal() {
    const modal = document.getElementById('add-funds-modal');
    if (modal) {
        modal.style.display = 'none';
    }
}

function setQuickAmount(amt) {
    const input = document.getElementById('add-funds-amount');
    if (input) {
        input.value = amt;
    }
}

function payBookingViaWallet(bookingId, price) {
    const lockKey = `pay_wallet_${bookingId}`;
    if (window._walletSubmitting[lockKey]) return;
    window._walletSubmitting[lockKey] = true;

    if (!confirm(`Confirm paying Rs. ${price} from your wallet for this booking?`)) {
        window._walletSubmitting[lockKey] = false;
        return;
    }

    const btn = document.getElementById(`pay-wallet-btn-${bookingId}`);
    const originalHTML = btn ? btn.innerHTML : null;
    _setButtonLoading(btn, 'Processing Payment...', originalHTML);

    fetch(`/bookings/${bookingId}/pay-wallet`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const msg = (data.message || 'Payment completed successfully!') + (data.reference_id ? `\nReference: ${data.reference_id}` : '');
            showToast(msg, 'success', 'Payment Successful');
            setTimeout(function () { window.location.reload(); }, 1100);
        } else if (data.insufficient_funds) {
            showToast(data.message || 'Insufficient wallet balance.', 'warning', 'Top-Up Required');
            _resetButton(btn);
            window._walletSubmitting[lockKey] = false;
            setTimeout(function () { openAddFundsModal(Math.ceil(data.shortage)); }, 650);
        } else {
            showToast(data.message || 'Payment failed. Please try again.', 'error', 'Payment Failed');
            _resetButton(btn);
            window._walletSubmitting[lockKey] = false;
        }
    })
    .catch(err => {
        console.error(err);
        showToast('Payment error. Please check your connection and try again.', 'error', 'Network Error');
        _resetButton(btn);
        window._walletSubmitting[lockKey] = false;
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const addFundsForm = document.getElementById('add-funds-form');
    if (addFundsForm) {
        addFundsForm.addEventListener('submit', function(e) {
            e.preventDefault();

            if (window._walletSubmitting.add_funds) return;
            window._walletSubmitting.add_funds = true;

            const amountInput = document.getElementById('add-funds-amount');
            const amountCheck = _validateAmount(amountInput ? amountInput.value : 0, 1, 9999999);
            if (!amountCheck.valid) {
                showToast(amountCheck.message, 'warning', 'Invalid Amount');
                window._walletSubmitting.add_funds = false;
                return;
            }

            const submitBtn = document.getElementById('add-funds-submit-btn');
            const originalHTML = submitBtn ? submitBtn.innerHTML : null;
            _setButtonLoading(submitBtn, 'Processing Top-Up...', originalHTML);

            const formData = new FormData(this);

            fetch('{{ route("wallet.add-funds") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (data.formatted_balance) {
                        document.querySelectorAll('.wallet-balance-display').forEach(el => {
                            el.innerText = data.formatted_balance;
                        });
                    }
                    const msg = (data.message || 'Funds added successfully!') + (data.reference_id ? `\nReference: ${data.reference_id}` : '');
                    showToast(msg, 'success', 'Top-Up Submitted');
                    closeAddFundsModal();
                    setTimeout(function () { 
                        window.location.hash = '#wallet-view';
                        window.location.reload(); 
                    }, 1100);
                } else {
                    showToast(data.message || 'Error adding funds. Please try again.', 'error', 'Top-Up Failed');
                    _resetButton(submitBtn);
                    window._walletSubmitting.add_funds = false;
                }
            })
            .catch(err => {
                console.error(err);
                showToast('Something went wrong. Please check your connection and try again.', 'error', 'Network Error');
                _resetButton(submitBtn);
                window._walletSubmitting.add_funds = false;
            });
        });
    }

    const modal = document.getElementById('add-funds-modal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeAddFundsModal();
            }
        });
    }
});
</script>

@endsection

@push('scripts')
<script>
    window.initialUnreadCount = {{ $unreadCount ?? 0 }};
</script>
<script src="{{ asset('js/user-dashboard.js') }}"></script>
@endpush
