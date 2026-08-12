@extends('layouts.main')

@section('content')
    <!-- Page Header -->
    <div class="pt-28 pb-10 bg-[#FAF9F6] relative overflow-hidden">
        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
            <div class="w-72 h-72 md:w-96 md:h-96 bg-gradient-to-br from-[#D4AF37]/10 via-transparent to-indigo-500/5 rounded-full blur-3xl"></div>
        </div>
        <div class="container mx-auto px-4 text-center relative z-10">
            <!-- Breadcrumb -->
            <div class="flex items-center justify-center gap-2 mb-10 text-xs md:text-sm font-semibold tracking-wider" data-aos="fade-down">
                <a href="{{ route('home') }}" class="text-gray-400 hover:text-[#D4AF37] transition-colors flex items-center gap-1.5">
                    <i class="fa-solid fa-house"></i> HOME
                </a>
                <i class="fa-solid fa-chevron-right text-[#D4AF37]/50 text-[10px]"></i>
                <span class="text-[#D4AF37] uppercase">WORKERS</span>
            </div>

            <p class="text-[#D4AF37] text-xs md:text-sm font-bold tracking-[0.3em] uppercase mb-4" data-aos="fade-down">120+ Verified Pros</p>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-[#111111] tracking-tight mb-5 leading-tight" style="font-family: 'Poppins', sans-serif;" data-aos="fade-down" data-aos-delay="100">
                Meet Our Expert <span class="gradient-text">Workers</span>
            </h1>
            <p class="text-base md:text-lg text-gray-600 font-medium max-w-2xl mx-auto leading-relaxed mb-8" data-aos="fade-up" data-aos-delay="200">
                Find trusted and experienced professionals near you for all your home repair and maintenance needs.
            </p>

            <!-- Quick Stats -->
            <div class="flex flex-wrap items-center justify-center gap-4 md:gap-10" data-aos="fade-up" data-aos-delay="250">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-white flex items-center justify-center shadow-sm border border-gray-100">
                        <i class="fa-solid fa-layer-group text-[#D4AF37] text-xs"></i>
                    </div>
                    <div class="text-left">
                        <p class="text-sm font-bold text-gray-900 leading-tight">8+</p>
                        <p class="text-[10px] font-semibold text-gray-500 uppercase tracking-wider">Categories</p>
                    </div>
                </div>
                <div class="w-px h-8 bg-gray-200 hidden md:block"></div>
                <div class="flex -space-x-2 items-center gap-1">
                    <div class="w-8 h-8 rounded-full bg-[#D4AF37] border-2 border-white flex items-center justify-center shadow-sm">
                        <i class="fa-solid fa-user text-white text-[10px]"></i>
                    </div>
                    <div class="w-8 h-8 rounded-full bg-gray-700 border-2 border-white flex items-center justify-center shadow-sm">
                        <i class="fa-solid fa-user text-white text-[10px]"></i>
                    </div>
                    <div class="w-8 h-8 rounded-full bg-gray-500 border-2 border-white flex items-center justify-center shadow-sm">
                        <span class="text-[9px] font-black text-white">+98</span>
                    </div>
                    <div class="ml-2 text-left">
                        <p class="text-sm font-bold text-gray-900 leading-tight">10k+</p>
                        <p class="text-[10px] font-semibold text-gray-500 uppercase tracking-wider">Jobs Done</p>
                    </div>
                </div>
                <div class="w-px h-8 bg-gray-200 hidden md:block"></div>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-white flex items-center justify-center shadow-sm border border-gray-100">
                        <i class="fa-solid fa-star text-[#D4AF37] text-xs"></i>
                    </div>
                    <div class="text-left">
                        <p class="text-sm font-bold text-gray-900 leading-tight">4.9/5</p>
                        <p class="text-[10px] font-semibold text-gray-500 uppercase tracking-wider">Top Rated</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Workers Discovery Section -->
    <section id="workers" class="pt-4 pb-24" style="background-color: #fcfcfc;">
        <div class="container mx-auto px-4">
            
            <!-- Premium Discovery Panel -->
            <div class="discovery-panel" data-aos="fade-up">
                <form action="{{ route('workers') }}" method="GET">
                    <!-- Category Orbit (Iconic) -->
                    <div class="category-orbit">
                        <a href="{{ route('workers', ['search' => request('search')]) }}" 
                           class="category-item {{ !request('category') ? 'active' : '' }}">
                            <div class="category-icon-box">
                                <i class="fa-solid fa-border-all"></i>
                            </div>
                            <span class="category-label">All</span>
                        </a>

                        @php
                            $categories = [
                'Electrician' => 'fa-plug-circle-bolt',
                'Plumber' => 'fa-faucet-drip',
                'Carpenter' => 'fa-hammer',
                'Painter' => 'fa-palette',
                'AC Technician' => 'fa-snowflake',
                'Home Cleaning' => 'fa-broom',
                'Washing Machine Repair' => 'fa-screwdriver-wrench',
                'Movers & Packers' => 'fa-truck'
            ];
                        @endphp

                        @foreach($categories as $cat => $icon)
                            <a href="{{ route('workers', ['category' => $cat, 'search' => request('search')]) }}" 
                               class="category-item {{ request('category') == $cat ? 'active' : '' }}">
                                <div class="category-icon-box">
                                    <i class="fa-solid {{ $icon }}"></i>
                                </div>
                                <span class="category-label">{{ $cat }}</span>
                            </a>
                        @endforeach
                    </div>
                    
                    <!-- Luxury Search Bar -->
                    <div class="lux-search-bar">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        @if(request('area'))
                            <input type="hidden" name="area" value="{{ request('area') }}">
                        @endif
                        @if(request('lat'))
                            <input type="hidden" name="lat" value="{{ request('lat') }}">
                        @endif
                        @if(request('lng'))
                            <input type="hidden" name="lng" value="{{ request('lng') }}">
                        @endif
                        <i class="fa-solid fa-magnifying-glass lux-search-icon"></i>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               class="lux-input"
                               placeholder="Search name, area, or skill...">
                        <button type="submit" class="lux-btn">Search</button>
                    </div>
                </form>
            </div>
            
            <!-- Active Filters Display -->
            @if(request('area') || request('category') || request('search'))
                <div class="flex flex-wrap items-center justify-between gap-3 mb-6 bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-bold text-gray-400 uppercase">Active Filters:</span>
                        @if(request('area'))
                            <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-800 text-xs font-bold px-3 py-1.5 rounded-full border border-amber-200">
                                <i class="fa-solid fa-location-dot text-amber-600"></i> {{ request('area') }}
                            </span>
                        @endif
                        @if(request('category'))
                            <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-800 text-xs font-bold px-3 py-1.5 rounded-full border border-amber-200">
                                <i class="fa-solid fa-wrench text-amber-600"></i> {{ request('category') }}
                            </span>
                        @endif
                        @if(request('search'))
                            <span class="inline-flex items-center gap-1 bg-gray-100 text-gray-800 text-xs font-bold px-3 py-1.5 rounded-full">
                                <i class="fa-solid fa-magnifying-glass"></i> "{{ request('search') }}"
                            </span>
                        @endif
                    </div>
                    <a href="{{ route('workers') }}" class="text-xs font-bold text-red-600 hover:text-red-800 hover:underline flex items-center gap-1" style="text-decoration: none;">
                        <i class="fa-solid fa-rotate-left"></i> Clear All Filters
                    </a>
                </div>
            @endif

            <div class="mini-card-grid">
                @forelse($workers as $worker)
                    <div class="mini-worker-card" data-aos="zoom-in">
                        <!-- Top Badges Row -->
                        <div class="card-badges-row justify-end">
                            @php
                                $isVerified = $worker->serviceProvider->status === 'approved'
                                    || ($worker->email_verified_at !== null
                                        && optional($worker->serviceProvider)->status !== 'pending');
                            @endphp
                            @if($isVerified)
                                <span class="badge-verified"><i class="fa-solid fa-circle-check"></i> Verified</span>
                            @endif
                        </div>

                        <!-- Center Avatar -->
                        <div class="mini-avatar-wrapper">
                            @if($worker->profile_image)
                                <img src="{{ asset($worker->profile_image) }}" alt="{{ $worker->name }}" class="mini-avatar">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($worker->name) }}&background=e2e8f0&color=d97706&size=200" alt="{{ $worker->name }}" class="mini-avatar">
                            @endif
                        </div>

                        <!-- Info -->
                        <h3 class="worker-card-name">{{ $worker->name }}</h3>
                        <span class="worker-card-category">{{ is_array($worker->serviceProvider->service_category) ? implode(', ', $worker->serviceProvider->service_category) : ($worker->serviceProvider->service_category ?? 'Expert') }}</span>

                        <!-- Rating & Reviews — REAL DATA (not dummy) -->
                        @php
                            $reviews = $worker->serviceProvider ? $worker->serviceProvider->reviews : collect();
                            $reviewCount = $reviews ? $reviews->count() : 0;
                            if ($reviewCount > 0) {
                                $sum = 0; $counted = 0;
                                foreach ($reviews as $r) {
                                    if (!empty($r->rating) && is_numeric($r->rating)) {
                                        $sum += (float)$r->rating; $counted++;
                                    }
                                }
                                $avgRating = $counted > 0 ? round($sum / $counted, 1) : 0;
                            } else {
                                $avgRating = 0;
                            }
                            // Use avg_rating column as fallback if reviews were not rated
                            if ($avgRating === 0 && $worker->serviceProvider && !empty($worker->serviceProvider->avg_rating)) {
                                $avgRating = round((float)$worker->serviceProvider->avg_rating, 1);
                            }
                            $displayRating = $avgRating > 0 ? number_format($avgRating, 1) : 'New';
                            $halfStar = $avgRating > 0 && (abs(round($avgRating) - $avgRating) >= 0.25 && abs(round($avgRating) - $avgRating) <= 0.75);
                            $fullStars = $avgRating > 0 ? floor($avgRating) : 0;
                            $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                        @endphp
                        <div class="worker-card-rating">
                            @if($avgRating > 0)
                                @for($i=0;$i<$fullStars;$i++)
                                    <i class="fa-solid fa-star text-amber-400"></i>
                                @endfor
                                @if($halfStar)
                                    <i class="fa-solid fa-star-half-stroke text-amber-400"></i>
                                @endif
                                @for($i=0;$i<$emptyStars;$i++)
                                    <i class="fa-regular fa-star text-gray-300"></i>
                                @endfor
                                <strong>{{ $displayRating }}</strong>
                                <span class="reviews-count">({{ $reviewCount }} Review{{ $reviewCount !== 1 ? 's' : '' }})</span>
                            @else
                                <i class="fa-regular fa-star text-gray-300"></i>
                                <strong>{{ $displayRating }}</strong>
                                <span class="reviews-count">(No reviews yet)</span>
                            @endif
                        </div>

                        <!-- Location & Distance -->
                        <div class="worker-card-location">
                            <i class="fa-solid fa-location-dot"></i>
                            @if(isset($worker->distance_km) && $worker->distance_km !== null)
                                {{ $worker->serviceProvider->area ?? $worker->area ?? 'Lahore' }} • {{ max(5, round($worker->distance_km * 3 + 5)) }} min away
                            @else
                                {{ $worker->serviceProvider->area ?? $worker->area ?? 'Lahore' }} • 15 min away
                            @endif
                        </div>

                        <!-- Skill Tags — REAL Services from provider (no dummy) -->
                        <div class="worker-card-skills">
                            @php
                                $realServices = $worker->serviceProvider && $worker->serviceProvider->services
                                    ? $worker->serviceProvider->services->pluck('title')->filter()->toArray()
                                    : [];
                                $rawCats = $worker->serviceProvider->service_category ?? [];
                                $catsArr = is_array($rawCats) ? $rawCats : (is_string($rawCats) ? explode(',', $rawCats) : []);
                                $merged = array_values(array_unique(array_filter(array_merge($realServices, array_map('trim', $catsArr)))));
                                $displaySkills = array_slice($merged, 0, 3);
                            @endphp
                            @if(!empty($displaySkills))
                                @foreach($displaySkills as $skill)
                                    <span class="skill-tag">{{ trim($skill) }}</span>
                                @endforeach
                            @else
                                <span class="skill-tag">General Service</span>
                            @endif
                        </div>

                        <!-- View Profile Button -->
                        <a href="{{ route('worker.detail', $worker->id) }}" class="worker-card-btn">
                            <i class="fa-solid fa-eye"></i> View Profile
                        </a>
                    </div>
                @empty
                    <div style="grid-column: 1 / -1; text-align: center; padding: 100px 0;">
                        <i class="fa-solid fa-users-slash" style="font-size: 4rem; color: #ddd; margin-bottom: 20px;"></i>
                        <h3>No Verified Workers Found</h3>
                        <p style="color: #888; margin-bottom: 15px;">Try searching for a different category or broader area.</p>
                        <a href="{{ route('workers') }}" class="gradient-bg text-black font-bold px-6 py-3 rounded-full shadow-md" style="text-decoration: none;">View All Workers</a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection