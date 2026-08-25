<header class="bg-soil-bg-alt border-b border-soil-border px-6 py-4">
    <div class="flex items-center justify-between">
        <!-- Page Title / Breadcrumb -->
        <div>
            <h1 class="font-display text-2xl font-semibold text-soil-ink">@yield('page-title', 'Dashboard')</h1>
            @hasSection('breadcrumb')
                <nav class="flex mt-1" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2 text-sm text-soil-ink-dim">
                        @yield('breadcrumb')
                    </ol>
                </nav>
            @endif
        </div>

        <!-- User Profile Section -->
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open" class="flex items-center space-x-3 focus:outline-none">
                <!-- Profile Picture -->
                <div class="flex items-center space-x-3">
                    <div class="text-right">
                        <p class="text-sm font-semibold text-soil-ink">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-soil-ink-dim">
                            @if(auth()->user()->role === 'super_admin')
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-soil-gold/15 text-soil-gold">
                                    Super Admin
                                </span>
                            @elseif(auth()->user()->role === 'admin')
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-soil-accent/15 text-soil-accent-soft">
                                    System Admin
                                </span>
                            @else
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-white/5 text-soil-ink-soft">
                                    Staff
                                </span>
                            @endif
                        </p>
                    </div>
                    @if(auth()->user()->profile_picture)
                        <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" alt="{{ auth()->user()->name }}"
                            class="w-10 h-10 rounded-full object-cover">
                    @else
                        <div
                            class="w-10 h-10 rounded-full bg-gradient-to-br from-soil-accent to-soil-accent-deep flex items-center justify-center text-soil-bg font-semibold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    @endif
                </div>

                <!-- Dropdown Arrow -->
                <svg class="w-4 h-4 text-soil-ink-dim transition-transform" :class="{ 'rotate-180': open }" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <!-- Dropdown Menu -->
            <div x-show="open" @click.away="open = false" x-cloak x-transition:enter="transition ease-out duration-100"
                x-transition:enter-start="transform opacity-0 scale-95"
                x-transition:enter-end="transform opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-75"
                x-transition:leave-start="transform opacity-100 scale-100"
                x-transition:leave-end="transform opacity-0 scale-95"
                class="absolute right-0 mt-2 w-48 bg-soil-bg-alt rounded-lg shadow-lg py-1 border border-soil-border z-50">

                <a href="{{ route('settings.profile') }}"
                    class="block px-4 py-2 text-sm text-soil-ink-soft hover:bg-white/5 transition-colors">
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>View Profile</span>
                    </div>
                </a>

                <a href="{{ route('settings.profile') }}"
                    class="block px-4 py-2 text-sm text-soil-ink-soft hover:bg-white/5 transition-colors">
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span>Edit Profile</span>
                    </div>
                </a>

                <div class="border-t border-soil-border my-1"></div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Logout</span>
                        </div>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>