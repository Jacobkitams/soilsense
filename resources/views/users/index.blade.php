@extends('layouts.app')

@section('title', 'User Management')
@section('page-title', 'User Management')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-soil-ink">All Users</h2>
                <p class="text-soil-ink-soft mt-1">Manage all users in the system</p>
            </div>
            <a href="{{ route('users.create') }}"
                class="px-4 py-2 bg-gradient-to-r from-soil-accent to-soil-accent-soft text-soil-bg rounded-lg font-medium hover:-translate-y-0.5 transition-all">
                + Create User
            </a>
        </div>

        <!-- Filter Tabs -->
        <div class="bg-soil-card border border-soil-border rounded-xl p-4">
            <div class="flex items-center space-x-4">
                <a href="{{ route('users.index') }}"
                    class="px-4 py-2 rounded-lg font-medium {{ !request('role') ? 'bg-soil-accent/15 text-soil-accent-soft' : 'text-soil-ink-soft hover:bg-white/5' }}">
                    All Users
                </a>
                <a href="{{ route('users.admins') }}"
                    class="px-4 py-2 rounded-lg font-medium text-soil-ink-soft hover:bg-white/5">
                    System Admins
                </a>
                <a href="{{ route('users.staff') }}"
                    class="px-4 py-2 rounded-lg font-medium text-soil-ink-soft hover:bg-white/5">
                    Staff
                </a>
            </div>
        </div>

        <!-- Users List -->
        <div class="bg-soil-card border border-soil-border rounded-xl overflow-hidden">
            @if($users->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-soil-bg-alt border-b border-soil-border">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">
                                    User</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">
                                    Role</th>
                                @if(isset($companies))
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">
                                        Company</th>
                                @endif
                                <th class="px-6 py-3 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">
                                    Contact</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">
                                    Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">
                                    Joined</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-soil-border">
                            @foreach($users as $user)
                                <tr class="hover:bg-white/5">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div
                                                class="w-10 h-10 bg-gradient-to-br from-soil-accent to-soil-accent-deep rounded-full flex items-center justify-center text-soil-bg font-semibold">
                                                {{ substr($user->name, 0, 1) }}
                                            </div>
                                            <div class="ml-3">
                                                <p class="font-medium text-soil-ink">{{ $user->name }}</p>
                                                <p class="text-sm text-soil-ink-dim">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-block px-3 py-1 text-xs font-medium rounded-full
                                                    {{ $user->role === 'super_admin' ? 'bg-soil-gold/15 text-soil-gold' : '' }}
                                                    {{ $user->role === 'admin' ? 'bg-soil-accent/15 text-soil-accent-soft' : '' }}
                                                    {{ $user->role === 'staff' ? 'bg-white/5 text-soil-ink-soft' : '' }}">
                                            {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                                        </span>
                                    </td>
                                    @if(isset($companies))
                                        <td class="px-6 py-4">
                                            <span class="text-soil-ink">{{ $user->company->name ?? 'N/A' }}</span>
                                        </td>
                                    @endif
                                    <td class="px-6 py-4">
                                        <p class="text-soil-ink">{{ $user->phone ?? 'Not provided' }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-block px-3 py-1 text-xs font-medium rounded-full {{ $user->status === 'active' ? 'bg-soil-accent/15 text-soil-accent-soft' : 'bg-soil-clay/15 text-soil-clay' }}">
                                            {{ ucfirst($user->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-soil-ink-soft">
                                        {{ $user->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end space-x-2">
                                            <a href="{{ route('users.show', $user) }}"
                                                class="text-soil-ink-soft hover:text-soil-ink font-medium text-sm">
                                                View
                                            </a>
                                            <a href="{{ route('users.edit', $user) }}"
                                                class="text-soil-accent-soft hover:text-soil-accent font-medium text-sm">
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
                <div class="px-6 py-4 border-t border-soil-border">
                    {{ $users->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-12">
                    <svg class="w-16 h-16 text-soil-ink-dim mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <h3 class="text-lg font-medium text-soil-ink mb-2">No Users Found</h3>
                    <p class="text-soil-ink-soft mb-4">Get started by creating your first user.</p>
                    <a href="{{ route('users.create') }}"
                        class="inline-block px-4 py-2 bg-soil-accent text-soil-bg rounded-lg hover:bg-soil-accent-soft transition-colors">
                        Create User
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
