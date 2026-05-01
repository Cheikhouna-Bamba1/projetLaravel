@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-bold text-xs uppercase tracking-widest text-charcoal/70 ml-1']) }}>
    {{ $value ?? $slot }}
</label>
