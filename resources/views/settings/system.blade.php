@extends('layouts.app')

@section('title', 'System Settings')
@section('page-title', 'System Settings')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <!-- System Information -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">System Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm font-medium text-gray-600 mb-1">Application Name</p>
                    <p class="text-lg font-semibold text-gray-900">SoilSense</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm font-medium text-gray-600 mb-1">Version</p>
                    <p class="text-lg font-semibold text-gray-900">1.0.0</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm font-medium text-gray-600 mb-1">Laravel Version</p>
                    <p class="text-lg font-semibold text-gray-900">{{ app()->version() }}</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm font-medium text-gray-600 mb-1">PHP Version</p>
                    <p class="text-lg font-semibold text-gray-900">{{ PHP_VERSION }}</p>
                </div>
            </div>
        </div>

        <!-- System Statistics -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">System Statistics</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center p-6 bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg">
                    <p class="text-3xl font-bold text-blue-600">{{ \App\Models\Company::count() }}</p>
                    <p class="text-sm font-medium text-blue-800 mt-2">Total Companies</p>
                </div>
                <div class="text-center p-6 bg-gradient-to-br from-green-50 to-green-100 rounded-lg">
                    <p class="text-3xl font-bold text-green-600">{{ \App\Models\User::count() }}</p>
                    <p class="text-sm font-medium text-green-800 mt-2">Total Users</p>
                </div>
                <div class="text-center p-6 bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg">
                    <p class="text-3xl font-bold text-purple-600">
                        {{ \App\Models\SoilScan::count() + \App\Models\PlantScan::count() }}</p>
                    <p class="text-sm font-medium text-purple-800 mt-2">Total Scans</p>
                </div>
            </div>
        </div>

        <!-- Cache Management -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Cache Management</h3>
            <p class="text-gray-600 mb-4">Clear application cache to improve performance or resolve issues.</p>
            <div class="flex items-center space-x-4">
                <button onclick="alert('Cache clearing functionality would be implemented here')"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Clear Application Cache
                </button>
                <button onclick="alert('Route cache clearing functionality would be implemented here')"
                    class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                    Clear Route Cache
                </button>
            </div>
        </div>

        <!-- Application Settings -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Application Settings</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                    <div>
                        <p class="text-sm font-medium text-gray-700">Maintenance Mode</p>
                        <p class="text-xs text-gray-500 mt-1">Put the application in maintenance mode</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer" disabled>
                        <div
                            class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-soil-green-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-soil-green-600">
                        </div>
                    </label>
                </div>
                <div class="flex items-center justify-between py-3 border-b border-gray-100">
                    <div>
                        <p class="text-sm font-medium text-gray-700">Debug Mode</p>
                        <p class="text-xs text-gray-500 mt-1">Show detailed error messages</p>
                    </div>
                    <span
                        class="px-3 py-1 text-xs font-medium rounded-full {{ config('app.debug') ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">
                        {{ config('app.debug') ? 'Enabled' : 'Disabled' }}
                    </span>
                </div>
                <div class="flex items-center justify-between py-3">
                    <div>
                        <p class="text-sm font-medium text-gray-700">Environment</p>
                        <p class="text-xs text-gray-500 mt-1">Current application environment</p>
                    </div>
                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800">
                        {{ config('app.env') }}
                    </span>
                </div>
            </div>
        </div>
    </div>
@endsection