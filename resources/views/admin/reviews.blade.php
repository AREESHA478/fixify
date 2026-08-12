@extends('layouts.admin')

@section('title', 'Reviews & Ratings')
@section('page_title', 'Reviews & Ratings')

@push('styles')
<style>
  .reviews-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }
  .review-card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    padding: 20px;
    transition: transform var(--transition), box-shadow var(--transition);
  }
  .review-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
  }
  .review-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 12px;
  }
  .review-user-info {
    font-size: 0.9rem;
  }
  .review-user-info strong {
    color: var(--charcoal);
  }
  .review-user-info span {
    color: var(--muted);
  }
  .review-stars {
    color: var(--warning);
    font-size: 0.95rem;
  }
  .review-content {
    font-size: 0.88rem;
    color: var(--charcoal-mid);
    line-height: 1.5;
    background: #fbfbf9;
    padding: 12px 16px;
    border-radius: var(--radius-sm);
    border-left: 3px solid var(--mustard);
    margin-top: 8px;
  }
  .review-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 12px;
    font-size: 0.75rem;
    color: var(--muted);
  }
</style>
@endpush

@section('content')
<div class="adm-card">
  <div class="card-header">
    <span class="card-title"><i class="fa-solid fa-star" style="color:var(--mustard);margin-right:8px"></i> Platform Reviews & Ratings</span>
  </div>
  <div class="card-body">
    @if($reviews->count() > 0)
      <div class="reviews-list">
        @foreach($reviews as $r)
          <div class="review-card">
            <div class="review-header">
              <div class="review-user-info">
                <strong>{{ $r->customer->name ?? 'Customer' }}</strong> 
                <span>reviewed</span> 
                <strong>{{ $r->provider->user->name ?? 'Provider' }}</strong>
              </div>
              <div class="review-stars">
                @for($i = 1; $i <= 5; $i++)
                  <i class="fa-{{ $i <= $r->rating ? 'solid' : 'regular' }} fa-star"></i>
                @endfor
                <strong style="margin-left: 5px; color: var(--charcoal);">({{ $r->rating }}/5)</strong>
              </div>
            </div>
            
            @if($r->title)
              <div style="font-weight: 600; font-size: 0.88rem; color: var(--charcoal); margin-bottom: 4px;">
                {{ $r->title }}
              </div>
            @endif

            <div class="review-content">
              "{{ $r->text }}"
            </div>
            
            <div class="review-footer">
              <span>Booking ID: #{{ $r->booking_id ?? 'N/A' }}</span>
              <span>{{ $r->created_at->diffForHumans() }}</span>
            </div>
          </div>
        @endforeach
      </div>
      
      @if($reviews->hasPages())
        <div style="margin-top: 25px;">
          {{ $reviews->links() }}
        </div>
      @endif
    @else
      <div style="padding: 50px; text-align: center; color: var(--muted);">
        <i class="fa-regular fa-comment-dots" style="font-size: 3rem; color: #cbd5e1; margin-bottom: 12px;"></i>
        <p>No reviews have been posted yet.</p>
      </div>
    @endif
  </div>
</div>
@endsection
