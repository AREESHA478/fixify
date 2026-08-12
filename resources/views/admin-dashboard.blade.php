@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page_title', 'Dashboard')

@push('styles')
<style>
  /* ═══ CUSTOM OVERVIEW STYLES ═══ */
  .metrics-grid-6 {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
  }
  .metric-card-simple {
    background: var(--bg-card);
    border-radius: var(--radius-md);
    border: 1px solid var(--border);
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: transform var(--transition), box-shadow var(--transition);
  }
  .metric-card-simple:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-md);
  }
  .metric-card-simple .m-icon-box {
    width: 48px;
    height: 48px;
    border-radius: var(--radius-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
  }
  .metric-card-simple.users .m-icon-box { background: rgba(59, 130, 246, 0.1); color: #3B82F6; }
  .metric-card-simple.providers .m-icon-box { background: rgba(212, 160, 23, 0.1); color: var(--mustard); }
  .metric-card-simple.bookings .m-icon-box { background: rgba(34, 197, 94, 0.1); color: #22C55E; }
  .metric-card-simple.pending-bk .m-icon-box { background: rgba(245, 158, 11, 0.1); color: #F59E0B; }
  .metric-card-simple.completed-bk .m-icon-box { background: rgba(16, 185, 129, 0.1); color: #10B981; }
  .metric-card-simple.pending-ver .m-icon-box { background: rgba(239, 68, 68, 0.1); color: #EF4444; }

  .metric-card-simple .m-details {
    display: flex;
    flex-direction: column;
  }
  .metric-card-simple .m-val {
    font-size: 1.6rem;
    font-weight: 700;
    color: var(--charcoal);
    line-height: 1.2;
  }
  .metric-card-simple .m-lbl {
    font-size: 0.8rem;
    color: var(--muted);
    font-weight: 500;
  }

  /* Layout grids */
  .grid-layout-row {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 25px;
    margin-bottom: 25px;
  }
  @media (max-width: 991px) {
    .grid-layout-row {
      grid-template-columns: 1fr;
    }
  }

  /* Lists and Tables */
  .table-premium {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.85rem;
  }
  .table-premium th {
    text-align: left;
    padding: 12px;
    background: #f9fafb;
    color: var(--muted);
    font-weight: 600;
    border-bottom: 1px solid var(--border);
  }
  .table-premium td {
    padding: 12px;
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
  }
  .badge-status {
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 0.72rem;
    font-weight: 600;
    text-transform: uppercase;
  }
  .badge-status.pending { background: #fffbeb; color: #b45309; }
  .badge-status.accepted { background: #eff6ff; color: #1d4ed8; }
  .badge-status.completed { background: #ecfdf5; color: #047857; }
  .badge-status.cancelled { background: #fef2f2; color: #b91c1c; }
  
  /* Empty States */
  .empty-state {
    padding: 40px 20px;
    text-align: center;
    color: var(--muted);
  }
  .empty-state i {
    font-size: 2.5rem;
    color: #cbd5e1;
    margin-bottom: 12px;
  }

  /* List widgets */
  .list-item-flex {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px;
    border-bottom: 1px solid var(--border);
  }
  .list-item-flex:last-child {
    border-bottom: none;
  }
  .provider-avatar-circle {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    object-fit: cover;
    background: #e2e8f0;
  }

  .activity-feed-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
  }
  .activity-item-flex {
    display: flex;
    gap: 12px;
    align-items: flex-start;
  }
  .activity-icon-wrap {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: rgba(212, 160, 23, 0.1);
    color: var(--mustard);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
  }
  .activity-body {
    flex-grow: 1;
    font-size: 0.82rem;
  }
  .activity-body strong {
    color: var(--charcoal);
  }
  .activity-body p {
    color: var(--muted);
    margin-top: 2px;
  }
  .activity-time {
    font-size: 0.75rem;
    color: var(--muted);
    white-space: nowrap;
  }
</style>
@endpush

@section('content')
<div class="adm-view active" id="view-dashboard">
  
  <!-- Header -->
  <div class="section-header">
    <div>
      <h2>Platform Overview</h2>
      <p>Real-time metrics for Fixify Service Platform</p>
    </div>
    <div style="display:flex;align-items:center;gap:8px;font-size:0.82rem;color:var(--muted)">
      <span class="live-dot"></span> Live Database Connected
    </div>
  </div>

  <!-- 6 Summary Metric Cards -->
  <div class="metrics-grid-6">
    <div class="metric-card-simple users">
      <div class="m-icon-box"><i class="fa-solid fa-users"></i></div>
      <div class="m-details">
        <span class="m-val" id="ctr-users" data-val="{{ $totalUsers }}">{{ $totalUsers }}</span>
        <span class="m-lbl">Total Users</span>
      </div>
    </div>
    <div class="metric-card-simple providers">
      <div class="m-icon-box"><i class="fa-solid fa-helmet-safety"></i></div>
      <div class="m-details">
        <span class="m-val" id="ctr-providers" data-val="{{ $totalProviders }}">{{ $totalProviders }}</span>
        <span class="m-lbl">Total Providers</span>
      </div>
    </div>
    <div class="metric-card-simple bookings">
      <div class="m-icon-box"><i class="fa-solid fa-calendar-check"></i></div>
      <div class="m-details">
        <span class="m-val" id="ctr-bookings" data-val="{{ $totalBookings }}">{{ $totalBookings }}</span>
        <span class="m-lbl">Total Bookings</span>
      </div>
    </div>
    <div class="metric-card-simple pending-bk">
      <div class="m-icon-box"><i class="fa-solid fa-clock"></i></div>
      <div class="m-details">
        <span class="m-val" id="ctr-pending-bookings" data-val="{{ $pendingBookings }}">{{ $pendingBookings }}</span>
        <span class="m-lbl">Pending Bookings</span>
      </div>
    </div>
    <div class="metric-card-simple completed-bk">
      <div class="m-icon-box"><i class="fa-solid fa-circle-check"></i></div>
      <div class="m-details">
        <span class="m-val" id="ctr-completed-bookings" data-val="{{ $completedBookings }}">{{ $completedBookings }}</span>
        <span class="m-lbl">Completed Bookings</span>
      </div>
    </div>
    <div class="metric-card-simple pending-ver">
      <div class="m-icon-box"><i class="fa-solid fa-user-shield"></i></div>
      <div class="m-details">
        <span class="m-val" id="ctr-pending-verification" data-val="{{ $pendingProviderVerification }}">{{ $pendingProviderVerification }}</span>
        <span class="m-lbl">Pending Verification</span>
      </div>
    </div>
  </div>

  <!-- Row 1: Booking Analytics & Pending Actions -->
  <div class="grid-layout-row">
    <!-- Booking Analytics Chart -->
    <div class="adm-card">
      <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-chart-line" style="color:var(--mustard);margin-right:8px"></i> Booking Analytics (Last 7 Days)</span>
      </div>
      <div class="card-body">
        @if($hasBookingData)
          <div style="position:relative; height: 280px; width: 100%;">
            <canvas id="chart-bookings-7days"></canvas>
          </div>
        @else
          <div class="empty-state">
            <i class="fa-regular fa-chart-bar"></i>
            <p>No booking data available.</p>
          </div>
        @endif
      </div>
    </div>

    <!-- Pending Actions -->
    <div class="adm-card">
      <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-list-check" style="color:var(--mustard);margin-right:8px"></i> Pending Actions</span>
      </div>
      <div class="card-body" style="padding: 10px 0;">
        <div class="list-item-flex">
          <div>
            <strong>Provider Verifications</strong>
            <div style="font-size:0.75rem;color:var(--muted)">Pending application review</div>
          </div>
          <span style="font-size: 1.1rem; font-weight: 700; color: var(--danger)">{{ $pendingActions['provider_verifications'] }}</span>
        </div>
        <div class="list-item-flex">
          <div>
            <strong>Contact Messages</strong>
            <div style="font-size:0.75rem;color:var(--muted)">Unread customer emails</div>
          </div>
          <span style="font-size: 1.1rem; font-weight: 700; color: var(--info)">{{ $pendingActions['contact_messages'] }}</span>
        </div>
        <div class="list-item-flex">
          <div>
            <strong>Booking Issues / Payments</strong>
            <div style="font-size:0.75rem;color:var(--muted)">Manual screenshots pending check</div>
          </div>
          <span style="font-size: 1.1rem; font-weight: 700; color: var(--warning)">{{ $pendingActions['booking_issues'] }}</span>
        </div>
        <div class="list-item-flex">
          <div>
            <strong>Category Requests</strong>
            <div style="font-size:0.75rem;color:var(--muted)">Provider service request forms</div>
          </div>
          <span style="font-size: 1.1rem; font-weight: 700; color: var(--charcoal)">{{ $pendingActions['category_requests'] }}</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Row 2: Recent Bookings & Top Services -->
  <div class="grid-layout-row">
    <!-- Recent Bookings -->
    <div class="adm-card">
      <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-receipt" style="color:var(--mustard);margin-right:8px"></i> Recent Bookings</span>
      </div>
      <div class="card-body" style="padding:0; overflow-x: auto;">
        @if($recentBookings->count() > 0)
          <table class="table-premium">
            <thead>
              <tr>
                <th>Booking ID</th>
                <th>Customer</th>
                <th>Provider</th>
                <th>Service</th>
                <th>Area</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach($recentBookings as $b)
                <tr>
                  <td>#{{ $b->id }}</td>
                  <td>{{ $b->customer->name ?? 'N/A' }}</td>
                  <td>{{ $b->provider->name ?? 'N/A' }}</td>
                  <td>{{ $b->service->title ?? 'N/A' }}</td>
                  <td>{{ $b->area ?? 'N/A' }}</td>
                  <td>{{ \Carbon\Carbon::parse($b->booking_date)->format('M d, Y') }}</td>
                  <td>
                    <span class="badge-status {{ $b->status }}">{{ $b->status }}</span>
                  </td>
                  <td>
                    <a href="{{ route('bookings.show', $b->id) }}" class="btn btn-outline" style="padding: 4px 8px; font-size: 0.72rem;">View</a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @else
          <div class="empty-state">
            <i class="fa-solid fa-receipt"></i>
            <p>No recent bookings.</p>
          </div>
        @endif
      </div>
    </div>

    <!-- Top Services -->
    <div class="adm-card">
      <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-ranking-star" style="color:var(--mustard);margin-right:8px"></i> Top Services</span>
      </div>
      <div class="card-body" style="padding: 10px 0;">
        @if($topServices->count() > 0)
          @foreach($topServices as $service)
            <div class="list-item-flex">
              <div>
                <strong>{{ $service->name }}</strong>
              </div>
              <span style="font-weight: 600; color: var(--mustard); font-size: 0.9rem;">{{ $service->count }} bookings</span>
            </div>
          @endforeach
        @else
          <div class="empty-state">
            <i class="fa-solid fa-ranking-star"></i>
            <p>No service data.</p>
          </div>
        @endif
      </div>
    </div>
  </div>

  <!-- Row 3: Newly Registered Providers & Recent Reviews -->
  <div class="grid-layout-row">
    <!-- Newly Registered Providers -->
    <div class="adm-card">
      <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-user-plus" style="color:var(--mustard);margin-right:8px"></i> Newly Registered Providers</span>
      </div>
      <div class="card-body" style="padding:0;">
        @if($recentProviders->count() > 0)
          <table class="table-premium">
            <thead>
              <tr>
                <th>Profile</th>
                <th>Name</th>
                <th>Service Categories</th>
                <th>Area</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @foreach($recentProviders as $p)
                <tr>
                  <td>
                    @if($p->profile_picture)
                      <img src="{{ asset('storage/' . $p->profile_picture) }}" class="provider-avatar-circle" alt="">
                    @else
                      <img src="https://ui-avatars.com/api/?name={{ urlencode($p->user->name ?? 'P') }}&background=D4A017&color=fff" class="provider-avatar-circle" alt="">
                    @endif
                  </td>
                  <td>{{ $p->user->name ?? 'N/A' }}</td>
                  <td>
                    @if(is_array($p->service_category))
                      {{ implode(', ', $p->service_category) }}
                    @else
                      {{ $p->service_category ?? 'N/A' }}
                    @endif
                  </td>
                  <td>{{ $p->area ?? 'N/A' }}</td>
                  <td>
                    <span class="badge-status {{ $p->status }}">{{ $p->status }}</span>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        @else
          <div class="empty-state">
            <i class="fa-solid fa-user-gear"></i>
            <p>No recent providers.</p>
          </div>
        @endif
      </div>
    </div>

    <!-- Recent Reviews -->
    <div class="adm-card">
      <div class="card-header">
        <span class="card-title"><i class="fa-solid fa-comment-dots" style="color:var(--mustard);margin-right:8px"></i> Recent Reviews</span>
      </div>
      <div class="card-body" style="padding: 10px 0;">
        @if($recentReviews->count() > 0)
          @foreach($recentReviews as $r)
            <div class="list-item-flex" style="flex-direction:column; align-items:flex-start; gap:6px;">
              <div style="display:flex; justify-content:space-between; width:100%; font-size:0.8rem;">
                <strong>{{ $r->customer->name ?? 'Customer' }} → {{ $r->provider->user->name ?? 'Provider' }}</strong>
                <span style="color: var(--warning)">
                  @for($i = 1; $i <= 5; $i++)
                    <i class="fa-{{ $i <= $r->rating ? 'solid' : 'regular' }} fa-star"></i>
                  @endfor
                </span>
              </div>
              <div style="font-size:0.78rem; color:var(--charcoal-mid);">"{{ $r->text }}"</div>
              <div style="font-size:0.7rem; color:var(--muted)">{{ $r->created_at->diffForHumans() }}</div>
            </div>
          @endforeach
        @else
          <div class="empty-state">
            <i class="fa-regular fa-comment"></i>
            <p>No reviews available.</p>
          </div>
        @endif
      </div>
    </div>
  </div>

  <!-- Row 4: Live Activity -->
  <div class="adm-card" style="margin-top: 25px;">
    <div class="card-header">
      <span class="card-title"><span class="live-dot"></span> Live Activity Feed</span>
    </div>
    <div class="card-body" style="padding: 20px;">
      @if($liveActivities->count() > 0)
        <div class="activity-feed-list">
          @foreach($liveActivities as $act)
            <div class="activity-item-flex">
              <div class="activity-icon-wrap">
                <i class="fa-solid {{ $act['icon'] }}"></i>
              </div>
              <div class="activity-body">
                <span>{!! $act['text'] !!}</span>
                <p>{{ $act['sub'] }}</p>
              </div>
              <div class="activity-time">
                {{ $act['time']->diffForHumans() }}
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div class="empty-state">
          <i class="fa-solid fa-wave-square"></i>
          <p>No recent activity.</p>
        </div>
      @endif
    </div>
  </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  // Animating the metrics counter
  function animateCounter(el, target, duration = 1200) {
    const startTime = performance.now();
    const isFloat = target % 1 !== 0;
    function update(now) {
      const prog = Math.min((now - startTime) / duration, 1);
      const cur = prog * target;
      el.textContent = (isFloat ? cur.toFixed(1) : Math.floor(cur).toLocaleString());
      if (prog < 1) requestAnimationFrame(update);
    }
    requestAnimationFrame(update);
  }

  document.querySelectorAll('.metric-card-simple .m-val').forEach(el => {
    const target = parseFloat(el.getAttribute('data-val') || '0');
    if (target > 0) {
      animateCounter(el, target);
    }
  });

  // Render Chart if data exists
  @if($hasBookingData)
    const ctx = document.getElementById('chart-bookings-7days').getContext('2d');
    
    // Create soft mustard gradient
    const gradient = ctx.createLinearGradient(0, 0, 0, 260);
    gradient.addColorStop(0, 'rgba(212,160,23,0.35)');
    gradient.addColorStop(1, 'rgba(212,160,23,0.02)');

    new Chart(ctx, {
      type: 'line',
      data: {
        labels: {!! json_encode($bookingAnalyticsLabels) !!},
        datasets: [{
          label: 'Bookings',
          data: {!! json_encode($bookingAnalytics) !!},
          borderColor: '#D4A017',
          backgroundColor: gradient,
          tension: 0.35,
          fill: true,
          pointRadius: 5,
          pointBackgroundColor: '#D4A017',
          borderWidth: 2.5
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false }
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: { font: { size: 10 } }
          },
          y: {
            grid: { color: '#ebebeb' },
            ticks: {
              font: { size: 10 },
              stepSize: 1,
              precision: 0
            }
          }
        }
      }
    });
  @endif
});
</script>
@endpush