@extends('layouts.app')

@section('title', 'User Details')
@section('page-title', $user->name)

@section('content')
    <div class="space-y-6">
        <!-- User Header -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
            <div class="flex items-start justify-between">
                <div class="flex items-center space-x-4">
                    @if($user->profile_picture)
                        <img src="{{ asset('storage/' . $user->profile_picture) }}" alt="{{ $user->name }}"
                            class="w-20 h-20 rounded-full object-cover">
                    @else
                        <div
                            class="w-20 h-20 bg-gradient-to-br from-soil-green-500 to-soil-green-600 rounded-full flex items-center justify-center">
                            <span class="text-3xl font-bold text-white">{{ substr($user->name, 0, 1) }}</span>
                        </div>
                    @endif
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h2>
                        <p class="text-gray-600 mt-1">{{ $user->email }}</p>
                        <div class="flex items-center space-x-2 mt-2">
                            <span class="inline-block px-3 py-1 text-sm font-medium rounded-full bg-blue-100 text-blue-800">
                                {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                            </span>
                            <span
                                class="inline-block px-3 py-1 text-sm font-medium rounded-full {{ $user->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($user->status) }}
                            </span>
                        </div>
                    </div>
                </div>
                @if(auth()->user()->role === 'super_admin' || (auth()->user()->role === 'admin' && $user->company_id === auth()->user()->company_id))
                    <a href="{{ route('users.edit', $user) }}"
                        class="px-4 py-2 bg-soil-green-600 text-white rounded-lg hover:bg-soil-green-700">
                        Edit User
                    </a>
                @endif
            </div>
        </div>

        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Soil Scans</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['soil_scans'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Plant Scans</p>
                        <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['plant_scans'] }}</p>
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

        <!-- User Information -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">User Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Company</label>
                    <p class="text-gray-900">{{ $user->company->name ?? 'Not assigned' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Phone</label>
                    <p class="text-gray-900">{{ $user->phone ?? 'Not provided' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Role</label>
                    <p class="text-gray-900">{{ ucfirst(str_replace('_', ' ', $user->role)) }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Status</label>
                    <p class="text-gray-900">{{ ucfirst($user->status) }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Joined</label>
                    <p class="text-gray-900">{{ $user->created_at->format('M d, Y') }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Last Updated</label>
                    <p class="text-gray-900">{{ $user->updated_at->format('M d, Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        @if(isset($stats['recent_activity']) && count($stats['recent_activity']) > 0)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-6">Recent Activity</h3>
                <div class="space-y-4">
                    @foreach($stats['recent_activity'] as $activity)
                        <div class="flex items-start space-x-3 pb-4 border-b border-gray-100 last:border-0 last:pb-0">
                            <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm text-gray-900">{{ $activity->description }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ $activity->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Actions -->
        <div class="flex items-center justify-between">
            <a href="{{ url()->previous() }}"
                class="px-4 py-2 border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                Back
            </a>
            @if(auth()->user()->role === 'super_admin' || (auth()->user()->role === 'admin' && $user->company_id === auth()->user()->company_id))
                <form action="{{ route('users.destroy', $user) }}" method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this user?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        Delete User
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection