@extends('layouts.app')

@section('content')
    <a href="{{ route('soil-scans.index') }}" class="text-sm text-emerald-700">&larr; Back to list</a>

    <div class="mt-4 bg-white rounded-lg shadow p-6 grid gap-6 md:grid-cols-2">
        <div>
            <img src="{{ asset('storage/'.$soilScan->image_path) }}"
                 alt="Soil image"
                 class="w-full h-64 object-cover rounded-md">
            @if($soilScan->latitude && $soilScan->longitude)
                <p class="mt-3 text-xs text-gray-500">
                    Location: Lat {{ $soilScan->latitude }}, Lng {{ $soilScan->longitude }}
                </p>
            @endif
        </div>

        <div class="space-y-3">
            <h2 class="text-xl font-bold">Soil Analysis Result</h2>

            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Soil Type:</span>
                <span class="font-semibold">{{ $soilScan->soil_type ?? 'N/A' }}</span>
            </div>

            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Moisture Level:</span>
                <span class="font-semibold">{{ $soilScan->moisture_level ?? 'N/A' }}</span>
            </div>

            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Health Score:</span>
                <span class="font-semibold">
                    {{ $soilScan->health_score !== null ? $soilScan->health_score . '/100' : 'N/A' }}
                </span>
            </div>

            <div>
                <p class="text-gray-500 text-sm mb-1">Recommendations:</p>
                <p class="text-sm text-gray-800 whitespace-pre-line">
                    {{ $soilScan->recommendations ?? 'No recommendations yet.' }}
                </p>
            </div>
        </div>
    </div>
@endsection
