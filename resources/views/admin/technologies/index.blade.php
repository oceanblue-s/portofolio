<x-admin-layout title="Stack Teknologi">
    <x-slot name="header">
        Manajemen Stack &amp; Teknologi
    </x-slot>

    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-zinc-900 tracking-tight">Teknologi &amp; Tools</h2>
                <p class="text-xs text-zinc-600">Framework, bahasa pemrograman, dan infrastruktur server yang ditampilkan di website.</p>
            </div>
            <a href="{{ route('admin.technologies.create') }}" class="px-4 py-2.5 rounded-xl bg-purple-700 hover:bg-purple-600 text-white font-semibold text-xs transition shadow-lg shadow-purple-200 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Teknologi</span>
            </a>
        </div>

        <div class="rounded-2xl bg-white border border-zinc-200 overflow-hidden shadow-sm">
            <table class="w-full text-left text-xs text-zinc-700">
                <thead class="bg-zinc-50 text-zinc-600 uppercase font-mono border-b border-zinc-200 text-[11px]">
                    <tr>
                        <th class="px-6 py-3.5">Nama Teknologi</th>
                        <th class="px-6 py-3.5">Slug</th>
                        <th class="px-6 py-3.5">Domain Kategori</th>
                        <th class="px-6 py-3.5">Relasi Proyek</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($technologies as $tech)
                        <tr class="hover:bg-zinc-50 transition">
                            <td class="px-6 py-4 font-bold text-zinc-900 text-sm flex items-center gap-2.5">
                                <span class="w-7 h-7 rounded-lg bg-purple-50 border border-purple-200 flex items-center justify-center font-mono text-xs text-purple-700">
                                    {{ strtoupper(substr($tech->name, 0, 2)) }}
                                </span>
                                <span>{{ $tech->name }}</span>
                            </td>
                            <td class="px-6 py-4 font-mono text-purple-700">{{ $tech->slug }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-md bg-zinc-100 border border-zinc-200 text-zinc-700 text-[11px]">
                                    {{ $tech->category }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-mono">{{ $tech->projects_count }} Proyek</td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.technologies.edit', $tech->id) }}" class="p-1.5 rounded-lg text-purple-700 hover:text-purple-700 hover:bg-zinc-100 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.technologies.destroy', $tech->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus teknologi ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-red-600 hover:text-red-700 hover:bg-zinc-100 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-zinc-500">Belum ada teknologi terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
