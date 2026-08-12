<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fixify - Professional Home Services</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <!-- Tailwind for Premium UI -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-yellow': '#D4AF37',
                        'brand-dark': '#111111',
                    }
                }
            }
        }
    </script>
    <style>
        .glass-nav {
            background: rgba(17, 17, 17, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
        }
        .gradient-text {
            background: linear-gradient(to right, #D4AF37, #B8860B);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .gradient-bg {
            background: linear-gradient(to right, #D4AF37, #B8860B);
        }
        @keyframes shimmer {
            0% { background-position: 200% 200%; }
            100% { background-position: -200% -200%; }
        }
        .navbar { display: none !important; } /* Hide old navbar */
    </style>
</head>
<body class="overflow-x-hidden">

    <!-- Premium Navigation -->
    <nav class="fixed top-0 left-0 w-full z-50 glass-nav transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Left: Logo -->
                <div class="flex-shrink-0">
                    <a href="{{ route('home') }}" class="text-3xl font-black tracking-tighter flex items-center gap-1 group text-white" style="font-family: 'Poppins', sans-serif; text-decoration: none;">
                        Fix<span class="text-brand-yellow">ify</span>
                        <div class="relative flex items-center justify-center w-10 h-10 ml-2">
                            <div class="absolute inset-0 bg-brand-yellow/20 rounded-full blur-md group-hover:bg-brand-yellow/40 transition-all"></div>
                            <i class="fa-solid fa-helmet-safety text-brand-yellow relative z-10 text-xl group-hover:scale-110 transition-transform"></i>
                        </div>
                    </a>
                </div>

                <!-- Center: Links -->
                <div class="hidden md:block">
                    <ul class="flex space-x-8 items-center m-0 p-0" style="list-style: none;">
                        <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-brand-yellow' : 'text-gray-300' }} hover:text-brand-yellow transition-colors font-medium text-sm" style="text-decoration: none;">Home</a></li>
                        <li><a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'text-brand-yellow' : 'text-gray-300' }} hover:text-brand-yellow transition-colors font-medium text-sm" style="text-decoration: none;">Find Service</a></li>
                        <li><a href="{{ route('workers') }}" class="{{ request()->routeIs('workers') ? 'text-brand-yellow' : 'text-gray-300' }} hover:text-brand-yellow transition-colors font-medium text-sm" style="text-decoration: none;">Workers</a></li>
                        <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'text-brand-yellow' : 'text-gray-300' }} hover:text-brand-yellow transition-colors font-medium text-sm" style="text-decoration: none;">Contact</a></li>
                    </ul>
                </div>

                <!-- Right: Auth Buttons -->
                <div class="hidden md:flex items-center space-x-4">
                    @auth
                        @php 
                            $user = Auth::user();
                            $dashboardRoute = match($user->role) {
                                'service_provider' => route('provider.dashboard'),
                                'admin' => route('admin.dashboard'),
                                default => route('user.dashboard'),
                            };
                            $profileImage = $user->profile_image ? asset($user->profile_image) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=D4AF37&color=fff';
                        @endphp
                        <a href="{{ $dashboardRoute }}" title="Go to Dashboard" class="block rounded-full overflow-hidden border-2 border-brand-yellow hover:scale-105 transition-transform">
                            <img src="{{ $profileImage }}" alt="Profile" class="w-10 h-10 object-cover">
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-white border border-gray-400 hover:border-white hover:bg-white/10 px-5 py-2 rounded-full text-sm font-medium transition-all" style="text-decoration: none;">Login</a>
                        <a href="{{ route('signup') }}" class="text-white gradient-bg px-6 py-2 rounded-full text-sm font-semibold shadow-lg hover:shadow-xl transition-all" style="text-decoration: none;">Sign Up</a>
                    @endauth
                </div>
                
                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-toggle" class="text-white hover:text-brand-yellow focus:outline-none p-2" aria-label="Toggle Navigation Menu">
                        <i class="fa-solid fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation Drawer -->
            <div id="mobile-menu-drawer" class="hidden md:hidden pb-6 pt-2 border-t border-brand-yellow/20 px-2 transition-all duration-300">
                <ul class="flex flex-col space-y-3 m-0 p-0 mb-4" style="list-style: none;">
                    <li><a href="{{ route('home') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('home') ? 'text-brand-yellow font-bold bg-white/5' : 'text-gray-300 hover:text-brand-yellow' }} font-medium text-base" style="text-decoration: none;">Home</a></li>
                    <li><a href="{{ route('services') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('services') ? 'text-brand-yellow font-bold bg-white/5' : 'text-gray-300 hover:text-brand-yellow' }} font-medium text-base" style="text-decoration: none;">Find Service</a></li>
                    <li><a href="{{ route('workers') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('workers') ? 'text-brand-yellow font-bold bg-white/5' : 'text-gray-300 hover:text-brand-yellow' }} font-medium text-base" style="text-decoration: none;">Workers</a></li>
                    <li><a href="{{ route('contact') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('contact') ? 'text-brand-yellow font-bold bg-white/5' : 'text-gray-300 hover:text-brand-yellow' }} font-medium text-base" style="text-decoration: none;">Contact</a></li>
                </ul>
                <div class="flex flex-col space-y-2 pt-2 border-t border-white/10">
                    @auth
                        @php 
                            $user = Auth::user();
                            $dashboardRoute = match($user->role) {
                                'service_provider' => route('provider.dashboard'),
                                'admin' => route('admin.dashboard'),
                                default => route('user.dashboard'),
                            };
                            $profileImage = $user->profile_image ? asset($user->profile_image) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=D4AF37&color=fff';
                        @endphp
                        <a href="{{ $dashboardRoute }}" class="flex items-center gap-3 px-3 py-2 rounded-lg bg-white/5 text-white hover:text-brand-yellow font-medium text-base" style="text-decoration: none;">
                            <img src="{{ $profileImage }}" alt="Profile" class="w-8 h-8 rounded-full object-cover border border-brand-yellow">
                            <span>Go to Dashboard ({{ $user->name }})</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-center text-white border border-gray-400 hover:border-white hover:bg-white/10 px-5 py-2.5 rounded-full text-base font-medium transition-all" style="text-decoration: none;">Login</a>
                        <a href="{{ route('signup') }}" class="text-center text-white gradient-bg px-6 py-2.5 rounded-full text-base font-semibold shadow-lg hover:shadow-xl transition-all" style="text-decoration: none;">Sign Up</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
    <div class="h-20"></div> <!-- Spacer for fixed navbar -->

    @yield('content')

    <!-- Footer -->
    <footer id="contact">
        <div class="container">
            <div class="footer-content-grid">
                <!-- Branding Col -->
                <div class="footer-col" data-aos="fade-up">
                    <h3>Fixify <i class="fa-solid fa-helmet-safety"></i></h3>
                    <p>Your premium partner for professional home services in Pakistan. We bring verified experts to your doorstep with a click.</p>
                </div>

                <!-- Quick Links -->
                <div class="footer-col" data-aos="fade-up" data-aos-delay="100">
                    <h4>Quick Access</h4>
                    <ul class="footer-links-list">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('workers') }}">Find Experts</a></li>
                        <li><a href="{{ route('services') }}">Services</a></li>
                        <li><a href="{{ route('contact') }}">Contact Us</a></li>
                    </ul>
                </div>

                <!-- Contact Details -->
                <div class="footer-col" data-aos="fade-up" data-aos-delay="200">
                    <h4>Get In Touch</h4>
                    <div class="footer-contact-block">
                        <div class="contact-pill-small">
                            <i class="fa-solid fa-phone"></i>
                            <span>+92 300 1234567</span>
                        </div>
                        <div class="contact-pill-small">
                            <i class="fa-solid fa-envelope"></i>
                            <span>help@fixify.com</span>
                        </div>
                        <div class="contact-pill-small">
                            <i class="fa-solid fa-location-dot"></i>
                            <span>Arfa Park, Lahore</span>
                        </div>
                    </div>
                </div>

                <!-- Newsletter -->
                <div class="footer-col" data-aos="fade-up" data-aos-delay="300">
                    <div class="footer-newsletter-section">
                        <h4>Newsletter</h4>
                        <p class="mb-4 text-[10px] uppercase opacity-60">Join our mailing list</p>
                        <form action="#">
                            <input type="email" placeholder="Your Email">
                            <button type="submit" class="newsletter-btn">Subscribe</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Bottom Horizontal Strip -->
            <div class="elite-footer-bottom">
                <p class="text-gray-500 text-xs tracking-widest uppercase">&copy; 2024 Fixify Services &bull; Built for Excellence</p>
                
                <div class="social-circle-wrap">
                    <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="social-link-side"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true,
            offset: 100
        });

        // Sync LocalStorage with Server Auth State
    @auth
        const userName = @json(optional(auth()->user())->name);
        const userEmail = @json(optional(auth()->user())->email);
        
        if (userName) {
            localStorage.setItem('mazdoor_user_name', userName);
        }
        if (userEmail) {
            localStorage.setItem('mazdoor_current_email', userEmail);
        }
    @else
        localStorage.removeItem('mazdoor_user_name');
        localStorage.removeItem('mazdoor_provider_name');
        localStorage.removeItem('mazdoor_current_email');
    @endauth

    </script>
</body>
</html>
