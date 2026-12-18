<x-public-layout 
    title="Contact &amp; Inquiries | M. Rakha Mughits Wijaya"
    description="Hubungi M. Rakha Mughits Wijaya untuk konsultasi proyek web, pengembangan aplikasi Laravel, administrasi server, atau kemitraan digital.">

    <div class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <x-section-header 
            badge="// HUBUNGI SAYA"
            title="Mari Berdiskusi &amp; <span class='gradient-text'>Berkolaborasi</span>"
            description="Punya kebutuhan proyek web, ingin berkonsultasi mengenai infrastruktur server, atau ingin menjalin koneksi profesional? Kirimkan pesan Anda melalui formulir di bawah ini." />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 mt-8 items-start">
            <!-- Left 5 Columns: Direct Contact Details & Info -->
            <div class="lg:col-span-5 space-y-6">
                <div class="p-8 rounded-3xl bg-white border border-zinc-200 shadow-sm space-y-6">
                    <h3 class="text-xl font-bold text-zinc-900 tracking-tight">Informasi Kontak Langsung</h3>
                    <p class="text-sm text-zinc-600 leading-relaxed">
                        Saya selalu antusias menyambut peluang baru, mulai dari pembangunan platform baru, pemeliharaan sistem yang sudah berjalan, hingga peran teknis dalam tim Anda.
                    </p>

                    <div class="space-y-4 pt-2">
                        <!-- Location -->
                        <div class="flex items-center gap-4 p-4 rounded-2xl bg-zinc-50 border border-zinc-200">
                            <div class="w-10 h-10 rounded-xl bg-purple-50 border border-purple-200 flex items-center justify-center text-purple-700 shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <span class="text-[10px] font-mono text-zinc-500 uppercase block">Lokasi &amp; Domisili</span>
                                <span class="text-sm font-semibold text-zinc-900">Bandung, Jawa Barat, Indonesia</span>
                            </div>
                        </div>

                        <!-- University -->
                        <div class="flex items-center gap-4 p-4 rounded-2xl bg-zinc-50 border border-zinc-200">
                            <div class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-200 flex items-center justify-center text-indigo-700 shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                            </div>
                            <div>
                                <span class="text-[10px] font-mono text-zinc-500 uppercase block">Institusi Pendidikan</span>
                                <span class="text-sm font-semibold text-zinc-900">STMIK Mardira Indonesia (Teknik Informatika)</span>
                            </div>
                        </div>

                        <!-- Availability Status -->
                        <div class="flex items-center gap-4 p-4 rounded-2xl bg-zinc-50 border border-zinc-200">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-600 shrink-0">
                                <span class="w-3 h-3 rounded-full bg-emerald-500 animate-pulse"></span>
                            </div>
                            <div>
                                <span class="text-[10px] font-mono text-zinc-500 uppercase block">Status Ketersediaan</span>
                                <span class="text-sm font-semibold text-emerald-700">Open for Projects &amp; Tech Roles</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fast Response Commitment -->
                <div class="p-6 rounded-2xl bg-zinc-50 border border-zinc-200 text-xs text-zinc-600 leading-relaxed">
                    <strong class="text-zinc-900 block mb-1">Catatan Pengiriman:</strong>
                    Setiap pesan yang dikirimkan melalui formulir ini akan tersimpan aman ke dalam database sistem dan langsung dapat ditinjau oleh saya melalui panel admin.
                </div>
            </div>

            <!-- Right 7 Columns: Interactive Contact Form -->
            <div class="lg:col-span-7">
                <div class="p-8 sm:p-10 rounded-3xl bg-white border border-zinc-200 shadow-lg shadow-zinc-200/50 relative">
                    <h3 class="text-2xl font-bold text-zinc-900 mb-2">Kirim Pesan</h3>
                    <p class="text-xs text-zinc-500 mb-8">Isi kolom di bawah ini secara lengkap. Tanggapan akan dikirimkan ke email Anda.</p>

                    <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">
                                Nama Lengkap <span class="text-purple-700">*</span>
                            </label>
                            <input type="text" 
                                   name="name" 
                                   id="name" 
                                   value="{{ old('name') }}" 
                                   required 
                                   placeholder="Masukkan nama Anda..." 
                                   class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-3 text-sm text-zinc-900 placeholder-zinc-400 focus:outline-none focus:bg-white focus:border-purple-600 focus:ring-1 focus:ring-purple-600 transition @error('name') border-red-500 @enderror">
                            @error('name')
                                <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">
                                Alamat Email <span class="text-purple-700">*</span>
                            </label>
                            <input type="email" 
                                   name="email" 
                                   id="email" 
                                   value="{{ old('email') }}" 
                                   required 
                                   placeholder="nama@domain.com" 
                                   class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-3 text-sm text-zinc-900 placeholder-zinc-400 focus:outline-none focus:bg-white focus:border-purple-600 focus:ring-1 focus:ring-purple-600 transition @error('email') border-red-500 @enderror">
                            @error('email')
                                <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Subject -->
                        <div>
                            <label for="subject" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">
                                Subjek / Topik Diskusi
                            </label>
                            <input type="text" 
                                   name="subject" 
                                   id="subject" 
                                   value="{{ old('subject') }}" 
                                   placeholder="contoh: Penawaran Pembuatan Website Portofolio / Konsultasi Server" 
                                   class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-3 text-sm text-zinc-900 placeholder-zinc-400 focus:outline-none focus:bg-white focus:border-purple-600 focus:ring-1 focus:ring-purple-600 transition @error('subject') border-red-500 @enderror">
                            @error('subject')
                                <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Message -->
                        <div>
                            <label for="message" class="block text-xs font-mono uppercase tracking-wider text-zinc-700 mb-2">
                                Isi Pesan <span class="text-purple-700">*</span>
                            </label>
                            <textarea name="message" 
                                      id="message" 
                                      rows="5" 
                                      required 
                                      placeholder="Tuliskan detail pesan, kebutuhan proyek, atau pertanyaan Anda di sini..." 
                                      class="w-full bg-zinc-50 border border-zinc-300 rounded-xl px-4 py-3 text-sm text-zinc-900 placeholder-zinc-400 focus:outline-none focus:bg-white focus:border-purple-600 focus:ring-1 focus:ring-purple-600 transition @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div>
                            <button type="submit" 
                                    class="w-full py-4 rounded-xl bg-gradient-to-r from-purple-700 via-purple-600 to-indigo-700 hover:from-purple-600 hover:to-indigo-600 text-white font-semibold text-sm shadow-lg shadow-purple-200 hover:shadow-purple-300 hover:scale-[1.01] active:scale-[0.99] transition-all duration-200 cursor-pointer flex items-center justify-center gap-2">
                                <span>Kirim Pesan Sekarang</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</x-public-layout>
