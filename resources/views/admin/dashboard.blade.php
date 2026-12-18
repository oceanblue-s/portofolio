<x-admin-layout title="Admin Dashboard">
    <x-slot name="header">
        Dashboard Overview
    </x-slot>

    <!-- Metrics Cards Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-10">
        <!-- Card 1: Projects -->
        <div class="p-6 rounded-2xl bg-white border border-zinc-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-mono uppercase text-zinc-500 block mb-1">Total Proyek</span>
                <span class="text-3xl font-black text-zinc-900 font-mono">{{ $stats['total_projects'] }}</span>
                <div class="flex items-center gap-2 mt-2 text-[11px] text-zinc-500">
                    <span class="text-emerald-600 font-medium">{{ $stats['published_projects'] }} Published</span>
                    <span>&bull;</span>
                    <span class="text-purple-700 font-medium">{{ $stats['featured_projects'] }} Featured</span>
                </div>
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-50 border border-purple-200 text-purple-700 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </div>
        </div>

        <!-- Card 2: Messages -->
        <div class="p-6 rounded-2xl bg-white border border-zinc-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-mono uppercase text-zinc-500 block mb-1">Pesan Masuk</span>
                <span class="text-3xl font-black text-zinc-900 font-mono">{{ $stats['total_messages'] }}</span>
                <div class="mt-2 text-[11px]">
                    @if ($stats['unread_messages'] > 0)
                        <span class="text-amber-600 font-semibold">{{ $stats['unread_messages'] }} Belum Dibaca</span>
                    @else
                        <span class="text-emerald-600 font-medium">Semua telah dibaca</span>
                    @endif
                </div>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 border border-blue-200 text-blue-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
        </div>

        <!-- Card 3: Technologies -->
        <div class="p-6 rounded-2xl bg-white border border-zinc-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-mono uppercase text-zinc-500 block mb-1">Stack Teknologi</span>
                <span class="text-3xl font-black text-zinc-900 font-mono">{{ $stats['total_technologies'] }}</span>
                <div class="mt-2 text-[11px] text-zinc-500">
                    {{ $stats['total_categories'] }} Kategori Project
                </div>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
            </div>
        </div>

        <!-- Card 4: Experiences & Credentials -->
        <div class="p-6 rounded-2xl bg-white border border-zinc-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-mono uppercase text-zinc-500 block mb-1">Pengalaman &amp; Sertif</span>
                <span class="text-3xl font-black text-zinc-900 font-mono">{{ $stats['total_experiences'] }}</span>
                <div class="mt-2 text-[11px] text-zinc-500">
                    {{ $stats['total_certificates'] }} Sertifikasi Terdaftar
                </div>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            </div>
        </div>
    </div>

    <!-- Quick Actions Bar -->
    <div class="p-6 rounded-2xl bg-white border border-zinc-200 shadow-sm mb-10 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h3 class="text-sm font-bold text-zinc-900">Aksi Cepat Manajemen CMS</h3>
            <p class="text-xs text-zinc-500">Kelola portofolio tanpa mengubah source code.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.projects.create') }}" class="px-4 py-2 rounded-xl bg-purple-700 hover:bg-purple-600 text-white text-xs font-semibold shadow-sm transition flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Proyek Baru</span>
            </a>
            <a href="{{ route('admin.categories.create') }}" class="px-3.5 py-2 rounded-xl bg-zinc-100 border border-zinc-200 hover:bg-zinc-200 text-zinc-800 text-xs font-medium transition">
                + Kategori
            </a>
            <a href="{{ route('admin.technologies.create') }}" class="px-3.5 py-2 rounded-xl bg-zinc-100 border border-zinc-200 hover:bg-zinc-200 text-zinc-800 text-xs font-medium transition">
                + Stack Teknologi
            </a>
            <a href="{{ route('admin.experiences.create') }}" class="px-3.5 py-2 rounded-xl bg-zinc-100 border border-zinc-200 hover:bg-zinc-200 text-zinc-800 text-xs font-medium transition">
                + Pengalaman
            </a>
        </div>
    </div>

    <!-- Dual Columns: Recent Projects & Recent Messages -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Recent Projects (7 Cols) -->
        <div class="lg:col-span-7 p-6 rounded-2xl bg-white border border-zinc-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-zinc-200">
                <h3 class="text-sm font-bold text-zinc-900 uppercase tracking-wider font-mono">Daftar Proyek Aktif</h3>
                <a href="{{ route('admin.projects.index') }}" class="text-xs text-purple-700 hover:text-purple-600 font-medium">Lihat Semua Proyek &rarr;</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-zinc-600">
                    <thead class="text-zinc-500 uppercase font-mono border-b border-zinc-200">
                        <tr>
                            <th class="py-2.5">Proyek</th>
                            <th class="py-2.5">Kategori</th>
                            <th class="py-2.5">Status</th>
                            <th class="py-2.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 font-sans">
                        @foreach ($recentProjects as $proj)
                            <tr class="hover:bg-zinc-50 transition">
                                <td class="py-3 font-semibold text-zinc-900">
                                    <a href="{{ route('projects.show', $proj->slug) }}" target="_blank" class="hover:text-purple-700 transition">
                                        {{ $proj->title }}
                                    </a>
                                </td>
                                <td class="py-3 font-mono text-[11px]">{{ $proj->category->name }}</td>
                                <td class="py-3">
                                    @if ($proj->published)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-mono bg-emerald-50 text-emerald-700 border border-emerald-200">Published</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded text-[10px] font-mono bg-zinc-100 text-zinc-600">Draft</span>
                                    @endif
                                </td>
                                <td class="py-3 text-right">
                                    <a href="{{ route('admin.projects.edit', $proj->id) }}" class="text-purple-700 hover:text-purple-600 font-medium mr-2">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Inquiries (5 Cols) -->
        <div class="lg:col-span-5 p-6 rounded-2xl bg-white border border-zinc-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-zinc-200">
                <h3 class="text-sm font-bold text-zinc-900 uppercase tracking-wider font-mono">Pesan Kontak Terkini</h3>
                <a href="{{ route('admin.messages.index') }}" class="text-xs text-purple-700 hover:text-purple-600 font-medium">Buka Inbox &rarr;</a>
            </div>

            @if ($recentMessages->count() > 0)
                <div class="space-y-3">
                    @foreach ($recentMessages as $msg)
                        <a href="{{ route('admin.messages.show', $msg->id) }}" class="block p-3.5 rounded-xl bg-zinc-50 hover:bg-zinc-100 border border-zinc-200 transition">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-xs font-bold text-zinc-900 {{ !$msg->isRead() ? 'text-purple-700' : '' }}">{{ $msg->name }}</span>
                                <span class="text-[10px] font-mono text-zinc-500">{{ $msg->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="text-xs text-zinc-600 truncate">{{ $msg->subject ?? 'Tanpa Subjek' }}</div>
                            <div class="text-[11px] text-zinc-500 truncate mt-1">{{ $msg->message }}</div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="py-8 text-center text-xs text-zinc-500">
                    Belum ada pesan kontak yang masuk.
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
