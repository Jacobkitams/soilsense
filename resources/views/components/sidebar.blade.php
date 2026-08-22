<aside class="w-64 bg-soil-bg-alt border-r border-soil-border flex-shrink-0 overflow-y-auto">
    <div class="flex flex-col h-full">
        <!-- Logo -->
        <div class="p-6 border-b border-soil-border">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('images/logo/soilsense-icon.png') }}" alt="SoilSense Logo" class="w-10 h-10">
                <span class="font-display text-xl font-semibold text-soil-ink">SoilSense</span>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 p-4 space-y-1">
            @if(auth()->user()->role === 'super_admin')
                {{-- Super Admin Menu --}}

                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}"
                    class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-soil-ink-soft {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span class="font-medium">Dashboard</span>
                </a>

                <!-- Soil Scans -->
                <a href="{{ route('soil-scans.index') }}"
                    class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-soil-ink-soft {{ request()->routeIs('soil-scans.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span class="font-medium">Soil Scans</span>
                </a>

                <!-- Plant Scans -->
                <a href="{{ route('plant-scans.index') }}"
                    class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-soil-ink-soft {{ request()->routeIs('plant-scans.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="font-medium">Plant Scans</span>
                </a>

                <!-- Companies Section -->
                <div x-data="{ open: {{ request()->routeIs('companies.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                        class="sidebar-link w-full flex items-center justify-between px-4 py-3 rounded-lg text-soil-ink-soft {{ request()->routeIs('companies.*') ? 'active' : '' }}">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <span class="font-medium">Companies</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="ml-8 mt-1 space-y-1">
                        <a href="{{ route('companies.index') }}"
                            class="sidebar-link flex items-center space-x-3 px-4 py-2 rounded-lg text-sm text-soil-ink-soft {{ request()->routeIs('companies.index') ? 'active' : '' }}">
                            <span>Company List</span>
                        </a>
                        <a href="{{ route('companies.create') }}"
                            class="sidebar-link flex items-center space-x-3 px-4 py-2 rounded-lg text-sm text-soil-ink-soft {{ request()->routeIs('companies.create') ? 'active' : '' }}">
                            <span>Create Company</span>
                        </a>
                    </div>
                </div>

                <!-- Users Section -->
                <div x-data="{ open: {{ request()->routeIs('users.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                        class="sidebar-link w-full flex items-center justify-between px-4 py-3 rounded-lg text-soil-ink-soft {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span class="font-medium">Users</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="ml-8 mt-1 space-y-1">
                        <a href="{{ route('users.admins') }}"
                            class="sidebar-link flex items-center space-x-3 px-4 py-2 rounded-lg text-sm text-soil-ink-soft {{ request()->routeIs('users.admins') ? 'active' : '' }}">
                            <span>System Admins</span>
                        </a>
                        <a href="{{ route('users.staff') }}"
                            class="sidebar-link flex items-center space-x-3 px-4 py-2 rounded-lg text-sm text-soil-ink-soft {{ request()->routeIs('users.staff') ? 'active' : '' }}">
                            <span>Staff</span>
                        </a>
                    </div>
                </div>

                <!-- Activity Logs -->
                <a href="{{ route('logs.index') }}"
                    class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-soil-ink-soft {{ request()->routeIs('logs.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span class="font-medium">Activity Logs</span>
                </a>

                <!-- Settings -->
                <a href="{{ route('settings.profile') }}"
                    class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-soil-ink-soft {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="font-medium">Settings</span>
                </a>

            @elseif(auth()->user()->role === 'admin')
                {{-- System Admin Menu --}}

                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}"
                    class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-soil-ink-soft {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span class="font-medium">Dashboard</span>
                </a>

                <!-- Soil Scans -->
                <a href="{{ route('soil-scans.index') }}"
                    class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-soil-ink-soft {{ request()->routeIs('soil-scans.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span class="font-medium">Soil Scans</span>
                </a>

                <!-- Plant Scans -->
                <a href="{{ route('plant-scans.index') }}"
                    class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-soil-ink-soft {{ request()->routeIs('plant-scans.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="font-medium">Plant Scans</span>
                </a>

                <!-- Staff Section -->
                <div x-data="{ open: {{ request()->routeIs('staff.*') ? 'true' : 'false' }} }">
                    <button @click="open = !open"
                        class="sidebar-link w-full flex items-center justify-between px-4 py-3 rounded-lg text-soil-ink-soft {{ request()->routeIs('staff.*') ? 'active' : '' }}">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span class="font-medium">Staff</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': open }" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="open" x-cloak class="ml-8 mt-1 space-y-1">
                        <a href="{{ route('staff.index') }}"
                            class="sidebar-link flex items-center space-x-3 px-4 py-2 rounded-lg text-sm text-soil-ink-soft {{ request()->routeIs('staff.index') ? 'active' : '' }}">
                            <span>Staff List</span>
                        </a>
                        <a href="{{ route('staff.create') }}"
                            class="sidebar-link flex items-center space-x-3 px-4 py-2 rounded-lg text-sm text-soil-ink-soft {{ request()->routeIs('staff.create') ? 'active' : '' }}">
                            <span>Create Staff</span>
                        </a>
                    </div>
                </div>

                <!-- Activity Logs -->
                <a href="{{ route('logs.company') }}"
                    class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-soil-ink-soft {{ request()->routeIs('logs.company') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span class="font-medium">Activity Logs</span>
                </a>

                <!-- Settings -->
                <a href="{{ route('settings.profile') }}"
                    class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-soil-ink-soft {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="font-medium">Settings</span>
                </a>

            @else
                {{-- Staff Menu --}}

                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}"
                    class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-soil-ink-soft {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    <span class="font-medium">Dashboard</span>
                </a>

                <!-- New Scan -->
                <a href="{{ route('scans.create') }}"
                    class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-soil-ink-soft {{ request()->routeIs('scans.create') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    <span class="font-medium">New Scan</span>
                </a>

                <!-- My Scan Results -->
                <a href="{{ route('scans.my-results') }}"
                    class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-soil-ink-soft {{ request()->routeIs('scans.my-results') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <span class="font-medium">Scan Results</span>
                </a>

                <!-- Settings -->
                <a href="{{ route('settings.profile') }}"
                    class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg text-soil-ink-soft {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="font-medium">Settings</span>
                </a>
            @endif
        </nav>

        <!-- Footer -->
        <div class="p-4 border-t border-soil-border">
            <p class="text-xs text-soil-ink-dim text-center">© 2026 SoilSense</p>
        </div>
    </div>
</aside>