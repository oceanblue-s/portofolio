<x-admin-layout title="Tambah Pendidikan">
    <x-slot name="header">
        Tambah Riwayat Pendidikan
    </x-slot>

    <div class="max-w-xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.educations.index') }}" class="text-xs font-mono text-zinc-600 hover:text-zinc-900">&larr; Kembali</a>
        </div>

        <form action="{{ route('admin.educations.store') }}" method="POST" class="space-y-6 bg-white p-8 rounded-3xl border border-zinc-200 shadow-sm">
            @csrf

            <div>
                <label for="institution" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Institusi Pendidikan <span class="text-purple-700">*</span></label>
                <input type="text" name="institution" id="institution" value="{{ old('institution') }}" required placeholder="contoh: STMIK Mardira Indonesia" class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                @error('institution') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="program" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Program Studi / Jurusan <span class="text-purple-700">*</span></label>
                <input type="text" name="program" id="program" value="{{ old('program') }}" required placeholder="contoh: S1 Teknik Informatika" class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                @error('program') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label for="start_year" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Tahun Mulai <span class="text-purple-700">*</span></label>
                    <input type="text" name="start_year" id="start_year" value="{{ old('start_year', '2023') }}" required class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                </div>

                <div>
                    <label for="end_year" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Tahun Lulus (Opsional)</label>
                    <input type="text" name="end_year" id="end_year" value="{{ old('end_year') }}" placeholder="Present / 2027" class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Fokus Pendalaman &amp; Keterangan</label>
                <textarea name="description" id="description" rows="3" placeholder="contoh: Pendalaman Manajemen Sistem Informasi, Jaringan Komputer, Web..." class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="flex items-center gap-2 cursor-pointer text-xs text-zinc-700">
                    <input type="checkbox" name="is_current" value="1" {{ old('is_current', '1') ? 'checked' : '' }} class="rounded bg-zinc-100 border-zinc-300 text-purple-600 focus:ring-purple-500">
                    <span>Saat Ini Masih Menempuh Pendidikan (Active Student)</span>
                </label>
            </div>

            <div class="pt-4 border-t border-zinc-200 flex justify-end gap-3">
                <a href="{{ route('admin.educations.index') }}" class="px-4 py-2 rounded-xl text-xs text-zinc-600 hover:text-zinc-900 bg-zinc-100">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-semibold text-white bg-purple-700 hover:bg-purple-600 transition">Simpan Data</button>
            </div>
        </form>
    </div>
</x-admin-layout>
