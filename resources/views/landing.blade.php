<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SoilSense Enterprise - Smart Soil Analysis System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white">
    <!-- Navigation -->
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-emerald-600">🌱 SoilSense</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-emerald-600 font-medium transition">Login</a>
                    <a href="{{ route('register') }}" class="bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700 font-semibold transition shadow-md">Get Started</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section with Background Slideshow -->
    <section class="relative overflow-hidden min-h-[700px] lg:min-h-[750px] flex items-center">
        <!-- Background Image Slideshow -->
        <div class="absolute inset-0 z-0">
            <!-- Image 1: Soil -->
            <div class="hero-bg-image absolute inset-0 opacity-100 transition-opacity duration-1000 ease-in-out"
                 style="background-image: url('{{ asset('images/hero/soil.png') }}'); background-size: cover; background-position: center;">
                <!-- Gradient Overlay: Emerald to Dark with Vignette -->
                <div class="absolute inset-0 bg-gradient-to-br from-emerald-900/80 via-gray-900/70 to-black/85"></div>
                <!-- Vignette Effect -->
                <div class="absolute inset-0" style="background: radial-gradient(ellipse at center, transparent 0%, rgba(0,0,0,0.4) 100%);"></div>
            </div>
            <!-- Image 2: Farmland -->
            <div class="hero-bg-image absolute inset-0 opacity-0 transition-opacity duration-1000 ease-in-out"
                 style="background-image: url('{{ asset('images/hero/farmland.png') }}'); background-size: cover; background-position: center;">
                <!-- Gradient Overlay: Emerald to Dark with Vignette -->
                <div class="absolute inset-0 bg-gradient-to-br from-emerald-900/80 via-gray-900/70 to-black/85"></div>
                <!-- Vignette Effect -->
                <div class="absolute inset-0" style="background: radial-gradient(ellipse at center, transparent 0%, rgba(0,0,0,0.4) 100%);"></div>
            </div>
            <!-- Image 3: Satellite -->
            <div class="hero-bg-image absolute inset-0 opacity-0 transition-opacity duration-1000 ease-in-out"
                 style="background-image: url('{{ asset('images/hero/satellite.png') }}'); background-size: cover; background-position: center;">
                <!-- Gradient Overlay: Emerald to Dark with Vignette -->
                <div class="absolute inset-0 bg-gradient-to-br from-emerald-900/80 via-gray-900/70 to-black/85"></div>
                <!-- Vignette Effect -->
                <div class="absolute inset-0" style="background: radial-gradient(ellipse at center, transparent 0%, rgba(0,0,0,0.4) 100%);"></div>
            </div>
        </div>

        <!-- Hero Content -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-20 sm:py-24 lg:py-32">
            <div class="text-center max-w-5xl mx-auto">
                <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-extrabold text-white mb-6 leading-tight tracking-tight">
                    Digitize Your <span class="text-emerald-400 bg-gradient-to-r from-emerald-400 to-emerald-300 bg-clip-text text-transparent">Soil Analysis</span>
                </h1>
                <p class="text-lg sm:text-xl lg:text-2xl text-gray-100 mb-10 max-w-3xl mx-auto leading-relaxed font-light">
                    SoilSense Enterprise is a multi-company platform that modernizes soil analysis operations with satellite integration, GPS tracking, and intelligent recommendations.
                </p>
                <div class="flex flex-col sm:flex-row justify-center items-center gap-4 sm:gap-5">
                    <a href="{{ route('register') }}" 
                       class="group relative inline-flex items-center justify-center px-8 py-4 text-lg font-semibold text-white bg-emerald-600 rounded-xl overflow-hidden shadow-2xl transition-all duration-300 hover:bg-emerald-700 hover:shadow-emerald-500/50 hover:-translate-y-1 w-full sm:w-auto">
                        <span class="relative z-10">Start Free Trial</span>
                        <div class="absolute inset-0 bg-gradient-to-r from-emerald-600 to-emerald-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </a>
                    <a href="#how-it-works" 
                       class="group inline-flex items-center justify-center px-8 py-4 text-lg font-semibold text-white bg-white/10 backdrop-blur-md border-2 border-white/30 rounded-xl shadow-xl transition-all duration-300 hover:bg-white/20 hover:border-white/50 hover:-translate-y-1 w-full sm:w-auto">
                        Learn More
                    </a>
                </div>
            </div>
        </div>

        <!-- Background Slideshow Script -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const images = document.querySelectorAll('.hero-bg-image');
                let currentIndex = 0;

                function rotateImages() {
                    // Hide current image
                    images[currentIndex].style.opacity = '0';
                    
                    // Move to next image
                    currentIndex = (currentIndex + 1) % images.length;
                    
                    // Show next image
                    images[currentIndex].style.opacity = '1';
                }

                // Rotate images every 5 seconds
                setInterval(rotateImages, 5000);
            });
        </script>
    </section>

    <!-- Why Soil Analysis Matters -->
    <section class="py-20 lg:py-24 bg-gradient-to-b from-gray-50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 mb-5 tracking-tight">
                    Why Soil Analysis Matters
                </h2>
                <p class="text-lg sm:text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    Traditional soil analysis is time-consuming, expensive, and lacks real-time insights. SoilSense transforms this process with modern technology.
                </p>
            </div>
            
            <!-- Feature Cards -->
            <div class="grid md:grid-cols-3 gap-6 lg:gap-8">
                <!-- Card 1: Data-Driven Decisions -->
                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100">
                    <div class="flex justify-center mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl flex items-center justify-center text-3xl shadow-lg group-hover:scale-110 transition-transform duration-300">
                            📊
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 text-center">
                        Data-Driven Decisions
                    </h3>
                    <p class="text-gray-600 text-center leading-relaxed">
                        Make informed agricultural decisions based on accurate soil health data
                    </p>
                </div>

                <!-- Card 2: Satellite Integration -->
                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100">
                    <div class="flex justify-center mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl flex items-center justify-center text-3xl shadow-lg group-hover:scale-110 transition-transform duration-300">
                            🛰️
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 text-center">
                        Satellite Integration
                    </h3>
                    <p class="text-gray-600 text-center leading-relaxed">
                        Leverage satellite data for comprehensive soil moisture and vegetation analysis
                    </p>
                </div>

                <!-- Card 3: Real-Time Results -->
                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 border border-gray-100">
                    <div class="flex justify-center mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl flex items-center justify-center text-3xl shadow-lg group-hover:scale-110 transition-transform duration-300">
                            ⚡
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 text-center">
                        Real-Time Results
                    </h3>
                    <p class="text-gray-600 text-center leading-relaxed">
                        Get instant soil health scores and recommendations in the field
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how-it-works" class="py-16 bg-emerald-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">How SoilSense Works</h2>
                <p class="text-lg text-gray-600">Simple, fast, and accurate soil analysis in three steps</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white rounded-lg p-8 shadow-md">
                    <div class="bg-emerald-600 text-white w-12 h-12 rounded-full flex items-center justify-center text-xl font-bold mb-4">1</div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Capture Soil Image</h3>
                    <p class="text-gray-600">Use your mobile or desktop camera to capture soil samples. GPS coordinates are automatically recorded.</p>
                </div>
                <div class="bg-white rounded-lg p-8 shadow-md">
                    <div class="bg-emerald-600 text-white w-12 h-12 rounded-full flex items-center justify-center text-xl font-bold mb-4">2</div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">AI Analysis</h3>
                    <p class="text-gray-600">Our system analyzes soil texture, moisture, and health using advanced algorithms and satellite data.</p>
                </div>
                <div class="bg-white rounded-lg p-8 shadow-md">
                    <div class="bg-emerald-600 text-white w-12 h-12 rounded-full flex items-center justify-center text-xl font-bold mb-4">3</div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Get Recommendations</h3>
                    <p class="text-gray-600">Receive instant health scores (0-100) and actionable recommendations for soil improvement.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Powerful Features</h2>
                <p class="text-lg text-gray-600">Everything you need to manage soil analysis operations</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="p-6 border border-gray-200 rounded-lg hover:border-emerald-600 transition">
                    <div class="text-3xl mb-3">🏢</div>
                    <h3 class="font-semibold text-gray-900 mb-2">Multi-Company</h3>
                    <p class="text-sm text-gray-600">Manage multiple organizations with separate data and staff</p>
                </div>
                <div class="p-6 border border-gray-200 rounded-lg hover:border-emerald-600 transition">
                    <div class="text-3xl mb-3">👥</div>
                    <h3 class="font-semibold text-gray-900 mb-2">Role-Based Access</h3>
                    <p class="text-sm text-gray-600">Super Admin, System Admin, and Staff roles with permissions</p>
                </div>
                <div class="p-6 border border-gray-200 rounded-lg hover:border-emerald-600 transition">
                    <div class="text-3xl mb-3">📸</div>
                    <h3 class="font-semibold text-gray-900 mb-2">Camera Scanning</h3>
                    <p class="text-sm text-gray-600">Capture soil images directly from mobile or desktop</p>
                </div>
                <div class="p-6 border border-gray-200 rounded-lg hover:border-emerald-600 transition">
                    <div class="text-3xl mb-3">📍</div>
                    <h3 class="font-semibold text-gray-900 mb-2">GPS Tracking</h3>
                    <p class="text-sm text-gray-600">Automatic location capture for every soil scan</p>
                </div>
                <div class="p-6 border border-gray-200 rounded-lg hover:border-emerald-600 transition">
                    <div class="text-3xl mb-3">📊</div>
                    <h3 class="font-semibold text-gray-900 mb-2">Health Scoring</h3>
                    <p class="text-sm text-gray-600">0-100 health scores with detailed analysis</p>
                </div>
                <div class="p-6 border border-gray-200 rounded-lg hover:border-emerald-600 transition">
                    <div class="text-3xl mb-3">📝</div>
                    <h3 class="font-semibold text-gray-900 mb-2">Activity Logs</h3>
                    <p class="text-sm text-gray-600">Track all user actions and system changes</p>
                </div>
                <div class="p-6 border border-gray-200 rounded-lg hover:border-emerald-600 transition">
                    <div class="text-3xl mb-3">👨‍💼</div>
                    <h3 class="font-semibold text-gray-900 mb-2">Staff Management</h3>
                    <p class="text-sm text-gray-600">Create and manage staff accounts with ease</p>
                </div>
                <div class="p-6 border border-gray-200 rounded-lg hover:border-emerald-600 transition">
                    <div class="text-3xl mb-3">🎨</div>
                    <h3 class="font-semibold text-gray-900 mb-2">Modern UI</h3>
                    <p class="text-sm text-gray-600">Clean green & white interface with smooth animations</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Who Uses SoilSense -->
    <section class="py-16 bg-emerald-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Who Uses SoilSense?</h2>
                <p class="text-lg text-gray-600">Trusted by organizations worldwide</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white rounded-lg p-8 shadow-md text-center">
                    <div class="text-5xl mb-4">🌾</div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Agricultural Companies</h3>
                    <p class="text-gray-600">Optimize crop yields with precise soil health data and recommendations</p>
                </div>
                <div class="bg-white rounded-lg p-8 shadow-md text-center">
                    <div class="text-5xl mb-4">🏛️</div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Environmental Agencies</h3>
                    <p class="text-gray-600">Monitor soil conditions across regions for environmental protection</p>
                </div>
                <div class="bg-white rounded-lg p-8 shadow-md text-center">
                    <div class="text-5xl mb-4">🔬</div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Research Organizations</h3>
                    <p class="text-gray-600">Collect and analyze soil data for scientific research projects</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-emerald-600">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold text-white mb-6">Ready to Transform Your Soil Analysis?</h2>
            <p class="text-xl text-emerald-100 mb-8">Join hundreds of organizations using SoilSense Enterprise</p>
            <div class="flex justify-center space-x-4">
                <a href="{{ route('register') }}" class="bg-white text-emerald-600 px-8 py-4 rounded-lg hover:bg-gray-100 font-bold text-lg transition shadow-lg">
                    Start Now - It's Free
                </a>
                <a href="{{ route('login') }}" class="bg-emerald-700 text-white px-8 py-4 rounded-lg hover:bg-emerald-800 font-bold text-lg transition border-2 border-white">
                    Login to Your Account
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-white font-bold text-lg mb-4">🌱 SoilSense</h3>
                    <p class="text-sm">Smart Soil Analysis for Modern Agriculture</p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Product</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-emerald-400 transition">Features</a></li>
                        <li><a href="#" class="hover:text-emerald-400 transition">Pricing</a></li>
                        <li><a href="#" class="hover:text-emerald-400 transition">Documentation</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Company</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-emerald-400 transition">About Us</a></li>
                        <li><a href="#" class="hover:text-emerald-400 transition">Contact</a></li>
                        <li><a href="#" class="hover:text-emerald-400 transition">Support</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Legal</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-emerald-400 transition">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-emerald-400 transition">Terms of Service</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm">
                <p>&copy; {{ date('Y') }} SoilSense Enterprise. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
