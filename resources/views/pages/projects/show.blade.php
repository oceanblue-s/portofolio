<x-public-layout 
    :title="$project->title . ' - Case Study &amp; Technical Detail | M. Rakha Mughits Wijaya'"
    :description="$project->short_description">

    <div class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb & Back Button -->
        <div class="mb-8 flex items-center justify-between">
            <a href="{{ route('projects.index') }}" 
               class="inline-flex items-center gap-2 text-xs font-mono text-zinc-500 hover:text-purple-700 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Back to Projects</span>
            </a>

            <div class="flex items-center gap-2">
                <span class="text-xs font-mono text-zinc-500">PROJECT DETAIL</span>
                <span class="text-zinc-400">&bull;</span>
                <span class="text-xs font-mono text-purple-700 font-semibold">#0{{ $project->sort_order }}</span>
            </div>
        </div>

        <!-- Hero Header -->
        <div class="space-y-4 mb-10">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-purple-50 border border-purple-200 text-purple-700 text-xs font-mono">
                <span>{{ $project->category->name }}</span>
            </div>

            <h1 class="text-3xl sm:text-5xl font-extrabold text-zinc-900 tracking-tight">
                {{ $project->title }}
            </h1>

            <p class="text-base sm:text-lg text-zinc-600 max-w-3xl leading-relaxed">
                {{ $project->short_description }}
            </p>

            <!-- Quick Action Links -->
            <div class="flex flex-wrap items-center gap-4 pt-2">
                @if ($project->website_url)
                    <a href="{{ $project->website_url }}" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-purple-700 to-indigo-700 hover:from-purple-600 hover:to-indigo-600 text-white font-semibold text-xs shadow-md shadow-purple-200 hover:scale-[1.02] active:scale-[0.98] transition-all">
                        <span>Visit Website</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                @endif

                <div class="flex items-center gap-2 text-xs font-mono text-zinc-600 bg-zinc-100 px-4 py-3 rounded-xl border border-zinc-200">
                    <span class="text-zinc-500">Peran:</span>
                    <span class="text-purple-700 font-semibold">{{ $project->role }}</span>
                </div>
            </div>
        </div>

        <!-- HERO SCREENSHOT / MOCKUP CONTAINER -->
        <div class="mb-16 rounded-3xl bg-white border border-zinc-200 overflow-hidden shadow-lg shadow-zinc-200/60 relative">
            <div class="bg-zinc-100 px-5 py-3.5 border-b border-zinc-200 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-red-400"></span>
                    <span class="w-3 h-3 rounded-full bg-amber-400"></span>
                    <span class="w-3 h-3 rounded-full bg-emerald-400"></span>
                    <span class="ml-2 text-xs font-mono text-zinc-600 truncate max-w-xs sm:max-w-md">
                        {{ $project->website_url ?? 'https://' . $project->slug . '.local' }}
                    </span>
                </div>
                <span class="text-[11px] font-mono text-zinc-500">Live Preview Container</span>
            </div>

            <div class="relative min-h-[320px] sm:min-h-[460px] bg-gradient-to-br from-zinc-50 via-purple-50/30 to-zinc-100 flex items-center justify-center p-8">
                @if ($project->hero_image)
                    <img src="{{ asset('storage/' . $project->hero_image) }}" 
                         alt="{{ $project->title }} Hero Screenshot" 
                         class="w-full h-auto rounded-xl shadow-lg border border-zinc-200 object-cover max-h-[550px]">
                @else
                    <!-- High-fidelity Mockup Visualization Graphic -->
                    <div class="w-full max-w-3xl rounded-2xl bg-white border border-purple-200 p-8 shadow-xl relative overflow-hidden">
                        <div class="absolute -right-20 -top-20 w-64 h-64 bg-purple-100/70 rounded-full blur-3xl pointer-events-none"></div>

                        <div class="flex items-center justify-between pb-4 mb-6 border-b border-zinc-100">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-purple-700 flex items-center justify-center text-white font-bold text-xs">
                                    {{ strtoupper(substr($project->title, 0, 1)) }}
                                </div>
                                <div>
                                    <h4 class="text-sm font-bold text-zinc-900">{{ $project->title }}</h4>
                                    <p class="text-[10px] font-mono text-zinc-500">{{ $project->website_url }}</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-0.5 rounded text-[10px] font-mono bg-purple-50 text-purple-700 border border-purple-200">
                                ACTIVE PLATFORM
                            </span>
                        </div>

                        <div class="space-y-4 text-xs text-zinc-600">
                            <div class="p-4 rounded-xl bg-zinc-50 border border-zinc-200">
                                <span class="font-mono text-[10px] text-zinc-500 uppercase block mb-1">Arsitektur Inti &amp; Infrastruktur</span>
                                <p class="text-zinc-700">{{ $project->short_description }}</p>
                            </div>

                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                <div class="p-3 rounded-lg bg-zinc-50 border border-zinc-200 text-center">
                                    <span class="text-[10px] font-mono text-zinc-500 block">Kategori</span>
                                    <span class="text-xs font-semibold text-zinc-900 mt-0.5 block">{{ $project->category->name }}</span>
                                </div>
                                <div class="p-3 rounded-lg bg-zinc-50 border border-zinc-200 text-center">
                                    <span class="text-[10px] font-mono text-zinc-500 block">Role</span>
                                    <span class="text-xs font-semibold text-zinc-900 mt-0.5 block">{{ $project->role }}</span>
                                </div>
                                <div class="p-3 rounded-lg bg-zinc-50 border border-zinc-200 text-center">
                                    <span class="text-[10px] font-mono text-zinc-500 block">Status</span>
                                    <span class="text-xs font-semibold text-emerald-600 mt-0.5 block">Published</span>
                                </div>
                                <div class="p-3 rounded-lg bg-zinc-50 border border-zinc-200 text-center">
                                    <span class="text-[10px] font-mono text-zinc-500 block">CMS Managed</span>
                                    <span class="text-xs font-semibold text-purple-700 mt-0.5 block">Editable</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- MAIN CASE STUDY CONTENT -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <!-- Left 8 Columns: Overview, Responsibilities, Key Features -->
            <div class="lg:col-span-8 space-y-12">
                <!-- Overview -->
                <div class="p-8 sm:p-10 rounded-3xl bg-white border border-zinc-200 shadow-sm space-y-4">
                    <h2 class="text-xl font-bold text-zinc-900 tracking-tight flex items-center gap-2">
                        <svg class="w-5 h-5 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Project Overview</span>
                    </h2>
                    <div class="text-zinc-600 text-sm sm:text-base leading-relaxed space-y-4">
                        <p>{{ $project->description ?? $project->short_description }}</p>
                    </div>
                </div>

                <!-- My Role & Responsibilities -->
                <div class="p-8 sm:p-10 rounded-3xl bg-white border border-zinc-200 shadow-sm space-y-6">
                    <div>
                        <span class="text-xs font-mono uppercase tracking-widest text-purple-700 font-semibold block mb-1">KONTRIBUSI NYATA</span>
                        <h2 class="text-xl font-bold text-zinc-900 tracking-tight">Peran &amp; Tanggung Jawab Teknis</h2>
                    </div>

                    <div class="p-4 rounded-2xl bg-purple-50 border border-purple-200 flex items-center gap-3">
                        <span class="text-xs font-mono text-purple-700 uppercase">Posisi / Role:</span>
                        <span class="text-sm font-bold text-zinc-900">{{ $project->role }}</span>
                    </div>

                    @if ($project->responsibilities && count($project->responsibilities) > 0)
                        <div class="space-y-3 pt-2">
                            <h3 class="text-xs font-mono uppercase tracking-wider text-zinc-500 font-semibold">Tugas &amp; Tanggung Jawab Kunci:</h3>
                            <ul class="space-y-3">
                                @foreach ($project->responsibilities as $resp)
                                    <li class="flex items-start gap-3 text-sm text-zinc-700">
                                        <span class="p-1 rounded-md bg-purple-50 border border-purple-200 text-purple-700 mt-0.5 shrink-0">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        </span>
                                        <span>{{ $resp }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                <!-- Key Features -->
                @if ($project->key_features && count($project->key_features) > 0)
                    <div class="p-8 sm:p-10 rounded-3xl bg-white border border-zinc-200 shadow-sm space-y-6">
                        <h2 class="text-xl font-bold text-zinc-900 tracking-tight flex items-center gap-2">
                            <svg class="w-5 h-5 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                            <span>Fitur Utama &amp; Karakteristik Sistem</span>
                        </h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach ($project->key_features as $feature)
                                <div class="p-4 rounded-2xl bg-zinc-50 border border-zinc-200 flex items-start gap-3">
                                    <div class="w-2 h-2 rounded-full bg-purple-600 mt-1.5 shrink-0"></div>
                                    <span class="text-xs sm:text-sm text-zinc-700 font-medium">{{ $feature }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Gallery / Screenshots -->
                @if ($project->gallery && count($project->gallery) > 0)
                    <div class="p-8 sm:p-10 rounded-3xl bg-white border border-zinc-200 shadow-sm space-y-6">
                        <h2 class="text-xl font-bold text-zinc-900 tracking-tight">Galeri &amp; Screenshot</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach ($project->gallery as $img)
                                <div class="rounded-xl overflow-hidden border border-zinc-200 bg-zinc-50">
                                    <img src="{{ asset('storage/' . $img) }}" alt="Screenshot {{ $project->title }}" loading="lazy" class="w-full h-auto object-cover hover:scale-105 transition-transform duration-300">
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right 4 Columns: Metadata Sidebar -->
            <div class="lg:col-span-4 space-y-8">
                <!-- Tech Stack Box -->
                <div class="p-8 rounded-3xl bg-white border border-zinc-200 shadow-sm space-y-5">
                    <h3 class="text-sm font-mono uppercase tracking-widest text-purple-700 font-semibold">Technologies Used</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($project->technologies as $tech)
                            <span class="px-3 py-1.5 rounded-xl bg-zinc-100 border border-zinc-200 text-xs font-mono text-zinc-700 flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-purple-600"></span>
                                {{ $tech->name }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <!-- Project Specs Box -->
                <div class="p-8 rounded-3xl bg-white border border-zinc-200 shadow-sm space-y-4 text-xs font-mono">
                    <h3 class="text-sm uppercase tracking-widest text-purple-700 font-semibold pb-2 border-b border-zinc-100">Spesifikasi Metadata</h3>
                    
                    <div class="flex justify-between py-2 border-b border-zinc-100">
                        <span class="text-zinc-500">Kategori:</span>
                        <span class="text-zinc-800 font-medium">{{ $project->category->name }}</span>
                    </div>

                    <div class="flex justify-between py-2 border-b border-zinc-100">
                        <span class="text-zinc-500">Urutan Tampil:</span>
                        <span class="text-purple-700 font-semibold">#0{{ $project->sort_order }}</span>
                    </div>

                    <div class="flex justify-between py-2 border-b border-zinc-100">
                        <span class="text-zinc-500">Status Akses:</span>
                        <span class="text-emerald-600 font-semibold">Online &amp; Active</span>
                    </div>

                    @if ($project->website_url)
                        <div class="pt-2">
                            <span class="text-zinc-500 block mb-1">Tautan Publik:</span>
                            <a href="{{ $project->website_url }}" target="_blank" rel="noopener noreferrer" class="text-purple-700 hover:underline break-all font-medium">
                                {{ $project->website_url }} &rarr;
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Need a Similar Solution CTA -->
                <div class="p-8 rounded-3xl bg-gradient-to-br from-purple-50 via-white to-indigo-50 border border-purple-200 text-center space-y-4 shadow-sm">
                    <h4 class="text-base font-bold text-zinc-900">Butuh Solusi Web Serupa?</h4>
                    <p class="text-xs text-zinc-600">Konsultasikan kebutuhan pengembangan portal media, sistem bisnis internal, atau infrastruktur server Anda.</p>
                    <a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-2 w-full py-3 rounded-xl bg-purple-700 hover:bg-purple-600 text-white font-semibold text-xs transition shadow-sm">
                        <span>Hubungi M. Rakha</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Related Projects Section -->
        @if ($relatedProjects->count() > 0)
            <div class="mt-24 pt-16 border-t border-zinc-200">
                <div class="mb-10 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-mono uppercase tracking-widest text-purple-700 font-semibold block mb-1">// EKSPLORASI LAINNYA</span>
                        <h3 class="text-2xl font-bold text-zinc-900">Proyek Terkait</h3>
                    </div>
                    <a href="{{ route('projects.index') }}" class="text-xs font-mono text-zinc-500 hover:text-zinc-900 transition">
                        Semua Proyek &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($relatedProjects as $relProj)
                        <x-project-card :project="$relProj" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>

</x-public-layout>
