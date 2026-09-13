<x-admin-layout :title="'Pesan dari ' . $message->name">
    <x-slot name="header">
        Detail Pesan Masuk
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="mb-6 flex items-center justify-between">
            <a href="{{ route('admin.messages.index') }}" class="text-xs font-mono text-zinc-400 hover:text-white">&larr; Kembali ke Inbox</a>
            <div class="flex items-center gap-2">
                <form method="POST" action="{{ route('admin.messages.destroy', $message->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3.5 py-1.5 rounded-xl text-xs font-medium text-red-400 hover:text-red-300 bg-red-950/40 border border-red-800/40 transition">
                        Hapus Pesan
                    </button>
                </form>
            </div>
        </div>

        <div class="bg-[#121216] p-8 sm:p-10 rounded-3xl border border-zinc-800/90 shadow-2xl space-y-6">
            <!-- Message Header Info -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-zinc-800">
                <div>
                    <h3 class="text-xl font-bold text-white tracking-tight">{{ $message->name }}</h3>
                    <a href="mailto:{{ $message->email }}" class="text-xs font-mono text-purple-400 hover:underline">
                        {{ $message->email }}
                    </a>
                </div>
                <div class="text-xs font-mono text-zinc-500">
                    <div>Diterima: {{ $message->created_at->format('d M Y, H:i') }} WIB</div>
                    <div class="text-[10px] text-zinc-600 mt-0.5">({{ $message->created_at->diffForHumans() }})</div>
                </div>
            </div>

            <!-- Subject -->
            <div>
                <span class="text-[10px] font-mono uppercase tracking-widest text-zinc-500 block mb-1">Subjek / Topik Diskusi</span>
                <div class="text-base font-semibold text-white">
                    {{ $message->subject ?? '(Tidak ada subjek)' }}
                </div>
            </div>

            <!-- Message Body -->
            <div class="pt-2">
                <span class="text-[10px] font-mono uppercase tracking-widest text-zinc-500 block mb-2">Isi Pesan</span>
                <div class="p-6 rounded-2xl bg-[#17171C] border border-zinc-800 text-sm text-zinc-200 leading-relaxed whitespace-pre-line font-sans">
                    {{ $message->message }}
                </div>
            </div>

            <!-- Reply Button -->
            <div class="pt-6 border-t border-zinc-800 flex items-center justify-between">
                <span class="text-xs text-zinc-500 font-mono">Status: Ditandai telah dibaca</span>
                <a href="mailto:{{ $message->email }}?subject=Re: {{ urlencode($message->subject ?? 'Inquiry Balasan') }}" class="px-5 py-2.5 rounded-xl bg-purple-700 hover:bg-purple-600 text-white text-xs font-semibold shadow-md shadow-purple-900/30 transition inline-flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>Balas via Email ({{ $message->email }})</span>
                </a>
            </div>
        </div>
    </div>
</x-admin-layout>
