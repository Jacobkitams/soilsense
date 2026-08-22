<x-guest-layout
    title="Register"
    heading="Smart agriculture, data-driven decisions."
    subheading="Create an account to start turning soil and plant photos into GPS-verified, AI-assisted insights."
>
    <x-slot:features>
        <x-auth-feature>Multi-company workspace with role-based access</x-auth-feature>
        <x-auth-feature>AI-assisted soil &amp; plant scans</x-auth-feature>
        <x-auth-feature>Full activity history for your whole team</x-auth-feature>
    </x-slot:features>

    <div class="mb-8">
        <h2 class="font-display text-2xl font-semibold text-soil-ink mb-2">Create your account</h2>
        <p class="text-soil-ink-soft text-sm">Get started with SoilSense in a minute</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-semibold text-soil-ink-soft mb-2">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-xl text-soil-ink placeholder-soil-ink-dim transition focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('name') border-soil-clay @enderror"
                placeholder="Your full name">
            @error('name')
                <p class="mt-2 text-sm text-soil-clay">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-semibold text-soil-ink-soft mb-2">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-xl text-soil-ink placeholder-soil-ink-dim transition focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('email') border-soil-clay @enderror"
                placeholder="you@company.com">
            @error('email')
                <p class="mt-2 text-sm text-soil-clay">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-semibold text-soil-ink-soft mb-2">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-xl text-soil-ink placeholder-soil-ink-dim transition focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('password') border-soil-clay @enderror">
            @error('password')
                <p class="mt-2 text-sm text-soil-clay">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-soil-ink-soft mb-2">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-xl text-soil-ink placeholder-soil-ink-dim transition focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('password_confirmation') border-soil-clay @enderror">
            @error('password_confirmation')
                <p class="mt-2 text-sm text-soil-clay">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between pt-2">
            <a href="{{ route('login') }}" class="text-sm font-medium text-soil-accent-soft hover:text-soil-accent transition">
                Already registered?
            </a>

            <button type="submit"
                class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-soil-accent text-soil-bg font-semibold shadow-lg shadow-soil-accent/20 hover:bg-soil-accent-soft hover:-translate-y-0.5 transition focus:outline-none focus:ring-2 focus:ring-soil-accent-soft focus:ring-offset-2 focus:ring-offset-soil-bg">
                Register
            </button>
        </div>
    </form>
</x-guest-layout>
