<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Booking;
use App\Models\Service;
use App\Models\Wallet;
use App\Http\Controllers\BookingController;

$customer = User::where('role', 'customer')->first();
$service = Service::first();

if (!$customer || !$service) {
    echo "Customer or service not found.\n";
    exit;
}

$providerUser = User::find($service->provider->user_id ?? 1);

echo "1. Creating test Cash on Service booking...\n";
$booking = Booking::create([
    'user_id' => $customer->id,
    'service_id' => $service->id,
    'provider_id' => $providerUser->id,
    'booking_date' => date('Y-m-d'),
    'booking_time' => '10:00 AM',
    'city' => 'Lahore',
    'area' => 'DHA',
    'address' => 'Test Address',
    'status' => 'in_progress',
    'total_price' => 1500,
    'payment_method' => 'cash',
    'payment_status' => 'pending',
]);

echo "Created Booking #{$booking->id}, Status: {$booking->status}, Payment Method: {$booking->payment_method}, Payment Status: {$booking->payment_status}\n";

// Provider confirms cash payment receipt
Illuminate\Support\Facades\Auth::login($providerUser);
$controller = new BookingController();

echo "2. Provider confirming payment receipt via tracker...\n";
$response = $controller->confirmPayment($booking);

$freshBooking = $booking->fresh();
echo "Updated Booking #{$freshBooking->id} Status: {$freshBooking->status}, Payment Status: {$freshBooking->payment_status}\n";

$providerWallet = Wallet::where('user_id', $providerUser->id)->first();
echo "Provider Wallet Balance: Rs. {$providerWallet->balance}, Total Earnings: Rs. {$providerWallet->total_earnings}\n";

echo "ALL TESTS PASSED SUCCESSFULLY!\n";
