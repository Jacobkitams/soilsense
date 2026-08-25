@extends('layouts.app')

@section('title', 'Plant Scan Result')
@section('page-title', 'Plant Scan Result')

@section('breadcrumb')
    <li><a href="{{ route('dashboard') }}" class="hover:text-soil-ink">Dashboard</a></li>
    <li><span class="mx-2">/</span></li>
    <li><a href="{{ route('plant-scans.index') }}" class="hover:text-soil-ink">Plant Scans</a></li>
    <li><span class="mx-2">/</span></li>
    <li class="text-soil-ink">Result</li>
@endsection

@php
    $userType = $plantScan->plant_type;
    $aiType = $plantScan->identified_plant;
    $typeMismatch = $userType && $aiType && strtolower($userType) !== strtolower($aiType);
    $displayType = $aiType ?: $userType;
    $lowConfidence = $plantScan->isLowConfidence();
    $speciesUncertain = $plantScan->isSpeciesUncertain();
    $images = $plantScan->allImagePaths();
    $trend = $plantScan->trendVsPrevious();
    $history = $plantScan->previousScansUnderLabel();
@endphp

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="bg-soil-card border border-soil-border rounded-xl p-8 grid gap-8 md:grid-cols-2">
            <div>
                <img src="{{ asset('storage/' . ($images[0] ?? '')) }}" alt="Plant scan"
                    class="w-full h-64 object-cover rounded-lg border border-soil-border">

                @if(count($images) > 1)
                    <div class="mt-2 flex gap-2">
                        @foreach($images as $img)
                            <a href="{{ asset('storage/' . $img) }}" target="_blank" rel="noopener">
                                <img src="{{ asset('storage/' . $img) }}" alt="Additional plant photo"
                                    class="w-16 h-16 rounded-lg object-cover border border-soil-border hover:border-soil-accent-soft transition-colors">
                            </a>
                        @endforeach
                    </div>
                @endif

                <div class="mt-4 flex items-center flex-wrap gap-2">
                    @if($displayType)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-soil-accent/15 text-soil-accent-soft">
                            {{ $displayType }}
                        </span>
                    @endif
                    @if($plantScan->growth_stage)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-white/5 text-soil-ink-soft">
                            {{ $plantScan->growth_stage }}
                        </span>
                    @endif
                </div>

                @if($plantScan->latitude && $plantScan->longitude)
                    <p class="mt-3 text-xs text-soil-ink-dim">
                        Lat {{ number_format($plantScan->latitude, 6) }}, Lng {{ number_format($plantScan->longitude, 6) }}
                    </p>
                @endif

                <div class="mt-4 text-sm text-soil-ink-dim">
                    <p>Scanned by <span class="text-soil-ink-soft">{{ $plantScan->user->name ?? 'Unknown' }}</span></p>
                    @if($plantScan->company)
                        <p>Company: <span class="text-soil-ink-soft">{{ $plantScan->company->name }}</span></p>
                    @endif
                    <p>{{ $plantScan->created_at->format('M d, Y \a\t h:i A') }}</p>
                </div>
            </div>

            <div class="space-y-5">
                @if($typeMismatch)
                    <div class="bg-soil-gold/10 border border-soil-gold/25 rounded-lg p-3 text-sm text-soil-ink-soft">
                        You entered "<span class="text-soil-ink">{{ $userType }}</span>" — this looks more like a
                        <span class="font-semibold text-soil-ink">{{ $aiType }}</span> plant{{ $plantScan->identification_confidence !== null ? ' ('.$plantScan->identification_confidence.'% confidence)' : '' }}.
                        Recommendations below assume {{ $aiType }}.
                    </div>
                @elseif($userType && $aiType)
                    <p class="text-xs text-soil-accent-soft flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        Confirmed: {{ $aiType }}
                    </p>
                @elseif(!$userType && $aiType)
                    <p class="text-sm text-soil-ink-soft">
                        Identified: <span class="font-semibold text-soil-ink">{{ $aiType }}</span>
                        @if($plantScan->identification_confidence !== null)
                            <span class="text-soil-ink-dim">({{ $plantScan->identification_confidence }}% confidence)</span>
                        @endif
                    </p>
                @endif

                @if($speciesUncertain)
                    <p class="text-xs text-soil-ink-dim">
                        Not fully sure this is a {{ $aiType }} ({{ $plantScan->identification_confidence }}%) &mdash; if
                        that's wrong, the diagnosis below may not apply.
                    </p>
                @endif

                @if($plantScan->plant_label)
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-white/5 text-soil-ink-soft">
                            {{ $plantScan->plant_label }}
                        </span>
                        @if($trend)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                @if($trend === 'Improving') bg-soil-moss/15 text-soil-moss
                                @elseif($trend === 'Worsening') bg-soil-clay/15 text-soil-clay
                                @else bg-soil-ochre/15 text-soil-ochre @endif">
                                {{ $trend }}
                            </span>
                        @endif
                    </div>
                @endif

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-sm font-semibold text-soil-ink-soft">Diagnosis</span>
                        @if($plantScan->source)
                            <span
                                class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-xs font-medium
                                    {{ $plantScan->source === 'ai_vision' ? 'bg-soil-accent/15 text-soil-accent-soft' : 'bg-soil-gold/15 text-soil-gold' }}"
                                title="{{ $plantScan->source === 'ai_vision' ? 'Diagnosed by the Groq vision model reading the photo' : 'The vision API was unavailable — this came from keyword matching on the reported symptoms instead' }}">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                    @if($plantScan->source === 'ai_vision')
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    @else
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                    @endif
                                </svg>
                                {{ $plantScan->source === 'ai_vision' ? 'AI Vision' : 'Heuristic Fallback' }}
                            </span>
                        @endif
                    </div>
                    @if($lowConfidence)
                        <p class="text-lg font-semibold text-soil-ink-soft">
                            {{ $plantScan->detected_issue ?? 'N/A' }}
                            <span class="text-soil-ink-dim font-normal text-sm">(low confidence)</span>
                        </p>
                    @else
                        <p class="text-2xl font-bold text-soil-ink">{{ $plantScan->detected_issue ?? 'N/A' }}</p>
                    @endif
                </div>

                @if($lowConfidence)
                    <div class="bg-white/5 border border-soil-border rounded-lg p-3 text-sm text-soil-ink-soft">
                        We're not confident enough in this result
                        ({{ $plantScan->confidence_percentage !== null ? $plantScan->confidence_percentage . '%' : 'no score' }})
                        to give a reliable diagnosis. Retake the photo with better lighting, get closer to the affected
                        area, or try a different angle.
                    </div>
                @endif

                @if($plantScan->source === 'heuristic_fallback')
                    <div class="bg-soil-gold/10 border border-soil-gold/25 rounded-lg p-3 text-sm text-soil-ink-soft">
                        The AI vision service wasn't reachable for this scan, so the result below came from matching
                        the reported symptoms against a keyword table rather than the photo itself.
                    </div>
                @endif

                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-soil-bg-alt rounded-lg p-3 text-center">
                        <p class="text-xs text-soil-ink-dim uppercase tracking-wide">Confidence</p>
                        <p class="text-lg font-semibold text-soil-ink mt-1">
                            {{ $plantScan->confidence_percentage !== null ? $plantScan->confidence_percentage . '%' : 'N/A' }}
                        </p>
                    </div>
                    <div class="bg-soil-bg-alt rounded-lg p-3 text-center">
                        <p class="text-xs text-soil-ink-dim uppercase tracking-wide">Severity</p>
                        @if($lowConfidence)
                            <p class="text-lg font-semibold mt-1 text-soil-ink-soft">Uncertain</p>
                        @else
                            <p class="text-lg font-semibold mt-1
                                @if($plantScan->severity_level === 'high') text-soil-clay
                                @elseif($plantScan->severity_level === 'medium') text-soil-gold
                                @elseif($plantScan->severity_level === 'low') text-soil-accent-soft
                                @else text-soil-ink @endif">
                                {{ $plantScan->severity_level ? ucfirst($plantScan->severity_level) : 'N/A' }}
                            </p>
                        @endif
                    </div>
                </div>

                @if($plantScan->confidence_percentage !== null)
                    <div class="w-full bg-soil-bg-alt rounded-full h-2">
                        <div class="bg-soil-accent h-2 rounded-full" style="width: {{ $plantScan->confidence_percentage }}%"></div>
                    </div>
                @endif

                @if($plantScan->likely_cause)
                    <div class="pt-2 border-t border-soil-border">
                        <p class="text-sm text-soil-ink-dim mb-1">What led to this</p>
                        <p class="text-sm text-soil-ink-soft">{{ $plantScan->likely_cause }}</p>
                    </div>
                @endif

                <div class="pt-2 border-t border-soil-border">
                    <p class="text-sm text-soil-ink-dim mb-1">Recommendations</p>
                    <p class="text-sm text-soil-ink-soft whitespace-pre-line">
                        {{ $plantScan->recommendations ?? 'No recommendations available.' }}
                    </p>
                </div>
            </div>
        </div>

        @if($history->isNotEmpty())
            <div class="bg-soil-card border border-soil-border rounded-xl p-6">
                <p class="text-sm font-semibold text-soil-ink-soft mb-4">History for &ldquo;{{ $plantScan->plant_label }}&rdquo;</p>
                <div class="space-y-1">
                    @foreach($history as $past)
                        <div class="flex items-center gap-3 text-sm py-2.5 border-b border-soil-border last:border-0">
                            <span class="text-soil-ink-dim w-24 flex-shrink-0">{{ $past->created_at->format('M d, Y') }}</span>
                            <span class="text-soil-ink flex-1 truncate">{{ $past->detected_issue ?? 'N/A' }}</span>
                            <span class="text-xs font-medium w-16 text-right flex-shrink-0
                                @if($past->severity_level === 'high') text-soil-clay
                                @elseif($past->severity_level === 'medium') text-soil-gold
                                @elseif($past->severity_level === 'low') text-soil-accent-soft
                                @else text-soil-ink-dim @endif">
                                {{ $past->severity_level ? ucfirst($past->severity_level) : 'Healthy' }}
                            </span>
                            <a href="{{ route('plant-scans.show', $past) }}"
                                class="text-soil-accent-soft hover:text-soil-accent text-xs font-medium flex-shrink-0">
                                View
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="flex items-center justify-between">
            <a href="{{ route('plant-scans.index') }}" class="px-4 py-2 border border-soil-border text-soil-ink-soft rounded-lg hover:bg-white/5">
                &larr; Back to Plant Scans
            </a>

            @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
                <form action="{{ route('plant-scans.destroy', $plantScan) }}" method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this plant scan? This cannot be undone.');">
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
