@extends('layouts.main')

@section('content')
<!-- Add Alpine.js for interactivity -->
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<style>
    [x-cloak] { display: none !important; }
    
    :root {
        --brand-yellow: #D4AF37;
        --brand-dark: #111111;
        --soft-teal: #d97706;
    }

    @media (min-width: 1024px) {
        body { cursor: none; }
        input, textarea, select { cursor: text; }
    }

    .custom-cursor {
        position: fixed; top: 0; left: 0; width: 32px; height: 32px;
        pointer-events: none; z-index: 9999; transform: translate(-50%, -50%);
        transition: transform 0.1s ease-out; display: none;
        align-items: center; justify-content: center; color: #d97706; font-size: 24px;
        filter: drop-shadow(0 4px 6px rgba(217, 119, 6, 0.4));
    }

    .custom-cursor-follower {
        position: fixed; top: 0; left: 0; width: 12px; height: 12px;
        background-color: #D4AF37; border-radius: 50%; pointer-events: none;
        z-index: 9998; transform: translate(-50%, -50%); transition: transform 0.15s ease-out;
        display: none; opacity: 0.6; box-shadow: 0 0 10px rgba(212, 175, 55, 0.6);
    }

    .cursor-hover .custom-cursor { transform: translate(-50%, -50%) scale(1.2) rotate(-15deg); color: #D4AF37; }
    .cursor-hover .custom-cursor-follower { width: 40px; height: 40px; opacity: 0.2; background-color: #d97706; }

    .sparkle-trail {
        position: fixed; pointer-events: none; z-index: 9997; color: #d97706; font-size: 10px;
        animation: fallAndFade 1s forwards;
    }
    @keyframes fallAndFade {
        0% { transform: translateY(0) scale(1) rotate(0deg); opacity: 0.8; }
        100% { transform: translateY(20px) scale(0) rotate(90deg); opacity: 0; }
    }
</style>

<div class="bg-gray-50 min-h-screen selection:bg-amber-500 selection:text-white relative" 
     x-data="{ 
        // 7 Carpenter Estimator Fields
        carpenterServiceType: 'Furniture Repair', 
        numItems: '1 Item', 
        sizeOfWorkArea: 'Medium (e.g. Table/Bed)',
        materialType: 'Wood',
        workCondition: 'Minor Repair',
        additionalServices: ['Installation'],
        urgency: 'Normal Booking',

        toggleService(srv) {
            if (this.additionalServices.includes(srv)) {
                this.additionalServices = this.additionalServices.filter(s => s !== srv);
            } else {
                this.additionalServices.push(srv);
            }
        },

        get estimate() {
            let baseMin = 1500; let baseMax = 3000; let durMin = 2; let durMax = 4; let unit = 'Hours';

            switch(this.carpenterServiceType) {
                case 'Furniture Repair': baseMin = 1200; baseMax = 2500; durMin = 2; durMax = 4; unit = 'Hours'; break;
                case 'New Furniture Work': baseMin = 8000; baseMax = 18000; durMin = 2; durMax = 4; unit = 'Days'; break;
                case 'Door Repair / Installation': baseMin = 2000; baseMax = 4500; durMin = 3; durMax = 6; unit = 'Hours'; break;
                case 'Cabinet & Wardrobe Work': baseMin = 6000; baseMax = 15000; durMin = 1; durMax = 3; unit = 'Days'; break;
                case 'Custom Wood Work': baseMin = 10000; baseMax = 25000; durMin = 3; durMax = 6; unit = 'Days'; break;
                case 'Window Repair': baseMin = 1800; baseMax = 3500; durMin = 2; durMax = 5; unit = 'Hours'; break;
            }

            switch(this.numItems) {
                case '1 Item': break;
                case '2-3 Items': baseMin *= 1.7; baseMax *= 1.7; durMin *= 1.4; durMax *= 1.4; break;
                case '4-5 Items': baseMin *= 2.6; baseMax *= 2.6; durMin *= 2.0; durMax *= 2.2; break;
                case '6+ Items': baseMin *= 3.8; baseMax *= 3.8; durMin *= 3.0; durMax *= 3.5; break;
            }

            if (this.materialType === 'Wood') { baseMin *= 1.25; baseMax *= 1.3; }
            else if (this.materialType === 'Plywood') { baseMin *= 1.1; baseMax *= 1.15; }

            if (this.workCondition === 'Medium Repair') { baseMin *= 1.2; baseMax *= 1.25; }
            else if (this.workCondition === 'Major Work') { baseMin *= 1.5; baseMax *= 1.6; }

            if (this.additionalServices.includes('Polishing')) { baseMin += 1500; baseMax += 3000; }
            if (this.additionalServices.includes('Painting')) { baseMin += 2000; baseMax += 4000; }
            if (this.additionalServices.includes('Installation')) { baseMin += 1000; baseMax += 2000; }
            if (this.additionalServices.includes('Material Required')) { baseMin += 2500; baseMax += 5000; }

            if (this.urgency === 'Same Day Service') { baseMin += 1000; baseMax += 2000; }
            else if (this.urgency === 'Urgent Request') { baseMin += 2000; baseMax += 3500; }

            baseMin = Math.round(baseMin / 100) * 100;
            baseMax = Math.round(baseMax / 100) * 100;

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
    
    <!-- Floating Background Elements -->
    <div class="fixed top-0 left-0 w-full h-full overflow-hidden pointer-events-none z-0">
        <div class="absolute top-[5%] -left-32 w-[600px] h-[600px] bg-orange-200/40 rounded-full blur-[120px] animate-pulse"></div>
        <div class="absolute top-[30%] -right-32 w-[700px] h-[700px] bg-yellow-100/40 rounded-full blur-[150px] animate-pulse" style="animation-delay: 2s"></div>
        <div class="absolute bottom-[10%] left-1/3 w-[800px] h-[800px] bg-amber-50/60 rounded-full blur-[100px]"></div>
        
        <div class="absolute top-40 left-20 text-amber-200 opacity-50 animate-bounce" style="animation-duration: 3s"><i class="fa-solid fa-hammer text-4xl"></i></div>
        <div class="absolute bottom-60 left-1/4 text-orange-200 opacity-50 animate-bounce" style="animation-duration: 5s"><i class="fa-solid fa-screwdriver text-3xl"></i></div>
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
           class="flex items-center gap-3 px-8 py-4 bg-amber-600 text-white font-black rounded-full shadow-[0_10px_40px_rgba(217,119,6,0.4)] hover:bg-amber-700 hover:scale-105 transition-all uppercase tracking-widest text-xs border-2 border-white/20 backdrop-blur-md">
            <i class="fa-solid fa-calendar-check"></i> Book Now
        </a>
    </div>

    <div class="relative z-10 cursor-container">
        <!-- 1. HERO SECTION -->
        <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 px-4 overflow-hidden bg-cover bg-center min-h-[90vh] flex items-center justify-center group" style="background-image: url('{{ asset('picture/carpenter.jfif') }}');">
            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-[2px] transition-all duration-1000 group-hover:backdrop-blur-[1px]"></div>
            
            <div class="max-w-4xl mx-auto relative z-10 text-center">
                <div data-aos="zoom-out" data-aos-duration="1500">
                    <div class="inline-flex items-center gap-3 px-5 py-2.5 bg-orange-500/20 border border-orange-400/30 rounded-full mb-8 shadow-sm backdrop-blur-md cursor-pointer transform hover:scale-105 transition-transform">
                        <span class="w-2.5 h-2.5 bg-orange-400 rounded-full animate-ping"></span>
                        <span class="text-orange-100 font-black text-[10px] uppercase tracking-[0.2em]">Verified Woodwork Experts</span>
                    </div>
                    
                    <h1 class="text-5xl md:text-7xl lg:text-8xl font-black text-white mb-6 leading-[1.1] tracking-tight drop-shadow-2xl">
                        <span class="block">Professional</span> 
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-yellow-300 relative inline-block">
                            Carpenter
                        </span> <br/>
                        <span class="block">Services</span>
                    </h1>
                    
                    <p class="text-gray-200 text-lg md:text-xl font-medium mb-12 leading-relaxed max-w-2xl mx-auto drop-shadow-md">
                        Book expert carpenters for furniture repair, custom woodwork, door/window fitting, and wardrobe installations.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row items-center gap-4 justify-center">
                        <a href="#estimator" class="interactive-btn w-full sm:w-auto px-10 py-4 bg-amber-500 text-white font-black rounded-2xl shadow-[0_10px_30px_rgba(217,119,6,0.4)] hover:bg-amber-400 transition-all uppercase tracking-widest text-xs flex items-center justify-center gap-3">
                            <i class="fa-solid fa-calculator"></i> Get Instant Estimate
                        </a>
                        <a href="#workers" class="interactive-btn w-full sm:w-auto px-10 py-4 bg-white/10 backdrop-blur-md text-white border border-white/20 font-black rounded-2xl shadow-sm hover:bg-white/20 transition-all uppercase tracking-widest text-xs flex items-center justify-center gap-3">
                            <i class="fa-solid fa-hammer text-amber-300"></i> Choose a Carpenter
                        </a>
                    </div>

                    <div class="mt-16 flex items-center justify-center gap-6 text-sm font-bold text-gray-300 backdrop-blur-sm bg-black/20 py-4 px-8 rounded-full inline-flex border border-white/10 mx-auto">
                        <div class="flex items-center gap-2 hover:text-amber-400 transition-colors cursor-pointer">
                            <i class="fa-solid fa-shield-check text-amber-400"></i> Verified
                        </div>
                        <div class="w-1.5 h-1.5 bg-gray-500 rounded-full"></div>
                        <div class="flex items-center gap-2 hover:text-yellow-400 transition-colors cursor-pointer">
                            <i class="fa-solid fa-star text-yellow-400"></i> 4.9/5 Rating
                        </div>
                        <div class="w-1.5 h-1.5 bg-gray-500 rounded-full"></div>
                        <div class="flex items-center gap-2 hover:text-orange-400 transition-colors cursor-pointer">
                            <i class="fa-solid fa-clock text-orange-400"></i> 24/7 Support
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. HOW IT WORKS SECTION (3 Steps) -->
        <section class="py-24 px-4 bg-white/50 backdrop-blur-sm border-y border-gray-100">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-16">
                    <span class="text-amber-600 font-black text-[10px] uppercase tracking-[0.3em] mb-4 block">Simple Process</span>
                    <h2 class="text-3xl md:text-5xl font-black text-gray-900">How It Works</h2>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12 relative">
                    <div class="hidden md:block absolute top-12 left-[15%] right-[15%] h-0.5 bg-gradient-to-r from-amber-100 via-yellow-100 to-amber-100 border-t-2 border-dashed border-gray-200 z-0"></div>
                    
                    <div class="relative z-10 flex flex-col items-center text-center group cursor-pointer">
                        <div class="w-24 h-24 bg-white rounded-3xl shadow-xl border border-gray-50 flex items-center justify-center text-3xl text-amber-600 mb-6 group-hover:-translate-y-2 transition-transform duration-300">
                            <i class="fa-solid fa-hand-pointer"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">1. Select Woodwork Type</h3>
                        <p class="text-gray-500 text-sm leading-relaxed max-w-xs">Select your furniture, repair, or custom woodwork specifications.</p>
                    </div>
                    
                    <div class="relative z-10 flex flex-col items-center text-center group cursor-pointer">
                        <div class="w-24 h-24 bg-white rounded-3xl shadow-xl border border-gray-50 flex items-center justify-center text-3xl text-yellow-500 mb-6 group-hover:-translate-y-2 transition-transform duration-300">
                            <i class="fa-solid fa-calculator"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">2. Get Instant Estimate</h3>
                        <p class="text-gray-500 text-sm leading-relaxed max-w-xs">Our estimator calculates the expected budget range and service duration.</p>
                    </div>
                    
                    <div class="relative z-10 flex flex-col items-center text-center group cursor-pointer">
                        <div class="w-24 h-24 bg-white rounded-3xl shadow-xl border border-gray-50 flex items-center justify-center text-3xl text-orange-500 mb-6 group-hover:-translate-y-2 transition-transform duration-300">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">3. Choose Carpenter & Book</h3>
                        <p class="text-gray-500 text-sm leading-relaxed max-w-xs">Select a top verified carpenter and schedule your visit instantly.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. SERVICES INCLUDED SECTION -->
        <section class="py-32 px-4 relative">
            <div class="max-w-7xl mx-auto">
                <div class="flex flex-col md:flex-row justify-between items-end gap-8 mb-16">
                    <div class="max-w-2xl">
                        <span class="text-amber-600 font-black text-[10px] uppercase tracking-[0.3em] mb-4 block">Expert Craftsmanship</span>
                        <h2 class="text-4xl md:text-5xl font-black text-gray-900">Services Included</h2>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Card 1 -->
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 group cursor-pointer">
                        <div class="w-16 h-16 bg-amber-50 rounded-2xl flex items-center justify-center text-2xl text-amber-600 mb-6 group-hover:bg-amber-600 group-hover:text-white transition-colors">
                            <i class="fa-solid fa-couch"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">Furniture Repair</h3>
                        <p class="text-gray-500 text-sm mb-6 line-clamp-2">Fixing broken chairs, tables, beds, sofas, and general furniture restoration.</p>
                        <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Starting from</p>
                                <p class="font-black text-amber-600">Rs 1,200</p>
                            </div>
                            <a href="#estimator" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-amber-50 group-hover:text-amber-600 transition-colors">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 group cursor-pointer">
                        <div class="w-16 h-16 bg-yellow-50 rounded-2xl flex items-center justify-center text-2xl text-yellow-600 mb-6 group-hover:bg-yellow-500 group-hover:text-white transition-colors">
                            <i class="fa-solid fa-door-closed"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">Door Fitting & Repair</h3>
                        <p class="text-gray-500 text-sm mb-6 line-clamp-2">Wooden door installation, lock replacement, hinge repair, and trimming.</p>
                        <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Starting from</p>
                                <p class="font-black text-yellow-600">Rs 2,000</p>
                            </div>
                            <a href="#estimator" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-yellow-50 group-hover:text-yellow-600 transition-colors">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 group cursor-pointer">
                        <div class="w-16 h-16 bg-orange-50 rounded-2xl flex items-center justify-center text-2xl text-orange-500 mb-6 group-hover:bg-orange-500 group-hover:text-white transition-colors">
                            <i class="fa-solid fa-boxes-packing"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">Cabinets & Wardrobes</h3>
                        <p class="text-gray-500 text-sm mb-6 line-clamp-2">Custom kitchen cabinets, bedroom wardrobes, and shelf construction.</p>
                        <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Starting from</p>
                                <p class="font-black text-orange-500">Rs 6,000</p>
                            </div>
                            <a href="#estimator" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-orange-50 group-hover:text-orange-500 transition-colors">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 group cursor-pointer">
                        <div class="w-16 h-16 bg-amber-50 rounded-2xl flex items-center justify-center text-2xl text-amber-700 mb-6 group-hover:bg-amber-700 group-hover:text-white transition-colors">
                            <i class="fa-solid fa-hammer"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">Custom Wood Work</h3>
                        <p class="text-gray-500 text-sm mb-6 line-clamp-2">Bespoke wooden furniture, wall panelling, and decorative wood crafting.</p>
                        <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Starting from</p>
                                <p class="font-black text-amber-700">Rs 10,000</p>
                            </div>
                            <a href="#estimator" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-amber-50 group-hover:text-amber-700 transition-colors">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Card 5 -->
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm hover:shadow-xl border border-gray-100 transition-all duration-300 group cursor-pointer">
                        <div class="w-16 h-16 bg-yellow-50 rounded-2xl flex items-center justify-center text-2xl text-yellow-700 mb-6 group-hover:bg-yellow-600 group-hover:text-white transition-colors">
                            <i class="fa-solid fa-brush"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">Wood Polishing</h3>
                        <p class="text-gray-500 text-sm mb-6 line-clamp-2">Varnish, lacquer, and polish touch-ups for gleaming wooden surfaces.</p>
                        <div class="flex items-center justify-between pt-6 border-t border-gray-100">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Starting from</p>
                                <p class="font-black text-yellow-700">Rs 1,500</p>
                            </div>
                            <a href="#estimator" class="w-10 h-10 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-yellow-50 group-hover:text-yellow-700 transition-colors">
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. CARPENTER ESTIMATOR SECTION -->
        <section id="estimator" class="py-16 sm:py-20 md:py-24 px-3 sm:px-6 lg:px-8 bg-amber-600 relative overflow-hidden">
            <div class="max-w-7xl 2xl:max-w-[1400px] w-full mx-auto relative z-10">
                <div class="text-center mb-10 sm:mb-12 md:mb-16">
                    <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-black text-white mb-3 md:mb-4">Carpenter Cost Estimator 🪚</h2>
                    <p class="text-amber-100 max-w-2xl mx-auto text-sm sm:text-base">Select your woodwork specifications to get an instant cost range and duration estimate.</p>
                </div>
                
                <div class="bg-white rounded-2xl sm:rounded-[2.5rem] md:rounded-[3rem] p-5 sm:p-8 md:p-10 lg:p-12 shadow-2xl w-full max-w-full overflow-x-hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 md:gap-10 lg:gap-12 items-stretch">
                        
                        <div class="lg:col-span-7 2xl:col-span-8 space-y-6">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 md:gap-6">
                                <div>
                                    <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 sm:mb-2">1. Service Type</label>
                                    <select x-model="carpenterServiceType" class="w-full bg-gray-50 border border-gray-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 rounded-2xl py-3.5 px-4 sm:px-5 text-gray-900 font-bold outline-none transition-all cursor-pointer text-sm">
                                        <option value="Furniture Repair">Furniture Repair</option>
                                        <option value="New Furniture Work">New Furniture Work</option>
                                        <option value="Door Repair / Installation">Door Repair / Installation</option>
                                        <option value="Cabinet & Wardrobe Work">Cabinet & Wardrobe Work</option>
                                        <option value="Custom Wood Work">Custom Wood Work</option>
                                        <option value="Window Repair">Window Repair</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 sm:mb-2">2. Number of Items</label>
                                    <select x-model="numItems" class="w-full bg-gray-50 border border-gray-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 rounded-2xl py-3.5 px-4 sm:px-5 text-gray-900 font-bold outline-none transition-all cursor-pointer text-sm">
                                        <option value="1 Item">1 Item</option>
                                        <option value="2-3 Items">2-3 Items</option>
                                        <option value="4-5 Items">4-5 Items</option>
                                        <option value="6+ Items">6+ Items</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 sm:mb-2">3. Size of Work Area</label>
                                    <select x-model="sizeOfWorkArea" class="w-full bg-gray-50 border border-gray-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 rounded-2xl py-3.5 px-4 sm:px-5 text-gray-900 font-bold outline-none transition-all cursor-pointer text-sm">
                                        <option value="Small (e.g. Chair/Door)">Small (e.g. Chair/Door)</option>
                                        <option value="Medium (e.g. Table/Bed)">Medium (e.g. Table/Bed)</option>
                                        <option value="Large (e.g. Wardrobe/Room)">Large (e.g. Wardrobe/Room)</option>
                                        <option value="Full Property">Full Property</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 sm:mb-2">4. Material Type</label>
                                    <select x-model="materialType" class="w-full bg-gray-50 border border-gray-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 rounded-2xl py-3.5 px-4 sm:px-5 text-gray-900 font-bold outline-none transition-all cursor-pointer text-sm">
                                        <option value="Wood">Solid Wood</option>
                                        <option value="MDF">MDF Board</option>
                                        <option value="Plywood">Plywood</option>
                                        <option value="Other">Other / Unsure</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 md:gap-6">
                                <div>
                                    <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 sm:mb-2">5. Work Condition</label>
                                    <select x-model="workCondition" class="w-full bg-gray-50 border border-gray-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 rounded-2xl py-3.5 px-4 sm:px-5 text-gray-900 font-bold outline-none transition-all cursor-pointer text-sm">
                                        <option value="Minor Repair">Minor Repair</option>
                                        <option value="Medium Repair">Medium Repair</option>
                                        <option value="Major Work">Major Work</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5 sm:mb-2">6. Urgency Level</label>
                                    <select x-model="urgency" class="w-full bg-gray-50 border border-gray-200 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 rounded-2xl py-3.5 px-4 sm:px-5 text-gray-900 font-bold outline-none transition-all cursor-pointer text-sm">
                                        <option value="Normal Booking">Normal Booking</option>
                                        <option value="Same Day Service">Same Day Service</option>
                                        <option value="Urgent Request">Urgent Request</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[10px] sm:text-xs font-bold text-gray-500 uppercase tracking-widest mb-2 sm:mb-3">7. Additional Services Required</label>
                                <div class="grid grid-cols-2 gap-2 sm:gap-3">
                                    <template x-for="srv in ['Polishing', 'Painting', 'Installation', 'Material Required']">
                                        <button type="button" @click="toggleService(srv)" 
                                                :class="additionalServices.includes(srv) ? 'bg-amber-50 border-amber-500 text-amber-700 font-bold shadow-sm' : 'bg-gray-50 border-gray-200 text-gray-600'" 
                                                class="py-2.5 sm:py-3 px-2 sm:px-3 rounded-xl sm:rounded-2xl border-2 text-[11px] sm:text-xs transition-all flex items-center gap-1.5 sm:gap-2">
                                            <i class="fa-solid" :class="additionalServices.includes(srv) ? 'fa-check-square text-amber-600' : 'fa-square text-gray-300'"></i>
                                            <span x-text="srv"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>

                        </div>
                        
                        <div class="lg:col-span-5 2xl:col-span-4">
                            <div class="bg-gray-900 rounded-2xl sm:rounded-[2rem] p-6 sm:p-8 md:p-10 h-full flex flex-col text-white relative overflow-hidden shadow-2xl justify-between border border-gray-800">
                                <div>
                                    <p class="text-gray-400 font-bold uppercase tracking-widest text-[10px] sm:text-xs mb-2">Estimated Carpenter Cost</p>
                                    <div class="mb-5">
                                        <span class="text-3xl sm:text-4xl lg:text-4xl 2xl:text-5xl font-black text-amber-400 tracking-tight" x-text="estimate.costRange"></span>
                                    </div>
                                    
                                    <div class="mb-6 pb-6 border-b border-gray-800">
                                        <p class="text-[10px] sm:text-xs text-gray-400 font-bold uppercase tracking-widest mb-1">Estimated Duration</p>
                                        <p class="text-lg sm:text-xl font-bold text-amber-300 flex items-center gap-2">
                                            <i class="fa-solid fa-clock text-amber-400"></i> <span x-text="estimate.duration"></span>
                                        </p>
                                    </div>

                                    <p class="text-[11px] sm:text-xs text-gray-400 leading-relaxed mb-6">
                                        <i class="fa-solid fa-circle-info text-amber-400 mr-1"></i>
                                        <strong>Upfront Price:</strong> Guaranteed estimate range with no hidden charges.
                                    </p>
                                </div>
                                
                                <button type="button" @click="scrollToProviders()" class="w-full py-4 bg-amber-500 text-white font-black rounded-xl hover:bg-amber-400 transition-all uppercase tracking-widest text-xs shadow-lg flex items-center justify-center gap-2 transform active:scale-95">
                                    Choose a Carpenter <i class="fa-solid fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. AVAILABLE CARPENTERS SECTION -->
        <section id="workers" class="py-24 px-4 bg-gray-50 border-t border-gray-100">
            <div class="max-w-7xl mx-auto">
                <div class="mb-16">
                    <span class="text-amber-600 font-black text-[10px] uppercase tracking-[0.3em] mb-4 block">Verified Woodworkers</span>
                    <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-4">Available Carpenters</h2>
                    <p class="text-gray-500 text-sm">Background-checked carpenters ready to handle your furniture and woodwork needs.</p>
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
                                    <img src="{{ $sp->profile_picture ? asset($sp->profile_picture) : ($worker->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.urlencode($worker->name).'&background=d97706&color=fff') }}" 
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
                                    <div><i class="fa-solid fa-clock text-amber-500 mr-2"></i> {{ $sp->experience ?? '3+' }} Years Experience</div>
                                    <div><i class="fa-solid fa-shield-check text-green-500 mr-2"></i> Background Verified</div>
                                </div>
                            </div>
                            
                            <button type="button" 
                                    @click="openBookingModal({
                                        id: {{ $worker->id }},
                                        name: '{{ addslashes($worker->name) }}',
                                        city: '{{ addslashes($sp->city ?? 'Karachi') }}',
                                        area: '{{ addslashes($sp->area ?? '') }}',
                                        photo: '{{ $sp->profile_picture ? asset($sp->profile_picture) : ($worker->profile_photo_url ?? 'https://ui-avatars.com/api/?name='.urlencode($worker->name).'&background=d97706&color=fff') }}',
                                        avg_rating: '{{ $avgRating }}',
                                        reviews_count: {{ $reviewCount }},
                                        service_id: {{ $sp->services->first()->id ?? 0 }}
                                    })"
                                    class="w-full py-3.5 bg-amber-500 text-white font-bold rounded-xl text-center text-sm hover:bg-amber-600 transition-colors shadow-md">
                                Book Service <i class="fa-solid fa-calendar-check ml-1"></i>
                            </button>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-20 bg-white rounded-3xl border border-gray-100">
                            <p class="text-gray-500 font-medium">No carpenters currently available in this area.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- 6. TRUST SECTION -->
        <section class="py-16 px-4 bg-white border-b border-gray-100">
            <div class="max-w-7xl mx-auto flex flex-wrap justify-center gap-12 md:gap-20">
                <div class="flex items-center gap-4 group cursor-pointer">
                    <div class="w-12 h-12 bg-amber-50 rounded-full flex items-center justify-center text-amber-600 text-xl group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-shield-check"></i>
                    </div>
                    <div>
                        <h4 class="font-black text-gray-900 text-sm">Background Checked</h4>
                        <p class="text-xs text-gray-500">Verified woodworkers</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4 group cursor-pointer">
                    <div class="w-12 h-12 bg-yellow-50 rounded-full flex items-center justify-center text-yellow-600 text-xl group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <div>
                        <h4 class="font-black text-gray-900 text-sm">24/7 Support</h4>
                        <p class="text-xs text-gray-500">Always available</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4 group cursor-pointer">
                    <div class="w-12 h-12 bg-orange-50 rounded-full flex items-center justify-center text-orange-600 text-xl group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-face-smile"></i>
                    </div>
                    <div>
                        <h4 class="font-black text-gray-900 text-sm">Satisfaction Guarantee</h4>
                        <p class="text-xs text-gray-500">Not happy? We'll fix it</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- BOOKING MODAL WITH LOCATION BUTTON -->
        <div x-show="showModal" x-cloak 
             class="fixed inset-0 z-50 overflow-y-auto overflow-x-hidden flex items-start justify-center px-2 sm:px-4 pt-20 sm:pt-24 pb-6 bg-gray-900/80 backdrop-blur-sm w-full min-w-0"
             style="padding-top: 6rem; padding-bottom: 2rem;">
            <div class="bg-white rounded-2xl sm:rounded-3xl w-full max-w-[min(100%,42rem)] shadow-2xl border border-gray-100 relative my-0 min-w-0 shrink-0 max-h-[calc(100vh-7rem)] flex flex-col overflow-hidden" @click.away="closeBookingModal()">
                
                <div class="bg-gradient-to-r from-slate-900 to-amber-950 p-4 sm:p-5 md:p-6 text-white flex justify-between items-center gap-3 flex-wrap w-full max-w-full shrink-0">
                    <div class="min-w-0 flex-1 break-words">
                        <span class="text-[10px] font-black text-amber-300 uppercase tracking-widest block">Carpenter Request</span>
                        <h3 class="text-lg sm:text-xl font-black">Book Selected Carpenter</h3>
                    </div>
                    <button type="button" @click="closeBookingModal()" class="w-9 h-9 flex-shrink-0 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center text-white">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <form action="{{ route('bookings.store') }}" method="POST" class="p-4 sm:p-5 md:p-8 space-y-4 sm:space-y-5 w-full max-w-full overflow-y-auto overflow-x-hidden min-w-0 min-h-0 flex-1">
                    @csrf
                    
                    <input type="hidden" name="provider_id" :value="selectedWorker ? selectedWorker.id : ''">
                    <input type="hidden" name="service_id" :value="selectedWorker ? selectedWorker.service_id : ''">
                    <input type="hidden" name="estimator_details" :value="JSON.stringify({
                        service_category: 'Carpenter',
                        carpenter_service_type: carpenterServiceType,
                        num_items: numItems,
                        size_of_work_area: sizeOfWorkArea,
                        material_type: materialType,
                        work_condition: workCondition,
                        additional_services: additionalServices,
                        urgency_level: urgency,
                        estimated_cost_min: estimate.minCost,
                        estimated_cost_max: estimate.maxCost,
                        estimated_cost_range: estimate.costRange,
                        estimated_duration: estimate.duration
                    })">

                    <div class="bg-amber-50/70 border border-amber-100 rounded-2xl p-3 sm:p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <img :src="selectedWorker ? selectedWorker.photo : ''" class="w-11 h-11 sm:w-12 sm:h-12 rounded-full object-cover border-2 border-amber-300 flex-shrink-0">
                            <div>
                                <h4 class="font-black text-gray-900 text-sm" x-text="selectedWorker ? selectedWorker.name : ''"></h4>
                                <p class="text-xs text-gray-500"><i class="fa-solid fa-star text-amber-500"></i> <span x-text="selectedWorker ? selectedWorker.avg_rating : ''"></span></p>
                            </div>
                        </div>
                        <span class="px-3 py-1 bg-amber-600 text-white font-bold rounded-full text-[10px] uppercase self-start sm:self-center">Selected Carpenter</span>
                    </div>

                    <div class="bg-gray-900 text-white rounded-2xl p-3 sm:p-4 space-y-2 text-[11px] sm:text-xs min-w-0">
                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center border-b border-gray-800 pb-2 gap-1 min-w-0">
                            <span class="font-bold text-amber-400 uppercase text-[10px] break-words">Estimator Requirements</span>
                            <span class="font-black text-yellow-400 text-left sm:text-right text-xs break-words" x-text="estimate.costRange"></span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 sm:gap-2 text-gray-300 text-[11px]">
                            <div>• Service: <strong class="text-white" x-text="carpenterServiceType"></strong></div>
                            <div>• Items: <strong class="text-white" x-text="numItems"></strong></div>
                            <div>• Material: <strong class="text-white" x-text="materialType"></strong></div>
                            <div>• Condition: <strong class="text-white" x-text="workCondition"></strong></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        <div>
                            <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">Preferred Date *</label>
                            <input type="date" name="booking_date" required min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2.5 sm:py-3 px-3 sm:px-4 text-[11px] sm:text-xs font-bold text-gray-900 outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">Preferred Time *</label>
                            <input type="time" name="booking_time" required value="10:00"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2.5 sm:py-3 px-3 sm:px-4 text-[11px] sm:text-xs font-bold text-gray-900 outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                        <div>
                            <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">City *</label>
                            <input type="text" name="city" id="carpenter_booking_city" required :value="selectedWorker ? selectedWorker.city : 'Karachi'"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2.5 sm:py-3 px-3 sm:px-4 text-[11px] sm:text-xs font-bold text-gray-900 outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">Area / Suburb *</label>
                            <input type="text" name="area" id="carpenter_booking_area" required placeholder="e.g. Tariq Road, North Nazimabad"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2.5 sm:py-3 px-3 sm:px-4 text-[11px] sm:text-xs font-bold text-gray-900 outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">Full Street Address *</label>
                        <textarea name="address" id="carpenter_booking_address" required rows="2" placeholder="House #, Street name..."
                                  class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2.5 sm:py-3 px-3 sm:px-4 text-[11px] sm:text-xs font-bold text-gray-900 outline-none"></textarea>
                        
                        <div class="mt-2 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                            <button type="button" id="carpenter-loc-btn" onclick="getCarpenterCurrentLocation()" 
                                    class="inline-flex items-center justify-center sm:justify-start gap-2 px-3.5 py-1.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 text-[11px] sm:text-xs font-bold hover:bg-amber-100 transition-all shadow-sm w-full sm:w-auto">
                                <i class="fa-solid fa-location-crosshairs text-amber-600"></i> Use Current Location
                            </button>
                            <span id="carpenter-loc-status" class="text-[11px] text-gray-400 font-medium text-center sm:text-right"></span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">Payment Method</label>
                        <select name="payment_method" class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2.5 sm:py-3 px-3 sm:px-4 text-[11px] sm:text-xs font-bold text-gray-900 outline-none">
                            <option value="cash">Cash on Service Completion</option>
                            <option value="card">Fixify Wallet / Card</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] sm:text-xs font-bold text-gray-700 mb-1">Notes for Carpenter (Optional)</label>
                        <textarea name="message" rows="2" placeholder="Any specific measurements or details..."
                                  class="w-full bg-gray-50 border border-gray-200 rounded-xl py-2.5 sm:py-3 px-3 sm:px-4 text-[11px] sm:text-xs font-medium text-gray-900 outline-none"></textarea>
                    </div>

                    <div class="pt-3 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 sm:gap-3 border-t border-gray-100">
                        <button type="button" @click="closeBookingModal()" class="w-full sm:w-auto px-5 py-2.5 sm:py-3 text-[11px] sm:text-xs font-bold text-gray-600 hover:bg-gray-50 rounded-lg">Cancel</button>
                        @if(!auth()->check())
                            <button type="button" onclick="if(typeof showToast==='function'){showToast('Please login to confirm booking.','warning');} setTimeout(function(){window.location.href='{{ route('login') }}?redirect={{ url()->current() }}';},650);" class="w-full sm:w-auto px-6 sm:px-7 py-2.5 sm:py-3 bg-amber-600 text-white font-black rounded-xl text-[11px] sm:text-xs uppercase shadow-lg">
                                Confirm Booking <i class="fa-solid fa-check"></i>
                            </button>
                        @elseif(auth()->user()->role !== 'customer')
                            <button type="button" onclick="if(typeof showToast==='function'){showToast('Please login as a Customer to confirm booking.','error');}" class="w-full sm:w-auto px-6 sm:px-7 py-2.5 sm:py-3 bg-amber-600 text-white font-black rounded-xl text-[11px] sm:text-xs uppercase shadow-lg">
                                Confirm Booking <i class="fa-solid fa-check"></i>
                            </button>
                        @else
                            <button type="submit" class="w-full sm:w-auto px-6 sm:px-7 py-2.5 sm:py-3 bg-amber-600 text-white font-black rounded-xl text-[11px] sm:text-xs uppercase shadow-lg">
                                Confirm Booking <i class="fa-solid fa-check"></i>
                            </button>
                        @endif
                    </div>
                </form>

            </div>
        </div>

    </div>
