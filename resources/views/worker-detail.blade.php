@extends('layouts.main')

@section('content')
@php
    $rawPhone = $worker->serviceProvider->phone ?? '';
    $digits = preg_replace('/\D/', '', $rawPhone);
    if (strpos($digits, '0') === 0) {
        $digits = '92' . substr($digits, 1);
    } elseif (strpos($digits, '92') !== 0) {
        $digits = '92' . $digits;
    }
    $whatsappUrl = 'https://wa.me/' . $digits;
@endphp
<div class="bg-gray-50 min-h-screen pb-20">
    <!-- Global Notifications -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl relative" role="alert">
                <strong class="font-bold">Validation Error:</strong>
                <ul class="list-disc pl-5 mt-2 text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
    <!-- Hero Header -->
    <div class="relative bg-brand-dark h-auto min-h-[280px] sm:min-h-[320px] md:h-80 overflow-hidden py-6 sm:py-8 md:py-0">
        <div class="absolute inset-0 opacity-30">
            <img src="https://images.unsplash.com/photo-1581094794329-c8112a89af12?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="background" class="w-full h-full object-cover">
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-brand-dark via-transparent to-transparent"></div>
        
        <div class="max-w-7xl mx-auto px-3 sm:px-4 md:px-6 lg:px-8 h-full flex items-end pb-3 sm:pb-4 md:pb-12 relative z-10">
            <div class="flex flex-col md:flex-row items-center md:items-end gap-3 sm:gap-4 md:gap-6 w-full">
                <!-- Profile Image -->
                <div class="relative flex-shrink-0">
                    @if($worker->profile_image)
                        <img src="{{ asset($worker->profile_image) }}" alt="{{ $worker->name }}" class="w-24 h-24 sm:w-28 sm:h-28 md:w-32 md:h-32 lg:w-40 lg:h-40 rounded-2xl border-4 border-brand-yellow shadow-2xl object-cover bg-white">
                    @else
                        <div class="w-24 h-24 sm:w-28 sm:h-28 md:w-32 md:h-32 lg:w-40 lg:h-40 rounded-2xl border-4 border-brand-yellow shadow-2xl bg-gray-200 flex items-center justify-center text-gray-500">
                            <i class="fas fa-user text-3xl sm:text-4xl md:text-6xl"></i>
                        </div>
                    @endif
                    @if($worker->serviceProvider->is_online ?? false)
                        <span class="absolute bottom-2 right-2 w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6 bg-green-500 border-4 border-brand-dark rounded-full shadow-lg" title="Online"></span>
                    @else
                        <span class="absolute bottom-2 right-2 w-4 h-4 sm:w-5 sm:h-5 md:w-6 md:h-6 bg-gray-400 border-4 border-brand-dark rounded-full shadow-lg" title="Offline"></span>
                    @endif
                </div>

                <!-- Basic Info -->
                <div class="text-center md:text-left flex-1 min-w-0">
                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-2 mb-1.5 sm:mb-2">
                        <h1 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-extrabold text-white tracking-tight">{{ $worker->name ?? 'Service Provider' }}</h1>
                        @if($worker->serviceProvider->is_online ?? false)
                            <span class="bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 text-[10px] sm:text-xs font-bold px-2.5 sm:px-3 py-1 rounded-full flex items-center gap-1">
                                <i class="fas fa-circle text-[8px] animate-pulse"></i> ONLINE
                            </span>
                        @else
                            <span class="bg-gray-500/20 text-gray-400 border border-gray-500/30 text-[10px] sm:text-xs font-bold px-2.5 sm:px-3 py-1 rounded-full flex items-center gap-1">
                                <i class="fas fa-circle text-[8px]"></i> OFFLINE
                            </span>
                        @endif
                        @if($worker->serviceProvider->is_verified ?? false)
                            <span class="bg-brand-yellow text-brand-dark text-[10px] sm:text-xs font-bold px-2.5 sm:px-3 py-1 rounded-full flex items-center gap-1">
                                <i class="fas fa-check-circle text-[10px]"></i> VERIFIED
                            </span>
                        @endif
                    </div>
                    <p class="text-brand-yellow font-medium text-sm sm:text-base md:text-lg lg:text-xl mb-2 sm:mb-3">{{ is_array($worker->serviceProvider->service_category) ? implode(', ', $worker->serviceProvider->service_category) : ($worker->serviceProvider->service_category ?? 'Professional') }}</p>
                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-2 sm:gap-4 md:gap-6 text-gray-300 text-[11px] sm:text-xs md:text-sm">
                        <div class="flex items-center gap-1.5">
                            <i class="fas fa-star text-yellow-400 text-xs sm:text-sm"></i>
                            <span class="font-bold text-white">{{ number_format($worker->serviceProvider->avg_rating ?? 0, 1) }}</span>
                            <span class="text-[10px] sm:text-xs">({{ $worker->serviceProvider->reviews->count() }} Reviews)</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <i class="fas fa-map-marker-alt text-brand-yellow text-xs sm:text-sm"></i>
                            <span class="truncate max-w-[120px] sm:max-w-none">{{ $worker->serviceProvider->area ?? 'Area' }}, {{ $worker->serviceProvider->city ?? 'City' }}</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <i class="fas fa-briefcase text-brand-yellow text-xs sm:text-sm"></i>
                            <span>{{ $worker->serviceProvider->experience ?? '0' }}+ Years Exp.</span>
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row md:flex-nowrap gap-2 sm:gap-3 pt-2 md:pt-0 pb-2 w-full md:w-auto justify-center md:justify-end">
                    <a href="{{ $whatsappUrl }}" target="_blank" class="flex-1 sm:flex-none justify-center bg-[#25D366] hover:bg-[#20bd5a] text-white px-4 sm:px-5 md:px-6 py-2.5 sm:py-3 rounded-xl font-semibold text-xs sm:text-sm transition-all flex items-center gap-2 shadow-lg shadow-green-500/20" style="text-decoration:none;">
                        <i class="fa-brands fa-whatsapp"></i> WhatsApp
                    </a>
                    <button class="flex-1 sm:flex-none justify-center bg-brand-yellow hover:bg-yellow-500 text-brand-dark px-5 sm:px-6 md:px-8 py-2.5 sm:py-3 rounded-xl font-bold text-xs sm:text-sm transition-all shadow-lg shadow-brand-yellow/20 flex items-center gap-2" onclick="openBookingModal()">
                        <i class="fas fa-calendar-check"></i> Book Service
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-3 sm:px-4 md:px-6 lg:px-8 mt-4 md:-mt-8 relative z-20">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 sm:gap-6 md:gap-8">
            
            <!-- Left Column: Details -->
            <div class="lg:col-span-2 space-y-5 sm:space-y-6 md:space-y-8">
                
                <!-- Stats Grid -->
                <div class="grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-4">
                    <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100 text-center hover:shadow-md transition-shadow" data-aos="fade-up">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mx-auto mb-2 sm:mb-3">
                            <i class="fas fa-check-double text-lg sm:text-xl"></i>
                        </div>
                        <p class="text-xl sm:text-2xl font-bold text-gray-900">{{ $worker->serviceProvider->bookings->where('status', 'completed')->count() }}</p>
                        <p class="text-[10px] sm:text-xs text-gray-500 uppercase tracking-wider font-semibold">Jobs Done</p>
                    </div>
                    <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100 text-center hover:shadow-md transition-shadow" data-aos="fade-up" data-aos-delay="100">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-green-50 text-green-600 rounded-xl flex items-center justify-center mx-auto mb-2 sm:mb-3">
                            <i class="fas fa-clock text-lg sm:text-xl"></i>
                        </div>
                        <p class="text-xl sm:text-2xl font-bold text-gray-900">Fast</p>
                        <p class="text-[10px] sm:text-xs text-gray-500 uppercase tracking-wider font-semibold">Response</p>
                    </div>
                    <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100 text-center hover:shadow-md transition-shadow" data-aos="fade-up" data-aos-delay="200">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center mx-auto mb-2 sm:mb-3">
                            <i class="fas fa-users text-lg sm:text-xl"></i>
                        </div>
                        @php
                            $totalCompleted = $worker->serviceProvider->bookings->where('status', 'completed')->count();
                            $repeatCustomers = $worker->serviceProvider->bookings->where('status', 'completed')->groupBy('user_id')->filter(function($group) {
                                return $group->count() > 1;
                            })->count();
                            $repeatPerc = $totalCompleted > 0 ? round(($repeatCustomers / $totalCompleted) * 100) : 0;
                        @endphp
                        <p class="text-xl sm:text-2xl font-bold text-gray-900">{{ $repeatPerc }}%</p>
                        <p class="text-[10px] sm:text-xs text-gray-500 uppercase tracking-wider font-semibold">Repeaters</p>
                    </div>
                    <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-gray-100 text-center hover:shadow-md transition-shadow" data-aos="fade-up" data-aos-delay="300">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-yellow-50 text-yellow-600 rounded-xl flex items-center justify-center mx-auto mb-2 sm:mb-3">
                            <i class="fas fa-shield-alt text-lg sm:text-xl"></i>
                        </div>
                        <p class="text-xl sm:text-2xl font-bold text-gray-900">100%</p>
                        <p class="text-[10px] sm:text-xs text-gray-500 uppercase tracking-wider font-semibold">Reliable</p>
                    </div>
                </div>

                <!-- About / Bio Section -->
                <section class="bg-white p-4 sm:p-6 md:p-8 rounded-2xl sm:rounded-3xl shadow-sm border border-gray-100" data-aos="fade-up">
                    <h2 class="text-lg sm:text-xl md:text-2xl font-bold text-gray-900 mb-3 sm:mb-4 flex items-center gap-2 sm:gap-3">
                        <span class="w-7 h-7 sm:w-8 sm:h-8 bg-brand-yellow/20 text-brand-yellow rounded-lg flex items-center justify-center text-xs sm:text-sm flex-shrink-0">
                            <i class="fas fa-user-check"></i>
                        </span>
                        About Professional
                    </h2>
                    <p class="text-gray-600 text-sm md:text-base leading-relaxed mb-4 sm:mb-6">
                        {{ $worker->serviceProvider->bio ?? 'Verified service provider offering professional home services in ' . ($worker->serviceProvider->area ?? $worker->area ?? 'Karachi') . '. Experienced, reliable, and committed to customer satisfaction.' }}
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 sm:gap-4 pt-3 sm:pt-4 border-t border-gray-100 text-xs md:text-sm">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 sm:w-9 sm:h-9 bg-amber-50 rounded-xl flex items-center justify-center text-amber-600 font-bold flex-shrink-0">
                                <i class="fas fa-tag text-xs sm:text-sm"></i>
                            </div>
                            <div>
                                <p class="text-gray-400 font-semibold text-[10px] uppercase">Est. Price Range</p>
                                <p class="font-extrabold text-gray-800 text-sm">{{ $worker->serviceProvider->price_range ?? 'Rs 500 - Rs 3,000' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 sm:w-9 sm:h-9 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 font-bold flex-shrink-0">
                                <i class="fas fa-map-pin text-xs sm:text-sm"></i>
                            </div>
                            <div>
                                <p class="text-gray-400 font-semibold text-[10px] uppercase">Location</p>
                                <p class="font-extrabold text-gray-800 text-sm">{{ $worker->serviceProvider->area ?? 'Karachi' }}, {{ $worker->serviceProvider->city ?? 'Karachi' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 sm:w-9 sm:h-9 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600 font-bold flex-shrink-0">
                                <i class="fas fa-check-circle text-xs sm:text-sm"></i>
                            </div>
                            <div>
                                <p class="text-gray-400 font-semibold text-[10px] uppercase">Verification</p>
                                <p class="font-extrabold text-emerald-600 text-sm">ID & Address Verified</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Services List -->
                <section class="bg-white p-4 sm:p-6 md:p-8 rounded-2xl sm:rounded-3xl shadow-sm border border-gray-100" data-aos="fade-up">
                    <h2 class="text-lg sm:text-xl md:text-2xl font-bold text-gray-900 mb-4 sm:mb-6 flex items-center gap-2 sm:gap-3">
                        <span class="w-7 h-7 sm:w-8 sm:h-8 bg-brand-yellow/20 text-brand-yellow rounded-lg flex items-center justify-center text-xs sm:text-sm flex-shrink-0">
                            <i class="fas fa-tools"></i>
                        </span>
                        Services & Pricing
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                        @if($worker->serviceProvider->services && $worker->serviceProvider->services->count() > 0)
                            @foreach($worker->serviceProvider->services as $service)
                                <div class="group border border-gray-100 bg-white rounded-2xl p-4 sm:p-6 hover:shadow-xl hover:shadow-brand-yellow/10 hover:border-brand-yellow/40 transition-all duration-300 flex flex-col justify-between">
                                    <div>
                                        @if($service->image)
                                            <img src="{{ asset($service->image) }}" class="w-full h-32 sm:h-40 object-cover rounded-xl mb-3 sm:mb-4 border border-gray-100" alt="{{ $service->title }}">
                                        @endif
                                        <div class="flex justify-between items-start mb-2 gap-2">
                                            <h3 class="text-base sm:text-lg font-bold text-gray-900 group-hover:text-brand-yellow transition-colors">{{ $service->title }}</h3>
                                            <span class="bg-amber-50 text-amber-800 text-[10px] sm:text-xs font-black px-2 sm:px-3 py-1 rounded-full border border-amber-200 whitespace-nowrap">
                                                Rs. {{ number_format($service->price) }} {{ ucfirst($service->price_type ?? 'fixed') }}
                                            </span>
                                        </div>
                                        @if($service->category)
                                            <span class="inline-block bg-gray-100 text-gray-600 text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-md mb-2 sm:mb-3">
                                                <i class="fas fa-tag mr-1"></i> {{ $service->category->name }}
                                            </span>
                                        @endif
                                        <p class="text-sm text-gray-600 mb-3 sm:mb-4 line-clamp-2 leading-relaxed">
                                            {{ $service->description }}
                                        </p>
                                    </div>
                                    <button type="button" class="w-full py-2.5 sm:py-3 bg-brand-yellow/10 hover:bg-brand-yellow text-brand-dark font-extrabold rounded-xl text-xs sm:text-sm transition-all flex items-center justify-center gap-2 border border-brand-yellow/20" onclick="openBookingModalWithService({{ $service->id }})">
                                        <i class="fas fa-bookmark"></i> Book This Service
                                    </button>
                                </div>
                            @endforeach
                        @else
                            @php
                                $serviceCategories = $worker->serviceProvider->service_category ?? [];
                                if (!is_array($serviceCategories)) {
                                    $serviceCategories = [$serviceCategories];
                                }
                            @endphp
                            @forelse($serviceCategories as $category)
                                @if($category)
                                    <div class="group border border-gray-100 bg-gray-50 rounded-2xl p-4 sm:p-6 hover:bg-white hover:shadow-xl hover:shadow-brand-yellow/5 hover:border-brand-yellow/30 transition-all duration-300 cursor-pointer" onclick="openBookingModal()">
                                        <div class="flex justify-between items-start mb-3 sm:mb-4">
                                            <h3 class="text-base sm:text-lg font-bold text-gray-900 group-hover:text-brand-yellow transition-colors">{{ $category }}</h3>
                                            <span class="bg-white px-3 py-1 rounded-full text-brand-yellow text-xs font-bold shadow-sm border border-gray-100">
                                                Custom Quote
                                            </span>
                                        </div>
                                        <div class="flex items-center gap-4 text-xs sm:text-sm text-gray-500">
                                            <span class="flex items-center gap-1"><i class="fas fa-check text-green-500"></i> Best Quality</span>
                                        </div>
                                    </div>
                                @endif
                            @empty
                                <p class="text-gray-500 italic col-span-2">No services listed yet.</p>
                            @endforelse
                        @endif
                    </div>
                </section>

                <!-- Reviews -->
                <section class="bg-white p-4 sm:p-6 md:p-8 rounded-2xl sm:rounded-3xl shadow-sm border border-gray-100" data-aos="fade-up">
                    <div class="flex justify-between items-center mb-5 sm:mb-8 gap-3">
                        <h2 class="text-lg sm:text-xl md:text-2xl font-bold text-gray-900 flex items-center gap-2 sm:gap-3">
                            <span class="w-7 h-7 sm:w-8 sm:h-8 bg-brand-yellow/20 text-brand-yellow rounded-lg flex items-center justify-center text-xs sm:text-sm flex-shrink-0">
                                <i class="fas fa-comment-dots"></i>
                            </span>
                            Customer Reviews
                        </h2>
                        <div class="text-right flex-shrink-0">
                            <p class="text-2xl sm:text-3xl font-black text-gray-900">{{ number_format($worker->serviceProvider->avg_rating ?? 0, 1) }}</p>
                            <div class="flex text-yellow-400 text-[10px] sm:text-xs justify-end">
                                @for($i=0; $i<5; $i++)
                                    <i class="fas fa-star {{ $i < floor($worker->serviceProvider->avg_rating ?? 0) ? '' : 'text-gray-200' }}"></i>
                                @endfor
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4 sm:space-y-6">
                        @forelse($worker->serviceProvider->reviews ?? [] as $review)
                            <div class="bg-gray-50 rounded-2xl p-4 sm:p-6 border border-transparent hover:border-gray-200 transition-all">
                                <div class="flex justify-between items-start mb-3 sm:mb-4 gap-2 flex-col sm:flex-row">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 sm:w-10 sm:h-10 bg-brand-yellow text-brand-dark rounded-full flex items-center justify-center font-bold text-xs sm:text-sm flex-shrink-0">
                                            {{ substr($review->customer->name ?? 'U', 0, 1) }}
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-gray-900 text-sm sm:text-base">{{ $review->customer->name ?? 'Anonymous' }}</h4>
                                            <p class="text-[10px] sm:text-xs text-gray-500">{{ $review->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    <div class="flex text-yellow-400 text-[10px] sm:text-xs bg-white px-2 py-1 rounded-lg shadow-sm border border-gray-100 self-start sm:self-auto">
                                        @for($i=0; $i<5; $i++)
                                            <i class="fas fa-star {{ $i < ($review->rating ?? 0) ? '' : 'text-gray-200' }}"></i>
                                        @endfor
                                    </div>
                                </div>
                                <p class="text-gray-600 italic text-sm leading-relaxed">"{{ $review->comment }}"</p>
                            </div>
                        @empty
                            <div class="text-center py-8 sm:py-12 bg-gray-50 rounded-2xl sm:rounded-3xl border border-dashed border-gray-300">
                                <i class="fas fa-comments text-3xl sm:text-4xl text-gray-300 mb-3 sm:mb-4"></i>
                                <p class="text-gray-500 text-sm">No reviews yet. Be the first to book!</p>
                            </div>
                        @endforelse
                    </div>
                </section>

                <!-- Service Areas -->
                <div class="grid grid-cols-1 md:grid-cols-1 gap-4 sm:gap-6">
                    <section class="bg-white p-4 sm:p-6 md:p-8 rounded-2xl sm:rounded-3xl shadow-sm border border-gray-100" data-aos="fade-left">
                        <h3 class="text-base sm:text-lg md:text-xl font-bold text-gray-900 mb-3 sm:mb-4 flex items-center gap-2">
                            <i class="fas fa-map-marked-alt text-brand-yellow"></i> Service Areas
                        </h3>
                        <div class="flex flex-wrap gap-2 mb-3 sm:mb-4">
                            @php
                                $profileAreas = $worker->serviceProvider->serviceAreas ?? collect();
                            @endphp
                            @if($profileAreas->count() > 0)
                                @foreach($profileAreas as $area)
                                    <span class="bg-amber-50 border border-amber-200 px-2.5 sm:px-3 py-1 sm:py-1.5 rounded-xl text-[11px] sm:text-xs font-semibold text-amber-900">
                                        <i class="fas fa-location-dot text-amber-600 mr-1"></i> {{ $area->area_name }}
                                    </span>
                                @endforeach
                            @elseif(!empty($worker->serviceProvider->area))
                                @foreach(array_filter(array_map('trim', explode(',', $worker->serviceProvider->area))) as $singleArea)
                                    <span class="bg-amber-50 border border-amber-200 px-2.5 sm:px-3 py-1 sm:py-1.5 rounded-xl text-[11px] sm:text-xs font-semibold text-amber-900">
                                        <i class="fas fa-location-dot text-amber-600 mr-1"></i> {{ $singleArea }}
                                    </span>
                                @endforeach
                            @else
                                <p class="text-gray-500 text-sm italic">Service areas not specified.</p>
                            @endif
                        </div>
                    </section>
                </div>
            </div>

            <!-- Right Column: Info Sidebar (Sticky) -->
            <div class="lg:col-span-1">
                <div class="sticky top-24 space-y-5 sm:space-y-6" data-aos="fade-left">
                    <div class="bg-white rounded-2xl sm:rounded-3xl shadow-2xl shadow-brand-dark/10 border border-gray-100 overflow-hidden">
                        <div class="bg-brand-dark p-5 sm:p-6 text-white text-center">
                            <h3 class="text-lg sm:text-xl font-bold mb-1">Book Your Service</h3>
                            <p class="text-brand-yellow text-xs sm:text-sm font-medium">Quick & Secure Booking</p>
                        </div>
                        
                        <div class="p-4 sm:p-6 md:p-8 text-center">
                            @if($worker->serviceProvider->services->isEmpty())
                                <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gray-100 text-gray-400 rounded-full flex items-center justify-center mx-auto mb-3 sm:mb-4 text-2xl sm:text-3xl">
                                    <i class="fas fa-tools"></i>
                                </div>
                                <h4 class="font-bold text-gray-900 mb-2 text-sm sm:text-base">No Services Listed</h4>
                                <p class="text-gray-600 mb-4 sm:mb-6 text-xs sm:text-sm leading-relaxed">This professional has not listed any services yet. You can contact them directly or try booking later.</p>
                                <a href="{{ $whatsappUrl }}" target="_blank" class="w-full bg-[#25D366] hover:bg-[#20bd5a] text-white font-bold py-3 sm:py-4 rounded-xl transition-all shadow-lg shadow-green-500/20 flex items-center justify-center gap-2 text-sm sm:text-base" style="text-decoration:none;">
                                    <i class="fa-brands fa-whatsapp"></i> WhatsApp
                                </a>
                            @else
                                <div class="w-16 h-16 sm:w-20 sm:h-20 bg-brand-yellow/10 text-brand-yellow rounded-full flex items-center justify-center mx-auto mb-3 sm:mb-4 text-2xl sm:text-3xl">
                                    <i class="fas fa-rocket"></i>
                                </div>
                                <h4 class="font-bold text-gray-900 mb-2 text-sm sm:text-base">Ready to Start</h4>
                                <p class="text-gray-600 mb-4 sm:mb-6 text-xs sm:text-sm leading-relaxed">Book now and get professional service at your doorstep.</p>
                                <button class="w-full bg-brand-yellow hover:bg-yellow-500 text-brand-dark font-bold py-3 sm:py-4 rounded-xl transition-all shadow-lg shadow-brand-yellow/20 flex items-center justify-center gap-2 text-sm sm:text-base" onclick="openBookingModal()">
                                    Book Now <i class="fas fa-arrow-right"></i>
                                </button>
                            @endif
                        </div>
                    </div>

                    <!-- Trust Badge -->
                    <div class="bg-gradient-to-br from-brand-yellow/10 to-yellow-500/5 p-4 sm:p-6 rounded-2xl sm:rounded-3xl border border-brand-yellow/20">
                        <div class="flex items-start gap-3 sm:gap-4">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white rounded-xl sm:rounded-2xl shadow-sm flex items-center justify-center text-brand-yellow flex-shrink-0">
                                <i class="fas fa-user-shield text-lg sm:text-2xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-sm mb-1">Fixify Guarantee</h4>
                                <p class="text-xs text-gray-500 leading-relaxed">All professionals are background checked. If you're not satisfied, we'll make it right.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Multi-Step Booking Modal -->
<div id="booking-modal" class="fixed inset-0 z-[100] hidden overflow-y-auto overflow-x-hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-start sm:items-center justify-center min-h-screen p-2 sm:p-4 sm:block text-center min-w-0">
        <!-- Overlay -->
        <div class="fixed inset-0 transition-opacity bg-gray-900/80 backdrop-blur-sm" aria-hidden="true" onclick="closeBookingModal()"></div>

        <!-- Trick: align center vertically on sm+ screens, spacer for sm+ top-center -->
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <!-- Modal Content (fully centered: horizontal + vertical) -->
        <div class="inline-block w-full max-w-[min(100%,42rem)] min-w-0 my-2 overflow-hidden text-left align-middle transition-all transform bg-white shadow-2xl rounded-2xl sm:rounded-3xl sm:align-middle sm:my-8 max-h-[95vh] sm:max-h-[92vh] flex flex-col mx-auto">
            <div class="relative bg-white flex flex-col h-full max-h-[92vh] w-full min-w-0 max-w-full">
                <!-- Mobile Grab Handle -->
                <div class="booking-modal-grab-handle sm:hidden" aria-hidden="true"></div>

                <!-- Close Button (top-right floating) -->
                <button type="button" class="absolute z-30 p-2 text-gray-400 transition-colors bg-white/90 backdrop-blur rounded-full top-3 right-3 hover:text-gray-600 shadow-sm border border-gray-100" onclick="closeBookingModal()">
                    <i class="fas fa-times text-lg"></i>
                </button>

                <!-- Modal Header (sticky, never scrolls) -->
                <div class="px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-100 bg-gray-50/80 flex-shrink-0 backdrop-blur-sm z-20">
                    <h3 class="text-lg sm:text-xl font-bold text-gray-900" id="modal-title">Book Service</h3>
                    <p class="text-[11px] sm:text-xs text-gray-500">Fill in all details below to book {{ $worker->name }}</p>
                </div>

                <form id="multi-step-booking-form" action="{{ route('bookings.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 min-h-0 overflow-hidden max-w-full min-w-0">
                    @csrf
                    <input type="hidden" name="provider_id" value="{{ $worker->id }}">

                    <div class="px-4 sm:px-5 pt-3 sm:pt-4 pb-2 sm:pb-3 border-b border-gray-100 bg-white flex-shrink-0">
                        <div class="grid grid-cols-5 gap-1.5 sm:gap-2">
                            <div class="h-1.5 bg-gray-200 rounded-full overflow-hidden">
                                <div id="step-fill-1" class="h-full bg-brand-yellow transition-all" style="width:0%;"></div>
                            </div>
                            <div class="h-1.5 bg-gray-200 rounded-full overflow-hidden">
                                <div id="step-fill-2" class="h-full bg-brand-yellow transition-all" style="width:0%;"></div>
                            </div>
                            <div class="h-1.5 bg-gray-200 rounded-full overflow-hidden">
                                <div id="step-fill-3" class="h-full bg-brand-yellow transition-all" style="width:0%;"></div>
                            </div>
                            <div class="h-1.5 bg-gray-200 rounded-full overflow-hidden">
                                <div id="step-fill-4" class="h-full bg-brand-yellow transition-all" style="width:0%;"></div>
                            </div>
                            <div class="h-1.5 bg-gray-200 rounded-full overflow-hidden">
                                <div id="step-fill-5" class="h-full bg-brand-yellow transition-all" style="width:0%;"></div>
                            </div>
                        </div>
                        <div class="mt-2 grid grid-cols-5 gap-1 sm:gap-2 text-[9px] sm:text-[10px] font-black tracking-wide">
                            <span id="step-label-1" class="text-brand-dark">Service</span>
                            <span id="step-label-2" class="text-gray-400">Schedule</span>
                            <span id="step-label-3" class="text-gray-400">Address</span>
                            <span id="step-label-4" class="text-gray-400">Payment</span>
                            <span id="step-label-5" class="text-gray-400">Review</span>
                        </div>
                    </div>

                    <!-- Form Body (scrollable compact area with all fields in 1 form) -->
                    <div class="px-4 sm:px-5 py-4 sm:py-5 flex-1 overflow-y-auto overflow-x-hidden min-h-0 custom-step-body space-y-5 sm:space-y-6">
                        <!-- Section 1: Select Service -->
                        <div class="booking-step" id="step-1">
                            <h4 class="mb-3 text-sm font-bold text-gray-900 flex items-center gap-2">
                                <span class="w-5 h-5 bg-brand-yellow text-brand-dark rounded-full flex items-center justify-center text-[10px] font-black"><i class="fas fa-concierge-bell"></i></span>
                                Select Service & Budget
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                @foreach($worker->serviceProvider->services ?? [] as $service)
                                    <label class="relative block p-3 border-2 border-gray-100 rounded-xl cursor-pointer hover:border-brand-yellow/50 transition-all has-[:checked]:border-brand-yellow has-[:checked]:bg-brand-yellow/5 group">
                                        <input type="radio" name="service_id" value="{{ $service->id }}" data-category="{{ $service->category->name ?? '' }}" data-price="{{ $service->price ?? 0 }}" class="sr-only" required>
                                        <div class="flex justify-between items-start mb-1.5">
                                            <span class="text-sm font-bold text-gray-900 group-hover:text-brand-dark">{{ $service->title }}</span>
                                            <span class="text-brand-yellow font-black text-sm leading-none mt-0.5">Rs. {{ number_format($service->price) }}</span>
                                        </div>
                                        <div class="flex items-center gap-3 text-[11px] text-gray-500">
                                            <span><i class="far fa-clock mr-1"></i> {{ $service->duration ?? 'Standard' }}</span>
                                            <span><i class="fas fa-check-circle text-green-500 mr-1"></i> Quality</span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                            <div class="mt-3">
                                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1.5">Or Suggest Your Budget (Optional)</label>
                                <div class="relative">
                                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 font-bold text-sm">Rs.</span>
                                    <input type="number" name="offered_price" class="w-full bg-gray-50 border border-gray-200 rounded-lg pl-10 pr-3 py-2 text-sm text-gray-700 focus:ring-2 focus:ring-brand-yellow focus:border-brand-yellow transition-all" placeholder="Enter your offer">
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Date & Timing -->
                        <div class="booking-step" id="step-2">
                            <h4 class="mb-3 text-sm font-bold text-gray-900 flex items-center gap-2">
                                <span class="w-5 h-5 bg-brand-yellow text-brand-dark rounded-full flex items-center justify-center text-[10px] font-black"><i class="far fa-calendar-alt"></i></span>
                                Date, Timing & Photo
                            </h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Booking Date</label>
                                    <input type="date" name="booking_date" id="booking_date" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-sm text-gray-800 font-semibold focus:ring-2 focus:ring-brand-yellow focus:border-brand-yellow transition-all" min="{{ date('Y-m-d') }}" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Booking Time</label>
                                    <div class="relative">
                                        <input type="text" name="booking_time" id="booking_time" readonly class="w-full bg-gray-50 border border-gray-200 rounded-xl pl-3 pr-10 py-2 text-sm text-gray-800 font-semibold focus:ring-2 focus:ring-brand-yellow focus:border-brand-yellow transition-all cursor-pointer" value="09:00 AM" onclick="openClockPickerModal()">
                                        <button type="button" onclick="openClockPickerModal()" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-brand-yellow transition-colors cursor-pointer focus:outline-none">
                                            <i class="far fa-clock"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <!-- Upload Reference Photo -->
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1.5">Upload Reference Photo <span class="text-gray-400 font-normal">(Optional)</span></label>
                                <label class="flex items-center justify-center w-full">
                                    <div class="flex items-center justify-between w-full px-3 py-2 border-2 border-gray-300 border-dashed rounded-xl cursor-pointer bg-gray-50 hover:bg-gray-100 transition-all gap-2">
                                        <div class="flex items-center gap-2 text-xs text-gray-500 font-medium">
                                            <i class="fas fa-cloud-upload-alt text-sm text-gray-400"></i>
                                            <span id="booking-image-label" class="truncate max-w-[10rem] sm:max-w-none">Tap to select image</span>
                                        </div>
                                        <span class="text-[10px] text-gray-400 font-bold whitespace-nowrap">PNG/JPG ≤ 5MB</span>
                                        <input type="file" name="image" class="hidden" accept="image/*" />
                                    </div>
                                </label>
                                <div id="booking-image-preview-wrap" class="hidden mt-2">
                                    <div class="flex items-center gap-3 p-2 rounded-xl bg-white border border-gray-100 shadow-sm">
                                        <img id="booking-image-preview" alt="Selected image preview" class="w-12 h-12 rounded-xl object-cover border border-gray-200" />
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-bold text-gray-900 truncate" id="booking-image-filename">Selected image</p>
                                            <p class="text-[11px] text-gray-500 truncate">Preview attached</p>
                                        </div>
                                        <button type="button" id="booking-image-clear-btn" class="w-8 h-8 rounded-lg bg-gray-50 border border-gray-200 text-gray-500 hover:text-gray-800 transition-all flex items-center justify-center flex-shrink-0" title="Remove image">
                                            <i class="fa-solid fa-trash text-xs"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 3: Location & Address -->
                        <div class="booking-step" id="step-3">
                            <h4 class="mb-3 text-sm font-bold text-gray-900 flex items-center gap-2">
                                <span class="w-5 h-5 bg-brand-yellow text-brand-dark rounded-full flex items-center justify-center text-[10px] font-black"><i class="fas fa-map-marker-alt"></i></span>
                                Address & Location
                            </h4>
                            <div class="space-y-3">
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 mb-1.5">City</label>
                                        <input type="text" name="city" value="{{ $worker->serviceProvider->city ?? '' }}" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-sm text-gray-700 focus:ring-2 focus:ring-brand-yellow focus:border-brand-yellow transition-all" required>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Area</label>
                                        <input type="text" name="area" value="{{ $worker->serviceProvider->area ?? '' }}" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-sm text-gray-700 focus:ring-2 focus:ring-brand-yellow focus:border-brand-yellow transition-all" required>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Full Address</label>
                                    <textarea name="address" rows="2" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-sm text-gray-700 focus:ring-2 focus:ring-brand-yellow focus:border-brand-yellow transition-all" placeholder="House #, Street #, Landmark..." required></textarea>
                                </div>
                                <button type="button" id="current-loc-btn" onclick="useCurrentLocation()" class="flex items-center gap-2 text-brand-yellow font-bold text-xs hover:text-yellow-600 transition-colors">
                                    <i class="fas fa-location-arrow"></i> Use current location
                                </button>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 mb-1.5">Describe your requirements <span class="text-gray-400 font-normal">(Optional)</span></label>
                                    <textarea name="message" rows="2" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3 py-2 text-sm text-gray-700 focus:ring-2 focus:ring-brand-yellow focus:border-brand-yellow transition-all" placeholder="Explain what needs fixing..."></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Section 4: Payment Method -->
                        <div class="booking-step" id="step-4">
                            <h4 class="mb-3 text-sm font-bold text-gray-900 flex items-center gap-2">
                                <span class="w-5 h-5 bg-brand-yellow text-brand-dark rounded-full flex items-center justify-center text-[10px] font-black"><i class="fas fa-wallet"></i></span>
                                Payment Method
                            </h4>
                            <div class="space-y-2.5">
                                <label class="flex items-center gap-3 p-3 border-2 border-gray-100 rounded-xl cursor-pointer hover:border-brand-yellow/50 transition-all has-[:checked]:border-brand-yellow has-[:checked]:bg-brand-yellow/5">
                                    <input type="radio" name="payment_method" value="cash" class="w-5 h-5 text-brand-yellow" checked onchange="updatePaymentUI()">
                                    <div class="w-8 h-8 bg-green-100 text-green-600 rounded-full flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-hand-holding-usd text-xs"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-xs font-bold text-gray-900">Cash on Service</p>
                                        <p class="text-[10px] text-gray-500">Pay after job completion</p>
                                    </div>
                                </label>
                                <label class="flex items-center gap-3 p-3 border-2 border-gray-100 rounded-xl cursor-pointer hover:border-brand-yellow/50 transition-all has-[:checked]:border-brand-yellow has-[:checked]:bg-brand-yellow/5">
                                    <input type="radio" name="payment_method" value="card" class="w-5 h-5 text-brand-yellow" onchange="updatePaymentUI()">
                                    <div class="w-8 h-8 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-credit-card text-xs"></i>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-xs font-bold text-gray-900">Pay with Card (Wallet)</p>
                                        <p class="text-[10px] text-gray-500">Pay from wallet balance</p>
                                    </div>
                                </label>
                            </div>

                            <!-- Demo Card Info -->
                            <div id="demo-card-info" class="mt-3 hidden">
                                <div class="rounded-xl p-3 bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 text-white shadow-md">
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <p class="text-[9px] uppercase tracking-widest opacity-80">Fixify Wallet Card</p>
                                            <p class="text-[11px] font-bold opacity-90 mt-0.5">Demo Platform Card</p>
                                        </div>
                                        <i class="fas fa-credit-card text-xl opacity-90"></i>
                                    </div>
                                    <p class="font-mono text-sm tracking-widest mb-3 font-bold">4111  1111  1111  1111</p>
                                    <div class="flex justify-between items-end text-[10px]">
                                        <div>
                                            <p class="uppercase tracking-wider opacity-70">Card Holder</p>
                                            <p class="font-bold">FIXIFY PLATFORM</p>
                                        </div>
                                        <div class="flex gap-3">
                                            <div>
                                                <p class="uppercase tracking-wider opacity-70">Expires</p>
                                                <p class="font-bold">12/30</p>
                                            </div>
                                            <div>
                                                <p class="uppercase tracking-wider opacity-70">CVV</p>
                                                <p class="font-bold">123</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @auth
                                <div class="mt-2 p-2.5 rounded-lg bg-gray-50 border border-gray-200 flex justify-between items-center text-xs">
                                    <span class="font-bold text-gray-600">Wallet balance:</span>
                                    <span class="font-black text-brand-dark">Rs. {{ number_format(auth()->user()->wallet->balance ?? 0, 2) }}</span>
                                </div>
                                @endauth
                            </div>
                        </div>
                        <!-- Section 5: Review -->
                        <div class="booking-step" id="step-5">
                            <h4 class="mb-3 text-sm font-bold text-gray-900 flex items-center gap-2">
                                <span class="w-5 h-5 bg-brand-yellow text-brand-dark rounded-full flex items-center justify-center text-[10px] font-black"><i class="fa-solid fa-clipboard-check"></i></span>
                                Booking Review
                            </h4>

                            <div class="space-y-3">
                                <div class="rounded-2xl border border-gray-100 bg-white p-4">
                                    <div class="flex items-center gap-2 mb-3">
                                        <div class="w-9 h-9 rounded-xl bg-brand-yellow/15 text-brand-dark flex items-center justify-center border border-brand-yellow/20">
                                            <i class="fa-solid fa-clipboard-list text-sm"></i>
                                        </div>
                                        <p class="text-sm font-black text-gray-900">Booking Summary</p>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div class="rounded-xl bg-gray-50 border border-gray-100 p-3 flex items-start gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-white border border-gray-100 text-gray-600 flex items-center justify-center flex-shrink-0">
                                                <i class="fa-solid fa-user-tie text-sm"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-[10px] font-black uppercase tracking-wider text-gray-500">Provider Name</p>
                                                <p class="mt-1 text-sm font-extrabold text-gray-900 truncate" id="summary-provider">{{ $worker->name }}</p>
                                            </div>
                                        </div>

                                        <div class="rounded-xl bg-gray-50 border border-gray-100 p-3 flex items-start gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-white border border-gray-100 text-gray-600 flex items-center justify-center flex-shrink-0">
                                                <i class="fa-solid fa-layer-group text-sm"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-[10px] font-black uppercase tracking-wider text-gray-500">Service Category</p>
                                                <p class="mt-1 text-sm font-extrabold text-gray-900 truncate" id="summary-category">-</p>
                                            </div>
                                        </div>

                                        <div class="rounded-xl bg-gray-50 border border-gray-100 p-3 flex items-start gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-white border border-gray-100 text-gray-600 flex items-center justify-center flex-shrink-0">
                                                <i class="fa-solid fa-screwdriver-wrench text-sm"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-[10px] font-black uppercase tracking-wider text-gray-500">Selected Service</p>
                                                <p class="mt-1 text-sm font-extrabold text-gray-900 truncate" id="summary-service">-</p>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-2 gap-3">
                                            <div class="rounded-xl bg-gray-50 border border-gray-100 p-3 flex items-start gap-3">
                                                <div class="w-9 h-9 rounded-xl bg-white border border-gray-100 text-gray-600 flex items-center justify-center flex-shrink-0">
                                                    <i class="fa-solid fa-calendar-days text-sm"></i>
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="text-[10px] font-black uppercase tracking-wider text-gray-500">Preferred Date</p>
                                                    <p class="mt-1 text-sm font-extrabold text-gray-900 truncate" id="summary-date">-</p>
                                                </div>
                                            </div>

                                            <div class="rounded-xl bg-gray-50 border border-gray-100 p-3 flex items-start gap-3">
                                                <div class="w-9 h-9 rounded-xl bg-white border border-gray-100 text-gray-600 flex items-center justify-center flex-shrink-0">
                                                    <i class="fa-solid fa-clock text-sm"></i>
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="text-[10px] font-black uppercase tracking-wider text-gray-500">Preferred Time</p>
                                                    <p class="mt-1 text-sm font-extrabold text-gray-900 truncate" id="summary-time">-</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="rounded-2xl border border-gray-100 bg-white p-4">
                                    <div class="flex items-center gap-2 mb-3">
                                        <div class="w-9 h-9 rounded-xl bg-brand-yellow/15 text-brand-dark flex items-center justify-center border border-brand-yellow/20">
                                            <i class="fa-solid fa-location-dot text-sm"></i>
                                        </div>
                                        <p class="text-sm font-black text-gray-900">Service Location</p>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div class="rounded-xl bg-gray-50 border border-gray-100 p-3 flex items-start gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-white border border-gray-100 text-gray-600 flex items-center justify-center flex-shrink-0">
                                                <i class="fa-solid fa-location-crosshairs text-sm"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-[10px] font-black uppercase tracking-wider text-gray-500">Area</p>
                                                <p class="mt-1 text-sm font-extrabold text-gray-900 truncate" id="summary-area">-</p>
                                            </div>
                                        </div>
                                        <div class="rounded-xl bg-gray-50 border border-gray-100 p-3 flex items-start gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-white border border-gray-100 text-gray-600 flex items-center justify-center flex-shrink-0">
                                                <i class="fa-solid fa-city text-sm"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-[10px] font-black uppercase tracking-wider text-gray-500">City</p>
                                                <p class="mt-1 text-sm font-extrabold text-gray-900 truncate" id="summary-city">-</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="rounded-2xl border border-gray-100 bg-white p-4">
                                    <div class="flex items-center gap-2 mb-3">
                                        <div class="w-9 h-9 rounded-xl bg-brand-yellow/15 text-brand-dark flex items-center justify-center border border-brand-yellow/20">
                                            <i class="fa-solid fa-wallet text-sm"></i>
                                        </div>
                                        <p class="text-sm font-black text-gray-900">Payment Summary</p>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div class="rounded-xl bg-gray-50 border border-gray-100 p-3 flex items-start gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-white border border-gray-100 text-gray-600 flex items-center justify-center flex-shrink-0">
                                                <i class="fa-solid fa-credit-card text-sm"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-[10px] font-black uppercase tracking-wider text-gray-500">Payment Method</p>
                                                <p class="mt-1 text-sm font-extrabold text-gray-900 truncate" id="summary-payment">-</p>
                                            </div>
                                        </div>

                                        <div class="rounded-xl bg-gray-50 border border-gray-100 p-3 flex items-start gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-white border border-gray-100 text-gray-600 flex items-center justify-center flex-shrink-0">
                                                <i class="fa-solid fa-tags text-sm"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-[10px] font-black uppercase tracking-wider text-gray-500">Estimated Price</p>
                                                <p class="mt-1 text-sm font-extrabold text-brand-dark truncate" id="summary-price">-</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="px-4 sm:px-5 py-3 sm:py-3.5 border-t border-gray-100 bg-gray-50 flex flex-shrink-0 justify-between items-center gap-2 sm:gap-3 z-20 shadow-[0_-4px_16px_rgba(0,0,0,0.04)] flex-col-reverse sm:flex-row">
                        <button type="button" onclick="closeBookingModal()" class="w-full sm:w-auto px-4 py-2 sm:py-2.5 text-xs font-bold text-gray-600 hover:text-gray-900 transition-all">
                            Cancel
                        </button>
                        <div class="flex items-center gap-2 sm:gap-3 w-full sm:w-auto justify-end flex-wrap sm:flex-nowrap">
                            <button type="button" id="prev-btn" class="flex-1 sm:flex-none px-4 py-2 sm:py-2.5 rounded-xl text-[11px] sm:text-xs font-black bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 transition-all">
                                <i class="fa-solid fa-arrow-left mr-1 sm:mr-2"></i> Back
                            </button>
                            <button type="button" id="next-btn" class="flex-1 sm:flex-none px-4 sm:px-5 py-2 sm:py-2.5 rounded-xl text-[11px] sm:text-xs font-black bg-brand-dark text-white hover:bg-gray-900 transition-all">
                                Next <i class="fa-solid fa-arrow-right ml-1 sm:ml-2"></i>
                            </button>
                            <button type="submit" id="submit-btn" class="flex-1 sm:flex-none px-4 sm:px-6 py-2.5 sm:py-3 bg-brand-yellow text-brand-dark rounded-xl font-bold shadow-md shadow-brand-yellow/20 hover:bg-yellow-500 transition-all flex items-center gap-2 justify-center text-xs sm:text-sm">
                                Confirm Booking <i class="fas fa-check-circle"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
            </div>
        </div>
    </div>
</div>

<!-- Custom Clock Picker Modal -->
<div id="clock-picker-modal" class="fixed inset-0 z-[110] hidden overflow-y-auto overflow-x-hidden" aria-labelledby="clock-modal-title" role="dialog" aria-modal="true">
    <div class="flex items-start sm:items-center justify-center min-h-screen p-2 sm:p-4 text-center min-w-0">
        <!-- Overlay -->
        <div class="fixed inset-0 transition-opacity bg-gray-900/80 backdrop-blur-sm" aria-hidden="true" onclick="closeClockPickerModal()"></div>

        <!-- Modal Box -->
        <div class="inline-block w-full max-w-[min(100%,24rem)] min-w-0 my-2 sm:my-8 text-left align-middle transition-all transform bg-brand-dark text-white shadow-2xl rounded-2xl sm:rounded-3xl relative z-20 border border-white/10 max-h-[95vh] sm:max-h-[92vh] flex flex-col overflow-hidden">
            <!-- Header/Time Display -->
            <div class="text-center py-4 sm:py-6 border-b border-white/10 min-w-0 shrink-0 px-4 sm:px-6">
                <h4 class="text-[10px] sm:text-xs uppercase tracking-widest text-gray-400 font-extrabold mb-2 sm:mb-3">Set Time</h4>
                <div class="flex items-center justify-center gap-1 sm:gap-2 flex-wrap">
                    <!-- Hours Button -->
                    <button type="button" id="clock-display-hours" onclick="switchClockView('hours')" class="text-4xl sm:text-5xl font-black text-brand-yellow hover:opacity-80 transition-opacity font-mono focus:outline-none">09</button>
                    <span class="text-3xl sm:text-4xl font-light text-gray-400 font-mono">:</span>
                    <!-- Minutes Button -->
                    <button type="button" id="clock-display-minutes" onclick="switchClockView('minutes')" class="text-4xl sm:text-5xl font-black text-gray-400 hover:text-white transition-colors font-mono focus:outline-none">00</button>
                    <!-- AM/PM Toggle Buttons -->
                    <div class="flex flex-col gap-1 sm:gap-1.5 ml-2 sm:ml-4">
                        <button type="button" id="btn-period-am" onclick="setClockPeriod('AM')" class="px-2 sm:px-2.5 py-1 text-[10px] sm:text-xs font-black rounded-lg transition-all bg-brand-yellow text-brand-dark shadow-md focus:outline-none">AM</button>
                        <button type="button" id="btn-period-pm" onclick="setClockPeriod('PM')" class="px-2 sm:px-2.5 py-1 text-[10px] sm:text-xs font-black rounded-lg transition-all text-gray-400 hover:text-white focus:outline-none">PM</button>
                    </div>
                </div>
            </div>

            <!-- Clock Body (Interactive Face) -->
            <div class="py-4 sm:py-6 flex flex-col items-center justify-center overflow-y-auto overflow-x-hidden min-h-0 flex-1 px-4 sm:px-6">
                <div class="relative w-48 h-48 sm:w-56 sm:h-56 max-w-[80vw] max-h-[80vw] aspect-square shrink-0 rounded-full bg-black/40 border border-white/10 flex items-center justify-center shadow-inner" id="clock-face-container">
                    <!-- Clock Hands -->
                    <div id="clock-hand" class="absolute bottom-1/2 left-1/2 w-1 bg-brand-yellow origin-bottom transition-transform duration-300 rounded-full" style="height: 40%; transform: translate(-50%, 0) rotate(270deg);">
                        <div class="w-3.5 h-3.5 sm:w-4 sm:h-4 bg-brand-yellow rounded-full absolute -top-2 left-1/2 -translate-x-1/2 shadow-md flex items-center justify-center">
                            <div class="w-1.5 h-1.5 bg-brand-dark rounded-full"></div>
                        </div>
                    </div>
                    <!-- Center Pin -->
                    <div class="w-2.5 h-2.5 sm:w-3 sm:h-3 bg-brand-yellow rounded-full z-10 shadow-md"></div>
                    
                    <!-- Circular Numbers Container -->
                    <div id="clock-numbers" class="absolute inset-0">
                        <!-- Numbers will be populated dynamically by JS -->
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row justify-between items-center gap-2 sm:gap-3 pt-3 sm:pt-4 border-t border-white/10 mt-2 shrink-0 px-4 sm:px-6 pb-4 sm:pb-6">
                <button type="button" onclick="closeClockPickerModal()" class="w-full sm:flex-1 py-2.5 sm:py-3 px-4 rounded-xl text-xs sm:text-sm font-bold text-gray-400 hover:text-white bg-white/5 hover:bg-white/10 transition-all text-center focus:outline-none">
                    Cancel
                </button>
                <button type="button" onclick="confirmClockTime()" class="w-full sm:flex-1 py-2.5 sm:py-3 px-4 rounded-xl text-xs sm:text-sm font-bold text-brand-dark bg-brand-yellow hover:bg-yellow-500 transition-all text-center shadow-lg shadow-brand-yellow/20 focus:outline-none">
                    Done
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Bottom Action Bar -->
<div class="fixed bottom-0 left-0 right-0 bg-white/80 backdrop-blur-xl border-t border-gray-100 p-4 shadow-2xl z-50 md:hidden flex items-center gap-4">
    <a href="{{ $whatsappUrl }}" target="_blank" class="w-12 h-12 bg-[#25D366] text-white rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg shadow-green-500/20">
        <i class="fa-brands fa-whatsapp text-lg"></i>
    </a>
    <button class="flex-1 bg-brand-yellow text-brand-dark font-bold py-3.5 rounded-xl shadow-lg shadow-brand-yellow/20" onclick="openBookingModal()">
        Book Now
    </button>
</div>

<style>
    /* Custom Date Input Styling */
    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(0.5);
        cursor: pointer;
    }
    
    .prose-brand {
        font-size: 1.05rem;
    }

    .booking-step {
        animation: slideIn 0.3s ease-out;
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<script>
let currentStep = 1;
const totalSteps = 5;
let bookingImageObjectUrl = null;
const _bookingAuth = {
    loggedIn: @json(auth()->check()),
    isCustomer: @json(auth()->check() && auth()->user()->role === 'customer'),
    loginUrl: @json(route('login') . '?redirect=' . url()->current()),
    draftKey: @json('fixify_booking_draft_provider_' . $worker->id),
};

function _saveBookingDraft() {
    try {
        const payload = {
            v: 1,
            currentStep,
            service_id: document.querySelector('input[name="service_id"]:checked')?.value || null,
            offered_price: document.querySelector('input[name="offered_price"]')?.value || '',
            booking_date: document.getElementById('booking_date')?.value || '',
            booking_time: document.getElementById('booking_time')?.value || '',
            city: document.querySelector('input[name="city"]')?.value || '',
            area: document.querySelector('input[name="area"]')?.value || '',
            address: document.querySelector('textarea[name="address"]')?.value || '',
            message: document.querySelector('textarea[name="message"]')?.value || '',
            payment_method: document.querySelector('input[name="payment_method"]:checked')?.value || '',
            image_name: document.querySelector('#step-2 input[name="image"]')?.files?.[0]?.name || '',
        };
        sessionStorage.setItem(_bookingAuth.draftKey, JSON.stringify(payload));
    } catch (_) {}
}

function _restoreBookingDraft() {
    let raw = null;
    try { raw = sessionStorage.getItem(_bookingAuth.draftKey); } catch (_) { raw = null; }
    if (!raw) return false;

    let data = null;
    try { data = JSON.parse(raw); } catch (_) { data = null; }
    if (!data || !data.v) return false;

    const modal = document.getElementById('booking-modal');
    if (modal) {
        modal.classList.remove('hidden');
        modal.style.display = 'block';
    }
    document.body.style.overflow = 'hidden';

    if (data.service_id) {
        const radio = document.querySelector(`input[name="service_id"][value="${data.service_id}"]`);
        if (radio) radio.checked = true;
    }
    if (typeof data.offered_price !== 'undefined') {
        const el = document.querySelector('input[name="offered_price"]');
        if (el) el.value = data.offered_price;
    }
    if (data.booking_date) {
        const el = document.getElementById('booking_date');
        if (el) el.value = data.booking_date;
    }
    if (data.booking_time) {
        const el = document.getElementById('booking_time');
        if (el) el.value = data.booking_time;
    }
    if (typeof data.city !== 'undefined') {
        const el = document.querySelector('input[name="city"]');
        if (el) el.value = data.city;
    }
    if (typeof data.area !== 'undefined') {
        const el = document.querySelector('input[name="area"]');
        if (el) el.value = data.area;
    }
    if (typeof data.address !== 'undefined') {
        const el = document.querySelector('textarea[name="address"]');
        if (el) el.value = data.address;
    }
    if (typeof data.message !== 'undefined') {
        const el = document.querySelector('textarea[name="message"]');
        if (el) el.value = data.message;
    }
    if (data.payment_method) {
        const radio = document.querySelector(`input[name="payment_method"][value="${data.payment_method}"]`);
        if (radio) radio.checked = true;
    }

    updatePaymentUI();
    const targetStep = Math.min(Math.max(parseInt(data.currentStep || 1, 10) || 1, 1), totalSteps);
    showStep(targetStep);
    if (typeof showToast === 'function') showToast('Your booking details were restored. Please confirm your booking.', 'info');
    return true;
}

document.addEventListener('DOMContentLoaded', function () {
    const bookingTimeInput = document.getElementById('booking_time');
    if (bookingTimeInput && !bookingTimeInput.value) {
        bookingTimeInput.value = '09:00 AM';
    }
    const defaultPay = document.querySelector('input[name="payment_method"][value="cash"]');
    if (defaultPay) defaultPay.checked = true;

    const nextBtn = document.getElementById('next-btn');
    const submitBtn = document.getElementById('submit-btn');
    const prevBtn = document.getElementById('prev-btn');
    if (nextBtn) {
        nextBtn.addEventListener('click', function (e) {
            e.preventDefault();
            if (!validateStep(currentStep)) return;
            updateStepProgress(currentStep);
            if (currentStep < totalSteps) {
                currentStep += 1;
                showStep(currentStep);
            }
        });
    }
    if (prevBtn) {
        prevBtn.addEventListener('click', function (e) {
            e.preventDefault();
            if (currentStep > 1) {
                currentStep -= 1;
                showStep(currentStep);
            }
        });
    }

    document.querySelectorAll('input[name="service_id"]').forEach(r => {
        r.addEventListener('change', () => updateStepProgress(1));
    });

    const imageInput = document.querySelector('#step-2 input[name="image"]');
    const imageLabel = document.getElementById('booking-image-label');
    const imagePreviewWrap = document.getElementById('booking-image-preview-wrap');
    const imagePreview = document.getElementById('booking-image-preview');
    const imageFilename = document.getElementById('booking-image-filename');
    const imageClearBtn = document.getElementById('booking-image-clear-btn');

    const clearSelectedImage = () => {
        if (bookingImageObjectUrl) {
            URL.revokeObjectURL(bookingImageObjectUrl);
            bookingImageObjectUrl = null;
        }
        if (imageInput) imageInput.value = '';
        if (imagePreview) imagePreview.removeAttribute('src');
        if (imagePreviewWrap) {
            imagePreviewWrap.classList.add('hidden');
            imagePreviewWrap.style.display = 'none';
        }
        if (imageLabel) imageLabel.textContent = 'Tap to select image';
        if (imageFilename) imageFilename.textContent = 'Selected image';
    };

    if (imagePreviewWrap) imagePreviewWrap.style.display = 'none';

    if (imageInput) {
        imageInput.addEventListener('change', function () {
            const file = this.files && this.files[0] ? this.files[0] : null;
            if (!file) {
                clearSelectedImage();
                return;
            }

            if (bookingImageObjectUrl) URL.revokeObjectURL(bookingImageObjectUrl);
            bookingImageObjectUrl = URL.createObjectURL(file);

            if (imagePreview) imagePreview.src = bookingImageObjectUrl;
            if (imageLabel) imageLabel.textContent = file.name;
            if (imageFilename) imageFilename.textContent = file.name;
            if (imagePreviewWrap) {
                imagePreviewWrap.classList.remove('hidden');
                imagePreviewWrap.style.display = 'block';
            }
            updateStepProgress(2);
        });
    }

    if (imageClearBtn) {
        imageClearBtn.addEventListener('click', function (e) {
            e.preventDefault();
            clearSelectedImage();
            updateStepProgress(2);
        });
    }

    // AJAX Submit handler for final booking — full working end-to-end (no reload, toasts + redirect)
    const bookingForm = document.getElementById('multi-step-booking-form');
    if (bookingForm) {
        bookingForm.addEventListener('submit', function (e) {
            e.preventDefault();
            e.stopPropagation();

            if (!_bookingAuth.loggedIn) {
                _saveBookingDraft();
                if (typeof showToast === 'function') showToast('Please login to confirm booking.', 'warning');
                setTimeout(function () { window.location.href = _bookingAuth.loginUrl; }, 650);
                return false;
            }
            if (!_bookingAuth.isCustomer) {
                if (typeof showToast === 'function') showToast('Please login as a customer to confirm booking.', 'error');
                return false;
            }

            if (!validateAllSteps()) return false;

            const submitBtn = document.getElementById('submit-btn');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.dataset.originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Placing Booking...';
            }

            const formData = new FormData(bookingForm);
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

            fetch(bookingForm.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {})
                },
                body: formData
            })
                .then(async (res) => {
                    const text = await res.text();
                    let data = null;
                    try {
                        data = JSON.parse(text);
                    } catch (_) {
                        data = { success: false, message: 'Server returned an unexpected response. Please try again.' };
                    }
                    if (!res.ok && data && typeof data.success === 'undefined') {
                        data.success = false;
                    }
                    return data;
                })
                .then(data => {
                    if (submitBtn) { submitBtn.disabled = false; submitBtn.innerHTML = submitBtn.dataset.originalText || submitBtn.innerHTML; }
                    if (data.success) {
                        try { sessionStorage.removeItem(_bookingAuth.draftKey); } catch (_) {}
                        if (typeof showToast === 'function') showToast(data.message || 'Booking placed successfully!', 'success');
                        setTimeout(() => {
                            const fallbackUrl = (data && data.booking_id) ? '{{ url("/bookings") }}/' + data.booking_id : '{{ route("user.dashboard") }}';
                            window.location.href = data.redirect_url || fallbackUrl;
                        }, 1200);
                    } else {
                        if (typeof showToast === 'function') showToast(data.message || 'Failed to place booking.', 'error');
                    }
                })
                .catch(err => {
                    console.error('Booking submit error:', err);
                    if (submitBtn) { submitBtn.disabled = false; submitBtn.innerHTML = submitBtn.dataset.originalText || submitBtn.innerHTML; }
                    if (typeof showToast === 'function') showToast('Network error. Please check connection & try again.', 'error');
                });
            return false;
        });
    }

    showStep(1);
    if (_bookingAuth.isCustomer) {
        _restoreBookingDraft();
    }
});

function useCurrentLocation() {
    const btn = document.getElementById('current-loc-btn');
    if (!navigator.geolocation) {
        showToast('Geolocation is not supported by your browser.', 'error');
        return;
    }

    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Detecting Location...';
    }

    navigator.geolocation.getCurrentPosition(
        function(position) {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;

            fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`)
                .then(res => res.json())
                .then(data => {
                    if (data && data.address) {
                        const addr = data.address;
                        const city = addr.city || addr.town || addr.village || addr.county || 'Lahore';
                        const area = addr.suburb || addr.neighbourhood || addr.residential || addr.road || 'City Area';
                        const fullAddress = data.display_name || `${area}, ${city}`;

                        if (document.querySelector('input[name="city"]')) {
                            document.querySelector('input[name="city"]').value = city;
                        }
                        if (document.querySelector('input[name="area"]')) {
                            document.querySelector('input[name="area"]').value = area;
                        }
                        if (document.querySelector('textarea[name="address"]')) {
                            document.querySelector('textarea[name="address"]').value = fullAddress;
                        }

                        showToast('Current location filled successfully!', 'success');
                        updateStepProgress(3);
                    } else {
                        if (document.querySelector('textarea[name="address"]')) {
                            document.querySelector('textarea[name="address"]').value = `Location: ${lat.toFixed(4)}, ${lng.toFixed(4)}`;
                        }
                        showToast('Location coordinates detected.', 'info');
                    }
                })
                .catch(err => {
                    console.error('Reverse geocode error:', err);
                    if (document.querySelector('textarea[name="address"]')) {
                        document.querySelector('textarea[name="address"]').value = `Coordinates: ${lat.toFixed(5)}, ${lng.toFixed(5)}`;
                    }
                    showToast('Location coordinates filled.', 'info');
                })
                .finally(() => {
                    if (btn) {
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fas fa-location-arrow mr-1"></i> Use current location';
                    }
                });
        },
        function(error) {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-location-arrow mr-1"></i> Use current location';
            }
            let errorMsg = 'Unable to retrieve your location.';
            if (error.code === error.PERMISSION_DENIED) {
                errorMsg = 'Location permission denied. Please enable location access in browser.';
            }
            showToast(errorMsg, 'error');
        },
        { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
    );
}

function openBookingModal(serviceId = null) {
    @if($worker->serviceProvider->services->isEmpty())
        showToast('This professional has not listed any services yet. You cannot book them online.', 'error');
        return;
    @endif
    @auth
        @if(auth()->user()->role !== 'customer')
            showToast('Please login as a customer to book.', 'error');
            return;
        @endif
    @endauth

    const modal = document.getElementById('booking-modal');
    if (modal) {
        modal.classList.remove('hidden');
        modal.style.display = 'block';
    }
    document.body.style.overflow = 'hidden';

    if (serviceId) {
        const radio = document.querySelector(`input[name="service_id"][value="${serviceId}"]`);
        if (radio) {
            radio.checked = true;
        }
    }

    currentStep = 1;
    showStep(currentStep);
    const stepBody = document.querySelector('.custom-step-body');
    if (stepBody) stepBody.scrollTop = 0;
}

function closeBookingModal() {
    const modal = document.getElementById('booking-modal');
    if (modal) {
        modal.classList.add('hidden');
        modal.style.display = 'none';
    }
    document.body.style.overflow = 'auto';
}

function showStep(step) {
    currentStep = Math.min(Math.max(step, 1), totalSteps);

    document.querySelectorAll('.booking-step').forEach(s => {
        s.classList.add('hidden');
        s.style.display = 'none';
    });

    const active = document.getElementById(`step-${currentStep}`);
    if (active) {
        active.classList.remove('hidden');
        active.style.display = 'block';
    }

    const nextBtn = document.getElementById('next-btn');
    const submitBtn = document.getElementById('submit-btn');
    const prevBtn = document.getElementById('prev-btn');

    if (prevBtn) {
        if (currentStep === 1) { prevBtn.classList.add('hidden'); prevBtn.style.display = 'none'; }
        else { prevBtn.classList.remove('hidden'); prevBtn.style.display = 'inline-flex'; }
    }
    if (nextBtn) {
        if (currentStep === totalSteps) { nextBtn.classList.add('hidden'); nextBtn.style.display = 'none'; }
        else { nextBtn.classList.remove('hidden'); nextBtn.style.display = 'inline-flex'; }
    }
    if (submitBtn) {
        if (currentStep === totalSteps) { submitBtn.classList.remove('hidden'); submitBtn.style.display = 'inline-flex'; }
        else { submitBtn.classList.add('hidden'); submitBtn.style.display = 'none'; }
    }

    for (let i = 1; i <= totalSteps; i++) {
        const label = document.getElementById(`step-label-${i}`);
        if (label) {
            if (i <= currentStep) label.className = 'text-brand-dark';
            else label.className = 'text-gray-400';
        }

        const fill = document.getElementById(`step-fill-${i}`);
        if (fill) {
            const w = parseFloat((fill.style.width || '0').replace('%', '')) || 0;
            if (i < currentStep) fill.style.width = '100%';
            else if (i === currentStep && w < 60) fill.style.width = '60%';
        }
    }

    if (currentStep === 5) {
        updateSummary();
    }
}

function validateStep(step = currentStep) {
    if (step === 1) {
        const service = document.querySelector('input[name="service_id"]:checked');
        if (!service) {
            if (typeof showToast === 'function') showToast('Please select a service.', 'error');
            return false;
        }
        return true;
    }

    if (step === 2) {
        const dateEl = document.getElementById('booking_date');
        const timeEl = document.getElementById('booking_time');
        const date = (dateEl ? (dateEl.value || '').trim() : '');
        const time = (timeEl ? (timeEl.value || '').trim() : '');
        if (!date) {
            if (typeof showToast === 'function') showToast('Please select a booking date.', 'error');
            return false;
        }
        if (!time && timeEl) {
            timeEl.value = '09:00 AM';
        }
        return true;
    }

    if (step === 3) {
        const city = document.querySelector('input[name="city"]')?.value?.trim() || '';
        const area = document.querySelector('input[name="area"]')?.value?.trim() || '';
        const address = document.querySelector('textarea[name="address"]')?.value?.trim() || '';
        if (!city || !area || !address) {
            if (typeof showToast === 'function') showToast('Please fill out your city, area, and complete address.', 'error');
            return false;
        }
        return true;
    }

    if (step === 4) {
        const pay = document.querySelector('input[name="payment_method"]:checked');
        if (!pay) {
            if (typeof showToast === 'function') showToast('Please select a payment method.', 'error');
            return false;
        }
        return true;
    }

    return true;
}

function validateAllSteps() {
    for (let i = 1; i <= totalSteps; i++) {
        if (!validateStep(i)) {
            showStep(i);
            return false;
        }
    }
    return true;
}

function updateStepProgress(step) {
    const fill = document.getElementById(`step-fill-${step}`);
    if (fill) fill.style.width = '100%';
}

function updateSummary() {
    try {
        const serviceRadio = document.querySelector('input[name="service_id"]:checked');
        if (serviceRadio) {
            const serviceEl = serviceRadio.parentElement;
            const serviceTitle = serviceEl.querySelector('.font-bold')?.textContent || '-';
            const categoryName = (serviceRadio.dataset && serviceRadio.dataset.category) ? serviceRadio.dataset.category : '';
            const catOut = document.getElementById('summary-category');
            if (catOut) catOut.textContent = categoryName ? categoryName : '-';

            let servicePrice = 'Rs. 0';
            const rawPrice = serviceRadio.dataset ? parseFloat(serviceRadio.dataset.price || '') : NaN;
            if (Number.isFinite(rawPrice) && rawPrice > 0) {
                servicePrice = 'Rs. ' + rawPrice.toLocaleString();
            } else {
                servicePrice = serviceEl.querySelector('.font-black')?.textContent || 'Rs. 0';
            }

            const offerInput = document.querySelector('input[name="offered_price"]');
            const offerVal = offerInput ? parseFloat(offerInput.value || '') : NaN;
            if (Number.isFinite(offerVal) && offerVal > 0) {
                servicePrice = 'Rs. ' + offerVal.toLocaleString();
            }

            const serviceOut = document.getElementById('summary-service');
            const priceOut = document.getElementById('summary-price');
            if (serviceOut) serviceOut.textContent = serviceTitle;
            if (priceOut) priceOut.textContent = servicePrice;
        }
        const date = document.getElementById('booking_date')?.value || '-';
        const time = document.getElementById('booking_time')?.value || '-';
        const dateOut = document.getElementById('summary-date');
        const timeOut = document.getElementById('summary-time');
        if (dateOut) dateOut.textContent = date;
        if (timeOut) timeOut.textContent = time;

        const city = document.querySelector('input[name="city"]')?.value || '-';
        const area = document.querySelector('input[name="area"]')?.value || '-';
        const cityOut = document.getElementById('summary-city');
        const areaOut = document.getElementById('summary-area');
        if (areaOut) areaOut.textContent = (area || '-');
        if (cityOut) cityOut.textContent = (city || '-');

        const paymentRadio = document.querySelector('input[name="payment_method"]:checked');
        if (paymentRadio) {
            const label = paymentRadio.closest('label');
            const prettyName = label ? (label.querySelector('p.font-bold')?.textContent || paymentRadio.value) : paymentRadio.value;
            const payOut = document.getElementById('summary-payment');
            if (payOut) payOut.textContent = prettyName;
        }

    } catch (err) {
        console.warn('Summary update failed:', err);
    }
}

// --- Clock Picker Logic ---
let clockView = 'hours'; // 'hours' or 'minutes'
let selectedHour = 9;
let selectedMinute = 0;
let currentPeriod = 'AM';

function openClockPickerModal() {
    const modal = document.getElementById('clock-picker-modal');
    if (modal) {
        modal.classList.remove('hidden');
        // Parse current time from input if available
        const currentVal = document.getElementById('booking_time').value;
        if (currentVal) {
            const parts = currentVal.split(' ');
            if (parts.length === 2) {
                const timeParts = parts[0].split(':');
                selectedHour = parseInt(timeParts[0], 10) || 9;
                selectedMinute = parseInt(timeParts[1], 10) || 0;
                setClockPeriod(parts[1] === 'PM' ? 'PM' : 'AM');
            }
        }
        switchClockView('hours');
    }
}

function closeClockPickerModal() {
    const modal = document.getElementById('clock-picker-modal');
    if (modal) {
        modal.classList.add('hidden');
    }
}

function switchClockView(view) {
    clockView = view;
    drawClockFace();
}

function setClockPeriod(period) {
    currentPeriod = period;
    const amBtn = document.getElementById('btn-period-am');
    const pmBtn = document.getElementById('btn-period-pm');
    if (amBtn && pmBtn) {
        if (period === 'AM') {
            amBtn.className = 'px-2.5 py-1 text-xs font-black rounded-lg transition-all bg-brand-yellow text-brand-dark shadow-md focus:outline-none';
            pmBtn.className = 'px-2.5 py-1 text-xs font-black rounded-lg transition-all text-gray-400 hover:text-white focus:outline-none';
        } else {
            pmBtn.className = 'px-2.5 py-1 text-xs font-black rounded-lg transition-all bg-brand-yellow text-brand-dark shadow-md focus:outline-none';
            amBtn.className = 'px-2.5 py-1 text-xs font-black rounded-lg transition-all text-gray-400 hover:text-white focus:outline-none';
        }
    }
}

function selectClockNumber(val, angle) {
    if (clockView === 'hours') {
        selectedHour = val;
        document.getElementById('clock-display-hours').textContent = String(val).padStart(2, '0');
        document.getElementById('clock-hand').style.transform = `translate(-50%, 0) rotate(${angle}deg)`;
        
        // Auto-switch to minutes after a short delay
        setTimeout(() => {
            switchClockView('minutes');
        }, 300);
    } else {
        selectedMinute = val;
        document.getElementById('clock-display-minutes').textContent = String(val).padStart(2, '0');
        document.getElementById('clock-hand').style.transform = `translate(-50%, 0) rotate(${angle}deg)`;
    }
    
    drawClockFace();
}

function drawClockFace() {
    const container = document.getElementById('clock-numbers');
    if (!container) return;
    container.innerHTML = '';
    const isHours = clockView === 'hours';
    const radius = 88; // radius for numbers placement
    
    // Update header styling
    document.getElementById('clock-display-hours').className = isHours ? 'text-5xl font-black text-brand-yellow hover:opacity-80 transition-opacity font-mono focus:outline-none' : 'text-5xl font-black text-gray-400 hover:text-white transition-colors font-mono focus:outline-none';
    document.getElementById('clock-display-minutes').className = !isHours ? 'text-5xl font-black text-brand-yellow hover:opacity-80 transition-opacity font-mono focus:outline-none' : 'text-5xl font-black text-gray-400 hover:text-white transition-colors font-mono focus:outline-none';
    
    document.getElementById('clock-display-hours').textContent = String(selectedHour).padStart(2, '0');
    document.getElementById('clock-display-minutes').textContent = String(selectedMinute).padStart(2, '0');

    let currentAngle = 0;

    for (let i = 1; i <= 12; i++) {
        const val = isHours ? i : (i === 12 ? 0 : i * 5);
        const displayVal = isHours ? i : String(val).padStart(2, '0');
        const angle = i * 30; 
        const rad = angle * (Math.PI / 180);
        
        const x = radius * Math.sin(rad);
        const y = -radius * Math.cos(rad);
        
        const numBtn = document.createElement('button');
        numBtn.type = 'button';
        numBtn.className = 'absolute w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-all focus:outline-none z-20';
        numBtn.style.left = `calc(50% + ${x}px - 16px)`;
        numBtn.style.top = `calc(50% + ${y}px - 16px)`;
        numBtn.textContent = displayVal;
        
        const currentActive = isHours ? selectedHour : selectedMinute;
        if (currentActive === val) {
            numBtn.className += ' bg-brand-yellow text-brand-dark shadow-md font-black scale-110';
            currentAngle = angle;
        } else {
            numBtn.className += ' text-white hover:bg-white/10';
        }
        
        numBtn.onclick = function(e) {
            e.preventDefault();
            selectClockNumber(val, angle);
        };
        container.appendChild(numBtn);
    }
    
    // Set clock hand angle
    document.getElementById('clock-hand').style.transform = `translate(-50%, 0) rotate(${currentAngle}deg)`;
}

function confirmClockTime() {
    const formattedHour = String(selectedHour).padStart(2, '0');
    const formattedMinute = String(selectedMinute).padStart(2, '0');
    const timeStr = `${formattedHour}:${formattedMinute} ${currentPeriod}`;
    
    const input = document.getElementById('booking_time');
    if (input) {
        input.value = timeStr;
        if (typeof updateStepProgress === 'function') {
            updateStepProgress(2);
        }
    }
    closeClockPickerModal();
}

function openBookingModalWithService(serviceId) {
    openBookingModal();
    setTimeout(() => {
        const radio = document.querySelector(`input[name="service_id"][value="${serviceId}"]`);
        if (radio) {
            radio.checked = true;
            if (typeof updateStepProgress === 'function') {
                updateStepProgress(1);
            }
        }
    }, 100);
}

function updatePaymentUI() {
    const selectedPay = document.querySelector('input[name="payment_method"]:checked');
    const cardInfo = document.getElementById('demo-card-info');
    if (cardInfo) {
        if (selectedPay && selectedPay.value === 'card') {
            cardInfo.classList.remove('hidden');
            cardInfo.style.display = 'block';
        } else {
            cardInfo.classList.add('hidden');
            cardInfo.style.display = 'none';
        }
    }
    if (typeof updateStepProgress === 'function') {
        updateStepProgress(4);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    setTimeout(updatePaymentUI, 50);
});
</script>
@endsection
