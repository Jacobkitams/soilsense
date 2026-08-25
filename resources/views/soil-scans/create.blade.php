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
            <form action="{{ route('soil-scans.store') }}" method="POST" enctype="multipart/form-data"
                class="space-y-6" x-data="multiImagePicker()" @submit.prevent="submitForm($event)">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-soil-ink-soft mb-2">
                        Soil Photos — up to 3 <span class="text-red-500">*</span>
                    </label>
                    <input type="file" x-ref="fileInput" accept="image/*" capture="environment" multiple
                        class="hidden" @change="addFiles($event.target.files); $event.target.value = ''">
                    <button type="button" @click="$refs.fileInput.click()"
                        class="w-full px-4 py-3 bg-soil-bg-alt border border-dashed border-soil-border rounded-lg text-sm font-medium text-soil-ink-soft hover:border-soil-accent-soft transition-colors text-left">
                        <span x-show="files.length === 0">Click to choose 1&ndash;3 photos</span>
                        <span x-show="files.length > 0" x-text="files.length + (files.length > 1 ? ' photos selected' : ' photo selected') + (files.length < 3 ? ' — click to add more' : '')"></span>
                    </button>
                    <p class="mt-2 text-sm text-soil-ink-dim">
                        Multiple angles of the same soil sample improve accuracy. Max 3 photos, 10MB each.
                        GPS data embedded in a photo will be extracted automatically if available.
                    </p>

                    <div class="mt-3 flex gap-3 flex-wrap" x-show="files.length > 0">
                        <template x-for="(file, index) in files" :key="file.__id">
                            <div class="relative w-20 h-20">
                                <img :src="file.__url" class="w-20 h-20 rounded-lg object-cover border border-soil-border">
                                <button type="button" @click="removeFile(index)"
                                    class="absolute -top-2 -right-2 w-5 h-5 bg-soil-clay text-white rounded-full flex items-center justify-center text-xs leading-none">
                                    &times;
                                </button>
                            </div>
                        </template>
                    </div>

                    <p x-show="error" x-text="error" class="mt-2 text-sm text-red-500"></p>
                    @error('images')
                        <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                    @error('images.*')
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
                    <button type="submit" :disabled="submitting"
                        class="px-6 py-3 bg-gradient-to-r from-soil-accent to-soil-accent-soft text-soil-bg rounded-lg font-medium hover:-translate-y-0.5 transition-all disabled:opacity-60 disabled:cursor-not-allowed disabled:hover:translate-y-0">
                        <span x-show="!submitting">Analyze Soil</span>
                        <span x-show="submitting" x-cloak>Analyzing&hellip;</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            // Photos are tracked entirely in the `files` array and submitted via
            // fetch() + FormData built by hand, rather than syncing a hidden
            // <input type="file"> through the DataTransfer API — rebuilding a
            // native FileList from Alpine-reactive File objects is unreliable
            // across browsers, so this sidesteps that dance altogether.
            function multiImagePicker() {
                return {
                    files: [],
                    error: '',
                    submitting: false,
                    addFiles(fileList) {
                        this.error = '';
                        for (const f of Array.from(fileList)) {
                            if (this.files.length >= 3) {
                                this.error = 'Maximum 3 photos.';
                                break;
                            }
                            f.__id = Date.now() + '-' + Math.random().toString(36).slice(2);
                            f.__url = URL.createObjectURL(f);
                            this.files.push(f);
                        }
                    },
                    removeFile(index) {
                        URL.revokeObjectURL(this.files[index].__url);
                        this.files.splice(index, 1);
                        this.error = '';
                    },
                    async submitForm(event) {
                        if (this.submitting) return;

                        if (this.files.length === 0) {
                            this.error = 'Please add at least one photo.';
                            return;
                        }

                        this.error = '';
                        this.submitting = true;

                        const form = event.target;
                        const formData = new FormData(form);
                        // Alpine wraps pushed objects in a reactivity Proxy; unwrap back
                        // to the real File object before handing it to FormData.
                        this.files.forEach(f => formData.append('images[]', Alpine.raw(f)));

                        try {
                            const response = await fetch(form.action, {
                                method: 'POST',
                                body: formData,
                                credentials: 'same-origin',
                                headers: { 'Accept': 'text/html' },
                            });
                            // Follow through to the final page (result on success,
                            // or the form again with flashed validation errors).
                            window.location.href = response.url;
                        } catch (e) {
                            this.submitting = false;
                            this.error = 'Something went wrong submitting the form. Please check your connection and try again.';
                            console.error(e);
                        }
                    },
                };
            }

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
