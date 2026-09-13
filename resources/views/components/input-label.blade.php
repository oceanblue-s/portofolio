@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-xs tracking-wider uppercase text-zinc-300 mb-1.5']) }}>
    {{ $value ?? $slot }}
</label>
