<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Booking;
use App\Models\ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:255',
            'comment' => 'nullable|string|max:1000',
        ]);

        $booking = Booking::findOrFail($request->booking_id);

        // Security: Only the customer who made the booking can review it
        if ($booking->user_id !== Auth::id()) {
            return back()->with('error', 'Unauthorized to review this booking.');
        }

        // Check if booking is completed (status is completed and payment is confirmed)
        if ($booking->status !== 'completed') {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'You can only review completed jobs.']);
            }
            return back()->with('error', 'You can only review completed jobs.');
        }

        // Check payment is confirmed (for both card and cash)
        $paymentConfirmed = in_array($booking->payment_status, ['paid', 'paid_cash'], true);
        if (!$paymentConfirmed) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'You can only review after payment is confirmed.']);
            }
            return back()->with('error', 'You can only review after payment is confirmed.');
        }

        // Check if already reviewed
        $existingReview = Review::where('customer_id', Auth::id())
            ->where('booking_id', $booking->id)
            ->first();

        if ($existingReview) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'You have already reviewed this booking.']);
            }
            return back()->with('error', 'You have already reviewed this booking.');
        }

        $serviceProvider = ServiceProvider::findOrFail($booking->service->provider_id);

        $review = Review::create([
            'customer_id' => Auth::id(),
            'service_id' => $booking->service_id,
            'provider_id' => $serviceProvider->id,
            'booking_id' => $booking->id,
            'rating' => $request->rating,
            'title' => $request->title,
            'comment' => $request->comment,
        ]);

        // Update average rating for service provider
        $avgRating = Review::where('provider_id', $serviceProvider->id)->avg('rating');
        $serviceProvider->update(['avg_rating' => $avgRating]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you for your review!',
                'review' => $review,
            ]);
        }

        return back()->with('success', 'Thank you for your review!');
    }
}
