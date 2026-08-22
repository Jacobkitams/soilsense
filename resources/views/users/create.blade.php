@extends('layouts.app')

@section('title', 'Create User')
@section('page-title', 'Create New User')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="bg-soil-card border border-soil-border rounded-xl p-8">
            <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Name -->
                <div>
                    <label class="block text-sm font-semibold text-soil-ink-soft mb-2">
                        Full Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-semibold text-soil-ink-soft mb-2">
                        Email Address <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-semibold text-soil-ink-soft mb-2">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('password') border-red-500 @enderror">
                    @error('password')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-sm font-semibold text-soil-ink-soft mb-2">
                        Confirm Password <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="password_confirmation" required
                        class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent">
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-sm font-semibold text-soil-ink-soft mb-2">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                        class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('phone') border-red-500 @enderror">
                    @error('phone')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                @if(isset($roles) && count($roles) > 0)
                    <!-- Role -->
                    <div>
                        <label class="block text-sm font-semibold text-soil-ink-soft mb-2">
                            Role <span class="text-red-500">*</span>
                        </label>
                        <select name="role" required
                            class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('role') border-red-500 @enderror">
                            <option value="">Select Role</option>
                            @foreach($roles as $role)
                                <option value="{{ $role }}" {{ old('role') === $role ? 'selected' : '' }}>
                                    {{ ucfirst(str_replace('_', ' ', $role)) }}
                                </option>
                            @endforeach
                        </select>
                        @error('role')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                @if(isset($companies) && $companies)
                    <!-- Company -->
                    <div>
                        <label class="block text-sm font-semibold text-soil-ink-soft mb-2">
                            Company <span class="text-red-500">*</span>
                        </label>
                        <select name="company_id" required
                            class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('company_id') border-red-500 @enderror">
                            <option value="">Select Company</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}" {{ old('company_id') == $company->id ? 'selected' : '' }}>
                                    {{ $company->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('company_id')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                <!-- Profile Picture -->
                <div>
                    <label class="block text-sm font-semibold text-soil-ink-soft mb-2">Profile Picture</label>
                    <input type="file" name="profile_picture" accept="image/*"
                        class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('profile_picture') border-red-500 @enderror">
                    <p class="mt-1 text-sm text-soil-ink-dim">Optional. Upload a profile picture (JPEG, PNG, JPG)</p>
                    @error('profile_picture')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end space-x-4 pt-4">
                    <a href="{{ route('users.index') }}"
                        class="px-6 py-3 border border-soil-border text-soil-ink-soft rounded-lg font-medium hover:bg-white/5">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-6 py-3 bg-gradient-to-r from-soil-accent to-soil-accent-soft text-soil-bg rounded-lg font-medium hover:-translate-y-0.5 transition-all">
                        Create User
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
