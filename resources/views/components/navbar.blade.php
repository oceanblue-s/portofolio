<nav x-data="{ mobileOpen: false, scrolled: false }" 
     @scroll.window="scrolled = (window.pageYOffset > 20)"
     :class="{ 'bg-[#0A0A0A]/90 backdrop-blur-xl border-b border-white/10 shadow-lg shadow-black/40': scrolled, 'bg-transparent border-b border-transparent': !scrolled }"
     class="sticky top-0 z-50 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-purple-700 via-purple-600 to-indigo-500 p-[1px] shadow-lg shadow-purple-900/30 group-hover:shadow-purple-700/50 transition duration-300">
                    <div class="w-full h-full bg-[#0E0E10] rounded-[11px] flex items-center justify-center">
                        <span class="font-extrabold text-lg text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-300">R</span>
                    </div>
                </div>
                <div class="flex flex-col">
                    <span class="font-bold text-base tracking-tight text-white group-hover:text-purple-300 transition-colors">
                        M. Rakha M. Wijaya
                    </span>
                    <span class="text-[11px] text-zinc-400 font-mono flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        Full-Stack Developer
                    </span>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center gap-1 bg-[#141416]/80 p-1.5 rounded-full border border-white/5 backdrop-blur-md">
                <a href="{{ route('home') }}" 
                   class="px-4 py-2 text-xs font-medium rounded-full transition-all duration-200 {{ request()->routeIs('home') ? 'bg-purple-600 text-white shadow-md shadow-purple-900/40' : 'text-zinc-300 hover:text-white hover:bg-white/5' }}">
                    Home
                </a>
                <a href="{{ route('about') }}" 
                   class="px-4 py-2 text-xs font-medium rounded-full transition-all duration-200 {{ request()->routeIs('about') ? 'bg-purple-600 text-white shadow-md shadow-purple-900/40' : 'text-zinc-300 hover:text-white hover:bg-white/5' }}">
                    About
                </a>
                <a href="{{ route('skills') }}" 
                   class="px-4 py-2 text-xs font-medium rounded-full transition-all duration-200 {{ request()->routeIs('skills') ? 'bg-purple-600 text-white shadow-md shadow-purple-900/40' : 'text-zinc-300 hover:text-white hover:bg-white/5' }}">
                    Skills
                </a>
                <a href="{{ route('projects.index') }}" 
                   class="px-4 py-2 text-xs font-medium rounded-full transition-all duration-200 {{ request()->routeIs('projects.*') ? 'bg-purple-600 text-white shadow-md shadow-purple-900/40' : 'text-zinc-300 hover:text-white hover:bg-white/5' }}">
                    Projects
                </a>
                <a href="{{ route('experience') }}" 
                   class="px-4 py-2 text-xs font-medium rounded-full transition-all duration-200 {{ request()->routeIs('experience') ? 'bg-purple-600 text-white shadow-md shadow-purple-900/40' : 'text-zinc-300 hover:text-white hover:bg-white/5' }}">
                    Experience
                </a>
                <a href="{{ route('contact') }}" 
                   class="px-4 py-2 text-xs font-medium rounded-full transition-all duration-200 {{ request()->routeIs('contact') ? 'bg-purple-600 text-white shadow-md shadow-purple-900/40' : 'text-zinc-300 hover:text-white hover:bg-white/5' }}">
                    Contact
                </a>
            </div>

            <!-- Action Buttons -->
            <div class="hidden md:flex items-center gap-3">
                @auth
                    @if (Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" 
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-medium text-purple-300 bg-purple-950/60 border border-purple-800/60 rounded-xl hover:bg-purple-900/70 transition duration-200">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            CMS Admin
                        </a>
                    @endif
                @endauth
                
                <a href="{{ route('contact') }}" 
                   class="inline-flex items-center gap-2 px-5 py-2.5 text-xs font-semibold text-white bg-gradient-to-r from-purple-700 to-indigo-700 hover:from-purple-600 hover:to-indigo-600 rounded-xl shadow-lg shadow-purple-900/30 hover:shadow-purple-900/50 hover:scale-[1.02] active:scale-[0.98] transition-all duration-200">
                    <span>Let's Connect</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>

            <!-- Mobile Hamburger Button -->
            <div class="flex items-center md:hidden">
                <button @click="mobileOpen = !mobileOpen" 
                        type="button" 
                        class="p-2.5 rounded-xl bg-[#18181b] border border-zinc-800 text-zinc-300 hover:text-white focus:outline-none"
                        aria-label="Toggle Navigation">
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Dropdown Menu -->
    <div x-show="mobileOpen" 
         x-cloak 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-4"
         class="md:hidden bg-[#0F0F12] border-b border-zinc-800 px-4 pt-3 pb-6 space-y-2 shadow-2xl">
        <a href="{{ route('home') }}" class="block px-4 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('home') ? 'bg-purple-600/30 text-purple-300 border border-purple-600/40' : 'text-zinc-300 hover:bg-zinc-800/60' }}">
            Home
        </a>
        <a href="{{ route('about') }}" class="block px-4 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('about') ? 'bg-purple-600/30 text-purple-300 border border-purple-600/40' : 'text-zinc-300 hover:bg-zinc-800/60' }}">
            About
        </a>
        <a href="{{ route('skills') }}" class="block px-4 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('skills') ? 'bg-purple-600/30 text-purple-300 border border-purple-600/40' : 'text-zinc-300 hover:bg-zinc-800/60' }}">
            Skills
        </a>
        <a href="{{ route('projects.index') }}" class="block px-4 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('projects.*') ? 'bg-purple-600/30 text-purple-300 border border-purple-600/40' : 'text-zinc-300 hover:bg-zinc-800/60' }}">
            Projects
        </a>
        <a href="{{ route('experience') }}" class="block px-4 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('experience') ? 'bg-purple-600/30 text-purple-300 border border-purple-600/40' : 'text-zinc-300 hover:bg-zinc-800/60' }}">
            Experience & Education
        </a>
        <a href="{{ route('contact') }}" class="block px-4 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('contact') ? 'bg-purple-600/30 text-purple-300 border border-purple-600/40' : 'text-zinc-300 hover:bg-zinc-800/60' }}">
            Contact
        </a>

        @auth
            @if (Auth::user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 rounded-xl text-sm font-medium bg-purple-950/60 text-purple-300 border border-purple-800">
                    Buka Panel Admin CMS
                </a>
            @endif
        @else
            <a href="{{ route('login') }}" class="block px-4 py-2 text-xs font-medium text-zinc-400 hover:text-zinc-200">
                Admin Login
            </a>
        @endauth
    </div>
</nav>
