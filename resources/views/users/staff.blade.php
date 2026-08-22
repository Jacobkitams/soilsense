@extends('layouts.app')

@section('title', 'Staff Members')
@section('page-title', 'Staff Members')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-soil-ink">Staff Members</h2>
                <p class="text-soil-ink-soft mt-1">View all staff members across all companies</p>
            </div>
        </div>

        <!-- Staff List -->
        <div class="bg-soil-card border border-soil-border rounded-xl overflow-hidden">
            @if($users->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-soil-bg-alt border-b border-soil-border">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">
                                    Staff Member</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">
                                    Company</th>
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
                                                class="w-10 h-10 bg-white/5 rounded-full flex items-center justify-center text-soil-ink-soft font-semibold">
                                                {{ substr($user->name, 0, 1) }}
                                            </div>
                                            <div class="ml-3">
                                                <p class="font-medium text-soil-ink">{{ $user->name }}</p>
                                                <p class="text-sm text-soil-ink-dim">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-soil-ink">{{ $user->company->name ?? 'N/A' }}</span>
                                    </td>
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
                                        <a href="{{ route('users.show', $user) }}"
                                            class="text-soil-ink-soft hover:text-soil-ink font-medium text-sm">
                                            View
                                        </a>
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
                    <h3 class="text-lg font-medium text-soil-ink mb-2">No Staff Members Yet</h3>
                    <p class="text-soil-ink-soft">Staff members will appear here once they are created by system administrators.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
