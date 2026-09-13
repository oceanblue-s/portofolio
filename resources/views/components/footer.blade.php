<footer class="border-t border-zinc-800/80 bg-[#0C0C0E] text-zinc-400 mt-20 relative overflow-hidden">
    <!-- Top accent highlight line -->
    <div class="h-[1px] w-full bg-gradient-to-r from-transparent via-purple-600/50 to-transparent"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
            <!-- Col 1: Bio -->
            <div class="md:col-span-2 space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-purple-700 to-indigo-600 flex items-center justify-center font-bold text-white shadow-lg shadow-purple-900/30">
                        R
                    </div>
                    <span class="text-lg font-bold text-white tracking-tight">M. Rakha Mughits Wijaya</span>
                </div>
                <p class="text-sm text-zinc-400 max-w-md leading-relaxed">
                    Full-Stack Web Developer & Digital Technology Professional. Berpengalaman dalam pengembangan aplikasi web modern berbasis Laravel, administrasi server & infrastruktur teknis, serta pengelolaan platform media digital.
                </p>
                <div class="flex items-center gap-2 text-xs text-zinc-400 pt-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Tersedia untuk proyek freelance, kontrak, & kolaborasi teknologi</span>
                </div>
            </div>

            <!-- Col 2: Navigation -->
            <div class="space-y-3">
                <h4 class="text-xs font-mono uppercase tracking-widest text-white font-semibold">Navigasi Utama</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-purple-400 transition-colors">Home</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-purple-400 transition-colors">About Me</a></li>
                    <li><a href="{{ route('skills') }}" class="hover:text-purple-400 transition-colors">Skills & Tech Stack</a></li>
                    <li><a href="{{ route('projects.index') }}" class="hover:text-purple-400 transition-colors">Showcase Projects</a></li>
                    <li><a href="{{ route('experience') }}" class="hover:text-purple-400 transition-colors">Experience & Education</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-purple-400 transition-colors">Contact Inquiries</a></li>
                </ul>
            </div>

            <!-- Col 3: Connect & Admin -->
            <div class="space-y-3">
                <h4 class="text-xs font-mono uppercase tracking-widest text-white font-semibold">Koneksi & Institusi</h4>
                <ul class="space-y-2 text-sm">
                    <li class="text-xs text-zinc-400">
                        <span class="text-zinc-300 block font-medium">STMIK Mardira Indonesia</span>
                        Teknik Informatika (2023 - Present)
                    </li>
                    <li class="text-xs text-zinc-400">
                        <span class="text-zinc-300 block font-medium">Domisili</span>
                        Bandung, Jawa Barat, Indonesia
                    </li>
                    <li class="pt-3">
                        @auth
                            <a href="{{ route('admin.dashboard') }}" class="text-xs inline-flex items-center gap-1.5 text-purple-400 hover:text-purple-300">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                                CMS Admin Panel
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-xs text-zinc-400 hover:text-zinc-300 transition-colors">
                                Admin CMS Access &rarr;
                            </a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>

        <div class="pt-8 border-t border-zinc-800/60 flex flex-col sm:flex-row items-center justify-between text-xs text-zinc-400 gap-4">
            <div>
                &copy; {{ date('Y') }} <span class="text-zinc-300 font-medium">M. Rakha Mughits Wijaya</span>. All rights reserved.
            </div>
            <div class="flex items-center gap-4 text-xs font-mono">
                <span>Built with Laravel 11 & Tailwind CSS</span>
                <span>•</span>
                <span>Bandung, ID</span>
            </div>
        </div>
    </div>
</footer>
