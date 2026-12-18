<x-public-layout 
    title="M. Rakha Mughits Wijaya | Full-Stack Web Developer & Digital Technology Professional"
    description="Portofolio resmi M. Rakha Mughits Wijaya. Menampilkan 9 proyek showcase digital, keahlian Laravel 11, administrasi server Linux, dan manajemen platform media.">

    <!-- HERO SECTION (Editorial 3-Column Reference Layout) -->
    <section class="relative pt-10 pb-0 md:pt-16 overflow-hidden bg-white border-b border-zinc-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-6 items-center">
                <!-- Left Column: Accent Line, Headline, Bio, Scroll Button -->
                <div class="lg:col-span-4 space-y-6 pb-8 lg:pb-16 z-20">
                    <div class="w-16 h-1 bg-zinc-900 rounded-full"></div>

                    <h1 class="text-4xl sm:text-5xl xl:text-[54px] font-extrabold tracking-tight text-zinc-900 leading-[1.1]">
                        I’m Rakha, a <span class="gradient-text">Web Developer</span>
                    </h1>

                    <p class="text-sm sm:text-base text-zinc-600 leading-relaxed max-w-md">
                        <strong class="text-zinc-900">M. Rakha Mughits Wijaya</strong> &mdash; Full-Stack Web Developer &amp; Digital Technology Professional. Merancang aplikasi web modern berbasis Laravel dan mengelola infrastruktur server media digital.
                    </p>

                    <div class="pt-3 flex items-center gap-5">
                        <a href="#about-snapshot" 
                           aria-label="Scroll to About Section"
                           class="w-14 h-14 rounded-full bg-purple-700 hover:bg-purple-600 text-white flex items-center justify-center shadow-lg shadow-purple-200 hover:shadow-purple-300 hover:translate-y-0.5 transition-all duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </a>

                        <a href="{{ route('contact') }}" class="text-xs font-mono uppercase tracking-widest text-zinc-700 hover:text-purple-700 font-semibold border-b border-zinc-300 hover:border-purple-700 pb-1 transition-colors">
                            Hubungi Saya &rarr;
                        </a>
                    </div>
                </div>

                <!-- Center Column: Enhanced Portrait Photo -->
                <div class="lg:col-span-5 flex justify-center items-end self-end order-last lg:order-none">
                    <div class="relative w-full max-w-md lg:max-w-lg mx-auto">
                        <img src="{{ asset('images/rakha-hero.jpg') }}" 
                             alt="M. Rakha Mughits Wijaya" 
                             class="w-full h-auto object-cover object-top mix-blend-multiply select-none">
                    </div>
                </div>

                <!-- Right Column: About Me, My Work, Follow Me -->
                <div class="lg:col-span-3 space-y-8 pb-10 lg:pb-16 z-20">
                    <!-- ABOUT ME -->
                    <div class="space-y-2.5 pb-6 border-b border-zinc-200">
                        <h2 class="text-xs font-mono uppercase tracking-widest text-zinc-900 font-bold">
                            ABOUT ME
                        </h2>
                        <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed">
                            Mahasiswa Teknik Informatika STMIK Mardira Indonesia (2023&ndash;Present) dengan fokus rekayasa web &amp; administrasi sistem.
                        </p>
                        <div class="pt-1">
                            <a href="{{ route('about') }}" class="inline-flex items-center gap-2 text-xs font-mono uppercase tracking-wider font-semibold text-zinc-900 hover:text-purple-700 border-b border-zinc-900 hover:border-purple-700 pb-0.5 transition-colors">
                                <span>LEARN MORE</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>

                    <!-- MY WORK -->
                    <div class="space-y-2.5 pb-6 border-b border-zinc-200">
                        <h2 class="text-xs font-mono uppercase tracking-widest text-zinc-900 font-bold">
                            MY WORK
                        </h2>
                        <p class="text-xs sm:text-sm text-zinc-600 leading-relaxed">
                            Mengelola 9+ platform digital mulai dari portal media regional, broadcasting TV, hingga sistem enterprise.
                        </p>
                        <div class="pt-1">
                            <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-2 text-xs font-mono uppercase tracking-wider font-semibold text-zinc-900 hover:text-purple-700 border-b border-zinc-900 hover:border-purple-700 pb-0.5 transition-colors">
                                <span>BROWSE PORTFOLIO</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>

                    <!-- FOLLOW ME -->
                    <div class="space-y-3">
                        <h2 class="text-xs font-mono uppercase tracking-widest text-zinc-900 font-bold">
                            FOLLOW ME
                        </h2>
                        <div class="flex items-center gap-4 text-zinc-700">
                            <a href="{{ route('contact') }}" title="Email / Contact" class="hover:text-purple-700 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </a>
                            <a href="{{ route('projects.index') }}" title="Portfolio Showcase" class="hover:text-purple-700 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                            </a>
                            <a href="{{ route('experience') }}" title="Experience &amp; Credentials" class="hover:text-purple-700 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </a>
                            <a href="{{ route('skills') }}" title="Tech Stack &amp; Skills" class="hover:text-purple-700 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT SNAPSHOT SECTION -->
    <section id="about-snapshot" class="py-20 border-t border-zinc-200 bg-zinc-50/70 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Left Column: Story -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-purple-50 border border-purple-200 text-purple-700 text-xs font-mono">
                        <span>// PROFIL &amp; LATAR BELAKANG</span>
                    </div>

                    <h2 class="text-3xl sm:text-4xl font-extrabold text-zinc-900 tracking-tight">
                        Menggabungkan Keahlian <span class="gradient-text">Software Engineering</span> dan <span class="gradient-text">System Administration</span>.
                    </h2>

                    <p class="text-sm sm:text-base text-zinc-600 leading-relaxed">
                        Sebagai mahasiswa Teknik Informatika di <strong class="text-zinc-900">STMIK Mardira Indonesia</strong> (sejak 2023), saya memadukan teori komputasi akademis dengan penerapan riil di industri media digital dan pengembangan perangkat lunak.
                    </p>

                    <p class="text-sm sm:text-base text-zinc-600 leading-relaxed">
                        Fokus utama saya mencakup manajemen sistem informasi, administrasi jaringan komputer, arsitektur server Linux/Nginx, serta pengembangan aplikasi web berbasis <strong class="text-zinc-900">Laravel</strong> yang aman, cepat, dan siap menghadapi beban lalu lintas data yang intensif.
                    </p>

                    <!-- Key Pillars -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4">
                        <div class="p-4 rounded-xl bg-white border border-zinc-200 shadow-sm flex items-start gap-3.5">
                            <div class="p-2 rounded-lg bg-purple-50 border border-purple-200 text-purple-700 shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-semibold text-zinc-900">Full-Stack Development</h4>
                                <p class="text-xs text-zinc-600 mt-1">Laravel 11, Blade, Tailwind CSS, Alpine.js, &amp; MySQL.</p>
                            </div>
                        </div>

                        <div class="p-4 rounded-xl bg-white border border-zinc-200 shadow-sm flex items-start gap-3.5">
                            <div class="p-2 rounded-lg bg-indigo-50 border border-indigo-200 text-indigo-700 shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/></svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-semibold text-zinc-900">Server &amp; Infrastructure</h4>
                                <p class="text-xs text-zinc-600 mt-1">Linux SysAdmin, Nginx tuning, DNS, dan uptime monitoring.</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2">
                        <a href="{{ route('about') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-purple-700 hover:text-purple-600 transition-colors">
                            <span>Baca Profil Selengkapnya</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Academic & Technical Summary Card -->
                <div class="lg:col-span-5">
                    <div class="p-8 rounded-3xl bg-white border border-zinc-200 shadow-xl shadow-zinc-200/60 relative overflow-hidden">
                        <div class="absolute -top-16 -right-16 w-40 h-40 bg-purple-100 rounded-full blur-2xl"></div>

                        <h3 class="text-base font-bold text-zinc-900 mb-6 flex items-center justify-between relative z-10">
                            <span>Informasi Singkat</span>
                            <span class="text-xs font-mono text-purple-700 bg-purple-50 px-2.5 py-1 rounded-md border border-purple-200">Verified CV</span>
                        </h3>

                        <div class="space-y-4 text-xs relative z-10">
                            <div class="pb-3 border-b border-zinc-100">
                                <span class="text-zinc-500 uppercase tracking-wider block font-mono text-[10px]">Nama Lengkap</span>
                                <span class="text-zinc-900 font-semibold text-sm mt-0.5 block">M. Rakha Mughits Wijaya</span>
                            </div>

                            <div class="pb-3 border-b border-zinc-100">
                                <span class="text-zinc-500 uppercase tracking-wider block font-mono text-[10px]">Pendidikan Tinggi</span>
                                <span class="text-zinc-900 font-semibold text-sm mt-0.5 block">STMIK Mardira Indonesia</span>
                                <span class="text-purple-700 font-mono text-[11px]">S1 Teknik Informatika (2023 - Present)</span>
                            </div>

                            <div class="pb-3 border-b border-zinc-100">
                                <span class="text-zinc-500 uppercase tracking-wider block font-mono text-[10px]">Bidang Keahlian Utama</span>
                                <div class="flex flex-wrap gap-1.5 mt-1.5">
                                    <span class="px-2 py-0.5 rounded bg-zinc-100 border border-zinc-200 text-zinc-700">Web Management</span>
                                    <span class="px-2 py-0.5 rounded bg-zinc-100 border border-zinc-200 text-zinc-700">System Administration</span>
                                    <span class="px-2 py-0.5 rounded bg-zinc-100 border border-zinc-200 text-zinc-700">Multimedia Content</span>
                                    <span class="px-2 py-0.5 rounded bg-zinc-100 border border-zinc-200 text-zinc-700">Full-Stack Laravel</span>
                                </div>
                            </div>

                            <div class="pt-2">
                                <span class="text-zinc-500 uppercase tracking-wider block font-mono text-[10px]">Pengalaman Platform Media</span>
                                <span class="text-zinc-700 font-medium text-xs mt-1 block">Berita Bandung Raya &bull; Inspira TV</span>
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
               class="inline-flex items-center gap-2 px-8 py-4 rounded-2xl bg-zinc-100 hover:bg-zinc-200/80 text-zinc-900 font-semibold text-sm border border-zinc-200 hover:border-purple-300 shadow-sm transition-all duration-200 group">
                <span>Jelajahi Semua {{ $allProjectsCount }} Proyek Digital</span>
                <svg class="w-4 h-4 text-purple-700 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
    </section>

    <!-- SKILLS OVERVIEW SECTION -->
    <section class="py-20 border-t border-zinc-200 bg-zinc-50/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-header 
                badge="// KEAHLIAN TEKNIS"
                title="Teknologi &amp; <span class='gradient-text'>Keahlian Kerja</span>"
                description="Perangkat lunak, framework, dan metodologi yang digunakan untuk menghadirkan platform web berkinerja tinggi." />

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($technologies as $category => $techs)
                    <div class="p-6 rounded-2xl bg-white border border-zinc-200 hover:border-purple-400 shadow-sm hover:shadow-md transition duration-300 flex flex-col justify-between">
                        <div>
                            <div class="w-10 h-10 rounded-xl bg-purple-50 border border-purple-200 flex items-center justify-center text-purple-700 mb-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <h3 class="text-base font-bold text-zinc-900 mb-1">{{ $category }}</h3>
                            <p class="text-xs text-zinc-500 mb-4">{{ count($techs) }} Teknologi Utama</p>

                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($techs as $tech)
                                    <span class="px-2.5 py-1 text-xs font-mono bg-zinc-100 border border-zinc-200 text-zinc-700 rounded-lg">
                                        {{ $tech->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <div class="pt-6 mt-6 border-t border-zinc-100">
                            <a href="{{ route('skills') }}" class="text-xs font-medium text-purple-700 hover:text-purple-600 transition-colors inline-flex items-center gap-1">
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
        <div class="p-10 sm:p-16 rounded-3xl bg-gradient-to-br from-purple-50 via-white to-indigo-50 border border-purple-200 relative overflow-hidden shadow-lg shadow-purple-100/60">
            <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-purple-200/40 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10 max-w-2xl space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-mono">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>Siap Bekerja Sama &amp; Menerima Tawaran Proyek</span>
                </div>

                <h2 class="text-3xl sm:text-4xl font-extrabold text-zinc-900 tracking-tight leading-tight">
                    Tertarik Mengembangkan Platform Web atau Membutuhkan Technical Support?
                </h2>

                <p class="text-sm sm:text-base text-zinc-600 leading-relaxed">
                    Saya terbuka untuk proyek pengembangan website, optimasi sistem informasi, pengelolaan server web, serta kolaborasi digital profesional.
                </p>

                <div class="pt-2 flex flex-wrap gap-4">
                    <a href="{{ route('contact') }}" 
                       class="inline-flex items-center gap-2 px-7 py-3.5 rounded-xl bg-gradient-to-r from-purple-700 to-indigo-700 hover:from-purple-600 hover:to-indigo-600 text-white font-semibold text-sm shadow-lg shadow-purple-200 hover:scale-[1.02] active:scale-[0.98] transition-all">
                        <span>Mulai Konsultasi / Diskusi</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>

                    <a href="{{ route('projects.index') }}" 
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-white text-zinc-800 hover:text-zinc-900 font-medium text-sm border border-zinc-200 hover:border-zinc-300 transition-colors shadow-sm">
                        <span>Lihat Bukti Proyek</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

</x-public-layout>
