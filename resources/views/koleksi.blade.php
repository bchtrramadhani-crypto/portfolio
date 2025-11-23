<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <!-- HERO SECTION -->
    <section class="relative text-blue-200 py-28 text-center rounded-b-3xl shadow-2xl bg-cover bg-center" style="background-image: url('/images/dekorasi.jpg');">
        <!-- Overlay -->
        <div class="absolute inset-0 bg-gradient-to-r from-blue-950/80 via-blue-900/70 to-blue-800/80"></div>
        <div class="relative z-10 max-w-3xl mx-auto px-6">
            <h1 class="text-5xl md:text-6xl font-extrabold mb-6 tracking-tight">Portfolio Fotografi Profesional</h1>
            <p class="text-lg md:text-xl mb-10 text-blue-300">
                Hasil dokumentasi dan sesi foto terbaik dari berbagai proyek yang telah saya tangani.
            </p>
            <a href="/" class="inline-block bg-blue-700 text-blue-100 font-bold px-8 py-4 rounded-full shadow-lg hover:bg-blue-600 transition">
                Kembali ke Beranda
            </a>
        </div>
    </section>

    <!-- KOLEKSI FOTO -->
    <section class="max-w-7xl mx-auto mt-24 px-6">
        <h2 class="text-3xl font-bold text-gray-900 mb-12 text-center">Hasil Foto Saya</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <!-- Foto Lamaran -->
            <div class="relative group rounded-2xl overflow-hidden shadow-xl hover:shadow-2xl transition transform hover:scale-105">
                <img src="/images/lamaran.jpeg" alt="Foto Lamaran" class="w-full h-64 object-cover rounded-t-2xl shadow-lg">
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-blue-950 via-transparent to-transparent p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Foto Lamaran</h3>
                    <a href="/portfolio/lamaran" class="inline-block bg-blue-700 hover:bg-blue-600 text-blue-100 font-semibold px-4 py-2 rounded-full transition">
                        Lihat Semua
                    </a>
                </div>
            </div>

            <!-- Foto Ulang Tahun -->
            <div class="relative group rounded-2xl overflow-hidden shadow-xl hover:shadow-2xl transition transform hover:scale-105">
                <img src="/images/ulangtahun.jpeg" alt="Foto Ulang Tahun" class="w-full h-64 object-cover rounded-t-2xl shadow-lg">
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-blue-950 via-transparent to-transparent p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Foto Ulang Tahun</h3>
                    <a href="/portfolio/ultah" class="inline-block bg-blue-700 hover:bg-blue-600 text-blue-100 font-semibold px-4 py-2 rounded-full transition">
                        Lihat Semua
                    </a>
                </div>
            </div>

            <!-- Foto Wisuda -->
            <div class="relative group rounded-2xl overflow-hidden shadow-xl hover:shadow-2xl transition transform hover:scale-105">
                <img src="/images/couple.jpeg" alt="Foto Wisuda" class="w-full h-64 object-cover rounded-t-2xl shadow-lg">
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-blue-950 via-transparent to-transparent p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Foto Studio</h3>
                    <a href="/portfolio/wisuda" class="inline-block bg-blue-700 hover:bg-blue-600 text-blue-100 font-semibold px-4 py-2 rounded-full transition">
                        Lihat Semua
                    </a>
                </div>
            </div>

            <!-- Foto Dokumentasi -->
            <div class="relative group rounded-2xl overflow-hidden shadow-xl hover:shadow-2xl transition transform hover:scale-105">
                <img src="/images/adek.jpeg" alt="Foto Dokumentasi" class="w-full h-64 object-cover rounded-t-2xl shadow-lg">
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-blue-950 via-transparent to-transparent p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Foto Fesenshow</h3>
                    <a href="/portfolio/dokumentasi" class="inline-block bg-blue-700 hover:bg-blue-600 text-blue-100 font-semibold px-4 py-2 rounded-full transition">
                        Lihat Semua
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="mt-32 relative bg-blue-900 text-blue-200 py-24 text-center rounded-t-3xl shadow-inner overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1/2 bg-blue-950 rounded-b-full transform -translate-y-1/2 opacity-30"></div>
        <h2 class="text-3xl font-bold mb-4">Kembali ke Halaman Utama</h2>
        <p class="mb-8 text-blue-300 text-lg">Lihat karya lainnya di halaman utama.</p>
        <a href="/" class="bg-blue-700 hover:bg-blue-600 text-blue-100 font-bold px-8 py-4 rounded-full transition shadow-lg"> 
            Kembali ke Beranda 
        </a>
    </section>
</x-layout>
