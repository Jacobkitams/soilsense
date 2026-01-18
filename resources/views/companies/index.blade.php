@extends('layouts.app')

@section('title', 'Companies')
@section('page-title', 'Companies')

@section('breadcrumb')
    <li><a href="{{ route('dashboard') }}" class="hover:text-gray-700">Dashboard</a></li>
    <li><span class="mx-2">/</span></li>
    <li class="text-gray-900">Companies</li>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Header with Create Button -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">All Companies</h2>
            <p class="text-gray-600 mt-1">Manage all companies in the system</p>
        </div>
        <a href="{{ route('companies.create') }}" class="bg-gradient-to-r from-soil-green-600 to-soil-green-500 text-white px-6 py-3 rounded-lg font-medium hover:from-soil-green-700 hover:to-soil-green-600 transition-all shadow-md hover:shadow-lg flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            <span>Create Company</span>
        </a>
    </div>
    
    <!-- Companies Grid -->
    @if($companies->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($companies as $company)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-all">
                    <div class="p-6">
                        <!-- Company Header -->
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center space-x-3">
                                @if($company->logo)
                                    <img src="{{ asset('storage/' . $company->logo) }}" alt="{{ $company->name }}" class="w-12 h-12 rounded-lg object-cover">
                                @else
                                    <div class="w-12 h-12 bg-gradient-to-br from-soil-green-500 to-soil-green-600 rounded-lg flex items-center justify-center text-white font-bold text-xl">
                                        {{ strtoupper(substr($company->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $company->name }}</h3>
                                    @if($company->status === 'active')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Suspended
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Company Stats -->
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div class="bg-gray-50 rounded-lg p-3">
                                <p class="text-xs text-gray-600">Users</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $company->users_count ?? 0 }}</p>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-3">
                                <p class="text-xs text-gray-600">Scans</p>
                                <p class="text-lg font-semibold text-gray-900">{{ ($company->soil_scans_count ?? 0) + ($company->plant_scans_count ?? 0) }}</p>
                            </div>
                        </div>
                        
                        <!-- Company Info -->
                        @if($company->email || $company->phone)
                            <div class="space-y-2 mb-4 text-sm">
                                @if($company->email)
                                    <div class="flex items-center text-gray-600">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                        {{ $company->email }}
                                    </div>
                                @endif
                                @if($company->phone)
                                    <div class="flex items-center text-gray-600">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                        {{ $company->phone }}
                                    </div>
                                @endif
                            </div>
                        @endif
                        
                        <!-- Actions -->
                        <div class="flex items-center space-x-2 pt-4 border-t border-gray-100">
                            <a href="{{ route('companies.show', $company) }}" class="flex-1 text-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors text-sm font-medium">
                                View
                            </a>
                            <a href="{{ route('companies.edit', $company) }}" class="flex-1 text-center px-4 py-2 bg-soil-green-100 text-soil-green-700 rounded-lg hover:bg-soil-green-200 transition-colors text-sm font-medium">
                                Edit
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="mt-6">
            {{ $companies->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">No companies yet</h3>
            <p class="text-gray-600 mb-6">Get started by creating your first company</p>
            <a href="{{ route('companies.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-soil-green-600 to-soil-green-500 text-white rounded-lg font-medium hover:from-soil-green-700 hover:to-soil-green-600 transition-all shadow-md">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
                Create First Company
            </a>
        </div>
    @endif
</div>
@endsection
