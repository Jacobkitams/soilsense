<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SoilSense — AI-assisted soil and plant analysis for teams managing more than one farm.">
    <title>SoilSense Enterprise - Smart Soil Analysis System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* ------------------------------------------------------------------
         * Landing-page-only effects that don't map cleanly to Tailwind
         * utilities: the rotating 3D soil core, floating stat badges,
         * cursor-tilt panels, and the scroll-reveal transition.
         * ---------------------------------------------------------------- */

        .reveal {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity 0.7s cubic-bezier(.16, 1, .3, 1), transform 0.7s cubic-bezier(.16, 1, .3, 1);
        }

        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* 3D soil core */
        .core-stage {
            perspective: 1400px;
            width: 100%;
            height: 340px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .core-glow {
            position: absolute;
            inset: -15%;
            background: radial-gradient(circle, rgba(63, 191, 107, 0.18), transparent 68%);
            border-radius: 50%;
            z-index: 0;
        }

        .core3d {
            width: 200px;
            height: 270px;
            position: relative;
            transform-style: preserve-3d;
            animation: core-spin 10s linear infinite;
        }

        @keyframes core-spin {
            from { transform: rotateY(0deg) rotateX(6deg); }
            to { transform: rotateY(360deg) rotateX(6deg); }
        }

        .core-slice {
            position: absolute;
            left: 50%;
            top: 0;
            width: 5px;
            height: 100%;
            margin-left: -2.5px;
        }

        .core-cap {
            position: absolute;
            left: 50%;
            top: 50%;
            width: 136px;
            height: 136px;
            margin: -68px 0 0 -68px;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 35%, #3FBF6B, #17472A 72%);
            transform: rotateX(90deg) translateZ(0px);
        }

        .core-ring {
            position: absolute;
            left: 50%;
            top: 50%;
            width: 158px;
            height: 14px;
            margin: -7px 0 0 -79px;
            border: 2px solid #D9A441;
            border-radius: 50%;
            transform: rotateX(90deg) translateZ(30px);
            box-shadow: 0 0 20px rgba(217, 164, 65, 0.45);
        }

        .float-badge {
            position: absolute;
            z-index: 2;
            animation: badge-float 4s ease-in-out infinite;
        }

        .float-badge--1 { top: 4%; right: 0; animation-delay: 0s; }
        .float-badge--2 { bottom: 8%; left: 0; animation-delay: 1.4s; }

        @keyframes badge-float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-9px); }
        }

        /* Tilt panels (feature cards + step cards) */
        .tilt-wrap {
            perspective: 900px;
        }

        .tilt-card {
            transform-style: preserve-3d;
            transition: transform 0.3s ease-out, box-shadow 0.3s ease-out;
            will-change: transform;
        }

        @media (prefers-reduced-motion: reduce) {
            .core3d,
            .float-badge {
                animation: none !important;
            }

            .reveal {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }

            .tilt-card {
                transition: none !important;
            }
        }
    </style>
