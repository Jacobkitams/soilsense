@extends('layouts.app')

@section('title', 'Plant Scans')
@section('page-title', 'Plant Scans')

@section('breadcrumb')
    <li><a href="{{ route('dashboard') }}" class="hover:text-gray-700">Dashboard</a></li>
    <li><span class="mx-2">/</span></li>
    <li class="text-gray-900">Plant Scans</li>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">All Plant Scans</h2>
            <p class="text-gray-600 mt-1">View and audit all plant health scans across all companies</p>
        </div>
    </div>
    
    <!-- Scans Grid -->
    @if($scans->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($scans as $scan)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-all overflow-hidden">
                    <!-- Image -->
                    <div class="aspect-w-16 aspect-h-12 bg-gray-100">
                        <img src="{{ asset('storage/' . $scan->image_path) }}" alt="Plant scan" class="w-full h-48 object-cover">
                    </div>
                    
                    <!-- Content -->
                    <div class="p-6">
                        <!-- Plant Type & Date -->
                        <div class="flex items-center justify-between mb-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                {{ $scan->plant_type }}
                            </span>
                            <span class="text-sm text-gray-500">{{ $scan->created_at->format('M d, Y') }}</span>
                        </div>
                        
                        <!-- Detected Issue -->
                        <div class="mb-4">
                            <h3 class="font-semibold text-gray-900 mb-2">{{ $scan->detected_issue ?? 'No issues detected' }}</h3>
                            @if($scan->severity_level)
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                    @if($scan->severity_level === 'high') bg-red-100 text-red-800
                                    @elseif($scan->severity_level === 'medium') bg-yellow-100 text-yellow-800
                                    @else bg-blue-100 text-blue-800
                                    @endif">
                                    {{ ucfirst($scan->severity_level) }} Severity
                                </span>
                            @endif
                        </div>
                        
                        <!-- Confidence -->
                        @if($scan->confidence_percentage)
                            <div class="mb-4">
                                <div class="flex items-center justify-between text-sm mb-1">
                                    <span class="text-gray-600">Confidence</span>
                                    <span class="font-semibold text-gray-900">{{ $scan->confidence_percentage }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-soil-green-500 h-2 rounded-full" style="width: {{ $scan->confidence_percentage }}%"></div>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Company Info -->
                        <div class="text-sm text-gray-600 mb-4 pb-4 border-b border-gray-100">
                            <p><span class="font-medium">Company:</span> {{ $scan->company->name ?? 'N/A' }}</p>
                            <p><span class="font-medium">Scanned by:</span> {{ $scan->user->name ?? 'Unknown' }}</p>
                        </div>
                        
                        <!-- View Details Button -->
                        <a href="{{ route('plant-scans.show', $scan) }}" class="block w-full text-center px-4 py-2 bg-soil-green-100 text-soil-green-700 rounded-lg hover:bg-soil-green-200 transition-colors font-medium">
                            View Full Report
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="mt-6">
            {{ $scans->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">No plant scans yet</h3>
            <p class="text-gray-600">Plant health scans will appear here once staff members start scanning</p>
        </div>
    @endif
</div>
@endsection
