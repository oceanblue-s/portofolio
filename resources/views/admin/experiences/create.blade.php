<x-admin-layout title="Tambah Pengalaman">
    <x-slot name="header">
        Tambah Pengalaman Kerja
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.experiences.index') }}" class="text-xs font-mono text-zinc-600 hover:text-zinc-900">&larr; Kembali</a>
        </div>

        <form action="{{ route('admin.experiences.store') }}" method="POST" class="space-y-6 bg-white p-8 rounded-3xl border border-zinc-200 shadow-sm">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="company" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Nama Perusahaan / Media <span class="text-purple-700">*</span></label>
                    <input type="text" name="company" id="company" value="{{ old('company') }}" required placeholder="contoh: Berita Bandung Raya" class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                    @error('company') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="position" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Posisi / Jabatan <span class="text-purple-700">*</span></label>
                    <input type="text" name="position" id="position" value="{{ old('position') }}" required placeholder="contoh: Web Management Administrator" class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                    @error('position') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <label for="start_date" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Mulai <span class="text-purple-700">*</span></label>
                    <input type="text" name="start_date" id="start_date" value="{{ old('start_date') }}" required placeholder="Des 2024" class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                    @error('start_date') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="end_date" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Selesai</label>
                    <input type="text" name="end_date" id="end_date" value="{{ old('end_date') }}" placeholder="Apr 2026 / Present" class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                    @error('end_date') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="sort_order" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Urutan Tampil <span class="text-purple-700">*</span></label>
                    <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', 1) }}" required min="0" class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                    @error('sort_order') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="location" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Lokasi (Opsional)</label>
                <input type="text" name="location" id="location" value="{{ old('location', 'Bandung, Jawa Barat') }}" class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
            </div>

            <div>
                <label for="description" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Deskripsi Tanggung Jawab &amp; Kontribusi <span class="text-purple-700">*</span></label>
                <textarea name="description" id="description" rows="4" required placeholder="Jelaskan peran teknis, pengelolaan server, troubleshooting..." class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">{{ old('description') }}</textarea>
                @error('description') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4 border-t border-zinc-200 flex justify-end gap-3">
                <a href="{{ route('admin.experiences.index') }}" class="px-4 py-2 rounded-xl text-xs text-zinc-600 hover:text-zinc-900 bg-zinc-100">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-semibold text-white bg-purple-700 hover:bg-purple-600 transition">Simpan Pengalaman</button>
            </div>
        </form>
    </div>
</x-admin-layout>
