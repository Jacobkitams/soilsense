@extends('layouts.app')

@section('title', 'User Management')
@section('page-title', 'User Management')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">All Users</h2>
                <p class="text-gray-600 mt-1">Manage all users in the system</p>
            </div>
            <a href="{{ route('users.create') }}"
                class="px-4 py-2 bg-gradient-to-r from-soil-green-600 to-soil-green-500 text-white rounded-lg hover:from-soil-green-700 hover:to-soil-green-600 shadow-md">
                + Create User
            </a>
        </div>

        <!-- Filter Tabs -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="flex items-center space-x-4">
                <a href="{{ route('users.index') }}"
                    class="px-4 py-2 rounded-lg font-medium {{ !request('role') ? 'bg-soil-green-100 text-soil-green-700' : 'text-gray-600 hover:bg-gray-100' }}">
                    All Users
                </a>
                <a href="{{ route('users.admins') }}"
                    class="px-4 py-2 rounded-lg font-medium text-gray-600 hover:bg-gray-100">
                    System Admins
                </a>
                <a href="{{ route('users.staff') }}"
                    class="px-4 py-2 rounded-lg font-medium text-gray-600 hover:bg-gray-100">
                    Staff
                </a>
            </div>
        </div>

        <!-- Users List -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            @if($users->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    User</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Role</th>
                                @if(isset($companies))
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Company</th>
                                @endif
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Contact</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Joined</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($users as $user)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div
                                                class="w-10 h-10 bg-gradient-to-br from-soil-green-500 to-soil-green-600 rounded-full flex items-center justify-center text-white font-semibold">
                                                {{ substr($user->name, 0, 1) }}
                                            </div>
                                            <div class="ml-3">
                                                <p class="font-medium text-gray-900">{{ $user->name }}</p>
                                                <p class="text-sm text-gray-500">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-block px-3 py-1 text-xs font-medium rounded-full 
                                                    {{ $user->role === 'super_admin' ? 'bg-red-100 text-red-800' : '' }}
                                                    {{ $user->role === 'admin' ? 'bg-blue-100 text-blue-800' : '' }}
                                                    {{ $user->role === 'staff' ? 'bg-purple-100 text-purple-800' : '' }}">
                                            {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                                        </span>
                                    </td>
                                    @if(isset($companies))
                                        <td class="px-6 py-4">
                                            <span class="text-gray-900">{{ $user->company->name ?? 'N/A' }}</span>
                                        </td>
                                    @endif
                                    <td class="px-6 py-4">
                                        <p class="text-gray-900">{{ $user->phone ?? 'Not provided' }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-block px-3 py-1 text-xs font-medium rounded-full {{ $user->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ ucfirst($user->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $user->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end space-x-2">
                                            <a href="{{ route('users.show', $user) }}"
                                                class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                                                View
                                            </a>
                                            <a href="{{ route('users.edit', $user) }}"
                                                class="text-soil-green-600 hover:text-soil-green-800 font-medium text-sm">
                                                Edit
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $users->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-12">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No Users Found</h3>
                    <p class="text-gray-600 mb-4">Get started by creating your first user.</p>
                    <a href="{{ route('users.create') }}"
                        class="inline-block px-4 py-2 bg-soil-green-600 text-white rounded-lg hover:bg-soil-green-700">
                        Create User
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection