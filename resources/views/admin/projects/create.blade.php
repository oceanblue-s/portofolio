<x-admin-layout title="Tambah Proyek Baru">
    <x-slot name="header">
        Tambah Proyek Showcase Baru
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <div class="mb-6 flex items-center justify-between">
            <a href="{{ route('admin.projects.index') }}" class="inline-flex items-center gap-1.5 text-xs font-mono text-zinc-400 hover:text-white transition">
                &larr; Kembali ke Daftar Proyek
            </a>
        </div>

        <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8 bg-[#121216] p-8 sm:p-10 rounded-3xl border border-zinc-800/90 shadow-2xl">
            @csrf

            <!-- Form Grid: Core Information -->
            <div class="space-y-6">
                <h3 class="text-sm font-mono uppercase tracking-widest text-purple-400 font-semibold border-b border-zinc-800 pb-3">Informasi Pokok Proyek</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="title" class="block text-xs font-mono uppercase tracking-wider text-zinc-300 mb-2">Judul Proyek / Domain <span class="text-purple-400">*</span></label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}" required placeholder="contoh: BeritaBandungRaya.com" class="w-full bg-[#18181C] border border-zinc-700/80 rounded-xl px-4 py-2.5 text-sm text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                        @error('title') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="slug" class="block text-xs font-mono uppercase tracking-wider text-zinc-300 mb-2">Slug URL (Opsional)</label>
                        <input type="text" name="slug" id="slug" value="{{ old('slug') }}" placeholder="otomatis digenerate jika kosong" class="w-full bg-[#18181C] border border-zinc-700/80 rounded-xl px-4 py-2.5 text-sm text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                        @error('slug') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="category_id" class="block text-xs font-mono uppercase tracking-wider text-zinc-300 mb-2">Kategori Proyek <span class="text-purple-400">*</span></label>
                        <select name="category_id" id="category_id" required class="w-full bg-[#18181C] border border-zinc-700/80 rounded-xl px-4 py-2.5 text-sm text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                            <option value="">Pilih Kategori...</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="role" class="block text-xs font-mono uppercase tracking-wider text-zinc-300 mb-2">Peran / Role <span class="text-purple-400">*</span></label>
                        <input type="text" name="role" id="role" value="{{ old('role') }}" required placeholder="contoh: Web &amp; Infrastructure Administrator" class="w-full bg-[#18181C] border border-zinc-700/80 rounded-xl px-4 py-2.5 text-sm text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                        @error('role') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="website_url" class="block text-xs font-mono uppercase tracking-wider text-zinc-300 mb-2">Website URL (Eksternal)</label>
                        <input type="url" name="website_url" id="website_url" value="{{ old('website_url') }}" placeholder="https://example.com" class="w-full bg-[#18181C] border border-zinc-700/80 rounded-xl px-4 py-2.5 text-sm text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                        @error('website_url') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="sort_order" class="block text-xs font-mono uppercase tracking-wider text-zinc-300 mb-2">Urutan Tampil (Sort Order) <span class="text-purple-400">*</span></label>
                        <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', 1) }}" required min="0" class="w-full bg-[#18181C] border border-zinc-700/80 rounded-xl px-4 py-2.5 text-sm text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                        @error('sort_order') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="short_description" class="block text-xs font-mono uppercase tracking-wider text-zinc-300 mb-2">Ringkasan Singkat (Short Description) <span class="text-purple-400">*</span></label>
                    <textarea name="short_description" id="short_description" rows="2" required placeholder="Deskripsi ringkas yang tampil pada kartu proyek..." class="w-full bg-[#18181C] border border-zinc-700/80 rounded-xl px-4 py-2.5 text-sm text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500">{{ old('short_description') }}</textarea>
                    @error('short_description') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="description" class="block text-xs font-mono uppercase tracking-wider text-zinc-300 mb-2">Deskripsi Lengkap / Overview Case Study</label>
                    <textarea name="description" id="description" rows="5" placeholder="Penjelasan mendalam arsitektur dan latar belakang proyek..." class="w-full bg-[#18181C] border border-zinc-700/80 rounded-xl px-4 py-2.5 text-sm text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500">{{ old('description') }}</textarea>
                    @error('description') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Responsibilities & Key Features -->
            <div class="space-y-6 pt-4 border-t border-zinc-800">
                <h3 class="text-sm font-mono uppercase tracking-widest text-purple-400 font-semibold border-b border-zinc-800 pb-3">Detail Kontribusi &amp; Fitur</h3>

                <div>
                    <label for="responsibilities_text" class="block text-xs font-mono uppercase tracking-wider text-zinc-300 mb-1">Tanggung Jawab Teknis (1 Baris Per Poin)</label>
                    <span class="text-[11px] text-zinc-500 block mb-2">Tuliskan tanggung jawab nyata Anda, pisahkan setiap poin dengan baris baru (enter).</span>
                    <textarea name="responsibilities_text" id="responsibilities_text" rows="4" placeholder="Pengelolaan infrastruktur teknis web dan server hosting&#10;Administrasi sistem manajemen konten&#10;Optimasi kecepatan muat halaman" class="w-full bg-[#18181C] border border-zinc-700/80 rounded-xl px-4 py-2.5 text-xs sm:text-sm text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500">{{ old('responsibilities_text') }}</textarea>
                </div>

                <div>
                    <label for="key_features_text" class="block text-xs font-mono uppercase tracking-wider text-zinc-300 mb-1">Fitur Utama Sistem (1 Baris Per Poin)</label>
                    <span class="text-[11px] text-zinc-500 block mb-2">Tuliskan fitur unggulan sistem, pisahkan setiap poin dengan baris baru (enter).</span>
                    <textarea name="key_features_text" id="key_features_text" rows="4" placeholder="High-availability News Engine&#10;Mobile-first Responsive Layout&#10;SEO Article Taxonomy" class="w-full bg-[#18181C] border border-zinc-700/80 rounded-xl px-4 py-2.5 text-xs sm:text-sm text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500">{{ old('key_features_text') }}</textarea>
                </div>
            </div>

            <!-- Tech Stack & Media -->
            <div class="space-y-6 pt-4 border-t border-zinc-800">
                <h3 class="text-sm font-mono uppercase tracking-widest text-purple-400 font-semibold border-b border-zinc-800 pb-3">Teknologi &amp; Hero Screenshot</h3>

                <div>
                    <label class="block text-xs font-mono uppercase tracking-wider text-zinc-300 mb-3">Pilih Stack Teknologi Yang Digunakan:</label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                        @foreach ($technologies as $tech)
                            <label class="flex items-center gap-2 p-2.5 rounded-xl bg-[#18181C] border border-zinc-800 hover:border-zinc-700 cursor-pointer text-xs text-zinc-300">
                                <input type="checkbox" name="technologies[]" value="{{ $tech->id }}" {{ in_array($tech->id, old('technologies', [])) ? 'checked' : '' }} class="rounded bg-zinc-900 border-zinc-700 text-purple-600 focus:ring-purple-500">
                                <span>{{ $tech->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label for="hero_image" class="block text-xs font-mono uppercase tracking-wider text-zinc-300 mb-2">Upload Hero Screenshot (Opsional)</label>
                    <input type="file" name="hero_image" id="hero_image" accept="image/*" class="w-full text-xs text-zinc-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-purple-950 file:text-purple-300 hover:file:bg-purple-900 cursor-pointer bg-[#18181C] p-2 rounded-xl border border-zinc-800">
                    @error('hero_image') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center gap-6 pt-2">
                    <label class="flex items-center gap-2 cursor-pointer text-xs text-zinc-300">
                        <input type="checkbox" name="published" value="1" {{ old('published', '1') ? 'checked' : '' }} class="rounded bg-zinc-900 border-zinc-700 text-purple-600 focus:ring-purple-500">
                        <span class="font-medium">Publikasikan (Published)</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer text-xs text-zinc-300">
                        <input type="checkbox" name="featured" value="1" {{ old('featured') ? 'checked' : '' }} class="rounded bg-zinc-900 border-zinc-700 text-purple-600 focus:ring-purple-500">
                        <span class="font-medium">Jadikan Proyek Unggulan (Featured di Home)</span>
                    </label>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="pt-6 border-t border-zinc-800 flex items-center justify-end gap-3">
                <a href="{{ route('admin.projects.index') }}" class="px-5 py-2.5 rounded-xl text-xs font-semibold text-zinc-400 hover:text-white bg-zinc-900 hover:bg-zinc-800 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl text-xs font-semibold text-white bg-purple-700 hover:bg-purple-600 shadow-lg shadow-purple-900/40 transition">
                    Simpan Proyek
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
