@extends('layouts.admin')

@section('title', 'Booking Management')
@section('page_title', 'Booking Management')

@push('styles')
<style>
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
  .badge-status.rejected { background: #fef2f2; color: #b91c1c; }
  
  .badge-payment {
    font-size: 0.72rem;
    font-weight: 700;
  }
  .text-success { color: var(--success); }
  .text-danger { color: var(--danger); }
  .text-warning { color: var(--warning); }

  /* Downsize pagination previous/next icons */
  nav[role="navigation"] svg {
    width: 14px;
    height: 14px;
    display: inline-block;
    vertical-align: middle;
  }
  nav[role="navigation"] span, nav[role="navigation"] a {
    padding: 4px 8px !important;
    font-size: 0.75rem !important;
  }
</style>
@endpush

@section('content')
<div class="adm-card">
  <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
    <span class="card-title"><i class="fa-solid fa-calendar-days" style="color:var(--mustard);margin-right:8px"></i> Platform Booking Operations</span>
  </div>
  
  <div class="card-body" style="padding:0; overflow-x: auto;">
    @if($bookings->count() > 0)
      <table class="table-premium">
        <thead>
          <tr>
            <th>Booking ID</th>
            <th>Customer</th>
            <th>Provider</th>
            <th>Service</th>
            <th>Schedule</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Payment Details</th>
          </tr>
        </thead>
        <tbody>
          @foreach($bookings as $booking)
            <tr>
              <td>#{{ $booking->id }}</td>
              <td><strong>{{ $booking->customer->name ?? 'N/A' }}</strong></td>
              <td>{{ $booking->provider->name ?? 'N/A' }}</td>
              <td>{{ $booking->service->title ?? 'N/A' }}</td>
              <td>
                {{ \Carbon\Carbon::parse($booking->booking_date)->format('M d, Y') }}<br>
                <small style="color: var(--muted)">{{ $booking->booking_time }}</small>
              </td>
              <td><strong>Rs. {{ number_format($booking->total_price) }}</strong></td>
              <td>
                <span class="badge-status {{ $booking->status }}">{{ $booking->status }}</span>
              </td>
              <td>
                <span class="badge-payment {{ in_array($booking->payment_status, ['paid', 'paid_cash']) ? 'text-success' : 'text-danger' }}">
                  {{ strtoupper($booking->payment_method ?? 'CASH') }} ({{ ucfirst($booking->payment_status ?? 'pending') }})
                </span>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @else
      <div style="padding: 50px; text-align: center; color: var(--muted);">
        <i class="fa-solid fa-calendar-xmark" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 12px;"></i>
        <p>No bookings found on the platform.</p>
      </div>
    @endif
  </div>
  
  @if($bookings->hasPages())
    <div style="padding: 20px; border-top: 1px solid var(--border)">
      {{ $bookings->links() }}
    </div>
  @endif
</div>
@endsection
