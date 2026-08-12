<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Fixify</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

    <div class="container dashboard-container" id="admin-dash-container">

        <div class="dash-grid">
            <!-- Left Column (Sidebar) -->
            <div class="dash-sidebar">
                <a href="{{ route('home') }}" class="logo sidebar-logo">Fixify Admin <i class="fa-solid fa-shield-halved"></i></a>
                <div class="dash-menu">
                    <a href="#" class="active" id="menu-overview"><i class="fa-solid fa-chart-pie"></i> Overview</a>
                    <a href="#" id="menu-users"><i class="fa-solid fa-users"></i> Manage Users</a>
                    <a href="#" id="menu-workers"><i class="fa-solid fa-helmet-safety"></i> Manage Workers</a>
                    <a href="#" id="menu-finances"><i class="fa-solid fa-file-invoice-dollar"></i> Finances</a>
                    <a href="#" class="logout-link" onclick="event.preventDefault(); document.getElementById('logout-form-admin').submit();">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                    </a>
                    <form id="logout-form-admin" action="{{ route('logout') }}" method="POST" style="display:none;">
                        @csrf
                    </form>
                </div>
            </div>

            <!-- Right Column (Main Content) -->
            <div class="dash-main">
                <div class="dash-header">
                    <div>
                        <h2>Admin Overview</h2>
                        <p style="color: #64748b;">Platform statistics and management.</p>
                    </div>
                </div>

                <!-- Overview View -->
                <div class="dash-view" id="view-overview">
                    <!-- Admin Stats -->
                    <div class="quick-actions">
                        <div class="action-card">
                            <h3 class="counter" data-target="1250" style="font-size: 1.8rem; color: var(--secondary-color); min-height: 34px;">0</h3>
                            <span>Total Users</span>
                        </div>
                        <div class="action-card">
                            <h3 class="counter" data-target="450" style="font-size: 1.8rem; color: var(--primary-color); min-height: 34px;" id="stat-workers">0</h3>
                            <span>Workers</span>
                        </div>
                        <div class="action-card">
                            <h3 class="counter" data-target="85" style="font-size: 1.8rem; color: #22c55e; min-height: 34px;">0</h3>
                            <span>Active Jobs</span>
                        </div>
                        <div class="action-card">
                            <h3 class="counter" data-target="24" style="font-size: 1.8rem; color: #6366f1; min-height: 34px;">0</h3>
                            <span>Pending</span>
                        </div>
                    </div>

                    <!-- Pending Verifications -->
                    <h3 style="margin-bottom: 20px; color: #1e293b;">Pending Worker Verifications</h3>
                    <div class="fav-list" id="admin-verification-list">
                        <div class="fav-item">
                            <img src="{{ asset('images/user-1.svg') }}" alt="User">
                            <div><h5>Rashid Minhas</h5><small>Carpenter • Application Submitted</small></div>
                            <button class="btn-sm-book btn-approve" style="background: #dcfce7; color: #166534;">Approve</button>
                        </div>
                        <div class="fav-item">
                            <img src="{{ asset('images/user-2.svg') }}" alt="User">
                            <div><h5>Kashif Ali</h5><small>Painter • ID Verification</small></div>
                            <button class="btn-sm-book btn-approve" style="background: #dcfce7; color: #166534;">Approve</button>
                        </div>
                        <div class="fav-item">
                            <img src="{{ asset('images/user-3.svg') }}" alt="User">
                            <div><h5>Zafar Iqbal</h5><small>Electrician • Documents Incomplete</small></div>
                            <button class="btn-sm-book btn-reject" style="background: #fee2e2; color: #991b1b;">Reject</button>
                        </div>
                    </div>

                    <div class="wallet-card" style="background: linear-gradient(135deg, #334155, #0f172a); margin-top: 30px;">
                        <h3>Total Revenue</h3>
                        <div class="balance">Rs. 450k</div>
                        <p style="font-size: 0.9rem; opacity: 0.8;">Platform Commission (10%)</p>
                    </div>
                </div>

                <!-- Other Views (Placeholder) -->
                <div class="dash-view" id="view-users" style="display: none;">
                    <h3 style="margin-bottom: 20px; color: #1e293b;">Manage Users</h3>
                    <div class="table-responsive">
                        <table class="dash-table" id="users-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody><!-- Dynamic Content --></tbody>
                        </table>
                    </div>
                </div>
                <div class="dash-view" id="view-workers" style="display: none;">
                    <h3 style="margin-bottom: 20px; color: #1e293b;">Manage Workers</h3>
                    <div class="table-responsive">
                        <table class="dash-table" id="workers-table">
                            <thead>
                                <tr>
                                    <th>Worker Name</th>
                                    <th>Profession</th>
                                    <th>Earnings</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody><!-- Dynamic Content --></tbody>
                        </table>
                    </div>
                </div>
                <div class="dash-view" id="view-finances" style="display: none;">
                    <h3 style="margin-bottom: 20px; color: #1e293b;">Finances</h3>
                    <div class="table-responsive">
                        <table class="dash-table" id="finances-table">
                            <thead>
                                <tr>
                                    <th>Trx ID</th>
                                    <th>User</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody><!-- Dynamic Content --></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
