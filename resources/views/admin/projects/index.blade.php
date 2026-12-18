<x-admin-layout title="Manajemen Proyek Showcase">
    <x-slot name="header">
        Manajemen Proyek Showcase
    </x-slot>

    <div class="space-y-6">
        <!-- Action Header -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-zinc-900 tracking-tight">Daftar Portofolio Proyek</h2>
                <p class="text-xs text-zinc-600">Kelola 9 proyek digital, status publikasi, dan urutan tampilan.</p>
            </div>
            <a href="{{ route('admin.projects.create') }}" class="px-4 py-2.5 rounded-xl bg-purple-700 hover:bg-purple-600 text-white font-semibold text-xs transition shadow-lg shadow-purple-200 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Proyek Baru</span>
            </a>
        </div>

        <!-- Table Container -->
        <div class="rounded-2xl bg-white border border-zinc-200 overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-zinc-700">
                    <thead class="bg-zinc-50 text-zinc-600 uppercase font-mono border-b border-zinc-200 text-[11px]">
                        <tr>
                            <th class="px-6 py-3.5">Urutan</th>
                            <th class="px-6 py-3.5">Judul Proyek</th>
                            <th class="px-6 py-3.5">Kategori</th>
                            <th class="px-6 py-3.5">Peran (Role)</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 font-sans">
                        @forelse ($projects as $proj)
                            <tr class="hover:bg-zinc-50 transition">
                                <td class="px-6 py-4 font-mono font-bold text-purple-700">
                                    #0{{ $proj->sort_order }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-zinc-900 text-sm">{{ $proj->title }}</div>
                                    <div class="text-[11px] text-zinc-500 font-mono mt-0.5 truncate max-w-xs">
                                        {{ $proj->website_url ?? 'Internal / Private System' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-lg bg-zinc-100 border border-zinc-200 text-zinc-700 text-[11px]">
                                        {{ $proj->category->name }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-medium text-zinc-700">
                                    {{ $proj->role }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-1.5">
                                        @if ($proj->published)
                                            <span class="px-2 py-0.5 rounded text-[10px] font-mono bg-emerald-50 text-emerald-700 border border-emerald-200">Published</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded text-[10px] font-mono bg-zinc-100 text-zinc-600">Draft</span>
                                        @endif

                                        @if ($proj->featured)
                                            <span class="px-2 py-0.5 rounded text-[10px] font-mono bg-purple-50 text-purple-700 border border-purple-200">Featured</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('projects.show', $proj->slug) }}" target="_blank" class="p-1.5 rounded-lg text-zinc-600 hover:text-zinc-900 hover:bg-zinc-100 transition" title="Lihat Halaman Publik">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>

                                        <a href="{{ route('admin.projects.edit', $proj->id) }}" class="p-1.5 rounded-lg text-purple-700 hover:text-purple-700 hover:bg-zinc-100 transition" title="Edit Proyek">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>

                                        <form method="POST" action="{{ route('admin.projects.destroy', $proj->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus proyek ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 rounded-lg text-red-600 hover:text-red-700 hover:bg-zinc-100 transition" title="Hapus Proyek">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-zinc-500">
                                    Belum ada proyek yang terdaftar. Silakan tambahkan proyek baru.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-zinc-200">
                {{ $projects->links() }}
            </div>
        </div>
    </div>
</x-admin-layout>
