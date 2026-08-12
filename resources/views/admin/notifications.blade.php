@extends('layouts.admin')

@section('title', 'Notifications')
@section('page_title', 'Notifications')

@push('styles')
<style>
  .notif-list-page {
    display: flex;
    flex-direction: column;
    gap: 15px;
  }
  .notif-card-page {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    padding: 18px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    transition: transform var(--transition);
  }
  .notif-card-page.unread {
    border-left: 4px solid var(--mustard);
    background: #fffbeb;
  }
  .notif-details {
    flex-grow: 1;
  }
  .notif-title-page {
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--charcoal);
    margin-bottom: 4px;
  }
  .notif-desc-page {
    font-size: 0.85rem;
    color: var(--charcoal-mid);
    line-height: 1.4;
  }
  .notif-time-page {
    font-size: 0.78rem;
    color: var(--muted);
    white-space: nowrap;
  }
</style>
@endpush

@section('content')
<div class="adm-card">
  <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
    <span class="card-title"><i class="fa-solid fa-bell" style="color:var(--mustard);margin-right:8px"></i> System Notifications</span>
    
    @php
      $unreadCount = auth()->user()->notifications()->where('read', false)->count();
    @endphp
    @if($unreadCount > 0)
      <button id="mark-all-read-page-btn" class="btn btn-primary" style="font-size: 0.8rem; padding: 8px 16px;">
        <i class="fa-solid fa-check-double"></i> Mark All as Read
      </button>
    @endif
  </div>
  
  <div class="card-body">
    @if($notifications->count() > 0)
      <div class="notif-list-page" id="notif-list-page-container">
        @foreach($notifications as $n)
          <div class="notif-card-page {{ $n->read ? '' : 'unread' }}" data-id="{{ $n->id }}" style="display: flex; justify-content: space-between; align-items: center;">
            <div class="notif-details" style="flex: 1;">
              <div class="notif-title-page">{{ $n->title }}</div>
              <div class="notif-desc-page">{{ $n->message }}</div>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
              <div class="notif-time-page" style="white-space: nowrap;">
                {{ $n->created_at->diffForHumans() }}
              </div>
              @if(!$n->read)
                <button class="mark-single-read-page-btn" data-id="{{ $n->id }}" title="Mark as read" style="background: var(--mustard); color: #000; border: none; font-size: 0.78rem; font-weight: 700; padding: 6px 12px; border-radius: 6px; cursor: pointer; white-space: nowrap;">
                  <i class="fa-solid fa-check"></i> Read
                </button>
              @endif
            </div>
          </div>
        @endforeach
      </div>

      @if($notifications->hasPages())
        <div style="margin-top: 25px;">
          {{ $notifications->links() }}
        </div>
      @endif
    @else
      <div style="padding: 50px; text-align: center; color: var(--muted);">
        <i class="fa-regular fa-bell-slash" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 12px;"></i>
        <p>You have no notifications at this time.</p>
      </div>
    @endif
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const markPageBtn = document.getElementById('mark-all-read-page-btn');
  if (markPageBtn) {
    markPageBtn.addEventListener('click', function () {
      fetch('/api/notifications/mark-all-read', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
          'Accept': 'application/json'
        }
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          window.location.reload();
        }
      });
    });
  }

  document.addEventListener('click', function (e) {
    const markBtn = e.target.closest('.mark-single-read-page-btn');
    if (markBtn) {
      e.stopPropagation();
      const notifId = markBtn.getAttribute('data-id');
      fetch('/api/notifications/' + notifId + '/mark-read', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
          'Accept': 'application/json'
        }
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          window.location.reload();
        }
      });
      return;
    }
  });

  // Also support clicking a notification to mark it as read
  document.querySelectorAll('.notif-card-page.unread').forEach(card => {
    card.addEventListener('click', function () {
      const notifId = card.getAttribute('data-id');
      fetch('/api/notifications/' + notifId + '/mark-read', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
          'Accept': 'application/json'
        }
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          card.classList.remove('unread');
          const bellDot = document.getElementById('notif-bell-dot');
          if (bellDot) {
            // Recalculate or hide dot
            fetch('/api/notifications')
              .then(r => r.json())
              .then(d => {
                if (d.success && d.unread_count > 0) {
                  bellDot.style.display = 'inline-block';
                } else {
                  bellDot.style.display = 'none';
                }
              });
          }
        }
      });
    });
  });
});
</script>
@endpush
