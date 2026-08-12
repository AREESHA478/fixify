@extends('layouts.main')

@section('content')
    <!-- Page Header -->
    <div class="pt-28 pb-12 bg-[#111111]">
        <div class="container mx-auto px-4 text-center">
            <!-- Breadcrumb -->
            <div class="flex items-center justify-center gap-2 mb-10 text-xs font-semibold tracking-wider">
                <a href="{{ route('home') }}" class="text-gray-400 hover:text-[#D4AF37] transition-colors flex items-center gap-1.5">
                    <i class="fa-solid fa-house"></i> HOME
                </a>
                <i class="fa-solid fa-chevron-right text-[#D4AF37]/50 text-[10px]"></i>
                <span class="text-[#D4AF37] uppercase">CONTACT</span>
            </div>

            <!-- Title -->
            <h1 class="text-4xl md:text-5xl font-black text-white mb-3" style="font-family: 'Poppins', sans-serif;">
                Contact <span class="text-[#D4AF37]">Us</span>
            </h1>
            <p class="text-gray-400 max-w-xl mx-auto mb-8 leading-relaxed">
                Have a question or need help? Our team is here to assist you with your home service needs.
            </p>

            <!-- Contact Info -->
            <div class="flex flex-wrap items-center justify-center gap-3 md:gap-4">
                <a href="tel:+923001234567" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/5 border border-white/10 text-gray-300 hover:text-[#D4AF37] hover:border-[#D4AF37]/40 transition-all">
                    <i class="fa-solid fa-phone text-[#D4AF37]"></i>
                    <span class="text-sm font-semibold">+92 300 1234567</span>
                </a>
                <a href="mailto:help@fixify.com" class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/5 border border-white/10 text-gray-300 hover:text-[#D4AF37] hover:border-[#D4AF37]/40 transition-all">
                    <i class="fa-solid fa-envelope text-[#D4AF37]"></i>
                    <span class="text-sm font-semibold">help@fixify.com</span>
                </a>
                <div class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/5 border border-white/10 text-gray-300">
                    <i class="fa-brands fa-whatsapp text-[#22c55e]"></i>
                    <span class="text-sm font-semibold">WhatsApp Available</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Immersive Pro Contact Section -->
    <section class="pt-4 pb-12" style="background-color: #f8f9fa;">
        <div class="container mx-auto px-4">
            <div class="immersive-contact-wrap" data-aos="fade-up">
                
                <!-- Left: Advanced Info Hub (Overlay on Image) -->
                <div class="contact-image-side" style="background-image: url('{{ asset('pro_worker.png') }}'); background-color: #111; align-items: center;">
                    
                    <div class="glass-info-cluster" data-aos="fade-right">
                        <h2 class="text-3xl font-black text-white mb-8 border-b border-white/10 pb-4">Fixify <span class="text-gold">Assurance</span></h2>
                        
                        <div class="info-feature-item">
                            <div class="feature-icon-circle"><i class="fa-solid fa-shield-halved"></i></div>
                            <div class="feature-text-block">
                                <h4>Verified Professionals</h4>
                                <p>All workers go through rigorous background checks.</p>
                            </div>
                        </div>

                        <div class="info-feature-item">
                            <div class="feature-icon-circle"><i class="fa-solid fa-clock"></i></div>
                            <div class="feature-text-block">
                                <h4>30-Min Response</h4>
                                <p>Guaranteed response time for all emergency queries.</p>
                            </div>
                        </div>

                        <div class="info-feature-item">
                            <div class="feature-icon-circle"><i class="fa-solid fa-award"></i></div>
                            <div class="feature-text-block">
                                <h4>Premium Quality</h4>
                                <p>Best-in-class service standards for your home.</p>
                            </div>
                        </div>

                        <!-- Footer Info -->
                        <div class="luxury-contact-footer">
                            <div class="flex items-center gap-4 text-white/60 mb-3">
                                <i class="fa-solid fa-phone text-gold text-xs"></i>
                                <span class="text-xs font-bold">+92 300 1234567</span>
                            </div>
                            <div class="flex items-center gap-4 text-white/60">
                                <i class="fa-solid fa-envelope text-gold text-xs"></i>
                                <span class="text-xs font-bold">help@fixify.com</span>
                            </div>
                        </div>
                    </div>

                    <!-- Side Socials (Still there for depth) -->
                    <div class="social-ribbon-side">
                        <a href="#" class="social-link-side"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="social-link-side"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" class="social-link-side"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>

                <!-- Right: Modern Integrated Form -->
                <div class="contact-form-side">
                    <div class="mb-10">
                        <h3 class="text-3xl font-black text-gray-900 mb-2">Send Message</h3>
                        <p class="text-gray-400">Our support team is active and ready to assist you.</p>
                    </div>

                    @if(session('success'))
                        <div class="mb-6 p-4 rounded-lg bg-green-100 text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-6 p-4 rounded-lg bg-red-100 text-red-700">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf
                        <div class="pro-form-group">
                            <label>Full Name</label>
                            <input type="text" name="name" class="pro-input" placeholder="Ahmad Ali" value="{{ old('name') }}">
                        </div>
                        
                        <div class="pro-form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" class="pro-input" placeholder="ahmad@example.com" value="{{ old('email') }}">
                        </div>

                        <div class="pro-form-group">
                            <label>How can we help?</label>
                            <textarea rows="4" name="message" class="pro-input" placeholder="Tell us about your project or issue...">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="pro-submit-btn">
                            Submit Request <i class="fa-solid fa-arrow-right-long ml-2"></i>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </section>
@endsection