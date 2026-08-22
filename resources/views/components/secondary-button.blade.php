<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 bg-soil-bg-alt border border-soil-border rounded-lg font-semibold text-xs text-soil-ink-soft uppercase tracking-widest hover:bg-white/5 hover:text-soil-ink focus:outline-none focus:ring-2 focus:ring-soil-accent focus:ring-offset-2 focus:ring-offset-soil-bg disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
