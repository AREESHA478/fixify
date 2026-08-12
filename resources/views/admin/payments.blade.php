@extends('layouts.admin')

@section('title', 'Payment Verification')
@section('page_title', 'Payment Verification')

@push('styles')
<style>
.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
}
.status-pending { background: #fef3c7; color: #92400e; }
.status-approved { background: #dcfce7; color: #166534; }
.status-rejected { background: #fee2e2; color: #991b1b; }

.action-btn {
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    border: none;
    transition: 0.2s;
}
.btn-approve { background: var(--success); color: white; }
.btn-reject { background: var(--danger); color: white; }
.btn-view { background: #e5e7eb; color: var(--charcoal); }

.screenshot-modal img {
    max-width: 100%;
    border-radius: 8px;
}
</style>
@endpush

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fa-solid fa-credit-card-check me-2"></i>All Payments</h5>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">
                        <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                    </div>
                @endif
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Payment ID</th>
                                <th>User</th>
                                <th>Booking ID</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Transaction ID</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($payments as $payment)
                            <tr>
                                <td>#{{ $payment->id }}</td>
                                <td>
                                    {{ $payment->user->name }}<br>
                                    <small class="text-muted">{{ $payment->user->email }}</small>
                                </td>
                                <td>#{{ $payment->booking_id }}</td>
                                <td class="fw-bold text-primary">Rs. {{ number_format($payment->amount, 2) }}</td>
                                <td>{{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}</td>
                                <td>{{ $payment->transaction_id ?? 'N/A' }}</td>
                                <td>
                                    <span class="status-badge status-{{ $payment->payment_status }}">
                                        {{ ucfirst($payment->payment_status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        @if ($payment->screenshot)
                                            <button class="action-btn btn-view" onclick="viewScreenshot('{{ asset('storage/' . $payment->screenshot) }}')">
                                                <i class="fa-solid fa-image"></i> Screenshot
                                            </button>
                                        @endif
                                        @if ($payment->payment_status == 'pending')
                                            <form action="{{ route('admin.payments.approve', $payment) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="action-btn btn-approve">
                                                    <i class="fa-solid fa-check"></i> Approve
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.payments.reject', $payment) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="action-btn btn-reject">
                                                    <i class="fa-solid fa-xmark"></i> Reject
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fa-solid fa-inbox" style="font-size: 2.5rem; margin-bottom: 1rem; display: block;"></i>
                                        No payments found.
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Screenshot Modal -->
<div class="modal fade" id="screenshotModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Payment Screenshot</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body screenshot-modal text-center">
                <img id="screenshotImage" src="" alt="Payment Screenshot">
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function viewScreenshot(url) {
    document.getElementById('screenshotImage').src = url;
    const modal = new bootstrap.Modal(document.getElementById('screenshotModal'));
    modal.show();
}
</script>
@endpush
