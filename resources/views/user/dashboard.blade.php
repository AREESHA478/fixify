@extends('layouts.main')
@section('content')
    <div class="container dashboard-container" id="user-dash-container">

        <div class="dash-grid">
            <!-- Left Column (Sidebar) -->
            <div class="dash-sidebar">
                <a href="{{ route('home') }}" class="logo sidebar-logo">Fixify <i class="fa-solid fa-helmet-safety"></i></a>
                <!-- Menu -->
                <div class="dash-menu">
                    <a href="#" class="active" id="menu-dashboard"><i class="fa-solid fa-house"></i> Dashboard</a>
                    <a href="#" id="menu-bookings"><i class="fa-solid fa-calendar-check"></i> My Bookings</a>
                    <a href="#" id="menu-favorites"><i class="fa-solid fa-heart"></i> Favorites</a>
                    <a href="#" id="menu-settings"><i class="fa-solid fa-gear"></i> Settings</a>
                    <a href="#" class="logout-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>

            <!-- Right Column (Main Content) -->
            <div class="dash-main">
                <!-- Header -->
                <div class="dash-header">
                    <button class="ud-mobile-menu-btn" id="ud-sidebar-toggle" aria-label="Toggle Menu" onclick="document.querySelector('.dash-sidebar').classList.toggle('open'); document.getElementById('ud-sidebar-backdrop').classList.toggle('show');">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div>
                        <h2>Welcome, <span id="dashboard-username">{{ optional(auth()->user())->name }}</span>!</h2>
                        <p style="color: #64748b;">Here is what's happening with your account.</p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <button class="btn-icon-dash" id="notification-btn" title="Notifications"><i class="fa-regular fa-bell"></i><span class="badge-dot"></span></button>
                        <div class="user-profile-dash">
                            <label for="profile-pic-input" style="cursor: pointer;" title="Change Profile Picture">
                                <img src="{{ asset('images/user-1.svg') }}" class="dash-avatar" id="profile-pic-img" alt="User">
                            </label>
                            <input type="file" id="profile-pic-input" accept="image/*" style="display: none;">
                        </div>
                    </div>
                </div>

                <!-- Main Dashboard View -->
                <div class="dash-view" id="view-dashboard">
                    <!-- Wallet -->
                    <div class="wallet-card">
                        <h3>Fixify Wallet</h3>
                        <div class="balance wallet-balance-display" id="user-balance">Rs. {{ number_format(auth()->user()->wallet->balance ?? 0, 2) }}</div>
                        <button class="btn btn-primary btn-top-up" style="width: 100%; border-radius: 10px;">Add Funds</button>
                    </div>

                    <!-- Quick Actions -->
                    <div class="quick-actions">
<div class="action-card" onclick="window.location.href='{{ route('home') }}#workers';">

                            <div class="icon-circle"><i class="fa-solid fa-magnifying-glass"></i></div>
                            <span>Find Worker</span>
                        </div>
                        <div class="action-card btn-top-up">
                            <div class="icon-circle"><i class="fa-solid fa-wallet"></i></div>
                            <span>Top Up</span>
                        </div>
                        <div class="action-card" id="action-history">
                            <div class="icon-circle"><i class="fa-solid fa-clock-rotate-left"></i></div>
                            <span>History</span>
                        </div>
                        <div class="action-card emergency" id="dash-emergency-btn">
                            <div class="icon-circle"><i class="fa-solid fa-triangle-exclamation"></i></div>
                            <span>Emergency</span>
                        </div>
                    </div>

                    <!-- Active Booking -->
                    <h3 style="margin-bottom: 20px; color: #1e293b;">Active Booking</h3>
                    <!-- This section is now dynamic via script.js -->
                    <div id="user-active-booking"></div>
                </div>

                <!-- My Bookings View -->
                <div class="dash-view" id="view-bookings" style="display: none;">
                    <h3 style="margin-bottom: 20px; color: #1e293b;">My Bookings</h3>
                    <div class="history-list">
                        <div class="history-item">
                            <div class="hi-icon"><i class="fa-solid fa-check"></i></div>
                            <div class="hi-details"><h4>Plumbing Repair with Usman Khan</h4><p>15 Oct 2024 • Rs. 800</p></div>
                            <div class="hi-status completed">Completed</div>
                        </div>
                        <div class="history-item">
                            <div class="hi-icon cancel"><i class="fa-solid fa-xmark"></i></div>
                            <div class="hi-details"><h4>AC Service with Bilal Hassan</h4><p>12 Oct 2024 • Rs. 0</p></div>
                            <div class="hi-status cancelled">Cancelled</div>
                        </div>
                    </div>
                </div>

                <!-- Favorites View -->
                <div class="dash-view" id="view-favorites" style="display: none;">
                    <h3 style="margin-bottom: 20px; color: #1e293b;">Favorite Pros ❤️</h3>
                    <div class="fav-list">
                        <div class="fav-item">
                            <img src="{{ asset('images/user-2.svg') }}">
                            <div><h5>Sana Malik</h5><small>Interior</small></div>
                            <button class="btn-sm-book" data-worker-id="3">Book Now</button>
                        </div>
                        <div class="fav-item">
                            <img src="{{ asset('images/user-3.svg') }}">
                            <div><h5>Usman Khan</h5><small>Plumber</small></div>
                            <button class="btn-sm-book" data-worker-id="2">Book Now</button>
                        </div>
                    </div>
                </div>

                <!-- Settings View -->
                <div class="dash-view" id="view-settings" style="display: none;">
                    <h3 style="margin-bottom: 20px; color: #1e293b;">Settings</h3>
                    <div class="detail-section" style="margin-bottom: 30px;">
                        <h2>Profile Information</h2>
                        <form id="user-profile-form">
                            <div class="form-group"><label>Full Name</label><input type="text" id="user-name-input" class="form-control" value="{{ optional(auth()->user())->name }}"></div>
                            <div class="form-group"><label>Email Address</label><input type="email" id="user-email-display" class="form-control" value="{{ optional(auth()->user())->email }}" disabled></div>
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="ud-sidebar-backdrop" id="ud-sidebar-backdrop" onclick="document.querySelector('.dash-sidebar').classList.remove('open'); document.getElementById('ud-sidebar-backdrop').classList.remove('show');"></div>
@endsection
