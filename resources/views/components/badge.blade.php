@props([
    'variant' => 'purple', // purple, zinc, green, blue
    'size' => 'md',       // sm, md, lg
])

@php
    $variants = [
        'purple' => 'bg-purple-50 text-purple-700 border-purple-200',
        'zinc' => 'bg-zinc-100 text-zinc-700 border-zinc-200',
        'green' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'blue' => 'bg-blue-50 text-blue-700 border-blue-200',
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
