<x-public-layout 
    title="Digital Projects Showcase | M. Rakha Mughits Wijaya"
    description="Eksplorasi 9 platform digital dan website yang dikembangkan dan dikelola oleh M. Rakha Mughits Wijaya: Berita Bandung Raya, Inspira TV, Sentra Garuda, Petikhasil, dan lainnya.">

    <div class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <x-section-header 
            badge="// DIGITAL SHOWCASE"
            title="Daftar Platform &amp; <span class='gradient-text'>Proyek Digital</span>"
            description="Showcase lengkap platform web media berita, enterprise management system, agritech, dan penyiaran interaktif yang dikelola dengan performa tinggi." />

        <!-- Search & Category Filters -->
        <div class="mb-12 space-y-6">
            <!-- Search & Filter Form -->
            <form action="{{ route('projects.index') }}" method="GET" class="flex flex-col md:flex-row items-center justify-between gap-4 bg-[#121215] p-3 sm:p-4 rounded-2xl border border-zinc-800/80 shadow-xl">
                <!-- Search Box -->
                <div class="relative w-full md:w-96">
                    <svg class="w-4 h-4 text-zinc-500 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" 
                           name="q" 
                           value="{{ request('q') }}" 
                           placeholder="Cari proyek, teknologi, atau peran..." 
                           class="w-full bg-[#18181C] border border-zinc-700/60 rounded-xl pl-10 pr-4 py-2 text-xs sm:text-sm text-white placeholder-zinc-500 focus:outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500 transition">
                    @if (request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                </div>

                <div class="flex items-center gap-2 w-full md:w-auto justify-end">
                    @if (request('q') || request('category'))
                        <a href="{{ route('projects.index') }}" class="px-3.5 py-2 text-xs font-mono text-zinc-400 hover:text-white bg-zinc-800/60 hover:bg-zinc-800 rounded-xl transition">
                            Reset Filter
                        </a>
                    @endif
                    <button type="submit" class="px-5 py-2 text-xs font-semibold text-white bg-purple-700 hover:bg-purple-600 rounded-xl transition shadow-md shadow-purple-900/30">
                        Cari Proyek
                    </button>
                </div>
            </form>

            <!-- Category Pills -->
            <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none">
                <a href="{{ route('projects.index', array_filter(['q' => request('q')])) }}" 
                   class="px-4 py-2 rounded-xl text-xs font-medium whitespace-nowrap transition-all {{ !request('category') ? 'bg-purple-600 text-white shadow-lg shadow-purple-900/40' : 'bg-[#141418] text-zinc-400 hover:text-white border border-zinc-800' }}">
                    Semua Kategori ({{ $projects->total() }})
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('projects.index', array_filter(['category' => $cat->slug, 'q' => request('q')])) }}" 
                       class="px-4 py-2 rounded-xl text-xs font-medium whitespace-nowrap transition-all {{ request('category') === $cat->slug ? 'bg-purple-600 text-white shadow-lg shadow-purple-900/40' : 'bg-[#141418] text-zinc-400 hover:text-white border border-zinc-800' }}">
                        {{ $cat->name }} ({{ $cat->projects_count }})
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Projects Grid -->
        @if ($projects->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($projects as $project)
                    <x-project-card :project="$project" />
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-16">
                {{ $projects->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="p-16 rounded-3xl bg-[#121215] border border-zinc-800 text-center space-y-4 max-w-lg mx-auto my-12">
                <div class="w-12 h-12 rounded-2xl bg-zinc-800/80 text-zinc-400 flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-white">Tidak ada proyek yang sesuai</h3>
                <p class="text-xs text-zinc-400 leading-relaxed">
                    Tidak ditemukan proyek dengan kata kunci atau filter kategori yang dipilih. Silakan reset filter untuk melihat seluruh proyek.
                </p>
                <a href="{{ route('projects.index') }}" class="inline-block px-5 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-500 text-white text-xs font-semibold transition">
                    Lihat Semua Proyek
                </a>
            </div>
        @endif
    </div>

</x-public-layout>
