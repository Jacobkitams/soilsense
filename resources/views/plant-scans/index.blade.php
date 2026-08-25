@extends('layouts.app')

@section('title', 'Plant Scans')
@section('page-title', 'Plant Scans')

@section('breadcrumb')
    <li><a href="{{ route('dashboard') }}" class="hover:text-soil-ink">Dashboard</a></li>
    <li><span class="mx-2">/</span></li>
    <li class="text-soil-ink">Plant Scans</li>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-soil-ink">All Plant Scans</h2>
            <p class="text-soil-ink-soft mt-1">View and audit all plant health scans across all companies</p>
        </div>
    </div>

    <!-- Scans Grid -->
    @if($scans->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($scans as $scan)
                <div class="bg-soil-card border border-soil-border rounded-xl hover:border-soil-accent-soft/50 transition-all overflow-hidden">
                    <!-- Image -->
                    <div class="bg-soil-bg-alt">
                        <img src="{{ asset('storage/' . $scan->image_path) }}" alt="Plant scan" class="w-full h-48 object-cover">
                    </div>

                    <!-- Content -->
                    <div class="p-6">
                        <!-- Plant Type & Date -->
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2">
                                @if($scan->plant_type ?? $scan->identified_plant)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-soil-accent/15 text-soil-accent-soft">
                                        {{ $scan->plant_type ?? $scan->identified_plant }}
                                    </span>
                                @endif
                                @if($scan->plant_type && $scan->identified_plant && strtolower($scan->plant_type) !== strtolower($scan->identified_plant))
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-soil-gold/15 text-soil-gold" title="AI identified this as {{ $scan->identified_plant }} instead">
                                        Mismatch
                                    </span>
                                @endif
                                @if($scan->source === 'heuristic_fallback')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-soil-gold/15 text-soil-gold" title="AI vision was unavailable for this scan">
                                        Fallback
                                    </span>
                                @endif
                            </div>
                            <span class="text-sm text-soil-ink-dim">{{ $scan->created_at->format('M d, Y') }}</span>
                        </div>

                        <!-- Detected Issue -->
                        <div class="mb-4">
                            <h3 class="font-semibold text-soil-ink mb-2">{{ $scan->detected_issue ?? 'No issues detected' }}</h3>
                            @if($scan->severity_level)
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                    @if($scan->severity_level === 'high') bg-soil-clay/15 text-soil-clay
                                    @elseif($scan->severity_level === 'medium') bg-soil-gold/15 text-soil-gold
                                    @else bg-soil-accent/15 text-soil-accent-soft
                                    @endif">
                                    {{ ucfirst($scan->severity_level) }} Severity
                                </span>
                            @endif
                        </div>

                        <!-- Confidence -->
                        @if($scan->confidence_percentage)
                            <div class="mb-4">
                                <div class="flex items-center justify-between text-sm mb-1">
                                    <span class="text-soil-ink-soft">Confidence</span>
                                    <span class="font-semibold text-soil-ink">{{ $scan->confidence_percentage }}%</span>
                                </div>
                                <div class="w-full bg-soil-bg-alt rounded-full h-2">
                                    <div class="bg-soil-accent h-2 rounded-full" style="width: {{ $scan->confidence_percentage }}%"></div>
                                </div>
                            </div>
                        @endif

                        <!-- Company Info -->
                        <div class="text-sm text-soil-ink-soft mb-4 pb-4 border-b border-soil-border">
                            <p><span class="font-medium text-soil-ink-dim">Company:</span> {{ $scan->company->name ?? 'N/A' }}</p>
                            <p><span class="font-medium text-soil-ink-dim">Scanned by:</span> {{ $scan->user->name ?? 'Unknown' }}</p>
                        </div>

                        <!-- View Details Button -->
                        <div class="flex items-center gap-2">
                            <a href="{{ route('plant-scans.show', $scan) }}" class="flex-1 text-center px-4 py-2 bg-soil-accent/15 text-soil-accent-soft rounded-lg hover:bg-soil-accent/25 transition-colors font-medium">
                                View Full Report
                            </a>
                            @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
                                <form action="{{ route('plant-scans.destroy', $scan) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this plant scan? This cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-4 py-2 border border-red-500/30 text-red-500 rounded-lg hover:bg-red-500/10 font-medium">
                                        Delete
                                    </button>
                                </form>
                            @endif
                        </div>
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
        <div class="bg-soil-card border border-soil-border rounded-xl p-12 text-center">
            <svg class="w-16 h-16 text-soil-ink-dim mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <h3 class="text-lg font-semibold text-soil-ink mb-2">No plant scans yet</h3>
            <p class="text-soil-ink-soft">Plant health scans will appear here once staff members start scanning</p>
        </div>
    @endif
</div>
@endsection
