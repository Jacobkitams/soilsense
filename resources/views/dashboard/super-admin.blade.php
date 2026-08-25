@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="space-y-6">
        <!-- Welcome Section -->
        <div class="bg-gradient-to-r from-soil-accent-deep to-soil-accent rounded-2xl p-8 text-soil-bg">
            <h2 class="text-3xl font-bold mb-2">Welcome back, {{ auth()->user()->name }}!</h2>
            <p class="text-soil-bg/80 text-lg">Here's what's happening with your agricultural platform today.</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Companies -->
            <div class="bg-soil-card border border-soil-border rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-soil-ink-dim">Total Companies</p>
                        <p class="text-3xl font-bold text-soil-ink mt-2">{{ $stats['total_companies'] ?? 0 }}</p>
                        <p class="text-sm text-soil-accent-soft mt-2">
                            <span class="font-medium">{{ $stats['active_companies'] ?? 0 }}</span> active
                        </p>
                    </div>
                    <div class="w-12 h-12 bg-soil-accent/15 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-soil-accent-soft" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Soil Scans -->
            <div class="bg-soil-card border border-soil-border rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-soil-ink-dim">Total Soil Scans</p>
                        <p class="text-3xl font-bold text-soil-ink mt-2">{{ $stats['total_soil_scans'] ?? 0 }}</p>
                        <p class="text-sm text-soil-accent-soft mt-2">
                            <span class="font-medium">{{ $stats['recent_soil_scans'] ?? 0 }}</span> this month
                        </p>
                    </div>
                    <div class="w-12 h-12 bg-soil-accent-deep/15 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-soil-accent-deep" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Plant Scans -->
            <div class="bg-soil-card border border-soil-border rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-soil-ink-dim">Total Plant Scans</p>
                        <p class="text-3xl font-bold text-soil-ink mt-2">{{ $stats['total_plant_scans'] ?? 0 }}</p>
                        <p class="text-sm text-soil-accent-soft mt-2">
                            <span class="font-medium">{{ $stats['recent_plant_scans'] ?? 0 }}</span> this month
                        </p>
                    </div>
                    <div class="w-12 h-12 bg-soil-gold/15 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-soil-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Users -->
            <div class="bg-soil-card border border-soil-border rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-soil-ink-dim">Total Users</p>
                        <p class="text-3xl font-bold text-soil-ink mt-2">{{ $stats['total_users'] ?? 0 }}</p>
                        <p class="text-sm text-soil-ink-dim mt-2">
                            <span class="font-medium text-soil-ink-soft">{{ $stats['total_admins'] ?? 0 }}</span> admins,
                            <span class="font-medium text-soil-ink-soft">{{ $stats['total_staff'] ?? 0 }}</span> staff
                        </p>
                    </div>
                    <div class="w-12 h-12 bg-soil-clay/15 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-soil-clay" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Recent Activity -->
            <div class="lg:col-span-2 bg-soil-card border border-soil-border rounded-xl">
                <div class="p-6 border-b border-soil-border">
                    <h3 class="text-lg font-semibold text-soil-ink">Recent Activity</h3>
                </div>
                <div class="p-6">
                    @if(isset($recent_activities) && count($recent_activities) > 0)
                        <div class="space-y-4">
                            @foreach($recent_activities as $activity)
                                <div class="flex items-start space-x-3 pb-4 border-b border-soil-border last:border-0 last:pb-0">
                                    <div class="w-8 h-8 bg-soil-bg-alt rounded-full flex items-center justify-center flex-shrink-0">
                                        <span
                                            class="text-sm font-semibold text-soil-ink-soft">{{ substr($activity->user->name ?? 'U', 0, 1) }}</span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm text-soil-ink">
                                            <span class="font-medium">{{ $activity->user->name ?? 'Unknown User' }}</span>
                                            <span class="text-soil-ink-soft">{{ $activity->activity }}</span>
                                        </p>
                                        <p class="text-xs text-soil-ink-dim mt-1">{{ $activity->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="w-12 h-12 text-soil-ink-dim mx-auto mb-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <p class="text-soil-ink-dim">No recent activity</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-soil-card border border-soil-border rounded-xl">
                <div class="p-6 border-b border-soil-border">
                    <h3 class="text-lg font-semibold text-soil-ink">Quick Actions</h3>
                </div>
                <div class="p-6 space-y-3">
                    <a href="{{ route('companies.create') }}"
                        class="block w-full bg-gradient-to-r from-soil-accent to-soil-accent-soft text-soil-bg px-4 py-3 rounded-lg font-medium hover:-translate-y-0.5 transition-all">
                        <div class="flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            <span>Create Company</span>
                        </div>
                    </a>

                    <a href="{{ route('soil-scans.index') }}"
                        class="block w-full bg-soil-bg-alt border border-soil-border text-soil-ink px-4 py-3 rounded-lg font-medium hover:border-soil-accent-soft hover:bg-white/5 transition-all">
                        <div class="flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            <span>View All Scans</span>
                        </div>
                    </a>

                    <a href="{{ route('users.index') }}"
                        class="block w-full bg-soil-bg-alt border border-soil-border text-soil-ink px-4 py-3 rounded-lg font-medium hover:border-soil-accent-soft hover:bg-white/5 transition-all">
                        <div class="flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span>Manage Users</span>
                        </div>
                    </a>

                    <a href="{{ route('logs.index') }}"
                        class="block w-full bg-soil-bg-alt border border-soil-border text-soil-ink px-4 py-3 rounded-lg font-medium hover:border-soil-accent-soft hover:bg-white/5 transition-all">
                        <div class="flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>View Activity Logs</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Scans -->
        <div class="bg-soil-card border border-soil-border rounded-xl">
            <div class="p-6 border-b border-soil-border">
                <h3 class="text-lg font-semibold text-soil-ink">Recent Scans</h3>
            </div>
            <div class="p-6">
                @include('partials.recent-scans', ['scans' => $recent_scans, 'showUser' => true])
            </div>
        </div>
    </div>
@endsection
