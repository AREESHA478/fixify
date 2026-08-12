<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a list of all registered users.
     */
    public function users()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('dashboard');
        }

        $customers = User::where('role', 'customer')->orderBy('created_at', 'desc')->get();
        
        $stats = [
            'total' => User::count(),
            'customers' => $customers->count(),
            'providers' => User::where('role', 'service_provider')->count(),
            'pending' => User::whereHas('serviceProvider', function($q) { $q->where('status', 'pending'); })->count()
        ];

        return view('admin.users', compact('customers', 'stats'));
    }

    /**
     * Manage Service Provider Approvals
     */
    public function providers()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('dashboard');
        }

        // Fetch pending providers
        $pendingProviders = User::with('serviceProvider')
                         ->where('role', 'service_provider')
                         ->whereHas('serviceProvider', function($q) { $q->where('status', 'pending'); })
                         ->orderBy('created_at', 'asc')
                         ->get();

        // Fetch approved providers
        $approvedProviders = User::with('serviceProvider')
                          ->where('role', 'service_provider')
                          ->whereHas('serviceProvider', function($q) { $q->where('status', 'approved'); })
                          ->orderBy('created_at', 'desc')
                          ->get();

        return view('admin.providers', compact('pendingProviders', 'approvedProviders'));
    }

    /**
     * Display all bookings and manage them.
     */
    public function bookings()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('dashboard');
        }

        $bookings = \App\Models\Booking::with(['customer', 'provider', 'service'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.bookings', compact('bookings'));
    }



    /**
     * Update user details (admin management)
     */
    public function updateUser(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            return back()->with('error', 'Unauthorized access.');
        }

        $user = User::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:255',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->filled('phone')) $user->phone = $request->phone;
        if ($request->filled('city')) $user->city = $request->city;
        $user->save();

        return back()->with('success', 'User profile updated successfully.');
    }

    /**
     * Delete user account (admin management)
     */
    public function deleteUser($id)
    {
        if (auth()->user()->role !== 'admin') {
            return back()->with('error', 'Unauthorized access.');
        }

        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own admin account.');
        }

        \DB::transaction(function () use ($user) {
            \App\Models\BookingStatusLog::where('changed_by', $user->id)->delete();
            if ($user->serviceProvider) {
                $user->serviceProvider->delete();
            }
            $user->delete();
        });

        return back()->with('success', 'User account deleted successfully.');
    }

    /**
     * Update service provider details (admin management)
     */
    public function updateProvider(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            return back()->with('error', 'Unauthorized access.');
        }

        $user = User::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:255',
            'experience' => 'nullable|numeric|min:0|max:50',
            'status' => 'nullable|in:pending,approved,rejected',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->filled('phone')) $user->phone = $request->phone;
        if ($request->filled('city')) $user->city = $request->city;
        $user->save();

        if ($user->serviceProvider) {
            if ($request->filled('phone')) $user->serviceProvider->phone = $request->phone;
            if ($request->filled('city')) $user->serviceProvider->city = $request->city;
            if ($request->filled('experience')) $user->serviceProvider->experience = $request->experience;
            if ($request->filled('status')) $user->serviceProvider->status = $request->status;
            if ($request->has('service_category')) {
                $cats = $request->service_category;
                if (is_string($cats)) $cats = array_map('trim', explode(',', $cats));
                $user->serviceProvider->service_category = $cats;
            }
            $user->serviceProvider->save();
        }

        return back()->with('success', 'Provider profile updated successfully.');
    }

    /**
     * Delete provider account (admin management)
     */
    public function deleteProvider($id)
    {
        if (auth()->user()->role !== 'admin') {
            return back()->with('error', 'Unauthorized access.');
        }

        $user = User::findOrFail($id);

        \DB::transaction(function () use ($user) {
            \App\Models\BookingStatusLog::where('changed_by', $user->id)->delete();
            if ($user->serviceProvider) {
                $user->serviceProvider->delete();
            }
            $user->delete();
        });

        return back()->with('success', 'Provider account deleted successfully.');
    }

    /**
     * Approve or Decline a Provider
     */
    public function updateProviderStatus(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('dashboard');
        }

        $user = User::findOrFail($id);
        $status = $request->input('status'); // 'approved', 'rejected', 'pending'

        if ($user->serviceProvider) {
            $user->serviceProvider->update(['status' => $status]);
        }

        $message = match($status) {
            'approved' => 'Service Provider approved successfully.',
            'rejected' => 'Service Provider status changed to declined/rejected.',
            'pending' => 'Service Provider status reset to pending.',
            default => 'Provider status updated.'
        };

        return back()->with('success', $message);
    }

    /**
     * Display all service requests from providers
     */
    public function serviceRequests()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('dashboard');
        }

        $serviceRequests = \App\Models\ServiceRequest::with('serviceProvider.user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.service-requests', compact('serviceRequests'));
    }

    /**
     * Approve or reject a service request
     */
    public function updateServiceRequestStatus(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_note' => 'nullable|string'
        ]);

        $serviceRequest = \App\Models\ServiceRequest::findOrFail($id);
        $serviceRequest->update([
            'status' => $request->status,
            'admin_note' => $request->admin_note
        ]);

        // If approved, update the provider's service categories based on request type
        if ($request->status === 'approved') {
            $serviceProvider = $serviceRequest->serviceProvider;
            $existing = $serviceProvider->service_category;
            if (is_string($existing)) {
                $existing = [$existing];
            }
            $existing = is_array($existing) ? $existing : [];

            if ($serviceRequest->request_type === 'add_new') {
                // Add the new category if it doesn't already exist
                if (!in_array($serviceRequest->requested_category, $existing)) {
                    $existing[] = $serviceRequest->requested_category;
                }
                $serviceProvider->update(['service_category' => array_values($existing)]);
            } elseif ($serviceRequest->request_type === 'change_existing') {
                // Replace the previous category with the new one
                $serviceProvider->update(['service_category' => [$serviceRequest->requested_category]]);
            }
        }

        return response()->json(['success' => true, 'message' => 'Service request updated successfully!']);
    }

    /**
     * Display all withdrawal requests
     */
    public function withdrawals()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('dashboard');
        }

        $withdrawals = \App\Models\Withdrawal::with('wallet.user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.withdrawals', compact('withdrawals'));
    }

    /**
     * Display all contact messages
     */
    public function contacts()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('dashboard');
        }

        $contacts = \App\Models\Contact::orderBy('created_at', 'desc')->get()->map(function ($contact) {
            return [
                'id' => $contact->id,
                'name' => $contact->name,
                'email' => $contact->email,
                'message' => $contact->message,
                'is_read' => (bool)$contact->is_read,
                'created_at' => $contact->created_at->diffForHumans(),
            ];
        });

        return view('admin.contacts', ['contacts' => $contacts]);
    }

    /**
     * Mark single contact message as read
     */
    public function markContactAsRead(\App\Models\Contact $contact)
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        $contact->update(['is_read' => true]);

        $unreadCount = \App\Models\Contact::where('is_read', false)->count();

        return response()->json([
            'success' => true,
            'message' => 'Message marked as read.',
            'unread_count' => $unreadCount,
        ]);
    }

    /**
     * Mark all contact messages as read
     */
    public function markAllContactsAsRead()
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        }

        \App\Models\Contact::where('is_read', false)->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'message' => 'All contact messages marked as read.',
            'unread_count' => 0,
        ]);
    }

    /**
     * Display a list of all reviews.
     */
    public function reviews()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('dashboard');
        }

        $reviews = \App\Models\Review::with(['customer', 'provider.user'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.reviews', compact('reviews'));
    }

    /**
     * Display admin settings page.
     */
    public function settings()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('dashboard');
        }

        return view('admin.settings');
    }

    /**
     * Display admin notifications page.
     */
    public function notifications()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('dashboard');
        }

        $notifications = auth()->user()->notifications()->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.notifications', compact('notifications'));
    }
}
