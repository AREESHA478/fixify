<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin Dashboard') — Fixify</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}">
  @stack('styles')
</head>
<body class="admin-body {{ auth()->check() && auth()->user()->dark_theme ? 'dark-mode' : '' }}">

<div class="adm-layout">

  <!-- ═══ SIDEBAR BACKDROP (Mobile) ═══ -->
  <div class="adm-sidebar-backdrop" id="adm-sidebar-backdrop"></div>

  <!-- ═══ SIDEBAR ═══ -->
  <aside class="adm-sidebar" id="adm-sidebar">
    <div class="sidebar-brand">
      <div class="brand-icon"><i class="fa-solid fa-shield-halved"></i></div>
      <div>
        <div class="brand-text">Fixify</div>
        <div class="brand-sub">Admin Panel</div>
      </div>
    </div>

    <div class="sidebar-admin-profile">
      <img src="https://ui-avatars.com/api/?name=Admin&background=D4A017&color=fff" alt="Admin">
      <div class="sadmin-info">
        <div class="sadmin-name">Super Admin</div>
        <div class="sadmin-role">Platform Controller</div>
      </div>
    </div>

    <nav class="sidebar-nav">
      <div class="sidebar-label">Main</div>
      <a href="{{ route('admin.dashboard') }}" class="nav-item {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}">
        <div class="nav-icon"><i class="fa-solid fa-chart-pie"></i></div>
        <span>Dashboard</span>
      </a>

      <div class="sidebar-label">Management</div>
      <a href="{{ route('admin.bookings') }}" class="nav-item {{ Request::routeIs('admin.bookings') ? 'active' : '' }}">
        <div class="nav-icon"><i class="fa-solid fa-calendar-check"></i></div>
        <span>Bookings</span>
        @php $pendingBookingsCount = \App\Models\Booking::where('status', 'pending')->count(); @endphp
        @if($pendingBookingsCount > 0)
          <span class="nav-badge">{{ $pendingBookingsCount }}</span>
        @endif
      </a>
      <a href="{{ route('admin.users') }}" class="nav-item {{ Request::routeIs('admin.users') ? 'active' : '' }}">
        <div class="nav-icon"><i class="fa-solid fa-users"></i></div>
        <span>Users</span>
      </a>
      <a href="{{ route('admin.providers') }}" class="nav-item {{ Request::routeIs('admin.providers') ? 'active' : '' }}">
        <div class="nav-icon"><i class="fa-solid fa-helmet-safety"></i></div>
        <span>Providers</span>
        @php $pendingProvidersCount = \App\Models\ServiceProvider::where('status', 'pending')->count(); @endphp
        @if($pendingProvidersCount > 0)
          <span class="nav-badge">{{ $pendingProvidersCount }}</span>
        @endif
      </a>
      <a href="{{ route('admin.service-requests') }}" class="nav-item {{ Request::routeIs('admin.service-requests') ? 'active' : '' }}">
        <div class="nav-icon"><i class="fa-solid fa-file-circle-question"></i></div>
        <span>Service Requests</span>
        @php $pendingRequestsCount = \App\Models\ServiceRequest::where('status', 'pending')->count(); @endphp
        @if($pendingRequestsCount > 0)
          <span class="nav-badge">{{ $pendingRequestsCount }}</span>
        @endif
      </a>

      <div class="sidebar-label">Platform</div>
      <a href="{{ route('admin.reviews') }}" class="nav-item {{ Request::routeIs('admin.reviews') ? 'active' : '' }}">
        <div class="nav-icon"><i class="fa-solid fa-star"></i></div>
        <span>Reviews & Ratings</span>
      </a>
      <a href="{{ route('admin.notifications') }}" class="nav-item {{ Request::routeIs('admin.notifications') ? 'active' : '' }}">
        <div class="nav-icon"><i class="fa-solid fa-bell"></i></div>
        <span>Notifications</span>
      </a>

      <div class="sidebar-label">Support</div>
      <a href="{{ route('admin.contacts') }}" class="nav-item {{ Request::routeIs('admin.contacts') ? 'active' : '' }}">
        <div class="nav-icon"><i class="fa-solid fa-envelope"></i></div>
        <span>Contact Messages</span>
        @php $unreadContactsCount = \App\Models\Contact::where('is_read', false)->count(); @endphp
        @if($unreadContactsCount > 0)
          <span class="nav-badge contact-unread-badge">{{ $unreadContactsCount }}</span>
        @endif
      </a>

      <div class="sidebar-label">System</div>
      <a href="{{ route('admin.settings') }}" class="nav-item {{ Request::routeIs('admin.settings') ? 'active' : '' }}">
        <div class="nav-icon"><i class="fa-solid fa-gear"></i></div>
        <span>Settings</span>
      </a>
    </nav>

    <div class="sidebar-footer">
      <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none">@csrf</form>
      <button class="sidebar-logout" onclick="document.getElementById('logout-form').submit()">
        <div class="nav-icon"><i class="fa-solid fa-right-from-bracket"></i></div>
        <span>Logout</span>
      </button>
    </div>
  </aside>

  <!-- ═══ MAIN ═══ -->
  <main class="adm-main" id="adm-main">
    <!-- TOPBAR -->
    <div class="adm-topbar">
      <div class="topbar-left">
        <button class="sidebar-mobile-toggle" id="sidebar-mobile-toggle" title="Menu" aria-label="Toggle sidebar">
          <i class="fa-solid fa-bars"></i>
        </button>
        <div class="topbar-title">@yield('page_title', 'Dashboard')</div>
      </div>
      <div class="topbar-right">
        <div class="topbar-actions" style="position: relative; display: flex; align-items: center; gap: 15px;">
          @php
            $unreadNotifCount = auth()->check() ? auth()->user()->notifications()->where('read', false)->count() : 0;
          @endphp
          <button class="topbar-btn" id="notif-bell-btn" title="Notifications">
            <i class="fa-solid fa-bell"></i>
            <span class="notif-dot" id="notif-bell-dot" style="{{ $unreadNotifCount > 0 ? '' : 'display:none;' }}"></span>
          </button>
          
          <!-- Notifications Dropdown -->
          <div class="notif-dropdown" id="notif-dropdown-el" style="display: none; position: absolute; right: 45px; top: 45px; width: 320px; background: white; border: 1px solid var(--border); border-radius: 12px; box-shadow: var(--shadow-lg); z-index: 1000; overflow: hidden; text-align: left;">
            <div style="padding: 12px 16px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; background: #fafafa;">
              <span style="font-weight: 600; font-size: 0.85rem; color: var(--charcoal);">Notifications</span>
              <button id="mark-all-read-btn" style="font-size: 0.75rem; color: var(--mustard); font-weight: 600; cursor: pointer;">Mark all read</button>
            </div>
            <div id="notif-list-container" style="max-height: 250px; overflow-y: auto; font-size: 0.8rem;">
              <!-- Dynamic notifications loaded via JS -->
            </div>
            <div style="padding: 10px; text-align: center; border-top: 1px solid var(--border); background: #fafafa;">
              <a href="{{ route('admin.notifications') }}" style="font-size: 0.75rem; font-weight: 600; color: var(--charcoal-mid); display: block; text-decoration: none;">View All Notifications</a>
            </div>
          </div>

          <img src="https://ui-avatars.com/api/?name=Admin&background=D4A017&color=fff" class="topbar-avatar" alt="">
        </div>
      </div>
    </div>

    <div class="adm-page">
        @yield('content')
    </div>
  </main>
