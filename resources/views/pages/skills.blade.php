<x-public-layout 
    title="Technical Skills &amp; Stack | M. Rakha Mughits Wijaya"
    description="Eksplorasi teknologi, framework, dan perkakas teknis yang dikuasai M. Rakha Mughits Wijaya: Laravel 11, PHP 8.3, Tailwind CSS, Alpine.js, Linux SysAdmin, dan Nginx.">

    <div class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <x-section-header 
            badge="// TECH STACK &amp; CAPABILITIES"
            title="Keahlian Teknis &amp; <span class='gradient-text'>Ekosistem Teknologi</span>"
            description="Daftar perkakas, framework, bahasa pemrograman, dan infrastruktur sistem yang saya gunakan dalam merancang platform web modern dan andal." />

        <!-- Category Grids -->
        <div class="space-y-12 mt-8">
            @foreach ($technologies as $category => $techs)
                <div class="p-8 sm:p-10 rounded-3xl bg-[#121215] border border-zinc-800/90 relative overflow-hidden">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8 pb-6 border-b border-zinc-800/80">
                        <div>
                            <span class="text-xs font-mono uppercase tracking-widest text-purple-400 font-semibold block mb-1">Domain Kategori</span>
                            <h3 class="text-2xl font-bold text-white tracking-tight">{{ $category }}</h3>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-zinc-900 border border-zinc-800 text-zinc-400 text-xs font-mono self-start sm:self-auto">
                            {{ count($techs) }} Teknologi Aktif
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($techs as $tech)
                            <div class="p-5 rounded-2xl bg-[#16161B] border border-zinc-800/80 hover:border-purple-600/40 hover:bg-[#1A1A22] transition-all duration-200 group">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="w-10 h-10 rounded-xl bg-purple-950/70 border border-purple-800/50 flex items-center justify-center font-mono font-bold text-purple-300 text-sm group-hover:scale-105 transition-transform">
                                        {{ strtoupper(substr($tech->name, 0, 2)) }}
                                    </div>
                                    @if ($tech->projects_count > 0)
                                        <span class="text-[11px] font-mono text-zinc-400 bg-zinc-900 px-2 py-0.5 rounded-md border border-zinc-800">
                                            {{ $tech->projects_count }} Proyek
                                        </span>
                                    @endif
                                </div>
                                <h4 class="text-base font-bold text-white group-hover:text-purple-300 transition-colors">
                                    {{ $tech->name }}
                                </h4>
                                <p class="text-xs text-zinc-500 font-mono mt-0.5">
                                    Slug: {{ $tech->slug }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Infrastructure & Server Administration Callout -->
        <div class="mt-16 p-8 sm:p-12 rounded-3xl bg-gradient-to-br from-[#12101C] via-[#111115] to-[#0A0A0C] border border-purple-900/40 shadow-2xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8 space-y-4">
                    <span class="px-3 py-1 rounded-full bg-purple-950/80 border border-purple-800/60 text-purple-300 text-xs font-mono">
                        // INFRASTRUCTURE FOCUS
                    </span>
                    <h3 class="text-2xl sm:text-3xl font-bold text-white">
                        Ketahanan Server &amp; Manajemen Jaringan
                    </h3>
                    <p class="text-sm text-zinc-400 leading-relaxed">
                        Sesuai dengan kurikulum Teknik Informatika di STMIK Mardira Indonesia dan pengalaman nyata di Berita Bandung Raya &amp; Inspira TV, pengelolaan web tidak hanya tentang kode melainkan juga ketersediaan sistem: konfigurasi Virtual Host Nginx, mitigasi lonjakan beban CPU/RAM, backup otomatis, serta pemantauan latensi jaringan.
                    </p>
                </div>
                <div class="lg:col-span-4 flex justify-start lg:justify-end">
                    <a href="{{ route('projects.index') }}" class="px-6 py-3.5 rounded-xl bg-purple-600 hover:bg-purple-500 text-white font-semibold text-xs transition-colors shadow-lg shadow-purple-900/40">
                        Lihat Proyek Yang Menggunakan Stack Ini &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>

</x-public-layout>
