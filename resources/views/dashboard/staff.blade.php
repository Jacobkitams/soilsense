@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'My Dashboard')

@section('content')
    <div class="space-y-6">
        <!-- Welcome Section -->
        <div class="bg-gradient-to-r from-soil-green-600 to-soil-green-500 rounded-2xl p-8 text-white shadow-lg">
            <h2 class="text-3xl font-bold mb-2">Welcome, {{ auth()->user()->name }}!</h2>
            <p class="text-green-50 text-lg">{{ auth()->user()->company->name }}</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- My Scans -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">My Total Scans</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['my_scans'] ?? 0 }}</p>
                        <p class="text-sm text-gray-500 mt-2">All time</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Soil Scans -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Soil Scans</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['soil_scans'] ?? 0 }}</p>
                        <p class="text-sm text-green-600 mt-2">
                            <span class="font-medium">{{ $stats['recent_soil'] ?? 0 }}</span> this month
                        </p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Plant Scans -->
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Plant Scans</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['plant_scans'] ?? 0 }}</p>
                        <p class="text-sm text-green-600 mt-2">
                            <span class="font-medium">{{ $stats['recent_plant'] ?? 0 }}</span> this month
                        </p>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
            <h3 class="text-xl font-semibold text-gray-900 mb-6">Quick Actions</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="{{ route('scans.create') }}"
                    class="flex items-center space-x-4 p-6 bg-gradient-to-r from-soil-green-600 to-soil-green-500 text-white rounded-xl hover:from-soil-green-700 hover:to-soil-green-600 transition-all shadow-md hover:shadow-lg">
                    <div class="w-12 h-12 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-lg">Create New Scan</p>
                        <p class="text-sm text-green-50">Soil or Plant Analysis</p>
                    </div>
                </a>

                <a href="{{ route('scans.my-results') }}"
                    class="flex items-center space-x-4 p-6 bg-white border-2 border-gray-200 rounded-xl hover:border-soil-green-500 transition-all">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-lg text-gray-900">View My Results</p>
                        <p class="text-sm text-gray-600">All scan history</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- Recent Scans -->
        @if(isset($recent_scans) && count($recent_scans) > 0)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-900">Recent Scans</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($recent_scans as $scan)
                            <div class="flex items-center space-x-4 pb-4 border-b border-gray-100 last:border-0 last:pb-0">
                                <img src="{{ asset('storage/' . $scan->image_path) }}" alt="Scan"
                                    class="w-16 h-16 rounded-lg object-cover">
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900">{{ ucfirst($scan->scan_type) }} Scan</p>
                                    <p class="text-sm text-gray-500">{{ $scan->created_at->format('M d, Y h:i A') }}</p>
                                </div>
                                <a href="{{ route($scan->scan_type . '-scans.show', $scan) }}"
                                    class="text-soil-green-600 hover:text-soil-green-700 font-medium text-sm">
                                    View Details
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection