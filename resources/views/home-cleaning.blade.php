@extends('layouts.main')

@section('content')
<!-- Add Alpine.js for interactivity -->
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<style>
    [x-cloak] { display: none !important; }
    
    /* Theme Colors */
    :root {
        --brand-yellow: #D4AF37;
        --brand-dark: #111111;
        --soft-green: #10b981;
    }

    /* --- Custom Cursor Styles --- */
    @media (min-width: 1024px) {
        body {
            cursor: none;
        }
        input, textarea, select {
            cursor: text;
        }
    }

    /* Custom Cursor Elements */
    .custom-cursor {
        position: fixed;
        top: 0;
        left: 0;
        width: 32px;
        height: 32px;
        pointer-events: none;
        z-index: 9999;
        transform: translate(-50%, -50%);
        transition: transform 0.1s ease-out, width 0.2s, height 0.2s;
        display: none;
        align-items: center;
        justify-content: center;
        color: #14b8a6; /* Teal */
        font-size: 24px;
        filter: drop-shadow(0 4px 6px rgba(20, 184, 166, 0.4));
    }

    .custom-cursor-follower {
        position: fixed;
        top: 0;
        left: 0;
        width: 12px;
        height: 12px;
        background-color: #D4AF37; /* Yellow */
        border-radius: 50%;
        pointer-events: none;
        z-index: 9998;
        transform: translate(-50%, -50%);
        transition: transform 0.15s ease-out, opacity 0.2s, width 0.2s, height 0.2s;
        display: none;
        opacity: 0.6;
        box-shadow: 0 0 10px rgba(212, 175, 55, 0.6);
    }

    /* Hover states for interactive elements */
    .cursor-hover .custom-cursor {
        transform: translate(-50%, -50%) scale(1.2) rotate(-15deg);
        color: #D4AF37;
        filter: drop-shadow(0 6px 12px rgba(212, 175, 55, 0.6));
    }
    
    .cursor-hover .custom-cursor-follower {
        width: 40px;
        height: 40px;
        opacity: 0.2;
        background-color: #14b8a6;
    }

    /* Trail particles */
    .sparkle-trail {
        position: fixed;
        pointer-events: none;
        z-index: 9997;
        color: #14b8a6;
        font-size: 10px;
        animation: fallAndFade 1s forwards;
    }

    @keyframes fallAndFade {
        0% { transform: translateY(0) scale(1) rotate(0deg); opacity: 0.8; }
        100% { transform: translateY(20px) scale(0) rotate(90deg); opacity: 0; }
    }

    .text-brand-yellow { color: var(--brand-yellow); }
    .bg-brand-yellow { background-color: var(--brand-yellow); }
    .border-brand-yellow { border-color: var(--brand-yellow); }
    .bg-brand-dark { background-color: var(--brand-dark); }
    
    .hero-banner {
        position: relative;
        height: 600px;
        background: #fff;
        overflow: hidden;
    }
    
    .hero-img-container {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .hero-img-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center 20%;
    }

    .circle-service {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        border: 4px solid white;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: white;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        cursor: pointer;
    }
    .circle-service:hover {
        transform: scale(1.1) translateY(-10px);
        border-color: var(--brand-yellow);
    }

    .premium-card {
        background: white;
        border-radius: 2rem;
        box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.05);
        border: 1px solid #f1f5f9;
        transition: all 0.3s ease;
    }
    .premium-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.1);
    }
</style>

