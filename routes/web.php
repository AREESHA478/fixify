<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WorkerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ContactController;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('index');
})->name('home');

Route::get('/services', function (Request $request) {
    $search = $request->input('search');
    return view('services', compact('search'));
})->name('services');

Route::get('/services/home-cleaning', function () {
    $workers = \App\Models\User::where('role', 'service_provider')
        ->whereHas('serviceProvider', function($q) {
            $q->where('status', 'approved')->where(function($sq) {
                $sq->whereJsonContains('service_category', 'Cleaning')->orWhereJsonContains('service_category', 'Home Cleaning');
            });
        })->with(['serviceProvider.reviews', 'serviceProvider.bookings'])->get();
    return view('home-cleaning', compact('workers'));
})->name('services.home-cleaning');

Route::get('/services/painter', function () {
    $workers = \App\Models\User::where('role', 'service_provider')
        ->whereHas('serviceProvider', function($q) {
            $q->where('status', 'approved')->where(function($sq) {
                $sq->whereJsonContains('service_category', 'Painter')->orWhereJsonContains('service_category', 'Painting & Wall Art');
            });
        })->with(['serviceProvider.reviews', 'serviceProvider.bookings'])->get();
    return view('painter', compact('workers'));
})->name('services.painter');

Route::get('/services/carpenter', function () {
    $workers = \App\Models\User::where('role', 'service_provider')
        ->whereHas('serviceProvider', function($q) {
            $q->where('status', 'approved')->whereJsonContains('service_category', 'Carpenter');
        })->with(['serviceProvider.reviews', 'serviceProvider.bookings'])->get();
    return view('carpenter', compact('workers'));
})->name('services.carpenter');

Route::get('/services/plumber', function () {
    $workers = \App\Models\User::where('role', 'service_provider')
        ->whereHas('serviceProvider', function($q) {
            $q->where('status', 'approved')->where(function($sq) {
                $sq->whereJsonContains('service_category', 'Plumber')->orWhereJsonContains('service_category', 'Plumbing');
            });
        })->with(['serviceProvider.reviews', 'serviceProvider.bookings'])->get();
    return view('plumber', compact('workers'));
})->name('services.plumber');

Route::get('/services/electrician', function () {
    $workers = \App\Models\User::where('role', 'service_provider')
        ->whereHas('serviceProvider', function($q) {
            $q->where('status', 'approved')->whereJsonContains('service_category', 'Electrician');
        })->with(['serviceProvider.reviews', 'serviceProvider.bookings'])->get();
    return view('electrician', compact('workers'));
})->name('services.electrician');

Route::get('/services/movers-packers', function () {
    $workers = \App\Models\User::where('role', 'service_provider')
        ->whereHas('serviceProvider', function($q) {
            $q->where('status', 'approved')->where(function($sq) {
                $sq->whereJsonContains('service_category', 'Movers & Packers')
                   ->orWhereJsonContains('service_category', 'Packing')
                   ->orWhereJsonContains('service_category', 'Moving')
                   ->orWhereJsonContains('service_category', 'Relocation');
            });
        })->with(['serviceProvider.reviews', 'serviceProvider.bookings'])->get();
    return view('movers-packers', compact('workers'));
})->name('services.movers-packers');

