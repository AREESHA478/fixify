@extends('layouts.admin')

@section('title', 'Service Requests | FIXIFY Admin')
@section('page_title', 'Service Requests')

@push('styles')
  <style>
    .request-card { background: #fff; border-radius: 16px; border: 1px solid var(--border); overflow: hidden; margin-bottom: 40px; }
    .table-responsive { width: 100%; overflow-x: auto; }
    .adm-table { width: 100%; border-collapse: collapse; text-align: left; }
    .adm-table th { padding: 16px 20px; background: #f9fafb; font-size: 0.75rem; font-weight: 700; color: var(--muted); text-transform: uppercase; border-bottom: 1px solid var(--border); }
    .adm-table td { padding: 18px 20px; border-bottom: 1px solid var(--border); vertical-align: middle; }

    .status-badge { padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; }
    .status-pending { background: #fef3c7; color: #92400e; }
    .status-approved { background: #dcfce7; color: #16a34a; }
    .status-rejected { background: #fee2e2; color: #991b1b; }

    .request-type-badge { padding: 4px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 700; }
    .type-add { background: #dbeafe; color: #1e40af; }
    .type-change { background: #fef3c7; color: #92400e; }

    .action-btn { padding: 8px 14px; border-radius: 8px; font-size: 0.8rem; font-weight: 600; cursor: pointer; border: none; transition: 0.2s; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; }
    .btn-approve { background: var(--success); color: #fff; }
    .btn-reject { background: var(--danger); color: #fff; }
    .btn-view { background: #f3f4f6; color: var(--charcoal); }

    .provider-info h4 { font-size: 0.95rem; font-weight: 700; color: var(--charcoal); margin-bottom: 2px; }
    .provider-info p { font-size: 0.8rem; color: var(--muted); }
    .info-tag { font-size: 0.75rem; background: #f3f4f6; padding: 2px 8px; border-radius: 4px; color: var(--charcoal-mid); margin-top: 4px; display: inline-block; }

    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.6); backdrop-filter: blur(5px); display: none; align-items: center; justify-content: center; z-index: 1000; padding: 20px; }
    .modal-overlay.open { display: flex; }
    .detail-modal { background: #fff; width: 100%; max-width: 700px; border-radius: 20px; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); animation: zoomIn 0.3s ease; }
    @keyframes zoomIn { from { transform: scale(0.95); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    .modal-header { padding: 25px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; background: #fdfdfd; }
    .modal-body { padding: 30px; max-height: 70vh; overflow-y: auto; }
    .grid-details { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .detail-label { font-size: 0.75rem; color: var(--muted); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 700; margin-bottom: 6px; }
    .detail-value { font-size: 1rem; font-weight: 600; color: var(--charcoal); }
    .text-area { width: 100%; min-height: 100px; border: 1px solid var(--border); border-radius: 8px; padding: 12px; font-size: 0.9rem; resize: vertical; }
  </style>
@endpush

@section('content')
      <div class="section-header">
        <div><h2>Service Change/Add Requests</h2><p>Review and manage provider service requests</p></div>
      </div>

      <div class="request-card">
        <div class="table-responsive">
          <table class="adm-table">
            <thead>
              <tr>
                <th>Provider</th>
                <th>Request Details</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($serviceRequests as $request)
                <tr>
                  <td>
                    <div class="provider-info">
                      <h4>{{ $request->serviceProvider->user->name ?? 'Unknown' }}</h4>
                      <p>{{ $request->serviceProvider->user->email ?? 'N/A' }}</p>
                    </div>
                  </td>
                  <td>
                    <div>
                      <span class="request-type-badge {{ $request->request_type === 'add_new' ? 'type-add' : 'type-change' }}">
                        {{ $request->request_type === 'add_new' ? 'Add New' : 'Change' }}
                      </span>
                    </div>
                    <div style="margin-top: 8px;">
                      <div style="font-size: 0.8rem; color: var(--muted);">Current: <span style="font-weight: 600;">{{ $request->current_category }}</span></div>
                      <div style="font-size: 0.8rem; color: var(--mustard-dark); font-weight: 700;">Requesting: {{ $request->requested_category }}</div>
                    </div>
                  </td>
                  <td>
                    <span class="status-badge status-{{ $request->status }}">{{ ucfirst($request->status) }}</span>
                    @if($request->admin_note)
                      <div style="font-size: 0.75rem; color: var(--muted); margin-top: 4px;"><i class="fa-solid fa-comment"></i> Note added</div>
                    @endif
                  </td>
                  <td>
                    <div style="font-size: 0.85rem; font-weight: 600;">{{ $request->created_at->format('M d, Y') }}</div>
                    <div style="font-size: 0.75rem; color: var(--muted);">{{ $request->created_at->diffForHumans() }}</div>
                  </td>
                  <td>
                    <div style="display:flex; gap:8px;">
                      <button class="action-btn btn-view" onclick='openDetails(@json($request))'>View</button>
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="5" style="text-align:center; padding:50px; color:var(--muted);">No service requests at the moment.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
@endsection

@section('modals')
<div class="modal-overlay" id="request-modal">
  <div class="detail-modal">
    <div class="modal-header">
      <h3>Service Request Details</h3>
      <button onclick="closeModal()" style="font-size:1.8rem; color:var(--muted); background:none; border:none; cursor:pointer;">&times;</button>
    </div>
    <div class="modal-body">
      <div class="grid-details">
        <div><div class="detail-label">Provider Name</div><div class="detail-value" id="m-val-provider"></div></div>
        <div><div class="detail-label">Request Type</div><div class="detail-value" id="m-val-type"></div></div>
        <div><div class="detail-label">Current Category</div><div class="detail-value" id="m-val-current"></div></div>
        <div><div class="detail-label">Requested Category</div><div class="detail-value" id="m-val-requested"></div></div>
        <div><div class="detail-label">Request Date</div><div class="detail-value" id="m-val-date"></div></div>
        <div><div class="detail-label">Status</div><div class="detail-value" id="m-val-status"></div></div>
      </div>
      <div style="margin-top:25px;">
        <div class="detail-label">Reason for Request</div>
        <div class="detail-value" id="m-val-reason" style="font-weight:400; font-size:0.9rem; line-height:1.6; background:#f9fafb; padding:15px; border-radius:10px; border:1px solid var(--border);"></div>
      </div>
      <div style="margin-top:20px;">
        <div class="detail-label">Admin Note (Optional)</div>
        <textarea id="m-admin-note" class="text-area" placeholder="Add a note about this decision..."></textarea>
      </div>
    </div>
    <div class="modal-footer" style="padding:20px 30px; border-top:1px solid var(--border); display:flex; justify-content:space-between; align-items:center;">
       <div id="m-status-display"></div>
       <div style="display:flex; gap:10px;" id="m-actions-area">
          <button id="btn-approve" class="action-btn btn-approve">Approve Request</button>
          <button id="btn-reject" class="action-btn btn-reject">Reject Request</button>
       </div>
    </div>
  </div>
</div>

<div id="toast-container"></div>
@endsection

@push('scripts')
<script>
  let currentRequestId = null;

  function openDetails(request) {
    const modal = document.getElementById('request-modal');
    currentRequestId = request.id;

    document.getElementById('m-val-provider').innerText = request.service_provider && request.service_provider.user ? request.service_provider.user.name : 'Unknown';
    document.getElementById('m-val-type').innerText = request.request_type === 'add_new' ? 'Add New Service' : 'Change Existing Service';
    document.getElementById('m-val-current').innerText = request.current_category;
    document.getElementById('m-val-requested').innerText = request.requested_category;
    document.getElementById('m-val-date').innerText = new Date(request.created_at).toLocaleDateString();
    document.getElementById('m-val-status').innerText = request.status.charAt(0).toUpperCase() + request.status.slice(1);
    document.getElementById('m-val-reason').innerText = request.reason;
    document.getElementById('m-admin-note').value = request.admin_note || '';

    const statusDisplay = document.getElementById('m-status-display');
    const actionsArea = document.getElementById('m-actions-area');

    const statusBadge = document.createElement('span');
    statusBadge.className = 'status-badge status-' + request.status;
    statusBadge.innerText = request.status.charAt(0).toUpperCase() + request.status.slice(1);
    statusDisplay.innerHTML = '';
    statusDisplay.appendChild(statusBadge);

    if (request.status !== 'pending') {
      actionsArea.style.display = 'none';
    } else {
      actionsArea.style.display = 'flex';
    }

    modal.classList.add('open');
  }

  function closeModal() {
    document.getElementById('request-modal').classList.remove('open');
    currentRequestId = null;
  }

  document.getElementById('btn-approve').addEventListener('click', function() {
    updateRequestStatus('approved');
  });

  document.getElementById('btn-reject').addEventListener('click', function() {
    updateRequestStatus('rejected');
  });

  function updateRequestStatus(status) {
    if (!currentRequestId) return;

    const adminNote = document.getElementById('m-admin-note').value;

    fetch('/admin/service-requests/' + currentRequestId + '/status', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify({
        status: status,
        admin_note: adminNote
      })
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
      if (data.success) {
        showToast(data.message, 'success');
        closeModal();
        setTimeout(function() { location.reload(); }, 1000);
      } else {
        showToast(data.message || 'Failed to update request', 'error');
      }
    })
    .catch(function(err) {
      console.error('Error:', err);
      showToast('Failed to update request', 'error');
    });
  }

  function showToast(message, type) {
    type = type || 'info';
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    const color = type === 'success' ? '#16a34a' : (type === 'error' ? '#dc2626' : '#2563eb');
    const icon = type === 'success' ? 'fa-circle-check' : (type === 'error' ? 'fa-circle-xmark' : 'fa-info-circle');
    toast.style.cssText = 'background: white; padding: 15px 25px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border-left: 5px solid ' + color + '; display: flex; align-items: center; gap: 12px; animation: slideIn 0.3s ease; margin-bottom: 10px;';
    toast.innerHTML = '<i class="fa-solid ' + icon + '" style="color: ' + color + '; font-size: 1.2rem;"></i><span style="font-weight: 600; color: #1f2937;">' + message + '</span>';
    container.appendChild(toast);

    setTimeout(function() {
      toast.style.animation = 'slideOut 0.3s ease';
      setTimeout(function() { toast.remove(); }, 300);
    }, 3000);
  }

  const style = document.createElement('style');
  style.textContent = '@keyframes slideIn { from { transform: translateX(120%); opacity: 0; } to { transform: translateX(0); opacity: 1; } } @keyframes slideOut { from { transform: translateX(0); opacity: 1; } to { transform: translateX(120%); opacity: 0; } }';
  document.head.appendChild(style);

  window.onclick = function(event) {
    const modal = document.getElementById('request-modal');
    if (event.target == modal) {
      closeModal();
    }
  }
</script>
@endpush