<div class="bg-gray-50 min-h-screen selection:bg-green-500 selection:text-white relative" 
     x-data="{ 
        // 8 Estimator Fields
        cleaningType: 'Regular Home Cleaning', 
        propertyType: 'Apartment', 
        numRooms: '2 Rooms',
        numBathrooms: '1',
        kitchenRequired: 'Yes',
        sofaRequired: 'No',
        homeCondition: 'Normal',
        urgency: 'Normal Booking',

        // Dynamic Estimator Engine
        get estimate() {
            let baseMin = 2500;
            let baseMax = 3500;
            let durationMin = 2;
            let durationMax = 3;

            // 1. Cleaning Type
            switch(this.cleaningType) {
                case 'Deep Cleaning':
                    baseMin += 2000; baseMax += 3500; durationMin += 1; durationMax += 2; break;
                case 'Kitchen Cleaning':
                    baseMin = 1500; baseMax = 2500; durationMin = 1.5; durationMax = 2.5; break;
                case 'Bathroom Cleaning':
                    baseMin = 1200; baseMax = 2000; durationMin = 1; durationMax = 2; break;
                case 'Sofa Cleaning':
                    baseMin = 1800; baseMax = 3000; durationMin = 1; durationMax = 2.5; break;
                case 'Move-in / Move-out Cleaning':
                    baseMin += 3000; baseMax += 5000; durationMin += 2; durationMax += 3; break;
                case 'Regular Home Cleaning':
                default:
                    break;
            }

            // 2. Property Type
            switch(this.propertyType) {
                case 'Studio / Single Room':
                    baseMin *= 0.8; baseMax *= 0.8; break;
                case 'Apartment':
                    baseMin *= 1.0; baseMax *= 1.0; break;
                case 'House':
                    baseMin *= 1.3; baseMax *= 1.35; durationMin += 1; durationMax += 1; break;
                case 'Office':
                    baseMin *= 1.4; baseMax *= 1.4; durationMin += 1; durationMax += 2; break;
            }

            // 3. Number of Rooms
            switch(this.numRooms) {
                case '1 Room': break;
                case '2 Rooms': baseMin += 800; baseMax += 1200; durationMin += 0.5; durationMax += 1; break;
                case '3 Rooms': baseMin += 1600; baseMax += 2400; durationMin += 1; durationMax += 1.5; break;
                case '4+ Rooms': baseMin += 2800; baseMax += 4200; durationMin += 1.5; durationMax += 2.5; break;
            }

            // 4. Number of Bathrooms
            switch(this.numBathrooms) {
                case '1': break;
                case '2': baseMin += 600; baseMax += 1000; durationMin += 0.5; durationMax += 0.5; break;
                case '3+': baseMin += 1400; baseMax += 2200; durationMin += 1; durationMax += 1.5; break;
            }

            // 5. Kitchen Cleaning Required
            if (this.kitchenRequired === 'Yes' && this.cleaningType !== 'Kitchen Cleaning') {
                baseMin += 1000; baseMax += 1500; durationMin += 0.5; durationMax += 1;
            }

            // 6. Sofa / Furniture Cleaning Required
            if (this.sofaRequired === 'Yes' && this.cleaningType !== 'Sofa Cleaning') {
                baseMin += 1200; baseMax += 1800; durationMin += 0.5; durationMax += 1;
            }

            // 7. Home Condition
            if (this.homeCondition === 'Moderate Dirt') {
                baseMin *= 1.15; baseMax *= 1.2; durationMin += 0.5; durationMax += 1;
            } else if (this.homeCondition === 'Heavy Dirt') {
                baseMin *= 1.35; baseMax *= 1.45; durationMin += 1; durationMax += 2;
            }

            // 8. Urgency
            if (this.urgency === 'Same Day Service') {
                baseMin += 800; baseMax += 1200;
            } else if (this.urgency === 'Emergency Cleaning') {
                baseMin += 1500; baseMax += 2500;
            }

            baseMin = Math.round(baseMin / 100) * 100;
            baseMax = Math.round(baseMax / 100) * 100;

            return {
                minCost: baseMin,
                maxCost: baseMax,
                costRange: 'Rs ' + baseMin.toLocaleString() + ' - Rs ' + baseMax.toLocaleString(),
                duration: Math.round(durationMin) + '-' + Math.round(durationMax) + ' Hours'
            };
        },

        // Modal state
        selectedWorker: null,
        showModal: false,
        openBookingModal(worker) {
            this.selectedWorker = worker;
            this.showModal = true;
            this.$nextTick(() => {
                const o = document.querySelector('.fixed.inset-0.z-50.overflow-y-auto');
                if (o) o.scrollTop = 0;
                const f = document.querySelector('.max-h-\\[95vh\\] form, .max-h-\\[90vh\\] form');
                if (f) f.scrollTop = 0;
                window.scrollTo({ top: 0, behavior: 'auto' });
            });
        },
        closeBookingModal() {
            this.showModal = false;
            this.selectedWorker = null;
        },

        scrollToProviders() {
            const el = document.getElementById('workers');
            if (el) {
                el.scrollIntoView({ behavior: 'smooth' });
            }
        }
     }">
    
    <!-- Decorative Background Elements -->
    <div class="fixed top-0 left-0 w-full h-full overflow-hidden pointer-events-none z-0">
        <div class="absolute top-[5%] -left-32 w-[600px] h-[600px] bg-green-200/40 rounded-full blur-[120px] animate-pulse"></div>
        <div class="absolute top-[30%] -right-32 w-[700px] h-[700px] bg-yellow-100/40 rounded-full blur-[150px] animate-pulse" style="animation-delay: 2s"></div>
        <div class="absolute bottom-[10%] left-1/3 w-[800px] h-[800px] bg-green-50/60 rounded-full blur-[100px]"></div>
        
        <!-- Animated Bubbles/Sparkles -->
        <div class="absolute top-40 left-20 text-green-200 opacity-50 animate-bounce" style="animation-duration: 3s"><i class="fa-solid fa-soap text-4xl"></i></div>
        <div class="absolute bottom-60 left-1/4 text-green-200 opacity-50 animate-bounce" style="animation-duration: 5s"><i class="fa-solid fa-droplet text-3xl"></i></div>
    </div>

    <!-- Sticky Book Now Button -->
    <div class="fixed bottom-8 right-8 z-50" x-data="{ scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 300)">
        <a href="#estimator" 
           x-show="scrolled"
           x-transition:enter="transition ease-out duration-300"
           x-transition:enter-start="opacity-0 translate-y-10"
           x-transition:enter-end="opacity-100 translate-y-0"
           x-transition:leave="transition ease-in duration-300"
           x-transition:leave-start="opacity-100 translate-y-0"
           x-transition:leave-end="opacity-0 translate-y-10"
           class="flex items-center gap-3 px-8 py-4 bg-green-600 text-white font-black rounded-full shadow-[0_10px_40px_rgba(16,185,129,0.4)] hover:bg-green-700 hover:scale-105 transition-all uppercase tracking-widest text-xs border-2 border-white/20 backdrop-blur-md">
            <i class="fa-solid fa-calendar-check"></i> Book Now
        </a>
    </div>

    <div class="relative z-10 cursor-container">
        <!-- 1. HERO SECTION -->
        <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 px-4 overflow-hidden bg-cover bg-center min-h-[90vh] flex items-center justify-center group" style="background-image: url('{{ asset('images/hero.png') }}');">
            <!-- Dark overlay for better text readability -->
            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-[2px] transition-all duration-1000 group-hover:backdrop-blur-[1px]"></div>
            
            <div class="max-w-4xl mx-auto relative z-10 text-center">
                <div data-aos="zoom-out" data-aos-duration="1500" data-aos-easing="ease-out-cubic">
                    <div class="inline-flex items-center gap-3 px-5 py-2.5 bg-green-500/20 border border-green-400/30 rounded-full mb-8 shadow-sm backdrop-blur-md cursor-pointer transform hover:scale-105 transition-transform" data-aos="fade-down" data-aos-delay="500">
                        <span class="w-2.5 h-2.5 bg-green-400 rounded-full animate-ping"></span>
                        <span class="text-green-100 font-black text-[10px] uppercase tracking-[0.2em]">Top Rated in City</span>
                    </div>
                    
                    <h1 class="text-5xl md:text-7xl lg:text-8xl font-black text-white mb-6 leading-[1.1] tracking-tight drop-shadow-2xl">
                        <span class="block" data-aos="fade-up" data-aos-delay="200">Professional</span> 
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-400 to-emerald-300 relative inline-block" data-aos="fade-up" data-aos-delay="400">
                            Home Cleaning
                        </span> <br/>
                        <span class="block" data-aos="fade-up" data-aos-delay="600">Services</span>
                    </h1>
                    
                    <p class="text-gray-200 text-lg md:text-xl font-medium mb-12 leading-relaxed max-w-2xl mx-auto drop-shadow-md" data-aos="fade-up" data-aos-delay="800">
                        Book trusted cleaners instantly at your doorstep. Experience the luxury of a spotless environment with our verified experts.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row items-center gap-4 justify-center" data-aos="fade-up" data-aos-delay="1000">
                        <a href="#estimator" class="interactive-btn w-full sm:w-auto px-10 py-4 bg-teal-500 text-white font-black rounded-2xl shadow-[0_10px_30px_rgba(20,184,166,0.4)] hover:bg-teal-400 hover:shadow-[0_15px_40px_rgba(20,184,166,0.6)] hover:-translate-y-1 transition-all duration-300 uppercase tracking-widest text-xs flex items-center justify-center gap-3">
                            <i class="fa-solid fa-calculator"></i> Get Instant Estimate
                        </a>
                        <a href="#workers" class="interactive-btn w-full sm:w-auto px-10 py-4 bg-white/10 backdrop-blur-md text-white border border-white/20 font-black rounded-2xl shadow-sm hover:bg-white/20 hover:-translate-y-1 transition-all duration-300 uppercase tracking-widest text-xs flex items-center justify-center gap-3">
                            <i class="fa-solid fa-calendar-check text-teal-300"></i> Book Cleaner Now
                        </a>
                    </div>
                    
                    <!-- Trust Indicators -->
                    <div class="mt-16 flex items-center justify-center gap-6 text-sm font-bold text-gray-300 backdrop-blur-sm bg-black/20 py-4 px-8 rounded-full inline-flex border border-white/10 mx-auto" data-aos="fade-in" data-aos-delay="1200">
                        <div class="flex items-center gap-2 hover:text-green-400 transition-colors cursor-pointer">
                            <i class="fa-solid fa-shield-check text-green-400"></i> Verified
                        </div>
                        <div class="w-1.5 h-1.5 bg-gray-500 rounded-full"></div>
                        <div class="flex items-center gap-2 hover:text-yellow-400 transition-colors cursor-pointer">
                            <i class="fa-solid fa-star text-yellow-400"></i> 4.9/5 Rating
                        </div>
                        <div class="w-1.5 h-1.5 bg-gray-500 rounded-full"></div>
                        <div class="flex items-center gap-2 hover:text-teal-400 transition-colors cursor-pointer">
                            <i class="fa-solid fa-clock text-teal-400"></i> 24/7 Support
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. HOW IT WORKS SECTION (3 Steps) -->
        <section class="py-24 px-4 bg-white/50 backdrop-blur-sm border-y border-gray-100">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-16">
                    <span class="text-teal-600 font-black text-[10px] uppercase tracking-[0.3em] mb-4 block">Simple Process</span>
                    <h2 class="text-3xl md:text-5xl font-black text-gray-900">How It Works</h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12 relative">
                    <div class="hidden md:block absolute top-12 left-[15%] right-[15%] h-0.5 bg-gradient-to-r from-teal-100 via-yellow-100 to-teal-100 border-t-2 border-dashed border-gray-200 z-0"></div>
                    
                    <!-- Step 1 -->
                    <div class="relative z-10 flex flex-col items-center text-center group cursor-pointer" data-aos="fade-up" data-aos-delay="100">
                        <div class="w-24 h-24 bg-white rounded-3xl shadow-xl border border-gray-50 flex items-center justify-center text-3xl text-teal-600 mb-6 group-hover:-translate-y-2 transition-transform duration-300">
                            <i class="fa-solid fa-hand-pointer"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">1. Choose Cleaning Requirements</h3>
                        <p class="text-gray-500 text-sm leading-relaxed max-w-xs">Select your property type, rooms, bathrooms, and cleaning specifications.</p>
                    </div>
                    
                    <!-- Step 2 -->
                    <div class="relative z-10 flex flex-col items-center text-center group cursor-pointer" data-aos="fade-up" data-aos-delay="200">
                        <div class="w-24 h-24 bg-white rounded-3xl shadow-xl border border-gray-50 flex items-center justify-center text-3xl text-yellow-500 mb-6 group-hover:-translate-y-2 transition-transform duration-300">
                            <i class="fa-solid fa-calculator"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">2. Get Instant Estimate</h3>
                        <p class="text-gray-500 text-sm leading-relaxed max-w-xs">Use our smart estimator to calculate estimated budget range and duration.</p>
                    </div>
                    
                    <!-- Step 3 -->
                    <div class="relative z-10 flex flex-col items-center text-center group cursor-pointer" data-aos="fade-up" data-aos-delay="300">
                        <div class="w-24 h-24 bg-white rounded-3xl shadow-xl border border-gray-50 flex items-center justify-center text-3xl text-green-500 mb-6 group-hover:-translate-y-2 transition-transform duration-300">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">3. Choose Provider & Book</h3>
                        <p class="text-gray-500 text-sm leading-relaxed max-w-xs">Select a top-rated verified cleaner, pass estimator requirements, and confirm booking.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. SERVICES INCLUDED SECTION -->
        <section class="py-32 px-4 relative">
            <div class="max-w-7xl mx-auto">
                <div class="flex flex-col md:flex-row justify-between items-end gap-8 mb-16" data-aos="fade-right">
                    <div class="max-w-2xl">
                        <span class="text-teal-600 font-black text-[10px] uppercase tracking-[0.3em] mb-4 block">Comprehensive Care</span>
                        <h2 class="text-4xl md:text-5xl font-black text-gray-900">Services Included</h2>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Card 1 -->
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 group cursor-pointer" data-aos="fade-up" data-aos-delay="100">
                        <div class="w-16 h-16 bg-teal-50 rounded-2xl flex items-center justify-center text-2xl text-teal-600 mb-6 group-hover:bg-teal-600 group-hover:text-white transition-colors">
                            <i class="fa-solid fa-house"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">Home Cleaning</h3>
                        <p class="text-gray-500 text-sm mb-6 line-clamp-2">Complete dusting, vacuuming, mopping, and tidying of all living spaces and bedrooms.</p>
                        <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Starting from</p>
                                <p class="font-black text-teal-600">Rs 1,500</p>
                            </div>
                            <a href="#estimator" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-teal-50 group-hover:text-teal-600 transition-colors">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 group cursor-pointer" data-aos="fade-up" data-aos-delay="200">
                        <div class="w-16 h-16 bg-yellow-50 rounded-2xl flex items-center justify-center text-2xl text-yellow-600 mb-6 group-hover:bg-yellow-500 group-hover:text-white transition-colors">
                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">Deep Cleaning</h3>
                        <p class="text-gray-500 text-sm mb-6 line-clamp-2">Intensive top-to-bottom cleaning including hard-to-reach areas, inside appliances, and fixtures.</p>
                        <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Starting from</p>
                                <p class="font-black text-yellow-600">Rs 3,500</p>
                            </div>
                            <a href="#estimator" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-yellow-50 group-hover:text-yellow-600 transition-colors">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 group cursor-pointer" data-aos="fade-up" data-aos-delay="300">
                        <div class="w-16 h-16 bg-orange-50 rounded-2xl flex items-center justify-center text-2xl text-orange-500 mb-6 group-hover:bg-orange-500 group-hover:text-white transition-colors">
                            <i class="fa-solid fa-fire-burner"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">Kitchen Cleaning</h3>
                        <p class="text-gray-500 text-sm mb-6 line-clamp-2">Degreasing stovetops, cleaning counters, sinks, and exterior cabinets for a hygienic cooking space.</p>
                        <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Starting from</p>
                                <p class="font-black text-orange-500">Rs 1,000</p>
                            </div>
                            <a href="#estimator" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-orange-50 group-hover:text-orange-500 transition-colors">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 group cursor-pointer" data-aos="fade-up" data-aos-delay="100">
                        <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-2xl text-blue-500 mb-6 group-hover:bg-blue-500 group-hover:text-white transition-colors">
                            <i class="fa-solid fa-bath"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">Bathroom Sanitization</h3>
                        <p class="text-gray-500 text-sm mb-6 line-clamp-2">Complete scrubbing and sanitization of toilets, showers, tubs, sinks, and mirrors.</p>
                        <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Starting from</p>
                                <p class="font-black text-blue-500">Rs 800</p>
                            </div>
                            <a href="#estimator" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-blue-50 group-hover:text-blue-500 transition-colors">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card 5 -->
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 group cursor-pointer" data-aos="fade-up" data-aos-delay="200">
                        <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center text-2xl text-gray-600 mb-6 group-hover:bg-gray-800 group-hover:text-white transition-colors">
                            <i class="fa-solid fa-building"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">Office Cleaning</h3>
                        <p class="text-gray-500 text-sm mb-6 line-clamp-2">Professional cleaning for workspaces, meeting rooms, and communal areas to maintain a healthy environment.</p>
                        <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Starting from</p>
                                <p class="font-black text-gray-800">Rs 2,500</p>
                            </div>
                            <a href="#estimator" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-gray-200 group-hover:text-gray-800 transition-colors">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card 6 -->
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 group cursor-pointer" data-aos="fade-up" data-aos-delay="300">
                        <div class="w-16 h-16 bg-purple-50 rounded-2xl flex items-center justify-center text-2xl text-purple-600 mb-6 group-hover:bg-purple-600 group-hover:text-white transition-colors">
                            <i class="fa-solid fa-truck-ramp-box"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">Move-in / Move-out</h3>
                        <p class="text-gray-500 text-sm mb-6 line-clamp-2">Thorough end-of-tenancy cleaning preparing homes for new occupants or landlords.</p>
                        <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Starting from</p>
                                <p class="font-black text-purple-600">Rs 4,000</p>
                            </div>
                            <a href="#estimator" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-purple-50 group-hover:text-purple-600 transition-colors">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. PRICE ESTIMATE CALCULATOR SECTION (Enhanced 8 Fields) -->
        <section id="estimator" class="py-16 sm:py-20 md:py-24 px-3 sm:px-4 bg-teal-600 relative overflow-hidden">
            <!-- Background accents -->
            <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-teal-500 rounded-full blur-[100px] opacity-50"></div>
            <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-teal-700 rounded-full blur-[80px] opacity-50"></div>
            
            <div class="max-w-6xl mx-auto relative z-10">
                <div class="text-center mb-10 sm:mb-12 md:mb-16" data-aos="fade-down">
                    <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-black text-white mb-3 md:mb-4">Instant Price Estimate</h2>
                    <p class="text-teal-100 max-w-2xl mx-auto text-sm sm:text-base">Get a transparent, upfront price range for your cleaning needs before booking a provider.</p>
                </div>
                
                <div class="bg-white rounded-2xl sm:rounded-[2.5rem] md:rounded-[3rem] p-4 sm:p-6 md:p-10 lg:p-12 shadow-2xl w-full max-w-full overflow-x-hidden" data-aos="zoom-in" data-aos-duration="800">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 md:gap-10 lg:gap-12">
                        
                        <!-- 8 Form Controls -->
                        <div class="lg:col-span-8 space-y-5 sm:space-y-6">
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 md:gap-6">
                                <!-- 1. Cleaning Type -->
                                <div data-aos="fade-right" data-aos-delay="100">
                                    <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 sm:mb-2">1. Cleaning Type</label>
                                    <select x-model="cleaningType" class="w-full bg-gray-50 border border-gray-200 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 rounded-2xl py-3 px-4 sm:py-3.5 sm:px-5 text-gray-900 font-bold outline-none transition-all cursor-pointer text-sm">
                                        <option value="Regular Home Cleaning">Regular Home Cleaning</option>
                                        <option value="Deep Cleaning">Deep Cleaning</option>
                                        <option value="Kitchen Cleaning">Kitchen Cleaning</option>
                                        <option value="Bathroom Cleaning">Bathroom Cleaning</option>
                                        <option value="Sofa Cleaning">Sofa Cleaning</option>
                                        <option value="Move-in / Move-out Cleaning">Move-in / Move-out Cleaning</option>
                                    </select>
                                </div>
                                
                                <!-- 2. Property Type -->
                                <div data-aos="fade-left" data-aos-delay="100">
                                    <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 sm:mb-2">2. Property Type</label>
                                    <select x-model="propertyType" class="w-full bg-gray-50 border border-gray-200 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 rounded-2xl py-3 px-4 sm:py-3.5 sm:px-5 text-gray-900 font-bold outline-none transition-all cursor-pointer text-sm">
                                        <option value="Studio / Single Room">Studio / Single Room</option>
                                        <option value="Apartment">Apartment</option>
                                        <option value="House">House</option>
                                        <option value="Office">Office</option>
                                    </select>
                                </div>

                                <!-- 3. Number of Rooms -->
                                <div>
                                    <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 sm:mb-2">3. Number of Rooms</label>
                                    <select x-model="numRooms" class="w-full bg-gray-50 border border-gray-200 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 rounded-2xl py-3 px-4 sm:py-3.5 sm:px-5 text-gray-900 font-bold outline-none transition-all cursor-pointer text-sm">
                                        <option value="1 Room">1 Room</option>
                                        <option value="2 Rooms">2 Rooms</option>
                                        <option value="3 Rooms">3 Rooms</option>
                                        <option value="4+ Rooms">4+ Rooms</option>
                                    </select>
                                </div>

                                <!-- 4. Number of Bathrooms -->
                                <div>
                                    <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 sm:mb-2">4. Number of Bathrooms</label>
                                    <select x-model="numBathrooms" class="w-full bg-gray-50 border border-gray-200 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 rounded-2xl py-3 px-4 sm:py-3.5 sm:px-5 text-gray-900 font-bold outline-none transition-all cursor-pointer text-sm">
                                        <option value="1">1 Bathroom</option>
                                        <option value="2">2 Bathrooms</option>
                                        <option value="3+">3+ Bathrooms</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 md:gap-6">
                                <!-- 5. Kitchen Cleaning Required -->
                                <div>
                                    <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 sm:mb-2">5. Kitchen Cleaning Required</label>
                                    <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
                                        <button type="button" @click="kitchenRequired = 'Yes'" 
                                                :class="kitchenRequired === 'Yes' ? 'bg-teal-50 border-teal-500 text-teal-700' : 'bg-gray-50 border-gray-200 text-gray-500 hover:bg-gray-100'"
                                                class="flex-1 py-2.5 sm:py-3 border-2 rounded-xl sm:rounded-2xl font-bold transition-all text-[11px] sm:text-xs">Yes</button>
                                        <button type="button" @click="kitchenRequired = 'No'" 
                                                :class="kitchenRequired === 'No' ? 'bg-teal-50 border-teal-500 text-teal-700' : 'bg-gray-50 border-gray-200 text-gray-500 hover:bg-gray-100'"
                                                class="flex-1 py-2.5 sm:py-3 border-2 rounded-xl sm:rounded-2xl font-bold transition-all text-[11px] sm:text-xs">No</button>
                                    </div>
                                </div>

                                <!-- 6. Sofa / Furniture Cleaning Required -->
                                <div>
                                    <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 sm:mb-2">6. Sofa / Furniture Cleaning</label>
                                    <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
                                        <button type="button" @click="sofaRequired = 'Yes'" 
                                                :class="sofaRequired === 'Yes' ? 'bg-teal-50 border-teal-500 text-teal-700' : 'bg-gray-50 border-gray-200 text-gray-500 hover:bg-gray-100'"
                                                class="flex-1 py-2.5 sm:py-3 border-2 rounded-xl sm:rounded-2xl font-bold transition-all text-[11px] sm:text-xs">Yes</button>
                                        <button type="button" @click="sofaRequired = 'No'" 
                                                :class="sofaRequired === 'No' ? 'bg-teal-50 border-teal-500 text-teal-700' : 'bg-gray-50 border-gray-200 text-gray-500 hover:bg-gray-100'"
                                                class="flex-1 py-2.5 sm:py-3 border-2 rounded-xl sm:rounded-2xl font-bold transition-all text-[11px] sm:text-xs">No</button>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 md:gap-6">
                                <!-- 7. Home Condition -->
                                <div>
                                    <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 sm:mb-2">7. Home Condition</label>
                                    <select x-model="homeCondition" class="w-full bg-gray-50 border border-gray-200 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 rounded-2xl py-3 px-4 sm:py-3.5 sm:px-5 text-gray-900 font-bold outline-none transition-all cursor-pointer text-sm">
                                        <option value="Normal">Normal</option>
                                        <option value="Moderate Dirt">Moderate Dirt</option>
                                        <option value="Heavy Dirt">Heavy Dirt</option>
                                    </select>
                                </div>

                                <!-- 8. Urgency Level -->
                                <div>
                                    <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 sm:mb-2">8. Urgency Level</label>
                                    <select x-model="urgency" class="w-full bg-gray-50 border border-gray-200 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 rounded-2xl py-3 px-4 sm:py-3.5 sm:px-5 text-gray-900 font-bold outline-none transition-all cursor-pointer text-sm">
                                        <option value="Normal Booking">Normal Booking</option>
                                        <option value="Same Day Service">Same Day Service</option>
                                        <option value="Emergency Cleaning">Emergency Cleaning</option>
                                    </select>
                                </div>
                            </div>

                        </div>
                        
                        <!-- Output Panel -->
                        <div class="lg:col-span-4" data-aos="fade-left" data-aos-delay="400">
                            <div class="bg-gray-900 rounded-2xl sm:rounded-[2rem] p-5 sm:p-6 md:p-8 h-full flex flex-col text-white relative overflow-hidden shadow-2xl justify-between">
                                <div class="absolute top-0 right-0 w-32 h-32 bg-teal-500 rounded-full blur-[50px] opacity-20"></div>
                                
                                <div class="relative z-10">
                                    <p class="text-gray-400 font-bold uppercase tracking-widest text-[10px] sm:text-xs mb-2">Estimated Cleaning Cost</p>
                                    <div class="mb-6">
                                        <span class="text-2xl sm:text-3xl lg:text-4xl font-black text-teal-400" x-text="estimate.costRange"></span>
                                    </div>
                                    
                                    <div class="space-y-4 mb-6 pb-6 border-b border-gray-800">
                                        <div class="flex items-center gap-3 text-sm text-gray-300">
                                            <i class="fa-solid fa-stopwatch text-teal-400 text-base sm:text-lg"></i>
                                            <span class="text-[11px] sm:text-xs">Est. Duration: <span class="font-bold text-white" x-text="estimate.duration"></span></span>
                                        </div>
                                    </div>

                                    <p class="text-[11px] sm:text-xs text-gray-400 leading-relaxed mb-6">
                                        <i class="fa-solid fa-circle-info text-teal-400 mr-1"></i>
                                        <strong>Note:</strong> Final price may vary after provider inspection.
                                    </p>
                                </div>
                                
                                <button type="button" @click="scrollToProviders()" class="relative z-10 w-full py-3.5 sm:py-4 bg-teal-500 text-white font-black rounded-xl hover:bg-teal-400 hover:scale-[1.02] transition-all uppercase tracking-widest text-[10px] sm:text-xs shadow-lg flex items-center justify-center gap-2">
                                    Book a Provider <i class="fa-solid fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. WORKERS / CLEANERS SECTION -->
        <section id="workers" class="py-24 px-4 bg-gray-50 border-t border-gray-100 relative">
            <div class="max-w-7xl mx-auto relative z-10">
                <div class="flex flex-col md:flex-row justify-between items-end gap-8 mb-16" data-aos="fade-right">
                    <div class="max-w-2xl">
                        <span class="text-teal-600 font-black text-[10px] uppercase tracking-[0.3em] mb-4 block">Nearby Professionals</span>
                        <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-4">Available Cleaners</h2>
                        <p class="text-gray-500 text-sm">Background-checked and highly rated cleaners ready to serve you.</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    @forelse($workers as $index => $worker)
                        @php
                            $sp = $worker->serviceProvider;
                            $avgRating = number_format($sp->avg_rating ?? 5.0, 1);
                            $reviewCount = $sp ? $sp->reviews->count() : 0;
                            $completedJobs = $sp ? $sp->bookings->where('status', 'completed')->count() : 0;
                        @endphp
                        <div class="bg-white rounded-3xl p-6 shadow-lg hover:shadow-2xl border border-gray-200 transition-all duration-300 group flex flex-col h-full relative overflow-hidden cursor-pointer hover:scale-[1.02]" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                            <div class="absolute top-0 left-0 w-full h-2 bg-teal-500 group-hover:bg-teal-600 transition-colors"></div>
                            
                            <div class="flex items-start gap-4 mb-6 pt-2">
                                <div class="relative">
                                    <img src="{{ $sp->profile_picture ? asset($sp->profile_picture) : ($worker->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.urlencode($worker->name).'&background=14b8a6&color=fff') }}" 
                                         class="w-16 h-16 rounded-full object-cover border-2 border-gray-100 group-hover:border-teal-400 transition-colors">
                                    @if($sp->is_online ?? false)
                                        <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 border-2 border-white rounded-full" title="Online Now"></div>
                                    @endif
                                </div>
                                <div>
                                    <h4 class="text-xl font-black text-gray-900 group-hover:text-teal-600 transition-colors">{{ $worker->name }}</h4>
                                    <div class="flex items-center gap-1 text-yellow-400 text-sm">
                                        <i class="fa-solid fa-star"></i>
                                        <span class="text-gray-900 font-bold">{{ $avgRating }}</span>
                                        <span class="text-gray-400 font-medium text-xs ml-1">({{ $reviewCount }})</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="space-y-3 mb-8 flex-grow">
                                <div class="flex items-center gap-3 text-sm text-gray-600">
                                    <div class="w-8 h-8 rounded-full bg-teal-50 text-teal-600 flex items-center justify-center group-hover:bg-teal-100 transition-colors">
                                        <i class="fa-solid fa-clock"></i>
                                    </div>
                                    <span>{{ $sp->experience ?? '2+' }} Years Experience</span>
                                </div>
                                <div class="flex items-center gap-3 text-sm text-gray-600">
                                    <div class="w-8 h-8 rounded-full bg-green-50 text-green-600 flex items-center justify-center group-hover:bg-green-100 transition-colors">
                                        <i class="fa-solid fa-shield-check"></i>
                                    </div>
                                    <span>Background Verified</span>
                                </div>
                            </div>
                            
                            <div class="space-y-2">
                                <button type="button" 
                                        @click="openBookingModal({
                                            id: {{ $worker->id }},
                                            name: '{{ addslashes($worker->name) }}',
                                            city: '{{ addslashes($sp->city ?? 'Karachi') }}',
                                            area: '{{ addslashes($sp->area ?? '') }}',
                                            photo: '{{ $sp->profile_picture ? asset($sp->profile_picture) : ($worker->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.urlencode($worker->name).'&background=14b8a6&color=fff') }}',
                                            avg_rating: '{{ $avgRating }}',
                                            reviews_count: {{ $reviewCount }},
                                            service_id: {{ $sp->services->first()->id ?? 0 }}
                                        })"
                                        class="w-full py-3.5 bg-teal-500 text-white font-bold rounded-xl text-center text-sm hover:bg-teal-600 transition-colors border border-teal-500 hover:border-teal-600 shadow-md group-hover:shadow-lg flex items-center justify-center gap-2">
                                    <span>Book Service</span> <i class="fa-solid fa-calendar-check"></i>
                                </button>
                                <a href="{{ route('worker.detail', $worker->id) }}" class="block w-full py-2.5 bg-gray-100 text-gray-700 font-bold rounded-xl text-center text-xs hover:bg-gray-200 transition-colors">
                                    View Profile
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-20 bg-white rounded-3xl border border-gray-100">
                            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-2xl text-gray-300 mx-auto mb-4">
                                <i class="fa-solid fa-user-slash"></i>
                            </div>
                            <p class="text-gray-500 font-medium">No cleaners currently available in this area.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
        
        <!-- 6. TRUST SECTION -->
        <section class="py-16 px-4 bg-white border-b border-gray-100">
            <div class="max-w-7xl mx-auto flex flex-wrap justify-center gap-12 md:gap-20">
                <div class="flex items-center gap-4 group cursor-pointer" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-12 h-12 bg-green-50 rounded-full flex items-center justify-center text-green-600 text-xl group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-shield-check"></i>
                    </div>
                    <div>
                        <h4 class="font-black text-gray-900 text-sm">Background Checked</h4>
                        <p class="text-xs text-gray-500">Verified professionals</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4 group cursor-pointer" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-12 h-12 bg-teal-50 rounded-full flex items-center justify-center text-teal-600 text-xl group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <div>
                        <h4 class="font-black text-gray-900 text-sm">24/7 Support</h4>
                        <p class="text-xs text-gray-500">Always here to help</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4 group cursor-pointer" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-12 h-12 bg-yellow-50 rounded-full flex items-center justify-center text-yellow-600 text-xl group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-face-smile"></i>
                    </div>
                    <div>
                        <h4 class="font-black text-gray-900 text-sm">Satisfaction Guarantee</h4>
                        <p class="text-xs text-gray-500">Not happy? We'll fix it</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- PROVIDER BOOKING REQUEST MODAL WITH LOCATION BUTTON UNDER FULL STREET ADDRESS -->
        <div x-show="showModal" x-cloak 
             class="fixed inset-0 z-50 overflow-y-auto overflow-x-hidden flex items-start justify-center px-2 sm:px-4 pt-20 sm:pt-24 pb-6 bg-gray-900/80 backdrop-blur-sm w-full min-w-0"
             style="padding-top: 6rem; padding-bottom: 2rem;"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            
            <div class="bg-white rounded-2xl sm:rounded-3xl w-full max-w-[min(100%,42rem)] shadow-2xl border border-gray-100 relative my-0 min-w-0 shrink-0 max-h-[calc(100vh-7rem)] flex flex-col overflow-hidden" @click.away="closeBookingModal()">
                
                <!-- Modal Header -->
                <div class="bg-gradient-to-r from-slate-900 to-teal-900 p-4 sm:p-5 md:p-6 text-white flex justify-between items-center gap-3 flex-wrap w-full max-w-full shrink-0">
                    <div class="min-w-0 flex-1 break-words">
                        <span class="text-[10px] font-black text-teal-300 uppercase tracking-widest block">Service Request</span>
                        <h3 class="text-lg sm:text-xl font-black">Book Selected Provider</h3>
                    </div>
                    <button type="button" @click="closeBookingModal()" class="w-9 h-9 flex-shrink-0 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center text-white text-sm transition-colors">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <!-- Modal Form (Scrollable Body) -->
                <form action="{{ route('bookings.store') }}" method="POST" class="p-4 sm:p-5 md:p-8 space-y-4 sm:space-y-5 w-full max-w-full overflow-y-auto overflow-x-hidden min-w-0 min-h-0 flex-1">
                    @csrf
                    
                    <input type="hidden" name="provider_id" :value="selectedWorker ? selectedWorker.id : ''">
                    <input type="hidden" name="service_id" :value="selectedWorker ? selectedWorker.service_id : ''">
                    
                    <!-- Estimator Payload JSON -->
                    <input type="hidden" name="estimator_details" :value="JSON.stringify({
                        service_category: 'Home Cleaning',
                        cleaning_type: cleaningType,
                        property_type: propertyType,
                        num_rooms: numRooms,
                        num_bathrooms: numBathrooms,
                        kitchen_required: kitchenRequired,
                        sofa_required: sofaRequired,
                        home_condition: homeCondition,
                        urgency_level: urgency,
                        estimated_cost_min: estimate.minCost,
                        estimated_cost_max: estimate.maxCost,
                        estimated_cost_range: estimate.costRange,
                        estimated_duration: estimate.duration
                    })">

                    <!-- Target Provider Info -->
                    <div class="bg-teal-50/70 border border-teal-100 rounded-2xl p-3 sm:p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <img :src="selectedWorker ? selectedWorker.photo : ''" class="w-11 h-11 sm:w-12 sm:h-12 rounded-full object-cover border-2 border-teal-300 flex-shrink-0">
                            <div>
                                <h4 class="font-black text-gray-900 text-sm" x-text="selectedWorker ? selectedWorker.name : ''"></h4>
                                <p class="text-xs text-gray-500 flex items-center gap-1">
                                    <i class="fa-solid fa-star text-amber-500"></i>
                                    <span class="font-bold text-gray-900" x-text="selectedWorker ? selectedWorker.avg_rating : ''"></span>
                                    <span x-text="selectedWorker ? '(' + selectedWorker.reviews_count + ' reviews)' : ''"></span>
                                </p>
                            </div>
                        </div>
                        <span class="px-3 py-1 bg-teal-600 text-white font-bold rounded-full text-[10px] uppercase tracking-wider self-start sm:self-center">
                            Selected Cleaner
                        </span>
                    </div>

                    <!-- Estimator Requirements Linked Box -->
                    <div class="bg-gray-900 text-white rounded-2xl p-3 sm:p-4 space-y-2 text-[11px] sm:text-xs min-w-0">
                        <div class="flex justify-between items-center border-b border-gray-800 pb-2 gap-2 min-w-0">
                            <span class="font-bold text-teal-400 uppercase text-[10px] tracking-wider whitespace-nowrap truncate max-w-[140px] sm:max-w-none">Estimator Requirements</span>
                            <span class="font-black text-amber-400 text-right break-words" x-text="estimate.costRange"></span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 sm:gap-2 text-gray-300 text-[11px]">
                            <div>• Cleaning: <strong class="text-white" x-text="cleaningType"></strong></div>
                            <div>• Property: <strong class="text-white" x-text="propertyType"></strong></div>
                            <div>• Rooms: <strong class="text-white" x-text="numRooms"></strong></div>
                            <div>• Bathrooms: <strong class="text-white" x-text="numBathrooms"></strong></div>
                            <div>• Kitchen: <strong class="text-white" x-text="kitchenRequired"></strong></div>
                            <div>• Sofa: <strong class="text-white" x-text="sofaRequired"></strong></div>
                            <div>• Condition: <strong class="text-white" x-text="homeCondition"></strong></div>
                            <div>• Urgency: <strong class="text-white" x-text="urgency"></strong></div>
                        </div>
                    </div>

                    <!-- Date & Time -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        <div>
                            <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">Preferred Date *</label>
                            <input type="date" name="booking_date" required min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2.5 sm:py-3 px-3 sm:px-4 text-[11px] sm:text-xs font-bold text-gray-900 outline-none focus:border-teal-500">
                        </div>
                        <div>
                            <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">Preferred Time *</label>
                            <input type="time" name="booking_time" required value="10:00"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2.5 sm:py-3 px-3 sm:px-4 text-[11px] sm:text-xs font-bold text-gray-900 outline-none focus:border-teal-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        <div>
                            <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">City *</label>
                            <input type="text" name="city" id="modal_booking_city" required :value="selectedWorker ? selectedWorker.city : 'Karachi'"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2.5 sm:py-3 px-3 sm:px-4 text-[11px] sm:text-xs font-bold text-gray-900 outline-none focus:border-teal-500">
                        </div>
                        <div>
                            <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">Area / Suburb *</label>
                            <input type="text" name="area" id="modal_booking_area" required placeholder="e.g. Gulshan-e-Iqbal, Clifton"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2.5 sm:py-3 px-3 sm:px-4 text-[11px] sm:text-xs font-bold text-gray-900 outline-none focus:border-teal-500">
                        </div>
                    </div>

                    <!-- FULL STREET ADDRESS FIELD WITH USE CURRENT LOCATION BUTTON DIRECTLY BELOW -->
                    <div>
                        <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">Full Street Address *</label>
                        <textarea name="address" id="modal_booking_address" required rows="2" placeholder="House #, Street name, Landmark..."
                                  class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2.5 sm:py-3 px-3 sm:px-4 text-[11px] sm:text-xs font-bold text-gray-900 outline-none focus:border-teal-500"></textarea>
                        
                        <!-- CURRENT LOCATION BUTTON DIRECTLY UNDER FULL STREET ADDRESS -->
                        <div class="mt-2 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <button type="button" id="modal-loc-btn" onclick="getModalCurrentLocation()" 
                                    class="inline-flex items-center justify-center sm:justify-start gap-2 px-3.5 py-1.5 rounded-xl bg-teal-50 border border-teal-200 text-teal-700 text-[11px] sm:text-xs font-bold hover:bg-teal-100 hover:border-teal-300 transition-all shadow-sm w-full sm:w-auto">
                                <i class="fa-solid fa-location-crosshairs text-teal-600"></i> Use Current Location
                            </button>
                            <span id="modal-loc-status" class="text-[11px] text-gray-400 font-medium text-center sm:text-right"></span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">Payment Method</label>
                        <select name="payment_method" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2.5 sm:py-3 px-3 sm:px-4 text-[11px] sm:text-xs font-bold text-gray-900 outline-none focus:border-teal-500">
                            <option value="cash">Cash on Service Completion</option>
                            <option value="card">Fixify Wallet / Card</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">Notes for Cleaner (Optional)</label>
                        <textarea name="message" rows="2" placeholder="Any additional instructions..."
                                  class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2.5 sm:py-3 px-3 sm:px-4 text-[11px] sm:text-xs font-medium text-gray-900 outline-none focus:border-teal-500"></textarea>
                    </div>

                    <!-- Modal Action Buttons -->
                    <div class="pt-3 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 sm:gap-3 border-t border-gray-100">
                        <button type="button" @click="closeBookingModal()" class="w-full sm:w-auto px-5 py-2.5 sm:py-3 text-[11px] sm:text-xs font-bold text-gray-600 hover:text-gray-900 hover:bg-gray-50 rounded-lg transition-colors">
                            Cancel
                        </button>
                        @if(!auth()->check())
                            <button type="button" onclick="if(typeof showToast==='function'){showToast('Please login to confirm booking.','warning');} setTimeout(function(){window.location.href='{{ route('login') }}?redirect={{ url()->current() }}';},650);" class="w-full sm:w-auto px-6 sm:px-7 py-2.5 sm:py-3 bg-teal-600 hover:bg-teal-500 text-white font-black rounded-xl text-[11px] sm:text-xs uppercase tracking-wider shadow-lg transition-all flex items-center justify-center gap-2">
                                <span>Confirm Booking</span> <i class="fa-solid fa-check"></i>
                            </button>
                        @elseif(auth()->user()->role !== 'customer')
                            <button type="button" onclick="if(typeof showToast==='function'){showToast('Please login as a Customer to confirm booking.','error');}" class="w-full sm:w-auto px-6 sm:px-7 py-2.5 sm:py-3 bg-teal-600 hover:bg-teal-500 text-white font-black rounded-xl text-[11px] sm:text-xs uppercase tracking-wider shadow-lg transition-all flex items-center justify-center gap-2">
                                <span>Confirm Booking</span> <i class="fa-solid fa-check"></i>
                            </button>
                        @else
                            <button type="submit" class="w-full sm:w-auto px-6 sm:px-7 py-2.5 sm:py-3 bg-teal-600 hover:bg-teal-500 text-white font-black rounded-xl text-[11px] sm:text-xs uppercase tracking-wider shadow-lg transition-all flex items-center justify-center gap-2">
                                <span>Confirm Booking</span> <i class="fa-solid fa-check"></i>
                            </button>
                        @endif
                    </div>
                </form>

            </div>
        </div>

    </div>
