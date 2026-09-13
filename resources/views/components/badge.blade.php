@props([
    'variant' => 'purple', // purple, zinc, green, blue
    'size' => 'md',       // sm, md, lg
])

@php
    $variants = [
        'purple' => 'bg-purple-950/70 text-purple-300 border-purple-800/60',
        'zinc' => 'bg-zinc-900 text-zinc-300 border-zinc-800',
        'green' => 'bg-emerald-950/70 text-emerald-300 border-emerald-800/60',
        'blue' => 'bg-blue-950/70 text-blue-300 border-blue-800/60',
    ];

    $sizes = [
        'sm' => 'px-2 py-0.5 text-[10px]',
        'md' => 'px-2.5 py-1 text-xs',
        'lg' => 'px-3 py-1.5 text-sm',
    ];

    $classes = 'inline-flex items-center font-medium rounded-lg border font-mono ' . ($variants[$variant] ?? $variants['purple']) . ' ' . ($sizes[$size] ?? $sizes['md']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
