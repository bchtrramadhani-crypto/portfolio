<x-layout>
  <x-slot:title>{{ $title }}</x-slot:title>

  <!-- ========================================================= -->
  <!-- HERO / JUDUL HALAMAN -->
  <!-- ========================================================= -->
  <section class="bg-gradient-to-r from-blue-900 via-blue-800 to-blue-950 text-white py-28 text-center relative overflow-hidden">
    <div class="max-w-3xl mx-auto px-6 relative z-10">
      <h1 class="text-5xl md:text-6xl font-extrabold mb-4 tracking-tight">Tentang Saya</h1>
      <p class="text-lg md:text-xl text-gray-300">
        Bachtiar Ramadhani adalah fotografer profesional yang keahliannya diperluas menjadi solusi visual terpadu, menyediakan Rental Kamera terbaik untuk proyek Anda dan tim Videografi serta Produksi Film sinematik untuk mewujudkan cerita Anda dengan presisi dan keindahan.
      </p>
    </div>

    <!-- Dekorasi Bokeh -->
    <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-yellow-500 opacity-20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-1/3 w-[400px] h-[400px] bg-blue-500 opacity-10 rounded-full blur-2xl"></div>
  </section>

  <!-- ========================================================= -->
  <!-- PROFIL & DESKRIPSI -->
  <!-- ========================================================= -->
  <section class="max-w-5xl mx-auto mt-16 px-6 text-center">
    <!-- Foto Profil -->
    <img src="/images/rama.jpeg"
         alt="Foto Bachtiar"
         class="w-44 h-44 rounded-full mx-auto mb-6 border-4 border-yellow-500 shadow-xl object-cover transition-transform hover:scale-105">

    <!-- Deskripsi -->
    <p class="text-gray-700 text-lg md:text-xl leading-relaxed mb-10 max-w-3xl mx-auto">
      Saya adalah seorang <span class="font-semibold text-gray-800">fotografer profesional</span> dengan pengalaman lebih dari 4 tahun,
      fokus pada <span class="text-yellow-500 font-semibold">desain grafis, videografi, dan fotografi produk</span>.  
      Sebagai profesional kreatif multidisiplin, saya berkomitmen untuk mengubah visi menjadi hasil visual berkualitas tinggi —
      dengan keahlian utama dalam fotografi potret manusia, landscape, dan produk.  
      Setiap bingkai bagi saya adalah <span class="font-semibold text-gray-800">cerita yang diceritakan lewat cahaya</span>,
      didukung kemampuan teknis mumpuni dalam penyuntingan foto dan video menggunakan perangkat lunak industri profesional.
      Saya juga mengelola bisnis rental peralatan sendiri, yang membuktikan kemampuan saya dalam manajemen aset, operasional,
      dan logistik untuk memastikan setiap proyek berjalan dengan kualitas terbaik.
    </p>

    <!-- ========================================================= -->
    <!-- VISI & MISI -->
    <!-- ========================================================= -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mt-12">
      <!-- VISI -->
      <div class="bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition-all duration-300">
        <div class="flex items-center mb-4">
          <div class="bg-yellow-500 text-white p-3 rounded-full mr-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
          </div>
          <h3 class="text-xl font-bold text-gray-800">Visi</h3>
        </div>
        <p class="text-gray-600 leading-relaxed">
          Menjadi mitra visual terintegrasi yang terdepan dan paling terpercaya di Indonesia, diakui atas keunggulan dalam fotografi, produksi film sinematik, dan penyediaan layanan rental peralatan dengan kualitas terbaik, menjadi katalis bagi setiap cerita untuk diabadikan secara sempurna.
        </p>
      </div>

      <!-- MISI -->
      <div class="bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition-all duration-300">
        <div class="flex items-center mb-4">
          <div class="bg-yellow-500 text-white p-3 rounded-full mr-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12h6m-6 4h6M5 8h14M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
          </div>
          <h3 class="text-xl font-bold text-gray-800">Misi</h3>
        </div>
        <ul class="text-gray-600 list-disc list-inside space-y-2 leading-relaxed">
          <li>Memberikan layanan fotografi yang menangkap setiap momen dengan kreativitas, presisi, dan standar kualitas artistik tertinggi.</li>
          <li>Melaksanakan jasa videografi dan produksi film profesional yang berfokus pada penceritaan kuat (storytelling) dan menghasilkan karya dengan kualitas sinematik yang unggul.</li>
          <li>Menyediakan karya visual berkualitas untuk klien dan publik.</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- ========================================================= -->
  <!-- LATAR BELAKANG PENDIDIKAN -->
  <!-- ========================================================= -->
  <section class="max-w-5xl mx-auto mt-20 px-6">
    <h2 class="text-4xl font-extrabold text-gray-900 mb-12 text-center tracking-tight">Latar Belakang Pendidikan</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
      <!-- Pendidikan 1 -->
      <div class="bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition-all duration-300 border border-gray-100">
        <div class="flex items-center mb-3">
          <div class="bg-blue-900 text-white p-3 rounded-full mr-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 14l9-5-9-5-9 5 9 5z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 14l6.16-3.422A12.083 12.083 0 0118 13.5V20a1 1 0 01-1 1H7a1 1 0 01-1-1v-6.5a12.083 12.083 0 01-.16-.922L12 14z" />
            </svg>
          </div>
          <h3 class="text-xl font-bold text-gray-800">SMA Negeri 2 Brebes</h3>
        </div>
        <p class="text-gray-600 leading-relaxed mb-2">Jurusan: Multimedia</p>
        <p class="text-gray-500 text-sm italic">2020 – 2023</p>
      </div>

      <!-- Pendidikan 2 -->
      <div class="bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition-all duration-300 border border-gray-100">
        <div class="flex items-center mb-3">
          <div class="bg-blue-900 text-white p-3 rounded-full mr-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 14l9-5-9-5-9 5 9 5z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 14l6.16-3.422A12.083 12.083 0 0118 13.5V20a1 1 0 01-1 1H7a1 1 0 01-1-1v-6.5a12.083 12.083 0 01-.16-.922L12 14z" />
            </svg>
          </div>
          <h3 class="text-xl font-bold text-gray-800">Universitas Harkat Negri</h3>
        </div>
        <p class="text-gray-600 leading-relaxed mb-2">Program Studi: Desain Komunikasi Visual</p>
        <p class="text-gray-500 text-sm italic">2023 – Sekarang</p>
      </div>
    </div>
  </section>

  <!-- ========================================================= -->
  <!-- MINAT & KEAHLIAN UMUM -->
  <!-- ========================================================= -->
  <section class="max-w-6xl mx-auto mt-20 mb-24 px-6 text-center">
    <h2 class="text-4xl font-extrabold text-gray-900 mb-12 tracking-tight">Minat & Keahlian Umum</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
      <!-- Fotografi -->
      <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
        <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-yellow-400 to-amber-500 rounded-full flex items-center justify-center">
          <img src="https://cdn-icons-png.flaticon.com/512/3063/3063182.png" class="w-8 h-8" alt="Fotografi">
        </div>
        <h3 class="text-lg font-semibold text-gray-800 mb-2">Fotografi</h3>
        <p class="text-gray-600 text-sm">Memiliki passion tinggi dalam menangkap momen dengan teknik dan komposisi profesional.</p>
      </div>

      <!-- Desain Grafis -->
      <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
        <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-blue-900 to-blue-700 rounded-full flex items-center justify-center">
          <img src="https://cdn-icons-png.flaticon.com/512/2921/2921822.png" class="w-8 h-8" alt="Desain Grafis">
        </div>
        <h3 class="text-lg font-semibold text-gray-800 mb-2">Desain Grafis</h3>
        <p class="text-gray-600 text-sm">Berpengalaman dalam pembuatan desain visual, branding, dan konten digital.</p>
      </div>

      <!-- Videografi -->
      <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
        <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-red-400 to-rose-500 rounded-full flex items-center justify-center">
          <img src="https://cdn-icons-png.flaticon.com/512/2920/2920320.png" class="w-8 h-8" alt="Videografi">
        </div>
        <h3 class="text-lg font-semibold text-gray-800 mb-2">Videografi</h3>
        <p class="text-gray-600 text-sm">Menguasai pengambilan dan penyuntingan video dengan gaya sinematik modern.</p>
      </div>

      <!-- Teknologi & Peralatan -->
      <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
        <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-green-400 to-emerald-500 rounded-full flex items-center justify-center">
          <img src="https://cdn-icons-png.flaticon.com/512/4249/4249670.png" class="w-8 h-8" alt="Teknologi">
        </div>
        <h3 class="text-lg font-semibold text-gray-800 mb-2">Teknologi & Peralatan</h3>
        <p class="text-gray-600 text-sm">Memahami berbagai perangkat kamera, lighting, dan software editing profesional.</p>
      </div>
    </div>
  </section>
</x-layout>
