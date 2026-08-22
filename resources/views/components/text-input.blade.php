@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-soil-bg-alt border-soil-border text-soil-ink placeholder-soil-ink-dim focus:border-soil-accent focus:ring-soil-accent rounded-lg']) }}>
