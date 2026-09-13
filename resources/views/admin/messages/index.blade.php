<x-admin-layout title="Inbox Pesan Masuk">
    <x-slot name="header">
        Inbox Pesan Masuk (Contact Inquiries)
    </x-slot>

    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-white tracking-tight">Pesan &amp; Formulir Kontak</h2>
                <p class="text-xs text-zinc-400">Pesan langsung yang dikirim oleh pengunjung atau mitra melalui halaman Contact.</p>
            </div>
        </div>

        <div class="rounded-2xl bg-[#121216] border border-zinc-800/90 overflow-hidden shadow-xl">
            <table class="w-full text-left text-xs text-zinc-300">
                <thead class="bg-[#17171C] text-zinc-400 uppercase font-mono border-b border-zinc-800 text-[11px]">
                    <tr>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5">Pengirim</th>
                        <th class="px-6 py-3.5">Email</th>
                        <th class="px-6 py-3.5">Subjek &amp; Pesan</th>
                        <th class="px-6 py-3.5">Waktu</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/60">
                    @forelse ($messages as $msg)
                        <tr class="hover:bg-zinc-900/40 transition {{ !$msg->isRead() ? 'bg-purple-950/20' : '' }}">
                            <td class="px-6 py-4">
                                @if (!$msg->isRead())
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-mono bg-purple-950 text-purple-300 border border-purple-800/60 font-bold">Baru</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-mono bg-zinc-800 text-zinc-400">Dibaca</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-bold text-white">{{ $msg->name }}</td>
                            <td class="px-6 py-4 font-mono text-zinc-400">{{ $msg->email }}</td>
                            <td class="px-6 py-4 max-w-xs sm:max-w-md">
                                <div class="font-semibold text-white truncate">{{ $msg->subject ?? 'Tanpa Subjek' }}</div>
                                <div class="text-[11px] text-zinc-500 truncate mt-0.5">{{ $msg->message }}</div>
                            </td>
                            <td class="px-6 py-4 font-mono text-zinc-500 whitespace-nowrap">{{ $msg->created_at->diffForHumans() }}</td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.messages.show', $msg->id) }}" class="px-3 py-1.5 rounded-lg text-purple-300 bg-purple-950/60 border border-purple-800/60 hover:bg-purple-900/70 transition font-medium">
                                        Baca Detail
                                    </a>
                                    <form method="POST" action="{{ route('admin.messages.destroy', $msg->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-red-400 hover:text-red-300 hover:bg-zinc-800 transition" title="Hapus Pesan">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-zinc-500">
                                Belum ada pesan masuk di inbox.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-2">
            {{ $messages->links() }}
        </div>
    </div>
</x-admin-layout>
