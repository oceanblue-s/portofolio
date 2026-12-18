<x-admin-layout :title="'Edit Sertifikat: ' . $certificate->title">
    <x-slot name="header">
        Edit Sertifikat: {{ $certificate->title }}
    </x-slot>

    <div class="max-w-xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.certificates.index') }}" class="text-xs font-mono text-zinc-600 hover:text-zinc-900">&larr; Kembali</a>
        </div>

        <form action="{{ route('admin.certificates.update', $certificate->id) }}" method="POST" class="space-y-6 bg-white p-8 rounded-3xl border border-zinc-200 shadow-sm">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Nama Sertifikasi / Lisensi <span class="text-purple-700">*</span></label>
                <input type="text" name="title" id="title" value="{{ old('title', $certificate->title) }}" required class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                @error('title') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="issuer" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Institusi Penerbit <span class="text-purple-700">*</span></label>
                <input type="text" name="issuer" id="issuer" value="{{ old('issuer', $certificate->issuer) }}" required class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                @error('issuer') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label for="issued_at" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Tahun / Tanggal Terbit</label>
                    <input type="text" name="issued_at" id="issued_at" value="{{ old('issued_at', $certificate->issued_at) }}" class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                </div>

                <div>
                    <label for="credential_url" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">Tautan Kredensial URL</label>
                    <input type="url" name="credential_url" id="credential_url" value="{{ old('credential_url', $certificate->credential_url) }}" class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-2.5 text-sm text-zinc-900 focus:border-purple-500 focus:ring-1 focus:ring-purple-500">
                </div>
            </div>

            <div class="pt-4 border-t border-zinc-200 flex justify-end gap-3">
                <a href="{{ route('admin.certificates.index') }}" class="px-4 py-2 rounded-xl text-xs text-zinc-600 hover:text-zinc-900 bg-zinc-100">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-semibold text-white bg-purple-700 hover:bg-purple-600 transition">Perbarui Sertifikat</button>
            </div>
        </form>
    </div>
</x-admin-layout>
