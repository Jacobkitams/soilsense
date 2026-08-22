@extends('layouts.app')

@section('title', 'Profile Settings')
@section('page-title', 'Profile Settings')

@section('content')
    <div class="max-w-3xl mx-auto space-y-6">
        <!-- Profile Information -->
        <div class="bg-soil-card border border-soil-border rounded-xl p-8">
            <h3 class="text-lg font-semibold text-soil-ink mb-6">Profile Information</h3>
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PATCH')

                <!-- Current Profile Picture -->
                @if(auth()->user()->profile_picture)
                    <div class="flex items-center space-x-4">
                        <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" alt="Profile"
                            class="w-20 h-20 rounded-full object-cover">
                        <div>
                            <p class="text-sm font-medium text-soil-ink-soft">Current Profile Picture</p>
                            <p class="text-xs text-soil-ink-dim">Upload a new image to replace</p>
                        </div>
                    </div>
                @endif

                <!-- Name -->
                <div>
                    <label class="block text-sm font-semibold text-soil-ink-soft mb-2">
                        Full Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required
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
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                        class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-sm font-semibold text-soil-ink-soft mb-2">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                        class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('phone') border-red-500 @enderror">
                    @error('phone')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Profile Picture Upload -->
                <div>
                    <label class="block text-sm font-semibold text-soil-ink-soft mb-2">Profile Picture</label>
                    <input type="file" name="profile_picture" accept="image/*"
                        class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('profile_picture') border-red-500 @enderror">
                    <p class="mt-1 text-sm text-soil-ink-dim">Upload a new profile picture (optional)</p>
                    @error('profile_picture')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end">
                    <button type="submit"
                        class="px-6 py-3 bg-gradient-to-r from-soil-accent to-soil-accent-soft text-soil-bg rounded-lg font-medium hover:-translate-y-0.5 transition-all">
                        Update Profile
                    </button>
                </div>
            </form>
        </div>

        <!-- Change Password -->
        <div class="bg-soil-card border border-soil-border rounded-xl p-8">
            <h3 class="text-lg font-semibold text-soil-ink mb-6">Change Password</h3>
            <form action="{{ route('password.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Current Password -->
                <div>
                    <label class="block text-sm font-semibold text-soil-ink-soft mb-2">
                        Current Password <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="current_password" required
                        class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('current_password') border-red-500 @enderror">
                    @error('current_password')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <!-- New Password -->
                <div>
                    <label class="block text-sm font-semibold text-soil-ink-soft mb-2">
                        New Password <span class="text-red-500">*</span>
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
                        Confirm New Password <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="password_confirmation" required
                        class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-lg text-soil-ink focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent">
                </div>

                <div class="flex items-center justify-end">
                    <button type="submit"
                        class="px-6 py-3 bg-gradient-to-r from-soil-accent to-soil-accent-soft text-soil-bg rounded-lg font-medium hover:-translate-y-0.5 transition-all">
                        Change Password
                    </button>
                </div>
            </form>
        </div>

        <!-- Account Information -->
        <div class="bg-soil-card border border-soil-border rounded-xl p-8">
            <h3 class="text-lg font-semibold text-soil-ink mb-6">Account Information</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between py-3 border-b border-soil-border">
                    <div>
                        <p class="text-sm font-medium text-soil-ink-soft">Role</p>
                        <p class="text-sm text-soil-ink-dim mt-1">{{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}</p>
                    </div>
                </div>
                <div class="flex items-center justify-between py-3 border-b border-soil-border">
                    <div>
                        <p class="text-sm font-medium text-soil-ink-soft">Company</p>
                        <p class="text-sm text-soil-ink-dim mt-1">{{ auth()->user()->company->name ?? 'Not assigned' }}</p>
                    </div>
                </div>
                <div class="flex items-center justify-between py-3 border-b border-soil-border">
                    <div>
                        <p class="text-sm font-medium text-soil-ink-soft">Account Status</p>
                        <p class="text-sm text-soil-ink-dim mt-1">{{ ucfirst(auth()->user()->status) }}</p>
                    </div>
                </div>
                <div class="flex items-center justify-between py-3">
                    <div>
                        <p class="text-sm font-medium text-soil-ink-soft">Member Since</p>
                        <p class="text-sm text-soil-ink-dim mt-1">{{ auth()->user()->created_at->format('F d, Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
