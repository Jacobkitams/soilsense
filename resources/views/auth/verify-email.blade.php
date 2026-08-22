<x-guest-layout
    title="Verify Email"
    heading="You're almost there."
    subheading="Confirm your email address to unlock your full SoilSense workspace."
>
    <div class="mb-8">
        <h2 class="font-display text-2xl font-semibold text-soil-ink mb-2">Verify your email</h2>
        <p class="text-soil-ink-soft text-sm leading-relaxed">
            Thanks for signing up! Before getting started, could you verify your email address by clicking on the
            link we just emailed to you? If you didn't receive the email, we will gladly send you another.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-6 p-4 bg-soil-accent/10 border border-soil-accent/30 text-soil-accent-soft rounded-xl text-sm">
            A new verification link has been sent to the email address you provided during registration.
        </div>
    @endif

    <div class="flex items-center justify-between gap-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit"
                class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-soil-accent text-soil-bg font-semibold shadow-lg shadow-soil-accent/20 hover:bg-soil-accent-soft hover:-translate-y-0.5 transition focus:outline-none focus:ring-2 focus:ring-soil-accent-soft focus:ring-offset-2 focus:ring-offset-soil-bg">
                Resend verification email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm font-medium text-soil-ink-soft hover:text-soil-ink transition">
                Log out
            </button>
        </form>
    </div>
</x-guest-layout>
