<x-public-layout 
    title="Experience &amp; Education | M. Rakha Mughits Wijaya"
    description="Riwayat pengalaman kerja profesional di Berita Bandung Raya, Inspira TV, dan latar belakang pendidikan Teknik Informatika di STMIK Mardira Indonesia.">

    <div class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <x-section-header 
            badge="// JOURNEY &amp; CREDENTIALS"
            title="Pengalaman Kerja &amp; <span class='gradient-text'>Riwayat Pendidikan</span>"
            description="Rekam jejak praktis dalam pengelolaan platform media digital, administrasi server, serta pondasi akademis Teknik Informatika." />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 mt-8">
            <!-- Left 7 Columns: Professional Experience Timeline -->
            <div class="lg:col-span-7 space-y-8">
                <div class="flex items-center justify-between pb-4 border-b border-zinc-200">
                    <h3 class="text-xl font-bold text-zinc-900 flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Pengalaman Profesional</span>
                    </h3>
                    <span class="text-xs font-mono text-zinc-500">Verified Records</span>
                </div>

                <!-- Timeline Container -->
                <div class="relative pl-6 border-l-2 border-zinc-200 space-y-12">
                    @foreach ($experiences as $exp)
                        <div class="relative group">
                            <!-- Dot -->
                            <div class="absolute -left-[31px] top-1.5 w-4 h-4 rounded-full bg-purple-700 border-4 border-white group-hover:scale-125 transition-transform shadow-sm"></div>

                            <div class="p-6 rounded-2xl bg-white border border-zinc-200 group-hover:border-purple-400 shadow-sm hover:shadow-md transition duration-300">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                                    <h4 class="text-lg font-bold text-zinc-900 group-hover:text-purple-700 transition-colors">
                                        {{ $exp->company }}
                                    </h4>
                                    <span class="px-3 py-1 rounded-full bg-purple-50 border border-purple-200 text-[11px] font-mono text-purple-700 self-start sm:self-auto">
                                        {{ $exp->start_date }} &mdash; {{ $exp->end_date ?? 'Sekarang' }}
                                    </span>
                                </div>

                                <div class="text-xs text-purple-700 font-semibold mb-3 flex items-center gap-2">
                                    <span>{{ $exp->position }}</span>
                                    @if ($exp->location)
                                        <span class="text-zinc-400">&bull;</span>
                                        <span class="text-zinc-500">{{ $exp->location }}</span>
                                    @endif
                                </div>

                                <p class="text-sm text-zinc-600 leading-relaxed">
                                    {{ $exp->description }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Right 5 Columns: Education & Certificates -->
            <div class="lg:col-span-5 space-y-10">
                <!-- Education Box -->
                <div class="space-y-6">
                    <div class="flex items-center justify-between pb-4 border-b border-zinc-200">
                        <h3 class="text-xl font-bold text-zinc-900 flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                            <span>Pendidikan Formal</span>
                        </h3>
                    </div>

                    @foreach ($educations as $edu)
                        <div class="p-6 rounded-2xl bg-white border border-zinc-200 shadow-sm space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-mono text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded border border-emerald-200">
                                    {{ $edu->is_current ? 'Sedang Berjalan' : 'Selesai' }}
                                </span>
                                <span class="text-xs font-mono text-zinc-500">{{ $edu->start_year }} - {{ $edu->end_year ?? 'Present' }}</span>
                            </div>

                            <h4 class="text-base font-bold text-zinc-900">{{ $edu->institution }}</h4>
                            <p class="text-sm text-purple-700 font-medium">{{ $edu->program }}</p>
                            <p class="text-xs text-zinc-600 leading-relaxed pt-1">
                                {{ $edu->description }}
                            </p>
                        </div>
                    @endforeach
                </div>

                <!-- Certificates Box -->
                <div class="space-y-6">
                    <div class="flex items-center justify-between pb-4 border-b border-zinc-200">
                        <h3 class="text-xl font-bold text-zinc-900 flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                            <span>Sertifikasi &amp; Pelatihan</span>
                        </h3>
                    </div>

                    <div class="space-y-4">
                        @foreach ($certificates as $cert)
                            <div class="p-5 rounded-2xl bg-white border border-zinc-200 shadow-sm flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between text-xs text-zinc-500 mb-1 font-mono">
                                        <span>{{ $cert->issuer }}</span>
                                        <span>{{ $cert->issued_at }}</span>
                                    </div>
                                    <h5 class="text-sm font-bold text-zinc-900">{{ $cert->title }}</h5>
                                </div>
                                @if ($cert->credential_url)
                                    <div class="pt-3 mt-3 border-t border-zinc-100">
                                        <a href="{{ $cert->credential_url }}" target="_blank" rel="noopener noreferrer" class="text-xs text-purple-700 hover:text-purple-600 font-mono inline-flex items-center gap-1 font-medium">
                                            <span>Verifikasi Kredensial</span>
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-public-layout>
