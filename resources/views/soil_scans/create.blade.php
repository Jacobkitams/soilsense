@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">New Soil Scan</h1>

    <form action="{{ route('soil-scans.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-white rounded-lg shadow p-6 space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Soil Image (take a picture)
            </label>
            <input type="file" name="soil_image" accept="image/*" capture="environment"
                   class="border rounded w-full px-3 py-2">
            @error('soil_image')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-4">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Latitude
                </label>
                <input id="latitude" name="latitude" type="text"
                       class="border rounded w-full px-3 py-2 text-sm" readonly>
            </div>
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Longitude
                </label>
                <input id="longitude" name="longitude" type="text"
                       class="border rounded w-full px-3 py-2 text-sm" readonly>
            </div>
        </div>

        <button type="button" id="btnGetLocation"
                class="bg-emerald-700 text-white px-4 py-2 rounded-md text-sm font-semibold">
            Get My Location
        </button>

        <button type="submit"
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-md font-semibold">
            Scan Soil
        </button>
    </form>

    <script>
        document.getElementById('btnGetLocation').addEventListener('click', function () {
            if (!navigator.geolocation) {
                alert('Geolocation is not supported by your browser.');
                return;
            }

            navigator.geolocation.getCurrentPosition(function (position) {
                document.getElementById('latitude').value = position.coords.latitude.toFixed(7);
                document.getElementById('longitude').value = position.coords.longitude.toFixed(7);
            }, function (error) {
                alert('Unable to retrieve your location.');
                console.error(error);
            });
        });
    </script>
@endsection
