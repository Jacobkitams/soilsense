<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SoilSense - Smart Soil & Plant Analysis System">
    <title>Sign In - SoilSense</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'soil-green': {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #047857 0%, #059669 50%, #10b981 100%);
        }

        .pattern-bg {
            background-image:
                radial-gradient(circle at 20% 50%, rgba(34, 197, 94, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(74, 222, 128, 0.15) 0%, transparent 50%);
        }

        .text-shadow-strong {
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }

        .input-focus {
            transition: all 0.2s ease-in-out;
        }

        .input-focus:focus {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.15);
        }

        .btn-primary {
            transition: all 0.2s ease-in-out;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(22, 163, 74, 0.3);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .floating-animation {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }
    </style>
</head>

<body class="antialiased">
    <div class="min-h-screen flex">
        <!-- Left Side - Branding (Hidden on mobile) -->
        <div class="hidden lg:flex lg:w-1/2 gradient-bg pattern-bg relative overflow-hidden">
            <div class="absolute inset-0 bg-black opacity-5"></div>

            <div class="relative z-10 flex flex-col justify-center px-12 xl:px-20 text-white">
                <!-- Logo -->
                <div class="mb-12">
                    <div class="flex items-center space-x-3">
                        <img src="{{ asset('images/logo/soilsense-icon.png') }}" alt="SoilSense Logo" class="w-12 h-12">
                        <span class="text-3xl font-bold tracking-tight text-shadow-strong">SoilSense</span>
                    </div>
                </div>

                <!-- Main Message -->
                <div class="max-w-md">
                    <h1 class="text-5xl font-bold leading-tight mb-6 text-shadow-strong">
                        Smart Agriculture,<br />
                        Data-Driven Decisions
                    </h1>
                    <p class="text-xl text-white leading-relaxed mb-12 text-shadow-strong">
                        Analyze soil conditions and plant health with AI-powered insights.
                        Make informed decisions for sustainable farming.
                    </p>

                    <!-- Features -->
                    <div class="space-y-4">
                        <div class="flex items-start space-x-3">
                            <div
                                class="w-6 h-6 bg-white bg-opacity-20 rounded-lg flex items-center justify-center flex-shrink-0 mt-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg">AI-Powered Soil Analysis</h3>
                                <p class="text-green-100 text-sm">Get instant N, P, K, and moisture estimates</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-3">
                            <div
                                class="w-6 h-6 bg-white bg-opacity-20 rounded-lg flex items-center justify-center flex-shrink-0 mt-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg">Plant Health Detection</h3>
                                <p class="text-green-100 text-sm">Identify diseases and get treatment recommendations
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-3">
                            <div
                                class="w-6 h-6 bg-white bg-opacity-20 rounded-lg flex items-center justify-center flex-shrink-0 mt-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg">GPS-Verified Tracking</h3>
                                <p class="text-green-100 text-sm">Precise location data for every scan</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Decorative Element -->
                <div
                    class="absolute bottom-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full -mr-32 -mb-32 floating-animation">
                </div>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-gray-50">
            <div class="w-full max-w-md">
                <!-- Mobile Logo -->
                <div class="lg:hidden mb-8 text-center">
                    <div class="inline-flex items-center space-x-2">
                        <img src="{{ asset('images/logo/soilsense-icon.png') }}" alt="SoilSense Logo" class="w-10 h-10">
                        <span class="text-2xl font-bold text-gray-900">SoilSense</span>
                    </div>
                </div>

                <!-- Login Card -->
                <div class="bg-white rounded-2xl shadow-xl p-8 md:p-10">
                    <!-- Header -->
                    <div class="mb-8">
                        <h2 class="text-3xl font-bold text-gray-900 mb-2">Welcome back</h2>
                        <p class="text-gray-600">Sign in to your account to continue</p>
                    </div>

                    <!-- Session Status -->
                    @if (session('status'))
                        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-800 rounded-xl text-sm">
                            {{ session('status') }}
                        </div>
                    @endif

                    <!-- Form -->
                    <form method="POST" action="{{ route('login') }}" class="space-y-6">
                        @csrf

                        <!-- Email Field -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                Email Address
                            </label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                                autocomplete="username"
                                class="input-focus w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-soil-green-500 focus:border-transparent @error('email') border-red-500 @enderror"
                                placeholder="you@company.com">
                            @error('email')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password Field -->
                        <div>
                            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                                Password
                            </label>
                            <input id="password" type="password" name="password" required
                                autocomplete="current-password"
                                class="input-focus w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-soil-green-500 focus:border-transparent @error('password') border-red-500 @enderror"
                                placeholder="Enter your password">
                            @error('password')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="flex items-center justify-between">
                            <label class="flex items-center">
                                <input type="checkbox" name="remember"
                                    class="w-4 h-4 text-soil-green-600 border-gray-300 rounded focus:ring-soil-green-500 focus:ring-2">
                                <span class="ml-2 text-sm text-gray-700">Remember me</span>
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                    class="text-sm font-medium text-soil-green-600 hover:text-soil-green-700 transition-colors">
                                    Forgot password?
                                </a>
                            @endif
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                            class="btn-primary w-full bg-gradient-to-r from-soil-green-600 to-soil-green-500 text-white font-semibold py-3.5 px-6 rounded-xl hover:from-soil-green-700 hover:to-soil-green-600 focus:outline-none focus:ring-2 focus:ring-soil-green-500 focus:ring-offset-2 shadow-lg">
                            Sign In
                        </button>
                    </form>

                    <!-- Footer -->
                    <div class="mt-8 text-center">
                        <p class="text-sm text-gray-600">
                            Don't have an account?
                            <a href="mailto:princempunga422@gmail.com?subject=Account Access Request&body=Hello, I would like to request access to the SoilSense platform."
                                class="font-medium text-soil-green-600 hover:text-soil-green-700 transition-colors">
                                Contact your administrator
                            </a>
                        </p>
                    </div>
                </div>

                <!-- Bottom Text -->
                <p class="mt-8 text-center text-sm text-gray-500">
                    © 2026 SoilSense. All rights reserved.
                </p>
            </div>
        </div>
    </div>

    <script>
        // Copy email to clipboard when contact link is clicked
        document.addEventListener('DOMContentLoaded', function () {
            const contactLink = document.querySelector('a[href^="mailto:"]');
            if (contactLink) {
                contactLink.addEventListener('click', function (e) {
                    e.preventDefault();
                    const email = 'princempunga422@gmail.com';

                    // Copy to clipboard
                    navigator.clipboard.writeText(email).then(function () {
                        // Show success message
                        const originalText = contactLink.textContent;
                        contactLink.textContent = '✓ Email copied!';
                        contactLink.style.color = '#16a34a';

                        // Reset after 2 seconds
                        setTimeout(function () {
                            contactLink.textContent = originalText;
                            contactLink.style.color = '';
                        }, 2000);
                    }).catch(function () {
                        // Fallback: show email in alert
                        alert('Administrator Email: ' + email + '\n\nPlease copy this email address to contact your administrator.');
                    });
                });
            }
        });
    </script>
</body>

</html>