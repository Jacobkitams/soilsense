<x-guest-layout
    title="Confirm Password"
    heading="Confirm it's you."
    subheading="This is a secure area of SoilSense — we just need to double-check your password."
>
    <div class="mb-8">
        <h2 class="font-display text-2xl font-semibold text-soil-ink mb-2">Confirm password</h2>
        <p class="text-soil-ink-soft text-sm leading-relaxed">
            This is a secure area of the application. Please confirm your password before continuing.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-semibold text-soil-ink-soft mb-2">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" autofocus
                class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-xl text-soil-ink placeholder-soil-ink-dim transition focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('password') border-soil-clay @enderror">
            @error('password')
                <p class="mt-2 text-sm text-soil-clay">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit"
                class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-soil-accent text-soil-bg font-semibold shadow-lg shadow-soil-accent/20 hover:bg-soil-accent-soft hover:-translate-y-0.5 transition focus:outline-none focus:ring-2 focus:ring-soil-accent-soft focus:ring-offset-2 focus:ring-offset-soil-bg">
                Confirm
            </button>
        </div>
    </form>
</x-guest-layout>
