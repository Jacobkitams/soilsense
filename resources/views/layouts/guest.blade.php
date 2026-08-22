@props([
    'title' => 'SoilSense',
    'heading' => 'Smart agriculture, data-driven decisions.',
    'subheading' => 'Analyze soil conditions and plant health with AI-powered insights. Make informed decisions for sustainable farming.',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="SoilSense - Smart Soil & Plant Analysis System">
    <title>{{ $title }} - SoilSense</title>

    <!-- Compiled Tailwind (tailwind.config.js) + app assets — the single styling source for the whole app. -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-soil-bg text-soil-ink font-sans antialiased">
    <div class="min-h-screen flex">
        <!-- Left: branding panel — always a genuinely dark background so light ink text has real contrast. -->
        <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-gradient-to-br from-soil-accent-deep to-soil-bg-alt">
            <div class="absolute inset-0 bg-black/10"></div>

            <div class="relative z-10 flex flex-col justify-center px-12 xl:px-20 py-16">
                <a href="/" class="inline-flex items-center gap-3 mb-12">
                    <span class="w-11 h-11 rounded-xl bg-gradient-to-br from-soil-accent to-soil-accent-deep flex items-center justify-center shadow-lg shadow-soil-accent/20">
                        <svg class="w-5 h-5 text-soil-bg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 21c0-8 6-14 14-14 0 8-6 14-14 14z" />
                            <path d="M5 21c2-4 5-7 9-9" />
                        </svg>
                    </span>
                    <span class="font-display text-2xl font-semibold text-soil-ink">SoilSense</span>
                </a>

                <div class="max-w-md">
                    <h1 class="font-display text-4xl xl:text-5xl font-semibold leading-[1.1] text-soil-ink mb-6">
                        {{ $heading }}
                    </h1>
                    <p class="text-lg text-soil-ink-soft leading-relaxed mb-12">
                        {{ $subheading }}
                    </p>

                    @isset($features)
                        <ul class="space-y-4">
                            {{ $features }}
                        </ul>
                    @endisset
                </div>
            </div>

            <div class="absolute bottom-0 right-0 w-72 h-72 bg-soil-accent/10 rounded-full -mr-32 -mb-32" aria-hidden="true"></div>
        </div>

        <!-- Right: form card -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-10">
            <div class="w-full max-w-md">
                <!-- Mobile logo (branding panel is hidden below lg) -->
                <div class="lg:hidden mb-8 text-center">
                    <a href="/" class="inline-flex items-center justify-center gap-2.5">
                        <span class="w-9 h-9 rounded-lg bg-gradient-to-br from-soil-accent to-soil-accent-deep flex items-center justify-center">
                            <svg class="w-4 h-4 text-soil-bg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 21c0-8 6-14 14-14 0 8-6 14-14 14z" />
                                <path d="M5 21c2-4 5-7 9-9" />
                            </svg>
                        </span>
                        <span class="font-display text-xl font-semibold text-soil-ink">SoilSense</span>
                    </a>
                </div>

                <div class="bg-soil-card border border-soil-border rounded-2xl shadow-xl p-8 sm:p-10">
                    {{ $slot }}
                </div>

                <p class="mt-8 text-center text-sm text-soil-ink-dim">
                    &copy; {{ date('Y') }} SoilSense. All rights reserved.
                </p>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
