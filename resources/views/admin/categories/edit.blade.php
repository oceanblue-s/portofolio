<x-admin-layout :title="'Edit Kategori: ' . $category->name">
    <x-slot name="header">
        Edit Kategori: {{ $category->name }}
    </x-slot>

    <div class="max-w-xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.categories.index') }}" class="text-xs font-mono text-zinc-600 hover:text-zinc-900">&larr; Kembali</a>
        </div>

        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="space-y-6 bg-white p-8 rounded-3xl border border-zinc-200 shadow-sm">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Nama Kategori <span class="text-purple-700">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" required class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="slug" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Slug <span class="text-purple-700">*</span></label>
                <input type="text" name="slug" id="slug" value="{{ old('slug', $category->slug) }}" required class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                @error('slug') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Deskripsi Kategori</label>
                <textarea name="description" id="description" rows="3" class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">{{ old('description', $category->description) }}</textarea>
                @error('description') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4 border-t border-zinc-200 flex justify-end gap-3">
                <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 rounded-xl text-xs text-zinc-600 hover:text-zinc-900 bg-zinc-100">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-semibold text-white bg-purple-700 hover:bg-purple-600 transition">Perbarui Kategori</button>
            </div>
        </form>
    </div>
</x-admin-layout>
