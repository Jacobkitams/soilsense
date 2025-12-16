@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Soil Scans</h1>

    @if($scans->isEmpty())
        <p class="text-gray-600">
            No soil scans yet.
            <a href="{{ route('soil-scans.create') }}" class="text-emerald-700 font-semibold">Create the first one.</a>
        </p>
    @else
        <div class="grid gap-4 md:grid-cols-2">
            @foreach ($scans as $scan)
                <a href="{{ route('soil-scans.show', $scan->id) }}" class="bg-white rounded-lg shadow p-4 flex gap-4">
                    <img src="{{ asset('storage/'.$scan->image_path) }}"
                         alt="Soil image"
                         class="w-24 h-24 object-cover rounded-md">
                    <div>
                        <div class="text-sm text-gray-500">
                            {{ $scan->created_at->format('d M Y H:i') }}
                        </div>
                        <div class="font-semibold mt-1">
                            Soil Type: {{ $scan->soil_type ?? 'Pending analysis' }}
                        </div>
                        <div class="text-sm text-gray-600">
                            Health Score: {{ $scan->health_score ?? 'N/A' }}
                        </div>
                        @if($scan->latitude && $scan->longitude)
                            <div class="text-xs text-gray-400 mt-1">
                                Lat: {{ $scan->latitude }}, Lng: {{ $scan->longitude }}
                            </div>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    @endif
@endsection
