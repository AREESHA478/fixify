@extends('layouts.dashboard')

@section('title', 'Booking Details')

@push('styles')
<link rel="stylesheet" href="{{ Auth::user()->role === 'customer' ? asset('css/user-dashboard.css') : asset('css/provider-dashboard.css') }}">
<style>
    /* Professional detail view enhancements within dashboard layout */
    .detail-container {
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: 25px;
        margin-top: 20px;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.5);
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.05);
    }

    .chat-box {
        display: flex;
        flex-direction: column;
        height: 600px;
        background: white;
        border-radius: 20px;
        border: 1px solid rgba(0,0,0,0.05);
        overflow: hidden;
    }

    .chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .msg-bubble {
        max-width: 80%;
        padding: 12px 16px;
        border-radius: 15px;
        font-size: 0.9rem;
        line-height: 1.4;
    }

    .msg-sent {
        align-self: flex-end;
        background: #4f46e5;
        color: white;
        border-bottom-right-radius: 2px;
    }

    .msg-received {
        align-self: flex-start;
        background: #f1f5f9;
        color: #1e293b;
        border-bottom-left-radius: 2px;
    }

    .status-badge {
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .st-pending { background: #fef3c7; color: #d97706; }
    .st-accepted { background: #dbeafe; color: #2563eb; }
    .st-rejected { background: #fee2e2; color: #dc2626; }
    .st-on_the_way { background: #fff7ed; color: #c2410c; }
    .st-in_progress { background: #e0e7ff; color: #4338ca; }
    .st-pending_confirmation { background: #dcfce7; color: #15803d; border: 1px dashed #22c55e; }
    .st-completed { background: #f0fdf4; color: #16a34a; }
    .st-pending_payment { background: #fff1f2; color: #e11d48; }
    .st-payment_submitted { background: #eff6ff; color: #1d4ed8; }
    .st-cancelled { background: #f1f5f9; color: #475569; }

    .chat-input-area {
        padding: 15px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        gap: 10px;
    }

    .chat-input-area input {
        flex: 1;
        height: 42px;
        padding: 0 18px;
        border-radius: 50px;
        border: 1px solid #e2e8f0;
        outline: none;
    }

    .send-btn {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #4f46e5;
        color: white;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Timeline Styles */
    .tracking-timeline {
        display: flex;
        justify-content: space-between;
        margin-bottom: 30px;
        padding: 20px;
        background: white;
        border-radius: 15px;
        border: 1px solid rgba(0,0,0,0.05);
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
        width: 40px;
        height: 40px;
        background: white;
        border: 2px solid #e2e8f0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        color: #94a3b8;
        font-size: 0.9rem;
        transition: all 0.3s;
    }

    .tracking-step.done .step-dot {
        background: #22c55e;
        border-color: #22c55e;
        color: white;
    }

    .tracking-step.current .step-dot {
        border-color: #4f46e5;
        color: #4f46e5;
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
    }

    .tracking-step.done::after { background: #22c55e; }

    .step-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #64748b;
    }

    .tracking-step.done .step-label, .tracking-step.current .step-label { color: #1e293b; }

    @media (max-width: 1100px) {
        .detail-container { grid-template-columns: 1fr; }
    }

    /* ═══════════════════════════════════════════
       TOAST NOTIFICATION SYSTEM (Mobile Style)
       ═══════════════════════════════════════════ */
    .toast-container {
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
        .toast-container { width: 380px; max-width: 380px; }
    }
    @media (max-width: 480px) {
        .toast-container { top: 12px; right: 12px; left: 12px; width: auto; max-width: none; }
    }

    .toast-notification {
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
    .toast-notification.toast-success { border-left-color: #16a34a; }
    .toast-notification.toast-error   { border-left-color: #dc2626; }
    .toast-notification.toast-warning { border-left-color: #d97706; }
    .toast-notification.toast-info    { border-left-color: #2563eb; }

    .toast-notification.toast-hiding {
        animation: toast-slide-out 0.34s cubic-bezier(0.4, 0, 1, 1) both;
    }

    .toast-icon {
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
    .toast-notification::after {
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
@php 
    $role = Auth::user()->role; 
    $isCustomer = $role === 'customer';
    $prefix = $isCustomer ? 'ud' : 'pd';
@endphp

<div class="{{ $prefix }}-layout">
    
    <!-- Unified Full Sidebar Logic -->
    @if($isCustomer)
        <aside class="ud-sidebar">
            <a href="{{ route('home') }}" class="ud-brand"><i class="fa-solid fa-hammer"></i> FIXIFY</a>
            <nav class="ud-nav">
                <a href="{{ route('user.dashboard') }}" class="ud-nav-item"><i class="fa-solid fa-layer-group"></i> Overview</a>
                <a href="{{ route('user.dashboard') }}#book-service" class="ud-nav-item"><i class="fa-solid fa-wand-magic-sparkles"></i> Book Service</a>
                <a href="{{ route('user.dashboard') }}#bookings" class="ud-nav-item"><i class="fa-solid fa-list-check"></i> My Bookings</a>
                <a href="{{ route('bookings.show', $booking->id) }}" class="ud-nav-item active"><i class="fa-solid fa-comment-dots"></i> Booking Details</a>
                <a href="{{ route('user.dashboard') }}#reviews" class="ud-nav-item"><i class="fa-solid fa-star"></i> My Reviews</a>
                <a href="{{ route('user.dashboard') }}#wallet" class="ud-nav-item"><i class="fa-solid fa-wallet"></i> Wallet</a>
                <a href="{{ route('user.dashboard') }}#settings" class="ud-nav-item"><i class="fa-solid fa-sliders"></i> Settings</a>
                <div style="margin-top: 20px;"></div>
                <a href="{{ route('home') }}" class="ud-nav-item"><i class="fa-solid fa-house"></i> Home Page</a>
            </nav>
            <a href="#" class="ud-logout-btn-nav" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </aside>
    @else
        <aside class="pd-sidebar">
            <a href="{{ route('home') }}" class="pd-brand"><i class="fa-solid fa-hammer"></i> FIXIFY</a>
            <nav class="pd-nav">
                <a href="{{ route('provider.dashboard') }}" class="pd-nav-item"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                <a href="{{ route('provider.bookings') }}" class="pd-nav-item"><i class="fa-solid fa-list-check"></i> Service Requests</a>
                <a href="{{ route('bookings.show', $booking->id) }}" class="pd-nav-item active"><i class="fa-solid fa-screwdriver-wrench"></i> Job Details</a>
                <a href="{{ route('provider.service-areas') }}" class="pd-nav-item"><i class="fa-solid fa-map-location-dot"></i> Service Areas</a>
            </nav>
            <div class="pd-sidebar-footer">
                <a href="#" class="pd-logout-btn" onclick="event.preventDefault(); document.getElementById('pd-logout-form').submit();">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
                <form id="pd-logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </aside>
    @endif

    <main class="{{ $prefix }}-main">
        <header class="{{ $prefix }}-header" style="{{ !$isCustomer ? 'display:flex; justify-content:space-between; align-items:center; padding: 20px 40px;' : '' }}">
            @if($isCustomer)
                <div style="padding: 20px 40px; display:flex; justify-content:space-between; align-items:center; width:100%;">
                    <h2 style="font-size: 1.5rem; font-weight: 700; color: #1e293b;">Booking #{{ $booking->id }}</h2>
                    <div class="{{ $prefix }}-topbar-actions">
                        <span class="status-badge st-{{ $booking->status }}">{{ str_replace('_', ' ', $booking->status) }}</span>
                    </div>
                </div>
            @else
                <h2 style="font-size: 1.5rem; font-weight: 700; color: #1e293b;">Job Details #{{ $booking->id }}</h2>
                <span class="status-badge st-{{ $booking->status }}">{{ str_replace('_', ' ', $booking->status) }}</span>
            @endif
        </header>

        <div class="{{ $prefix }}-content" style="padding: 0 40px 40px 40px;">

            {{-- LIVE TRACKING TIMELINE --}}
            @if($booking->status !== 'rejected' && $booking->status !== 'cancelled')
            <div class="tracking-timeline">
                @php
                    $statusOrder = ['accepted', 'on_the_way', 'in_progress', 'pending_confirmation', 'pending_payment', 'payment_submitted', 'completed'];
                    $currentIndex = array_search($booking->status, $statusOrder);
                    if ($currentIndex === false) {
                        $currentIndex = -1;
                    }
                @endphp
                
                <div class="tracking-step {{ $currentIndex >= 0 ? 'done' : '' }}">
                    <div class="step-dot"><i class="fa-solid fa-check"></i></div>
                    <span class="step-label">Accepted</span>
                </div>
                <div class="tracking-step {{ $currentIndex >= 1 ? 'done' : ($currentIndex == 0 ? 'current' : '') }}">
                    <div class="step-dot"><i class="fa-solid fa-car-side"></i></div>
                    <span class="step-label">On Way</span>
                </div>
                <div class="tracking-step {{ $currentIndex >= 2 ? 'done' : ($currentIndex == 1 ? 'current' : '') }}">
                    <div class="step-dot"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                    <span class="step-label">In Progress</span>
                </div>
                <div class="tracking-step {{ $currentIndex >= 3 ? 'done' : ($currentIndex == 2 ? 'current' : '') }}">
                    <div class="step-dot"><i class="fa-solid fa-flag-checkered"></i></div>
                    <span class="step-label">Finished</span>
                </div>
                <div class="tracking-step {{ $currentIndex >= 5 ? 'done' : ($currentIndex >= 3 && $currentIndex < 5 ? 'current' : '') }}">
                    <div class="step-dot"><i class="fa-solid fa-receipt"></i></div>
                    <span class="step-label">Payment</span>
                </div>
                <div class="tracking-step {{ $currentIndex >= 6 ? 'done' : ($currentIndex == 5 ? 'current' : '') }}">
                    <div class="step-dot"><i class="fa-solid fa-circle-check"></i></div>
                    <span class="step-label">Completed</span>
                </div>
            </div>
            @endif
            
            <div class="detail-container">
                <!-- Left: Booking Stats & Info -->
                <div class="glass-card">
                    <div style="display: flex; gap: 20px; margin-bottom: 30px; align-items: center;">
                        <div style="width: 80px; height: 80px; border-radius: 15px; background: #eef2ff; color: #4f46e5; display: flex; align-items: center; justify-content: center; font-size: 2rem;">
                            <i class="fa-solid {{ $booking->service->category->icon ?? 'fa-toolbox' }}"></i>
                        </div>
                        <div>
                            <h3 style="font-size: 1.4rem; margin-bottom: 5px;">{{ $booking->service->title }}</h3>
                            <p style="color: #64748b; font-size: 0.9rem;"><i class="fa-solid fa-location-dot"></i> {{ $booking->address }}</p>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px; margin-bottom: 30px;">
                        <div style="background: white; padding: 15px; border-radius: 12px; border: 1px solid rgba(0,0,0,0.05);">
                            <p style="font-size: 0.75rem; color: #94a3b8; text-transform: uppercase;">Scheduled At</p>
                            <p style="font-weight: 700; font-size: 0.95rem;">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M, Y') }} at {{ $booking->booking_time }}</p>
                        </div>
                        <div style="background: white; padding: 15px; border-radius: 12px; border: 1px solid rgba(0,0,0,0.05);">
                            <p style="font-size: 0.75rem; color: #94a3b8; text-transform: uppercase;">Total Price</p>
                            <p style="font-weight: 700; font-size: 0.95rem; color: #10b981;">Rs. {{ number_format($booking->total_price) }} @if($booking->offered_price) (Offered) @endif</p>
                        </div>
                        <div style="background: white; padding: 15px; border-radius: 12px; border: 1px solid rgba(0,0,0,0.05);">
                            <p style="font-size: 0.75rem; color: #94a3b8; text-transform: uppercase;">{{ $isCustomer ? 'Provider' : 'Customer' }}</p>
                            <p style="font-weight: 700; font-size: 0.95rem;">{{ $isCustomer ? $booking->provider->name : $booking->customer->name }}</p>
                            <p style="font-size: 0.75rem; color: #64748b; margin-top: 3px;"><i class="fa-solid fa-phone"></i> {{ $isCustomer ? ($booking->provider->phone ?? $booking->provider->serviceProvider->phone ?? 'N/A') : ($booking->customer->phone ?? 'N/A') }}</p>
                        </div>
                        <div style="background: white; padding: 15px; border-radius: 12px; border: 1px solid rgba(0,0,0,0.05);">
                            <p style="font-size: 0.75rem; color: #94a3b8; text-transform: uppercase;">Location</p>
                            <p style="font-weight: 700; font-size: 0.95rem;">{{ $booking->area ?? 'N/A' }}, {{ $booking->city ?? 'N/A' }}</p>
                        </div>
                        <div style="background: white; padding: 15px; border-radius: 12px; border: 1px solid rgba(0,0,0,0.05);">
                            <p style="font-size: 0.75rem; color: #94a3b8; text-transform: uppercase;">Payment Info</p>
                            <p style="font-weight: 700; font-size: 0.95rem; text-transform: capitalize;">{{ $booking->payment_method }} ({{ $booking->payment_status }})</p>
                        </div>
                    </div>

                    <div style="margin-bottom: 30px;">
                        <h4 style="font-size: 1rem; margin-bottom: 15px;">Requirement Notes</h4>
                        <div style="background: #f8fafc; padding: 20px; border-radius: 15px; border-left: 4px solid #4f46e5; color: #475569; font-size: 0.95rem;">
                            {{ $booking->message ?? 'No notes provided by customer.' }}
                        </div>
                    </div>

                    @if($booking->image)
                    <div style="margin-bottom: 30px;">
                        <h4 style="font-size: 1rem; margin-bottom: 15px;">Attachment</h4>
                        <img src="{{ asset($booking->image) }}" style="width: 100%; max-height: 400px; object-fit: contain; border-radius: 15px; background: #000;">
                    </div>
                    @endif

                    <hr style="margin-bottom: 30px; border: 0; border-top: 1px solid #e2e8f0;">

                    <!-- ACTIONS -->
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        @if(!$isCustomer)
                            <!-- Provider Actions -->
                            @if($booking->status === 'pending')
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                    <form action="{{ route('bookings.update-status', $booking->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="accepted">
                                        <button class="pd-btn pd-btn-primary" style="width: 100%; padding: 15px;"><i class="fa-solid fa-check"></i> Accept</button>
                                    </form>
                                    <form action="{{ route('bookings.update-status', $booking->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="rejected">
                                        <button class="pd-btn pd-btn-danger" style="width: 100%; padding: 15px;"><i class="fa-solid fa-xmark"></i> Reject</button>
                                    </form>
                                </div>
                            @elseif($booking->status === 'accepted')
                                <form action="{{ route('bookings.update-status', $booking->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="on_the_way">
                                    <button class="pd-btn pd-btn-primary" style="width: 100%; padding: 15px;"><i class="fa-solid fa-car-side"></i> I am on my way</button>
                                </form>
                            @elseif($booking->status === 'on_the_way')
                                <form action="{{ route('bookings.update-status', $booking->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="in_progress">
                                    <button class="pd-btn pd-btn-primary" style="width: 100%; padding: 15px; background:#f59e0b;"><i class="fa-solid fa-play"></i> Arrived & Start Work</button>
                                </form>
                            @elseif($booking->status === 'in_progress' || $booking->status === 'pending_confirmation' || $booking->status === 'pending_payment' || $booking->status === 'payment_submitted')
                                <div style="background: #f0fdf4; border: 2px solid #16a34a; padding: 22px; border-radius: 16px; text-align: center;">
                                    <h4 style="margin: 0 0 8px 0; font-weight: 700; color: #166534; font-size: 1.1rem;">Payment Confirmation</h4>
                                    <p style="font-size: 0.85rem; color: #15803d; margin-bottom: 16px;">
                                        @if(($booking->payment_method ?? 'cash') === 'cash')
                                            Confirm when you have received <strong>Rs. {{ number_format($booking->offered_price ?? $booking->total_price ?? 0) }}</strong> in cash from the customer.
                                        @else
                                            Confirm when you have received/verified the transfer of <strong>Rs. {{ number_format($booking->offered_price ?? $booking->total_price ?? 0) }}</strong>.
                                        @endif
                                    </p>
                                    <form action="{{ route('bookings.confirm-payment', $booking->id) }}" method="POST">
                                        @csrf
                                        <button class="pd-btn pd-btn-primary" style="width: 100%; padding: 15px; font-weight: 700; background: linear-gradient(135deg, #16a34a, #15803d); color: white; border: none; border-radius: 12px; cursor: pointer; font-size: 0.95rem;">
                                            <i class="fa-solid fa-circle-check" style="margin-right: 6px;"></i> Confirm Payment Received & Complete Job
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @else
                            <!-- Customer Actions -->
                            @if($booking->status === 'pending_confirmation' || $booking->status === 'pending_payment')
                                @php
                                    $payablePrice = $booking->offered_price ?? $booking->total_price ?? 0;
                                    if($payablePrice <= 0 && $booking->service) {
                                        $payablePrice = $booking->service->price ?? 1000;
                                    }
                                    $userBalance = $wallet->balance ?? Auth::user()->wallet->balance ?? 0;
                                    $hasBalance = $userBalance >= $payablePrice;
                                @endphp
                                <div style="background: var(--bg-soft, #f8fafc); border: 2px solid #10b981; padding: 25px; border-radius: 18px; text-align: center;">
                                    <span style="background: #dcfce7; color: #16a34a; font-weight: 700; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; display: inline-block; margin-bottom: 10px;">
                                        <i class="fa-solid fa-circle-check"></i> Job Completed by Professional
                                    </span>
                                    <h4 style="margin: 0 0 6px 0; font-size: 1.2rem; font-weight: 700; color: var(--text-dark);">Service Payment Required</h4>
                                    <p style="font-size: 0.9rem; color: #64748b; margin-bottom: 18px;">Total Payable Amount: <strong style="color: #10b981; font-size: 1.15rem;">Rs. {{ number_format($payablePrice, 2) }}</strong></p>

                                    <div style="background: white; padding: 14px; border-radius: 12px; border: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px;">
                                        <div style="text-align: left;">
                                            <p style="margin: 0; font-size: 0.8rem; color: #64748b;">Your Wallet Balance</p>
                                            <p style="margin: 0; font-weight: 700; font-size: 1.1rem; color: {{ $hasBalance ? '#16a34a' : '#e11d48' }};">
                                                Rs. {{ number_format($userBalance, 2) }}
                                            </p>
                                        </div>
                                        @if(!$hasBalance)
                                            <span style="font-size: 0.78rem; color: #e11d48; font-weight: 600;">Shortage: Rs. {{ number_format($payablePrice - $userBalance, 2) }}</span>
                                        @endif
                                    </div>

                                    @if($hasBalance)
                                        <button type="button" id="pay-wallet-btn-{{ $booking->id }}" onclick="payBookingViaWallet({{ $booking->id }}, {{ $payablePrice }})" class="ud-btn ud-btn-primary" style="width: 100%; padding: 15px; font-weight: 700; font-size: 1rem; border-radius: 12px;">
                                            <i class="fa-solid fa-wallet" style="margin-right: 8px;"></i> Pay Rs. {{ number_format($payablePrice, 2) }} from Wallet
                                        </button>
                                    @else
                                        <div style="margin-bottom: 14px; padding: 10px; background: #fff1f2; border-radius: 10px; font-size: 0.82rem; color: #e11d48; text-align: center;">
                                            <i class="fa-solid fa-circle-exclamation"></i> Insufficient wallet balance to complete payment. Please add funds first.
                                        </div>
                                        <button type="button" onclick="openAddFundsModal({{ ceil($payablePrice - $userBalance) }})" style="width: 100%; padding: 15px; background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; font-weight: 700; border: none; border-radius: 12px; cursor: pointer; font-size: 1rem;">
                                            <i class="fa-solid fa-plus-circle" style="margin-right: 8px;"></i> Add Funds via Card
                                        </button>
                                    @endif
                                </div>
                            @elseif($booking->status === 'payment_submitted')
                                <div style="background: #f0fdf4; border: 1px dashed #16a34a; padding: 20px; border-radius: 15px; text-align: center;">
                                    <p style="color: #15803d; font-weight: 600;"><i class="fa-solid fa-hourglass-half"></i> Payment submitted! Waiting for professional to confirm receipt.</p>
                                </div>
                            @elseif($booking->status === 'completed')
                                @php
                                    $hasReviewed = \App\Models\Review::where('customer_id', Auth::id())
                                        ->where('booking_id', $booking->id)
                                        ->exists();
                                    $paymentConfirmed = in_array($booking->payment_status, ['paid', 'paid_cash'], true);
                                @endphp
                                
                                @if($paymentConfirmed && !$hasReviewed)
                                    <div style="background: #fff7ed; border: 2px solid #f97316; padding: 25px; border-radius: 15px;">
                                        <h4 style="margin-bottom: 15px; text-align: center;">Rate Your Experience</h4>
                                        <form action="{{ route('reviews.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                                            <div style="display: flex; justify-content: center; gap: 10px; margin-bottom: 20px;">
                                                @for($i=1; $i<=5; $i++)
                                                    <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" style="display:none;" required>
                                                    <label for="star{{ $i }}" class="star-label" style="font-size: 2rem; cursor: pointer; color: #e2e8f0;"><i class="fa-solid fa-star"></i></label>
                                                @endfor
                                            </div>
                                            <textarea name="comment" placeholder="Tell us more about the service..." style="width: 100%; padding: 15px; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 15px; resize: none;" rows="3"></textarea>
                                            <button class="ud-btn ud-btn-primary" style="width: 100%; padding: 15px; font-weight: 700;">Submit Review</button>
                                        </form>
                                    </div>
                                    
                                    <style>
                                        input[type="radio"]:checked ~ label,
                                        input[type="radio"]:checked + label,
                                        .star-label:hover,
                                        .star-label:hover ~ .star-label {
                                            color: #f97316 !important;
                                        }
                                        /* This is a bit tricky with CSS only for all stars to left, usually handled with JS or reverse flex */
                                        .star-group { display: flex; flex-direction: row-reverse; justify-content: center; }
                                    </style>
                                    <script>
                                        document.querySelectorAll('.star-label').forEach(label => {
                                            label.addEventListener('click', function() {
                                                const rating = this.getAttribute('for').replace('star', '');
                                                document.querySelectorAll('.star-label').forEach((l, index) => {
                                                    l.style.color = index < rating ? '#f97316' : '#e2e8f0';
                                                });
                                            });
                                        });
                                    </script>
                                @else
                                    <div style="background: #f0fdf4; border: 1px solid #16a34a; padding: 20px; border-radius: 15px; text-align: center;">
                                        <p style="color: #15803d; font-weight: 600;"><i class="fa-solid fa-circle-check"></i> You have reviewed this service. Thank you!</p>
                                    </div>
                                @endif
                            @endif
                        @endif

                        @if($booking->status !== 'completed' && $booking->status !== 'cancelled' && $booking->status !== 'rejected')
                            <form action="{{ route('bookings.update-status', $booking->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?')">
                                @csrf
                                <input type="hidden" name="status" value="cancelled">
                                <button style="width: 100%; background: none; border: 1px solid #fee2e2; color: #ef4444; padding: 12px; border-radius: 12px; cursor: pointer; font-size: 0.85rem;">
                                    Cancel Booking
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <!-- Right: Chat Interface -->
                <div class="chat-box">
                    <div style="padding: 20px; border-bottom: 1px solid rgba(0,0,0,0.05); display: flex; align-items: center; gap: 12px;">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($isCustomer ? $booking->provider->name : $booking->customer->name) }}&background=4f46e5&color=fff" style="width: 40px; height: 40px; border-radius: 12px;">
                        <div>
                            <h4 style="font-size: 0.95rem;">Chat with {{ $isCustomer ? 'Professional' : 'Customer' }}</h4>
                            <p style="font-size: 0.75rem; color: #10b981;"><i class="fa-solid fa-circle" style="font-size: 0.5rem;"></i> Secure Communication</p>
                        </div>
                    </div>

                    <div class="chat-messages" id="chat-messages">
                        @forelse($booking->messages as $msg)
                            <div class="msg-bubble {{ $msg->sender_id === Auth::id() ? 'msg-sent' : 'msg-received' }}">
                                {{ $msg->message }}
                                <div style="font-size: 0.65rem; margin-top: 5px; opacity: 0.7; text-align: {{ $msg->sender_id === Auth::id() ? 'right' : 'left' }}">
                                    {{ $msg->created_at->format('H:i') }}
                                </div>
                            </div>
                        @empty
                            <div style="text-align: center; margin-top: 100px; opacity: 0.4;">
                                <i class="fa-solid fa-comments" style="font-size: 3rem; display: block; margin-bottom: 15px;"></i>
                                <p>Start a conversation...</p>
                            </div>
                        @endforelse
                    </div>

                    @if($booking->status === 'pending')
                         <div style="padding: 15px; background: #fffbeb; border-top: 1px solid #fde68a; text-align: center; font-size: 0.8rem; color: #92400e;">
                            Chat will be available once the booking is accepted.
                         </div>
                    @else
                        <form action="{{ route('messages.store', $booking->id) }}" method="POST" class="chat-input-area">
                            @csrf
                            <input type="text" name="message" placeholder="Type your message..." required autocomplete="off">
                            <button type="submit" class="send-btn">
                                <i class="fa-solid fa-paper-plane"></i>
                            </button>
                        </form>
                    @endif
                </div>
            </div>

        </div>


    </main>
</div>

<!-- ═══ ADD FUNDS MODAL (PAY WITH CARD - DEMO) ═══ -->
<div class="ud-modal-overlay" id="add-funds-modal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.6); backdrop-filter: blur(5px); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: #ffffff; width: 90%; max-width: 460px; border-radius: 20px; padding: 28px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2); position: relative; border: 1px solid #e2e8f0;">
        <button type="button" onclick="closeAddFundsModal()" style="position: absolute; top: 18px; right: 18px; background: transparent; border: none; font-size: 1.2rem; cursor: pointer; color: #64748b;"><i class="fa-solid fa-xmark"></i></button>
        
        <div style="text-align: center; margin-bottom: 20px;">
            <div style="width: 54px; height: 54px; border-radius: 50%; background: #eef2ff; color: #6366f1; display: inline-flex; align-items: center; justify-content: center; font-size: 1.6rem; margin-bottom: 10px;">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <h3 style="margin: 0; font-size: 1.3rem; font-weight: 700; color: #0f172a;">Add Funds to Wallet</h3>
            <p style="margin: 4px 0 0 0; font-size: 0.85rem; color: #64748b;">Pay with Card (Demo Platform Card)</p>
        </div>

        <div class="rounded-2xl p-4 mb-5 bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 text-white shadow-lg" style="border-radius: 18px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 18px;">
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
                <label style="display: block; font-weight: 600; font-size: 0.88rem; margin-bottom: 8px; color: #0f172a;">Amount to Add (PKR) <span style="color:#ef4444;">*</span></label>
                <div style="position: relative;">
                    <span style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); font-weight: 700; color: #64748b;">Rs.</span>
                    <input type="number" id="add-funds-amount" name="amount" min="1" step="1" max="9999999" placeholder="Enter any amount" required style="width: 100%; padding: 14px 14px 14px 45px; border-radius: 10px; border: 1px solid #cbd5e1; font-size: 1.15rem; font-weight: 700; outline: none; background: #ffffff; color: #0f172a;">
                </div>
                <div style="display: flex; gap: 8px; margin-top: 10px;">
                    <button type="button" onclick="setQuickAmount(500)" style="flex:1; padding: 8px; border: 1px solid #e2e8f0; border-radius: 8px; background: #f1f5f9; font-size: 0.8rem; font-weight: 600; cursor: pointer; color: #0f172a;">+500</button>
                    <button type="button" onclick="setQuickAmount(1000)" style="flex:1; padding: 8px; border: 1px solid #e2e8f0; border-radius: 8px; background: #f1f5f9; font-size: 0.8rem; font-weight: 600; cursor: pointer; color: #0f172a;">+1000</button>
                    <button type="button" onclick="setQuickAmount(2500)" style="flex:1; padding: 8px; border: 1px solid #e2e8f0; border-radius: 8px; background: #f1f5f9; font-size: 0.8rem; font-weight: 600; cursor: pointer; color: #0f172a;">+2500</button>
                    <button type="button" onclick="setQuickAmount(5000)" style="flex:1; padding: 8px; border: 1px solid #e2e8f0; border-radius: 8px; background: #f1f5f9; font-size: 0.8rem; font-weight: 600; cursor: pointer; color: #0f172a;">+5000</button>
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


<!-- ═══ TOAST NOTIFICATION CONTAINER (Mobile-Style) ═══ -->
<div id="toast-container" class="toast-container" aria-live="polite" aria-atomic="true"></div>

<script>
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
                    const msg = (data.message || 'Funds added successfully!') + (data.reference_id ? `\nReference: ${data.reference_id}` : '');
                    showToast(msg, 'success', 'Top-Up Submitted');
                    closeAddFundsModal();
                    setTimeout(function () { window.location.reload(); }, 1100);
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
    // Auto scroll chat to bottom
    const chatContainer = document.getElementById('chat-messages');
    chatContainer.scrollTop = chatContainer.scrollHeight;
</script>
@endpush
