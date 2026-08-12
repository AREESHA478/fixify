@extends('layouts.admin')

@section('title', 'Admin - User Management | FIXIFY')
@section('page_title', 'User Management')

@push('styles')
  <style>
    /* Custom adjustments for User List inside the dashboard layout */
    .user-info-card { background: #fff; border-radius: 12px; border: 1px solid var(--border); overflow: hidden; margin-bottom: 30px; }
    .table-responsive { width: 100%; overflow-x: auto; }
    .adm-table { width: 100%; border-collapse: collapse; text-align: left; }
    .adm-table th { padding: 16px 20px; background: #f9fafb; font-size: 0.75rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid var(--border); }
    .adm-table td { padding: 18px 20px; border-bottom: 1px solid var(--border); vertical-align: middle; }
    .adm-table tr:last-child td { border-bottom: none; }
    .adm-table tr:hover { background: #fcfcfb; }
    
    .u-name { font-weight: 600; color: var(--charcoal); font-size: 0.95rem; }
    .u-email { color: var(--muted); font-size: 0.8rem; margin-top: 2px; }
    
    .role-badge { padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: 700; display: inline-flex; align-items: center; gap: 5px; text-transform: uppercase; }
    .badge-cust { background: rgba(34, 197, 94, 0.1); color: var(--success); }
    .badge-prov { background: rgba(212, 160, 23, 0.15); color: var(--mustard-dark); }
    
    .view-btn { padding: 8px 16px; border-radius: 8px; border: 1.5px solid var(--border); font-size: 0.82rem; font-weight: 600; color: var(--charcoal-mid); transition: all 0.2s; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; }
    .view-btn:hover { border-color: var(--mustard); color: var(--mustard); background: var(--champagne); }

    /* Modal Styling */
    .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); backdrop-filter: blur(4px); display: none; align-items: center; justify-content: center; z-index: 1000; padding: 20px; }
    .modal-overlay.open { display: flex; }
    .user-modal { background: #fff; width: 100%; max-width: 500px; border-radius: 20px; overflow: hidden; box-shadow: var(--shadow-lg); animation: slideUp 0.3s ease; }
    @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    .modal-header { padding: 20px 25px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; background: var(--champagne); }
    .modal-body { padding: 25px; }
    .detail-item { margin-bottom: 18px; }
    .detail-label { font-size: 0.75rem; color: var(--muted); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 700; margin-bottom: 4px; }
    .detail-value { font-size: 0.95rem; font-weight: 600; color: var(--charcoal); }
    .modal-footer { padding: 15px 25px; border-top: 1px solid var(--border); text-align: right; }
  </style>
@endpush

@section('content')
      <div class="section-header">
        <div><h2>User Directory</h2><p>View and manage all registered customers on Fixify</p></div>
      </div>

      <!-- Stats Overview -->
      <div class="metrics-grid" style="grid-template-columns: repeat(4, 1fr); margin-bottom: 30px;">
        <div class="metric-card">
          <div class="metric-icon" style="background:rgba(59, 130, 246, 0.1); color:#3b82f6;"><i class="fa-solid fa-users"></i></div>
          <div class="metric-value" style="font-size:1.5rem;">{{ $stats['total'] }}</div>
          <div class="metric-label">All Accounts</div>
        </div>
        <div class="metric-card">
          <div class="metric-icon" style="background:rgba(34, 197, 94, 0.1); color:#22c55e;"><i class="fa-solid fa-user-check"></i></div>
          <div class="metric-value" style="font-size:1.5rem;">{{ $stats['customers'] }}</div>
          <div class="metric-label">Total Customers</div>
        </div>
        <div class="metric-card">
          <div class="metric-icon" style="background:rgba(212, 160, 23, 0.1); color:#D4A017;"><i class="fa-solid fa-helmet-safety"></i></div>
          <div class="metric-value" style="font-size:1.5rem;">{{ $stats['providers'] }}</div>
          <div class="metric-label">Service Providers</div>
        </div>
        <div class="metric-card">
          <div class="metric-icon" style="background:rgba(239, 68, 68, 0.1); color:#ef4444;"><i class="fa-solid fa-clock-rotate-left"></i></div>
          <div class="metric-value" style="font-size:1.5rem;">{{ $stats['pending'] }}</div>
          <div class="metric-label">Pending Apps</div>
        </div>
      </div>

      <div class="user-info-card">
        <div class="table-responsive">
          <table class="adm-table">
            <thead>
              <tr>
                <th>User Detail</th>
                <th>Role</th>
                <th>Location</th>
                <th>Joined Date</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($customers as $user)
                <tr>
                  <td>
                    <div style="display:flex; align-items:center; gap:12px;">
                      <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random" style="width:38px; height:38px; border-radius:50%;" alt="">
                      <div>
                        <div class="u-name">{{ $user->name }}</div>
                        <div class="u-email">{{ $user->email }}</div>
                      </div>
                    </div>
                  </td>
                  <td>
                    <span class="role-badge {{ $user->role === 'customer' ? 'badge-cust' : 'badge-prov' }}">
                      <i class="fa-solid {{ $user->role === 'customer' ? 'fa-user' : 'fa-helmet-safety' }}"></i>
                      {{ ucfirst($user->role) }}
                    </span>
                  </td>
                  <td><div style="font-size:0.85rem; font-weight:500;">{{ $user->city ?? 'N/A' }}</div></td>
                  <td><div style="font-size:0.82rem; color:var(--muted);">{{ $user->created_at->format('M d, Y') }}</div></td>
                  <td>
                    <button class="view-btn" onclick="openUserModal({{ json_encode($user) }})">
                      <i class="fa-solid fa-eye"></i> Details
                    </button>
                  </td>
                </tr>
              @empty
                <tr><td colspan="5" style="text-align:center; padding:40px; color:var(--muted);">No users found.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
@endsection

@section('modals')
<!-- User Detail Modal -->
<div class="modal-overlay" id="user-modal">
  <div class="user-modal">
    <div class="modal-header">
      <h3 style="margin:0; font-size:1.1rem; font-weight:700;">User Profile Information</h3>
      <button onclick="closeUserModal()" style="background:none; border:none; font-size:1.5rem; color:var(--muted); cursor:pointer;">&times;</button>
    </div>
    <div class="modal-body">
      <div style="text-align:center; margin-bottom:25px;">
        <img id="m-avatar" src="" style="width:80px; height:80px; border-radius:50%; border:3px solid #fff; box-shadow:0 4px 10px rgba(0,0,0,0.1);" alt="">
        <h4 id="m-name" style="margin:10px 0 2px; font-size:1.2rem;"></h4>
        <div id="m-role" class="role-badge" style="margin-top:5px;"></div>
      </div>
      
      <div class="detail-item">
        <div class="detail-label">Email Address</div>
        <div class="detail-value" id="m-email"></div>
      </div>
      <div class="detail-item">
        <div class="detail-label">Phone Number</div>
        <div class="detail-value" id="m-phone"></div>
      </div>
      <div class="detail-item">
        <div class="detail-label">City / Location</div>
        <div class="detail-value" id="m-city"></div>
      </div>
      <div class="detail-item">
        <div class="detail-label">Account Created</div>
        <div class="detail-value" id="m-date"></div>
      </div>
    </div>
    <div class="modal-footer" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
      <div style="display:flex; gap:8px;">
        <button type="button" class="view-btn" style="border-color:#3b82f6; color:#3b82f6;" onclick="closeUserModal(); openEditUserModal(currentUser);"><i class="fa-solid fa-pen-to-square"></i> Edit Profile</button>
        <form id="m-user-delete-form" action="" method="POST" onsubmit="return confirm('Are you sure you want to delete this user account?');" style="margin:0;">
          @csrf
          <button type="submit" class="view-btn" style="border-color:#ef4444; color:#ef4444;"><i class="fa-solid fa-trash"></i> Delete User</button>
        </form>
      </div>
      <button class="view-btn" onclick="closeUserModal()">Close</button>
    </div>
  </div>
</div>

<!-- Edit User Modal -->
<div class="modal-overlay" id="edit-user-modal">
  <div class="user-modal">
    <div class="modal-header">
      <h3 style="margin:0; font-size:1.1rem; font-weight:700;">Edit User Profile</h3>
      <button onclick="closeEditUserModal()" style="background:none; border:none; font-size:1.5rem; color:var(--muted); cursor:pointer;">&times;</button>
    </div>
    <form id="edit-user-form" action="" method="POST">
      @csrf
      <div class="modal-body">
        <div style="margin-bottom:15px;">
          <label style="font-size:0.8rem; font-weight:700; color:var(--charcoal); display:block; margin-bottom:5px;">Full Name</label>
          <input type="text" name="name" id="eu-name" class="form-control" style="width:100%; padding:10px 14px; border:1px solid var(--border); border-radius:10px;" required>
        </div>
        <div style="margin-bottom:15px;">
          <label style="font-size:0.8rem; font-weight:700; color:var(--charcoal); display:block; margin-bottom:5px;">Email Address</label>
          <input type="email" name="email" id="eu-email" class="form-control" style="width:100%; padding:10px 14px; border:1px solid var(--border); border-radius:10px;" required>
        </div>
        <div style="margin-bottom:15px;">
          <label style="font-size:0.8rem; font-weight:700; color:var(--charcoal); display:block; margin-bottom:5px;">Phone Number</label>
          <input type="text" name="phone" id="eu-phone" class="form-control" style="width:100%; padding:10px 14px; border:1px solid var(--border); border-radius:10px;">
        </div>
        <div style="margin-bottom:15px;">
          <label style="font-size:0.8rem; font-weight:700; color:var(--charcoal); display:block; margin-bottom:5px;">City / Location</label>
          <input type="text" name="city" id="eu-city" class="form-control" style="width:100%; padding:10px 14px; border:1px solid var(--border); border-radius:10px;">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="view-btn" onclick="closeEditUserModal()" style="margin-right:10px;">Cancel</button>
        <button type="submit" class="view-btn" style="background:var(--mustard); color:#000; border:none; font-weight:700;"><i class="fa-solid fa-floppy-disk"></i> Save Changes</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  let currentUser = null;

  function openUserModal(user) {
    currentUser = user;
    document.getElementById('m-avatar').src = `https://ui-avatars.com/api/?name=${encodeURIComponent(user.name)}&background=random&size=128`;
    document.getElementById('m-name').innerText = user.name;
    document.getElementById('m-email').innerText = user.email;
    document.getElementById('m-phone').innerText = user.phone || 'N/A';
    document.getElementById('m-city').innerText = user.city || 'N/A';
    document.getElementById('m-date').innerText = new Date(user.created_at).toLocaleDateString('en-US', { 
      year: 'numeric', month: 'long', day: 'numeric' 
    });
    
    const roleEl = document.getElementById('m-role');
    roleEl.innerText = user.role.charAt(0).toUpperCase() + user.role.slice(1);
    roleEl.className = `role-badge ${user.role === 'customer' ? 'badge-cust' : 'badge-prov'}`;
    
    document.getElementById('m-user-delete-form').action = `/admin/users/${user.id}/delete`;

    document.getElementById('user-modal').classList.add('open');
  }

  function closeUserModal() {
    document.getElementById('user-modal').classList.remove('open');
  }

  function openEditUserModal(user) {
    document.getElementById('eu-name').value = user.name || '';
    document.getElementById('eu-email').value = user.email || '';
    document.getElementById('eu-phone').value = user.phone || '';
    document.getElementById('eu-city').value = user.city || '';

    document.getElementById('edit-user-form').action = `/admin/users/${user.id}/update`;
    document.getElementById('edit-user-modal').classList.add('open');
  }

  function closeEditUserModal() {
    document.getElementById('edit-user-modal').classList.remove('open');
  }

  // Close on click outside
  window.onclick = function(event) {
    const userModal = document.getElementById('user-modal');
    const editModal = document.getElementById('edit-user-modal');
    if (event.target == userModal) {
      closeUserModal();
    }
    if (event.target == editModal) {
      closeEditUserModal();
    }
  }
</script>
@endpush