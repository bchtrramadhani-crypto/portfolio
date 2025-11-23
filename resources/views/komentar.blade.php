<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <!-- Judul Halaman -->
    <h1 class="text-xl font-bold text-gray-900 mb-6 text-center">Halaman Komentar</h1>

    <!-- Formulir Komentar (tampilan saja) -->
    <div class="max-w-2xl mx-auto bg-white p-6 rounded-2xl shadow-lg">
        <form class="space-y-4">
            <div>
                <label for="name" class="block text-gray-700 font-medium">Nama</label>
                <input type="text" id="name" 
                       class="w-full mt-1 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400"
                       placeholder="Masukkan nama Anda">
            </div>

            <div>
                <label for="email" class="block text-gray-700 font-medium">Email</label>
                <input type="email" id="email" 
                       class="w-full mt-1 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400"
                       placeholder="Masukkan email Anda">
            </div>

            <div>
                <label for="message" class="block text-gray-700 font-medium">Komentar</label>
                <textarea id="message" rows="4"
                          class="w-full mt-1 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400"
                          placeholder="Tulis komentar Anda di sini..."></textarea>
            </div>

            <button type="button" 
                    class="bg-amber-500 text-white font-bold px-6 py-3 rounded-full hover:bg-amber-600 transition-all duration-300">
                Kirim Komentar
            </button>
        </form>
    </div>

    <!-- Daftar Komentar (tampilan dummy) -->
    <div class="max-w-2xl mx-auto mt-12 space-y-6">
        <div class="bg-gray-50 p-4 rounded-xl shadow-sm border border-gray-100">
            <p class="text-gray-800 font-semibold">Nama Pengguna</p>
            <p class="text-gray-600 text-sm mb-2">12 Nov 2025 10:30</p>
            <p class="text-gray-700">Ini adalah contoh komentar.</p>
        </div>

        <div class="bg-gray-50 p-4 rounded-xl shadow-sm border border-gray-100">
            <p class="text-gray-800 font-semibold">Pengunjung Lain</p>
            <p class="text-gray-600 text-sm mb-2">11 Nov 2025 15:45</p>
            <p class="text-gray-700">Komentar kedua sebagai contoh tampilan.</p>
        </div>
    </div>
</x-layout>
