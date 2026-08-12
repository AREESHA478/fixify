<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use App\Models\Withdrawal;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    public function getWallet()
    {
        $user = Auth::user();
        return Wallet::firstOrCreate(
            ['user_id' => $user->id],
            ['balance' => 0.00, 'total_earnings' => 0.00, 'total_withdrawn' => 0.00]
        );
    }

    public function requestWithdrawal(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1|max:9999999',
            'method' => 'required|in:card',
            'card_number' => 'required|string|max:25',
            'card_expiry' => 'required|string|max:7',
            'card_cvv' => 'required|string|max:5',
            'note' => 'nullable|string|max:500',
        ]);

        $wallet = $this->getWallet();
        $amount = round((float)$request->amount, 2);

        if ($amount <= 0) {
            return response()->json(['success' => false, 'message' => 'Withdrawal amount must be greater than zero.']);
        }

        if ($wallet->balance < $amount) {
            return response()->json(['success' => false, 'message' => 'Insufficient wallet balance! Available: Rs. ' . number_format($wallet->balance, 2)]);
        }

        if (Transaction::hasRecentDuplicate($wallet->id, 'debit', $amount, null, 15)) {
            return response()->json(['success' => false, 'message' => 'A similar withdrawal was recently processed. Please wait a moment before trying again.']);
        }

        $details = [
            'card_number' => $request->card_number,
            'card_expiry' => $request->card_expiry,
            'card_cvv' => $request->card_cvv,
        ];

        $methodLabel = 'Card Transfer';
        $withdrawalRef = 'WDL-' . strtoupper(substr(md5(uniqid((string)mt_rand(), true)), 0, 12));

        DB::beginTransaction();
        try {
            $newBalance = round((float)$wallet->balance - $amount, 2);
            if ($newBalance < 0) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Insufficient wallet balance after calculation.']);
            }

            $wallet->balance = $newBalance;
            $wallet->total_withdrawn = round((float)$wallet->total_withdrawn + $amount, 2);
            $wallet->save();

            $withdrawal = Withdrawal::create([
                'wallet_id' => $wallet->id,
                'amount' => $amount,
                'method' => 'card',
                'details' => $details,
                'status' => 'approved',
                'note' => $request->note,
            ]);

            Transaction::create([
                'wallet_id' => $wallet->id,
                'type' => 'debit',
                'category' => 'withdrawal',
                'amount' => $amount,
                'payment_method' => $methodLabel,
                'description' => 'Withdrawal via ' . $methodLabel,
                'status' => 'completed',
                'reference_id' => $withdrawalRef,
            ]);

            \App\Models\Notification::create([
                'user_id' => $wallet->user_id,
                'title' => 'Withdrawal Processed',
                'message' => 'Your withdrawal of Rs. ' . number_format($amount, 2) . ' via ' . $methodLabel . ' has been processed successfully. Ref: ' . $withdrawalRef,
                'type' => 'success',
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Withdrawal failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Withdrawal failed. Please try again. Error: ' . $e->getMessage()]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Withdrawal of Rs. ' . number_format($amount, 2) . ' processed successfully!',
            'new_balance' => $wallet->balance,
            'formatted_balance' => 'Rs. ' . number_format($wallet->balance, 2),
            'reference_id' => $withdrawalRef,
        ]);
    }

    public function approveWithdrawal(Withdrawal $withdrawal)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized.']);
        }

        if ($withdrawal->status !== 'pending') {
            return response()->json(['success' => false, 'message' => 'Withdrawal is not pending.']);
        }

        $wallet = $withdrawal->wallet;
        $amount = round((float)$withdrawal->amount, 2);

        DB::beginTransaction();
        try {
            $newBalance = round((float)$wallet->balance - $amount, 2);
            if ($newBalance < 0) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Provider wallet has insufficient balance for this withdrawal.']);
            }

            $wallet->balance = $newBalance;
            $wallet->total_withdrawn = round((float)$wallet->total_withdrawn + $amount, 2);
            $wallet->save();

            $transaction = $wallet->transactions()
                ->where('type', 'debit')
                ->where('amount', $amount)
                ->where('status', 'pending')
                ->latest()
                ->first();
            if ($transaction) {
                $transaction->update(['status' => 'completed', 'category' => 'withdrawal']);
            }

            $withdrawal->update(['status' => 'approved']);

            \App\Models\Notification::create([
                'user_id' => $wallet->user_id,
                'title' => 'Withdrawal Approved',
                'message' => 'Your withdrawal of Rs. ' . number_format($amount, 2) . ' has been approved!',
                'type' => 'success',
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Approve withdrawal failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to approve withdrawal: ' . $e->getMessage()]);
        }

        return response()->json(['success' => true, 'message' => 'Withdrawal approved!']);
    }

    public function rejectWithdrawal(Request $request, Withdrawal $withdrawal)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized.']);
        }

        if ($withdrawal->status !== 'pending') {
            return response()->json(['success' => false, 'message' => 'Withdrawal is not pending.']);
        }

        $wallet = $withdrawal->wallet;

        DB::beginTransaction();
        try {
            $transaction = $wallet->transactions()
                ->where('type', 'debit')
                ->where('amount', round((float)$withdrawal->amount, 2))
                ->where('status', 'pending')
                ->latest()
                ->first();
            if ($transaction) {
                $transaction->update(['status' => 'failed', 'category' => 'withdrawal']);
            }

            $withdrawal->update([
                'status' => 'rejected',
                'note' => $request->note ?? $withdrawal->note,
            ]);

            \App\Models\Notification::create([
                'user_id' => $wallet->user_id,
                'title' => 'Withdrawal Rejected',
                'message' => 'Your withdrawal of Rs. ' . number_format((float)$withdrawal->amount, 2) . ' has been rejected.',
                'type' => 'error',
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Failed to reject withdrawal: ' . $e->getMessage()]);
        }

        return response()->json(['success' => true, 'message' => 'Withdrawal rejected!']);
    }

    public function addFunds(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1|max:9999999',
            'payment_method' => 'required|string|in:card',
            'transaction_id' => 'nullable|string|max:100',
            'screenshot' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $user = Auth::user();
        $wallet = $this->getWallet();
        $amount = round((float)$request->amount, 2);

        if ($amount <= 0) {
            return response()->json(['success' => false, 'message' => 'Top-up amount must be greater than zero.']);
        }

        $method = 'Pay with Card';

        if (Transaction::hasRecentDuplicate($wallet->id, 'credit', $amount, null, 15)) {
            return response()->json(['success' => false, 'message' => 'A similar top-up was recently initiated. Please wait before trying again or use a different reference.']);
        }

        $screenshotPath = null;
        if ($request->hasFile('screenshot')) {
            try {
                $file = $request->file('screenshot');
                $filename = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
                $destPath = public_path('uploads/wallet');
                if (!file_exists($destPath)) {
                    mkdir($destPath, 0777, true);
                }
                $file->move($destPath, $filename);
                $screenshotPath = 'uploads/wallet/' . $filename;
            } catch (\Exception $e) {
                \Log::error('Wallet screenshot upload failed: ' . $e->getMessage());
                return response()->json(['success' => false, 'message' => 'Screenshot upload failed. Please try again.']);
            }
        }

        DB::beginTransaction();
        try {
            $wallet->balance = round((float)$wallet->balance + $amount, 2);
            $wallet->save();

            Transaction::create([
                'wallet_id' => $wallet->id,
                'type' => 'credit',
                'category' => 'top_up',
                'amount' => $amount,
                'payment_method' => $method,
                'description' => 'Add Money via Pay with Card (Demo Card · Ref: ' . $request->transaction_id . ')',
                'status' => 'completed',
                'reference_id' => $request->transaction_id,
                'screenshot' => $screenshotPath,
            ]);

            \App\Models\Notification::create([
                'user_id' => $user->id,
                'title' => 'Funds Added to Wallet',
                'message' => 'Rs. ' . number_format($amount, 2) . ' successfully added to your wallet via ' . $method . '. Transaction Ref: ' . $request->transaction_id,
                'type' => 'success',
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Add funds failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to add funds. Please try again. Error: ' . $e->getMessage()]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Rs. ' . number_format($amount, 2) . ' added to your wallet successfully via ' . $method . '!',
            'new_balance' => $wallet->balance,
            'formatted_balance' => 'Rs. ' . number_format($wallet->balance, 2),
        ]);
    }

    public function payBookingWithWallet(Request $request, \App\Models\Booking $booking)
    {
        $user = Auth::user();

        if ($user->id !== $booking->user_id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access.'], 403);
        }

        if (in_array($booking->payment_status, ['paid', 'paid_cash'], true)) {
            return response()->json(['success' => false, 'message' => 'This booking has already been paid.']);
        }

        $servicePrice = round((float)($booking->offered_price ?? $booking->total_price ?? 0), 2);
        if ($servicePrice <= 0) {
            $servicePrice = round((float)($booking->service->price ?? 1000), 2);
        }

        if ($servicePrice <= 0) {
            return response()->json(['success' => false, 'message' => 'Invalid service amount for payment.']);
        }

        $userWallet = $this->getWallet();

        if ($userWallet->balance < $servicePrice) {
            $shortage = round($servicePrice - (float)$userWallet->balance, 2);
            return response()->json([
                'success' => false,
                'insufficient_funds' => true,
                'required' => $servicePrice,
                'current_balance' => $userWallet->balance,
                'shortage' => $shortage,
                'message' => 'Insufficient wallet balance! Current balance is Rs. ' . number_format($userWallet->balance, 2) . '. Please add Rs. ' . number_format($shortage, 2) . ' more to complete payment.',
            ]);
        }

        if (Transaction::hasRecentDuplicate($userWallet->id, 'debit', $servicePrice, $booking->id, 20)) {
            return response()->json(['success' => false, 'message' => 'A payment for this booking was recently processed. Please refresh to confirm.']);
        }

        $providerWallet = Wallet::firstOrCreate(
            ['user_id' => $booking->provider_id],
            ['balance' => 0.00, 'total_earnings' => 0.00, 'total_withdrawn' => 0.00]
        );

        if (Transaction::hasRecentDuplicate($providerWallet->id, 'credit', $servicePrice, $booking->id, 20)) {
            return response()->json(['success' => false, 'message' => 'Provider side payment already recorded. Refresh to confirm.']);
        }

        $paymentRef = 'PAY-' . strtoupper(substr(md5(uniqid((string)mt_rand(), true)), 0, 12));

        DB::beginTransaction();
        try {
            $newUserBal = round((float)$userWallet->balance - $servicePrice, 2);
            if ($newUserBal < 0) {
                DB::rollBack();
                return response()->json(['success' => false, 'message' => 'Insufficient wallet balance after calculation.']);
            }
            $userWallet->balance = $newUserBal;
            $userWallet->save();

            Transaction::create([
                'wallet_id' => $userWallet->id,
                'booking_id' => $booking->id,
                'type' => 'debit',
                'category' => 'booking_payment',
                'amount' => $servicePrice,
                'payment_method' => 'Wallet',
                'description' => 'Service Payment for Booking #' . $booking->id . ' (' . ($booking->service->title ?? 'Service') . ')',
                'status' => 'completed',
                'reference_id' => $paymentRef,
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
                'payment_method' => 'Wallet',
                'description' => 'Payment Received for Booking #' . $booking->id . ' (' . ($booking->service->title ?? 'Service') . ')',
                'status' => 'completed',
                'reference_id' => $paymentRef,
            ]);

            $booking->update([
                'status' => 'completed',
                'payment_status' => 'paid',
                'payment_method' => 'Wallet',
            ]);

            \App\Models\Notification::create([
                'user_id' => $user->id,
                'title' => 'Payment Successful',
                'message' => 'Payment of Rs. ' . number_format($servicePrice, 2) . ' for Booking #' . $booking->id . ' completed via Wallet. Ref: ' . $paymentRef,
                'type' => 'success',
            ]);

            \App\Models\Notification::create([
                'user_id' => $booking->provider_id,
                'title' => 'Payment Received',
                'message' => 'Payment of Rs. ' . number_format($servicePrice, 2) . ' received in your wallet for Booking #' . $booking->id . '! Ref: ' . $paymentRef,
                'type' => 'success',
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Wallet booking payment failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Payment failed. Please try again. Error: ' . $e->getMessage()]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Payment of Rs. ' . number_format($servicePrice, 2) . ' completed successfully via Wallet!',
            'new_balance' => $userWallet->balance,
            'formatted_balance' => 'Rs. ' . number_format($userWallet->balance, 2),
            'reference_id' => $paymentRef,
        ]);
    }

    public function savePaymentDetails(Request $request)
    {
        $user = Auth::user();
        $provider = $user->serviceProvider;

        if ($provider) {
            if ($request->has('bank_details')) {
                $provider->update([
                    'bank_details' => $request->bank_details,
                ]);
            }

            if ($request->has('card_details')) {
                $provider->update([
                    'card_details' => $request->card_details,
                ]);
            }
        }

        return response()->json(['success' => true, 'message' => 'Payment details saved!']);
    }
}