Route::get('/workers', [WorkerController::class, 'index'])->name('workers');
Route::get('/api/near-me/workers', [WorkerController::class, 'nearMeWorkers'])->name('api.near-me.workers');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('login');
    })->name('login');
    Route::get('/signup', function () {
        return view('signup');
    })->name('signup');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::post('/check-unique', [AuthController::class, 'checkUnique'])->name('auth.check-unique');
    // Social Login Routes
    Route::get('/auth/google', [AuthController::class, 'redirectToProvider'])->name('auth.google');
    Route::get('/auth/google/callback', [AuthController::class, 'handleProviderCallback'])->name('auth.google.callback');
});

Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::post('/profile/update', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/change-password', [AuthController::class, 'changePassword'])->name('profile.change-password');
    Route::get('/dashboard', function () {
        $user = auth()->user();
        return match($user->role) {
            'service_provider' => redirect()->route('provider.dashboard'),
            'admin' => redirect()->route('admin.dashboard'),
            'customer' => redirect()->route('user.dashboard'),
            default => redirect()->route('home'),
        };
    })->name('dashboard');
    Route::get('/admin/dashboard', function () {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('dashboard');
        }

        // Summary metrics
        $totalUsers = \App\Models\User::count();
        $totalProviders = \App\Models\User::where('role', 'service_provider')->count();
        $totalBookings = \App\Models\Booking::count();
        $pendingBookings = \App\Models\Booking::where('status', 'pending')->count();
        $completedBookings = \App\Models\Booking::where('status', 'completed')->count();
        $pendingProviderVerification = \App\Models\ServiceProvider::where('status', 'pending')->count();

        // 7-day Booking Analytics
        $bookingAnalytics = [];
        $bookingAnalyticsLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $label = now()->subDays($i)->format('D');
            $count = \App\Models\Booking::whereDate('created_at', $date)->count();
            $bookingAnalytics[] = $count;
            $bookingAnalyticsLabels[] = $label;
        }
        $hasBookingData = array_sum($bookingAnalytics) > 0;

        // Recent Bookings (max 5)
        $recentBookings = \App\Models\Booking::with(['customer', 'provider', 'service'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Newly Registered Providers (max 5)
        $recentProviders = \App\Models\ServiceProvider::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Top Services (highest booking counts by category)
        $topServices = \App\Models\Category::select('categories.name', \DB::raw('count(bookings.id) as count'))
            ->join('services', 'services.category_id', '=', 'categories.id')
            ->join('bookings', 'bookings.service_id', '=', 'services.id')
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('count', 'desc')
            ->take(5)
            ->get();

        // Pending Actions
        $pendingActions = [
            'provider_verifications' => $pendingProviderVerification,
            'contact_messages' => \App\Models\Contact::where('is_read', false)->count(),
            'booking_issues' => \App\Models\Payment::where('payment_status', 'pending')->count(),
            'category_requests' => \App\Models\ServiceRequest::where('status', 'pending')->count(),
        ];

        // Recent Reviews (latest 5)
        $recentReviews = \App\Models\Review::with(['customer', 'provider.user'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Live Activities (max 10 merged activities)
        $events = collect();

        // Bookings
        \App\Models\Booking::with(['customer', 'service'])->orderBy('created_at', 'desc')->take(10)->get()->each(function ($b) use ($events) {
            $cust = $b->customer->name ?? 'Customer';
            $srv = $b->service->title ?? 'Service';
            $events->push([
                'text' => "New booking created for <strong>" . e($srv) . "</strong>",
                'sub' => "By customer " . e($cust),
                'icon' => 'fa-calendar-plus',
                'time' => $b->created_at,
            ]);
        });

        \App\Models\Booking::with(['provider'])->whereIn('status', ['accepted', 'completed'])->orderBy('updated_at', 'desc')->take(10)->get()->each(function ($b) use ($events) {
            $prov = $b->provider->name ?? 'Provider';
            if ($b->status === 'accepted') {
                $events->push([
                    'text' => "Booking #{$b->id} accepted",
                    'sub' => "By provider " . e($prov),
                    'icon' => 'fa-calendar-check',
                    'time' => $b->updated_at,
                ]);
            } elseif ($b->status === 'completed') {
                $events->push([
                    'text' => "Booking #{$b->id} completed",
                    'sub' => "Marked completed",
                    'icon' => 'fa-circle-check',
                    'time' => $b->completed_at ?? $b->updated_at,
                ]);
            }
        });

        // Providers
        \App\Models\ServiceProvider::with('user')->orderBy('created_at', 'desc')->take(10)->get()->each(function ($sp) use ($events) {
            $name = $sp->user->name ?? 'Provider';
            $events->push([
                'text' => "New provider registered",
                'sub' => "Name: " . e($name),
                'icon' => 'fa-user-plus',
                'time' => $sp->created_at,
            ]);
        });

        \App\Models\ServiceProvider::with('user')->where('status', 'approved')->orderBy('updated_at', 'desc')->take(10)->get()->each(function ($sp) use ($events) {
            $name = $sp->user->name ?? 'Provider';
            $events->push([
                'text' => "Provider verified",
                'sub' => e($name) . " has been approved",
                'icon' => 'fa-user-shield',
                'time' => $sp->updated_at,
            ]);
        });

        // Reviews
        \App\Models\Review::with(['customer', 'provider.user'])->orderBy('created_at', 'desc')->take(10)->get()->each(function ($r) use ($events) {
            $cust = $r->customer->name ?? 'Customer';
            $prov = $r->provider->user->name ?? 'Provider';
            $events->push([
                'text' => "New review submitted",
                'sub' => e($cust) . " rated " . e($prov) . " " . $r->rating . " stars",
                'icon' => 'fa-star',
                'time' => $r->created_at,
            ]);
        });

        $liveActivities = $events->sortByDesc('time')->take(10)->values();

        return view('admin-dashboard', compact(
            'totalUsers',
            'totalProviders',
            'totalBookings',
            'pendingBookings',
            'completedBookings',
            'pendingProviderVerification',
            'bookingAnalytics',
            'bookingAnalyticsLabels',
            'hasBookingData',
            'recentBookings',
            'recentProviders',
            'topServices',
            'pendingActions',
            'recentReviews',
            'liveActivities'
        ));
    })->name('admin.dashboard');

    Route::get('/admin/bookings', [App\Http\Controllers\AdminController::class, 'bookings'])
        ->name('admin.bookings');

    // New Admin Users List Route
    Route::get('/admin/users', [App\Http\Controllers\AdminController::class, 'users'])
        ->name('admin.users');

    // Admin Provider Management
    Route::get('/admin/providers', [App\Http\Controllers\AdminController::class, 'providers'])
        ->name('admin.providers');

    Route::get('/admin/reviews', [App\Http\Controllers\AdminController::class, 'reviews'])->name('admin.reviews');
    Route::get('/admin/notifications', [App\Http\Controllers\AdminController::class, 'notifications'])->name('admin.notifications');
    Route::get('/admin/settings', [App\Http\Controllers\AdminController::class, 'settings'])->name('admin.settings');


    Route::post('/admin/users/{id}/update', [App\Http\Controllers\AdminController::class, 'updateUser'])
        ->name('admin.users.update');
    Route::post('/admin/users/{id}/delete', [App\Http\Controllers\AdminController::class, 'deleteUser'])
        ->name('admin.users.delete');

    Route::post('/admin/providers/{id}/update', [App\Http\Controllers\AdminController::class, 'updateProvider'])
        ->name('admin.providers.update');
    Route::post('/admin/providers/{id}/delete', [App\Http\Controllers\AdminController::class, 'deleteProvider'])
        ->name('admin.providers.delete');

    Route::post('/admin/providers/{id}/status', [App\Http\Controllers\AdminController::class, 'updateProviderStatus'])
        ->name('admin.providers.status');
    Route::get('/admin/service-requests', [App\Http\Controllers\AdminController::class, 'serviceRequests'])
        ->name('admin.service-requests');
    Route::post('/admin/service-requests/{id}/status', [App\Http\Controllers\AdminController::class, 'updateServiceRequestStatus'])
        ->name('admin.service-requests.status');
    // Admin Withdrawal Management
    Route::get('/admin/withdrawals', [App\Http\Controllers\AdminController::class, 'withdrawals'])->name('admin.withdrawals');
    // Admin Contact Messages
    Route::get('/admin/contacts', [App\Http\Controllers\AdminController::class, 'contacts'])->name('admin.contacts');
    Route::post('/admin/contacts/{contact}/read', [App\Http\Controllers\AdminController::class, 'markContactAsRead'])->name('admin.contacts.read');
    Route::post('/admin/contacts/mark-all-read', [App\Http\Controllers\AdminController::class, 'markAllContactsAsRead'])->name('admin.contacts.mark-all-read');

    Route::get('/provider/dashboard', function (Request $request) {
        if (auth()->user()->role !== 'service_provider') {
            return redirect()->route('dashboard');
        }
        $profile = \App\Models\ServiceProvider::where('user_id', auth()->id())->with('serviceAreas')->first();
        
        // Compute saved service areas for auto-loading
        $savedServiceAreas = [];
        if ($profile) {
            if ($profile->serviceAreas && $profile->serviceAreas->count() > 0) {
                $savedServiceAreas = $profile->serviceAreas->pluck('area_name')->toArray();
            } else {
                $rawArea = $profile->area ?? auth()->user()->area ?? '';
                if (!empty($rawArea)) {
                    $savedServiceAreas = array_values(array_filter(array_map('trim', explode(',', $rawArea))));
                }
            }
        }
        
        // Get or create wallet
        $wallet = auth()->user()->wallet;
        if (!$wallet) {
            $wallet = \App\Models\Wallet::create([
                'user_id' => auth()->id(),
                'balance' => 0.00,
                'total_earnings' => 0.00,
                'total_withdrawn' => 0.00,
            ]);
        }
        
        $bookings = \App\Models\Booking::where('provider_id', auth()->id())
            ->where('status', '!=', 'rejected')
            ->with(['customer', 'service'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        $activeJob = \App\Models\Booking::where('provider_id', auth()->id())
            ->whereIn('status', ['accepted', 'on_the_way', 'in_progress', 'pending_confirmation', 'pending_payment', 'payment_submitted'])
            ->with(['customer', 'service.category'])
            ->orderBy('booking_date', 'asc')
            ->first();
            
        $selectedBooking = null;
        if ($request->has('booking_id')) {
            $selectedBooking = \App\Models\Booking::with(['customer', 'service.category', 'messages.sender'])
                ->where('provider_id', auth()->id())
                ->find($request->booking_id);
        }

        $activeJobDetail = null;
        if ($activeJob) {
            $activeJobDetail = \App\Models\Booking::with(['customer', 'service.category', 'messages.sender'])
                ->where('provider_id', auth()->id())
                ->find($activeJob->id);
        }

        $services = $profile ? \App\Models\Service::where('provider_id', $profile->id)->get() : collect();
        $categories = \App\Models\Category::all();

        $reviews = $profile ? \App\Models\Review::where('provider_id', $profile->id)
            ->with('customer')
            ->orderBy('created_at', 'desc')
            ->get() : collect();

        // Calculate rating breakdown
        $ratingBreakdown = [
            5 => 0,
            4 => 0,
            3 => 0,
            2 => 0,
            1 => 0,
        ];
        $reviews->each(function ($r) use (&$ratingBreakdown) {
            if (isset($ratingBreakdown[$r->rating])) {
                $ratingBreakdown[$r->rating]++;
            }
        });
            
        $notifications = auth()->user()->notifications()->orderBy('created_at', 'desc')->get();
        $unreadCount = $notifications->where('read', false)->count();
            
        $totalCompletedBookings = $bookings->where('status', 'completed');
        $totalEarnings = $totalCompletedBookings->sum('total_price') * 0.85; // after 15% fee
        $pendingPayments = $totalCompletedBookings->where('payment_status', 'pending')->sum('total_price') * 0.85;
        $stats = [
            'pending' => $bookings->where('status', 'pending')->count(),
            'total_jobs' => $totalCompletedBookings->count(),
            'earnings' => $totalEarnings,
            'avg_rating' => $profile->avg_rating ?? 0,
            'total_reviews' => $reviews->count(),
            'rating_breakdown' => $ratingBreakdown
        ];
            
        // Calculate weekly earnings (last 7 days)
        $weeklyEarnings = [];
        $weeklyLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = \Carbon\Carbon::today()->subDays($i)->toDateString();
            $dayBookings = $totalCompletedBookings->filter(function($b) use ($date) {
                return \Carbon\Carbon::parse($b->booking_date)->toDateString() == $date;
            });
            $dayEarnings = $dayBookings->sum('total_price') * 0.85;
            $weeklyLabels[] = \Carbon\Carbon::parse($date)->format('D');
            $weeklyEarnings[] = round($dayEarnings);
        }
        
        // Calculate monthly earnings (last 6 months)
        $monthlyEarnings = [];
        $monthlyLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = \Carbon\Carbon::today()->subMonths($i);
            $monthBookings = $totalCompletedBookings->filter(function($b) use ($month) {
                return \Carbon\Carbon::parse($b->booking_date)->month == $month->month && \Carbon\Carbon::parse($b->booking_date)->year == $month->year;
            });
            $monthEarnings = $monthBookings->sum('total_price') * 0.85;
            $monthlyLabels[] = $month->format('M');
            $monthlyEarnings[] = round($monthEarnings);
        }
        
        // Get transactions
        $transactions = $wallet->transactions()->newestFirst()->get();
        $withdrawals = $wallet->withdrawals()->orderBy('created_at', 'desc')->take(10)->get();

        // Get service requests for this provider
        $serviceRequests = $profile ? $profile->serviceRequests()->orderBy('created_at', 'desc')->get() : collect();
            
        return view('provider-dashboard', compact('bookings', 'activeJob', 'selectedBooking', 'activeJobDetail', 'stats', 'services', 'categories', 'reviews', 'wallet', 'transactions', 'withdrawals', 'profile', 'weeklyEarnings', 'weeklyLabels', 'monthlyEarnings', 'monthlyLabels', 'totalEarnings', 'pendingPayments', 'notifications', 'unreadCount', 'serviceRequests', 'savedServiceAreas'));
    })->name('provider.dashboard');

    Route::get('/user/dashboard', function (Request $request) {
        if (auth()->user()->role !== 'customer') {
            return redirect()->route('dashboard');
        }
        $categories = \App\Models\Category::all();
        $providers = \App\Models\User::where('role', 'service_provider')
            ->whereHas('serviceProvider', function($q) {
                $q->where('status', 'approved');
            })
            ->with(['serviceProvider.services'])
            ->get();
            
        $myBookings = \App\Models\Booking::where('user_id', auth()->id())
            ->where('status', '!=', 'rejected')
            ->with(['provider', 'service', 'review'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Get dashboard statistics
        $stats = [
            'total' => $myBookings->count(),
            'pending' => $myBookings->where('status', 'pending')->count(),
            'completed' => $myBookings->where('status', 'completed')->count(),
            'cancelled' => $myBookings->where('status', 'cancelled')->count()
        ];

        // Get notifications
        $notifications = auth()->user()->notifications()->orderBy('created_at', 'desc')->get();
        $unreadCount = $notifications->where('read', false)->count();

        // Get active booking
        $activeBooking = $myBookings->whereIn('status', ['accepted', 'on_the_way', 'in_progress', 'pending_confirmation', 'pending_payment', 'payment_submitted'])->first();

        // Get recent providers (providers user has booked before, unique)
        $recentProviderIds = $myBookings->pluck('provider_id')->unique()->toArray();
        $recentProviders = \App\Models\User::whereIn('id', $recentProviderIds)
            ->with(['serviceProvider'])
            ->take(5)
            ->get();

        // Get recent booking history (latest 5)
        $recentBookings = $myBookings->take(5);

        // Pending reviews: completed bookings without a review
        $pendingReviews = $myBookings->filter(function($b) {
            return $b->status === 'completed' && !$b->review;
        })->values();

        // Submitted reviews: bookings that have a review
        $submittedReviews = $myBookings->filter(function($b) {
            return $b->review;
        })->values();

        // Alias for reviews empty state
        $userBookings = $myBookings;

        $selectedBooking = null;
        if ($request->has('booking_id')) {
            $selectedBooking = \App\Models\Booking::with(['provider', 'service.category', 'messages.sender', 'review'])
                ->where('user_id', auth()->id())
                ->find($request->booking_id);
        }

        // Wallet & Transactions
        $wallet = auth()->user()->wallet;
        if (!$wallet) {
            $wallet = \App\Models\Wallet::create([
                'user_id' => auth()->id(),
                'balance' => 0.00,
                'total_earnings' => 0.00,
                'total_withdrawn' => 0.00,
            ]);
        }
        $transactions = $wallet->transactions()->newestFirst()->get();

        return view('dashboard', compact('categories', 'providers', 'myBookings', 'selectedBooking', 'stats', 'notifications', 'unreadCount', 'activeBooking', 'recentProviders', 'recentBookings', 'wallet', 'transactions', 'pendingReviews', 'submittedReviews', 'userBookings'));
    })->name('user.dashboard');

    // Booking Routes
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/mark-completed', [BookingController::class, 'markCompletedWithCashCheck'])->name('bookings.mark-completed');
    
    // Wallet Routes
    Route::post('/wallet/add-funds', [WalletController::class, 'addFunds'])->name('wallet.add-funds');
    Route::post('/bookings/{booking}/pay-wallet', [WalletController::class, 'payBookingWithWallet'])->name('bookings.pay-wallet');
    Route::post('/withdrawals/request', [WalletController::class, 'requestWithdrawal'])->name('withdrawals.request');
    Route::post('/wallet/save-payment-details', [WalletController::class, 'savePaymentDetails'])->name('wallet.save-payment-details');
    Route::post('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.update-status');
    Route::post('/bookings/{booking}/payment-screenshot', [BookingController::class, 'uploadPaymentScreenshot'])->name('bookings.upload-screenshot');
    Route::post('/bookings/{booking}/confirm-payment', [BookingController::class, 'confirmPayment'])->name('bookings.confirm-payment');
    Route::get('/provider/bookings', [BookingController::class, 'providerBookings'])->name('provider.bookings');
    Route::get('/customer/bookings', [BookingController::class, 'customerBookings'])->name('customer.bookings');
    
    // Payment Routes
    Route::get('/bookings/{booking}/payment', [PaymentController::class, 'showPaymentPage'])->name('payment.show');
    Route::post('/bookings/{booking}/payment', [PaymentController::class, 'storePayment'])->name('payment.store');
    
    // Admin Payment Management
    Route::get('/admin/payments', [PaymentController::class, 'adminIndex'])->name('admin.payments');
    Route::post('/admin/payments/{payment}/approve', [PaymentController::class, 'approvePayment'])->name('admin.payments.approve');
    Route::post('/admin/payments/{payment}/reject', [PaymentController::class, 'rejectPayment'])->name('admin.payments.reject');

    // Review Routes
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    
    // Chat Routes
    Route::post('/bookings/{booking}/messages', [MessageController::class, 'store'])->name('messages.store');

    Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
    Route::put('/services/{id}', [ServiceController::class, 'update'])->name('services.update');
    Route::delete('/services/{id}', [ServiceController::class, 'destroy'])->name('services.destroy');
    Route::post('/change-password', [AuthController::class, 'changePassword'])->name('password.change');
    Route::post('/account/delete', [AuthController::class, 'deleteAccount'])->name('account.delete');
    Route::post('/save-preferences', [AuthController::class, 'savePreferences'])->name('preferences.save');
    Route::post('/withdrawals/request', [WalletController::class, 'requestWithdrawal'])->name('withdrawals.request');
    Route::post('/wallet/save-payment-details', [WalletController::class, 'savePaymentDetails'])->name('wallet.save-payment-details');
    Route::post('/worker/availability', [WorkerController::class, 'updateAvailability'])->name('worker.update-availability');
    Route::post('/service-requests', [WorkerController::class, 'submitServiceRequest'])->name('service-requests.store');
    Route::post('/provider/service-areas/bulk-update', [WorkerController::class, 'bulkUpdateServiceAreas'])->name('provider.service-areas.bulk-update');
    Route::get('/provider/service-areas', [WorkerController::class, 'manageServiceAreas'])->name('provider.service-areas');
    Route::post('/provider/service-areas', [WorkerController::class, 'storeServiceArea'])->name('provider.service-areas.store');
    Route::put('/provider/service-areas/{serviceArea}', [WorkerController::class, 'updateServiceArea'])->name('provider.service-areas.update');
    Route::delete('/provider/service-areas/{serviceArea}', [WorkerController::class, 'destroyServiceArea'])->name('provider.service-areas.destroy');

    // Admin Withdrawal Management
    Route::post('/admin/withdrawals/{withdrawal}/approve', [WalletController::class, 'approveWithdrawal'])->name('admin.withdrawals.approve');
    Route::post('/admin/withdrawals/{withdrawal}/reject', [WalletController::class, 'rejectWithdrawal'])->name('admin.withdrawals.reject');

    // Notification routes
    Route::get('/api/notifications', function () {
        $notifications = auth()->user()->notifications()->orderBy('created_at', 'desc')->get();
        return response()->json([
            'success' => true,
            'notifications' => $notifications,
            'unread_count' => $notifications->where('read', false)->count()
        ]);
    })->name('api.notifications');

    Route::post('/api/notifications/mark-all-read', function () {
        auth()->user()->notifications()->update(['read' => true]);
        return response()->json(['success' => true]);
    })->name('api.notifications.mark-all-read');

    Route::post('/api/notifications/{id}/mark-read', function ($id) {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->update(['read' => true]);
        return response()->json(['success' => true]);
    })->name('api.notifications.mark-read');

    Route::delete('/api/notifications/{id}', function ($id) {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->delete();
        $notifications = auth()->user()->notifications()->orderBy('created_at', 'desc')->get();
        return response()->json(['success' => true, 'unread_count' => $notifications->where('read', false)->count()]);
    })->name('api.notifications.delete');

    // Live data route for provider dashboard
    Route::get('/api/provider/live-data', function () {
        $profile = \App\Models\ServiceProvider::where('user_id', auth()->id())->first();
        $bookings = \App\Models\Booking::where('provider_id', auth()->id())
            ->where('status', '!=', 'rejected')
            ->with(['customer', 'service'])
            ->orderBy('created_at', 'desc')
            ->get();
        $totalCompletedBookings = $bookings->where('status', 'completed');
        $totalEarnings = $totalCompletedBookings->sum('total_price') * 0.85;
        $stats = [
            'pending' => $bookings->where('status', 'pending')->count(),
            'total_jobs' => $totalCompletedBookings->count(),
            'earnings' => $totalEarnings,
            'avg_rating' => $profile->avg_rating ?? 0
        ];
        return response()->json([
            'success' => true,
            'stats' => $stats,
            'bookings' => $bookings
        ]);
    })->name('api.provider.live-data');
});

// Redirects for legacy .html paths (accessible to guests)
Route::get('/userdashboard.html', fn () => redirect()->route('user.dashboard')); // Will trigger auth middleware if not logged in
Route::get('/user-dashboard.html', fn () => redirect()->route('user.dashboard'));
Route::get('/provider-dashboard.html', fn () => redirect()->route('provider.dashboard'));
Route::get('/login.html', fn () => redirect()->route('login'));
Route::get('/signup.html', fn () => redirect()->route('signup'));
Route::get('/index.html', fn () => redirect()->route('home'));


Route::get('/worker/{id}', [WorkerController::class, 'show'])->name('worker.detail');

// Debug session write/read
Route::get('/debug-session', function (Request $request) {
    session(['_test_key' => 'ok']);
    return 'session: ' . (session('_test_key') ?? 'none');
});

// Redirect accidental GET /register to signup page
Route::get('/register', fn () => redirect()->route('signup'));
