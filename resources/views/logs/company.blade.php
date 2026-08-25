@extends('layouts.app')

@section('title', 'Company Activity Logs')
@section('page-title', 'Company Activity Logs')

@section('breadcrumb')
    <li><a href="{{ route('dashboard') }}" class="hover:text-soil-ink">Dashboard</a></li>
    <li><span class="mx-2">/</span></li>
    <li class="text-soil-ink">Company Activity Logs</li>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-soil-ink">Company Activity Logs</h2>
            <p class="text-soil-ink-soft mt-1">Audit trail of activity within your company</p>
        </div>
    </div>

    <!-- Logs Table -->
    @if($logs->count() > 0)
        <div class="bg-soil-card border border-soil-border rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-soil-bg-alt border-b border-soil-border">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">User</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">Role</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">Action</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">Timestamp</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">IP Address</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-soil-border">
                        @foreach($logs as $log)
                            <tr class="hover:bg-white/5 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-soil-bg-alt rounded-full flex items-center justify-center mr-3">
                                            <span class="text-sm font-semibold text-soil-ink-soft">{{ substr($log->user->name ?? 'U', 0, 1) }}</span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-soil-ink">{{ $log->user->name ?? 'Unknown User' }}</p>
                                            <p class="text-xs text-soil-ink-dim">{{ $log->user->email ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($log->user)
                                        @if($log->user->role === 'super_admin')
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-soil-gold/15 text-soil-gold">
                                                Super Admin
                                            </span>
                                        @elseif($log->user->role === 'admin')
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-soil-accent/15 text-soil-accent-soft">
                                                System Admin
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-white/5 text-soil-ink-soft">
                                                Staff
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-soil-ink-dim text-sm">N/A</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-sm text-soil-ink">{{ $log->description }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-soil-ink">{{ $log->created_at->format('M d, Y') }}</div>
                                    <div class="text-xs text-soil-ink-dim">{{ $log->created_at->format('h:i:s A') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-soil-ink-soft font-mono">{{ $log->ip_address ?? 'N/A' }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $logs->links() }}
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-soil-card border border-soil-border rounded-xl p-12 text-center">
            <svg class="w-16 h-16 text-soil-ink-dim mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <h3 class="text-lg font-semibold text-soil-ink mb-2">No activity logs yet</h3>
            <p class="text-soil-ink-soft">Company activity will be logged here</p>
        </div>
    @endif
</div>
@endsection
