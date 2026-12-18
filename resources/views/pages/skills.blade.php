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
                <div class="p-8 sm:p-10 rounded-3xl bg-white border border-zinc-200 shadow-sm relative overflow-hidden">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8 pb-6 border-b border-zinc-100">
                        <div>
                            <span class="text-xs font-mono uppercase tracking-widest text-purple-700 font-semibold block mb-1">Domain Kategori</span>
                            <h3 class="text-2xl font-bold text-zinc-900 tracking-tight">{{ $category }}</h3>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-zinc-100 border border-zinc-200 text-zinc-600 text-xs font-mono self-start sm:self-auto">
                            {{ count($techs) }} Teknologi Aktif
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($techs as $tech)
                            <div class="p-5 rounded-2xl bg-zinc-50 border border-zinc-200 hover:border-purple-400 hover:bg-white hover:shadow-md transition-all duration-200 group">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="w-10 h-10 rounded-xl bg-purple-50 border border-purple-200 flex items-center justify-center font-mono font-bold text-purple-700 text-sm group-hover:scale-105 transition-transform">
                                        {{ strtoupper(substr($tech->name, 0, 2)) }}
                                    </div>
                                    @if ($tech->projects_count > 0)
                                        <span class="text-[11px] font-mono text-zinc-600 bg-white px-2 py-0.5 rounded-md border border-zinc-200">
                                            {{ $tech->projects_count }} Proyek
                                        </span>
                                    @endif
                                </div>
                                <h4 class="text-base font-bold text-zinc-900 group-hover:text-purple-700 transition-colors">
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
        <div class="mt-16 p-8 sm:p-12 rounded-3xl bg-gradient-to-br from-purple-50 via-white to-indigo-50 border border-purple-200 shadow-lg shadow-purple-100/50">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8 space-y-4">
                    <span class="px-3 py-1 rounded-full bg-purple-100 border border-purple-200 text-purple-700 text-xs font-mono">
                        // INFRASTRUCTURE FOCUS
                    </span>
                    <h3 class="text-2xl sm:text-3xl font-bold text-zinc-900">
                        Ketahanan Server &amp; Manajemen Jaringan
                    </h3>
                    <p class="text-sm text-zinc-600 leading-relaxed">
                        Sesuai dengan kurikulum Teknik Informatika di STMIK Mardira Indonesia dan pengalaman nyata di Berita Bandung Raya &amp; Inspira TV, pengelolaan web tidak hanya tentang kode melainkan juga ketersediaan sistem: konfigurasi Virtual Host Nginx, mitigasi lonjakan beban CPU/RAM, backup otomatis, serta pemantauan latensi jaringan.
                    </p>
                </div>
                <div class="lg:col-span-4 flex justify-start lg:justify-end">
                    <a href="{{ route('projects.index') }}" class="px-6 py-3.5 rounded-xl bg-purple-700 hover:bg-purple-600 text-white font-semibold text-xs transition-colors shadow-md shadow-purple-200">
                        Lihat Proyek Yang Menggunakan Stack Ini &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>

</x-public-layout>
