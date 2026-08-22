<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-soil-accent border border-transparent rounded-lg font-semibold text-xs text-soil-bg uppercase tracking-widest hover:bg-soil-accent-soft focus:bg-soil-accent-soft active:bg-soil-accent-deep focus:outline-none focus:ring-2 focus:ring-soil-accent-soft focus:ring-offset-2 focus:ring-offset-soil-bg transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
