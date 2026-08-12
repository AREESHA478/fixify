@extends('layouts.admin')

@section('title', 'Withdrawal Management | FIXIFY Admin')
@section('page_title', 'Withdrawal Management')

@push('styles')
  <style>
    .provider-card { background: #fff; border-radius: 16px; border: 1px solid var(--border); overflow: hidden; margin-bottom: 40px; }
    .table-responsive { width: 100%; overflow-x: auto; }
    .adm-table { width: 100%; border-collapse: collapse; text-align: left; }
    .adm-table th { padding: 16px 20px; background: #f9fafb; font-size: 0.75rem; font-weight: 700; color: var(--muted); text-transform: uppercase; border-bottom: 1px solid var(--border); }
    .adm-table td { padding: 18px 20px; border-bottom: 1px solid var(--border); vertical-align: middle; }
    
    .status-badge { padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; }
    .status-pending { background: #fef3c7; color: #92400e; }
    .status-approved { background: #dcfce7; color: #166534; }
    .status-rejected { background: #fee2e2; color: #991b1b; }
    
    .action-btn { padding: 8px 14px; border-radius: 8px; font-size: 0.8rem; font-weight: 600; cursor: pointer; border: none; transition: 0.2s; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; }
    .btn-approve { background: var(--success); color: #fff; }
    .btn-reject { background: var(--danger); color: #fff; }
    .btn-view { background: #f3f4f6; color: var(--charcoal); }

    .provider-info h4 { font-size: 0.95rem; font-weight: 700; color: var(--charcoal); margin-bottom: 2px; }
    .provider-info p { font-size: 0.8rem; color: var(--muted); }
    .info-tag { font-size: 0.75rem; background: #f3f4f6; padding: 2px 8px; border-radius: 4px; color: var(--charcoal-mid); margin-top: 4px; display: inline-block; }

    /* Modal Styling */
    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.6); backdrop-filter: blur(5px); display: none; align-items: center; justify-content: center; z-index: 1000; padding: 20px; }
    .modal-overlay.open { display: flex; }
    .detail-modal { background: #fff; width: 100%; max-width: 700px; border-radius: 20px; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); animation: zoomIn 0.3s ease; }
    @keyframes zoomIn { from { transform: scale(0.95); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    .modal-header { padding: 25px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; background: #fdfdfd; }
    .modal-body { padding: 30px; max-height: 70vh; overflow-y: auto; }
    .grid-details { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .detail-label { font-size: 0.75rem; color: var(--muted); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 700; margin-bottom: 6px; }
    .detail-value { font-size: 1rem; font-weight: 600; color: var(--charcoal); }
  </style>
@endpush

@section('content')
      @if(session('success'))
        <div style="background:var(--success); color:#fff; padding:15px; border-radius:12px; margin-bottom:25px; font-weight:600;">
          <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
      @endif

      <!-- ━━━━━ WITHDRAWAL QUEUE ━━━━━ -->
      <div class="section-header">
        <div><h2>Withdrawal Requests</h2><p>Review and manage provider withdrawal requests</p></div>
      </div>

      <div class="provider-card">
        <div class="table-responsive">
          <table class="adm-table">
            <thead>
              <tr>
                <th>Provider</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($withdrawals as $withdrawal)
                <tr>
                  <td>
                    <div class="provider-info">
                      <h4>{{ $withdrawal->wallet->user->name ?? 'N/A' }}</h4>
                      <p>{{ $withdrawal->wallet->user->email ?? 'N/A' }}</p>
                      <span class="info-tag">Provider ID: {{ $withdrawal->wallet->user_id ?? 'N/A' }}</span>
                    </div>
                  </td>
                  <td>
                    <div style="font-size:1rem; font-weight:700; color:var(--mustard-dark);">Rs. {{ number_format($withdrawal->amount, 2) }}</div>
                  </td>
                  <td>
                    <div style="font-size:0.85rem; font-weight:600;">{{ ucwords(str_replace('_', ' ', $withdrawal->method)) }}</div>
                  </td>
                  <td>
                    <div style="font-size:0.85rem; color:var(--muted);">{{ $withdrawal->created_at->diffForHumans() }}</div>
                    <div style="font-size:0.75rem; color:var(--muted);">{{ $withdrawal->created_at->format('M d, Y') }}</div>
                  </td>
                  <td>
                    @if($withdrawal->status === 'pending')
                      <span class="status-badge status-pending">Pending</span>
                    @elseif($withdrawal->status === 'approved')
                      <span class="status-badge status-approved">Approved</span>
                    @else
                      <span class="status-badge status-rejected">Rejected</span>
                    @endif
                  </td>
                  <td>
                    <div style="display:flex; gap:8px;">
                      @if($withdrawal->status === 'pending')
                        <button class="action-btn btn-view" onclick="openDetails({{ json_encode($withdrawal) }})">Review</button>
                      @endif
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="6" style="text-align:center; padding:50px; color:var(--muted);">No withdrawal requests at the moment.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
@endsection

@section('modals')
<!-- Details Modal -->
<div class="modal-overlay" id="withdrawal-modal">
  <div class="detail-modal">
    <div class="modal-header">
      <h3>Withdrawal Request Details</h3>
      <button onclick="closeModal()" style="font-size:1.8rem; color:var(--muted); background:none; border:none; cursor:pointer;">&times;</button>
    </div>
    <div class="modal-body">
      <div class="grid-details">
        <div><div class="detail-label">Provider Name</div><div class="detail-value" id="m-val-name"></div></div>
        <div><div class="detail-label">Email Address</div><div class="detail-value" id="m-val-email"></div></div>
        <div><div class="detail-label">Amount</div><div class="detail-value" id="m-val-amount"></div></div>
        <div><div class="detail-label">Method</div><div class="detail-value" id="m-val-method"></div></div>
        <div><div class="detail-label">Request Date</div><div class="detail-value" id="m-val-date"></div></div>
      </div>
      
      @if(old('details'))
        <div style="margin-top:20px;">
          <div class="detail-label">Payment Details</div>
          <div class="detail-value" id="m-val-details" style="font-weight:400; font-size:0.9rem; line-height:1.6; background:#f9fafb; padding:15px; border-radius:10px; border:1px solid var(--border);"></div>
        </div>
      @endif
    </div>
    <div class="modal-footer" style="padding:20px 30px; border-top:1px solid var(--border); display:flex; justify-content:space-between; align-items:center;">
       <div id="m-status-area"></div>
       <div style="display:flex; gap:10px;" id="m-actions-area">
          <form id="f-approve" action="" method="POST">@csrf<button type="submit" class="action-btn btn-approve">Approve</button></form>
          <form id="f-reject" action="" method="POST">@csrf<input type="hidden" name="note" id="reject-note" placeholder="Reason for rejection (optional)"><button type="submit" class="action-btn btn-reject">Reject</button></form>
       </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function openDetails(withdrawal) {
    const modal = document.getElementById('withdrawal-modal');
    
    document.getElementById('m-val-name').innerText = withdrawal.wallet?.user?.name || 'N/A';
    document.getElementById('m-val-email').innerText = withdrawal.wallet?.user?.email || 'N/A';
    document.getElementById('m-val-amount').innerText = 'Rs. ' + Number(withdrawal.amount).toLocaleString(undefined, {minimumFractionDigits: 2});
    document.getElementById('m-val-method').innerText = withdrawal.method.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
    document.getElementById('m-val-date').innerText = new Date(withdrawal.created_at).toLocaleDateString();
    
    // Set payment details
    const detailsContainer = document.getElementById('m-val-details');
    if (withdrawal.details) {
      let detailsHtml = '';
      if (typeof withdrawal.details === 'object') {
        for (let key in withdrawal.details) {
          detailsHtml += `<div style="margin-bottom: 8px;"><b>${key.replace('_', ' ')}:</b> ${withdrawal.details[key]}</div>`;
        }
      } else {
        detailsHtml = withdrawal.details;
      }
      detailsContainer.innerHTML = detailsHtml;
    } else {
      detailsContainer.innerHTML = 'No payment details provided.';
    }
    
    // Set form actions
    const approveForm = document.getElementById('f-approve');
    const rejectForm = document.getElementById('f-reject');
    const actionArea = document.getElementById('m-actions-area');
    const statusArea = document.getElementById('m-status-area');
    
    approveForm.action = `/admin/withdrawals/${withdrawal.id}/approve`;
    rejectForm.action = `/admin/withdrawals/${withdrawal.id}/reject`;

    if (withdrawal.status !== 'pending') {
      actionArea.style.display = 'none';
      statusArea.innerHTML = `<span class="status-badge status-${withdrawal.status}">${withdrawal.status.charAt(0).toUpperCase() + withdrawal.status.slice(1)}</span>`;
    } else {
      actionArea.style.display = 'flex';
      statusArea.innerHTML = '<span class="status-badge status-pending">Pending</span>';
    }

    modal.classList.add('open');
  }

  function closeModal() {
    document.getElementById('withdrawal-modal').classList.remove('open');
  }

  // Close modal on click outside
  window.onclick = function(event) {
    const modal = document.getElementById('withdrawal-modal');
    if (event.target == modal) {
      closeModal();
    }
  }
</script>
@endpush
