@extends('layouts.admin')

@section('title', 'Provider Management | FIXIFY Admin')
@section('page_title', 'Provider Management')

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
    .btn-decline { background: var(--danger); color: #fff; }
    .btn-view { background: #f3f4f6; color: var(--charcoal); }

    .provider-info h4 { font-size: 0.95rem; font-weight: 700; color: var(--charcoal); margin-bottom: 2px; }
    .provider-info p { font-size: 0.8rem; color: var(--muted); }
    .info-tag { font-size: 0.75rem; background: #f3f4f6; padding: 2px 8px; border-radius: 4px; color: var(--charcoal-mid); margin-top: 4px; display: inline-block; }

    /* Modal Styling */
    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.6); backdrop-filter: blur(5px); display: none; align-items: center; justify-content: center; z-index: 1000; padding: 20px; }
    .modal-overlay.open { display: flex; }
    .detail-modal { background: #fff; width: 100%; max-width: 650px; border-radius: 20px; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); animation: zoomIn 0.3s ease; }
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
      @if(session('error'))
        <div style="background:var(--danger); color:#fff; padding:15px; border-radius:12px; margin-bottom:25px; font-weight:600;">
          <i class="fa-solid fa-circle-xmark"></i> {{ session('error') }}
        </div>
      @endif

      <!-- ━━━━━ PENDING QUEUE ━━━━━ -->
      <div class="section-header">
        <div><h2>Pending Approval Queue</h2><p>Review new applications and manage service providers</p></div>
      </div>

      <div class="provider-card">
        <div class="table-responsive">
          <table class="adm-table">
            <thead>
              <tr>
                <th>Applicant profile</th>
                <th>Contact info</th>
                <th>Desired Category</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($pendingProviders as $provider)
                <tr>
                  <td>
                    <div class="provider-info">
                      <h4>{{ $provider->name }}</h4>
                      <p>{{ $provider->email }}</p>
                      <span class="info-tag">Applied: {{ $provider->created_at->diffForHumans() }}</span>
                    </div>
                  </td>
                  <td>
                    <div style="font-size:0.85rem; font-weight:600;"><i class="fa-solid fa-phone" style="color:var(--mustard);"></i> {{ $provider->serviceProvider->phone ?? 'N/A' }}</div>
                    <div style="font-size:0.75rem; color:var(--muted); margin-top:4px;">City: {{ $provider->serviceProvider->city ?? 'N/A' }}</div>
                  </td>
                  <td>
                    <div style="font-size:0.85rem; font-weight:700; color:var(--mustard-dark);">{{ is_array($provider->serviceProvider->service_category) ? implode(', ', $provider->serviceProvider->service_category) : ($provider->serviceProvider->service_category ?? 'Professional') }}</div>
                    <div style="font-size:0.75rem; color:var(--muted);">Location: {{ $provider->serviceProvider->city ?? 'N/A' }}</div>
                  </td>
                  <td>
                    <button class="action-btn btn-view" onclick="openDetails({{ json_encode($provider) }})"><i class="fa-solid fa-eye"></i> Review</button>
                  </td>
                </tr>
              @empty
                <tr><td colspan="4" style="text-align:center; padding:50px; color:var(--muted);">No pending applications at the moment.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <!-- ━━━━━ VERIFIED LIST ━━━━━ -->
      <div class="section-header" style="margin-top: 60px;">
        <div><h2>Verified Professionals</h2><p>Active and approved service providers on the platform</p></div>
      </div>

      <div class="provider-card" style="border-top: 3px solid var(--success);">
        <div class="table-responsive">
          <table class="adm-table">
            <thead>
              <tr>
                <th>Professional</th>
                <th>Category & Exp</th>
                <th>Location</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($approvedProviders as $provider)
                <tr>
                  <td>
                    <div class="provider-info">
                      <h4>{{ $provider->name }}</h4>
                      <p>{{ $provider->email }}</p>
                    </div>
                  </td>
                  <td>
                    <div style="font-size:0.85rem; font-weight:700; color:var(--mustard-dark);">{{ is_array($provider->serviceProvider->service_category) ? implode(', ', $provider->serviceProvider->service_category) : ($provider->serviceProvider->service_category ?? 'Professional') }}</div>
                    <div style="font-size:0.75rem; font-weight:600; color:var(--muted);">Exp: {{ $provider->serviceProvider->experience ?? 'N/A' }} Years</div>
                  </td>
                  <td><div style="font-size:0.85rem;">{{ $provider->serviceProvider->city ?? 'N/A' }}, {{ $provider->serviceProvider->area ?? 'N/A' }}</div></td>
                  <td><span class="status-badge status-approved">Verified</span></td>
                  <td>
                    <button class="action-btn btn-view" onclick="openDetails({{ json_encode($provider) }})"><i class="fa-solid fa-sliders"></i> Manage</button>
                  </td>
                </tr>
              @empty
                <tr><td colspan="5" style="text-align:center; padding:50px; color:var(--muted);">No approved providers found.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
@endsection

@section('modals')
<!-- Details Modal -->
<div class="modal-overlay" id="provider-modal">
  <div class="detail-modal">
    <div class="modal-header">
      <h3 id="m-name">Provider Details</h3>
      <button onclick="closeModal()" style="font-size:1.8rem; color:var(--muted); background:none; border:none; cursor:pointer;">&times;</button>
    </div>
    <div class="modal-body">
      <div class="grid-details">
        <div><div class="detail-label">Full Name</div><div class="detail-value" id="m-val-name"></div></div>
        <div><div class="detail-label">Email Address</div><div class="detail-value" id="m-val-email"></div></div>
        <div><div class="detail-label">Phone Number</div><div class="detail-value" id="m-val-phone"></div></div>
        <div><div class="detail-label">Professional Category</div><div class="detail-value" id="m-val-cat"></div></div>
        <div><div class="detail-label">Years of Experience</div><div class="detail-value" id="m-val-exp"></div></div>
        <div><div class="detail-label">Location</div><div class="detail-value" id="m-val-loc"></div></div>
        <div><div class="detail-label">Registration Date</div><div class="detail-value" id="m-val-date"></div></div>
        <div><div class="detail-label">Status</div><div class="detail-value" id="m-val-status"></div></div>
      </div>
      <div style="margin-top:25px;">
        <div class="detail-label">Business Bio / Description</div>
        <div class="detail-value" id="m-val-bio" style="font-weight:400; font-size:0.9rem; line-height:1.6; background:#f9fafb; padding:15px; border-radius:10px; border:1px solid var(--border);"></div>
      </div>
    </div>
    <div class="modal-footer" style="padding:20px 30px; border-top:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
       <div id="m-status-area"></div>
       <div style="display:flex; gap:8px; flex-wrap:wrap;" id="m-actions-area">
          <form id="f-approve" action="" method="POST" style="margin:0;">@csrf<input type="hidden" name="status" value="approved"><button type="submit" class="action-btn btn-approve"><i class="fa-solid fa-check"></i> Approve</button></form>
          <form id="f-decline" action="" method="POST" style="margin:0;">@csrf<input type="hidden" name="status" value="rejected"><button type="submit" class="action-btn btn-decline"><i class="fa-solid fa-xmark"></i> Decline / Suspend</button></form>
          <button type="button" class="action-btn btn-view" style="background:#e0f2fe; color:#0284c7;" onclick="closeModal(); openEditProviderModal(currentProvider);"><i class="fa-solid fa-pen-to-square"></i> Edit</button>
          <form id="f-delete" action="" method="POST" onsubmit="return confirm('Are you sure you want to delete this provider account?');" style="margin:0;">@csrf<button type="submit" class="action-btn btn-decline"><i class="fa-solid fa-trash"></i> Delete</button></form>
       </div>
    </div>
  </div>
</div>

<!-- Edit Provider Modal -->
<div class="modal-overlay" id="edit-provider-modal">
  <div class="detail-modal">
    <div class="modal-header">
      <h3 style="margin:0; font-size:1.1rem; font-weight:700;">Edit Provider Information</h3>
      <button onclick="closeEditProviderModal()" style="font-size:1.8rem; color:var(--muted); background:none; border:none; cursor:pointer;">&times;</button>
    </div>
    <form id="edit-provider-form" action="" method="POST">
      @csrf
      <div class="modal-body">
        <div style="margin-bottom:15px;">
          <label style="font-size:0.8rem; font-weight:700; color:var(--charcoal); display:block; margin-bottom:5px;">Full Name</label>
          <input type="text" name="name" id="ep-name" class="form-control" style="width:100%; padding:10px 14px; border:1px solid var(--border); border-radius:10px;" required>
        </div>
        <div style="margin-bottom:15px;">
          <label style="font-size:0.8rem; font-weight:700; color:var(--charcoal); display:block; margin-bottom:5px;">Email Address</label>
          <input type="email" name="email" id="ep-email" class="form-control" style="width:100%; padding:10px 14px; border:1px solid var(--border); border-radius:10px;" required>
        </div>
        <div style="margin-bottom:15px;">
          <label style="font-size:0.8rem; font-weight:700; color:var(--charcoal); display:block; margin-bottom:5px;">Phone Number</label>
          <input type="text" name="phone" id="ep-phone" class="form-control" style="width:100%; padding:10px 14px; border:1px solid var(--border); border-radius:10px;">
        </div>
        <div style="margin-bottom:15px;">
          <label style="font-size:0.8rem; font-weight:700; color:var(--charcoal); display:block; margin-bottom:5px;">City / Location</label>
          <input type="text" name="city" id="ep-city" class="form-control" style="width:100%; padding:10px 14px; border:1px solid var(--border); border-radius:10px;">
        </div>
        <div style="margin-bottom:15px;">
          <label style="font-size:0.8rem; font-weight:700; color:var(--charcoal); display:block; margin-bottom:5px;">Years of Experience</label>
          <input type="number" name="experience" id="ep-experience" min="0" max="50" class="form-control" style="width:100%; padding:10px 14px; border:1px solid var(--border); border-radius:10px;">
        </div>
        <div style="margin-bottom:15px;">
          <label style="font-size:0.8rem; font-weight:700; color:var(--charcoal); display:block; margin-bottom:5px;">Account Status</label>
          <select name="status" id="ep-status" class="form-control" style="width:100%; padding:10px 14px; border:1px solid var(--border); border-radius:10px;">
            <option value="approved">Approved / Verified</option>
            <option value="pending">Pending Review</option>
            <option value="rejected">Rejected / Suspended</option>
          </select>
        </div>
      </div>
      <div class="modal-footer" style="padding:20px 30px; border-top:1px solid var(--border); text-align:right;">
        <button type="button" class="action-btn btn-view" onclick="closeEditProviderModal()" style="margin-right:10px;">Cancel</button>
        <button type="submit" class="action-btn btn-approve"><i class="fa-solid fa-floppy-disk"></i> Save Provider Changes</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  let currentProvider = null;

  function openDetails(p) {
    currentProvider = p;
    const modal = document.getElementById('provider-modal');
    const sp = p.service_provider || {};
    
    document.getElementById('m-val-name').innerText = p.name;
    document.getElementById('m-val-email').innerText = p.email;
    document.getElementById('m-val-phone').innerText = sp.phone || 'N/A';
    document.getElementById('m-val-cat').innerText = Array.isArray(sp.service_category) ? sp.service_category.join(', ') : (sp.service_category || 'N/A');
    document.getElementById('m-val-exp').innerText = (sp.experience || '0') + ' Years';
    document.getElementById('m-val-loc').innerText = `${sp.city || 'N/A'}, ${sp.area || 'N/A'}`;
    document.getElementById('m-val-date').innerText = new Date(p.created_at).toLocaleDateString();
    document.getElementById('m-val-status').innerText = (sp.status || 'pending').toUpperCase();
    document.getElementById('m-val-bio').innerText = sp.bio || 'No description provided.';
    
    // Set Actions
    const approveForm = document.getElementById('f-approve');
    const declineForm = document.getElementById('f-decline');
    const deleteForm = document.getElementById('f-delete');
    const statusArea = document.getElementById('m-status-area');
    
    const statusRoute = `/admin/providers/${p.id}/status`;
    approveForm.action = statusRoute;
    declineForm.action = statusRoute;
    if (deleteForm) deleteForm.action = `/admin/providers/${p.id}/delete`;

    const currentStatus = sp.status || 'pending';
    if (currentStatus === 'approved') {
      statusArea.innerHTML = '<span class="status-badge status-approved">Verified Professional</span>';
    } else if (currentStatus === 'rejected') {
      statusArea.innerHTML = '<span class="status-badge status-rejected">Declined / Suspended</span>';
    } else {
      statusArea.innerHTML = '<span class="status-badge status-pending">Pending Review</span>';
    }

    modal.classList.add('open');
  }

  function closeModal() {
    document.getElementById('provider-modal').classList.remove('open');
  }

  function openEditProviderModal(p) {
    const sp = p.service_provider || {};
    document.getElementById('ep-name').value = p.name || '';
    document.getElementById('ep-email').value = p.email || '';
    document.getElementById('ep-phone').value = sp.phone || p.phone || '';
    document.getElementById('ep-city').value = sp.city || p.city || '';
    document.getElementById('ep-experience').value = sp.experience || '0';
    document.getElementById('ep-status').value = sp.status || 'pending';

    document.getElementById('edit-provider-form').action = `/admin/providers/${p.id}/update`;
    document.getElementById('edit-provider-modal').classList.add('open');
  }

  function closeEditProviderModal() {
    document.getElementById('edit-provider-modal').classList.remove('open');
  }

  // Close modal on click outside
  window.onclick = function(event) {
    const modal = document.getElementById('provider-modal');
    const editModal = document.getElementById('edit-provider-modal');
    if (event.target == modal) {
      closeModal();
    }
    if (event.target == editModal) {
      closeEditProviderModal();
    }
  }
</script>
@endpush