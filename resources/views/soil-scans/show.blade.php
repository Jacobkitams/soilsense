@extends('layouts.app')

@section('title', 'Soil Scan Result')
@section('page-title', 'Soil Scan Result')

@section('breadcrumb')
    <li><a href="{{ route('dashboard') }}" class="hover:text-soil-ink">Dashboard</a></li>
    <li><span class="mx-2">/</span></li>
    <li><a href="{{ route('soil-scans.index') }}" class="hover:text-soil-ink">Soil Scans</a></li>
    <li><span class="mx-2">/</span></li>
    <li class="text-soil-ink">Result</li>
@endsection

@php
    $images = $soilScan->allImagePaths();
@endphp

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="bg-soil-card border border-soil-border rounded-xl p-8 grid gap-8 md:grid-cols-2">
            <div>
                <img src="{{ asset('storage/' . ($images[0] ?? '')) }}" alt="Soil scan"
                    class="w-full h-64 object-cover rounded-lg border border-soil-border">

                @if(count($images) > 1)
                    <div class="mt-2 flex gap-2">
                        @foreach($images as $img)
                            <a href="{{ asset('storage/' . $img) }}" target="_blank" rel="noopener">
                                <img src="{{ asset('storage/' . $img) }}" alt="Additional soil photo"
                                    class="w-16 h-16 rounded-lg object-cover border border-soil-border hover:border-soil-accent-soft transition-colors">
                            </a>
                        @endforeach
                    </div>
                @endif

                @if($soilScan->latitude && $soilScan->longitude)
                    <div class="mt-4 flex items-center justify-between text-sm">
                        <span class="text-soil-ink-dim">
                            Lat {{ number_format($soilScan->latitude, 6) }}, Lng {{ number_format($soilScan->longitude, 6) }}
                        </span>
                        @if($soilScan->location_verified)
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-soil-accent/15 text-soil-accent-soft">
                                GPS Verified
                            </span>
                        @endif
                    </div>
                @endif

                <div class="mt-4 text-sm text-soil-ink-dim">
                    <p>Scanned by <span class="text-soil-ink-soft">{{ $soilScan->user->name ?? 'Unknown' }}</span></p>
                    @if($soilScan->company)
                        <p>Company: <span class="text-soil-ink-soft">{{ $soilScan->company->name }}</span></p>
                    @endif
                    <p>{{ $soilScan->created_at->format('M d, Y \a\t h:i A') }}</p>
                </div>
            </div>

            <div class="space-y-5">
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-sm font-semibold text-soil-ink-soft">Health Score</span>
                        <span class="text-2xl font-bold text-soil-ink">{{ $soilScan->health_score !== null ? $soilScan->health_score . '/100' : 'N/A' }}</span>
                    </div>
                    @if($soilScan->soil_type)
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-soil-accent/15 text-soil-accent-soft mb-2">
                            {{ $soilScan->soil_type }} soil
                        </span>
                    @endif
                    @if($soilScan->health_score !== null)
                        <div class="w-full bg-soil-bg-alt rounded-full h-2">
                            <div class="bg-soil-accent h-2 rounded-full" style="width: {{ $soilScan->health_score }}%"></div>
                        </div>
                    @endif
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div class="bg-soil-bg-alt rounded-lg p-3 text-center">
                        <p class="text-xs text-soil-ink-dim uppercase tracking-wide">Nitrogen</p>
                        <p class="text-lg font-semibold text-soil-ink mt-1">{{ $soilScan->nitrogen_estimate ?? 'N/A' }}</p>
                    </div>
                    <div class="bg-soil-bg-alt rounded-lg p-3 text-center">
                        <p class="text-xs text-soil-ink-dim uppercase tracking-wide">Phosphorus</p>
                        <p class="text-lg font-semibold text-soil-ink mt-1">{{ $soilScan->phosphorus_estimate ?? 'N/A' }}</p>
                    </div>
                    <div class="bg-soil-bg-alt rounded-lg p-3 text-center">
                        <p class="text-xs text-soil-ink-dim uppercase tracking-wide">Potassium</p>
                        <p class="text-lg font-semibold text-soil-ink mt-1">{{ $soilScan->potassium_estimate ?? 'N/A' }}</p>
                    </div>
                </div>

                <div class="flex justify-between text-sm py-2 border-t border-soil-border">
                    <span class="text-soil-ink-dim">Moisture</span>
                    <span class="font-semibold text-soil-ink">{{ $soilScan->moisture_estimate ?? 'N/A' }}</span>
                </div>

                <div class="flex justify-between text-sm py-2 border-t border-soil-border">
                    <span class="text-soil-ink-dim">Confidence Level</span>
                    <span class="font-semibold text-soil-ink">{{ $soilScan->confidence_level ?? 'N/A' }}</span>
                </div>

                @if(!empty($soilScan->analysis_result['message']))
                    <div class="pt-2 border-t border-soil-border">
                        <p class="text-sm text-soil-ink-dim mb-1">AI Insight</p>
                        <p class="text-sm text-soil-ink-soft">{{ $soilScan->analysis_result['message'] }}</p>
                    </div>
                @endif

                <div class="pt-2 border-t border-soil-border">
                    <p class="text-sm text-soil-ink-dim mb-1">Recommendations</p>
                    <p class="text-sm text-soil-ink-soft whitespace-pre-line">
                        {{ $soilScan->recommendations ?? 'No recommendations available.' }}
                    </p>
                </div>

                @if(($soilScan->analysis_result['model_version'] ?? null) === 'mock-v1.0')
                    <p class="text-xs text-soil-ink-dim italic">
                        Note: AI vision analysis was unavailable for this scan — these are placeholder estimates, not derived from the photo.
                    </p>
                @endif
            </div>
        </div>

        <div class="flex items-center justify-between">
            <a href="{{ route('soil-scans.index') }}" class="px-4 py-2 border border-soil-border text-soil-ink-soft rounded-lg hover:bg-white/5">
                &larr; Back to Soil Scans
            </a>

            @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
                <form action="{{ route('soil-scans.destroy', $soilScan) }}" method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this soil scan? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 border border-red-500/30 text-red-500 rounded-lg hover:bg-red-500/10">
                        Delete Scan
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection
