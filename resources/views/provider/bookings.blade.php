@extends('layouts.main')

@section('content')
<div class="page-header">
    <div class="container">
        <h1 data-aos="fade-down">Booking Requests</h1>
        <p data-aos="fade-up" data-aos-delay="100">Manage your upcoming jobs and service requests.</p>
    </div>
</div>

<section style="padding: 60px 0; background: #f8fafc; min-height: 600px;">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h2 style="color: #0f172a; font-weight: 800;">Recent Job Requests</h2>
            <div style="display: flex; gap: 10px;">
                <span style="background: #fff; padding: 5px 15px; border-radius: 50px; border: 1px solid #e2e8f0; font-size: 0.85rem; color: #64748b;">
                    Total: {{ $bookings->count() }}
                </span>
            </div>
        </div>

        @if(session('success'))
            <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 12px; margin-bottom: 25px; border: 1px solid #bbf7d0;">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif

        <div style="background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); border: 1px solid #f1f5f9; overflow: hidden;">
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background: #f8fafc; border-bottom: 1px solid #f1f5f9;">
                            <th style="padding: 20px; font-weight: 700; color: #64748b; font-size: 0.85rem; text-transform: uppercase;">Customer</th>
                            <th style="padding: 20px; font-weight: 700; color: #64748b; font-size: 0.85rem; text-transform: uppercase;">Service</th>
                            <th style="padding: 20px; font-weight: 700; color: #64748b; font-size: 0.85rem; text-transform: uppercase;">Scheduled At</th>
                            <th style="padding: 20px; font-weight: 700; color: #64748b; font-size: 0.85rem; text-transform: uppercase;">Status</th>
                            <th style="padding: 20px; font-weight: 700; color: #64748b; font-size: 0.85rem; text-transform: uppercase;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                            <tr style="border-bottom: 1px solid #f8fafc; transition: background 0.3s;" onmouseover="this.style.background='#fcfdfd'" onmouseout="this.style.background='transparent'">
                                <td style="padding: 20px;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div style="width: 40px; height: 40px; border-radius: 50%; background: #0f172a; color: white; display: flex; align-items: center; justify-content: center; font-weight: 700;">
                                            {{ substr($booking->customer->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div style="font-weight: 700; color: #0f172a;">{{ $booking->customer->name }}</div>
                                            <div style="font-size: 0.8rem; color: #64748b;">{{ $booking->customer->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 20px;">
                                    <div style="font-weight: 600; color: #334155;">{{ $booking->service->title ?? 'General Service' }}</div>
                                    <div style="font-size: 0.85rem; color: #0f172a; margin-top: 5px; font-weight: 500;">
                                        <i class="fa-solid fa-location-dot" style="color: #ef4444;"></i> {{ $booking->address }}
                                    </div>
                                    <div style="font-size: 0.8rem; color: #94a3b8; max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-top: 2px;" title="{{ $booking->message }}">
                                        {{ $booking->message ?: 'No message provided' }}
                                    </div>
                                    @if($booking->image)
                                        <a href="{{ asset($booking->image) }}" target="_blank" style="display: inline-flex; align-items: center; gap: 5px; font-size: 0.75rem; color: var(--primary-color); text-decoration: none; font-weight: 600; margin-top: 5px;">
                                            <i class="fa-solid fa-image"></i> View Problem Photo
                                        </a>
                                    @endif
                                </td>
                                <td style="padding: 20px;">
                                    <div style="font-weight: 600; color: #334155;">{{ \Carbon\Carbon::parse($booking->booking_date)->format('M d, Y') }}</div>
                                    <div style="font-size: 0.8rem; color: #64748b;">{{ \Carbon\Carbon::parse($booking->booking_date)->diffForHumans() }}</div>
                                </td>
                                <td style="padding: 20px;">
                                    @php
                                        $colors = [
                                            'pending' => ['bg' => '#fef3c7', 'text' => '#d97706'],
                                            'accepted' => ['bg' => '#dcfce7', 'text' => '#16a34a'],
                                            'completed' => ['bg' => '#dbeafe', 'text' => '#2563eb'],
                                            'rejected' => ['bg' => '#fee2e2', 'text' => '#dc2626'],
                                            'cancelled' => ['bg' => '#f1f5f9', 'text' => '#64748b'],
                                        ];
                                        $status = $booking->status;
                                        $c = $colors[$status] ?? $colors['pending'];
                                    @endphp
                                    <span style="background: {{ $c['bg'] }}; color: {{ $c['text'] }}; padding: 5px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">
                                        {{ $status }}
                                    </span>
                                </td>
                                <td style="padding: 20px;">
                                    <div style="display: flex; gap: 8px;">
                                        @if($status === 'pending')
                                            <form action="{{ route('bookings.update-status', $booking->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="accepted">
                                                <button type="submit" class="btn btn-primary" style="padding: 6px 12px; font-size: 0.8rem; border-radius: 8px;">Accept</button>
                                            </form>
                                            <form action="{{ route('bookings.update-status', $booking->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" class="btn btn-outline" style="padding: 6px 12px; font-size: 0.8rem; border-radius: 8px; border-color: #ef4444; color: #ef4444;">Reject</button>
                                            </form>
                                        @elseif($status === 'accepted')
                                            <form action="{{ route('bookings.update-status', $booking->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="status" value="completed">
                                                <button type="submit" class="btn btn-primary" style="padding: 6px 12px; font-size: 0.8rem; border-radius: 8px; background: #22c55e; border-color: #22c55e;">Mark Completed</button>
                                            </form>
                                        @else
                                            <span style="color: #94a3b8; font-size: 0.85rem; font-style: italic;">No actions</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding: 60px; text-align: center;">
                                    <div style="font-size: 3rem; color: #e2e8f0; margin-bottom: 15px;">
                                        <i class="fa-solid fa-calendar-xmark"></i>
                                    </div>
                                    <h4 style="color: #64748b;">No booking requests found.</h4>
                                    <p style="color: #94a3b8; font-size: 0.9rem;">Requests will appear here as customers book your services.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
