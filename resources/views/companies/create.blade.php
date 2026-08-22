@extends('layouts.app')

@section('title', 'Create Company')
@section('page-title', 'Create New Company')

@section('breadcrumb')
    <li><a href="{{ route('dashboard') }}" class="hover:text-soil-ink">Dashboard</a></li>
    <li><span class="mx-2">/</span></li>
    <li><a href="{{ route('companies.index') }}" class="hover:text-soil-ink">Companies</a></li>
    <li><span class="mx-2">/</span></li>
    <li class="text-soil-ink">Create</li>
@endsection

@section('content')
    <div class="max-w-3xl">
        <div class="bg-soil-card border border-soil-border rounded-xl p-8">
            <form action="{{ route('companies.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="space-y-6">
                    <!-- Company Name -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-soil-ink-soft mb-2">
                            Company Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                            class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink placeholder-soil-ink-dim focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('name') border-red-500 @enderror"
                            placeholder="Enter company name">
                        @error('name')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-soil-ink-soft mb-2">
                            Email Address
                        </label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                            class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink placeholder-soil-ink-dim focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('email') border-red-500 @enderror"
                            placeholder="company@example.com">
                        @error('email')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-soil-ink-soft mb-2">
                            Phone Number
                        </label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                            class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink placeholder-soil-ink-dim focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('phone') border-red-500 @enderror"
                            placeholder="+1 (555) 000-0000">
                        @error('phone')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div>
                        <label for="address" class="block text-sm font-semibold text-soil-ink-soft mb-2">
                            Address
                        </label>
                        <textarea name="address" id="address" rows="3"
                            class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink placeholder-soil-ink-dim focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('address') border-red-500 @enderror"
                            placeholder="Enter company address">{{ old('address') }}</textarea>
                        @error('address')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Logo Upload -->
                    <div>
                        <label for="logo" class="block text-sm font-semibold text-soil-ink-soft mb-2">
                            Company Logo
                        </label>
                        <input type="file" name="logo" id="logo" accept="image/*"
                            class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('logo') border-red-500 @enderror">
                        <p class="mt-1 text-sm text-soil-ink-dim">PNG, JPG up to 2MB</p>
                        @error('logo')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end space-x-4 mt-8 pt-6 border-t border-soil-border">
                    <a href="{{ route('companies.index') }}"
                        class="px-6 py-3 border border-soil-border text-soil-ink-soft rounded-lg font-medium hover:bg-white/5 transition-colors">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-6 py-3 bg-gradient-to-r from-soil-accent to-soil-accent-soft text-soil-bg rounded-lg font-medium hover:-translate-y-0.5 transition-all">
                        Create Company
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