</div>

<!-- Custom Cursor HTML -->
<div class="custom-cursor"><i class="fa-solid fa-broom"></i></div>
<div class="custom-cursor-follower"></div>

<!-- Custom Cursor JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.matchMedia("(pointer: fine)").matches) {
            const cursor = document.querySelector('.custom-cursor');
            const follower = document.querySelector('.custom-cursor-follower');
            let isHovering = false;
            let mouseX = 0, mouseY = 0;
            let followerX = 0, followerY = 0;

            cursor.style.display = 'flex';
            follower.style.display = 'block';

            document.addEventListener('mousemove', (e) => {
                mouseX = e.clientX;
                mouseY = e.clientY;
                cursor.style.left = mouseX + 'px';
                cursor.style.top = mouseY + 'px';
                if (Math.random() > 0.8 && !isHovering) {
                    createSparkle(mouseX, mouseY);
                }
            });

            const animateFollower = () => {
                let dx = mouseX - followerX;
                let dy = mouseY - followerY;
                followerX += dx * 0.15;
                followerY += dy * 0.15;
                follower.style.left = followerX + 'px';
                follower.style.top = followerY + 'px';
                requestAnimationFrame(animateFollower);
            };
            animateFollower();

            const interactiveElements = document.querySelectorAll('a, button, select, input, textarea, .cursor-pointer');
            interactiveElements.forEach(el => {
                el.addEventListener('mouseenter', () => {
                    isHovering = true;
                    document.body.classList.add('cursor-hover');
                    cursor.innerHTML = '<i class="fa-solid fa-arrow-up"></i>';
                });
                el.addEventListener('mouseleave', () => {
                    isHovering = false;
                    document.body.classList.remove('cursor-hover');
                    cursor.innerHTML = '<i class="fa-solid fa-broom"></i>';
                });
            });

            function createSparkle(x, y) {
                const sparkle = document.createElement('i');
                sparkle.className = 'fa-solid fa-star sparkle-trail';
                const offsetX = (Math.random() - 0.5) * 20;
                const offsetY = (Math.random() - 0.5) * 20;
                sparkle.style.left = (x + offsetX) + 'px';
                sparkle.style.top = (y + offsetY) + 'px';
                document.body.appendChild(sparkle);
                setTimeout(() => { sparkle.remove(); }, 1000);
            }
        }
    });

    // GEOLOCATION FOR BOOKING MODAL
    function getModalCurrentLocation() {
        const btn = document.getElementById('modal-loc-btn');
        const statusSpan = document.getElementById('modal-loc-status');
        
        if (!navigator.geolocation) {
            alert('Geolocation is not supported by your browser.');
            return;
        }

        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-teal-600"></i> Detecting...';
        }
        if (statusSpan) statusSpan.textContent = 'Fetching position...';

        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                
                if (statusSpan) statusSpan.textContent = 'Resolving address...';

                fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`)
                    .then(res => res.json())
                    .then(data => {
                        if (data && data.address) {
                            const addr = data.address;
                            const city = addr.city || addr.town || addr.village || addr.county || '';
                            const area = addr.suburb || addr.neighbourhood || addr.residential || addr.road || '';
                            const fullAddress = data.display_name || '';

                            const addrEl = document.getElementById('modal_booking_address');
                            const cityEl = document.getElementById('modal_booking_city');
                            const areaEl = document.getElementById('modal_booking_area');

                            if (addrEl && fullAddress) addrEl.value = fullAddress;
                            if (cityEl && city) cityEl.value = city;
                            if (areaEl && area) areaEl.value = area;

                            if (statusSpan) statusSpan.textContent = 'Address filled!';
                        } else {
                            const addrEl = document.getElementById('modal_booking_address');
                            if (addrEl) addrEl.value = `Coordinates: ${lat.toFixed(5)}, ${lng.toFixed(5)}`;
                            if (statusSpan) statusSpan.textContent = 'Coordinates filled.';
                        }
                    })
                    .catch(() => {
                        const addrEl = document.getElementById('modal_booking_address');
                        if (addrEl) addrEl.value = `Coordinates: ${lat.toFixed(5)}, ${lng.toFixed(5)}`;
                        if (statusSpan) statusSpan.textContent = 'Coordinates filled.';
                    })
                    .finally(() => {
                        if (btn) {
                            btn.disabled = false;
                            btn.innerHTML = '<i class="fa-solid fa-location-crosshairs text-teal-600"></i> Use Current Location';
                        }
                        setTimeout(() => { if (statusSpan) statusSpan.textContent = ''; }, 4000);
                    });
            },
            function(error) {
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa-solid fa-location-crosshairs text-teal-600"></i> Use Current Location';
                }
                if (statusSpan) statusSpan.textContent = '';
                let msg = 'Unable to fetch current location.';
                if (error.code === error.PERMISSION_DENIED) msg = 'Location access denied. Please enable GPS permissions in your browser.';
                alert(msg);
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    }
</script>
@endsection
