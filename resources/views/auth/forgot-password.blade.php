<x-guest-layout
    title="Forgot Password"
    heading="Reset your password."
    subheading="Enter your email address and we'll send you a password reset link."
>
    <x-slot:features>
        <x-auth-feature>Secure process — the reset link expires in 60 minutes</x-auth-feature>
        <x-auth-feature>Delivered straight to your inbox</x-auth-feature>
        <x-auth-feature>Back into your account in minutes</x-auth-feature>
    </x-slot:features>

    <div class="mb-8">
        <h2 class="font-display text-2xl font-semibold text-soil-ink mb-2">Forgot password?</h2>
        <p class="text-soil-ink-soft text-sm">
            No problem. Just let us know your email address and we will email you a password reset link.
        </p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-6 p-4 bg-soil-accent/10 border border-soil-accent/30 text-soil-accent-soft rounded-xl text-sm">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-semibold text-soil-ink-soft mb-2">
                Email Address <span class="text-soil-clay">*</span>
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-xl text-soil-ink placeholder-soil-ink-dim transition focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('email') border-soil-clay @enderror"
                placeholder="you@example.com">
            @error('email')
                <p class="mt-2 text-sm text-soil-clay">{{ $message }}</p>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit"
            class="w-full inline-flex items-center justify-center px-6 py-3.5 rounded-xl bg-soil-accent text-soil-bg font-semibold shadow-lg shadow-soil-accent/20 hover:bg-soil-accent-soft hover:-translate-y-0.5 transition focus:outline-none focus:ring-2 focus:ring-soil-accent-soft focus:ring-offset-2 focus:ring-offset-soil-bg">
            Email password reset link
        </button>

        <!-- Back to Login -->
        <div class="text-center">
            <a href="{{ route('login') }}"
                class="text-sm font-medium text-soil-accent-soft hover:text-soil-accent transition">
                ← Back to login
            </a>
        </div>
    </form>
</x-guest-layout>
