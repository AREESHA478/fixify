<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use App\Models\Message;
use App\Models\Notification;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    private function fail(Request $request, string $message, int $code = 422)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => false, 'message' => $message], $code);
        }

        return back()->with('error', $message);
    }

    /**
     * Store a newly created booking in storage. (Customer Side)
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'nullable|integer',
            'provider_id' => 'required|exists:users,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required|string',
            'city' => 'required|string|max:100',
            'area' => 'required|string|max:100',
            'address' => 'required|string|max:500',
            'message' => 'nullable|string|max:1000',
            'offered_price' => 'nullable|numeric|min:0|max:9999999',
            'payment_method' => 'nullable|string|in:cash,card',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'estimator_details' => 'nullable',
        ]);

        if (!Auth::check()) {
            return $this->fail($request, 'Please login to book a service.', 401);
        }

        if (Auth::user()->role !== 'customer') {
            return $this->fail($request, 'Only users with "Customer" role can create bookings.', 403);
        }

        $providerProfile = \App\Models\ServiceProvider::where('user_id', $request->provider_id)->first();

        if (!$providerProfile) {
            return $this->fail($request, 'The selected professional is not currently active.');
        }

        $service = null;
        if ($request->service_id) {
            $service = Service::where('id', $request->service_id)
                              ->where('provider_id', $providerProfile->id)
                              ->first();
        }

        if (!$service) {
            $service = Service::where('provider_id', $providerProfile->id)->first();
            if (!$service) {
                $estArr = is_array($request->estimator_details) ? $request->estimator_details : json_decode($request->estimator_details ?? '{}', true);
                $serviceCat = $estArr['service_category'] ?? null;
                if (!$serviceCat) {
                    $spCat = $providerProfile->service_category;
                    if (is_string($spCat)) {
                        $decoded = json_decode($spCat, true);
                        $spCat = is_array($decoded) ? $decoded : [];
                    }
                    if (is_array($spCat) && count($spCat)) {
                        $spCat = array_values(array_filter(array_map('trim', $spCat)));
                        $serviceCat = $spCat[0] ?? null;
                    }
                }
                if (!$serviceCat) {
                    $category = \App\Models\Category::first();
                    $serviceCat = $category ? $category->name : 'Service';
                }
                $category = \App\Models\Category::where('name', 'LIKE', "%{$serviceCat}%")->first() ?? \App\Models\Category::first();
                $service = Service::create([
                    'provider_id' => $providerProfile->id,
                    'category_id' => $category ? $category->id : 1,
                    'title' => $serviceCat . ' Service',
                    'description' => 'Professional ' . $serviceCat . ' Service',
                    'price' => 5000.00,
                    'price_type' => 'fixed',
                ]);
            }
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            try {
                $file = $request->file('image');
                $filename = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
                $destPath = public_path('uploads/bookings');
                if (!file_exists($destPath)) {
                    mkdir($destPath, 0777, true);
                }
                $file->move($destPath, $filename);
                $imagePath = 'uploads/bookings/' . $filename;
            } catch (\Exception $e) {
                \Log::error('File upload failed: ' . $e->getMessage());
                return $this->fail($request, 'Failed to upload attached image. Please try again.');
            }
        }

        $estimatorDetails = $request->estimator_details;
        if (is_string($estimatorDetails)) {
            $estimatorDetails = json_decode($estimatorDetails, true);
        }

        $servicePrice = round((float)($request->offered_price ?: $service->price), 2);
        if ($servicePrice < 0) {
            return $this->fail($request, 'Service amount cannot be negative.');
        }

        $paymentMethod = $request->payment_method ?? 'cash';
        $isCardPayment = ($paymentMethod === 'card');

        $userWallet = null;
        $providerWallet = null;
        if ($isCardPayment) {
            $userWallet = Wallet::firstOrCreate(
                ['user_id' => Auth::id()],
                ['balance' => 0.00, 'total_earnings' => 0.00, 'total_withdrawn' => 0.00]
            );
            $providerWallet = Wallet::firstOrCreate(
                ['user_id' => $request->provider_id],
                ['balance' => 0.00, 'total_earnings' => 0.00, 'total_withdrawn' => 0.00]
            );

            if ($servicePrice <= 0) {
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json(['success' => false, 'message' => 'Invalid service amount for card payment.']);
                }
                return $this->fail($request, 'Invalid service amount for card payment.');
            }

            if ((float)$userWallet->balance < $servicePrice) {
                $shortage = round($servicePrice - (float)$userWallet->balance, 2);
                $msg = 'Insufficient wallet balance! Current balance is Rs. ' . number_format($userWallet->balance, 2) . '. Please add Rs. ' . number_format($shortage, 2) . ' more to complete payment.';
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json(['success' => false, 'message' => $msg, 'shortage' => $shortage]);
                }
                return $this->fail($request, $msg);
            }
        }

        $bookingRef = 'BKG-' . strtoupper(substr(md5(uniqid((string)mt_rand(), true)), 0, 12));

        DB::beginTransaction();
        try {
            $bookingData = [
                'user_id' => Auth::id(),
                'service_id' => $service->id,
                'provider_id' => $request->provider_id,
                'booking_date' => $request->booking_date,
                'booking_time' => $request->booking_time,
                'city' => $request->city,
                'area' => $request->area,
                'address' => $request->address,
                'status' => 'pending',
                'message' => $request->message ?? 'Standard Service Booking',
                'image' => $imagePath,
                'total_price' => $servicePrice,
                'offered_price' => $request->offered_price ? round((float)$request->offered_price, 2) : null,
                'payment_method' => $paymentMethod,
            ];

            if (!empty($estimatorDetails)) {
                $bookingData['estimator_details'] = $estimatorDetails;
            }

            if ($isCardPayment) {
                if (Transaction::hasRecentDuplicate($userWallet->id, 'debit', $servicePrice, null, 15)) {
                    DB::rollBack();
                    return $this->fail($request, 'A similar wallet payment was just made. Please wait before trying again.');
                }

                $newUserBal = round((float)$userWallet->balance - $servicePrice, 2);
                if ($newUserBal < 0) {
                    DB::rollBack();
                    return $this->fail($request, 'Insufficient wallet balance during processing.');
                }
                $userWallet->balance = $newUserBal;
                $userWallet->save();

                $bookingData['payment_status'] = 'paid';
            } else {
                $bookingData['payment_status'] = 'pending_cash';
            }

            $booking = Booking::create($bookingData);

            if ($isCardPayment) {
                Transaction::create([
                    'wallet_id' => $userWallet->id,
                    'booking_id' => $booking->id,
                    'type' => 'debit',
                    'category' => 'booking_payment',
                    'amount' => $servicePrice,
                    'payment_method' => 'Card (Wallet)',
                    'description' => 'Service Payment for Booking #' . $booking->id . ' via Card (' . ($service->title ?? 'Service') . ')',
                    'status' => 'completed',
                    'reference_id' => $bookingRef,
                ]);

                $providerWallet->balance = round((float)$providerWallet->balance + $servicePrice, 2);
                $providerWallet->total_earnings = round((float)$providerWallet->total_earnings + $servicePrice, 2);
                $providerWallet->save();

                Transaction::create([
                    'wallet_id' => $providerWallet->id,
                    'booking_id' => $booking->id,
                    'type' => 'credit',
                    'category' => 'payment_received',
                    'amount' => $servicePrice,
                    'payment_method' => 'Card (Wallet)',
                    'description' => 'Payment Received for Booking #' . $booking->id . ' via Card (' . ($service->title ?? 'Service') . ')',
                    'status' => 'completed',
                    'reference_id' => $bookingRef,
                ]);

                Notification::create([
                    'user_id' => Auth::id(),
                    'title' => 'Booking Payment Successful',
                    'message' => 'Payment of Rs. ' . number_format($servicePrice, 2) . ' has been deducted from your wallet for Booking #' . $booking->id . ': ' . $service->title . '. Ref: ' . $bookingRef,
                    'type' => 'success'
                ]);

                Notification::create([
                    'user_id' => $request->provider_id,
                    'title' => 'Payment Received',
                    'message' => 'Payment of Rs. ' . number_format($servicePrice, 2) . ' has been credited to your wallet for Booking #' . $booking->id . ': ' . $service->title . '. Ref: ' . $bookingRef,
                    'type' => 'success'
                ]);
            }

            Notification::create([
                'user_id' => $request->provider_id,
                'title' => 'New Booking Confirmed',
                'message' => Auth::user()->name . ' has booked your service "' . $service->title . '" (Booking #' . $booking->id . ')',
                'type' => 'info'
            ]);

            Notification::create([
                'user_id' => Auth::id(),
                'title' => 'Booking Placed Successfully',
                'message' => 'Your booking for "' . $service->title . '" with ' . (\App\Models\User::find($request->provider_id)->name ?? 'provider') . ' has been confirmed! (Booking #' . $booking->id . ')',
                'type' => 'success'
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Booking store failed: ' . $e->getMessage());
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to save booking. Details: ' . $e->getMessage()
                ]);
            }
            return back()->with('error', 'Failed to save booking. Details: ' . $e->getMessage());
        }

        $pendingMsg = 'Your booking is pending. Please wait for the provider to accept it.';
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $pendingMsg,
                'redirect_url' => route('bookings.show', $booking),
                'booking_id' => $booking->id,
            ]);
        }

        return redirect()->route('bookings.show', $booking)->with('success', $pendingMsg);
    }

    /**
     * Show booking details and chat.
     */
    public function show(Booking $booking)
    {
        // Security: Only customer, provider, or admin can view
        if (Auth::id() !== $booking->user_id && Auth::id() !== $booking->provider_id && Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access to this booking.');
        }

        $booking->load(['customer', 'provider', 'service', 'messages.sender']);
        
        // Mark messages as read if receiver is current user
        Message::where('booking_id', $booking->id)
            ->where('receiver_id', Auth::id())
            ->update(['is_read' => true]);

        $wallet = Auth::user()->wallet;
        if (!$wallet) {
            $wallet = \App\Models\Wallet::create([
                'user_id' => Auth::id(),
                'balance' => 0.00,
                'total_earnings' => 0.00,
                'total_withdrawn' => 0.00,
            ]);
        }

        return view('bookings.show', compact('booking', 'wallet'));
    }

    /**
     * Update the booking status.
     */
    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:accepted,rejected,on_the_way,in_progress,pending_confirmation,pending_payment,payment_submitted,completed,cancelled',
        ]);

        $user = Auth::user();

        // Security check
        if ($user->role !== 'admin' && $user->id !== $booking->user_id && $user->id !== $booking->provider_id) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized.']);
            }
            return back()->with('error', 'Unauthorized.');
        }

        // If admin, allow any status update
        if ($user->role === 'admin') {
            $statusToUpdate = $request->status;
        } 
        // Logic for role-based transitions for non-admins
        elseif ($user->role === 'service_provider') {
            if ($booking->provider_id !== $user->id) {
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => 'Unauthorized.']);
                }
                return back()->with('error', 'Unauthorized.');
            }
            
            // Authorized transitions for provider
            $allowed = ['accepted', 'rejected', 'on_the_way', 'in_progress', 'pending_confirmation', 'pending_payment', 'payment_submitted', 'completed', 'cancelled'];
            if (!in_array($request->status, $allowed)) {
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => 'Invalid status update or mission action.']);
                }
                return back()->with('error', 'Invalid status update or mission action.');
            }

            $statusToUpdate = $request->status;
        } else {
            // Authorized transitions for customer
            if ($booking->user_id !== $user->id) {
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => 'Unauthorized.']);
                }
                return back()->with('error', 'Unauthorized.');
            }
            
            $statusToUpdate = $request->status;
        }

        $booking->update(['status' => $statusToUpdate]);

        // Create notification for customer
        $notificationType = $statusToUpdate === 'accepted' ? 'success' : ($statusToUpdate === 'rejected' ? 'error' : 'info');
        $statusLabel = str_replace('_', ' ', $statusToUpdate);
        Notification::create([
            'user_id' => $booking->user_id,
            'title' => 'Booking Status Updated',
            'message' => 'Your booking with ' . ($booking->provider->name ?? 'provider') . ' has been ' . $statusLabel,
            'type' => $notificationType
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => "Booking status updated to " . $statusLabel . "."]);
        }

        return back()->with('success', "Booking status updated to " . $statusLabel . ".");
    }

    /**
     * Provider clicks "Mark as Completed". Checks if cash confirmation needed.
     */
    public function markCompletedWithCashCheck(Request $request, Booking $booking)
    {
        if (Auth::id() !== $booking->provider_id) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized.']);
            }
            return back()->with('error', 'Unauthorized.');
        }

        if ($booking->status === 'completed') {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'This booking has already been completed.']);
            }
            return back()->with('error', 'This booking has already been completed.');
        }

        $cashPaid = filter_var($request->input('cash_paid', false), FILTER_VALIDATE_BOOLEAN);
        $isCash = ($booking->payment_method === 'cash' || $booking->payment_status === 'pending_cash');

        if ($isCash && !$cashPaid) {
            $booking->update(['status' => 'pending_payment']);

            Notification::create([
                'user_id' => $booking->provider_id,
                'title' => 'Payment Still Pending',
                'message' => 'You can confirm cash payment later for Booking #' . $booking->id . ' from the booking details.',
                'type' => 'warning',
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'payment_confirm_needed' => true,
                    'message' => 'Booking remains pending cash payment. You can confirm later.'
                ]);
            }
            return back()->with('info', 'Booking remains pending cash payment. You can confirm later.');
        }

        $payablePrice = round((float)($booking->offered_price ?? $booking->total_price ?? 0), 2);
        if ($payablePrice <= 0 && $booking->service) {
            $payablePrice = round((float)($booking->service->price ?? 1000), 2);
        }

        $completionRef = 'CMP-' . strtoupper(substr(md5(uniqid((string)mt_rand(), true)), 0, 10));
        $newPaymentStatus = $isCash ? 'paid_cash' : 'paid';

        DB::beginTransaction();
        try {
            if ($isCash && !in_array($booking->payment_status, ['paid', 'paid_cash'], true)) {
                $provider = \App\Models\User::find($booking->provider_id);
                $customer = \App\Models\User::find($booking->user_id);
                $wallet = Wallet::firstOrCreate(
                    ['user_id' => $provider->id],
                    ['balance' => 0.00, 'total_earnings' => 0.00, 'total_withdrawn' => 0.00]
                );
                $customerWallet = Wallet::firstOrCreate(
                    ['user_id' => $customer->id],
                    ['balance' => 0.00, 'total_earnings' => 0.00, 'total_withdrawn' => 0.00]
                );

                $existingTx = $wallet->transactions()
                    ->where('booking_id', $booking->id)
                    ->where('type', 'credit')
                    ->whereIn('category', ['payment_received', null])
                    ->first();

                if (!$existingTx && $payablePrice > 0) {
                    if (Transaction::hasRecentDuplicate($wallet->id, 'credit', $payablePrice, $booking->id, 15)) {
                        DB::rollBack();
                        if ($request->expectsJson()) {
                            return response()->json(['success' => false, 'message' => 'A payment was just recorded for this booking. Please refresh.']);
                        }
                        return back()->with('error', 'A payment was just recorded for this booking. Please refresh.');
                    }

                    $wallet->balance = round((float)$wallet->balance + $payablePrice, 2);
                    $wallet->total_earnings = round((float)$wallet->total_earnings + $payablePrice, 2);
                    $wallet->save();

                    Transaction::create([
                        'wallet_id' => $wallet->id,
                        'booking_id' => $booking->id,
                        'type' => 'credit',
                        'category' => 'payment_received',
                        'amount' => $payablePrice,
                        'payment_method' => 'Cash on Service',
                        'description' => 'Cash Payment Received for Booking #' . $booking->id . ' (' . ($booking->service->title ?? 'Service') . ')',
                        'status' => 'completed',
                        'reference_id' => $completionRef,
                    ]);

                    if ($payablePrice > 0) {
                        Transaction::create([
                            'wallet_id' => $customerWallet->id,
                            'booking_id' => $booking->id,
                            'type' => 'debit',
                            'category' => 'booking_payment',
                            'amount' => $payablePrice,
                            'payment_method' => 'Cash on Service',
                            'description' => 'Cash Booking Payment #' . $booking->id . ' (' . ($booking->service->title ?? 'Service') . ')',
                            'status' => 'completed',
                            'reference_id' => $completionRef,
                        ]);
                    }
                }
            }

            $completionTime = now();
            $booking->update([
                'status' => 'completed',
                'payment_status' => $newPaymentStatus,
                'completed_at' => $completionTime,
            ]);

            Notification::create([
                'user_id' => $booking->user_id,
                'title' => 'Booking Completed',
                'message' => 'Your service for Booking #' . $booking->id . ' with ' . ($booking->provider->name ?? 'provider') . ' has been completed successfully!',
                'type' => 'success',
            ]);

            Notification::create([
                'user_id' => $booking->provider_id,
                'title' => 'Job Completed',
                'message' => 'Booking #' . $booking->id . ' has been marked as completed' . ($isCash ? ' and cash payment confirmed!' : '!') . ' Ref: ' . $completionRef,
                'type' => 'success',
            ]);

            if (!$booking->review) {
                Notification::create([
                    'user_id' => $booking->user_id,
                    'title' => 'Leave a Review',
                    'message' => 'Your booking is now complete. Please leave a review for the service you received!',
                    'type' => 'info',
                ]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Complete booking cash check failed: ' . $e->getMessage());
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Failed to complete booking: ' . $e->getMessage()]);
            }
            return back()->with('error', 'Failed to complete booking: ' . $e->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $isCash ? 'Cash payment confirmed and booking completed!' : 'Booking completed successfully!',
                'completed_at' => $completionTime->toDateTimeString(),
                'booking_status' => 'completed',
                'payment_status' => $newPaymentStatus,
                'review_available' => !$booking->review,
                'reference_id' => $completionRef,
            ]);
        }

        return back()->with('success', $isCash ? 'Cash payment confirmed and booking completed!' : 'Booking completed successfully!');
    }

    /**
     * Provider confirms payment receipt (kept for backwards compatibility, delegates to cash check with YES)
     */
    public function confirmPayment(Booking $booking)
    {
        $request = request();
        $request->merge(['cash_paid' => true]);
        return $this->markCompletedWithCashCheck($request, $booking);
    }

    public function providerBookings()
    {
        $bookings = Booking::where('provider_id', Auth::id())
            ->with(['customer', 'service'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('provider.bookings', compact('bookings'));
    }

    public function customerBookings()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->with(['provider', 'service'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('customer.bookings', compact('bookings'));
    }
}
