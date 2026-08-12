@extends('layouts.main')

@section('content')


    <!-- NEW HERO SECTION -->
    <section class="relative min-h-screen flex items-center justify-center pt-20 overflow-hidden"
        style="background-color: #111111;">
        <!-- Background Image with Gradient Overlay -->
        <div class="absolute inset-0 z-0">
            <!-- Realistic home interior background image -->
            <img src="{{ asset('picture/Header.png') }}" alt="Home Interior" class="w-full h-full object-cover">
            <!-- Semi-transparent dark overlay for perfect balance of image visibility and text contrast -->
            <div class="absolute inset-0 bg-black/60"></div>
        </div>

        <div
            class="container max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 flex flex-col items-center text-center w-full h-full py-12 md:py-24">

            <!-- Center Content -->
            <div class="w-full max-w-4xl flex flex-col justify-center items-center" data-aos="fade-up"
                data-aos-duration="1000">
                <h1 class="text-5xl md:text-7xl font-extrabold text-white leading-tight mb-6 tracking-tight drop-shadow-lg"
                    style="font-family: 'Poppins', sans-serif;">
                    Ghar Behtar. <br />
                    <span class="gradient-text drop-shadow-md">Zindagi Asaan.</span>
                </h1>
                <p class="text-lg md:text-xl text-gray-200 mb-10 max-w-2xl font-medium leading-relaxed drop-shadow-md"
                    style="font-family: 'Poppins', sans-serif;">
                    Connect instantly with verified cleaners, painters, electricians, plumbers, and general helpers in your
                    area. Professional services, just a click away.
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-wrap justify-center items-center gap-4">
                    <a href="{{ route('workers') }}"
                        class="gradient-bg text-white px-8 py-4 rounded-full font-semibold text-lg shadow-lg shadow-brand-yellow/30 hover:shadow-brand-yellow/50 hover:-translate-y-1 transition-all"
                        style="text-decoration: none;">
                        Find Experts
                    </a>
                    <a href="#near-me"
                        class="text-white border border-white/30 bg-white/5 backdrop-blur-sm hover:bg-white/10 px-8 py-4 rounded-full font-semibold text-lg transition-all flex items-center gap-2"
                        style="text-decoration: none;" onclick="document.getElementById('near-me')?.scrollIntoView({behavior: 'smooth'}); setTimeout(() => document.getElementById('home-search-area')?.focus(), 500);">
                        <i class="fa-solid fa-location-dot text-[#D4AF37]"></i> Near Me
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Feature Highlights -->
    <section class="features">
        <div class="container">
            <div class="features-grid">
                <div class="feature-box" data-aos="fade-up" data-aos-delay="100">
                    <div class="icon-box">
                        <i class="fa-solid fa-medal"></i>
                    </div>
                    <h3>Professional Expertise</h3>
                    <p style="font-family: 'Poppins', sans-serif;">Our workers are highly skilled and vetted professionals
                        ensuring top-notch service quality for every job.</p>
                </div>
                <div class="feature-box" data-aos="fade-up" data-aos-delay="200">
                    <div class="icon-box">
                        <i class="fa-solid fa-handshake"></i>
                    </div>
                    <h3>Reliable Service</h3>
                    <p style="font-family: 'Poppins', sans-serif;">We prioritize punctuality and trust. Count on us to be
                        there when you need us, every single time.</p>
                </div>
                <div class="feature-box" data-aos="fade-up" data-aos-delay="300">
                    <div class="icon-box">
                        <i class="fa-solid fa-tags"></i>
                    </div>
                    <h3>Affordable Rates</h3>
                    <p style="font-family: 'Poppins', sans-serif;">Transparent pricing with no hidden costs. Get premium
                        services at competitive market rates.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- PREMIUM SERVICES VIDEO SECTION -->
    <section class="pt-24 pb-12 bg-[#FAFAFA]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 relative" data-aos="fade-down">
                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                    <div class="w-40 h-40 md:w-64 md:h-64 bg-gradient-to-br from-[#D4AF37]/10 via-transparent to-transparent rounded-full blur-3xl"></div>
                </div>
                <div class="relative z-10 inline-flex items-center gap-4 mb-8">
                    <div class="hidden sm:flex items-center">
                        <div class="h-px w-12 md:w-20 bg-gradient-to-r from-transparent to-[#D4AF37]/60"></div>
                    </div>
                    <div class="inline-flex items-center gap-3 bg-gradient-to-r from-white via-[#FFFDF5] to-white px-7 py-2.5 rounded-full shadow-lg shadow-[#D4AF37]/10 border border-[#D4AF37]/20 backdrop-blur-sm">
                        <div class="relative flex h-2.5 w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#D4AF37] opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-[#D4AF37]"></span>
                        </div>
                        <span class="text-[11px] md:text-xs font-black tracking-[0.2em] text-[#8B6914] uppercase">Premium Categories</span>
                        <i class="fa-solid fa-crown text-[#D4AF37] text-xs -rotate-12"></i>
                    </div>
                    <div class="hidden sm:flex items-center">
                        <div class="h-px w-12 md:w-20 bg-gradient-to-l from-transparent to-[#D4AF37]/60"></div>
                    </div>
                </div>
                <div class="relative z-10">
                    <h2 class="text-4xl md:text-6xl font-black mb-6 leading-[1.05]" style="font-family: 'Poppins', sans-serif;" data-aos="fade-down">
                        <span class="text-[#111111] relative inline-block">
                            Our
                            <span class="absolute -top-3 -right-6 text-[10px] font-black text-[#D4AF37] tracking-widest rotate-12 border-2 border-[#D4AF37]/40 px-2 py-0.5 rounded-full">BEST</span>
                        </span>
                        <span class="mx-2 md:mx-4 inline-flex items-center justify-center align-middle">
                            <span class="w-10 h-10 md:w-14 md:h-14 rounded-2xl bg-gradient-to-br from-[#111111] via-gray-800 to-[#D4AF37] shadow-xl shadow-[#D4AF37]/25 flex items-center justify-center -rotate-6">
                                <i class="fa-solid fa-wrench text-white text-base md:text-2xl rotate-6"></i>
                            </span>
                        </span>
                        <span class="bg-gradient-to-br from-[#D4AF37] via-[#F0CC4D] to-[#B8960F] bg-clip-text text-transparent italic drop-shadow-sm">Premium</span>
                        <br class="sm:hidden">
                        <span class="text-[#111111] relative">
                            Services
                            <svg class="absolute -bottom-3 left-1/2 -translate-x-1/2 w-32 md:w-44 h-3 hidden sm:block" viewBox="0 0 200 12" preserveAspectRatio="none" fill="none">
                                <path d="M2 6 Q50 0 100 6 T198 6" stroke="url(#underlineGrad)" stroke-width="3" stroke-linecap="round"/>
                                <path d="M2 6 Q50 12 100 6 T198 6" stroke="url(#underlineGrad2)" stroke-width="1.5" stroke-linecap="round" opacity="0.5"/>
                                <defs>
                                    <linearGradient id="underlineGrad" x1="0" y1="0" x2="200" y2="0">
                                        <stop offset="0%" stop-color="#D4AF37" stop-opacity="0"/>
                                        <stop offset="50%" stop-color="#D4AF37"/>
                                        <stop offset="100%" stop-color="#D4AF37" stop-opacity="0"/>
                                    </linearGradient>
                                    <linearGradient id="underlineGrad2" x1="0" y1="0" x2="200" y2="0">
                                        <stop offset="0%" stop-color="#F0CC4D" stop-opacity="0"/>
                                        <stop offset="50%" stop-color="#F0CC4D"/>
                                        <stop offset="100%" stop-color="#F0CC4D" stop-opacity="0"/>
                                    </linearGradient>
                                </defs>
                            </svg>
                        </span>
                    </h2>
                </div>
                <div class="relative z-10 flex items-center justify-center gap-4 mb-6">
                    <div class="flex -space-x-2">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#111111] to-[#D4AF37] border-2 border-white flex items-center justify-center shadow-md">
                            <i class="fa-solid fa-user text-white text-[10px]"></i>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[#D4AF37] to-[#F0CC4D] border-2 border-white flex items-center justify-center shadow-md">
                            <i class="fa-solid fa-user text-white text-[10px]"></i>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-gray-700 to-[#111111] border-2 border-white flex items-center justify-center shadow-md">
                            <i class="fa-solid fa-user text-white text-[10px]"></i>
                        </div>
                    </div>
                    <div class="flex items-center gap-1">
                        <i class="fa-solid fa-star text-[#D4AF37] text-xs"></i>
                        <i class="fa-solid fa-star text-[#D4AF37] text-xs"></i>
                        <i class="fa-solid fa-star text-[#D4AF37] text-xs"></i>
                        <i class="fa-solid fa-star text-[#D4AF37] text-xs"></i>
                        <i class="fa-solid fa-star text-[#D4AF37] text-xs"></i>
                        <span class="text-xs font-bold text-gray-600 ml-1">4.9/5</span>
                    </div>
                </div>
                <p class="relative z-10 text-base md:text-lg text-gray-600 max-w-2xl mx-auto leading-relaxed" style="font-family: 'Poppins', sans-serif;" data-aos="fade-up" data-aos-delay="200">
                    Experience <span class="text-[#D4AF37] font-bold">top-notch professional</span> home services tailored for your convenience.
                </p>
            </div>

            <div class="bg-white rounded-[1.8rem] shadow-xl overflow-hidden flex flex-col md:flex-row border border-gray-100"
                data-aos="zoom-in" data-aos-duration="1000">
                <!-- Left Side Video (60%) -->
                <div class="w-full md:w-3/5 relative bg-gray-900 h-72 sm:h-96 md:h-auto min-h-[400px]">
                    <video id="service-video"
                        class="absolute inset-0 w-full h-full object-cover transition-opacity duration-500" autoplay loop
                        muted playsinline>
                        <source src="{{ asset('video/Homeclean.mp4') }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                    <!-- Overlay for premium feel -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 sm:bottom-8 sm:left-8 text-white z-10">
                        <h3 id="video-title" class="text-2xl sm:text-3xl font-bold mb-2 text-brand-yellow drop-shadow-xl">Home Cleaning
                        </h3>
                        <p id="video-desc" class="text-white text-sm sm:text-lg font-medium drop-shadow-lg">Professional deep cleaning
                            for a spotless home.</p>
                    </div>
                </div>

                <!-- Right Side Services List (40%) -->
                <div class="w-full md:w-2/5 p-4 sm:p-6 md:p-8 flex flex-col bg-[#FAF9F6]">
                    <div class="services-scroll-container" style="flex: 1; overflow-y: auto; max-height: 400px; padding-right: 8px; scrollbar-width: thin; scrollbar-color: #D4AF37 #f3f4f6;">
                        <a href="{{ route('services.home-cleaning') }}"
                            class="service-btn group flex items-center justify-between p-4 sm:p-5 rounded-2xl transition-all duration-300 active-service gradient-bg text-white shadow-xl shadow-brand-yellow/20 scale-[1.02] mb-3"
                            data-video="{{ asset('video/Homeclean.mp4') }}" data-title="Home Cleaning"
                            data-desc="Professional deep cleaning for a spotless home.">
                            <div class="flex items-center gap-3 sm:gap-4">
                                <div
                                    class="w-10 h-10 sm:w-12 sm:h-12 rounded-full flex items-center justify-center bg-white/20 group-hover:bg-white/30 transition-colors">
                                    <i class="fa-solid fa-broom text-lg sm:text-xl"></i>
                                </div>
                                <span class="font-semibold text-base sm:text-lg">Home Cleaning</span>
                            </div>
                            <i class="fa-solid fa-chevron-right opacity-100"></i>
                        </a>

                        <a href="{{ route('services.painter') }}"
                            class="service-btn group flex items-center justify-between p-4 sm:p-5 rounded-2xl transition-all duration-300 bg-gray-50 text-gray-700 hover:bg-gray-100 hover:scale-[1.02] mb-3"
                            data-video="{{ asset('video/Painter.mp4') }}" data-title="Painter"
                            data-desc="Transform your space with expert painting services.">
                            <div class="flex items-center gap-3 sm:gap-4">
                                <div
                                    class="w-10 h-10 sm:w-12 sm:h-12 rounded-full flex items-center justify-center bg-white shadow-sm group-hover:bg-brand-yellow group-hover:text-white transition-colors text-brand-dark">
                                    <i class="fa-solid fa-paint-roller text-lg sm:text-xl"></i>
                                </div>
                                <span class="font-semibold text-base sm:text-lg">Painter</span>
                            </div>
                            <i class="fa-solid fa-chevron-right opacity-0 group-hover:opacity-100 transition-opacity"></i>
                        </a>

                        <a href="{{ route('services.carpenter') }}"
                            class="service-btn group flex items-center justify-between p-4 sm:p-5 rounded-2xl transition-all duration-300 bg-gray-50 text-gray-700 hover:bg-gray-100 hover:scale-[1.02] mb-3"
                            data-video="{{ asset('video/Carpenter.mp4') }}" data-title="Carpenter"
                            data-desc="Custom woodwork and furniture repair.">
                            <div class="flex items-center gap-3 sm:gap-4">
                                <div
                                    class="w-10 h-10 sm:w-12 sm:h-12 rounded-full flex items-center justify-center bg-white shadow-sm group-hover:bg-brand-yellow group-hover:text-white transition-colors text-brand-dark">
                                    <i class="fa-solid fa-hammer text-lg sm:text-xl"></i>
                                </div>
                                <span class="font-semibold text-base sm:text-lg">Carpenter</span>
                            </div>
                            <i class="fa-solid fa-chevron-right opacity-0 group-hover:opacity-100 transition-opacity"></i>
                        </a>

                        <a href="{{ route('services.plumber') }}"
                            class="service-btn group flex items-center justify-between p-4 sm:p-5 rounded-2xl transition-all duration-300 bg-gray-50 text-gray-700 hover:bg-gray-100 hover:scale-[1.02] mb-3"
                            data-video="{{ asset('video/Plumber.mp4') }}" data-title="Plumber"
                            data-desc="Reliable plumbing installations and quick leak fixes.">
                            <div class="flex items-center gap-3 sm:gap-4">
                                <div
                                    class="w-10 h-10 sm:w-12 sm:h-12 rounded-full flex items-center justify-center bg-white shadow-sm group-hover:bg-brand-yellow group-hover:text-white transition-colors text-brand-dark">
                                    <i class="fa-solid fa-wrench text-lg sm:text-xl"></i>
                                </div>
                                <span class="font-semibold text-base sm:text-lg">Plumber</span>
                            </div>
                            <i class="fa-solid fa-chevron-right opacity-0 group-hover:opacity-100 transition-opacity"></i>
                        </a>

                        <a href="{{ route('services.electrician') }}"
                            class="service-btn group flex items-center justify-between p-4 sm:p-5 rounded-2xl transition-all duration-300 bg-gray-50 text-gray-700 hover:bg-gray-100 hover:scale-[1.02] mb-3"
                            data-video="{{ asset('video/Elecrician.mp4') }}" data-title="Electrician"
                            data-desc="Safe and certified electrical repairs and wiring.">
                            <div class="flex items-center gap-3 sm:gap-4">
                                <div
                                    class="w-10 h-10 sm:w-12 sm:h-12 rounded-full flex items-center justify-center bg-white shadow-sm group-hover:bg-brand-yellow group-hover:text-white transition-colors text-brand-dark">
                                    <i class="fa-solid fa-bolt text-lg sm:text-xl"></i>
                                </div>
                                <span class="font-semibold text-base sm:text-lg">Electrician</span>
                            </div>
                            <i class="fa-solid fa-chevron-right opacity-0 group-hover:opacity-100 transition-opacity"></i>
                        </a>

                        <a href="{{ route('services.movers-packers') }}"
                            class="service-btn group flex items-center justify-between p-4 sm:p-5 rounded-2xl transition-all duration-300 bg-gray-50 text-gray-700 hover:bg-gray-100 hover:scale-[1.02] mb-3"
                            data-video="{{ asset('video/Moveon.mp4') }}" data-title="Movers & Packers"
                            data-desc="Safe and reliable packing and moving services.">
                            <div class="flex items-center gap-3 sm:gap-4">
                                <div
                                    class="w-10 h-10 sm:w-12 sm:h-12 rounded-full flex items-center justify-center bg-white shadow-sm group-hover:bg-brand-yellow group-hover:text-white transition-colors text-brand-dark">
                                    <i class="fa-solid fa-truck text-lg sm:text-xl"></i>
                                </div>
                                <span class="font-semibold text-base sm:text-lg">Movers & Packers</span>
                            </div>
                            <i class="fa-solid fa-chevron-right opacity-0 group-hover:opacity-100 transition-opacity"></i>
                        </a>

                        <div
                            class="service-btn flex items-center justify-between p-4 sm:p-5 rounded-2xl transition-all duration-300 bg-gray-200 text-gray-500 cursor-not-allowed opacity-70 mb-3">
                            <div class="flex items-center gap-3 sm:gap-4">
                                <div
                                    class="w-10 h-10 sm:w-12 sm:h-12 rounded-full flex items-center justify-center bg-gray-300 text-gray-500 shadow-sm">
                                    <i class="fa-solid fa-snowflake text-lg sm:text-xl"></i>
                                </div>
                                <div>
                                    <span class="font-semibold text-base sm:text-lg">AC Technician</span>
                                    <small class="text-amber-600 text-xs block mt-1">(Coming Soon)</small>
                                </div>
                            </div>
                            <i class="fa-solid fa-chevron-right opacity-30"></i>
                        </div>

                        <div
                            class="service-btn flex items-center justify-between p-4 sm:p-5 rounded-2xl transition-all duration-300 bg-gray-200 text-gray-500 cursor-not-allowed opacity-70 mb-3">
                            <div class="flex items-center gap-3 sm:gap-4">
                                <div
                                    class="w-10 h-10 sm:w-12 sm:h-12 rounded-full flex items-center justify-center bg-gray-300 text-gray-500 shadow-sm">
                                    <i class="fa-solid fa-screwdriver-wrench text-lg sm:text-xl"></i>
                                </div>
                                <div>
                                    <span class="font-semibold text-base sm:text-lg">Washing Machine Repair</span>
                                    <small class="text-amber-600 text-xs block mt-1">(Coming Soon)</small>
                                </div>
                            </div>
                            <i class="fa-solid fa-chevron-right opacity-30"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const buttons = document.querySelectorAll('.service-btn');
            const video = document.getElementById('service-video');
            const title = document.getElementById('video-title');
            const desc = document.getElementById('video-desc');

            buttons.forEach(button => {
                button.addEventListener('mouseenter', function () {
                    if (this.classList.contains('active-service') || !this.hasAttribute('data-video')) return;

                    // Remove active classes from all
                    buttons.forEach(btn => {
                        if (btn.hasAttribute('data-video')) {
                            btn.classList.remove('active-service', 'gradient-bg', 'text-white', 'shadow-xl', 'shadow-brand-yellow/20', 'scale-[1.02]');
                            btn.classList.add('bg-gray-50', 'text-gray-700');
                            btn.querySelector('.fa-chevron-right').classList.remove('opacity-100');
                            btn.querySelector('.fa-chevron-right').classList.add('opacity-0', 'group-hover:opacity-100');

                            const iconContainer = btn.querySelector('div > div');
                            if (iconContainer) {
                                iconContainer.classList.remove('bg-white/20', 'group-hover:bg-white/30');
                                iconContainer.classList.add('bg-white', 'text-brand-dark', 'group-hover:bg-brand-yellow', 'group-hover:text-white');
                            }
                        }
                    });

                    // Add active classes to current
                    this.classList.remove('bg-gray-50', 'text-gray-700');
                    this.classList.add('active-service', 'gradient-bg', 'text-white', 'shadow-xl', 'shadow-brand-yellow/20', 'scale-[1.02]');
                    this.querySelector('.fa-chevron-right').classList.remove('opacity-0', 'group-hover:opacity-100');
                    this.querySelector('.fa-chevron-right').classList.add('opacity-100');

                    const iconContainer = this.querySelector('div > div');
                    if (iconContainer) {
                        iconContainer.classList.remove('bg-white', 'text-brand-dark', 'group-hover:bg-brand-yellow', 'group-hover:text-white');
                        iconContainer.classList.add('bg-white/20', 'group-hover:bg-white/30');
                    }

                    // Update video and text
                    const newSrc = this.getAttribute('data-video');
                    if (video && video.getAttribute('src') !== newSrc) {
                        video.style.opacity = 0;
                        setTimeout(() => {
                            video.setAttribute('src', newSrc);
                            video.load();
                            video.play();
                            title.textContent = this.getAttribute('data-title');
                            desc.textContent = this.getAttribute('data-desc');
                            video.style.opacity = 1;
                        }, 300);
                    }
                });
            });
        });

        // Stats Counter Animation
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.querySelectorAll('.counter').forEach(el => {
                        const target = parseFloat(el.dataset.target);
                        const decimals = parseInt(el.dataset.decimals || 0);
                        let count = 0;
                        const duration = 2000;
                        const frameDuration = 1000 / 60;
                        const totalFrames = Math.round(duration / frameDuration);
                        const increment = target / totalFrames;

                        const timer = setInterval(() => {
                            count += increment;
                            if (count >= target) {
                                el.innerText = target.toLocaleString(undefined, { minimumFractionDigits: decimals });
                                clearInterval(timer);
                            } else {
                                el.innerText = count.toLocaleString(undefined, { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
                            }
                        }, frameDuration);
                    });
                    statsObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.counter').forEach(c => statsObserver.observe(c.closest('section')));

        // Initialize AOS in case it's not done elsewhere
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 800,
                once: true,
                offset: 100
            });
        }
    </script>

    <!-- Strong Call-to-Action -->
    <!-- Enhanced High-Vibe Emergency Section -->
    <section class="py-24 bg-white overflow-x-hidden overflow-hidden">
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8">
            <div class="relative group w-full max-w-full">
                <!-- Animated Border Glow -->
                <div
                    class="absolute -inset-1 bg-gradient-to-r from-brand-yellow via-orange-500 to-brand-yellow rounded-[4rem] blur opacity-25 group-hover:opacity-50 transition duration-1000 group-hover:duration-200 animate-gradient-x">
                </div>

                <div
                    class="relative overflow-hidden bg-[#0A0A0A] rounded-[3.5rem] p-6 sm:p-10 md:p-12 lg:p-24 shadow-2xl flex flex-col lg:flex-row items-center justify-between gap-8 sm:gap-12 lg:gap-16 border border-white/5 w-full max-w-full">

                    <!-- Floating Service Icons Decor -->
                    <div class="absolute top-10 right-10 opacity-10 blur-sm pointer-events-none">
                        <i class="fa-solid fa-screwdriver-wrench text-6xl sm:text-8xl text-brand-yellow rotate-12"></i>
                    </div>
                    <div class="absolute bottom-10 left-10 opacity-10 blur-sm pointer-events-none">
                        <i class="fa-solid fa-plug text-6xl sm:text-8xl text-brand-yellow -rotate-12"></i>
                    </div>

                    <div class="relative z-10 flex-1 text-center lg:text-left min-w-0 w-full">
                        <!-- High-Vibe Badge -->
                        <div class="inline-flex items-center gap-2 sm:gap-4 bg-white/5 backdrop-blur-xl px-3 sm:px-6 py-2 sm:py-3 rounded-full border border-white/10 mb-6 sm:mb-10 shadow-inner group/badge max-w-full flex-wrap justify-center"
                            data-aos="fade-down">
                            <i class="fa-solid fa-bell animate-shake text-sm sm:text-base" style="color: #D4AF37;"></i>
                            <span class="relative flex h-2.5 w-2.5 sm:h-3 sm:w-3 flex-shrink-0">
                                <span
                                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-yellow opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2.5 w-2.5 sm:h-3 sm:w-3 bg-brand-yellow flex-shrink-0"></span>
                            </span>
                            <span class="text-[10px] sm:text-sm font-black text-white/90 tracking-[0.15em] sm:tracking-[0.3em] uppercase break-words"
                                style="font-family: 'Poppins', sans-serif;">Urgent Madad Chahiye?</span>
                        </div>

                        <h2 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-black mb-4 sm:mb-8 leading-[1.1] tracking-tight text-transparent bg-clip-text bg-gradient-to-br from-white via-[#D4AF37] to-white/80 break-words w-full max-w-full"
                            style="font-family: 'Poppins', sans-serif; display: inline-block;" data-aos="fade-up">
                            Pareshani ki baat nahi! <br class="hidden sm:block">
                            <span class="text-brand-yellow italic">30 Minutes</span> mein hazir.
                        </h2>
                        <p class="text-base sm:text-lg md:text-2xl text-gray-400 font-medium max-w-2xl w-full mx-auto lg:mx-0 leading-relaxed break-words"
                            style="font-family: 'Poppins', sans-serif;" data-aos="fade-up" data-aos-delay="100">
                            Aap ka koi bhi kaam ho—humari mahir team har waqt tayyar hai taky aap ko sukoon milay.
                        </p>
                    </div>

                    <div class="relative z-10 shrink-0 w-full sm:w-auto max-w-full" data-aos="zoom-in" data-aos-delay="200">
                        <a href="{{ route('workers') }}"
                            class="group/btn relative inline-flex items-center justify-center w-full sm:w-auto gap-3 sm:gap-6 bg-[#0A0A0A] text-[#D4AF37] px-6 sm:px-10 md:px-14 py-4 sm:py-5 md:py-7 rounded-[1.5rem] sm:rounded-[2rem] font-black text-lg sm:text-xl md:text-2xl hover:bg-[#D4AF37] hover:text-black transition-all duration-500 shadow-[0_20px_50px_rgba(212,175,55,0.3)] border-2 border-[#D4AF37]/30 hover:border-[#D4AF37] overflow-hidden max-w-full">
                            <span class="relative z-10 flex items-center gap-2 sm:gap-4 break-words">
                                Abhi Book Karein <i
                                    class="fa-solid fa-fire-flame-curved group-hover/btn:animate-bounce transition-colors text-[#D4AF37] group-hover/btn:text-black flex-shrink-0"></i>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        @keyframes gradient-x {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        .animate-gradient-x {
            background-size: 200% 200%;
            animation: gradient-x 15s ease infinite;

            @keyframes shake {

                0%,
                100% {
                    transform: rotate(0deg);
                }

                25% {
                    transform: rotate(-10deg);
                }

                75% {
                    transform: rotate(10deg);
                }
            }

            .animate-shake {
                animation: shake 0.5s cubic-bezier(.36, .07, .19, .97) infinite;
            }
    </style>

    <!-- Immersive Near Me Discovery Section -->
    <section class="py-32 bg-[#FAF9F6] overflow-hidden relative" id="near-me">
        <!-- Decorative background elements -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-brand-yellow/5 rounded-full blur-3xl -mr-48 -mt-48"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-indigo-500/5 rounded-full blur-3xl -ml-48 -mb-48"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center mb-20" data-aos="fade-down">
                <div
                    class="inline-flex items-center gap-3 bg-white px-6 py-2 rounded-full shadow-sm border border-gray-100 mb-6">
                    <span class="relative flex h-3 w-3">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-yellow opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-brand-yellow"></span>
                    </span>
                    <span class="text-xs font-black tracking-widest text-gray-400 uppercase">Live Discovery</span>
                </div>
                <h2 class="text-5xl md:text-7xl font-black text-[#111111] leading-tight"
                    style="font-family: 'Poppins', sans-serif;">
                   Who  <span class="text-[#D4AF37] italic">Can Help </span>You<br>Nearby?
                </h2>
            </div>

            <div class="max-w-6xl mx-auto">
                <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-16">

                    <!-- Left: Original Animated Radar Visual Container -->
                    <div class="lg:w-1/2 w-full relative flex items-center justify-center py-6 overflow-hidden min-w-0" data-aos="zoom-in">
                        <div class="w-72 h-72 sm:w-[420px] sm:h-[420px] max-w-full max-h-full shrink-0 rounded-full border-2 border-[#D4AF37]/30 relative flex items-center justify-center bg-white/60 backdrop-blur-3xl shadow-[0_0_80px_rgba(212,175,55,0.15)]">
                            <!-- Pulse Rings -->
                            <div class="absolute inset-0 rounded-full border border-[#D4AF37]/20 animate-ping opacity-25"></div>
                            <div class="w-52 h-52 sm:w-72 sm:h-72 rounded-full border-2 border-[#D4AF37]/30 relative flex items-center justify-center bg-[#D4AF37]/5">
                                <div class="w-28 h-28 sm:w-40 sm:h-40 rounded-full border-2 border-[#D4AF37]/40 flex items-center justify-center bg-[#D4AF37]/10">
                                    <div class="w-14 h-14 sm:w-20 sm:h-20 rounded-full bg-gradient-to-tr from-[#111111] via-gray-900 to-[#D4AF37] shadow-2xl shadow-[#D4AF37]/40 flex flex-col items-center justify-center text-white text-xl sm:text-2xl font-bold animate-pulse">
                                        <i class="fa-solid fa-location-crosshairs text-[#D4AF37]"></i>
                                        <span class="text-[9px] font-black tracking-widest text-[#D4AF37] uppercase -mt-1">YOU</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Dynamic Radar Workers Cards Container -->
                            <div id="radar-workers-container" class="absolute inset-0 pointer-events-auto z-20">
                                <!-- Empty Initial State Prompt -->
                                <div id="radar-empty-prompt" class="absolute inset-0 flex flex-col items-center justify-center text-center p-6 bg-white/40 backdrop-blur-[2px] rounded-full transition-opacity duration-300 pointer-events-none z-30">
                                    <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-[#D4AF37] text-xl shadow-lg mb-2 animate-bounce">
                                        <i class="fa-solid fa-compass"></i>
                                    </div>
                                    <p class="text-xs font-black text-gray-800 max-w-[200px]">Select Service & Location</p>
                                    <p class="text-[10px] text-gray-500 font-medium mt-1">Click <strong>Available Workers</strong> to show workers on radar</p>
                                </div>
                            </div>

                            <!-- Scan Line -->
                            <div class="absolute inset-0 pointer-events-none overflow-hidden rounded-full z-10">
                                <div class="absolute top-1/2 left-1/2 w-[150%] h-[2px] bg-gradient-to-r from-transparent via-[#D4AF37] to-transparent -translate-x-1/2 -translate-y-1/2 animate-[spin_6s_linear_infinite]"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Content & Form -->
                    <div class="lg:w-1/2 w-full min-w-0" data-aos="fade-left">
                        <div
                            class="bg-white/40 backdrop-blur-xl p-4 sm:p-6 md:p-12 rounded-[2rem] sm:rounded-[3.5rem] border border-white shadow-2xl relative overflow-hidden overflow-x-hidden w-full max-w-full">
                            <!-- Form background decoration -->
                            <div class="absolute -bottom-10 -right-10 opacity-5">
                                <i class="fa-solid fa-map-marked-alt text-[15rem] text-[#D4AF37] rotate-12"></i>
                            </div>

                            <div class="relative z-10">
                                <h3 class="text-3xl font-black text-gray-900 mb-6"
                                    style="font-family: 'Poppins', sans-serif;">Search Area</h3>
                                <p class="text-gray-500 font-medium mb-10 leading-relaxed">System khud aapke qareeb tareen
                                    verified workers dhoond nikaaly ga. Bas apna area select karein.</p>

                                <form action="{{ route('workers') }}" method="GET" class="space-y-6" id="home-search-form">
                                    <input type="hidden" name="lat" id="home-search-lat" value="{{ request('lat') }}">
                                    <input type="hidden" name="lng" id="home-search-lng" value="{{ request('lng') }}">

                                    <div class="relative group">
                                        <div class="absolute left-6 top-1/2 -translate-y-1/2 text-[#D4AF37]">
                                            <i class="fa-solid fa-map-pin text-xl transition-transform group-focus-within:scale-110 group-focus-within:animate-bounce"></i>
                                        </div>
                                        <input type="text" name="area" id="home-search-area" value="{{ request('area') }}" placeholder="FB Area, Gulshan, DHA, Johar, Gulberg..."
                                            class="w-full pl-16 pr-8 py-6 bg-white border-2 border-gray-100 rounded-3xl focus:border-[#D4AF37] focus:outline-none focus:ring-4 focus:ring-[#D4AF37]/5 transition-all font-bold text-gray-900 shadow-sm">
                                    </div>

                                    <!-- Live GPS Status Container -->
                                    <div id="gps-status-container" class="min-h-[28px] flex items-center"></div>

                                    <!-- Quick Popular Area Chips -->
                                    <div class="flex flex-wrap items-center gap-2 pt-1 pb-2">
                                        <span class="text-xs font-bold text-gray-400 uppercase mr-1">Popular Areas:</span>
                                        <button type="button" class="area-chip px-3 py-1.5 bg-white border border-gray-200 hover:border-brand-yellow hover:text-black rounded-full text-xs font-semibold text-gray-600 transition-all" data-area="FB Area">📍 FB Area</button>
                                        <button type="button" class="area-chip px-3 py-1.5 bg-white border border-gray-200 hover:border-brand-yellow hover:text-black rounded-full text-xs font-semibold text-gray-600 transition-all" data-area="Gulberg">📍 Gulberg</button>
                                        <button type="button" class="area-chip px-3 py-1.5 bg-white border border-gray-200 hover:border-brand-yellow hover:text-black rounded-full text-xs font-semibold text-gray-600 transition-all" data-area="DHA">📍 DHA</button>
                                        <button type="button" class="area-chip px-3 py-1.5 bg-white border border-gray-200 hover:border-brand-yellow hover:text-black rounded-full text-xs font-semibold text-gray-600 transition-all" data-area="Clifton">📍 Clifton</button>
                                        <button type="button" class="area-chip px-3 py-1.5 bg-white border border-gray-200 hover:border-brand-yellow hover:text-black rounded-full text-xs font-semibold text-gray-600 transition-all" data-area="Johar Town">📍 Johar Town</button>
                                    </div>

                                    <!-- Full List CTA Container (appears after radar loads) -->
                                    <div id="full-list-cta-container" class="hidden"></div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div class="relative">
                                            <select name="category" id="home-search-category"
                                                class="w-full pl-8 pr-12 py-6 bg-white border-2 border-gray-100 rounded-3xl focus:border-[#D4AF37] focus:outline-none transition-all font-bold text-gray-900 shadow-sm appearance-none">
                                                <option value="" selected>Select service</option>
                                                <option value="Electrician" {{ request('category') == 'Electrician' ? 'selected' : '' }}>Electrician</option>
                                                <option value="Plumber" {{ request('category') == 'Plumber' ? 'selected' : '' }}>Plumber</option>
                                                <option value="Carpenter" {{ request('category') == 'Carpenter' ? 'selected' : '' }}>Carpenter</option>
                                                <option value="Painter" {{ request('category') == 'Painter' ? 'selected' : '' }}>Painter</option>
                                                <option value="Home Cleaning" {{ request('category') == 'Home Cleaning' ? 'selected' : '' }}>Home Cleaning</option>
                                                <option value="Movers & Packers" {{ request('category') == 'Movers & Packers' ? 'selected' : '' }}>Movers & Packers</option>
                                            </select>
                                            <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </div>
                                        </div>

                                        <button type="button" id="detect-location-btn"
                                            class="w-full px-8 py-6 bg-white border-2 border-dashed border-gray-200 rounded-3xl flex items-center justify-center gap-3 text-gray-600 font-bold hover:bg-gray-50 hover:border-[#D4AF37] transition-all group shadow-sm overflow-hidden">
                                            <i class="fa-solid fa-crosshairs text-[#D4AF37] group-hover:scale-125 transition-transform animate-pulse"></i>
                                            <span id="detect-location-label">Detect My Live Location</span>
                                        </button>
                                    </div>

                                    <button type="submit" id="near-me-submit-btn"
                                        class="w-full py-7 group relative overflow-hidden bg-[#111111] text-[#D4AF37] rounded-[2.5rem] font-black text-2xl shadow-2xl shadow-brand-yellow/10 transition-all active:scale-95 border-2 border-[#D4AF37]/20 hover:border-[#D4AF37]">
                                        <div class="absolute inset-0 gradient-bg opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                        <span class="relative z-10 flex items-center justify-center gap-4 group-hover:text-black">
                                            Available Workers <i class="fa-solid fa-circle-nodes group-hover:rotate-180 transition-transform duration-700"></i>
                                        </span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- How Fixify Works Section -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-16" data-aos="fade-down">
                <span class="inline-block px-4 py-1.5 rounded-full bg-[#FFF8E1] text-[#8B6914] text-[11px] font-black uppercase tracking-[0.2em] mb-6">4-Step Simple Process</span>
                <h2 class="text-4xl md:text-5xl font-black text-[#111111] mb-4" style="font-family: 'Poppins', sans-serif;">
                    How <span class="text-[#D4AF37]">Fixify</span> Works
                </h2>
                <p class="text-lg text-gray-500 font-medium max-w-2xl mx-auto leading-relaxed">
                    Getting professional help has never been easier. Follow these four simple steps and we'll handle the rest.
                </p>
            </div>

            <!-- Steps Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 relative">
                <!-- Step 1 -->
                <div class="group relative" data-aos="fade-up" data-aos-delay="0">
                    <div class="bg-[#FAFAFA] rounded-[2rem] p-8 border border-gray-100 shadow-sm hover:shadow-2xl hover:shadow-brand-yellow/10 hover:-translate-y-3 hover:border-[#D4AF37]/30 transition-all duration-500 h-full relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-brand-yellow/5 to-transparent rounded-bl-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="relative z-10">
                            <!-- Step Number Badge -->
                            <div class="flex items-center justify-between mb-8">
                                <div class="w-16 h-16 rounded-2xl gradient-bg flex items-center justify-center shadow-lg shadow-brand-yellow/20 group-hover:scale-110 transition-transform duration-500">
                                    <i class="fa-solid fa-mouse-pointer text-black text-2xl"></i>
                                </div>
                                <span class="text-7xl font-black text-gray-100 group-hover:text-brand-yellow/20 transition-colors duration-500 leading-none">1</span>
                            </div>
                            <!-- Content -->
                            <h3 class="text-2xl font-black text-[#111111] mb-4" style="font-family: 'Poppins', sans-serif;">Choose a Service</h3>
                            <p class="text-gray-500 font-medium leading-relaxed">
                                Browse through our wide range of professional home services and select the one that fits your needs.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="group relative" data-aos="fade-up" data-aos-delay="150">
                    <div class="bg-[#FAFAFA] rounded-[2rem] p-8 border border-gray-100 shadow-sm hover:shadow-2xl hover:shadow-brand-yellow/10 hover:-translate-y-3 hover:border-[#D4AF37]/30 transition-all duration-500 h-full relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-brand-yellow/5 to-transparent rounded-bl-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="relative z-10">
                            <div class="flex items-center justify-between mb-8">
                                <div class="w-16 h-16 rounded-2xl gradient-bg flex items-center justify-center shadow-lg shadow-brand-yellow/20 group-hover:scale-110 transition-transform duration-500">
                                    <i class="fa-solid fa-user-check text-black text-2xl"></i>
                                </div>
                                <span class="text-7xl font-black text-gray-100 group-hover:text-brand-yellow/20 transition-colors duration-500 leading-none">2</span>
                            </div>
                            <h3 class="text-2xl font-black text-[#111111] mb-4" style="font-family: 'Poppins', sans-serif;">Browse Verified Providers</h3>
                            <p class="text-gray-500 font-medium leading-relaxed">
                                Explore a curated list of thoroughly vetted, background-checked professionals near your area.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="group relative" data-aos="fade-up" data-aos-delay="300">
                    <div class="bg-[#FAFAFA] rounded-[2rem] p-8 border border-gray-100 shadow-sm hover:shadow-2xl hover:shadow-brand-yellow/10 hover:-translate-y-3 hover:border-[#D4AF37]/30 transition-all duration-500 h-full relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-brand-yellow/5 to-transparent rounded-bl-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="relative z-10">
                            <div class="flex items-center justify-between mb-8">
                                <div class="w-16 h-16 rounded-2xl gradient-bg flex items-center justify-center shadow-lg shadow-brand-yellow/20 group-hover:scale-110 transition-transform duration-500">
                                    <i class="fa-solid fa-calendar-check text-black text-2xl"></i>
                                </div>
                                <span class="text-7xl font-black text-gray-100 group-hover:text-brand-yellow/20 transition-colors duration-500 leading-none">3</span>
                            </div>
                            <h3 class="text-2xl font-black text-[#111111] mb-4" style="font-family: 'Poppins', sans-serif;">Book Your Provider</h3>
                            <p class="text-gray-500 font-medium leading-relaxed">
                                Pick your preferred date and time, confirm the details, and book instantly with secure checkout.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="group relative" data-aos="fade-up" data-aos-delay="450">
                    <div class="bg-[#FAFAFA] rounded-[2rem] p-8 border border-gray-100 shadow-sm hover:shadow-2xl hover:shadow-brand-yellow/10 hover:-translate-y-3 hover:border-[#D4AF37]/30 transition-all duration-500 h-full relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-brand-yellow/5 to-transparent rounded-bl-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="relative z-10">
                            <div class="flex items-center justify-between mb-8">
                                <div class="w-16 h-16 rounded-2xl gradient-bg flex items-center justify-center shadow-lg shadow-brand-yellow/20 group-hover:scale-110 transition-transform duration-500">
                                    <i class="fa-solid fa-star text-black text-2xl"></i>
                                </div>
                                <span class="text-7xl font-black text-gray-100 group-hover:text-brand-yellow/20 transition-colors duration-500 leading-none">4</span>
                            </div>
                            <h3 class="text-2xl font-black text-[#111111] mb-4" style="font-family: 'Poppins', sans-serif;">Get It Done &amp; Review</h3>
                            <p class="text-gray-500 font-medium leading-relaxed">
                                Sit back while the expert gets to work. Leave an honest review and help build a trusted community.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Become a Provider Section -->
    <section class="py-24 bg-[#FAFAFA] overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative">
                <!-- Decorative Background Elements -->
                <div class="absolute -top-12 -left-12 w-64 h-64 bg-gradient-to-br from-brand-yellow/10 to-transparent rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-12 -right-12 w-72 h-72 bg-gradient-to-tl from-[#111111]/5 to-transparent rounded-full blur-3xl pointer-events-none"></div>

                <div class="relative overflow-hidden rounded-[3rem] shadow-2xl flex flex-col lg:flex-row" data-aos="zoom-in" data-aos-duration="1000">
                    <!-- Left: Image / Illustration Side -->
                    <div class="lg:w-1/2 relative bg-gradient-to-br from-[#111111] via-[#1A1A1A] to-[#2a2514] min-h-[500px] overflow-hidden">
                        <!-- Background Pattern -->
                        <div class="absolute inset-0 opacity-20"
                            style="background-image: radial-gradient(circle at 2px 2px, rgba(212,175,55,0.3) 1px, transparent 0); background-size: 28px 28px;">
                        </div>
                        <!-- Decorative Gradient Orbs -->
                        <div class="absolute top-10 right-10 w-40 h-40 bg-gradient-to-br from-brand-yellow/30 to-transparent rounded-full blur-2xl"></div>
                        <div class="absolute bottom-20 left-10 w-52 h-52 bg-gradient-to-tr from-brand-yellow/20 to-transparent rounded-full blur-3xl"></div>

                        <!-- Floating Professional Illustration Card -->
                        <div class="relative h-full flex items-center justify-center p-10 lg:p-16">
                            <div class="relative w-full max-w-md">
                                <!-- Main Professional Card -->
                                <div class="bg-white/5 backdrop-blur-xl rounded-[2.5rem] p-8 border border-white/10 shadow-2xl" data-aos="fade-right" data-aos-delay="200">
                                    <div class="flex items-center gap-5 mb-8">
                                        <div class="relative">
                                            <div class="absolute inset-0 bg-brand-yellow/30 rounded-full blur-xl"></div>
                                            <img src="{{ asset('picture/mover.png') }}" alt="Professional Worker"
                                                class="relative w-24 h-24 rounded-3xl object-cover border-4 border-brand-yellow/50 shadow-xl">
                                            <div class="absolute -bottom-2 -right-2 w-10 h-10 gradient-bg rounded-2xl flex items-center justify-center shadow-lg">
                                                <i class="fa-solid fa-check text-black font-bold text-sm"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <h4 class="text-2xl font-black text-white mb-1" style="font-family: 'Poppins', sans-serif;">Ahmed Khan</h4>
                                            <div class="flex items-center gap-2 mb-2">
                                                <span class="bg-brand-yellow/20 text-brand-yellow text-xs font-black px-3 py-1 rounded-full uppercase tracking-wider">Verified</span>
                                                <span class="text-amber-400 font-bold text-sm"><i class="fa-solid fa-star"></i> 4.9</span>
                                            </div>
                                            <p class="text-gray-400 font-medium text-sm">Expert Electrician • 5yrs exp</p>
                                        </div>
                                    </div>

                                    <!-- Stats Row -->
                                    <div class="grid grid-cols-3 gap-4 mb-8">
                                        <div class="bg-white/5 rounded-2xl p-4 text-center border border-white/5">
                                            <p class="text-3xl font-black gradient-text">120+</p>
                                            <p class="text-xs text-gray-400 font-semibold mt-1 uppercase tracking-wider">Bookings</p>
                                        </div>
                                        <div class="bg-white/5 rounded-2xl p-4 text-center border border-white/5">
                                            <p class="text-3xl font-black gradient-text">Rs. 85k</p>
                                            <p class="text-xs text-gray-400 font-semibold mt-1 uppercase tracking-wider">Earned</p>
                                        </div>
                                        <div class="bg-white/5 rounded-2xl p-4 text-center border border-white/5">
                                            <p class="text-3xl font-black gradient-text">98%</p>
                                            <p class="text-xs text-gray-400 font-semibold mt-1 uppercase tracking-wider">Rating</p>
                                        </div>
                                    </div>

                                    <!-- Live Earnings Badge -->
                                    <div class="bg-gradient-to-r from-brand-yellow/20 to-transparent rounded-2xl p-5 border border-brand-yellow/20 flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <div class="w-12 h-12 gradient-bg rounded-2xl flex items-center justify-center animate-pulse">
                                                <i class="fa-solid fa-arrow-trend-up text-black text-xl"></i>
                                            </div>
                                            <div>
                                                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">This Month</p>
                                                <p class="text-xl font-black text-white">+Rs. 12,400 earned</p>
                                            </div>
                                        </div>
                                        <i class="fa-solid fa-chart-line text-brand-yellow text-2xl"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Content Side -->
                    <div class="lg:w-1/2 bg-white p-10 md:p-14 lg:p-16 flex flex-col justify-center relative">
                        <div class="inline-flex items-center gap-3 bg-[#FAFAFA] px-5 py-2.5 rounded-full border border-gray-100 mb-8 w-fit" data-aos="fade-left">
                            <i class="fa-solid fa-handshake-angle text-[#D4AF37]"></i>
                            <span class="text-xs font-black tracking-widest text-gray-500 uppercase">Join Our Network</span>
                        </div>

                        <h2 class="text-5xl md:text-6xl font-black text-[#111111] leading-[1.05] mb-8"
                            style="font-family: 'Poppins', sans-serif;" data-aos="fade-left" data-aos-delay="100">
                            Become a <span class="gradient-text italic">Fixify</span><br>Provider
                        </h2>

                        <p class="text-xl text-gray-500 font-medium mb-10 leading-relaxed max-w-lg"
                            style="font-family: 'Poppins', sans-serif;" data-aos="fade-left" data-aos-delay="150">
                            Are you a skilled professional? Join thousands of verified experts on Fixify and start growing your business today.
                        </p>

                        <!-- Benefits List -->
                        <div class="space-y-6 mb-12">
                            <div class="flex items-start gap-5 group" data-aos="fade-left" data-aos-delay="200">
                                <div class="w-14 h-14 rounded-2xl bg-[#FAFAFA] flex items-center justify-center shrink-0 border border-gray-100 group-hover:border-brand-yellow group-hover:bg-gradient-to-br group-hover:from-brand-yellow/10 transition-all duration-300">
                                    <i class="fa-solid fa-bell-concierge text-brand-yellow text-xl group-hover:scale-110 transition-transform"></i>
                                </div>
                                <div>
                                    <h4 class="text-xl font-black text-[#111111] mb-2">Receive Real Customer Bookings</h4>
                                    <p class="text-gray-500 font-medium">Get connected with high-intent customers actively looking for your services.</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-5 group" data-aos="fade-left" data-aos-delay="250">
                                <div class="w-14 h-14 rounded-2xl bg-[#FAFAFA] flex items-center justify-center shrink-0 border border-gray-100 group-hover:border-brand-yellow group-hover:bg-gradient-to-br group-hover:from-brand-yellow/10 transition-all duration-300">
                                    <i class="fa-solid fa-clock text-brand-yellow text-xl group-hover:scale-110 transition-transform"></i>
                                </div>
                                <div>
                                    <h4 class="text-xl font-black text-[#111111] mb-2">Flexible Working Schedule</h4>
                                    <p class="text-gray-500 font-medium">Set your own availability. Accept jobs that fit your routine and lifestyle.</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-5 group" data-aos="fade-left" data-aos-delay="300">
                                <div class="w-14 h-14 rounded-2xl bg-[#FAFAFA] flex items-center justify-center shrink-0 border border-gray-100 group-hover:border-brand-yellow group-hover:bg-gradient-to-br group-hover:from-brand-yellow/10 transition-all duration-300">
                                    <i class="fa-solid fa-shield-halved text-brand-yellow text-xl group-hover:scale-110 transition-transform"></i>
                                </div>
                                <div>
                                    <h4 class="text-xl font-black text-[#111111] mb-2">Secure &amp; Timely Payments</h4>
                                    <p class="text-gray-500 font-medium">No chasing for cash. Receive guaranteed payments directly to your wallet.</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-5 group" data-aos="fade-left" data-aos-delay="350">
                                <div class="w-14 h-14 rounded-2xl bg-[#FAFAFA] flex items-center justify-center shrink-0 border border-gray-100 group-hover:border-brand-yellow group-hover:bg-gradient-to-br group-hover:from-brand-yellow/10 transition-all duration-300">
                                    <i class="fa-solid fa-award text-brand-yellow text-xl group-hover:scale-110 transition-transform"></i>
                                </div>
                                <div>
                                    <h4 class="text-xl font-black text-[#111111] mb-2">Build Reputation with Reviews</h4>
                                    <p class="text-gray-500 font-medium">Grow your clientele with authentic reviews and a verified professional profile.</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-5 group" data-aos="fade-left" data-aos-delay="400">
                                <div class="w-14 h-14 rounded-2xl bg-[#FAFAFA] flex items-center justify-center shrink-0 border border-gray-100 group-hover:border-brand-yellow group-hover:bg-gradient-to-br group-hover:from-brand-yellow/10 transition-all duration-300">
                                    <i class="fa-solid fa-rocket text-brand-yellow text-xl group-hover:scale-110 transition-transform"></i>
                                </div>
                                <div>
                                    <h4 class="text-xl font-black text-[#111111] mb-2">Grow Your Business</h4>
                                    <p class="text-gray-500 font-medium">Unlock unlimited earning potential with marketing, tools, and support from Fixify.</p>
                                </div>
                            </div>
                        </div>

                        <!-- CTA Button -->
                        <div class="flex flex-col sm:flex-row gap-4" data-aos="fade-up" data-aos-delay="450">
                            <a href="{{ route('signup') }}"
                                class="group relative inline-flex items-center justify-center gap-4 bg-[#111111] text-[#D4AF37] px-12 py-6 rounded-[2rem] font-black text-xl shadow-2xl hover:shadow-[0_25px_60px_-15px_rgba(212,175,55,0.5)] hover:-translate-y-1 transition-all duration-300 border-2 border-[#D4AF37]/30 hover:border-[#D4AF37] overflow-hidden"
                                style="text-decoration: none;">
                                <div class="absolute inset-0 gradient-bg opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                <span class="relative z-10 flex items-center gap-3 group-hover:text-black">
                                    Become a Provider
                                    <i class="fa-solid fa-arrow-right group-hover:translate-x-2 transition-transform duration-300"></i>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const detectBtn = document.getElementById('detect-location-btn');
            const areaInput = document.getElementById('home-search-area');
            const latInput = document.getElementById('home-search-lat');
            const lngInput = document.getElementById('home-search-lng');
            const detectLabel = document.getElementById('detect-location-label');
            const areaChips = document.querySelectorAll('.area-chip');
            const searchForm = document.getElementById('home-search-form');
            const submitBtn = document.getElementById('near-me-submit-btn');
            const radarContainer = document.getElementById('radar-workers-container');

            // Quick Area Chips Click
            areaChips.forEach(chip => {
                chip.addEventListener('click', function() {
                    const selectedArea = this.getAttribute('data-area');
                    if (areaInput) {
                        areaInput.value = selectedArea;
                        if (latInput) latInput.value = '';
                        if (lngInput) lngInput.value = '';
                    }
                });
            });

            // High Accuracy GPS Location Detection
            if (detectBtn && areaInput) {
                detectBtn.addEventListener('click', function () {
                    if (!navigator.geolocation) {
                        alert('Geolocation is not supported by your browser.');
                        return;
                    }

                    if (detectLabel) detectLabel.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-[#D4AF37]"></i> Detecting GPS...';

                    navigator.geolocation.getCurrentPosition(
                        function (position) {
                            const lat = position.coords.latitude;
                            const lon = position.coords.longitude;

                            if (latInput) latInput.value = lat;
                            if (lngInput) lngInput.value = lon;

                            fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lon}&format=json&addressdetails=1`)
                                .then(res => res.json())
                                .then(data => {
                                    const address = data.address || {};
                                    let locality = address.neighbourhood || address.residential || address.suburb || address.city_district || address.city || 'Current Location';
                                    areaInput.value = locality;
                                    if (detectLabel) detectLabel.innerHTML = '<i class="fa-solid fa-check text-green-500"></i> Live GPS Found';
                                })
                                .catch(err => {
                                    areaInput.value = 'My Location';
                                    if (detectLabel) detectLabel.innerHTML = '<i class="fa-solid fa-check text-green-500"></i> Location Detected';
                                });
                        },
                        function (error) {
                            alert('Unable to detect live location. Please check browser location permissions or type your area manually.');
                            if (detectLabel) detectLabel.innerHTML = 'Detect My Live Location';
                        },
                        {
                            enableHighAccuracy: true,
                            timeout: 10000,
                            maximumAge: 0
                        }
                    );
                });
            }

            // Radar Radial Placement for Matching Provider Cards
            function renderRadarWorkers(workers) {
                if (!radarContainer) return;
                
                // Clear existing cards
                radarContainer.innerHTML = '';

                if (!workers || workers.length === 0) {
                    radarContainer.innerHTML = `
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center p-6 bg-white/60 backdrop-blur-[2px] rounded-full z-30">
                            <div class="w-12 h-12 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-600 text-xl shadow-lg mb-2">
                                <i class="fa-solid fa-user-slash"></i>
                            </div>
                            <p class="text-xs font-black text-gray-800">No Workers Found</p>
                            <p class="text-[10px] text-gray-500 font-medium mt-1">Try selecting all categories or another area</p>
                        </div>
                    `;
                    return;
                }

                // Preset radial angles and radiuses around the center
                const angles = [35, 145, 270, 90, 215, 325, 0, 180];
                const radiuses = [38, 40, 37, 42, 38, 40, 42, 36];

                workers.slice(0, 6).forEach((worker, idx) => {
                    const angle = angles[idx % angles.length];
                    const rad = (angle * Math.PI) / 180;
                    const r = radiuses[idx % radiuses.length];
                    const x = 50 + r * Math.cos(rad);
                    const y = 50 + r * Math.sin(rad);

                    const card = document.createElement('div');
                    card.className = 'absolute transform -translate-x-1/2 -translate-y-1/2 cursor-pointer transition-all duration-500 hover:scale-110 z-30 group animate-fade-in';
                    card.style.left = `${x}%`;
                    card.style.top = `${y}%`;

                    card.innerHTML = `
                        <div class="bg-white p-2 sm:p-2.5 rounded-2xl shadow-xl flex items-center gap-2.5 border-2 border-[#D4AF37] hover:border-black transition-all hover:shadow-[#D4AF37]/30 whitespace-nowrap max-w-[150px] sm:max-w-none overflow-hidden">
                            <img src="${worker.avatar}" class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl object-cover border border-[#D4AF37] flex-shrink-0" alt="${worker.name}">
                            <div class="text-left pr-1 min-w-0 overflow-hidden">
                                <p class="text-[10px] sm:text-xs font-black text-gray-900 leading-tight truncate">${worker.name}</p>
                                <div class="flex items-center gap-1 sm:gap-1.5 mt-0.5 overflow-hidden">
                                    <span class="text-[8px] sm:text-[9px] font-bold text-gray-500 truncate">${worker.category}</span>
                                    <span class="bg-amber-100 text-amber-800 text-[8px] sm:text-[9px] font-black px-1 sm:px-1.5 py-0.5 rounded-full shadow-xs flex-shrink-0">⚡ ${worker.travel_time}</span>
                                </div>
                            </div>
                        </div>
                    `;

                    // Click on provider marker/card -> Open profile page
                    card.addEventListener('click', function() {
                        window.location.href = worker.profile_url;
                    });

                    radarContainer.appendChild(card);
                });
            }

            // Handle "Available Workers" Search Click / Form Submit
            if (searchForm) {
                searchForm.addEventListener('submit', function (e) {
                    e.preventDefault();

                    const category = document.getElementById('home-search-category').value;
                    const area = areaInput ? areaInput.value : '';
                    const lat = latInput ? latInput.value : '';
                    const lng = lngInput ? lngInput.value : '';

                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<span class="relative z-10 flex items-center justify-center gap-4 text-[#D4AF37]"><i class="fa-solid fa-spinner fa-spin"></i> Searching Nearby Workers...</span>';
                    }

                    const queryParams = new URLSearchParams({
                        category: category,
                        area: area,
                        lat: lat,
                        lng: lng
                    });

                    fetch(`/api/near-me/workers?${queryParams.toString()}`)
                        .then(res => res.json())
                        .then(data => {
                            if (submitBtn) {
                                submitBtn.disabled = false;
                                submitBtn.innerHTML = '<div class="absolute inset-0 gradient-bg opacity-0 group-hover:opacity-100 transition-opacity"></div><span class="relative z-10 flex items-center justify-center gap-4 group-hover:text-black">Available Workers <i class="fa-solid fa-circle-nodes group-hover:rotate-180 transition-transform duration-700"></i></span>';
                            }

                            if (data.success) {
                                renderRadarWorkers(data.workers);
                            } else {
                                renderRadarWorkers([]);
                            }
                        })
                        .catch(err => {
                            console.error('Error searching nearby workers:', err);
                            if (submitBtn) {
                                submitBtn.disabled = false;
                                submitBtn.innerHTML = '<div class="absolute inset-0 gradient-bg opacity-0 group-hover:opacity-100 transition-opacity"></div><span class="relative z-10 flex items-center justify-center gap-4 group-hover:text-black">Available Workers <i class="fa-solid fa-circle-nodes group-hover:rotate-180 transition-transform duration-700"></i></span>';
                            }
                        });
                });
            }
        });
    </script>
@endsection