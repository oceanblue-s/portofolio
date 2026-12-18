<x-admin-layout :title="'Edit Pengalaman: ' . $experience->company">
    <x-slot name="header">
        Edit Pengalaman: {{ $experience->company }}
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.experiences.index') }}" class="text-xs font-mono text-zinc-600 hover:text-zinc-900">&larr; Kembali</a>
        </div>

        <form action="{{ route('admin.experiences.update', $experience->id) }}" method="POST" class="space-y-6 bg-white p-8 rounded-3xl border border-zinc-200 shadow-sm">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="company" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Nama Perusahaan / Media <span class="text-purple-700">*</span></label>
                    <input type="text" name="company" id="company" value="{{ old('company', $experience->company) }}" required class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                    @error('company') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="position" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Posisi / Jabatan <span class="text-purple-700">*</span></label>
                    <input type="text" name="position" id="position" value="{{ old('position', $experience->position) }}" required class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                    @error('position') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <label for="start_date" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Mulai <span class="text-purple-700">*</span></label>
                    <input type="text" name="start_date" id="start_date" value="{{ old('start_date', $experience->start_date) }}" required class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                    @error('start_date') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="end_date" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Selesai</label>
                    <input type="text" name="end_date" id="end_date" value="{{ old('end_date', $experience->end_date) }}" class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                    @error('end_date') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="sort_order" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Urutan Tampil <span class="text-purple-700">*</span></label>
                    <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $experience->sort_order) }}" required min="0" class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                    @error('sort_order') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="location" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Lokasi (Opsional)</label>
                <input type="text" name="location" id="location" value="{{ old('location', $experience->location) }}" class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
            </div>

            <div>
                <label for="description" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Deskripsi Tanggung Jawab &amp; Kontribusi <span class="text-purple-700">*</span></label>
                <textarea name="description" id="description" rows="4" required class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">{{ old('description', $experience->description) }}</textarea>
                @error('description') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4 border-t border-zinc-200 flex justify-end gap-3">
                <a href="{{ route('admin.experiences.index') }}" class="px-4 py-2 rounded-xl text-xs text-zinc-600 hover:text-zinc-900 bg-zinc-100">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-semibold text-white bg-purple-700 hover:bg-purple-600 transition">Perbarui Pengalaman</button>
            </div>
        </form>
    </div>
</x-admin-layout>
