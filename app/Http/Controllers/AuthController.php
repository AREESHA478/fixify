<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    /**
     * Handle a registration request for the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', 'in:customer,service_provider'],
            'profile_picture' => ['required_if:role,service_provider', 'nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
            // Provider fields
            'phone' => ['required', 'string', 'regex:/^03\d{9}$/'],
            'city' => ['required', 'string', 'max:100'],
            'area' => ['required', 'string', 'max:100'],
            'service_category' => ['required_if:role,service_provider', 'array', 'min:1'],
            'service_category.*' => ['string'],
            'experience' => ['required_if:role,service_provider', 'string'],
            'price_range' => ['nullable', 'string'],
            'service_description' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'address' => ['nullable', 'string'],
        ], [
            'phone.regex' => 'Phone number must be in the format 03XXXXXXXXX (11 digits).',
            'email.unique' => 'This email is already registered with us.',
            'profile_picture.required_if' => 'Please upload a profile picture.',
            'profile_picture.max' => 'The profile picture must not be greater than 5120 kilobytes (5MB).',
            'service_category.required_if' => 'Please select at least one service category.',
        ]);

        $profileImagePath = null;
        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $filename = time() . '_profile_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/profile_images'), $filename);
            $profileImagePath = 'uploads/profile_images/' . $filename;
        }

        $user = \DB::transaction(function () use ($request, $profileImagePath) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'profile_image' => $profileImagePath,
                'phone' => $request->phone,
                'city' => $request->city,
                'area' => $request->area,
                'address' => $request->address,
            ]);

            if ($user->role === 'service_provider') {
                $user->serviceProvider()->create([
                    'phone' => $request->phone,
                    'bio' => $request->service_description,
                    'city' => $request->city,
                    'area' => $request->area,
                    'service_category' => array_values($request->service_category ?? []),
                    'experience' => $request->experience,
                    'price_range' => $request->price_range,
                    'profile_picture' => $profileImagePath,
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude,
                    'complete_address' => $request->address,
                    'status' => 'pending',
                ]);
            }

            return $user;
        });

        if ($user->role === 'service_provider') {
            Auth::logout();
            return redirect()->route('login')->with('success', 'Registration successful! Your application is now pending admin approval. Please wait for verification.');
        }

        Auth::login($user);

        // Redirect based on role
        return match($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'customer' => redirect()->route('user.dashboard'),
            default => redirect()->route('home'),
        };
    }

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Admin Login Bypass (Default Credentials)
        if ($request->email === 'admin@gmail.com' && $request->password === 'admin@4321') {
            $user = User::firstOrCreate(
                ['email' => 'admin@gmail.com'],
                [
                    'name' => 'Admin',
                    'password' => Hash::make('admin@4321'),
                    'role' => 'admin'
                ]
            );
            Auth::login($user);
            return redirect()->route('admin.dashboard');
        }

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // 1. Check Service Provider Status (Approval Check)
            if ($user->role === 'service_provider') {
                $status = $user->serviceProvider->status ?? 'pending';

                if ($status === 'pending') {
                    Auth::logout();
                    return back()->with('error', 'Your application is currently being verified by the admin. Please wait for approval.');
                }

                if ($status === 'rejected') {
                    Auth::logout();
                    return back()->with('error', 'Your service provider application has been declined by the administrator.');
                }

                if ($status === 'suspended') {
                    Auth::logout();
                    return back()->with('error', 'Your account has been suspended. Please contact support.');
                }
            }

            $request->session()->regenerate();

            // 2. Custom Redirect Check
            if ($request->filled('redirect')) {
                return redirect($request->redirect);
            }

            // 2. Redirect based on role
            return match($user->role) {
                'service_provider' => redirect()->intended(route('provider.dashboard')),
                'admin' => redirect()->intended(route('admin.dashboard')),
                'customer' => redirect()->intended(route('user.dashboard')),
                default => redirect()->intended(route('home')),
            };
        }

        return back()->with('error', 'The provided credentials do not match our records.')->onlyInput('email');
    }

    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::logout();
        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('home');
    }
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'User not authenticated.']);
            }
            return redirect()->route('login');
        }

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['required', 'string', 'regex:/^03\d{9}$/'],
            'profile_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
            'city' => ['nullable', 'string', 'max:255'],
            'area' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'experience' => ['nullable', 'numeric', 'min:0', 'max:50'],
            'price_range' => ['nullable', 'string', 'max:255'],
            'service_category' => ['nullable'],
        ];

        $request->validate($rules, [
            'phone.regex' => 'Phone number must be in the format 03XXXXXXXXX (11 digits).',
            'profile_image.max' => 'Profile image size must not exceed 5MB.',
        ]);

        $profileImagePath = $user->profile_image;
        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            $filename = time() . '_profile_' . $file->getClientOriginalName();

            // Create folder if not exists
            if (!file_exists(public_path('uploads/profile_images'))) {
                mkdir(public_path('uploads/profile_images'), 0777, true);
            }

            $file->move(public_path('uploads/profile_images'), $filename);

            // Delete old profile image file if exists
            if ($user->profile_image && file_exists(public_path($user->profile_image))) {
                @unlink(public_path($user->profile_image));
            }

            $profileImagePath = 'uploads/profile_images/' . $filename;
            $user->profile_image = $profileImagePath;
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        if ($request->filled('city')) {
            $user->city = $request->city;
        }
        if ($request->filled('area')) {
            $user->area = $request->area;
        }
        if ($request->has('address')) {
            $user->address = $request->address;
        }
        $user->save();

        if ($user->role === 'service_provider') {
            $provider = $user->serviceProvider;
            if (!$provider) {
                $provider = \App\Models\ServiceProvider::create([
                    'user_id' => $user->id,
                    'phone' => $user->phone,
                    'status' => 'approved',
                ]);
            }
            $provider->phone = $request->phone;
            $provider->profile_picture = $profileImagePath;
            if ($request->filled('city')) {
                $provider->city = $request->city;
            }
            if ($request->filled('area')) {
                $provider->area = $request->area;
            }
            if ($request->filled('address')) {
                $provider->complete_address = $request->address;
            }
            if ($request->has('bio')) {
                $provider->bio = $request->bio;
            }
            if ($request->has('experience')) {
                $provider->experience = $request->experience;
            }
            if ($request->has('price_range')) {
                $provider->price_range = $request->price_range;
            }
            if ($request->has('service_category')) {
                $cats = $request->service_category;
                if (is_string($cats)) {
                    $cats = array_map('trim', explode(',', $cats));
                }
                $provider->service_category = $cats;
            }
            $provider->save();
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Profile updated successfully!']);
        }

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    public function changePassword(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not authenticated.']);
        }

        $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Verify current password
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['success' => false, 'message' => 'Current password is incorrect.']);
        }

        // Update password
        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json(['success' => true, 'message' => 'Password updated successfully!']);
    }

    public function checkUnique(Request $request)
    {
        $field = $request->field;
        $value = $request->value;

        if ($field === 'email') {
            $exists = User::where('email', $value)->exists();
            return response()->json(['exists' => $exists, 'message' => $exists ? 'This email is already registered.' : '']);
        }

        if ($field === 'cnic') {
            $exists = \App\Models\ServiceProvider::where('cnic', $value)->exists();
            return response()->json(['exists' => $exists, 'message' => $exists ? 'This CNIC is already registered.' : '']);
        }

        return response()->json(['exists' => false]);
    }

    public function savePreferences(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not authenticated.']);
        }

        $request->validate([
            'dark_theme' => 'nullable|boolean',
            'language' => 'nullable|string|in:en,ur',
        ]);

        if ($request->has('dark_theme')) {
            $user->dark_theme = $request->dark_theme;
        }
        if ($request->has('language')) {
            $user->language = $request->language;
        }
        $user->save();

        return response()->json(['success' => true, 'message' => 'Preferences saved successfully!']);
    }

    public function redirectToProvider()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleProviderCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Something went wrong with Google login.');
        }

        // Check if user already exists
        $user = User::where('provider_id', $googleUser->getId())->orWhere('email', $googleUser->getEmail())->first();

        if (!$user) {
            // Create new user
            $user = User::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'password' => Hash::make(uniqid()),
                'role' => 'customer',
                'provider' => 'google',
                'provider_id' => $googleUser->getId(),
                'profile_image' => $googleUser->getAvatar(),
            ]);
        } else {
            // Update user's provider info if not set
            if (!$user->provider_id) {
                $user->update([
                    'provider' => 'google',
                    'provider_id' => $googleUser->getId(),
                ]);
            }
        }

        Auth::login($user, true);

        return redirect()->route('user.dashboard');
    }

    /**
     * Delete the authenticated user's account permanently.
     */
    public function deleteAccount(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not authenticated.'], 401);
        }

        try {
            \DB::transaction(function() use ($user) {
                // Delete booking status logs changed by user
                \App\Models\BookingStatusLog::where('changed_by', $user->id)->delete();

                // Delete associated provider profile if exists
                if ($user->role === 'service_provider' && $user->serviceProvider) {
                    $user->serviceProvider->services()->delete();
                    $user->serviceProvider->delete();
                }

                // Delete notifications, wallet, bookings where user is customer
                $user->notifications()->delete();
                if ($user->wallet) {
                    $user->wallet->transactions()->delete();
                    $user->wallet->withdrawals()->delete();
                    $user->wallet->delete();
                }

                // Delete the user record
                $user->delete();
            });

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return response()->json([
                'success' => true,
                'message' => 'Your account has been deleted successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete account. Please try again later.'
            ], 500);
        }
    }
}