</div>

@yield('modals')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function () {
  var sidebar = document.getElementById('adm-sidebar');
  var backdrop = document.getElementById('adm-sidebar-backdrop');
  var toggleBtn = document.getElementById('sidebar-mobile-toggle');

  function openSidebar() {
    if (sidebar) sidebar.classList.add('sidebar-open');
    if (backdrop) backdrop.classList.add('show');
  }

  function closeSidebar() {
    if (sidebar) sidebar.classList.remove('sidebar-open');
    if (backdrop) backdrop.classList.remove('show');
  }

  function toggleSidebar() {
    if (sidebar && sidebar.classList.contains('sidebar-open')) {
      closeSidebar();
    } else {
      openSidebar();
    }
  }

  if (toggleBtn) {
    toggleBtn.addEventListener('click', function (e) {
      e.stopPropagation();
      toggleSidebar();
    });
  }

  if (backdrop) {
    backdrop.addEventListener('click', function () {
      closeSidebar();
    });
  }

  window.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeSidebar();
  });

  window.addEventListener('resize', function () {
    if (window.innerWidth > 991) {
      closeSidebar();
    }
  });
})();

// Notifications Dropdown JS
(function () {
  var bellBtn = document.getElementById('notif-bell-btn');
  var dropdown = document.getElementById('notif-dropdown-el');
  var notifDot = document.getElementById('notif-bell-dot');
  var notifContainer = document.getElementById('notif-list-container');
  var markAllReadBtn = document.getElementById('mark-all-read-btn');

  if (bellBtn && dropdown) {
    bellBtn.addEventListener('click', function (e) {
      e.stopPropagation();
      if (dropdown.style.display === 'none') {
        dropdown.style.display = 'block';
        loadNotificationsDropdown();
      } else {
        dropdown.style.display = 'none';
      }
    });

    document.addEventListener('click', function () {
      dropdown.style.display = 'none';
    });

    dropdown.addEventListener('click', function (e) {
      e.stopPropagation();
    });
  }

  function loadNotificationsDropdown() {
    if (!notifContainer) return;
    notifContainer.innerHTML = '<div style="padding: 20px; text-align: center; color: var(--muted);"><i class="fa-solid fa-spinner fa-spin"></i> Loading...</div>';
    fetch('/api/notifications')
      .then(function (res) { return res.json(); })
      .then(function (data) {
        if (data.success && data.notifications.length > 0) {
          notifContainer.innerHTML = '';
          data.notifications.slice(0, 5).forEach(function (n) {
            var item = document.createElement('div');
            item.style.padding = '12px 16px';
            item.style.borderBottom = '1px solid var(--border)';
            item.style.background = n.read ? 'white' : '#fffbeb';
            item.style.display = 'flex';
            item.style.justifyContent = 'space-between';
            item.style.alignItems = 'center';
            item.style.gap = '10px';

            var btnHtml = !n.read ? '<button class="admin-topbar-mark-read" data-id="' + n.id + '" style="background: none; border: none; color: var(--mustard); font-weight: 700; font-size: 0.75rem; cursor: pointer; white-space: nowrap;"><i class="fa-solid fa-check"></i> Read</button>' : '';

            item.innerHTML = '<div style="flex: 1;"><div style="font-weight: 600; color: var(--charcoal); margin-bottom: 2px;">' + escapeHtml(n.title) + '</div>' +
                             '<div style="color: var(--charcoal-mid); font-size: 0.78rem;">' + escapeHtml(n.message) + '</div></div>' + btnHtml;
            notifContainer.appendChild(item);
          });
          if (data.unread_count > 0) {
            if (notifDot) notifDot.style.display = 'inline-block';
          } else {
            if (notifDot) notifDot.style.display = 'none';
          }
        } else {
          notifContainer.innerHTML = '<div style="padding: 20px; text-align: center; color: var(--muted);">No notifications found.</div>';
          if (notifDot) notifDot.style.display = 'none';
        }
      })
      .catch(function () {
        notifContainer.innerHTML = '<div style="padding: 20px; text-align: center; color: var(--danger);">Failed to load.</div>';
      });
  }

  function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
  }

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.admin-topbar-mark-read');
    if (btn) {
      e.stopPropagation();
      var id = btn.getAttribute('data-id');
      fetch('/api/notifications/' + id + '/mark-read', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
          'Accept': 'application/json'
        }
      })
      .then(function (res) { return res.json(); })
      .then(function (data) {
        if (data.success) {
          loadNotificationsDropdown();
        }
      });
    }
  });

  if (markAllReadBtn) {
    markAllReadBtn.addEventListener('click', function () {
      fetch('/api/notifications/mark-all-read', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
          'Accept': 'application/json'
        }
      })
      .then(function (res) { return res.json(); })
      .then(function (data) {
        if (data.success) {
          loadNotificationsDropdown();
          if (notifDot) notifDot.style.display = 'none';
        }
      });
    });
  }
})();
</script>
@stack('scripts')
</body>
</html>