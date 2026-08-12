@extends('layouts.main')

@section('content')
    <!-- Page Header -->
    <div class="relative py-24 bg-[#111111] overflow-hidden">
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-0 right-0 w-96 h-96 bg-brand-yellow/10 rounded-full blur-3xl -mr-20 -mt-20"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl -ml-20 -mb-20"></div>
        </div>
        <div class="container mx-auto px-4 text-center relative z-10">
            <!-- Breadcrumb -->
            <div class="flex items-center justify-center gap-2 mb-10 text-xs md:text-sm font-semibold tracking-wider" data-aos="fade-down">
                <a href="{{ route('home') }}" class="text-gray-400 hover:text-brand-yellow transition-colors flex items-center gap-1.5">
                    <i class="fa-solid fa-house"></i> HOME
                </a>
                <i class="fa-solid fa-chevron-right text-[#D4AF37]/50 text-[10px]"></i>
                <span class="text-brand-yellow uppercase">SERVICES</span>
            </div>

            <p class="text-brand-yellow text-xs md:text-sm font-bold tracking-[0.3em] uppercase mb-4" data-aos="fade-down">Fixify Expertise</p>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white tracking-tight mb-5 leading-tight" style="font-family: 'Poppins', sans-serif;" data-aos="fade-down" data-aos-delay="100">
                Explore Expert <span class="gradient-text">Home Services</span>
            </h1>
            <p class="text-base md:text-lg text-gray-300 font-medium max-w-2xl mx-auto leading-relaxed mb-8" data-aos="fade-up" data-aos-delay="200">
                Fast, reliable, and verified solutions for every repair, maintenance, and cleaning task in your home.
            </p>

            <!-- Quick Stats -->
            <div class="flex flex-wrap items-center justify-center gap-4 md:gap-10" data-aos="fade-up" data-aos-delay="250">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center border border-white/10">
                        <i class="fa-solid fa-user-check text-brand-yellow text-xs"></i>
                    </div>
                    <div class="text-left">
                        <p class="text-sm font-bold text-white leading-tight">120+</p>
                        <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Verified Pros</p>
                    </div>
                </div>
                <div class="w-px h-8 bg-white/10 hidden md:block"></div>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center border border-white/10">
                        <i class="fa-solid fa-briefcase text-brand-yellow text-xs"></i>
                    </div>
                    <div class="text-left">
                        <p class="text-sm font-bold text-white leading-tight">8+</p>
                        <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">Services</p>
                    </div>
                </div>
                <div class="w-px h-8 bg-white/10 hidden md:block"></div>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center border border-white/10">
                        <i class="fa-solid fa-star text-brand-yellow text-xs"></i>
                    </div>
                    <div class="text-left">
                        <p class="text-sm font-bold text-white leading-tight">4.9/5</p>
                        <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">1,200+ Reviews</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Services Discovery Section -->
    <section id="services" class="pt-2 pb-24" style="background-color: #fcfcfc;">
        <div class="container mx-auto px-4">
            
            <!-- Premium Discovery Panel -->
            <div class="discovery-panel" data-aos="fade-up">
                <form action="{{ route('services') }}" method="GET">
                    <div class="category-orbit">
                        <a href="{{ route('workers') }}" class="category-item active">
                            <div class="category-icon-box"><i class="fa-solid fa-border-all"></i></div>
                            <span class="category-label">All Services</span>
                        </a>
                        <a href="{{ route('workers', ['category' => 'Electrician']) }}" class="category-item">
                            <div class="category-icon-box"><i class="fa-solid fa-bolt"></i></div>
                            <span class="category-label">Electrical</span>
                        </a>
                        <a href="{{ route('workers', ['category' => 'Plumber']) }}" class="category-item">
                            <div class="category-icon-box"><i class="fa-solid fa-faucet-drip"></i></div>
                            <span class="category-label">Plumbing</span>
                        </a>
                        <a href="{{ route('workers', ['category' => 'Carpenter']) }}" class="category-item">
                            <div class="category-icon-box"><i class="fa-solid fa-hammer"></i></div>
                            <span class="category-label">Carpentry</span>
                        </a>
                        <a href="{{ route('workers', ['category' => 'Painter']) }}" class="category-item">
                            <div class="category-icon-box"><i class="fa-solid fa-paint-roller"></i></div>
                            <span class="category-label">Painting</span>
                        </a>
                        <a href="{{ route('workers', ['category' => 'AC Technician']) }}" class="category-item disabled" title="Coming Soon" onclick="event.preventDefault();">
                            <div class="coming-soon-badge">Coming Soon</div>
                            <div class="category-icon-box"><i class="fa-solid fa-snowflake"></i></div>
                            <span class="category-label">AC Repair</span>
                        </a>
                        <a href="{{ route('workers', ['category' => 'Home Cleaning']) }}" class="category-item">
                            <div class="category-icon-box"><i class="fa-solid fa-broom"></i></div>
                            <span class="category-label">Home Cleaning</span>
                        </a>
                        <a href="{{ route('workers', ['category' => 'Washing Machine Repair']) }}" class="category-item disabled" title="Coming Soon" onclick="event.preventDefault();">
                            <div class="coming-soon-badge">Coming Soon</div>
                            <div class="category-icon-box"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                            <span class="category-label">Washing Machine</span>
                        </a>
                        <a href="{{ route('workers', ['category' => 'Movers & Packers']) }}" class="category-item">
                            <div class="category-icon-box"><i class="fa-solid fa-truck"></i></div>
                            <span class="category-label">Movers & Packers</span>
                        </a>
                    </div>
                    
                    <div class="lux-search-bar">
                        <i class="fa-solid fa-magnifying-glass lux-search-icon"></i>
                        <input type="text" name="search" class="lux-input" placeholder="What service are you looking for today?" value="{{ $search ?? '' }}">
                        <button type="submit" class="lux-btn">Search</button>
                    </div>
                </form>
            </div>

            <!-- Elite Services Grid -->
            <div class="service-grid-elite">
                @php
                    $allServices = [
                        ['icon' => 'fa-bolt', 'title' => 'Electrician', 'desc' => 'Wiring, fuse repairs, and lighting by certified electricians.'],
                        ['icon' => 'fa-faucet-drip', 'title' => 'Plumber', 'desc' => 'Fixing leaks, new pipe installations, and sanitary works.'],
                        ['icon' => 'fa-hammer', 'title' => 'Carpenter', 'desc' => 'High-quality woodwork, furniture repair, and cabinetry.'],
                        ['icon' => 'fa-paint-roller', 'title' => 'Painter', 'desc' => 'Interior and exterior wall painting with flawless finishing.'],
                        ['icon' => 'fa-broom', 'title' => 'Home Cleaning', 'desc' => 'Professional deep cleaning for a spotless home.'],
                        ['icon' => 'fa-truck', 'title' => 'Movers & Packers', 'desc' => 'Safe and reliable packing and moving services.'],
                        ['icon' => 'fa-snowflake', 'title' => 'AC Technician', 'desc' => 'Expert AC installation, repair, and maintenance services.'],
                        ['icon' => 'fa-screwdriver-wrench', 'title' => 'Washing Machine Repair', 'desc' => 'Expert repairs for all washing machine brands and models.']
                    ];
                    
                    // Filter services if search is present
                    $services = collect($allServices);
                    if (isset($search) && trim($search) !== '') {
                        $searchTerm = strtolower(trim($search));
                        $services = $services->filter(function($s) use ($searchTerm) {
                            return str_contains(strtolower($s['title']), $searchTerm) || str_contains(strtolower($s['desc']), $searchTerm);
                        });
                    }
                @endphp

                @if($services->count() > 0)
                    @foreach($services as $index => $s)
                        @php
                            $isComingSoon = in_array($s['title'], ['AC Technician', 'Washing Machine Repair']);
                        @endphp
                        <div class="service-card-elite {{ $isComingSoon ? 'disabled' : '' }}" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                            @if($isComingSoon)
                                <div class="coming-soon-badge">Coming Soon</div>
                            @endif
                            <div class="service-icon-wrapper">
                                <i class="fa-solid {{ $s['icon'] }}"></i>
                            </div>
                            <h3>{{ $s['title'] }}</h3>
                            <p>{{ $s['desc'] }}</p>
                            @if(!$isComingSoon)
                                <a href="{{ route('workers', ['category' => $s['title']]) }}" class="service-link-btn">
                                    Find Experts <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            @else
                                <div class="service-link-btn" style="background:#9ca3af; cursor:not-allowed; pointer-events:none;">
                                    Coming Soon <i class="fa-solid fa-hourglass-half"></i>
                                </div>
                            @endif
                        </div>
                    @endforeach
                @else
                    <div style="grid-column: 1 / -1; text-align: center; padding: 100px 0;">
                        <i class="fa-solid fa-search" style="font-size: 4rem; color: #ddd; margin-bottom: 20px;"></i>
                        <h3>No services found</h3>
                        <p style="color: #888;">Try searching for a different service.</p>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection