@extends('layouts.app')

@section('title', 'Staff Management')
@section('page-title', 'Staff Management')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-soil-ink">Staff Members</h2>
                <p class="text-soil-ink-soft mt-1">Manage staff members in your company</p>
            </div>
            <a href="{{ route('staff.create') }}"
                class="px-4 py-2 bg-gradient-to-r from-soil-accent to-soil-accent-soft text-soil-bg rounded-lg font-medium hover:-translate-y-0.5 transition-all">
                + Create Staff Member
            </a>
        </div>

        <!-- Staff List -->
        <div class="bg-soil-card border border-soil-border rounded-xl overflow-hidden">
            @if($staff->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-soil-bg-alt border-b border-soil-border">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">
                                    Staff Member</th>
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
                            @foreach($staff as $member)
                                <tr class="hover:bg-white/5">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div
                                                class="w-10 h-10 bg-gradient-to-br from-soil-accent to-soil-accent-deep rounded-full flex items-center justify-center text-soil-bg font-semibold">
                                                {{ substr($member->name, 0, 1) }}
                                            </div>
                                            <div class="ml-3">
                                                <p class="font-medium text-soil-ink">{{ $member->name }}</p>
                                                <p class="text-sm text-soil-ink-dim">{{ $member->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="text-soil-ink">{{ $member->phone ?? 'Not provided' }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-block px-3 py-1 text-xs font-medium rounded-full {{ $member->status === 'active' ? 'bg-soil-accent/15 text-soil-accent-soft' : 'bg-soil-clay/15 text-soil-clay' }}">
                                            {{ ucfirst($member->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-soil-ink-soft">
                                        {{ $member->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end space-x-2">
                                            <a href="{{ route('staff.edit', $member) }}"
                                                class="text-soil-accent-soft hover:text-soil-accent font-medium text-sm">
                                                Edit
                                            </a>
                                            <form action="{{ route('staff.destroy', $member) }}" method="POST" class="inline"
                                                onsubmit="return confirm('Are you sure you want to delete this staff member?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-400 font-medium text-sm">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-soil-border">
                    {{ $staff->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-12">
                    <svg class="w-16 h-16 text-soil-ink-dim mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <h3 class="text-lg font-medium text-soil-ink mb-2">No Staff Members Yet</h3>
                    <p class="text-soil-ink-soft mb-4">Get started by creating your first staff member.</p>
                    <a href="{{ route('staff.create') }}"
                        class="inline-block px-4 py-2 bg-soil-accent text-soil-bg rounded-lg hover:bg-soil-accent-soft transition-colors">
                        Create Staff Member
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