</div>

<div class="custom-cursor"><i class="fa-solid fa-hammer"></i></div>
<div class="custom-cursor-follower"></div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.matchMedia("(pointer: fine)").matches) {
            const cursor = document.querySelector('.custom-cursor');
            const follower = document.querySelector('.custom-cursor-follower');
            let mouseX = 0, mouseY = 0, followerX = 0, followerY = 0;

            cursor.style.display = 'flex';
            follower.style.display = 'block';

            document.addEventListener('mousemove', (e) => {
                mouseX = e.clientX; mouseY = e.clientY;
                cursor.style.left = mouseX + 'px'; cursor.style.top = mouseY + 'px';
            });

            const animate = () => {
                followerX += (mouseX - followerX) * 0.15;
                followerY += (mouseY - followerY) * 0.15;
                follower.style.left = followerX + 'px'; follower.style.top = followerY + 'px';
                requestAnimationFrame(animate);
            };
            animate();
        }
    });

    function getCarpenterCurrentLocation() {
        const btn = document.getElementById('carpenter-loc-btn');
        const statusSpan = document.getElementById('carpenter-loc-status');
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
                            document.getElementById('carpenter_booking_address').value = data.display_name || '';
                            if (city) document.getElementById('carpenter_booking_city').value = city;
                            if (area) document.getElementById('carpenter_booking_area').value = area;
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
