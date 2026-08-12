<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function showPaymentPage(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $payment = $booking->payments()->first();

        return view('payment.show', compact('booking', 'payment'));
    }

    public function storePayment(Request $request, Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        if ($booking->payments()->exists()) {
            return back()->with('error', 'Payment already submitted for this booking.');
        }

        if (in_array($booking->payment_status, ['paid', 'paid_cash'], true)) {
            return back()->with('error', 'This booking is already marked as paid.');
        }

        $request->validate([
            'payment_method' => 'required|in:cash_on_service,card,easypaisa,jazzcash,cash_on_delivery',
            'amount' => 'required|numeric|min:1|max:9999999',
            'transaction_id' => 'nullable|string|max:255',
            'screenshot' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
        ]);

        $screenshotPath = null;
        if ($request->hasFile('screenshot')) {
            try {
                $screenshotPath = $request->file('screenshot')->store('payment_screenshots', 'public');
            } catch (\Exception $e) {
                \Log::error('Payment screenshot upload failed: ' . $e->getMessage());
                return back()->with('error', 'Failed to upload screenshot. Please try again.');
            }
        }

        $amount = round((float)($request->amount ?? 0), 2);
        if ($amount <= 0 && $booking->service) {
            $amount = round((float)($booking->service->price ?? 0), 2);
        }

        DB::beginTransaction();
        try {
            Payment::create([
                'user_id' => Auth::id(),
                'booking_id' => $booking->id,
                'payment_method' => $request->payment_method,
                'transaction_id' => $request->transaction_id,
                'screenshot' => $screenshotPath,
                'amount' => $amount,
                'payment_status' => 'pending',
            ]);

            $booking->update([
                'status' => 'pending_confirmation',
                'payment_method' => $request->payment_method,
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Store payment failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to submit payment: ' . $e->getMessage());
        }

        return back()->with('success', 'Payment details submitted successfully! Waiting for admin verification.');
    }

    public function adminIndex()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $payments = Payment::with(['user', 'booking'])->orderBy('created_at', 'desc')->get();

        return view('admin.payments', compact('payments'));
    }

    public function approvePayment(Payment $payment)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        if ($payment->payment_status === 'approved') {
            return back()->with('error', 'This payment has already been approved.');
        }

        $booking = $payment->booking;
        $paymentAmount = round((float)$payment->amount, 2);
        if ($paymentAmount <= 0) {
            $paymentAmount = round((float)($booking->total_price ?? $booking->service->price ?? 0), 2);
        }

        $earnings = round($paymentAmount * 0.85, 2);
        $paymentRef = 'ADM-' . strtoupper(substr(md5(uniqid((string)mt_rand(), true)), 0, 12));

        $provider = \App\Models\User::find($booking->provider_id);
        $customer = \App\Models\User::find($payment->user_id);

        $providerWallet = Wallet::firstOrCreate(
            ['user_id' => $provider->id],
            ['balance' => 0.00, 'total_earnings' => 0.00, 'total_withdrawn' => 0.00]
        );

        $customerWallet = Wallet::firstOrCreate(
            ['user_id' => $customer->id],
            ['balance' => 0.00, 'total_earnings' => 0.00, 'total_withdrawn' => 0.00]
        );

        if (Transaction::hasRecentDuplicate($providerWallet->id, 'credit', $earnings, $booking->id, 20)) {
            return back()->with('error', 'Provider wallet transaction already exists for this booking.');
        }

        DB::beginTransaction();
        try {
            $payment->update(['payment_status' => 'approved']);

            $booking->update([
                'status' => 'accepted',
                'payment_status' => 'paid',
            ]);

            $providerWallet->balance = round((float)$providerWallet->balance + $earnings, 2);
            $providerWallet->total_earnings = round((float)$providerWallet->total_earnings + $earnings, 2);
            $providerWallet->save();

            Transaction::create([
                'wallet_id' => $providerWallet->id,
                'booking_id' => $booking->id,
                'type' => 'credit',
                'category' => 'payment_received',
                'amount' => $earnings,
                'payment_method' => ucwords(str_replace('_', ' ', $payment->payment_method)),
                'description' => 'Payment Received for Booking #' . $booking->id . ' (' . ($booking->service->title ?? 'Service') . ') · After 15% platform fee',
                'status' => 'completed',
                'reference_id' => $paymentRef . '-' . ($payment->transaction_id ? substr($payment->transaction_id, 0, 8) : ''),
            ]);

            if ($paymentAmount > 0) {
                Transaction::create([
                    'wallet_id' => $customerWallet->id,
                    'booking_id' => $booking->id,
                    'type' => 'debit',
                    'category' => 'booking_payment',
                    'amount' => $paymentAmount,
                    'payment_method' => ucwords(str_replace('_', ' ', $payment->payment_method)),
                    'description' => 'Booking Payment #' . $booking->id . ' (' . ($booking->service->title ?? 'Service') . ')',
                    'status' => 'completed',
                    'reference_id' => $paymentRef,
                ]);
            }

            \App\Models\Notification::create([
                'user_id' => $payment->user_id,
                'title' => 'Payment Approved',
                'message' => 'Your payment for Booking #' . $booking->id . ' has been approved! Ref: ' . $paymentRef,
                'type' => 'success',
            ]);

            \App\Models\Notification::create([
                'user_id' => $booking->provider_id,
                'title' => 'New Booking Confirmed',
                'message' => 'You have a new confirmed Booking #' . $booking->id . '!',
                'type' => 'success',
            ]);

            \App\Models\Notification::create([
                'user_id' => $booking->provider_id,
                'title' => 'Earnings Added',
                'message' => 'Rs. ' . number_format($earnings, 2) . ' has been added to your wallet for Booking #' . $booking->id . '!',
                'type' => 'success',
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Approve payment failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to approve payment: ' . $e->getMessage());
        }

        return back()->with('success', 'Payment approved and booking confirmed!');
    }

    public function rejectPayment(Request $request, Payment $payment)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        if ($payment->payment_status === 'rejected') {
            return back()->with('error', 'This payment has already been rejected.');
        }

        DB::beginTransaction();
        try {
            $payment->update(['payment_status' => 'rejected']);

            $payment->booking->update([
                'status' => 'rejected',
                'payment_status' => 'failed',
            ]);

            \App\Models\Notification::create([
                'user_id' => $payment->user_id,
                'title' => 'Payment Rejected',
                'message' => 'Your payment for Booking #' . $payment->booking_id . ' has been rejected.',
                'type' => 'error',
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to reject payment: ' . $e->getMessage());
        }

        return back()->with('success', 'Payment rejected.');
    }
}
