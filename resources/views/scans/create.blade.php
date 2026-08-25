@extends('layouts.app')

@section('title', 'Create Scan')
@section('page-title', 'Create New Scan')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Scan Type Selection -->
        <div class="bg-soil-card border border-soil-border rounded-xl p-8">
            <h2 class="text-2xl font-bold text-soil-ink mb-6">Choose Scan Type</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6" x-data="{ scanType: '{{ old('scan_type', 'soil') }}' }">
                <!-- Soil Scan Option -->
                <button @click="scanType = 'soil'"
                    :class="scanType === 'soil' ? 'border-soil-accent bg-soil-accent/10' : 'border-soil-border'"
                    class="p-6 border-2 rounded-xl transition-all hover:border-soil-accent-soft">
                    <div class="flex flex-col items-center text-center">
                        <div
                            class="w-16 h-16 bg-gradient-to-br from-soil-accent to-soil-accent-deep rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-soil-bg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-soil-ink mb-2">Soil Analysis</h3>
                        <p class="text-sm text-soil-ink-soft">Analyze soil health, NPK levels, and moisture content</p>
                    </div>
                </button>

                <!-- Plant Scan Option -->
                <button @click="scanType = 'plant'"
                    :class="scanType === 'plant' ? 'border-soil-gold bg-soil-gold/10' : 'border-soil-border'"
                    class="p-6 border-2 rounded-xl transition-all hover:border-soil-gold">
                    <div class="flex flex-col items-center text-center">
                        <div
                            class="w-16 h-16 bg-gradient-to-br from-soil-gold to-soil-clay rounded-full flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-soil-bg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-soil-ink mb-2">Plant Health</h3>
                        <p class="text-sm text-soil-ink-soft">Detect diseases, pests, and nutrient deficiencies</p>
                    </div>
                </button>

                <!-- Soil Scan Form -->
                <div x-show="scanType === 'soil'" x-cloak class="col-span-2 mt-6">
                    <form action="{{ route('soil-scans.store') }}" method="POST" enctype="multipart/form-data"
                        class="space-y-6" x-data="multiImagePicker()" @submit.prevent="submitForm($event)">
                        @csrf
                        <input type="hidden" name="scan_type" value="soil">

                        <div>
                            <label class="block text-sm font-semibold text-soil-ink-soft mb-2">
                                Soil Photos — up to 3 <span class="text-red-500">*</span>
                            </label>
                            <input type="file" x-ref="fileInput" accept="image/*" multiple class="hidden"
                                @change="addFiles($event.target.files); $event.target.value = ''">
                            <button type="button" @click="$refs.fileInput.click()"
                                class="w-full px-4 py-3 bg-soil-bg-alt border border-dashed border-soil-border rounded-lg text-sm font-medium text-soil-ink-soft hover:border-soil-accent-soft transition-colors text-left">
                                <span x-show="files.length === 0">Click to choose 1&ndash;3 photos</span>
                                <span x-show="files.length > 0" x-text="files.length + (files.length > 1 ? ' photos selected' : ' photo selected') + (files.length < 3 ? ' — click to add more' : '')"></span>
                            </button>
                            <p class="mt-2 text-sm text-soil-ink-dim">
                                Multiple angles of the same soil sample improve accuracy. Max 3 photos, 10MB each.
                                GPS data will be extracted if available.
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

                        <div class="flex items-center justify-end space-x-4 pt-4">
                            <a href="{{ route('dashboard') }}"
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

                <!-- Plant Scan Form -->
                <div x-show="scanType === 'plant'" x-cloak class="col-span-2 mt-6">
                    <form action="{{ route('plant-scans.store') }}" method="POST" enctype="multipart/form-data"
                        class="space-y-6" x-data="multiImagePicker()" @submit.prevent="submitForm($event)">
                        @csrf
                        <input type="hidden" name="scan_type" value="plant">

                        <div>
                            <label class="block text-sm font-semibold text-soil-ink-soft mb-2">
                                Plant Photos — up to 3 <span class="text-red-500">*</span>
                            </label>
                            <input type="file" x-ref="fileInput" accept="image/*" multiple class="hidden"
                                @change="addFiles($event.target.files); $event.target.value = ''">
                            <button type="button" @click="$refs.fileInput.click()"
                                class="w-full px-4 py-3 bg-soil-bg-alt border border-dashed border-soil-border rounded-lg text-sm font-medium text-soil-ink-soft hover:border-soil-accent-soft transition-colors text-left">
                                <span x-show="files.length === 0">Click to choose 1&ndash;3 photos</span>
                                <span x-show="files.length > 0" x-text="files.length + (files.length > 1 ? ' photos selected' : ' photo selected') + (files.length < 3 ? ' — click to add more' : '')"></span>
                            </button>
                            <p class="mt-2 text-sm text-soil-ink-dim">
                                Multiple angles of the same plant improve accuracy. Max 3 photos, 5MB each.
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

                        <div>
                            <label class="block text-sm font-semibold text-soil-ink-soft mb-2">Symptoms (Optional)</label>
                            <textarea name="symptoms" rows="3" placeholder="Describe any visible symptoms..."
                                class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent"></textarea>
                        </div>

                        <div class="flex items-center justify-end space-x-4 pt-4">
                            <a href="{{ route('dashboard') }}"
                                class="px-6 py-3 border border-soil-border text-soil-ink-soft rounded-lg font-medium hover:bg-white/5">
                                Cancel
                            </a>
                            <button type="submit" :disabled="submitting"
                                class="px-6 py-3 bg-gradient-to-r from-soil-gold to-soil-clay text-soil-bg rounded-lg font-medium hover:-translate-y-0.5 transition-all disabled:opacity-60 disabled:cursor-not-allowed disabled:hover:translate-y-0">
                                <span x-show="!submitting">Analyze Plant</span>
                                <span x-show="submitting" x-cloak>Analyzing&hellip;</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Information Box -->
        <div class="bg-soil-accent/10 border border-soil-accent/25 rounded-xl p-6">
            <div class="flex items-start space-x-3">
                <svg class="w-6 h-6 text-soil-accent-soft flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <h4 class="font-semibold text-soil-ink mb-1">About AI Analysis</h4>
                    <p class="text-sm text-soil-ink-soft">
                        Our analysis provides <strong>estimated values</strong> based on image and location data.
                        Results should be used as guidance and verified with laboratory testing for critical decisions.
                        Confidence levels are provided with each analysis.
                    </p>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Photos are tracked entirely in the `files` array and submitted via
            // fetch() + FormData built by hand. Earlier this synced a hidden
            // <input type="file"> via the DataTransfer API instead, but that
            // requires clearing the input's native value on every pick (so
            // re-picking the same file still fires 'change'), then rebuilding
            // it — and rebuilding a FileList from Alpine-reactive File objects
            // is unreliable across browsers. Going through FormData directly
            // sidesteps that native-file-input dance altogether.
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
        </script>
    @endpush
@endsection
