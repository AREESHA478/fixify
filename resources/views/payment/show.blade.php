@extends('layouts.main')

@section('title', 'Complete Payment')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fa-solid fa-credit-card me-2"></i>Complete Payment</h4>
                </div>
                <div class="card-body">
                    <h5>Booking Summary</h5>
                    <div class="alert alert-info mb-4">
                        <p class="mb-1"><strong>Booking ID:</strong> #{{ $booking->id }}</p>
                        <p class="mb-1"><strong>Service:</strong> {{ $booking->service->name }}</p>
                        <p class="mb-1"><strong>Provider:</strong> {{ $booking->provider->name }}</p>
                        <p class="mb-0"><strong>Total Amount:</strong> Rs. {{ number_format($booking->total_price, 2) }}</p>
                    </div>

                    @if ($payment)
                        <div class="alert alert-{{ $payment->payment_status == 'approved' ? 'success' : ($payment->payment_status == 'rejected' ? 'danger' : 'warning') }}">
                            <h6 class="alert-heading">
                                <i class="fa-solid fa-circle-info me-2"></i>
                                Payment Status: {{ ucfirst($payment->payment_status) }}
                            </h6>
                            @if ($payment->payment_status == 'pending')
                                <p>Your payment is being verified by admin. You will be notified soon!</p>
                            @endif
                        </div>
                    @else
                        <form method="POST" action="{{ route('payment.store', $booking) }}" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label"><strong>Payment Amount <span class="text-danger">*</span></strong></label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light fw-bold">Rs.</span>
                                    <input type="number" step="1" min="1" max="9999999" class="form-control form-control-lg" name="amount" value="{{ old('amount', $booking->total_price) }}" placeholder="Enter any amount" required style="font-weight: 700; font-size: 1.15rem;">
                                </div>
                                <small class="text-muted d-block mt-1" style="font-size: 0.78rem;">
                                    <i class="fa-solid fa-circle-info me-1"></i>
                                    Suggested booking total: <strong>Rs. {{ number_format($booking->total_price, 2) }}</strong> — You can pay any amount (less or more) as per your agreement with the provider.
                                </small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"><strong>Select Payment Method</strong></label>
                                <div class="row g-2">
                                    <div class="col-md-4">
                                        <div class="form-check border p-3 rounded h-100">
                                            <input class="form-check-input" type="radio" name="payment_method" id="easypaisa" value="easypaisa" {{ old('payment_method') == 'easypaisa' ? 'checked' : '' }} required>
                                            <label class="form-check-label" for="easypaisa">
                                                <i class="fa-solid fa-mobile-screen-button me-2 text-success"></i>EasyPaisa
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check border p-3 rounded h-100">
                                            <input class="form-check-input" type="radio" name="payment_method" id="jazzcash" value="jazzcash" {{ old('payment_method') == 'jazzcash' ? 'checked' : '' }} required>
                                            <label class="form-check-label" for="jazzcash">
                                                <i class="fa-solid fa-mobile-screen-button me-2 text-primary"></i>JazzCash
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check border p-3 rounded h-100">
                                            <input class="form-check-input" type="radio" name="payment_method" id="cash_on_delivery" value="cash_on_delivery" {{ old('payment_method') == 'cash_on_delivery' ? 'checked' : '' }} required>
                                            <label class="form-check-label" for="cash_on_delivery">
                                                <i class="fa-solid fa-money-bill-1-wave me-2 text-warning"></i>Cash
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="mobilePaymentDetails" class="d-none">
                                <div class="card bg-light mb-3 border-0">
                                    <div class="card-body">
                                        <h6 class="card-title mb-2"><i class="fa-solid fa-info-circle me-2 text-primary"></i>Payment Instructions</h6>
                                        <div class="alert alert-primary border-0 mb-0" role="alert">
                                            <p class="mb-1 small opacity-75">Send the amount you entered above to any of these accounts:</p>
                                            <ul class="list-unstyled mb-0">
                                                <li id="easypaisaAccount" class="py-1"><strong>EasyPaisa:</strong> <span class="fw-bold">0300-1234567</span></li>
                                                <li id="jazzcashAccount" class="py-1"><strong>JazzCash:</strong> <span class="fw-bold">0301-7654321</span></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100 mt-2" style="padding: 15px; font-weight: 700; font-size: 1.05rem; border-radius: 14px; box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);">
                                <i class="fa-solid fa-paper-plane me-2"></i>Submit Payment Request
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const paymentMethodRadios = document.querySelectorAll('input[name="payment_method"]');
    const mobilePaymentDetails = document.getElementById('mobilePaymentDetails');
    const easypaisaAccount = document.getElementById('easypaisaAccount');
    const jazzcashAccount = document.getElementById('jazzcashAccount');

    function updatePaymentDetails() {
        const selected = document.querySelector('input[name="payment_method"]:checked');
        if (selected && (selected.value === 'easypaisa' || selected.value === 'jazzcash')) {
            mobilePaymentDetails.classList.remove('d-none');
            if (selected.value === 'easypaisa') {
                easypaisaAccount.style.display = 'block';
                jazzcashAccount.style.display = 'none';
            } else {
                easypaisaAccount.style.display = 'none';
                jazzcashAccount.style.display = 'block';
            }
        } else {
            mobilePaymentDetails.classList.add('d-none');
        }
    }

    paymentMethodRadios.forEach(radio => radio.addEventListener('change', updatePaymentDetails));
    updatePaymentDetails();
});
</script>
@endsection
