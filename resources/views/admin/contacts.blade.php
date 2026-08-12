@extends('layouts.admin')

@section('title', 'Contact Messages | FIXIFY Admin')
@section('page_title', 'Contact Messages')

@push('styles')
  <style>
    .provider-card { background: #fff; border-radius: 16px; border: 1px solid var(--border); overflow: hidden; margin-bottom: 40px; }
    .table-responsive { width: 100%; overflow-x: auto; }
    .adm-table { width: 100%; border-collapse: collapse; text-align: left; }
    .adm-table th { padding: 16px 20px; background: #f8fafc; font-size: 0.75rem; font-weight: 700; color: #475569; text-transform: uppercase; border-bottom: 1px solid var(--border); }
    .adm-table td { padding: 18px 20px; border-bottom: 1px solid var(--border); vertical-align: middle; }
    
    .message-preview {
      max-width: 400px;
      font-size: 0.92rem;
      color: #0f172a !important;
      font-weight: 500;
      line-height: 1.5;
      white-space: normal;
      word-break: break-word;
    }
    
    .search-box {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 24px;
    }
    
    .search-box input {
      flex: 1;
      padding: 12px 16px;
      border: 1px solid var(--border);
      border-radius: 12px;
      font-size: 0.9rem;
      outline: none;
      color: #0f172a;
    }
    
    .search-box input:focus {
      border-color: var(--mustard);
    }

    .badge-status {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 5px 12px;
      border-radius: 20px;
      font-size: 0.75rem;
      font-weight: 700;
    }
    .badge-unread { background: #fee2e2; color: #dc2626; }
    .badge-read { background: #f1f5f9; color: #64748b; }

    .btn-mark-read {
      background: var(--mustard, #d97706);
      color: white;
      border: none;
      padding: 7px 16px;
      border-radius: 8px;
      font-size: 0.8rem;
      font-weight: 700;
      cursor: pointer;
      transition: opacity 0.2s;
    }
    .btn-mark-read:hover { opacity: 0.9; }

    .btn-mark-all {
      background: var(--mustard, #d97706);
      color: white;
      border: none;
      padding: 10px 18px;
      border-radius: 10px;
      font-size: 0.85rem;
      font-weight: 700;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .btn-mark-all:hover { opacity: 0.9; }
  </style>
@endpush

@section('content')
      @if(session('success'))
        <div style="background:var(--success); color:#fff; padding:15px; border-radius:12px; margin-bottom:25px; font-weight:600;">
          <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
      @endif

      <!-- ━━━ CONTACT MESSAGES ━━━ -->
      <div class="section-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
          <h2 style="margin:0; font-size: 1.5rem; font-weight: 700; color: #0f172a;">All Contact Messages</h2>
          <p style="margin: 4px 0 0 0; color: #64748b; font-size: 0.9rem;">View and manage contact form inquiries</p>
        </div>
        <button type="button" class="btn-mark-all" onclick="markAllAsRead()">
          <i class="fa-solid fa-check-double"></i> Mark All as Read
        </button>
      </div>

      <!-- Search box for contacts -->
      <div class="search-box">
        <i class="fa-solid fa-search" style="color: #64748b;"></i>
        <input type="text" id="contacts-search" placeholder="Search contact messages...">
      </div>

      <div class="provider-card" id="contacts-container">
        <!-- Contacts will be rendered here via JS -->
      </div>
@endsection

@push('scripts')
<script>
  // Use real data from server
  let realContacts = @json($contacts);

  function updateSidebarBadge(count) {
    document.querySelectorAll('.contact-unread-badge').forEach(badge => {
      badge.innerText = count;
      if (count > 0) {
        badge.style.display = 'inline-block';
      } else {
        badge.style.display = 'none';
      }
    });
  }

  function markAsRead(id) {
    fetch(`/admin/contacts/${id}/read`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Accept': 'application/json'
      }
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        const item = realContacts.find(c => c.id === id);
        if (item) item.is_read = true;
        
        filterContacts();
        updateSidebarBadge(data.unread_count);
      }
    })
    .catch(err => console.error(err));
  }

  function markAllAsRead() {
    fetch('/admin/contacts/mark-all-read', {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Accept': 'application/json'
      }
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        realContacts.forEach(c => c.is_read = true);
        filterContacts();
        updateSidebarBadge(0);
      }
    })
    .catch(err => console.error(err));
  }

  // Render contacts function
  function renderContacts(data) {
    const container = document.getElementById('contacts-container');
    if (!container) return;
    if (!data.length) {
      container.innerHTML = `
        <div class="table-responsive">
          <table class="adm-table">
            <thead>
              <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <tr><td colspan="6" style="text-align:center; padding:50px; color:#64748b;">No contact messages found.</td></tr>
            </tbody>
          </table>
        </div>
      `;
      return;
    }
    container.innerHTML = `
      <div class="table-responsive">
        <table class="adm-table">
          <thead>
            <tr>
              <th>Name</th>
              <th>Email</th>
              <th>Message</th>
              <th>Status</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            ${data.map(c => `
              <tr style="${c.is_read ? '' : 'background: #fffbeb;'}">
                <td>
                  <div style="font-size:0.95rem; font-weight:700; color:#0f172a;">
                    ${c.name}
                  </div>
                </td>
                <td>
                  <div style="font-size:0.88rem; color:#334155; font-weight:600;">${c.email}</div>
                </td>
                <td>
                  <div class="message-preview">
                    ${c.message}
                  </div>
                </td>
                <td>
                  <span class="badge-status ${c.is_read ? 'badge-read' : 'badge-unread'}">
                    <i class="fa-solid ${c.is_read ? 'fa-envelope-open' : 'fa-envelope'}"></i>
                    ${c.is_read ? 'Read' : 'Unread'}
                  </span>
                </td>
                <td>
                  <div style="font-size:0.85rem; color:#64748b; font-weight:500;">${c.created_at}</div>
                </td>
                <td>
                  ${c.is_read ? '<span style="font-size:0.8rem; color:#64748b; font-weight:600;"><i class="fa-solid fa-check-double"></i> Read</span>' : `
                    <button type="button" class="btn-mark-read" onclick="markAsRead(${c.id})">
                      <i class="fa-solid fa-check"></i> Mark as Read
                    </button>
                  `}
                </td>
              </tr>
            `).join('')}
          </tbody>
        </table>
      </div>
    `;
  }

  // Filter contacts function
  function filterContacts() {
    const q = (document.getElementById('contacts-search')?.value || '').toLowerCase();
    const filtered = realContacts.filter(c => 
      c.name.toLowerCase().includes(q) || c.email.toLowerCase().includes(q) || c.message.toLowerCase().includes(q)
    );
    renderContacts(filtered);
  }

  // Initialize contacts page
  document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('contacts-container')) {
      renderContacts(realContacts);
    }

    const contactsSearch = document.getElementById('contacts-search');
    if (contactsSearch) {
      contactsSearch.addEventListener('input', filterContacts);
    }
  });
</script>
@endpush
