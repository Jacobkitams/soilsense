<x-guest-layout
    title="Reset Password"
    heading="Choose a new password."
    subheading="Pick something strong and memorable — you'll use it every time you sign back in."
>
    <div class="mb-8">
        <h2 class="font-display text-2xl font-semibold text-soil-ink mb-2">Reset password</h2>
        <p class="text-soil-ink-soft text-sm">Enter a new password for your account</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-semibold text-soil-ink-soft mb-2">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-xl text-soil-ink placeholder-soil-ink-dim transition focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('email') border-soil-clay @enderror">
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

        <div class="flex justify-end pt-2">
            <button type="submit"
                class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-soil-accent text-soil-bg font-semibold shadow-lg shadow-soil-accent/20 hover:bg-soil-accent-soft hover:-translate-y-0.5 transition focus:outline-none focus:ring-2 focus:ring-soil-accent-soft focus:ring-offset-2 focus:ring-offset-soil-bg">
                Reset password
            </button>
        </div>
    </form>
</x-guest-layout>
