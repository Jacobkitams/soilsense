@extends('layouts.app')

@section('title', 'Soil Scans')
@section('page-title', 'Soil Scans')

@section('breadcrumb')
    <li><a href="{{ route('dashboard') }}" class="hover:text-gray-700">Dashboard</a></li>
    <li><span class="mx-2">/</span></li>
    <li class="text-gray-900">Soil Scans</li>
@endsection

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">All Soil Scans</h2>
                <p class="text-gray-600 mt-1">View and audit all soil scans across all companies</p>
            </div>
        </div>

        <!-- Scans Table -->
        @if($scans->count() > 0)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Image</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Location</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Health Score</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">NPK
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Company</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Date</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($scans as $scan)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <img src="{{ asset('storage/' . $scan->image_path) }}" alt="Soil scan"
                                            class="w-16 h-16 rounded-lg object-cover">
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($scan->latitude && $scan->longitude)
                                            <div class="text-sm">
                                                <p class="text-gray-900 font-medium">{{ number_format($scan->latitude, 6) }}°</p>
                                                <p class="text-gray-500">{{ number_format($scan->longitude, 6) }}°</p>
                                                @if($scan->location_verified)
                                                    <span
                                                        class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800 mt-1">
                                                        Verified
                                                    </span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-gray-400 text-sm">No GPS data</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($scan->health_score)
                                            <div class="flex items-center">
                                                <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                                    <div class="bg-soil-green-500 h-2 rounded-full"
                                                        style="width: {{ $scan->health_score }}%"></div>
                                                </div>
                                                <span class="text-sm font-semibold text-gray-900">{{ $scan->health_score }}%</span>
                                            </div>
                                        @else
                                            <span class="text-gray-400 text-sm">N/A</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-xs space-y-1">
                                            <div><span class="font-medium text-gray-700">N:</span> <span
                                                    class="text-gray-900">{{ $scan->nitrogen_estimate ?? 'N/A' }}</span></div>
                                            <div><span class="font-medium text-gray-700">P:</span> <span
                                                    class="text-gray-900">{{ $scan->phosphorus_estimate ?? 'N/A' }}</span></div>
                                            <div><span class="font-medium text-gray-700">K:</span> <span
                                                    class="text-gray-900">{{ $scan->potassium_estimate ?? 'N/A' }}</span></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm">
                                            <p class="font-medium text-gray-900">{{ $scan->company->name ?? 'N/A' }}</p>
                                            <p class="text-gray-500">{{ $scan->user->name ?? 'Unknown' }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-gray-900">{{ $scan->created_at->format('M d, Y') }}</div>
                                        <div class="text-xs text-gray-500">{{ $scan->created_at->format('h:i A') }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('soil-scans.show', $scan) }}"
                                            class="text-soil-green-600 hover:text-soil-green-700 font-medium text-sm">
                                            View Details
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $scans->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">No soil scans yet</h3>
                <p class="text-gray-600">Soil scans will appear here once staff members start scanning</p>
            </div>
        @endif
    </div>
@endsection