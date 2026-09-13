@props([
    'badge' => null,
    'title' => '',
    'description' => null,
    'align' => 'center'
])

<div class="{{ $align === 'left' ? 'text-left' : 'text-center max-w-3xl mx-auto' }} mb-14">
    @if ($badge)
        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-purple-950/60 border border-purple-800/60 text-purple-300 text-xs font-mono mb-4 shadow-sm">
            <span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>
            <span>{{ $badge }}</span>
        </div>
    @endif

    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white leading-tight">
        {!! $title !!}
    </h2>

    @if ($description)
        <p class="mt-4 text-sm sm:text-base text-zinc-400 leading-relaxed max-w-2xl {{ $align === 'left' ? '' : 'mx-auto' }}">
            {{ $description }}
        </p>
    @endif
</div>
