@extends('layouts.app')

@section('title', 'My Scan Results')
@section('page-title', 'My Scan Results')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-soil-ink">My Scan Results</h2>
                <p class="text-soil-ink-soft mt-1">View all your soil and plant scan results</p>
            </div>
            <a href="{{ route('scans.create') }}"
                class="px-4 py-2 bg-gradient-to-r from-soil-accent to-soil-accent-soft text-soil-bg rounded-lg font-medium hover:-translate-y-0.5 transition-all">
                + New Scan
            </a>
        </div>

        <!-- Filter Tabs -->
        <div class="bg-soil-card border border-soil-border rounded-xl p-4">
            <div class="flex items-center space-x-4">
                <button onclick="filterScans('all')" id="filter-all"
                    class="px-4 py-2 rounded-lg font-medium bg-soil-accent/15 text-soil-accent-soft">
                    All Scans
                </button>
                <button onclick="filterScans('soil')" id="filter-soil"
                    class="px-4 py-2 rounded-lg font-medium text-soil-ink-soft hover:bg-white/5">
                    Soil Scans
                </button>
                <button onclick="filterScans('plant')" id="filter-plant"
                    class="px-4 py-2 rounded-lg font-medium text-soil-ink-soft hover:bg-white/5">
                    Plant Scans
                </button>
            </div>
        </div>

        <!-- Soil Scans Section -->
        <div id="soil-scans-section">
            <h3 class="text-lg font-semibold text-soil-ink mb-4">Soil Scans</h3>
            <div class="bg-soil-card border border-soil-border rounded-xl overflow-hidden">
                @if($soilScans->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-soil-bg-alt border-b border-soil-border">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">
                                        Date</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">
                                        Location</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">
                                        N-P-K</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">
                                        Health</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">
                                        Moisture</th>
                                    <th
                                        class="px-6 py-3 text-right text-xs font-semibold text-soil-ink-dim uppercase tracking-wider">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-soil-border">
                                @foreach($soilScans as $scan)
                                    <tr class="hover:bg-white/5">
                                        <td class="px-6 py-4 text-sm text-soil-ink">
                                            {{ $scan->created_at->format('M d, Y') }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-soil-ink">
                                            @if($scan->latitude && $scan->longitude)
                                                {{ number_format($scan->latitude, 4) }}, {{ number_format($scan->longitude, 4) }}
                                            @else
                                                Not recorded
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-sm text-soil-ink">
                                            {{ $scan->nitrogen_estimate ?? 'N/A' }} - {{ $scan->phosphorus_estimate ?? 'N/A' }} -
                                            {{ $scan->potassium_estimate ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-soil-ink">
                                            {{ $scan->health_score !== null ? $scan->health_score . '%' : 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-soil-ink">
                                            {{ $scan->moisture_estimate ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ route('soil-scans.show', $scan) }}"
                                                class="text-soil-accent-soft hover:text-soil-accent font-medium text-sm">
                                                View Details
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-12">
                        <svg class="w-16 h-16 text-soil-ink-dim mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <h3 class="text-lg font-medium text-soil-ink mb-2">No Soil Scans Yet</h3>
                        <p class="text-soil-ink-soft">Start by creating your first soil scan.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Plant Scans Section -->
        <div id="plant-scans-section" class="mt-8">
            <h3 class="text-lg font-semibold text-soil-ink mb-4">Plant Scans</h3>
            <div class="bg-soil-card border border-soil-border rounded-xl overflow-hidden">
                @if($plantScans->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-6">
                        @foreach($plantScans as $scan)
                            <div class="border border-soil-border rounded-lg overflow-hidden hover:border-soil-accent-soft/50 transition-colors">
                                @if($scan->image_path)
                                    <img src="{{ asset('storage/' . $scan->image_path) }}" alt="Plant scan"
                                        class="w-full h-48 object-cover">
                                @else
                                    <div class="w-full h-48 bg-soil-bg-alt flex items-center justify-center">
                                        <svg class="w-16 h-16 text-soil-ink-dim" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                                <div class="p-4">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-sm text-soil-ink-dim">{{ $scan->created_at->format('M d, Y') }}</span>
                                        @if($scan->detected_issue)
                                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-soil-clay/15 text-soil-clay">
                                                Issue Detected
                                            </span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-soil-accent/15 text-soil-accent-soft">
                                                Healthy
                                            </span>
                                        @endif
                                    </div>
                                    @if($scan->detected_issue)
                                        <h4 class="font-semibold text-soil-ink mb-2">{{ $scan->detected_issue }}</h4>
                                    @endif
                                    @if($scan->confidence_percentage)
                                        <p class="text-sm text-soil-ink-soft mb-3">Confidence: {{ $scan->confidence_percentage }}%</p>
                                    @endif
                                    <a href="{{ route('plant-scans.show', $scan) }}"
                                        class="block w-full text-center px-4 py-2 bg-soil-accent text-soil-bg rounded-lg hover:bg-soil-accent-soft text-sm font-medium transition-colors">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <svg class="w-16 h-16 text-soil-ink-dim mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <h3 class="text-lg font-medium text-soil-ink mb-2">No Plant Scans Yet</h3>
                        <p class="text-soil-ink-soft">Start by creating your first plant scan.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function filterScans(type) {
                const soilSection = document.getElementById('soil-scans-section');
                const plantSection = document.getElementById('plant-scans-section');
                const allBtn = document.getElementById('filter-all');
                const soilBtn = document.getElementById('filter-soil');
                const plantBtn = document.getElementById('filter-plant');

                // Reset button styles
                [allBtn, soilBtn, plantBtn].forEach(btn => {
                    btn.classList.remove('bg-soil-accent/15', 'text-soil-accent-soft');
                    btn.classList.add('text-soil-ink-soft', 'hover:bg-white/5');
                });

                if (type === 'all') {
                    soilSection.style.display = 'block';
                    plantSection.style.display = 'block';
                    allBtn.classList.add('bg-soil-accent/15', 'text-soil-accent-soft');
                    allBtn.classList.remove('text-soil-ink-soft', 'hover:bg-white/5');
                } else if (type === 'soil') {
                    soilSection.style.display = 'block';
                    plantSection.style.display = 'none';
                    soilBtn.classList.add('bg-soil-accent/15', 'text-soil-accent-soft');
                    soilBtn.classList.remove('text-soil-ink-soft', 'hover:bg-white/5');
                } else if (type === 'plant') {
                    soilSection.style.display = 'none';
                    plantSection.style.display = 'block';
                    plantBtn.classList.add('bg-soil-accent/15', 'text-soil-accent-soft');
                    plantBtn.classList.remove('text-soil-ink-soft', 'hover:bg-white/5');
                }
            }
        </script>
    @endpush
@endsection
