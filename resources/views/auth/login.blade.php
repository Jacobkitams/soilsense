<x-guest-layout
    title="Sign In"
    heading="Smart agriculture, data-driven decisions."
    subheading="Analyze soil conditions and plant health with AI-powered insights. Make informed decisions for sustainable farming."
>
    <x-slot:features>
        <x-auth-feature>AI-powered soil analysis — instant N, P, K, and moisture estimates</x-auth-feature>
        <x-auth-feature>Plant health detection with treatment recommendations</x-auth-feature>
        <x-auth-feature>GPS-verified tracking for every scan</x-auth-feature>
    </x-slot:features>

    <div class="mb-8">
        <h2 class="font-display text-2xl font-semibold text-soil-ink mb-2">Welcome back</h2>
        <p class="text-soil-ink-soft text-sm">Sign in to your account to continue</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-6 p-4 bg-soil-accent/10 border border-soil-accent/30 text-soil-accent-soft rounded-xl text-sm">
            {{ session('status') }}
        </div>
    @endif

    <!-- Form -->
    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Field -->
        <div>
            <label for="email" class="block text-sm font-semibold text-soil-ink-soft mb-2">
                Email Address
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                autocomplete="username"
                class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-xl text-soil-ink placeholder-soil-ink-dim transition focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('email') border-soil-clay @enderror"
                placeholder="you@company.com">
            @error('email')
                <p class="mt-2 text-sm text-soil-clay">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password Field -->
        <div>
            <label for="password" class="block text-sm font-semibold text-soil-ink-soft mb-2">
                Password
            </label>
            <input id="password" type="password" name="password" required
                autocomplete="current-password"
                class="w-full px-4 py-3 bg-soil-bg-alt border border-soil-border rounded-xl text-soil-ink placeholder-soil-ink-dim transition focus:outline-none focus:ring-2 focus:ring-soil-accent focus:border-soil-accent @error('password') border-soil-clay @enderror"
                placeholder="Enter your password">
            @error('password')
                <p class="mt-2 text-sm text-soil-clay">{{ $message }}</p>
            @enderror
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between">
            <label class="flex items-center">
                <input type="checkbox" name="remember"
                    class="w-4 h-4 rounded border-soil-border bg-soil-bg-alt text-soil-accent focus:ring-soil-accent focus:ring-2 focus:ring-offset-0">
                <span class="ml-2 text-sm text-soil-ink-soft">Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                    class="text-sm font-medium text-soil-accent-soft hover:text-soil-accent transition">
                    Forgot password?
                </a>
            @endif
        </div>

        <!-- Submit Button -->
        <button type="submit"
            class="w-full inline-flex items-center justify-center px-6 py-3.5 rounded-xl bg-soil-accent text-soil-bg font-semibold shadow-lg shadow-soil-accent/20 hover:bg-soil-accent-soft hover:-translate-y-0.5 transition focus:outline-none focus:ring-2 focus:ring-soil-accent-soft focus:ring-offset-2 focus:ring-offset-soil-bg">
            Sign In
        </button>
    </form>

    <!-- Footer -->
    <div class="mt-8 text-center">
        <p class="text-sm text-soil-ink-soft">
            Don't have an account?
            <a href="mailto:princempunga422@gmail.com?subject=Account Access Request&body=Hello, I would like to request access to the SoilSense platform."
                class="font-medium text-soil-accent-soft hover:text-soil-accent transition">
                Contact your administrator
            </a>
        </p>
    </div>

    @push('scripts')
        <script>
            // Copy email to clipboard when contact link is clicked
            document.addEventListener('DOMContentLoaded', function () {
                const contactLink = document.querySelector('a[href^="mailto:"]');
                if (contactLink) {
                    contactLink.addEventListener('click', function (e) {
                        e.preventDefault();
                        const email = 'princempunga422@gmail.com';

                        navigator.clipboard.writeText(email).then(function () {
                            const originalText = contactLink.textContent;
                            contactLink.textContent = '✓ Email copied!';
                            contactLink.style.color = '';
                            contactLink.classList.add('text-soil-accent-soft');

                            setTimeout(function () {
                                contactLink.textContent = originalText;
                            }, 2000);
                        }).catch(function () {
                            alert('Administrator Email: ' + email + '\n\nPlease copy this email address to contact your administrator.');
                        });
                    });
                }
            });
        </script>
    @endpush
</x-guest-layout>
