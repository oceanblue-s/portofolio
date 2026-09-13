<x-admin-layout title="Sertifikat">
    <x-slot name="header">
        Manajemen Sertifikasi &amp; Lisensi
    </x-slot>

    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-white tracking-tight">Sertifikat &amp; Kredensial</h2>
                <p class="text-xs text-zinc-400">Sertifikasi keahlian web development dan administrasi server.</p>
            </div>
            <a href="{{ route('admin.certificates.create') }}" class="px-4 py-2.5 rounded-xl bg-purple-700 hover:bg-purple-600 text-white font-semibold text-xs transition shadow-lg shadow-purple-900/30 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Sertifikat</span>
            </a>
        </div>

        <div class="rounded-2xl bg-[#121216] border border-zinc-800/90 overflow-hidden shadow-xl">
            <table class="w-full text-left text-xs text-zinc-300">
                <thead class="bg-[#17171C] text-zinc-400 uppercase font-mono border-b border-zinc-800 text-[11px]">
                    <tr>
                        <th class="px-6 py-3.5">Nama Sertifikasi</th>
                        <th class="px-6 py-3.5">Penerbit (Issuer)</th>
                        <th class="px-6 py-3.5">Tahun Terbit</th>
                        <th class="px-6 py-3.5">Tautan Kredensial</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/60">
                    @forelse ($certificates as $cert)
                        <tr class="hover:bg-zinc-900/40 transition">
                            <td class="px-6 py-4 font-bold text-white text-sm">
                                {{ $cert->title }}
                            </td>
                            <td class="px-6 py-4 font-medium text-zinc-300">{{ $cert->issuer }}</td>
                            <td class="px-6 py-4 font-mono text-zinc-400">{{ $cert->issued_at ?? '-' }}</td>
                            <td class="px-6 py-4 font-mono text-purple-400">
                                @if ($cert->credential_url)
                                    <a href="{{ $cert->credential_url }}" target="_blank" class="hover:underline">Buka Link &rarr;</a>
                                @else
                                    <span class="text-zinc-600">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.certificates.edit', $cert->id) }}" class="p-1.5 rounded-lg text-purple-400 hover:text-purple-300 hover:bg-zinc-800 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.certificates.destroy', $cert->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus sertifikat ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-red-400 hover:text-red-300 hover:bg-zinc-800 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-zinc-500">Belum ada sertifikat terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
