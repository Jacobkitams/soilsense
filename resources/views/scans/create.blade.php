@extends('layouts.app')

@section('title', 'Create Scan')
@section('page-title', 'Create New Scan')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Scan Type Selection -->
        <div class="bg-soil-card border border-soil-border rounded-xl p-8">
            <h2 class="text-2xl font-bold text-soil-ink mb-6">Choose Scan Type</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6" x-data="{ scanType: 'soil', soilPreview: null }">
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
                        class="space-y-6">
                        @csrf

                        <div>
                            <label class="block text-sm font-semibold text-soil-ink-soft mb-2">
                                Upload Soil Image <span class="text-red-500">*</span>
                            </label>
                            <input type="file" name="image" accept="image/*" required
                                @change="soilPreview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null"
                                class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('image') border-red-500 @enderror">
                            <p class="mt-2 text-sm text-soil-ink-dim">Upload a clear image of the soil. GPS data will be
                                extracted if available.</p>
                            @error('image')
                                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror

                            <!-- Image Preview -->
                            <div x-show="soilPreview" x-cloak class="mt-4">
                                <img :src="soilPreview" alt="Soil image preview"
                                    class="w-full max-h-64 object-cover rounded-lg border border-soil-border">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-soil-ink-soft mb-2">Latitude (Optional)</label>
                                <input type="number" step="any" name="device_latitude" placeholder="e.g., 40.7128"
                                    class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-soil-ink-soft mb-2">Longitude (Optional)</label>
                                <input type="number" step="any" name="device_longitude" placeholder="e.g., -74.0060"
                                    class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent">
                            </div>
                        </div>

                        <div class="flex items-center justify-end space-x-4 pt-4">
                            <a href="{{ route('dashboard') }}"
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

                <!-- Plant Scan Form -->
                <div x-show="scanType === 'plant'" x-cloak class="col-span-2 mt-6">
                    <form action="{{ route('plant-scans.store') }}" method="POST" enctype="multipart/form-data"
                        class="space-y-6" x-data="plantImagePicker()"
                        @submit="if (files.length === 0) { $event.preventDefault(); error = 'Please add at least one photo.'; }">
                        @csrf

                        <div>
                            <label class="block text-sm font-semibold text-soil-ink-soft mb-2">
                                Plant Photos — up to 3 <span class="text-red-500">*</span>
                            </label>
                            <input type="file" x-ref="fileInput" name="images[]" accept="image/*" multiple class="hidden"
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
                            <label class="block text-sm font-semibold text-soil-ink-soft mb-2">Plant Type (Optional)</label>
                            <input type="text" name="plant_type" placeholder="e.g., Tomato, Wheat, Corn"
                                class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent">
                            <p class="mt-2 text-sm text-soil-ink-dim">Leave blank to let the AI identify the species from the photo — it also double-checks your answer against the image either way.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-soil-ink-soft mb-2">Plant Label (Optional)</label>
                            <input type="text" name="plant_label" placeholder="e.g., Balcony tomato #1"
                                class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent">
                            <p class="mt-2 text-sm text-soil-ink-dim">Give it a name to track this specific plant across future scans and see whether it's improving over time.</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-soil-ink-soft mb-2">Latitude (Optional)</label>
                                <input type="number" step="any" name="latitude" placeholder="e.g., 40.7128"
                                    class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-soil-ink-soft mb-2">Longitude (Optional)</label>
                                <input type="number" step="any" name="longitude" placeholder="e.g., -74.0060"
                                    class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent">
                            </div>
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
                            <button type="submit"
                                class="px-6 py-3 bg-gradient-to-r from-soil-gold to-soil-clay text-soil-bg rounded-lg font-medium hover:-translate-y-0.5 transition-all">
                                Analyze Plant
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
            function plantImagePicker() {
                return {
                    files: [],
                    error: '',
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
                        this.syncInput();
                    },
                    removeFile(index) {
                        URL.revokeObjectURL(this.files[index].__url);
                        this.files.splice(index, 1);
                        this.error = '';
                        this.syncInput();
                    },
                    syncInput() {
                        const dt = new DataTransfer();
                        this.files.forEach(f => dt.items.add(f));
                        this.$refs.fileInput.files = dt.files;
                    },
                };
            }
        </script>
    @endpush
@endsection
