<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Provider Dashboard - Fixify</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

    <div class="container dashboard-container" id="provider-dash-container">

        <div class="dash-grid">
            <!-- Left Column (Sidebar) -->
            <div class="dash-sidebar">
                <a href="{{ route('home') }}" class="logo sidebar-logo">Fixify Partner <i class="fa-solid fa-briefcase"></i></a>
                <div class="dash-menu">
                    <a href="#" class="active" id="menu-dashboard"><i class="fa-solid fa-gauge"></i> Dashboard</a>
                    <a href="#" id="menu-jobs"><i class="fa-solid fa-list-check"></i> My Jobs</a>
                    <a href="#" id="menu-reviews"><i class="fa-solid fa-star"></i> Reviews</a>
                    <a href="#" id="menu-profile"><i class="fa-solid fa-user"></i> Profile</a>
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
                <div class="dash-header">
                    <div>
                        <h2>Hello, <span id="provider-username">{{ optional(auth()->user())->name }}</span>!</h2>
                        <p style="color: #64748b;">You have 2 new job requests today.</p>
                    </div>
                    <div class="user-profile-dash">
                        <label for="profile-pic-input" style="cursor: pointer;" title="Change Profile Picture">
                            <img src="{{ asset('images/hero-worker.svg') }}" class="dash-avatar" id="profile-pic-img" alt="Worker">
                        </label>
                        <input type="file" id="profile-pic-input" accept="image/*" style="display: none;">
                    </div>
                </div>

                <!-- Main Dashboard View -->
                <div class="dash-view" id="view-dashboard">
                    <div class="wallet-card">
                        <h3>Total Earnings</h3>
                        <div class="balance wallet-balance-display" id="provider-balance">Rs. {{ number_format(auth()->user()->wallet->balance ?? 0, 2) }}</div>
                        <p style="font-size: 0.9rem; opacity: 0.8;">This Month</p>
                        <button class="btn btn-secondary" id="btn-withdraw" style="width: 100%; margin-top: 15px; border: 1px solid rgba(255,255,255,0.3);">Withdraw</button>
                    </div>

                    <!-- Stats Row -->
                    <div class="quick-actions" style="grid-template-columns: repeat(3, 1fr);">
                        <div class="action-card"><h3 style="color: var(--primary-color); font-size: 2rem;">4.8</h3><span>Rating</span></div>
                        <div class="action-card"><h3 style="color: var(--secondary-color); font-size: 2rem;">12</h3><span>Jobs Done</span></div>
                        <div class="action-card"><h3 style="color: #22c55e; font-size: 2rem;">95%</h3><span>Completion</span></div>
                    </div>

                    <!-- New Job Request -->
                    <h3 style="margin-bottom: 20px; color: #1e293b;">New Job Request</h3>
                    <div id="provider-requests-container"></div>

                    <!-- Recent History -->
                    <h3 style="margin: 30px 0 20px; color: #1e293b;">Recent Jobs</h3>
                    <div class="history-item">
                        <div class="hi-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="hi-details"><h4>Kitchen Sink Repair</h4><p>Yesterday • Johar Town</p></div>
                        <div class="hi-status completed">+ Rs. 800</div>
                    </div>
                </div>

                <!-- My Jobs View -->
                <div class="dash-view" id="view-jobs" style="display: none;">
                    <h3 style="margin-bottom: 20px; color: #1e293b;">Job History</h3>
                    <div class="history-item">
                        <div class="hi-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="hi-details"><h4>Kitchen Sink Repair</h4><p>Yesterday • Johar Town</p></div>
                        <div class="hi-status completed">+ Rs. 800</div>
                    </div>
                </div>

                <!-- Reviews View -->
                <div class="dash-view" id="view-reviews" style="display: none;">
                    <h3 style="margin-bottom: 20px; color: #1e293b;">Customer Reviews</h3>
                    <div class="review-item">
                        <div class="review-header"><strong>Ali</strong><span class="rating"><i class="fa-solid fa-star"></i> 5.0</span></div>
                        <p>Great work, very professional!</p>
                    </div>
                </div>

                <!-- Profile View -->
                <div class="dash-view" id="view-profile" style="display: none;">
                    <h3 style="margin-bottom: 20px; color: #1e293b;">Edit Profile</h3>
                    <div class="detail-section">
                        <form id="provider-profile-form">
                            <div class="form-group"><label>Full Name</label><input type="text" id="provider-name-input" class="form-control" value="{{ optional(auth()->user())->name }}"></div>
                            <div class="form-group">
                                <label>Profession</label>
                                <select class="form-control">
                                    <option>Plumber</option>
                                    <option>Electrician</option>
                                    <option>Carpenter</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
    <script>
        // Sync LocalStorage on Dashboard Load
        const providerName = {!! json_encode(optional(auth()->user())->name) !!};
        const providerEmail = {!! json_encode(optional(auth()->user())->email) !!};
        
        if (providerName) {
            localStorage.setItem('mazdoor_user_name', providerName);
            localStorage.setItem('mazdoor_provider_name', providerName);
        }
        if (providerEmail) {
            localStorage.setItem('mazdoor_current_email', providerEmail);
        }
    </script>
</body>
</html>
