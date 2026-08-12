<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /**
     * Send a message for a specific booking.
     */
    public function store(Request $request, Booking $booking)
    {
        $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        // Security check: Only customer or provider of this booking can chat
        if (Auth::id() !== $booking->user_id && Auth::id() !== $booking->provider_id) {
            return back()->with('error', 'Unauthorized access to this chat.');
        }

        if ($booking->status === 'pending') {
            $msg = 'Chat will be available once the provider accepts your booking.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $msg,
                ], 403);
            }
            return back()->with('error', $msg);
        }

        // Determine receiver
        $receiver_id = (Auth::id() === $booking->user_id) ? $booking->provider_id : $booking->user_id;

        // Create message
        $message = Message::create([
            'booking_id' => $booking->id,
            'sender_id' => Auth::id(),
            'receiver_id' => $receiver_id,
            'message' => $request->message,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => '',
                'data' => $message
            ]);
        }

        return back();
    }
}
