{{-- Shared "recent scans" list — expects $scans (a collection of SoilScan/PlantScan
     models each carrying a manually-set ->scan_type of 'soil' or 'plant', see
     DashboardController::buildRecentScans()) and optionally $showUser (bool). --}}
@if($scans->count() > 0)
    <div class="space-y-4">
        @foreach($scans as $scan)
            <div class="flex items-center gap-4 pb-4 border-b border-soil-border last:border-0 last:pb-0">
                <img src="{{ asset('storage/' . $scan->image_path) }}" alt="{{ ucfirst($scan->scan_type) }} scan"
                    class="w-14 h-14 rounded-lg object-cover flex-shrink-0">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $scan->scan_type === 'plant' ? 'bg-soil-gold/15 text-soil-gold' : 'bg-soil-accent-deep/15 text-soil-accent-deep' }}">
                            {{ ucfirst($scan->scan_type) }}
                        </span>
                        <p class="font-medium text-soil-ink truncate">
                            @if($scan->scan_type === 'plant')
                                {{ $scan->identified_plant ?? $scan->plant_type ?? 'Unknown species' }} &mdash; {{ $scan->detected_issue ?? 'N/A' }}
                            @else
                                Health score: {{ $scan->health_score !== null ? $scan->health_score . '/100' : 'N/A' }}
                            @endif
                        </p>
                    </div>
                    <p class="text-xs text-soil-ink-dim mt-0.5">
                        @if(!empty($showUser))
                            {{ $scan->user->name ?? 'Unknown' }} &middot;
                        @endif
                        {{ $scan->created_at->diffForHumans() }}
                    </p>
                </div>
                <a href="{{ route($scan->scan_type . '-scans.show', $scan) }}"
                    class="text-soil-accent-soft hover:text-soil-accent font-medium text-sm flex-shrink-0">
                    View
                </a>
            </div>
        @endforeach
    </div>
@else
    <div class="text-center py-12">
        <svg class="w-12 h-12 text-soil-ink-dim mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
        </svg>
        <p class="text-soil-ink-dim">No scans yet</p>
    </div>
@endif
