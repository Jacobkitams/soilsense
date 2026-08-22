@extends('layouts.app')

@section('title', 'System Settings')
@section('page-title', 'System Settings')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <!-- System Information -->
        <div class="bg-soil-card border border-soil-border rounded-xl p-8">
            <h3 class="text-lg font-semibold text-soil-ink mb-6">System Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-4 bg-soil-bg-alt rounded-lg">
                    <p class="text-sm font-medium text-soil-ink-dim mb-1">Application Name</p>
                    <p class="text-lg font-semibold text-soil-ink">SoilSense</p>
                </div>
                <div class="p-4 bg-soil-bg-alt rounded-lg">
                    <p class="text-sm font-medium text-soil-ink-dim mb-1">Version</p>
                    <p class="text-lg font-semibold text-soil-ink">1.0.0</p>
                </div>
                <div class="p-4 bg-soil-bg-alt rounded-lg">
                    <p class="text-sm font-medium text-soil-ink-dim mb-1">Laravel Version</p>
                    <p class="text-lg font-semibold text-soil-ink">{{ app()->version() }}</p>
                </div>
                <div class="p-4 bg-soil-bg-alt rounded-lg">
                    <p class="text-sm font-medium text-soil-ink-dim mb-1">PHP Version</p>
                    <p class="text-lg font-semibold text-soil-ink">{{ PHP_VERSION }}</p>
                </div>
            </div>
        </div>

        <!-- System Statistics -->
        <div class="bg-soil-card border border-soil-border rounded-xl p-8">
            <h3 class="text-lg font-semibold text-soil-ink mb-6">System Statistics</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center p-6 bg-soil-accent/10 rounded-lg">
                    <p class="text-3xl font-bold text-soil-accent-soft">{{ \App\Models\Company::count() }}</p>
                    <p class="text-sm font-medium text-soil-ink-soft mt-2">Total Companies</p>
                </div>
                <div class="text-center p-6 bg-soil-accent-deep/10 rounded-lg">
                    <p class="text-3xl font-bold text-soil-accent-deep">{{ \App\Models\User::count() }}</p>
                    <p class="text-sm font-medium text-soil-ink-soft mt-2">Total Users</p>
                </div>
                <div class="text-center p-6 bg-soil-gold/10 rounded-lg">
                    <p class="text-3xl font-bold text-soil-gold">
                        {{ \App\Models\SoilScan::count() + \App\Models\PlantScan::count() }}</p>
                    <p class="text-sm font-medium text-soil-ink-soft mt-2">Total Scans</p>
                </div>
            </div>
        </div>

        <!-- Cache Management -->
        <div class="bg-soil-card border border-soil-border rounded-xl p-8">
            <h3 class="text-lg font-semibold text-soil-ink mb-6">Cache Management</h3>
            <p class="text-soil-ink-soft mb-4">Clear application cache to improve performance or resolve issues.</p>
            <div class="flex items-center space-x-4">
                <button onclick="alert('Cache clearing functionality would be implemented here')"
                    class="px-4 py-2 bg-soil-accent text-soil-bg rounded-lg hover:bg-soil-accent-soft transition-colors">
                    Clear Application Cache
                </button>
                <button onclick="alert('Route cache clearing functionality would be implemented here')"
                    class="px-4 py-2 bg-soil-bg-alt border border-soil-border text-soil-ink-soft rounded-lg hover:bg-white/5 transition-colors">
                    Clear Route Cache
                </button>
            </div>
        </div>

        <!-- Application Settings -->
        <div class="bg-soil-card border border-soil-border rounded-xl p-8">
            <h3 class="text-lg font-semibold text-soil-ink mb-6">Application Settings</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between py-3 border-b border-soil-border">
                    <div>
                        <p class="text-sm font-medium text-soil-ink-soft">Maintenance Mode</p>
                        <p class="text-xs text-soil-ink-dim mt-1">Put the application in maintenance mode</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer" disabled>
                        <div
                            class="w-11 h-6 bg-soil-bg-alt border border-soil-border peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-soil-accent/30 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-soil-accent">
                        </div>
                    </label>
                </div>
                <div class="flex items-center justify-between py-3 border-b border-soil-border">
                    <div>
                        <p class="text-sm font-medium text-soil-ink-soft">Debug Mode</p>
                        <p class="text-xs text-soil-ink-dim mt-1">Show detailed error messages</p>
                    </div>
                    <span
                        class="px-3 py-1 text-xs font-medium rounded-full {{ config('app.debug') ? 'bg-soil-gold/15 text-soil-gold' : 'bg-soil-accent/15 text-soil-accent-soft' }}">
                        {{ config('app.debug') ? 'Enabled' : 'Disabled' }}
                    </span>
                </div>
                <div class="flex items-center justify-between py-3">
                    <div>
                        <p class="text-sm font-medium text-soil-ink-soft">Environment</p>
                        <p class="text-xs text-soil-ink-dim mt-1">Current application environment</p>
                    </div>
                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-soil-accent/15 text-soil-accent-soft">
                        {{ config('app.env') }}
                    </span>
                </div>
            </div>
        </div>
    </div>
@endsection
