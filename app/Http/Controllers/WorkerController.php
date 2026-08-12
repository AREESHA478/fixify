<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ServiceArea;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class WorkerController extends Controller
{
    /**
     * Display the list of approved service providers
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'service_provider')
            ->whereHas('serviceProvider', function ($q) {
                $q->where('status', 'approved');
            });

        // Filter by Category or Service
        $category = $request->input('category') ?: $request->input('service');
        if (!empty($category)) {
            $query->whereHas('serviceProvider', function($q) use ($category) {
                $q->whereJsonContains('service_category', $category)
                  ->orWhere('service_category', 'like', "%{$category}%");
            });
        }

        // Filter by Area / Location (checking User, ServiceProvider, and ServiceAreas)
        if ($request->filled('area')) {
            $areaTerm = trim($request->area);
            // Extract core words if comma separated e.g. "FB Area Block 10, Karachi" -> "FB Area Block 10" or "FB Area"
            $parts = explode(',', $areaTerm);
            $primaryArea = trim($parts[0]);

            $query->where(function($q) use ($areaTerm, $primaryArea) {
                $q->where('area', 'like', "%{$primaryArea}%")
                  ->orWhere('city', 'like', "%{$primaryArea}%")
                  ->orWhere('address', 'like', "%{$primaryArea}%")
                  ->orWhereHas('serviceProvider', function($sq) use ($areaTerm, $primaryArea) {
                      $sq->where('area', 'like', "%{$primaryArea}%")
                        ->orWhere('city', 'like', "%{$primaryArea}%")
                        ->orWhere('complete_address', 'like', "%{$primaryArea}%")
                        ->orWhereHas('serviceAreas', function($saq) use ($primaryArea) {
                            $saq->where('area_name', 'like', "%{$primaryArea}%");
                        });
                  });
            });
        }

        // Search by Name, Category, City, or Area
        if ($request->filled('search')) {
            $term = trim($request->search);
            $query->where(function($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('area', 'like', "%{$term}%")
                  ->orWhere('city', 'like', "%{$term}%")
                  ->orWhereHas('serviceProvider', function($sq) use ($term) {
                      $sq->whereJsonContains('service_category', $term)
                        ->orWhere('service_category', 'like', "%{$term}%")
                        ->orWhere('bio', 'like', "%{$term}%")
                        ->orWhere('city', 'like', "%{$term}%")
                        ->orWhere('area', 'like', "%{$term}%")
                        ->orWhereHas('serviceAreas', function($saq) use ($term) {
                            $saq->where('area_name', 'like', "%{$term}%");
                        });
                  });
            });
        }

        $userLat = $request->input('lat');
        $userLng = $request->input('lng');

        $workers = $query->with([
                'serviceProvider.serviceAreas',
                'serviceProvider.reviews',
                'serviceProvider.services'
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        // If user live GPS coordinates are available, calculate Haversine distance and sort nearest first
        if ($userLat && $userLng && is_numeric($userLat) && is_numeric($userLng)) {
            $workers->each(function($worker) use ($userLat, $userLng) {
                $sp = $worker->serviceProvider;
                if ($sp && $sp->latitude && $sp->longitude) {
                    $earthRadius = 6371; // km
                    $dLat = deg2rad($sp->latitude - $userLat);
                    $dLon = deg2rad($sp->longitude - $userLng);
                    $a = sin($dLat / 2) * sin($dLat / 2) +
                         cos(deg2rad($userLat)) * cos(deg2rad($sp->latitude)) *
                         sin($dLon / 2) * sin($dLon / 2);
                    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
                    $worker->distance_km = round($earthRadius * $c, 1);
                } else {
                    $worker->distance_km = null;
                }
            });

            // Sort workers: those with distance first (sorted by distance asc), then others
            $workers = $workers->sortBy(function($worker) {
                return $worker->distance_km !== null ? $worker->distance_km : 999999;
            })->values();
        }

        return view('workers', compact('workers'));
    }

    /**
     * Display a specific worker profile
     */
    public function show($id)
    {
        $worker = User::where('id', $id)
            ->where('role', 'service_provider')
            ->whereHas('serviceProvider', function ($query) {
                $query->where('status', 'approved');
            })
            ->with(['serviceProvider.services', 'serviceProvider.serviceAreas', 'serviceProvider.reviews.customer', 'serviceProvider.bookings']) // Eager load reviews and bookings
            ->firstOrFail();

        return view('worker-detail', compact('worker'));
    }

    /**
     * Display the service area management page for the authenticated service provider.
     */
    public function manageServiceAreas()
    {
        if (Auth::user()->role !== 'service_provider') {
            return redirect()->route('provider.dashboard')->with('error', 'Unauthorized access.');
        }

        $serviceProvider = Auth::user()->serviceProvider;
        $serviceAreas = $serviceProvider->serviceAreas;

        return view('provider.service_areas', compact('serviceAreas'));
    }

    /**
     * Store a new service area for the authenticated service provider.
     */
    public function storeServiceArea(Request $request)
    {
        if (Auth::user()->role !== 'service_provider') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $request->validate([
                'area_name' => 'required|string|max:255',
                'service_radius' => 'nullable|integer|min:0',
                'travel_notes' => 'nullable|string|max:1000',
            ]);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }

        $serviceProvider = Auth::user()->serviceProvider;

        $serviceArea = $serviceProvider->serviceAreas()->create([
            'area_name' => $request->area_name,
            'service_radius' => $request->service_radius,
            'travel_notes' => $request->travel_notes,
        ]);

        return response()->json(['message' => 'Service area added successfully.', 'serviceArea' => $serviceArea], 201);
    }

    /**
     * Update an existing service area for the authenticated service provider.
     */
    public function updateServiceArea(Request $request, ServiceArea $serviceArea)
    {
        if (Auth::user()->role !== 'service_provider' || $serviceArea->service_provider_id !== Auth::user()->serviceProvider->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        try {
            $request->validate([
                'area_name' => 'required|string|max:255',
                'service_radius' => 'nullable|integer|min:0',
                'travel_notes' => 'nullable|string|max:1000',
            ]);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }

        $serviceArea->update([
            'area_name' => $request->area_name,
            'service_radius' => $request->service_radius,
            'travel_notes' => $request->travel_notes,
        ]);

        return response()->json(['message' => 'Service area updated successfully.', 'serviceArea' => $serviceArea], 200);
    }

    /**
     * Delete a service area for the authenticated service provider.
     */
    public function destroyServiceArea(ServiceArea $serviceArea)
    {
        if (Auth::user()->role !== 'service_provider' || $serviceArea->service_provider_id !== Auth::user()->serviceProvider->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $serviceArea->delete();

        return response()->json(['message' => 'Service area deleted successfully.'], 200);
    }

    /**
     * Update the availability settings for the authenticated service provider.
     */
    public function updateAvailability(Request $request)
    {
        if (Auth::user()->role !== 'service_provider') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $serviceProvider = Auth::user()->serviceProvider;
        if (!$serviceProvider) {
            $serviceProvider = \App\Models\ServiceProvider::firstOrCreate(
                ['user_id' => Auth::id()],
                [
                    'phone' => Auth::user()->phone ?? '',
                    'city' => Auth::user()->city ?? 'Karachi',
                    'area' => Auth::user()->area ?? '',
                    'status' => 'approved',
                    'is_online' => true,
                ]
            );
        }

        try {
            $validated = $request->validate([
                'availability_status' => 'nullable|string|in:available,busy,offline', 
                'vacation_mode' => 'nullable|boolean', 
                'working_hours' => 'nullable|array',
                'working_hours.*.start' => 'nullable|string',
                'working_hours.*.end' => 'nullable|string',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Validation failed.'], 422);
        }

        $availabilityStatus = $request->input('availability_status', $serviceProvider->availability['status'] ?? 'available');
        $onVacation = $request->boolean('vacation_mode');
        $workingHours = $request->input('working_hours', $serviceProvider->availability['working_hours'] ?? []);

        // Determine is_online based on availability status
        $isOnline = !$onVacation && $availabilityStatus === 'available';
        $serviceProvider->is_online = $isOnline;

        // Prepare availability data
        $availabilityData = [
            'status' => $onVacation ? 'vacation' : $availabilityStatus,
            'available_days' => [], 
            'working_hours' => $workingHours,
        ];

        // Populate available_days based on working_hours
        if (is_array($workingHours)) {
            foreach ($workingHours as $day => $hours) {
                if (isset($hours['start']) && $hours['start'] !== 'day_off') {
                    $availabilityData['available_days'][] = $day;
                }
            }
        }

        $serviceProvider->availability = $availabilityData;
        $serviceProvider->save();

        return response()->json(['message' => 'Availability updated successfully.'], 200);
    }

    /**
     * Submit a service change or add request
     */
    public function submitServiceRequest(Request $request)
    {
        if (Auth::user()->role !== 'service_provider') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $serviceProvider = Auth::user()->serviceProvider;

        try {
            $validated = $request->validate([
                'requested_category' => 'required|string',
                'request_type' => 'required|in:add_new,change_existing',
                'reason' => 'required|string',
                'notes' => 'nullable|string'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Validation failed.'], 422);
        }

        // Get the current categories as an array
        $currentCats = $serviceProvider->service_category;
        if (is_string($currentCats)) {
            $currentCats = [$currentCats];
        }
        $currentCats = is_array($currentCats) ? $currentCats : [];

        $serviceRequest = $serviceProvider->serviceRequests()->create([
            'current_category' => !empty($currentCats) ? implode(', ', $currentCats) : 'Not Set',
            'requested_category' => $validated['requested_category'],
            'request_type' => $validated['request_type'],
            'reason' => $validated['reason'],
            'notes' => $validated['notes'] ?? null
        ]);

        return response()->json(['success' => true, 'message' => 'Service request submitted successfully!', 'serviceRequest' => $serviceRequest], 201);
    }

    /**
     * Bulk update service areas for authenticated provider
     */
    public function bulkUpdateServiceAreas(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'service_provider') {
            return response()->json(['success' => false, 'message' => 'Unauthorized access.'], 403);
        }

        $request->validate([
            'areas' => 'nullable|array',
            'areas.*' => 'string|max:255'
        ]);

        $serviceProvider = Auth::user()->serviceProvider;
        if (!$serviceProvider) {
            return response()->json(['success' => false, 'message' => 'Service provider profile not found.'], 404);
        }

        $rawAreas = $request->input('areas', []);
        $areas = array_values(array_unique(array_filter(array_map('trim', $rawAreas))));

        // Delete existing service areas for this provider
        $serviceProvider->serviceAreas()->delete();

        // Re-create new service areas
        foreach ($areas as $areaName) {
            $serviceProvider->serviceAreas()->create([
                'area_name' => $areaName,
            ]);
        }

        // Update provider and user main area fields to keep in sync
        $areaString = implode(', ', $areas);
        $serviceProvider->area = $areaString;
        $serviceProvider->save();

        $user = Auth::user();
        $user->area = $areaString;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Service areas updated successfully.',
            'areas' => $areas
        ]);
    }

    /**
     * Fetch nearby workers matching category and location/service areas for Near Me map
     */
    /**
     * Fetch nearby workers matching category and location/service areas for Near Me map
     */
    public function nearMeWorkers(Request $request)
    {
        $category = $request->input('category');
        $areaTerm = trim($request->input('area', ''));
        $userLat = $request->input('lat');
        $userLng = $request->input('lng');

        // Master dictionary of known area center coordinates in Karachi
        $knownAreas = [
            'fb area' => ['lat' => 24.9312, 'lng' => 67.0601],
            'federal b area' => ['lat' => 24.9312, 'lng' => 67.0601],
            'gulberg' => ['lat' => 24.9221, 'lng' => 67.0694],
            'dha' => ['lat' => 24.8138, 'lng' => 67.0458],
            'defence' => ['lat' => 24.8138, 'lng' => 67.0458],
            'clifton' => ['lat' => 24.8138, 'lng' => 67.0300],
            'johar' => ['lat' => 24.9180, 'lng' => 67.1160],
            'gulistan-e-johar' => ['lat' => 24.9180, 'lng' => 67.1160],
            'gulshan' => ['lat' => 24.9204, 'lng' => 67.0944],
            'gulshan-e-iqbal' => ['lat' => 24.9204, 'lng' => 67.0944],
            'saddar' => ['lat' => 24.8569, 'lng' => 67.0146],
            'nazimabad' => ['lat' => 24.9100, 'lng' => 67.0300],
            'north nazimabad' => ['lat' => 24.9350, 'lng' => 67.0380],
            'pechs' => ['lat' => 24.8719, 'lng' => 67.0598],
            'tariq road' => ['lat' => 24.8719, 'lng' => 67.0598],
            'malir' => ['lat' => 24.8968, 'lng' => 67.1990],
            'korangi' => ['lat' => 24.8290, 'lng' => 67.1350],
            'scheme 33' => ['lat' => 24.9600, 'lng' => 67.1200],
            'north karachi' => ['lat' => 24.9750, 'lng' => 67.0600],
            'liaquatabad' => ['lat' => 24.9050, 'lng' => 67.0450],
            'surjani' => ['lat' => 24.9900, 'lng' => 67.0600],
        ];

        // 1. Determine Search Center Coordinates
        $centerLat = null;
        $centerLng = null;

        if (is_numeric($userLat) && $userLat != 0 && is_numeric($userLng) && $userLng != 0) {
            $centerLat = (float)$userLat;
            $centerLng = (float)$userLng;
        } elseif (!empty($areaTerm)) {
            $lowerArea = strtolower($areaTerm);
            foreach ($knownAreas as $key => $coords) {
                if (str_contains($lowerArea, $key) || str_contains($key, $lowerArea)) {
                    $centerLat = $coords['lat'];
                    $centerLng = $coords['lng'];
                    break;
                }
            }
        }

        // Fallback to Karachi Center if coordinates still unknown
        if (!$centerLat || !$centerLng) {
            $centerLat = 24.8607;
            $centerLng = 67.0011;
        }

        // 2. Fetch ALL approved service providers (filtered by category if specified)
        $query = User::where('role', 'service_provider')
            ->whereHas('serviceProvider', function ($q) {
                $q->where('status', 'approved');
            });

        // Filter by Category if provided
        if (!empty($category)) {
            $query->whereHas('serviceProvider', function($q) use ($category) {
                $q->whereJsonContains('service_category', $category)
                  ->orWhere('service_category', 'like', "%{$category}%");
            });
        }

        $workers = $query->with(['serviceProvider.serviceAreas'])->get();

        $results = [];
        foreach ($workers as $index => $worker) {
            $sp = $worker->serviceProvider;
            if (!$sp) continue;

            // Check if worker explicitly services or belongs to searched area
            $isExactAreaMatch = false;
            if (!empty($areaTerm)) {
                $lowerAreaTerm = strtolower($areaTerm);
                $parts = explode(',', $lowerAreaTerm);
                $primaryArea = trim($parts[0]);

                if ($sp->serviceAreas && $sp->serviceAreas->count() > 0) {
                    foreach ($sp->serviceAreas as $sa) {
                        if (str_contains(strtolower($sa->area_name), $primaryArea) || str_contains($primaryArea, strtolower($sa->area_name))) {
                            $isExactAreaMatch = true;
                            break;
                        }
                    }
                }
                if (!$isExactAreaMatch) {
                    $providerAreaStr = strtolower(($sp->area ?? '') . ' ' . ($sp->city ?? '') . ' ' . ($sp->complete_address ?? ''));
                    if (str_contains($providerAreaStr, $primaryArea)) {
                        $isExactAreaMatch = true;
                    }
                }
            }

            // Determine Provider Coordinates
            $pLat = $sp->latitude;
            $pLng = $sp->longitude;

            if (!$pLat || !$pLng || !is_numeric($pLat) || !is_numeric($pLng)) {
                // Try matching provider's area to known areas
                $providerAreaStr = strtolower(($sp->area ?? '') . ' ' . ($sp->city ?? ''));
                $matchedCoords = null;
                foreach ($knownAreas as $key => $coords) {
                    if (str_contains($providerAreaStr, $key)) {
                        $matchedCoords = $coords;
                        break;
                    }
                }

                if ($matchedCoords) {
                    // Small offset to prevent exact overlapping markers
                    $offsetLat = (($index % 5) - 2) * 0.003;
                    $offsetLng = ((floor($index / 5) % 5) - 2) * 0.003;
                    $pLat = $matchedCoords['lat'] + $offsetLat;
                    $pLng = $matchedCoords['lng'] + $offsetLng;
                } elseif ($isExactAreaMatch) {
                    // Exact area match gets a very close position to center
                    $angle = ($index * 137.5) * (M_PI / 180);
                    $radiusKm = 0.5 + (($index % 4) * 0.4);
                    $dLat = ($radiusKm / 111);
                    $dLng = ($radiusKm / (111 * cos(deg2rad($centerLat))));
                    $pLat = $centerLat + ($dLat * cos($angle));
                    $pLng = $centerLng + ($dLng * sin($angle));
                } else {
                    // Nearby provider in another area -> realistic distance offset (2.5 km to 12 km)
                    $angle = ($index * 137.5) * (M_PI / 180);
                    $radiusKm = 2.5 + (($index % 6) * 1.8);
                    $dLat = ($radiusKm / 111);
                    $dLng = ($radiusKm / (111 * cos(deg2rad($centerLat))));
                    $pLat = $centerLat + ($dLat * cos($angle));
                    $pLng = $centerLng + ($dLng * sin($angle));
                }
            }

            // Haversine Distance calculation
            $earthRadius = 6371; // km
            $dLatRad = deg2rad($pLat - $centerLat);
            $dLonRad = deg2rad($pLng - $centerLng);
            $a = sin($dLatRad / 2) * sin($dLatRad / 2) +
                 cos(deg2rad($centerLat)) * cos(deg2rad($pLat)) *
                 sin($dLonRad / 2) * sin($dLonRad / 2);
            $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
            $distKm = round($earthRadius * $c, 1);

            // Travel Time Category
            if ($distKm <= 2.5) {
                $travelTime = '5 min away';
            } elseif ($distKm <= 6.0) {
                $travelTime = '10 min away';
            } elseif ($distKm <= 10.0) {
                $travelTime = '15 min away';
            } elseif ($distKm <= 20.0) {
                $travelTime = '30 min away';
            } else {
                $travelTime = '1 hour away';
            }

            // Profile Picture
            $avatar = $worker->profile_image 
                ? asset($worker->profile_image) 
                : "https://ui-avatars.com/api/?name=" . urlencode($worker->name) . "&background=D4AF37&color=fff";

            $results[] = [
                'id' => $worker->id,
                'name' => $worker->name,
                'avatar' => $avatar,
                'category' => is_array($sp->service_category) ? implode(', ', $sp->service_category) : ($sp->service_category ?? 'Expert'),
                'latitude' => (float)$pLat,
                'longitude' => (float)$pLng,
                'distance_km' => $distKm,
                'is_exact_area' => $isExactAreaMatch,
                'travel_time' => $travelTime,
                'profile_url' => route('worker.detail', $worker->id),
            ];
        }

        // Sort results: exact area matches first, then sorted by distance ascending (nearest first)
        usort($results, function ($a, $b) {
            if ($a['is_exact_area'] !== $b['is_exact_area']) {
                return $a['is_exact_area'] ? -1 : 1;
            }
            return $a['distance_km'] <=> $b['distance_km'];
        });

        return response()->json([
            'success' => true,
            'workers' => array_values($results),
            'center' => ['lat' => $centerLat, 'lng' => $centerLng]
        ]);
    }
}
