@extends('layouts.app')

@section('title', 'Soil Scans')
@section('page-title', 'Soil Scans')

@section('breadcrumb')
    <li><a href="{{ route('dashboard') }}" class="hover:text-soil-ink">Dashboard</a></li>
    <li><span class="mx-2">/</span></li>
    <li class="text-soil-ink">Soil Scans</li>
@endsection

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-soil-ink">All Soil Scans</h2>
                <p class="text-soil-ink-soft mt-1">View and audit all soil scans across all companies</p>
            </div>
        </div>

        <!-- Scans Table -->
        @if($scans->count() > 0)
            <div class="bg-soil-card border border-soil-border rounded-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-soil-bg-alt border-b border-soil-border">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">
                                    Image</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">
                                    Location</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">
                                    Health Score</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">NPK
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">
                                    Company</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">
                                    Date</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-soil-border">
                            @foreach($scans as $scan)
                                <tr class="hover:bg-white/5 transition-colors">
                                    <td class="px-6 py-4">
                                        <img src="{{ asset('storage/' . $scan->image_path) }}" alt="Soil scan"
                                            class="w-16 h-16 rounded-lg object-cover">
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($scan->latitude && $scan->longitude)
                                            <div class="text-sm">
                                                <p class="text-soil-ink font-medium">{{ number_format($scan->latitude, 6) }}°</p>
                                                <p class="text-soil-ink-dim">{{ number_format($scan->longitude, 6) }}°</p>
                                                @if($scan->location_verified)
                                                    <span
                                                        class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-soil-accent/15 text-soil-accent-soft mt-1">
                                                        Verified
                                                    </span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-soil-ink-dim text-sm">No GPS data</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($scan->health_score)
                                            <div class="flex items-center">
                                                <div class="w-16 bg-soil-bg-alt rounded-full h-2 mr-2">
                                                    <div class="bg-soil-accent h-2 rounded-full"
                                                        style="width: {{ $scan->health_score }}%"></div>
                                                </div>
                                                <span class="text-sm font-semibold text-soil-ink">{{ $scan->health_score }}%</span>
                                            </div>
                                        @else
                                            <span class="text-soil-ink-dim text-sm">N/A</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-xs space-y-1">
                                            <div><span class="font-medium text-soil-ink-soft">N:</span> <span
                                                    class="text-soil-ink">{{ $scan->nitrogen_estimate ?? 'N/A' }}</span></div>
                                            <div><span class="font-medium text-soil-ink-soft">P:</span> <span
                                                    class="text-soil-ink">{{ $scan->phosphorus_estimate ?? 'N/A' }}</span></div>
                                            <div><span class="font-medium text-soil-ink-soft">K:</span> <span
                                                    class="text-soil-ink">{{ $scan->potassium_estimate ?? 'N/A' }}</span></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm">
                                            <p class="font-medium text-soil-ink">{{ $scan->company->name ?? 'N/A' }}</p>
                                            <p class="text-soil-ink-dim">{{ $scan->user->name ?? 'Unknown' }}</p>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm text-soil-ink">{{ $scan->created_at->format('M d, Y') }}</div>
                                        <div class="text-xs text-soil-ink-dim">{{ $scan->created_at->format('h:i A') }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center space-x-3">
                                            <a href="{{ route('soil-scans.show', $scan) }}"
                                                class="text-soil-accent-soft hover:text-soil-accent font-medium text-sm">
                                                View Details
                                            </a>
                                            @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
                                                <form action="{{ route('soil-scans.destroy', $scan) }}" method="POST" class="inline"
                                                    onsubmit="return confirm('Are you sure you want to delete this soil scan? This cannot be undone.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-500 hover:text-red-400 font-medium text-sm">
                                                        Delete
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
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
            <div class="bg-soil-card border border-soil-border rounded-xl p-12 text-center">
                <svg class="w-16 h-16 text-soil-ink-dim mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <h3 class="text-lg font-semibold text-soil-ink mb-2">No soil scans yet</h3>
                <p class="text-soil-ink-soft">Soil scans will appear here once staff members start scanning</p>
            </div>
        @endif
    </div>
@endsection
