@extends('layouts.main')

@section('content')
<!-- Add Alpine.js for interactivity -->
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<style>
    [x-cloak] { display: none !important; }
    
    :root {
        --brand-yellow: #D4AF37;
        --brand-dark: #111111;
        --soft-teal: #7c3aed;
    }

    @media (min-width: 1024px) {
        body { cursor: none; }
        input, textarea, select { cursor: text; }
    }

    .custom-cursor {
        position: fixed; top: 0; left: 0; width: 32px; height: 32px;
        pointer-events: none; z-index: 9999; transform: translate(-50%, -50%);
        transition: transform 0.1s ease-out; display: none;
        align-items: center; justify-content: center; color: #7c3aed; font-size: 24px;
        filter: drop-shadow(0 4px 6px rgba(124, 58, 237, 0.4));
    }

    .custom-cursor-follower {
        position: fixed; top: 0; left: 0; width: 12px; height: 12px;
        background-color: #D4AF37; border-radius: 50%; pointer-events: none;
        z-index: 9998; transform: translate(-50%, -50%); transition: transform 0.15s ease-out;
        display: none; opacity: 0.6; box-shadow: 0 0 10px rgba(212, 175, 55, 0.6);
    }

    .cursor-hover .custom-cursor { transform: translate(-50%, -50%) scale(1.2); color: #D4AF37; }
    .cursor-hover .custom-cursor-follower { width: 40px; height: 40px; opacity: 0.2; background-color: #7c3aed; }

    .sparkle-trail {
        position: fixed; pointer-events: none; z-index: 9997; color: #7c3aed; font-size: 10px;
        animation: fallAndFade 1s forwards;
    }
    @keyframes fallAndFade {
        0% { transform: translateY(0) scale(1) rotate(0deg); opacity: 0.8; }
        100% { transform: translateY(20px) scale(0) rotate(90deg); opacity: 0; }
    }
</style>

<div class="bg-gray-50 min-h-screen selection:bg-purple-500 selection:text-white relative" 
     x-data="{ 
        // 9 Movers & Packers Estimator Fields
        movingType: 'Home Moving', 
        propertyType: 'House', 
        movingTo: 'Same City',
        numRoomsOrItems: '2 Rooms',
        packingRequirement: 'Complete Packing',
        floorNumber: 'Ground Floor',
        liftAvailable: 'Yes',
        additionalServices: ['Loading', 'Unloading', 'Furniture Assembly'],
        urgency: 'Normal Booking',

        toggleService(srv) {
            if (this.additionalServices.includes(srv)) {
                this.additionalServices = this.additionalServices.filter(s => s !== srv);
            } else {
                this.additionalServices.push(srv);
            }
        },

        get estimate() {
            let baseMin = 12000; let baseMax = 25000; let durMin = 4; let durMax = 8; let unit = 'Hours';

            switch(this.movingType) {
                case 'Home Moving': baseMin = 15000; baseMax = 35000; durMin = 5; durMax = 10; unit = 'Hours'; break;
                case 'Office Moving': baseMin = 25000; baseMax = 55000; durMin = 1; durMax = 2; unit = 'Days'; break;
                case 'Single Item Moving': baseMin = 3000; baseMax = 7000; durMin = 2; durMax = 4; unit = 'Hours'; break;
                case 'Packing Only': baseMin = 8000; baseMax = 18000; durMin = 3; durMax = 6; unit = 'Hours'; break;
                case 'Loading & Transport': baseMin = 10000; baseMax = 22000; durMin = 3; durMax = 6; unit = 'Hours'; break;
            }

            if (this.movingTo === 'Same City') { baseMin *= 1.3; baseMax *= 1.35; }
            else if (this.movingTo === 'Other City') { baseMin *= 2.5; baseMax *= 2.8; durMin = 1; durMax = 3; unit = 'Days'; }

            switch(this.numRoomsOrItems) {
                case '1 Room': break;
                case '2 Rooms': baseMin *= 1.4; baseMax *= 1.4; durMin += 1; durMax += 2; break;
                case '3 Rooms': baseMin *= 1.9; baseMax *= 1.95; durMin += 2; durMax += 3; break;
                case 'Full House': baseMin *= 2.5; baseMax *= 2.6; durMin += 3; durMax += 5; break;
            }

            if (this.packingRequirement === 'Partial Packing') { baseMin += 3000; baseMax += 5000; }
            else if (this.packingRequirement === 'Complete Packing') { baseMin += 6000; baseMax += 10000; }

            if (this.liftAvailable === 'No' && this.floorNumber !== 'Ground Floor') {
                baseMin += 2500; baseMax += 5000;
            }

            if (this.additionalServices.includes('Loading')) { baseMin += 1500; baseMax += 3000; }
            if (this.additionalServices.includes('Unloading')) { baseMin += 1500; baseMax += 3000; }
            if (this.additionalServices.includes('Furniture Assembly')) { baseMin += 2500; baseMax += 5000; }
            if (this.additionalServices.includes('Fragile Item Handling')) { baseMin += 2000; baseMax += 4000; }

            if (this.urgency === 'Same Day Moving') { baseMin += 3000; baseMax += 6000; }
            else if (this.urgency === 'Urgent Request') { baseMin += 5000; baseMax += 9000; }

            baseMin = Math.round(baseMin / 500) * 500;
            baseMax = Math.round(baseMax / 500) * 500;

            return {
                minCost: baseMin,
                maxCost: baseMax,
                costRange: 'Rs ' + baseMin.toLocaleString() + ' - Rs ' + baseMax.toLocaleString(),
                duration: Math.round(durMin) + ' - ' + Math.round(durMax) + ' ' + unit
            };
        },

        selectedWorker: null,
        showModal: false,
        openBookingModal(worker) { this.selectedWorker = worker; this.showModal = true; this.$nextTick(() => { const o = document.querySelector('.fixed.inset-0.z-50.overflow-y-auto'); if (o) o.scrollTop = 0; const f = document.querySelector('.max-h-\\[95vh\\] form, .max-h-\\[90vh\\] form'); if (f) f.scrollTop = 0; window.scrollTo({ top: 0, behavior: 'auto' }); }); },
        closeBookingModal() { this.showModal = false; this.selectedWorker = null; },
        scrollToProviders() { const el = document.getElementById('workers'); if (el) el.scrollIntoView({ behavior: 'smooth' }); }
     }">

    <!-- Background Accents -->
    <div class="fixed top-0 left-0 w-full h-full overflow-hidden pointer-events-none z-0">
        <div class="absolute top-[5%] -left-32 w-[600px] h-[600px] bg-purple-200/40 rounded-full blur-[120px] animate-pulse"></div>
        <div class="absolute top-[30%] -right-32 w-[700px] h-[700px] bg-indigo-100/40 rounded-full blur-[150px] animate-pulse" style="animation-delay: 2s"></div>
        <div class="absolute bottom-[10%] left-1/3 w-[800px] h-[800px] bg-purple-50/60 rounded-full blur-[100px]"></div>
        
        <div class="absolute top-40 left-20 text-purple-200 opacity-50 animate-bounce" style="animation-duration: 3s"><i class="fa-solid fa-box text-4xl"></i></div>
        <div class="absolute bottom-60 left-1/4 text-violet-200 opacity-50 animate-bounce" style="animation-duration: 5s"><i class="fa-solid fa-truck text-3xl"></i></div>
    </div>

    <!-- Sticky Book Button -->
    <div class="fixed bottom-8 right-8 z-50" x-data="{ scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 300)">
        <a href="#estimator" 
           x-show="scrolled"
           x-transition:enter="transition ease-out duration-300"
           x-transition:enter-start="opacity-0 translate-y-10"
           x-transition:enter-end="opacity-100 translate-y-0"
           x-transition:leave="transition ease-in duration-300"
           x-transition:leave-start="opacity-100 translate-y-0"
           x-transition:leave-end="opacity-0 translate-y-10"
           class="flex items-center gap-3 px-8 py-4 bg-purple-600 text-white font-black rounded-full shadow-[0_10px_40px_rgba(124,58,237,0.4)] hover:bg-purple-700 hover:scale-105 transition-all uppercase tracking-widest text-xs border-2 border-white/20 backdrop-blur-md">
            <i class="fa-solid fa-calendar-check"></i> Book Now
        </a>
    </div>

    <div class="relative z-10 cursor-container">
        <!-- 1. HERO SECTION -->
        <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 px-4 overflow-hidden bg-cover bg-center min-h-[90vh] flex items-center justify-center group" style="background-image: url('{{ asset('picture/mover.png') }}');">
            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-[2px]"></div>
            
            <div class="max-w-4xl mx-auto relative z-10 text-center">
                <div data-aos="zoom-out" data-aos-duration="1500">
                    <div class="inline-flex items-center gap-3 px-5 py-2.5 bg-purple-500/20 border border-purple-400/30 rounded-full mb-8 shadow-sm backdrop-blur-md cursor-pointer transform hover:scale-105 transition-transform">
                        <span class="w-2.5 h-2.5 bg-purple-400 rounded-full animate-ping"></span>
                        <span class="text-purple-100 font-black text-[10px] uppercase tracking-[0.2em]">Verified Relocation Experts</span>
                    </div>
                    
                    <h1 class="text-5xl md:text-7xl lg:text-8xl font-black text-white mb-6 leading-[1.1] tracking-tight drop-shadow-2xl">
                        <span class="block">Hassle-Free</span> 
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-indigo-300 relative inline-block">
                            Movers & Packers
                        </span> <br/>
                        <span class="block">Services</span>
                    </h1>
                    
                    <p class="text-gray-200 text-lg md:text-xl font-medium mb-12 leading-relaxed max-w-2xl mx-auto drop-shadow-md">
                        Relocate safely with verified movers. Home shifting, office relocation, furniture disassembly & secure packing.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row items-center gap-4 justify-center">
                        <a href="#estimator" class="w-full sm:w-auto px-10 py-4 bg-purple-600 text-white font-black rounded-2xl shadow-lg hover:bg-purple-500 transition-all uppercase tracking-widest text-xs flex items-center justify-center gap-3">
                            <i class="fa-solid fa-box"></i> Get Instant Estimate
                        </a>
                        <a href="#workers" class="w-full sm:w-auto px-10 py-4 bg-white/10 backdrop-blur-md text-white border border-white/20 font-black rounded-2xl shadow-sm hover:bg-white/20 transition-all uppercase tracking-widest text-xs flex items-center justify-center gap-3">
                            <i class="fa-solid fa-truck text-purple-300"></i> Choose a Mover & Packer
                        </a>
                    </div>

                    <div class="mt-16 flex items-center justify-center gap-6 text-sm font-bold text-gray-300 backdrop-blur-sm bg-black/20 py-4 px-8 rounded-full inline-flex border border-white/10 mx-auto">
                        <div class="flex items-center gap-2 hover:text-purple-400 transition-colors cursor-pointer">
                            <i class="fa-solid fa-shield-check text-purple-400"></i> Verified
                        </div>
                        <div class="w-1.5 h-1.5 bg-gray-500 rounded-full"></div>
                        <div class="flex items-center gap-2 hover:text-yellow-400 transition-colors cursor-pointer">
                            <i class="fa-solid fa-star text-yellow-400"></i> 4.9/5 Rating
                        </div>
                        <div class="w-1.5 h-1.5 bg-gray-500 rounded-full"></div>
                        <div class="flex items-center gap-2 hover:text-indigo-400 transition-colors cursor-pointer">
                            <i class="fa-solid fa-clock text-indigo-400"></i> Safe & Timely Delivery
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. HOW IT WORKS SECTION (3 Steps) -->
        <section class="py-24 px-4 bg-white/50 backdrop-blur-sm border-y border-gray-100">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-16">
                    <span class="text-purple-600 font-black text-[10px] uppercase tracking-[0.3em] mb-4 block">Simple Process</span>
                    <h2 class="text-3xl md:text-5xl font-black text-gray-900">How It Works</h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12 relative">
                    <div class="hidden md:block absolute top-12 left-[15%] right-[15%] h-0.5 bg-gradient-to-r from-purple-100 via-indigo-100 to-purple-100 border-t-2 border-dashed border-gray-200 z-0"></div>
                    
                    <div class="relative z-10 flex flex-col items-center text-center group cursor-pointer">
                        <div class="w-24 h-24 bg-white rounded-3xl shadow-xl border border-gray-50 flex items-center justify-center text-3xl text-purple-600 mb-6 group-hover:-translate-y-2 transition-transform duration-300">
                            <i class="fa-solid fa-truck-ramp-box"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">1. Select Moving Requirements</h3>
                        <p class="text-gray-500 text-sm leading-relaxed max-w-xs">Specify home or office shifting, property size, destination, and packing needs.</p>
                    </div>
                    
                    <div class="relative z-10 flex flex-col items-center text-center group cursor-pointer">
                        <div class="w-24 h-24 bg-white rounded-3xl shadow-xl border border-gray-50 flex items-center justify-center text-3xl text-yellow-500 mb-6 group-hover:-translate-y-2 transition-transform duration-300">
                            <i class="fa-solid fa-calculator"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">2. Get Instant Estimate</h3>
                        <p class="text-gray-500 text-sm leading-relaxed max-w-xs">Our estimator calculates the expected budget range and time required.</p>
                    </div>
                    
                    <div class="relative z-10 flex flex-col items-center text-center group cursor-pointer">
                        <div class="w-24 h-24 bg-white rounded-3xl shadow-xl border border-gray-50 flex items-center justify-center text-3xl text-indigo-600 mb-6 group-hover:-translate-y-2 transition-transform duration-300">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">3. Choose Mover & Book</h3>
                        <p class="text-gray-500 text-sm leading-relaxed max-w-xs">Select a top verified mover and packer team and schedule your shift.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. SERVICES INCLUDED SECTION -->
        <section class="py-32 px-4 relative">
            <div class="max-w-7xl mx-auto">
                <div class="flex flex-col md:flex-row justify-between items-end gap-8 mb-16">
                    <div class="max-w-2xl">
                        <span class="text-purple-600 font-black text-[10px] uppercase tracking-[0.3em] mb-4 block">End-to-End Relocation</span>
                        <h2 class="text-4xl md:text-5xl font-black text-gray-900">Services Included</h2>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Card 1 -->
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 group cursor-pointer">
                        <div class="w-16 h-16 bg-purple-50 rounded-2xl flex items-center justify-center text-2xl text-purple-600 mb-6 group-hover:bg-purple-600 group-hover:text-white transition-colors">
                            <i class="fa-solid fa-house-chimney-window"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">Home Shifting</h3>
                        <p class="text-gray-500 text-sm mb-6 line-clamp-2">Complete house shifting including furniture dismantling, packing, transport, and setup.</p>
                        <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Starting from</p>
                                <p class="font-black text-purple-600">Rs 15,000</p>
                            </div>
                            <a href="#estimator" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-purple-50 group-hover:text-purple-600 transition-colors">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 group cursor-pointer">
                        <div class="w-16 h-16 bg-indigo-50 rounded-2xl flex items-center justify-center text-2xl text-indigo-600 mb-6 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                            <i class="fa-solid fa-building-user"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">Office Relocation</h3>
                        <p class="text-gray-500 text-sm mb-6 line-clamp-2">Corporate office shifting, desk dismantling, IT equipment packing, and transport.</p>
                        <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Starting from</p>
                                <p class="font-black text-indigo-600">Rs 25,000</p>
                            </div>
                            <a href="#estimator" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-indigo-50 group-hover:text-indigo-600 transition-colors">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 group cursor-pointer">
                        <div class="w-16 h-16 bg-violet-50 rounded-2xl flex items-center justify-center text-2xl text-violet-600 mb-6 group-hover:bg-violet-600 group-hover:text-white transition-colors">
                            <i class="fa-solid fa-box"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">Single Item Transport</h3>
                        <p class="text-gray-500 text-sm mb-6 line-clamp-2">Safe transport for heavy sofas, refrigerators, beds, or piano items.</p>
                        <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Starting from</p>
                                <p class="font-black text-violet-600">Rs 3,000</p>
                            </div>
                            <a href="#estimator" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-violet-50 group-hover:text-violet-600 transition-colors">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 group cursor-pointer">
                        <div class="w-16 h-16 bg-purple-50 rounded-2xl flex items-center justify-center text-2xl text-purple-700 mb-6 group-hover:bg-purple-700 group-hover:text-white transition-colors">
                            <i class="fa-solid fa-tape"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">Professional Packing</h3>
                        <p class="text-gray-500 text-sm mb-6 line-clamp-2">Bubble wrapping, corrugated box packing, and fragile item protection.</p>
                        <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Starting from</p>
                                <p class="font-black text-purple-700">Rs 8,000</p>
                            </div>
                            <a href="#estimator" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-purple-50 group-hover:text-purple-700 transition-colors">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card 5 -->
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 group cursor-pointer">
                        <div class="w-16 h-16 bg-indigo-50 rounded-2xl flex items-center justify-center text-2xl text-indigo-700 mb-6 group-hover:bg-indigo-700 group-hover:text-white transition-colors">
                            <i class="fa-solid fa-truck-moving"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">Loading & Transport</h3>
                        <p class="text-gray-500 text-sm mb-6 line-clamp-2">Mazda/Shahzore truck loading, transportation, and unloading at destination.</p>
                        <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Starting from</p>
                                <p class="font-black text-indigo-700">Rs 10,000</p>
                            </div>
                            <a href="#estimator" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-indigo-50 group-hover:text-indigo-700 transition-colors">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. MOVERS & PACKERS ESTIMATOR SECTION -->
        <section id="estimator" class="py-16 sm:py-20 md:py-24 px-3 sm:px-4 bg-purple-700 relative overflow-hidden">
            <div class="max-w-6xl mx-auto relative z-10">
                <div class="text-center mb-10 sm:mb-12 md:mb-16">
                    <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-black text-white mb-3 md:mb-4">Movers & Packers Estimator 📦</h2>
                    <p class="text-purple-100 max-w-2xl mx-auto text-sm sm:text-base">Select your moving requirements to calculate an instant cost range and duration.</p>
                </div>
                
                <div class="bg-white rounded-2xl sm:rounded-[2.5rem] md:rounded-[3rem] p-4 sm:p-6 md:p-10 lg:p-12 shadow-2xl w-full max-w-full overflow-x-hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 md:gap-10 lg:gap-12">
                        
                        <div class="lg:col-span-8 space-y-5 sm:space-y-6">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 md:gap-6">
                                <div>
                                    <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 sm:mb-2">1. Moving Type</label>
                                    <select x-model="movingType" class="w-full bg-gray-50 border border-gray-200 focus:border-purple-500 rounded-2xl py-3 px-4 sm:py-3.5 sm:px-5 text-gray-900 font-bold outline-none text-sm">
                                        <option value="Home Moving">Home Moving</option>
                                        <option value="Office Moving">Office Moving</option>
                                        <option value="Single Item Moving">Single Item Moving</option>
                                        <option value="Packing Only">Packing Only</option>
                                        <option value="Loading & Transport">Loading & Transport</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 sm:mb-2">2. Current Property Type</label>
                                    <select x-model="propertyType" class="w-full bg-gray-50 border border-gray-200 focus:border-purple-500 rounded-2xl py-3 px-4 sm:py-3.5 sm:px-5 text-gray-900 font-bold outline-none text-sm">
                                        <option value="Single Room">Single Room</option>
                                        <option value="Apartment">Apartment</option>
                                        <option value="House">House</option>
                                        <option value="Office">Office</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 sm:mb-2">3. Moving Destination</label>
                                    <select x-model="movingTo" class="w-full bg-gray-50 border border-gray-200 focus:border-purple-500 rounded-2xl py-3 px-4 sm:py-3.5 sm:px-5 text-gray-900 font-bold outline-none text-sm">
                                        <option value="Same Area">Same Area / Suburb</option>
                                        <option value="Same City">Same City</option>
                                        <option value="Other City">Other City</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 sm:mb-2">4. Number of Rooms / Items</label>
                                    <select x-model="numRoomsOrItems" class="w-full bg-gray-50 border border-gray-200 focus:border-purple-500 rounded-2xl py-3 px-4 sm:py-3.5 sm:px-5 text-gray-900 font-bold outline-none text-sm">
                                        <option value="1 Room">1 Room</option>
                                        <option value="2 Rooms">2 Rooms</option>
                                        <option value="3 Rooms">3 Rooms</option>
                                        <option value="Full House">Full House</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5 md:gap-6">
                                <div>
                                    <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 sm:mb-2">5. Packing Requirement</label>
                                    <select x-model="packingRequirement" class="w-full bg-gray-50 border border-gray-200 focus:border-purple-500 rounded-2xl py-3 px-3 sm:py-3.5 sm:px-4 text-gray-900 font-bold outline-none text-[11px] sm:text-xs">
                                        <option value="No Packing">No Packing</option>
                                        <option value="Partial Packing">Partial Packing</option>
                                        <option value="Complete Packing">Complete Packing</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 sm:mb-2">6. Floor Number</label>
                                    <select x-model="floorNumber" class="w-full bg-gray-50 border border-gray-200 focus:border-purple-500 rounded-2xl py-3 px-3 sm:py-3.5 sm:px-4 text-gray-900 font-bold outline-none text-[11px] sm:text-xs">
                                        <option value="Ground Floor">Ground Floor</option>
                                        <option value="1st - 3rd Floor">1st - 3rd Floor</option>
                                        <option value="4th+ Floor">4th+ Floor</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 sm:mb-2">7. Lift Available</label>
                                    <select x-model="liftAvailable" class="w-full bg-gray-50 border border-gray-200 focus:border-purple-500 rounded-2xl py-3 px-3 sm:py-3.5 sm:px-4 text-gray-900 font-bold outline-none text-[11px] sm:text-xs">
                                        <option value="Yes">Yes (Elevator Available)</option>
                                        <option value="No">No (Stairs Only)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 md:gap-6">
                                <div>
                                    <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 sm:mb-2">8. Urgency Level</label>
                                    <select x-model="urgency" class="w-full bg-gray-50 border border-gray-200 focus:border-purple-500 rounded-2xl py-3 px-4 sm:py-3.5 sm:px-5 text-gray-900 font-bold outline-none text-sm">
                                        <option value="Normal Booking">Normal Booking</option>
                                        <option value="Same Day Moving">Same Day Moving</option>
                                        <option value="Urgent Request">Urgent Request</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest mb-2 sm:mb-3">9. Additional Services</label>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                        <template x-for="srv in ['Loading', 'Unloading', 'Furniture Assembly', 'Fragile Item Handling']">
                                            <button type="button" @click="toggleService(srv)" 
                                                    :class="additionalServices.includes(srv) ? 'bg-purple-50 border-purple-500 text-purple-800 font-bold' : 'bg-gray-50 border-gray-200 text-gray-600'" 
                                                    class="py-2.5 px-2 sm:px-3 rounded-xl border text-[11px] transition-all flex items-center justify-between gap-2">
                                                <span x-text="srv"></span>
                                                <i class="fa-solid" :class="additionalServices.includes(srv) ? 'fa-check-circle text-purple-600' : 'fa-circle text-gray-300'"></i>
                                            </button>
                                        </template>
                                    </div>
                                </div>
                            </div>

                        </div>
                        
                        <div class="lg:col-span-4">
                            <div class="bg-gray-900 rounded-2xl sm:rounded-[2rem] p-5 sm:p-6 md:p-8 h-full flex flex-col text-white justify-between shadow-2xl">
                                <div>
                                    <p class="text-gray-400 font-bold uppercase text-[10px] sm:text-xs mb-2">Estimated Moving Cost</p>
                                    <div class="mb-4">
                                        <span class="text-2xl sm:text-3xl lg:text-4xl font-black text-purple-400" x-text="estimate.costRange"></span>
                                    </div>
                                    <div class="mb-4 pb-4 border-b border-gray-800">
                                        <p class="text-[10px] sm:text-xs text-gray-400 font-bold uppercase mb-1">Estimated Duration</p>
                                        <p class="text-lg sm:text-xl font-bold text-purple-300"><i class="fa-solid fa-clock mr-1"></i> <span x-text="estimate.duration"></span></p>
                                    </div>

                                    <div class="bg-gray-800/80 rounded-2xl p-3 sm:p-4 mb-6 space-y-1.5 text-[11px] sm:text-xs text-gray-300">
                                        <p class="font-bold text-purple-400 uppercase text-[10px] tracking-wider mb-2">Includes Summary</p>
                                        <p><i class="fa-solid fa-check text-green-400 mr-2"></i> Packing: <strong class="text-white" x-text="packingRequirement"></strong></p>
                                        <p><i class="fa-solid fa-check text-green-400 mr-2"></i> Loading & Unloading</p>
                                        <p><i class="fa-solid fa-check text-green-400 mr-2"></i> Transport to <span x-text="movingTo"></span></p>
                                    </div>

                                    <p class="text-[11px] sm:text-xs text-gray-400 leading-relaxed mb-6">
                                        <i class="fa-solid fa-circle-info text-purple-400 mr-1"></i>
                                        <strong>Note:</strong> Final price may vary after provider inspection.
                                    </p>
                                </div>
                                <button type="button" @click="scrollToProviders()" class="w-full py-3.5 sm:py-4 bg-purple-600 text-white font-black rounded-xl hover:bg-purple-500 transition-all uppercase tracking-widest text-[10px] sm:text-xs shadow-lg flex items-center justify-center gap-2">
                                    Choose a Mover & Packer <i class="fa-solid fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. AVAILABLE MOVERS SECTION -->
        <section id="workers" class="py-24 px-4 bg-gray-50 border-t border-gray-100">
            <div class="max-w-7xl mx-auto">
                <div class="mb-16">
                    <span class="text-purple-600 font-black text-[10px] uppercase tracking-[0.3em] mb-4 block">Verified Relocation Experts</span>
                    <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-4">Available Movers & Packers</h2>
                    <p class="text-gray-500 text-sm">Background-checked movers and packers ready for your home or office shift.</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    @forelse($workers as $index => $worker)
                        @php
                            $sp = $worker->serviceProvider;
                            $avgRating = number_format($sp->avg_rating ?? 5.0, 1);
                            $reviewCount = $sp ? $sp->reviews->count() : 0;
                        @endphp
                        <div class="bg-white rounded-3xl p-6 shadow-lg hover:shadow-2xl border border-gray-200 transition-all flex flex-col justify-between">
                            <div>
                                <div class="flex items-start gap-4 mb-6">
                                    <img src="{{ $sp->profile_picture ? asset($sp->profile_picture) : ($worker->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.urlencode($worker->name).'&background=7c3aed&color=fff') }}" 
                                         class="w-16 h-16 rounded-full object-cover border-2 border-gray-100">
                                    <div>
                                        <h4 class="text-xl font-black text-gray-900">{{ $worker->name }}</h4>
                                        <div class="flex items-center gap-1 text-yellow-400 text-sm">
                                            <i class="fa-solid fa-star"></i>
                                            <span class="text-gray-900 font-bold">{{ $avgRating }}</span>
                                            <span class="text-gray-400 text-xs ml-1">({{ $reviewCount }})</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="space-y-2 mb-6 text-sm text-gray-600">
                                    <div><i class="fa-solid fa-clock text-purple-500 mr-2"></i> {{ $sp->experience ?? '4+' }} Years Experience</div>
                                    <div><i class="fa-solid fa-shield-check text-green-500 mr-2"></i> Background Verified</div>
                                </div>
                            </div>
                            
                            <button type="button" 
                                    @click="openBookingModal({
                                        id: {{ $worker->id }},
                                        name: '{{ addslashes($worker->name) }}',
                                        city: '{{ addslashes($sp->city ?? 'Karachi') }}',
                                        area: '{{ addslashes($sp->area ?? '') }}',
                                        photo: '{{ $sp->profile_picture ? asset($sp->profile_picture) : ($worker->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.urlencode($worker->name).'&background=7c3aed&color=fff') }}',
                                        avg_rating: '{{ $avgRating }}',
                                        reviews_count: {{ $reviewCount }},
                                        service_id: {{ $sp->services->first()->id ?? 0 }}
                                    })"
                                    class="w-full py-3.5 bg-purple-600 text-white font-bold rounded-xl text-center text-sm hover:bg-purple-700 transition-colors shadow-md">
                                Book Service <i class="fa-solid fa-calendar-check ml-1"></i>
                            </button>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-20 bg-white rounded-3xl border border-gray-100">
                            <p class="text-gray-500 font-medium">No movers & packers currently available in this area.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- 6. TRUST SECTION -->
        <section class="py-16 px-4 bg-white border-b border-gray-100">
            <div class="max-w-7xl mx-auto flex flex-wrap justify-center gap-12 md:gap-20">
                <div class="flex items-center gap-4 group cursor-pointer">
                    <div class="w-12 h-12 bg-purple-50 rounded-full flex items-center justify-center text-purple-600 text-xl group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-shield-check"></i>
                    </div>
                    <div>
                        <h4 class="font-black text-gray-900 text-sm">Background Checked</h4>
                        <p class="text-xs text-gray-500">Verified movers</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4 group cursor-pointer">
                    <div class="w-12 h-12 bg-indigo-50 rounded-full flex items-center justify-center text-indigo-600 text-xl group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <div>
                        <h4 class="font-black text-gray-900 text-sm">24/7 Support</h4>
                        <p class="text-xs text-gray-500">Always available</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4 group cursor-pointer">
                    <div class="w-12 h-12 bg-violet-50 rounded-full flex items-center justify-center text-violet-600 text-xl group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-face-smile"></i>
                    </div>
                    <div>
                        <h4 class="font-black text-gray-900 text-sm">Satisfaction Guarantee</h4>
                        <p class="text-xs text-gray-500">Safe relocation</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- BOOKING MODAL WITH LOCATION BUTTON -->
        <div x-show="showModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto overflow-x-hidden flex items-start justify-center px-2 sm:px-4 pt-20 sm:pt-24 pb-6 bg-gray-900/80 backdrop-blur-sm w-full min-w-0" style="padding-top: 6rem; padding-bottom: 2rem;">
            <div class="bg-white rounded-2xl sm:rounded-3xl w-full max-w-[min(100%,42rem)] shadow-2xl border border-gray-100 relative my-0 min-w-0 shrink-0 max-h-[calc(100vh-7rem)] flex flex-col overflow-hidden" @click.away="closeBookingModal()">
                <div class="bg-gradient-to-r from-slate-900 to-purple-950 p-4 sm:p-5 md:p-6 text-white flex justify-between items-center gap-3 flex-wrap w-full max-w-full shrink-0">
                    <div class="min-w-0 flex-1 break-words">
                        <span class="text-[10px] font-black text-purple-300 uppercase tracking-widest block">Movers & Packers Request</span>
                        <h3 class="text-lg sm:text-xl font-black">Book Selected Mover & Packer</h3>
                    </div>
                    <button type="button" @click="closeBookingModal()" class="w-9 h-9 flex-shrink-0 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center text-white"><i class="fa-solid fa-xmark"></i></button>
                </div>

                <form action="{{ route('bookings.store') }}" method="POST" class="p-4 sm:p-5 md:p-8 space-y-4 sm:space-y-5 w-full max-w-full overflow-y-auto overflow-x-hidden min-w-0 min-h-0 flex-1">
                    @csrf
                    <input type="hidden" name="provider_id" :value="selectedWorker ? selectedWorker.id : ''">
                    <input type="hidden" name="service_id" :value="selectedWorker ? selectedWorker.service_id : ''">
                    <input type="hidden" name="estimator_details" :value="JSON.stringify({
                        service_category: 'Movers & Packers',
                        moving_type: movingType,
                        property_type: propertyType,
                        moving_to: movingTo,
                        num_rooms_or_items: numRoomsOrItems,
                        packing_requirement: packingRequirement,
                        floor_number: floorNumber,
                        lift_available: liftAvailable,
                        additional_services: additionalServices,
                        urgency_level: urgency,
                        estimated_cost_min: estimate.minCost,
                        estimated_cost_max: estimate.maxCost,
                        estimated_cost_range: estimate.costRange,
                        estimated_duration: estimate.duration
                    })">

                    <div class="bg-purple-50/70 border border-purple-100 rounded-2xl p-3 sm:p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <img :src="selectedWorker ? selectedWorker.photo : ''" class="w-11 h-11 sm:w-12 sm:h-12 rounded-full object-cover border-2 border-purple-300 flex-shrink-0">
                            <div>
                                <h4 class="font-black text-gray-900 text-sm" x-text="selectedWorker ? selectedWorker.name : ''"></h4>
                                <p class="text-xs text-gray-500"><i class="fa-solid fa-star text-amber-500"></i> <span x-text="selectedWorker ? selectedWorker.avg_rating : ''"></span></p>
                            </div>
                        </div>
                        <span class="px-3 py-1 bg-purple-600 text-white font-bold rounded-full text-[10px] uppercase self-start sm:self-center">Selected Mover</span>
                    </div>

                    <div class="bg-gray-900 text-white rounded-2xl p-3 sm:p-4 space-y-2 text-[11px] sm:text-xs min-w-0">
                        <div class="flex justify-between items-center border-b border-gray-800 pb-2 gap-2 min-w-0">
                            <span class="font-bold text-purple-400 uppercase text-[10px] whitespace-nowrap truncate max-w-[140px] sm:max-w-none">Estimator Requirements</span>
                            <span class="font-black text-amber-400 text-right break-words" x-text="estimate.costRange"></span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 sm:gap-2 text-gray-300 text-[11px]">
                            <div>• Moving Type: <strong class="text-white" x-text="movingType"></strong></div>
                            <div>• Property: <strong class="text-white" x-text="propertyType"></strong></div>
                            <div>• Destination: <strong class="text-white" x-text="movingTo"></strong></div>
                            <div>• Packing: <strong class="text-white" x-text="packingRequirement"></strong></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        <div>
                            <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">Preferred Date *</label>
                            <input type="date" name="booking_date" required min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2.5 sm:py-3 px-3 sm:px-4 text-[11px] sm:text-xs font-bold">
                        </div>
                        <div>
                            <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">Preferred Time *</label>
                            <input type="time" name="booking_time" required value="08:00" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2.5 sm:py-3 px-3 sm:px-4 text-[11px] sm:text-xs font-bold">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        <div>
                            <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">City *</label>
                            <input type="text" name="city" id="movers_booking_city" required :value="selectedWorker ? selectedWorker.city : 'Karachi'" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2.5 sm:py-3 px-3 sm:px-4 text-[11px] sm:text-xs font-bold">
                        </div>
                        <div>
                            <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">Area / Suburb *</label>
                            <input type="text" name="area" id="movers_booking_area" required placeholder="e.g. PECHS, Clifton" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2.5 sm:py-3 px-3 sm:px-4 text-[11px] sm:text-xs font-bold">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">Pickup Full Street Address *</label>
                        <textarea name="address" id="movers_booking_address" required rows="2" placeholder="House #, Pickup location street name..." class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2.5 sm:py-3 px-3 sm:px-4 text-[11px] sm:text-xs font-bold"></textarea>
                        
                        <div class="mt-2 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <button type="button" id="movers-loc-btn" onclick="getMoversCurrentLocation()" class="inline-flex items-center justify-center sm:justify-start gap-2 px-3.5 py-1.5 rounded-xl bg-purple-50 border border-purple-200 text-purple-700 text-[11px] sm:text-xs font-bold hover:bg-purple-100 shadow-sm w-full sm:w-auto">
                                <i class="fa-solid fa-location-crosshairs text-purple-600"></i> Use Current Location
                            </button>
                            <span id="movers-loc-status" class="text-[11px] text-gray-400 font-medium text-center sm:text-right"></span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">Payment Method</label>
                        <select name="payment_method" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2.5 sm:py-3 px-3 sm:px-4 text-[11px] sm:text-xs font-bold">
                            <option value="cash">Cash on Service Completion</option>
                            <option value="card">Fixify Wallet / Card</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">Dropoff Address & Notes (Optional)</label>
                        <textarea name="message" rows="2" placeholder="Dropoff address, specific heavy items..." class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2.5 sm:py-3 px-3 sm:px-4 text-[11px] sm:text-xs font-medium"></textarea>
                    </div>

                    <div class="pt-3 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 sm:gap-3 border-t border-gray-100">
                        <button type="button" @click="closeBookingModal()" class="w-full sm:w-auto px-5 py-2.5 sm:py-3 text-[11px] sm:text-xs font-bold text-gray-600 hover:bg-gray-50 rounded-lg">Cancel</button>
                        @if(!auth()->check())
                            <button type="button" onclick="if(typeof showToast==='function'){showToast('Please login to confirm booking.','warning');} setTimeout(function(){window.location.href='{{ route('login') }}?redirect={{ url()->current() }}';},650);" class="w-full sm:w-auto px-6 sm:px-7 py-2.5 sm:py-3 bg-purple-600 text-white font-black rounded-xl text-[11px] sm:text-xs uppercase shadow-lg">
                                Confirm Booking <i class="fa-solid fa-check"></i>
                            </button>
                        @elseif(auth()->user()->role !== 'customer')
                            <button type="button" onclick="if(typeof showToast==='function'){showToast('Please login as a Customer to confirm booking.','error');}" class="w-full sm:w-auto px-6 sm:px-7 py-2.5 sm:py-3 bg-purple-600 text-white font-black rounded-xl text-[11px] sm:text-xs uppercase shadow-lg">
                                Confirm Booking <i class="fa-solid fa-check"></i>
                            </button>
                        @else
                            <button type="submit" class="w-full sm:w-auto px-6 sm:px-7 py-2.5 sm:py-3 bg-purple-600 text-white font-black rounded-xl text-[11px] sm:text-xs uppercase shadow-lg">
                                Confirm Booking <i class="fa-solid fa-check"></i>
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<div class="custom-cursor"><i class="fa-solid fa-box"></i></div>
<div class="custom-cursor-follower"></div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.matchMedia("(pointer: fine)").matches) {
            const cursor = document.querySelector('.custom-cursor');
            const follower = document.querySelector('.custom-cursor-follower');
            let mouseX = 0, mouseY = 0, followerX = 0, followerY = 0;
            cursor.style.display = 'flex'; follower.style.display = 'block';
            document.addEventListener('mousemove', (e) => {
                mouseX = e.clientX; mouseY = e.clientY;
                cursor.style.left = mouseX + 'px'; cursor.style.top = mouseY + 'px';
            });
            const animate = () => {
                followerX += (mouseX - followerX) * 0.15; followerY += (mouseY - followerY) * 0.15;
                follower.style.left = followerX + 'px'; follower.style.top = followerY + 'px';
                requestAnimationFrame(animate);
            };
            animate();
        }
    });

    function getMoversCurrentLocation() {
        const btn = document.getElementById('movers-loc-btn');
        const statusSpan = document.getElementById('movers-loc-status');
        if (!navigator.geolocation) { alert('Geolocation not supported'); return; }
        if (btn) btn.disabled = true;
        if (statusSpan) statusSpan.textContent = 'Detecting position...';

        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude, lng = position.coords.longitude;
                fetch(`https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`)
                    .then(res => res.json())
                    .then(data => {
                        if (data && data.address) {
                            const addr = data.address;
                            const city = addr.city || addr.town || addr.village || '';
                            const area = addr.suburb || addr.neighbourhood || addr.road || '';
                            document.getElementById('movers_booking_address').value = data.display_name || '';
                            if (city) document.getElementById('movers_booking_city').value = city;
                            if (area) document.getElementById('movers_booking_area').value = area;
                            if (statusSpan) statusSpan.textContent = 'Address filled!';
                        }
                    })
                    .finally(() => {
                        if (btn) btn.disabled = false;
                        setTimeout(() => { if (statusSpan) statusSpan.textContent = ''; }, 3000);
                    });
            },
            function() {
                if (btn) btn.disabled = false;
                alert('Location permission denied.');
            }
        );
    }
</script>
@endsection