</head>
<body class="bg-soil-bg text-soil-ink font-sans antialiased overflow-x-hidden">

    <!-- Header -->
    <header class="sticky top-0 z-50 backdrop-blur-md bg-soil-bg/80 border-b border-soil-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="/" class="flex items-center gap-2.5 font-display font-semibold text-lg text-soil-ink">
                    <span class="w-8 h-8 rounded-lg bg-gradient-to-br from-soil-accent to-soil-accent-deep flex items-center justify-center shadow-md shadow-soil-accent/20">
                        <svg class="w-4 h-4 text-soil-bg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 21c0-8 6-14 14-14 0 8-6 14-14 14z" />
                            <path d="M5 21c2-4 5-7 9-9" />
                        </svg>
                    </span>
                    SoilSense
                </a>

                <nav class="hidden md:flex items-center gap-8 text-sm text-soil-ink-soft">
                    <a href="#how-it-works" class="hover:text-soil-ink transition">How it works</a>
                    <a href="#features" class="hover:text-soil-ink transition">Features</a>
                    <a href="#who" class="hover:text-soil-ink transition">Who it's for</a>
                </nav>

                <div class="flex items-center gap-3">
                    <a href="{{ route('login') }}"
                       class="hidden sm:inline-flex items-center px-5 py-2 rounded-full border border-soil-border text-sm font-medium text-soil-ink hover:border-soil-ink-soft transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-soil-accent-soft/60 focus-visible:ring-offset-2 focus-visible:ring-offset-soil-bg">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center px-5 py-2 rounded-full bg-soil-accent text-soil-bg text-sm font-semibold hover:bg-soil-accent-soft transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-soil-accent-soft/60 focus-visible:ring-offset-2 focus-visible:ring-offset-soil-bg">
                        Get started
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero -->
    <section class="relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28 grid lg:grid-cols-2 gap-14 lg:gap-16 items-center">
            <div>
                <div class="inline-flex items-center gap-2 font-mono text-xs tracking-widest uppercase text-soil-gold mb-6">
                    <span class="w-1.5 h-1.5 rounded-full bg-soil-gold"></span>
                    AI-assisted soil &amp; plant analysis
                </div>
                <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-semibold leading-[1.08] tracking-tight text-soil-ink mb-6">
                    Smart agriculture,
                    <span class="text-soil-accent-soft">read in real time.</span>
                </h1>
                <p class="text-lg text-soil-ink-soft leading-relaxed max-w-md mb-9">
                    SoilSense turns a photo of soil or a leaf into a GPS-verified fertility score and plant health verdict — built for teams managing more than one farm.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 mb-4">
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center justify-center px-7 py-3.5 rounded-full bg-soil-accent text-soil-bg font-semibold shadow-lg shadow-soil-accent/20 hover:bg-soil-accent-soft hover:-translate-y-0.5 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-soil-accent-soft/60 focus-visible:ring-offset-2 focus-visible:ring-offset-soil-bg">
                        Start free trial
                    </a>
                    <a href="#how-it-works"
                       class="inline-flex items-center justify-center px-7 py-3.5 rounded-full border border-soil-border text-soil-ink font-medium hover:border-soil-ink-soft transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-soil-accent-soft/60 focus-visible:ring-offset-2 focus-visible:ring-offset-soil-bg">
                        See how it works
                    </a>
                </div>
                <p class="text-sm text-soil-ink-dim">No credit card required.</p>
            </div>

            <div class="core-stage">
                <div class="core-glow" aria-hidden="true"></div>
                <div class="core3d" id="soilCore" aria-hidden="true"></div>
                <div class="float-badge float-badge--1 bg-soil-bg-alt border border-soil-border rounded-lg px-3.5 py-2.5 font-mono text-xs text-soil-ink-soft">
                    Score <b class="text-soil-accent-soft">82/100</b>
                </div>
                <div class="float-badge float-badge--2 bg-soil-bg-alt border border-soil-border rounded-lg px-3.5 py-2.5 font-mono text-xs text-soil-ink-soft">
                    GPS <b class="text-soil-accent-soft">verified</b>
                </div>
            </div>
        </div>
    </section>

    <!-- Stat strip -->
    <section class="reveal border-y border-soil-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-9 grid grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="font-display text-3xl sm:text-4xl font-semibold text-soil-accent-soft">7</div>
                <div class="text-sm text-soil-ink-soft mt-1">Parameters analyzed</div>
            </div>
            <div class="text-center">
                <div class="font-display text-3xl sm:text-4xl font-semibold text-soil-accent-soft">3</div>
                <div class="text-sm text-soil-ink-soft mt-1">Role tiers</div>
            </div>
            <div class="text-center">
                <div class="font-display text-3xl sm:text-4xl font-semibold text-soil-accent-soft">2</div>
                <div class="text-sm text-soil-ink-soft mt-1">Scan types</div>
            </div>
            <div class="text-center">
                <div class="font-display text-3xl sm:text-4xl font-semibold text-soil-accent-soft">&lt;10s</div>
                <div class="text-sm text-soil-ink-soft mt-1">Time to result</div>
            </div>
        </div>
    </section>

    <!-- Feature A: Soil analysis -->
    <section id="features" class="reveal py-24 lg:py-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-[0.85fr_1.15fr] gap-14 lg:gap-20 items-center">
            <div>
                <div class="font-mono text-xs tracking-widest uppercase text-soil-gold mb-4">AI soil analysis</div>
                <h2 class="font-display text-3xl sm:text-4xl font-semibold text-soil-ink mb-5 leading-tight">
                    One photo, a full nutrient picture
                </h2>
                <p class="text-soil-ink-soft leading-relaxed mb-7">
                    Capture or upload a soil image and get an instant, GPS-tagged estimate of moisture, pH, and NPK — with confidence scoring on every value, not a false claim of lab precision.
                </p>
                <ul class="space-y-3">
                    <li class="flex gap-3 text-soil-ink">
                        <svg class="w-4 h-4 mt-1 flex-shrink-0 text-soil-accent-soft" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg>
                        Nitrogen, phosphorus, potassium estimates
                    </li>
                    <li class="flex gap-3 text-soil-ink">
                        <svg class="w-4 h-4 mt-1 flex-shrink-0 text-soil-accent-soft" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg>
                        Moisture and pH with confidence %
                    </li>
                    <li class="flex gap-3 text-soil-ink">
                        <svg class="w-4 h-4 mt-1 flex-shrink-0 text-soil-accent-soft" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg>
                        Fertility score, 0–100
                    </li>
                </ul>
            </div>

            <div class="tilt-wrap">
                <div class="tilt-card bg-soil-card border border-soil-border rounded-2xl p-7">
                    <div class="font-mono text-xs tracking-widest uppercase text-soil-gold mb-2">Sample</div>
                    <div class="font-display text-lg font-semibold text-soil-ink">North Plot — Loam</div>
                    <div class="flex gap-4 mt-5">
                        <div class="flex-1 text-center">
                            <div class="font-mono text-xl font-semibold text-soil-accent-soft">41%</div>
                            <div class="text-[0.65rem] uppercase tracking-wide text-soil-ink-dim mt-1">Moisture</div>
                        </div>
                        <div class="flex-1 text-center">
                            <div class="font-mono text-xl font-semibold text-soil-accent-soft">6.4</div>
                            <div class="text-[0.65rem] uppercase tracking-wide text-soil-ink-dim mt-1">pH</div>
                        </div>
                        <div class="flex-1 text-center">
                            <div class="font-mono text-xl font-semibold text-soil-gold">55</div>
                            <div class="text-[0.65rem] uppercase tracking-wide text-soil-ink-dim mt-1">Nitrogen</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Feature B: Plant health -->
    <section class="reveal py-24 lg:py-28 bg-soil-bg-alt/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-[1.15fr_0.85fr] gap-14 lg:gap-20 items-center">
            <div class="tilt-wrap">
                <div class="tilt-card bg-soil-card border border-soil-border rounded-2xl p-7">
                    <div class="font-mono text-xs tracking-widest uppercase text-soil-gold mb-2">Diagnosis</div>
                    <div class="font-display text-lg font-semibold text-soil-gold">Attention required</div>
                    <p class="text-sm text-soil-ink-soft leading-relaxed mt-3">
                        Possible leaf spot detected — confidence 82%, moderate severity. Improve airflow and monitor progression.
                    </p>
                </div>
            </div>

            <div>
                <div class="font-mono text-xs tracking-widest uppercase text-soil-gold mb-4">Plant health scan</div>
                <h2 class="font-display text-3xl sm:text-4xl font-semibold text-soil-ink mb-5 leading-tight">
                    Catch problems before they spread
                </h2>
                <p class="text-soil-ink-soft leading-relaxed mb-7">
                    Photograph a leaf and get a plain-language, confidence-scored read on likely condition and severity — with recommended next steps, not a false diagnosis.
                </p>
                <ul class="space-y-3">
                    <li class="flex gap-3 text-soil-ink">
                        <svg class="w-4 h-4 mt-1 flex-shrink-0 text-soil-accent-soft" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg>
                        Condition + confidence + severity
                    </li>
                    <li class="flex gap-3 text-soil-ink">
                        <svg class="w-4 h-4 mt-1 flex-shrink-0 text-soil-accent-soft" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg>
                        Treatment recommendations
                    </li>
                    <li class="flex gap-3 text-soil-ink">
                        <svg class="w-4 h-4 mt-1 flex-shrink-0 text-soil-accent-soft" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg>
                        Full scan history per company
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <!-- How it works -->
    <section id="how-it-works" class="reveal py-24 lg:py-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-xl mx-auto mb-14">
                <div class="font-mono text-xs tracking-widest uppercase text-soil-gold mb-4">How it works</div>
                <h2 class="font-display text-3xl sm:text-4xl font-semibold text-soil-ink">From photo to insight, four steps</h2>
            </div>

            <div class="tilt-wrap grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="tilt-card bg-soil-card border border-soil-border rounded-2xl p-6">
                    <div class="w-9 h-9 rounded-full bg-soil-accent text-soil-bg flex items-center justify-center font-display font-bold mb-5">1</div>
                    <h4 class="font-display text-base font-semibold text-soil-ink mb-2">Capture</h4>
                    <p class="text-sm text-soil-ink-soft leading-relaxed">Photo from camera or upload, GPS auto-tagged.</p>
                </div>
                <div class="tilt-card bg-soil-card border border-soil-border rounded-2xl p-6">
                    <div class="w-9 h-9 rounded-full bg-soil-accent text-soil-bg flex items-center justify-center font-display font-bold mb-5">2</div>
                    <h4 class="font-display text-base font-semibold text-soil-ink mb-2">Verify location</h4>
                    <p class="text-sm text-soil-ink-soft leading-relaxed">Device GPS compared against photo EXIF data.</p>
                </div>
                <div class="tilt-card bg-soil-card border border-soil-border rounded-2xl p-6">
                    <div class="w-9 h-9 rounded-full bg-soil-accent text-soil-bg flex items-center justify-center font-display font-bold mb-5">3</div>
                    <h4 class="font-display text-base font-semibold text-soil-ink mb-2">Analyze</h4>
                    <p class="text-sm text-soil-ink-soft leading-relaxed">AI-assisted estimate of soil or plant condition.</p>
                </div>
                <div class="tilt-card bg-soil-card border border-soil-border rounded-2xl p-6">
                    <div class="w-9 h-9 rounded-full bg-soil-accent text-soil-bg flex items-center justify-center font-display font-bold mb-5">4</div>
                    <h4 class="font-display text-base font-semibold text-soil-ink mb-2">Act</h4>
                    <p class="text-sm text-soil-ink-soft leading-relaxed">Score, verdict, and clear recommendations.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Who it's for -->
    <section id="who" class="reveal py-20 lg:py-24 bg-soil-bg-alt/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-xl mx-auto mb-12">
                <div class="font-mono text-xs tracking-widest uppercase text-soil-gold mb-4">Who it's for</div>
                <h2 class="font-display text-3xl sm:text-4xl font-semibold text-soil-ink">Built for teams, not just individuals</h2>
            </div>

            <div class="flex flex-wrap justify-center gap-3.5">
                <div class="inline-flex items-center gap-3 bg-soil-card border border-soil-border rounded-full py-2.5 pl-2.5 pr-6">
                    <span class="w-10 h-10 rounded-full bg-soil-accent/10 text-soil-accent-soft flex items-center justify-center flex-shrink-0">
                        <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16" /><path d="M9 21v-4h6v4M9 9h1M9 13h1M14 9h1M14 13h1" /></svg>
                    </span>
                    <span>
                        <span class="block text-sm font-semibold text-soil-ink">Agriculture companies</span>
                        <span class="block text-xs text-soil-ink-dim">Large-scale operations</span>
                    </span>
                </div>
                <div class="inline-flex items-center gap-3 bg-soil-card border border-soil-border rounded-full py-2.5 pl-2.5 pr-6">
                    <span class="w-10 h-10 rounded-full bg-soil-accent/10 text-soil-accent-soft flex items-center justify-center flex-shrink-0">
                        <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12l9-9 9 9M5 10v10h14V10" /></svg>
                    </span>
                    <span>
                        <span class="block text-sm font-semibold text-soil-ink">Farm owners</span>
                        <span class="block text-xs text-soil-ink-dim">Individual farms</span>
                    </span>
                </div>
                <div class="inline-flex items-center gap-3 bg-soil-card border border-soil-border rounded-full py-2.5 pl-2.5 pr-6">
                    <span class="w-10 h-10 rounded-full bg-soil-accent/10 text-soil-accent-soft flex items-center justify-center flex-shrink-0">
                        <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9" /><path d="M12 8v4l3 2" /></svg>
                    </span>
                    <span>
                        <span class="block text-sm font-semibold text-soil-ink">Agronomists</span>
                        <span class="block text-xs text-soil-ink-dim">Soil specialists</span>
                    </span>
                </div>
                <div class="inline-flex items-center gap-3 bg-soil-card border border-soil-border rounded-full py-2.5 pl-2.5 pr-6">
                    <span class="w-10 h-10 rounded-full bg-soil-accent/10 text-soil-accent-soft flex items-center justify-center flex-shrink-0">
                        <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 2v6L4 20a1 1 0 001 1h14a1 1 0 001-1L15 8V2" /><path d="M9 2h6M9 12h6" /></svg>
                    </span>
                    <span>
                        <span class="block text-sm font-semibold text-soil-ink">Research institutions</span>
                        <span class="block text-xs text-soil-ink-dim">Academic research</span>
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section class="reveal py-20 lg:py-24">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl border border-soil-border bg-gradient-to-br from-soil-accent-deep to-soil-bg-alt px-8 sm:px-16 py-16 sm:py-20 text-center">
                <h2 class="font-display text-3xl sm:text-4xl font-semibold text-soil-ink mb-4">Ready to know your soil?</h2>
                <p class="text-soil-ink/75 max-w-xl mx-auto mb-9">Create a free account and run your first scan in under a minute.</p>
                <a href="{{ route('register') }}"
                   class="inline-flex items-center justify-center px-8 py-4 rounded-full bg-soil-ink text-soil-accent-deep font-bold text-lg hover:bg-white transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-soil-ink focus-visible:ring-offset-2 focus-visible:ring-offset-soil-accent-deep">
                    Get started free
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-soil-bg-alt text-soil-ink-soft py-12 border-t border-soil-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center gap-2.5 font-display font-semibold text-lg text-soil-ink mb-4">
                        <span class="w-7 h-7 rounded-lg bg-gradient-to-br from-soil-accent to-soil-accent-deep flex items-center justify-center">
                            <svg class="w-3.5 h-3.5 text-soil-bg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 21c0-8 6-14 14-14 0 8-6 14-14 14z" />
                                <path d="M5 21c2-4 5-7 9-9" />
                            </svg>
                        </span>
                        SoilSense
                    </div>
                    <p class="text-sm">Smart Soil Analysis for Modern Agriculture</p>
                </div>
                <div>
                    <h4 class="text-soil-ink font-semibold mb-4">Product</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#features" class="hover:text-soil-accent-soft transition">Features</a></li>
                        <li><a href="#" class="hover:text-soil-accent-soft transition">Pricing</a></li>
                        <li><a href="#" class="hover:text-soil-accent-soft transition">Documentation</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-soil-ink font-semibold mb-4">Company</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-soil-accent-soft transition">About Us</a></li>
                        <li><a href="#" class="hover:text-soil-accent-soft transition">Contact</a></li>
                        <li><a href="#" class="hover:text-soil-accent-soft transition">Support</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-soil-ink font-semibold mb-4">Legal</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-soil-accent-soft transition">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-soil-accent-soft transition">Terms of Service</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-soil-border mt-8 pt-8 text-center text-sm">
                <p>&copy; {{ date('Y') }} SoilSense Enterprise. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // ---- Build the rotating 3D soil core out of thin radial slices ----
            var core = document.getElementById('soilCore');
            if (core) {
                var sliceCount = 48;
                var radius = 84;
                for (var i = 0; i < sliceCount; i++) {
                    var angle = (360 / sliceCount) * i;
                    var brightness = 0.5 + 0.5 * Math.abs(Math.cos(angle * Math.PI / 180));
                    var slice = document.createElement('div');
                    slice.className = 'core-slice';
                    slice.style.background =
                        'linear-gradient(180deg,' +
                        ' rgba(63,191,107,' + brightness + ') 0%,' +
                        ' rgba(63,191,107,' + brightness + ') 22%,' +
                        ' rgba(58,74,46,' + brightness + ') 22%,' +
                        ' rgba(58,74,46,' + brightness + ') 60%,' +
                        ' rgba(20,26,15,' + brightness + ') 60%,' +
                        ' rgba(20,26,15,' + brightness + ') 100%)';
                    slice.style.transform = 'rotateY(' + angle + 'deg) translateZ(' + radius + 'px)';
                    core.appendChild(slice);
                }

                var cap = document.createElement('div');
                cap.className = 'core-cap';
                core.appendChild(cap);

                var ring = document.createElement('div');
                ring.className = 'core-ring';
                core.appendChild(ring);
            }

            // ---- Cursor tilt on feature panels + step cards ----
            if (!reduceMotion) {
                document.querySelectorAll('.tilt-card').forEach(function (card) {
                    card.addEventListener('mousemove', function (e) {
                        var rect = card.getBoundingClientRect();
                        var x = (e.clientX - rect.left) / rect.width - 0.5;
                        var y = (e.clientY - rect.top) / rect.height - 0.5;
                        card.style.transform = 'rotateX(' + (-y * 8).toFixed(2) + 'deg) rotateY(' + (x * 8).toFixed(2) + 'deg)';
                    });
                    card.addEventListener('mouseleave', function () {
                        card.style.transform = 'rotateX(0deg) rotateY(0deg)';
                    });
                });
            }

            // ---- Scroll reveal (once per section) ----
            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.15 });

                document.querySelectorAll('.reveal').forEach(function (el) {
                    observer.observe(el);
                });
            } else {
                document.querySelectorAll('.reveal').forEach(function (el) {
                    el.classList.add('is-visible');
                });
            }
        });
    </script>
</body>
</html>
