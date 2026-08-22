@extends('layouts.app')

@section('title', 'New Soil Scan')
@section('page-title', 'New Soil Scan')

@section('breadcrumb')
    <li><a href="{{ route('dashboard') }}" class="hover:text-soil-ink">Dashboard</a></li>
    <li><span class="mx-2">/</span></li>
    <li><a href="{{ route('soil-scans.index') }}" class="hover:text-soil-ink">Soil Scans</a></li>
    <li><span class="mx-2">/</span></li>
    <li class="text-soil-ink">New</li>
@endsection

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-soil-card border border-soil-border rounded-xl p-8">
            <form action="{{ route('soil-scans.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-soil-ink-soft mb-2">
                        Soil Image <span class="text-red-500">*</span>
                    </label>
                    <input type="file" name="image" accept="image/*" capture="environment" required
                        class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('image') border-red-500 @enderror">
                    <p class="mt-2 text-sm text-soil-ink-dim">Upload a clear photo of the soil. GPS data embedded in the
                        photo will be extracted automatically if available.</p>
                    @error('image')
                        <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-soil-ink-soft mb-2">Latitude</label>
                        <input id="device_latitude" name="device_latitude" type="text" readonly
                            class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink-soft text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-soil-ink-soft mb-2">Longitude</label>
                        <input id="device_longitude" name="device_longitude" type="text" readonly
                            class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink-soft text-sm">
                    </div>
                </div>

                <button type="button" id="btnGetLocation"
                    class="inline-flex items-center px-4 py-2 bg-soil-bg-alt border border-soil-border rounded-lg text-sm font-semibold text-soil-ink-soft hover:border-soil-accent-soft hover:bg-white/5 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Use My Location
                </button>

                <div class="flex items-center justify-end space-x-4 pt-4 border-t border-soil-border">
                    <a href="{{ route('soil-scans.index') }}"
                        class="px-6 py-3 border border-soil-border text-soil-ink-soft rounded-lg font-medium hover:bg-white/5">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-6 py-3 bg-gradient-to-r from-soil-accent to-soil-accent-soft text-soil-bg rounded-lg font-medium hover:-translate-y-0.5 transition-all">
                        Analyze Soil
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            document.getElementById('btnGetLocation').addEventListener('click', function () {
                if (!navigator.geolocation) {
                    alert('Geolocation is not supported by your browser.');
                    return;
                }

                navigator.geolocation.getCurrentPosition(function (position) {
                    document.getElementById('device_latitude').value = position.coords.latitude.toFixed(7);
                    document.getElementById('device_longitude').value = position.coords.longitude.toFixed(7);
                }, function (error) {
                    alert('Unable to retrieve your location.');
                    console.error(error);
                });
            });
        </script>
    @endpush
@endsection
