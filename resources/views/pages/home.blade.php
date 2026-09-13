<x-public-layout 
    title="M. Rakha Mughits Wijaya | Full-Stack Web Developer & Digital Technology Professional"
    description="Portofolio resmi M. Rakha Mughits Wijaya. Menampilkan 9 proyek showcase digital, keahlian Laravel 11, administrasi server Linux, dan manajemen platform media.">

    <!-- HERO SECTION -->
    <section class="relative pt-12 pb-20 md:pt-20 md:pb-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-4xl mx-auto text-center space-y-8">
                <!-- Status Badge -->
                <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-[#141418] border border-purple-800/40 text-xs font-mono text-purple-300 shadow-xl shadow-purple-950/20 backdrop-blur-md">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                    <span class="w-2 h-2 rounded-full bg-emerald-400 -ml-4.5"></span>
                    <span>Full-Stack Web Developer &amp; Digital Technology Professional</span>
                </div>

                <!-- Main Headline -->
                <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold tracking-tight text-white leading-[1.15]">
                    Membangun Platform Web Handal &amp; <span class="gradient-text">Infrastruktur Digital Modern</span>.
                </h1>

                <!-- Profile Summary -->
                <p class="text-base sm:text-lg text-zinc-400 max-w-2xl mx-auto leading-relaxed">
                    Halo, saya <span class="text-white font-semibold">M. Rakha Mughits Wijaya</span>. Mahasiswa Teknik Informatika di <span class="text-zinc-200">STMIK Mardira Indonesia</span> yang berfokus pada rekayasa aplikasi web berskala, manajemen sistem informasi, dan administrasi server platform media digital.
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
                    <a href="{{ route('projects.index') }}" 
                       class="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-2xl bg-gradient-to-r from-purple-700 via-purple-600 to-indigo-700 hover:from-purple-600 hover:to-indigo-600 text-white font-semibold text-sm shadow-xl shadow-purple-900/40 hover:shadow-purple-900/60 hover:scale-[1.02] active:scale-[0.98] transition-all duration-200">
                        <span>Lihat Showcase Proyek</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </a>

                    <a href="{{ route('contact') }}" 
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-[#151518] hover:bg-[#1C1C22] text-zinc-300 hover:text-white font-semibold text-sm border border-zinc-800 hover:border-zinc-700 transition-all duration-200">
                        <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Hubungi Saya</span>
                    </a>

                    <a href="#about-snapshot" 
                       class="inline-flex items-center gap-2 px-5 py-3.5 rounded-2xl text-xs font-mono text-zinc-400 hover:text-purple-300 transition-colors">
                        <span>Tentang Rakha &darr;</span>
                    </a>
                </div>

                <!-- Stats Highlights -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-12 max-w-3xl mx-auto border-t border-zinc-800/80">
                    <div class="p-4 rounded-2xl bg-[#111114] border border-zinc-800/60 text-center">
                        <div class="text-2xl sm:text-3xl font-extrabold text-white font-mono">9+</div>
                        <div class="text-xs text-zinc-400 mt-1">Platform Showcase</div>
                    </div>
                    <div class="p-4 rounded-2xl bg-[#111114] border border-zinc-800/60 text-center">
                        <div class="text-2xl sm:text-3xl font-extrabold text-purple-400 font-mono">100%</div>
                        <div class="text-xs text-zinc-400 mt-1">Laravel 11 &amp; Modern</div>
                    </div>
                    <div class="p-4 rounded-2xl bg-[#111114] border border-zinc-800/60 text-center">
                        <div class="text-2xl sm:text-3xl font-extrabold text-white font-mono">2023+</div>
                        <div class="text-xs text-zinc-400 mt-1">Teknik Informatika</div>
                    </div>
                    <div class="p-4 rounded-2xl bg-[#111114] border border-zinc-800/60 text-center">
                        <div class="text-2xl sm:text-3xl font-extrabold text-emerald-400 font-mono">High</div>
                        <div class="text-xs text-zinc-400 mt-1">Availability &amp; Uptime</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT SNAPSHOT SECTION -->
    <section id="about-snapshot" class="py-20 border-t border-zinc-900 bg-[#0C0C0E] relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Left Column: Story -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-purple-950/60 border border-purple-800/50 text-purple-300 text-xs font-mono">
                        <span>// PROFIL &amp; LATAR BELAKANG</span>
                    </div>

                    <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                        Menggabungkan Keahlian <span class="gradient-text">Software Engineering</span> dan <span class="gradient-text">System Administration</span>.
                    </h2>

                    <p class="text-sm sm:text-base text-zinc-400 leading-relaxed">
                        Sebagai mahasiswa Teknik Informatika di <strong>STMIK Mardira Indonesia</strong> (sejak 2023), saya memadukan teori komputasi akademis dengan penerapan riil di industri media digital dan pengembangan perangkat lunak.
                    </p>

                    <p class="text-sm sm:text-base text-zinc-400 leading-relaxed">
                        Fokus utama saya mencakup manajemen sistem informasi, administrasi jaringan komputer, arsitektur server Linux/Nginx, serta pengembangan aplikasi web berbasis <strong>Laravel</strong> yang aman, cepat, dan siap menghadapi beban lalu lintas data yang intensif.
                    </p>

                    <!-- Key Pillars -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4">
                        <div class="p-4 rounded-xl bg-[#141418] border border-zinc-800 flex items-start gap-3.5">
                            <div class="p-2 rounded-lg bg-purple-950/70 border border-purple-800/60 text-purple-400 shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-semibold text-white">Full-Stack Development</h4>
                                <p class="text-xs text-zinc-400 mt-1">Laravel 11, Blade, Tailwind CSS, Alpine.js, &amp; MySQL.</p>
                            </div>
                        </div>

                        <div class="p-4 rounded-xl bg-[#141418] border border-zinc-800 flex items-start gap-3.5">
                            <div class="p-2 rounded-lg bg-indigo-950/70 border border-indigo-800/60 text-indigo-400 shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-semibold text-white">Server &amp; Infrastructure</h4>
                                <p class="text-xs text-zinc-400 mt-1">Linux SysAdmin, Nginx tuning, DNS, dan uptime monitoring.</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2">
                        <a href="{{ route('about') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-purple-400 hover:text-purple-300 transition-colors">
                            <span>Baca Profil Selengkapnya</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Academic & Technical Summary Card -->
                <div class="lg:col-span-5">
                    <div class="p-8 rounded-3xl bg-[#121216] border border-zinc-800/90 shadow-2xl relative overflow-hidden">
                        <div class="absolute -top-16 -right-16 w-40 h-40 bg-purple-900/20 rounded-full blur-2xl"></div>

                        <h3 class="text-base font-bold text-white mb-6 flex items-center justify-between">
                            <span>Informasi Singkat</span>
                            <span class="text-xs font-mono text-purple-400 bg-purple-950/60 px-2.5 py-1 rounded-md border border-purple-800/40">Verified CV</span>
                        </h3>

                        <div class="space-y-4 text-xs">
                            <div class="pb-3 border-b border-zinc-800/80">
                                <span class="text-zinc-500 uppercase tracking-wider block font-mono text-[10px]">Nama Lengkap</span>
                                <span class="text-white font-medium text-sm mt-0.5 block">M. Rakha Mughits Wijaya</span>
                            </div>

                            <div class="pb-3 border-b border-zinc-800/80">
                                <span class="text-zinc-500 uppercase tracking-wider block font-mono text-[10px]">Pendidikan Tinggi</span>
                                <span class="text-white font-medium text-sm mt-0.5 block">STMIK Mardira Indonesia</span>
                                <span class="text-purple-300 font-mono text-[11px]">S1 Teknik Informatika (2023 - Present)</span>
                            </div>

                            <div class="pb-3 border-b border-zinc-800/80">
                                <span class="text-zinc-500 uppercase tracking-wider block font-mono text-[10px]">Bidang Keahlian Utama</span>
                                <div class="flex flex-wrap gap-1.5 mt-1.5">
                                    <span class="px-2 py-0.5 rounded bg-zinc-800 text-zinc-300">Web Management</span>
                                    <span class="px-2 py-0.5 rounded bg-zinc-800 text-zinc-300">System Administration</span>
                                    <span class="px-2 py-0.5 rounded bg-zinc-800 text-zinc-300">Multimedia Content</span>
                                    <span class="px-2 py-0.5 rounded bg-zinc-800 text-zinc-300">Full-Stack Laravel</span>
                                </div>
                            </div>

                            <div class="pt-2">
                                <span class="text-zinc-500 uppercase tracking-wider block font-mono text-[10px]">Pengalaman Platform Media</span>
                                <span class="text-zinc-300 text-xs mt-1 block">Berita Bandung Raya &bull; Inspira TV</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURED PROJECTS SECTION -->
    <section id="projects" class="py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-header 
            badge="// SHOWCASE PROYEK"
            title="Koleksi Proyek Unggulan &amp; <span class='gradient-text'>Studi Kasus</span>"
            description="Daftar platform digital, portal berita daerah/nasional, sistem enterprise internal, dan aplikasi web yang telah dibangun dan dikelola secara profesional." />

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($featuredProjects as $project)
                <x-project-card :project="$project" />
            @endforeach
        </div>

        <div class="mt-14 text-center">
            <a href="{{ route('projects.index') }}" 
               class="inline-flex items-center gap-2 px-8 py-4 rounded-2xl bg-[#141418] hover:bg-[#1A1A20] text-white font-semibold text-sm border border-zinc-800 hover:border-purple-600/50 shadow-lg transition-all duration-200 group">
                <span>Jelajahi Semua {{ $allProjectsCount }} Proyek Digital</span>
                <svg class="w-4 h-4 text-purple-400 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
    </section>

    <!-- SKILLS OVERVIEW SECTION -->
    <section class="py-20 border-t border-zinc-900 bg-[#0C0C0E]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-header 
                badge="// KEAHLIAN TEKNIS"
                title="Teknologi &amp; <span class='gradient-text'>Keahlian Kerja</span>"
                description="Perangkat lunak, framework, dan metodologi yang digunakan untuk menghadirkan platform web berkinerja tinggi." />

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($technologies as $category => $techs)
                    <div class="p-6 rounded-2xl bg-[#121216] border border-zinc-800/80 hover:border-purple-600/40 transition duration-300 flex flex-col justify-between">
                        <div>
                            <div class="w-10 h-10 rounded-xl bg-purple-950/60 border border-purple-800/50 flex items-center justify-center text-purple-400 mb-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <h3 class="text-base font-bold text-white mb-1">{{ $category }}</h3>
                            <p class="text-xs text-zinc-500 mb-4">{{ count($techs) }} Teknologi Utama</p>

                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($techs as $tech)
                                    <span class="px-2.5 py-1 text-xs font-mono bg-zinc-900 border border-zinc-800 text-zinc-300 rounded-lg">
                                        {{ $tech->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <div class="pt-6 mt-6 border-t border-zinc-800/60">
                            <a href="{{ route('skills') }}" class="text-xs font-medium text-purple-400 hover:text-purple-300 transition-colors inline-flex items-center gap-1">
                                <span>Lihat detail &amp; relevansi</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CALL TO ACTION BANNER -->
    <section class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="p-10 sm:p-16 rounded-3xl bg-gradient-to-br from-[#161220] via-[#121216] to-[#0D0D10] border border-purple-800/40 relative overflow-hidden shadow-2xl">
            <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-purple-600/20 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10 max-w-2xl space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-950/70 border border-emerald-700/50 text-emerald-300 text-xs font-mono">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span>Siap Bekerja Sama &amp; Menerima Tawaran Proyek</span>
                </div>

                <h2 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight leading-tight">
                    Tertarik Mengembangkan Platform Web atau Membutuhkan Technical Support?
                </h2>

                <p class="text-sm sm:text-base text-zinc-400 leading-relaxed">
                    Saya terbuka untuk proyek pengembangan website, optimasi sistem informasi, pengelolaan server web, serta kolaborasi digital profesional.
                </p>

                <div class="pt-2 flex flex-wrap gap-4">
                    <a href="{{ route('contact') }}" 
                       class="inline-flex items-center gap-2 px-7 py-3.5 rounded-xl bg-gradient-to-r from-purple-700 to-indigo-700 hover:from-purple-600 hover:to-indigo-600 text-white font-semibold text-sm shadow-xl shadow-purple-900/40 hover:scale-[1.02] active:scale-[0.98] transition-all">
                        <span>Mulai Konsultasi / Diskusi</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>

                    <a href="{{ route('projects.index') }}" 
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-[#1A1A1E] text-zinc-300 hover:text-white font-medium text-sm border border-zinc-700 hover:border-zinc-600 transition-colors">
                        <span>Lihat Bukti Proyek</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

</x-public-layout>
