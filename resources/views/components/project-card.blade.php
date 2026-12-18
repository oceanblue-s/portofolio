@props(['project'])

<div class="group relative flex flex-col bg-white border border-zinc-200 hover:border-purple-400 rounded-2xl overflow-hidden transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl hover:shadow-purple-100/80 shadow-sm">
    <!-- Project Card Header / Preview Area -->
    <div class="relative h-48 sm:h-52 bg-gradient-to-br from-zinc-50 via-purple-50/40 to-zinc-100 overflow-hidden flex items-center justify-center p-6 border-b border-zinc-200">
        <!-- Ambient decorative pattern -->
        <div class="absolute inset-0 opacity-25 bg-[radial-gradient(#7e3fa2_1px,transparent_1px)] [background-size:16px_16px]"></div>
        
        @if ($project->hero_image)
            <img src="{{ asset('storage/' . $project->hero_image) }}" 
                 alt="{{ $project->title }}" 
                 loading="lazy" 
                 class="absolute inset-0 w-full h-full object-cover object-top transition duration-500 group-hover:scale-105">
        @else
            <!-- Stylish Fallback Preview Container -->
            <div class="w-full h-full rounded-xl border border-zinc-200 bg-white/95 backdrop-blur-sm p-4 flex flex-col justify-between relative z-10 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-red-400/80"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-400/80"></span>
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400/80"></span>
                    </div>
                    <span class="text-[10px] font-mono text-zinc-600 bg-zinc-100 px-2 py-0.5 rounded-md border border-zinc-200">
                        {{ $project->category->name ?? 'Web System' }}
                    </span>
                </div>
                <div class="py-2">
                    <div class="text-base font-bold text-zinc-900 tracking-tight flex items-center gap-1.5 group-hover:text-purple-700 transition-colors">
                        {{ $project->title }}
                    </div>
                    <div class="text-[11px] text-zinc-500 font-mono mt-0.5 truncate">
                        {{ $project->website_url ?? 'Internal Platform' }}
                    </div>
                </div>
                <div class="flex items-center justify-between text-[11px] text-zinc-500 pt-2 border-t border-zinc-100">
                    <span class="flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-purple-600"></span>
                        {{ $project->role }}
                    </span>
                    <span class="font-mono text-[10px] text-purple-700 font-semibold">#0{{ $project->sort_order }}</span>
                </div>
            </div>
        @endif

        <!-- Category Pill Badge -->
        <div class="absolute top-3 right-3 z-20">
            <span class="px-2.5 py-1 text-[11px] font-medium tracking-wide rounded-lg bg-white/95 text-purple-700 border border-purple-200 backdrop-blur-md shadow-sm">
                {{ $project->category->name }}
            </span>
        </div>
    </div>

    <!-- Project Body -->
    <div class="p-6 flex flex-col flex-grow">
        <!-- Title & Role -->
        <div class="mb-3">
            <h3 class="text-lg font-bold text-zinc-900 group-hover:text-purple-700 transition-colors tracking-tight line-clamp-1">
                <a href="{{ route('projects.show', $project->slug) }}" class="focus:outline-none">
                    {{ $project->title }}
                </a>
            </h3>
            <p class="text-xs text-purple-700 font-medium mt-1 flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span>Role: {{ $project->role }}</span>
            </p>
        </div>

        <!-- Short Description -->
        <p class="text-xs text-zinc-600 leading-relaxed line-clamp-3 mb-5 flex-grow">
            {{ $project->short_description }}
        </p>

        <!-- Tech Stack Tags -->
        <div class="flex flex-wrap gap-1.5 mb-6">
            @foreach ($project->technologies->take(4) as $tech)
                <span class="px-2 py-0.5 text-[11px] font-mono bg-zinc-100 border border-zinc-200 text-zinc-700 rounded-md">
                    {{ $tech->name }}
                </span>
            @endforeach
            @if ($project->technologies->count() > 4)
                <span class="px-1.5 py-0.5 text-[10px] font-mono bg-zinc-50 border border-zinc-200 text-zinc-500 rounded-md">
                    +{{ $project->technologies->count() - 4 }}
                </span>
            @endif
        </div>

        <!-- Action Buttons -->
        <div class="pt-4 border-t border-zinc-100 flex items-center justify-between gap-3 mt-auto">
            <a href="{{ route('projects.show', $project->slug) }}" 
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-zinc-800 bg-zinc-100 hover:bg-purple-50 hover:text-purple-700 border border-zinc-200 hover:border-purple-300 px-3.5 py-2 rounded-xl transition duration-200">
                <span>Lihat Detail</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>

            @if ($project->website_url)
                <a href="{{ $project->website_url }}" 
                   target="_blank" 
                   rel="noopener noreferrer" 
                   class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-500 hover:text-purple-700 hover:underline transition duration-200">
                    <span>Visit Website</span>
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            @endif
        </div>
    </div>
</div>
