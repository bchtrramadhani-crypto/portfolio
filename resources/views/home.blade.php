<x-layout>
  <x-slot:title>{{ $title }}</x-slot:title>

  <!-- ============================= -->
  <!-- HERO / PROFIL FOTOGRAFER -->
  <!-- ============================= -->
  <section class="relative bg-gradient-to-br from-slate-900 via-gray-800 to-slate-700 text-white py-32 overflow-hidden shadow-2xl">
    <!-- Background baru bertema kamera -->
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1600&q=80')] bg-cover bg-center opacity-25"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-gray-900/60 to-transparent"></div>

    <!-- Konten Hero -->
    <div class="relative z-10 max-w-7xl mx-auto px-6 flex flex-col-reverse lg:flex-row items-center gap-12">
      <!-- Teks di Kiri -->
      <div class="flex-1 text-left animate-fade-in">
        <h1 class="text-5xl md:text-6xl font-black mb-4 tracking-wider text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-yellow-300">
          BACHTIAR RAMADHANI
        </h1>
        <p class="text-xl text-gray-100 mb-10 italic font-light">
          Fotografer Profesional | Creative Visual Artist
        </p>

        <div class="space-x-4">
          <a href="#skills"
             class="inline-block bg-gradient-to-r from-amber-500 to-yellow-500 text-gray-900 font-bold px-8 py-4 rounded-full shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 mb-6">
            Keahlian Saya
          </a>
          <a href="/koleksi"
             class="inline-block bg-gradient-to-r from-blue-900 to-blue-800 text-white font-bold px-8 py-4 rounded-full shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
            Koleksi
          </a>
        </div>
      </div>

      <!-- Foto Profil di Kanan -->
      <div class="flex-1 flex justify-center">
        <img src="/images/rama.jpeg" alt="Foto Bachtiar Ramadhani"
             class="w-56 h-56 md:w-72 md:h-72 rounded-2xl border-4 border-blue-900 shadow-xl object-cover ring-4 ring-blue-900/30 hover:scale-105 transition-transform duration-500">
      </div>
    </div>
  </section>

  <!-- ============================= -->
  <!-- TENTANG SAYA -->
  <!-- ============================= -->
  <section id="tentang" class="max-w-6xl mx-auto mt-24 px-6">
    <h2 class="text-4xl font-extrabold text-gray-900 mb-12 text-center tracking-tight">Tentang Saya</h2>

    <div class="flex flex-col lg:flex-row items-center gap-12 mb-16">
      <div class="flex-1 text-gray-700">
        <p class="text-xl leading-relaxed mb-8">
          Saya adalah seorang <span class="font-bold text-gray-900">profesional kreatif multidisiplin</span> dengan pengalaman lebih dari 4 tahun
          <span class="text-amber-600 font-bold">dalam mengubah visi menjadi output visual berkualitas tinggi</span>,
          dengan spesialisasi dalam fotografi potret manusia, landscape, dan produk. Filosofi kerja saya adalah bahwa setiap bingkai adalah cerita yang diceritakan lewat cahaya,
          didukung oleh keahlian teknis dalam penyuntingan foto dan video menggunakan perangkat lunak profesional.
          Selain itu, saya mengelola bisnis rental peralatan sendiri yang membuktikan kemampuan dalam manajemen aset dan logistik.
        </p>

        <p class="text-lg mb-8">
          Setiap hasil foto bagi saya adalah <span class="font-semibold text-gray-900">cerita yang diceritakan lewat cahaya</span>.
          Kamera bukan sekadar alat — melainkan medium untuk menangkap emosi, karakter, dan momen yang tak tergantikan.
        </p>
      </div>

      <div class="flex-1">
        <img src="/images/rama2.jpg" alt="Bachtiar sedang memotret"
             class="w-full max-h-[500px] rounded-2xl shadow-xl object-cover ring-4 ring-blue-900/30 hover:scale-105 transition-transform duration-500">
      </div>
    </div>

    <!-- ============================= -->
    <!-- PROFIL & LAYANAN -->
    <!-- ============================= -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 text-left">
      <!-- PROFIL PRIBADI -->
      <div class="bg-white rounded-2xl shadow-xl p-8 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-gray-100">
        <h3 class="text-2xl font-bold mb-4 text-gray-900 flex items-center">
          <svg class="w-6 h-6 mr-2 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd"
                  d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                  clip-rule="evenodd"></path>
          </svg>
          Profil Pribadi
        </h3>
        <ul class="text-gray-700 text-base space-y-2">
          <li><strong>Nama:</strong> Bachtiar Ramadhani</li>
          <li><strong>Tanggal Lahir:</strong> 10 November 2004</li>
          <li><strong>Domisili:</strong> Brebes, Jawa Tengah, Indonesia</li>
          <li><strong>Email:</strong> bchtrramadhani@gmail.com</li>
          <li><strong>Telepon:</strong> 085695560757</li>
        </ul>
      </div>

      <!-- LAYANAN FOTOGRAFI -->
      <div class="bg-white rounded-2xl shadow-xl p-8 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-gray-100">
        <h3 class="text-2xl font-bold mb-4 text-gray-900 flex items-center">
          <svg class="w-6 h-6 mr-2 text-blue-900" fill="currentColor" viewBox="0 0 20 20">
            <path d="M5 3a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V5a2 2 0 00-2-2H5zm1 3h8v2H6V6zm0 4h8v2H6v-2zm0 4h5v2H6v-2z"/>
          </svg>
          Layanan Fotografi
        </h3>
        <ul class="text-gray-700 text-base space-y-2">
          <li>📸 <strong>Wedding & Prewedding Photography</strong></li>
          <li>🏞️ <strong>Landscape & Outdoor Session</strong></li>
          <li>🛍️ <strong>Product & Branding Photography</strong></li>
          <li>👥 <strong>Portrait & Studio Session</strong></li>
        </ul>
      </div>

      <!-- LAYANAN DESAIN GRAFIS -->
      <div class="bg-white rounded-2xl shadow-xl p-8 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-gray-100">
        <h3 class="text-2xl font-bold mb-4 text-gray-900 flex items-center">
          <svg class="w-6 h-6 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20">
            <path d="M4 3a1 1 0 00-1 1v12a1 1 0 001 1h12a1 1 0 001-1V4a1 1 0 00-1-1H4zm3 3h6v2H7V6zm0 3h6v2H7V9zm0 3h4v2H7v-2z"/>
          </svg>
          Layanan Desain Grafis
        </h3>
        <ul class="text-gray-700 text-base space-y-2">
          <li>🎨 <strong>Logo & Branding Design</strong></li>
          <li>🖋️ <strong>Poster & Konten Media Sosial</strong></li>
          <li>📦 <strong>Desain Kemasan Produk</strong></li>
          <li>🧾 <strong>Banner, Brosur & Undangan</strong></li>
        </ul>
      </div>
    </div>
  </section>

  <!-- ============================= -->
  <!-- KEAHLIAN SAYA -->
  <!-- ============================= -->
  <section id="skills" class="max-w-6xl mx-auto mt-24 px-6 text-center">
    <h2 class="text-4xl font-extrabold text-gray-900 mb-12 tracking-tight">Keahlian Saya</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-8">
      <!-- SERVIS KAMERA -->
      <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl hover:-translate-y-3 transition-all duration-300 border border-gray-100 group">
        <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-amber-400 to-yellow-500 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
          <img src="https://cdn-icons-png.flaticon.com/512/3063/3063182.png" class="w-8 h-8" alt="Servis Kamera">
        </div>
        <p class="text-gray-800 font-semibold text-lg">Servis Kamera</p>
      </div>

      <!-- EDITING FOTO -->
      <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl hover:-translate-y-3 transition-all duration-300 border border-gray-100 group">
        <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-blue-900 to-blue-800 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
          <img src="https://cdn-icons-png.flaticon.com/512/2920/2920226.png" class="w-8 h-8" alt="Editing Foto">
        </div>
        <p class="text-gray-800 font-semibold text-lg">Editing Foto</p>
      </div>

      <!-- DESAINER -->
      <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl hover:-translate-y-3 transition-all duration-300 border border-gray-100 group">
        <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-purple-400 to-pink-500 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
          <img src="https://cdn-icons-png.flaticon.com/512/2921/2921822.png" class="w-8 h-8" alt="Desainer">
        </div>
        <p class="text-gray-800 font-semibold text-lg">Desainer</p>
      </div>

      <!-- KONTEN KREATOR -->
      <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl hover:-translate-y-3 transition-all duration-300 border border-gray-100 group">
        <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-green-400 to-emerald-500 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
          <img src="https://cdn-icons-png.flaticon.com/512/3541/3541871.png" class="w-8 h-8" alt="Konten Kreator">
        </div>
        <p class="text-gray-800 font-semibold text-lg">Konten Kreator</p>
      </div>

      <!-- PENYUNTINGAN FILM -->
      <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl hover:-translate-y-3 transition-all duration-300 border border-gray-100 group">
        <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-red-400 to-rose-500 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
          <img src="https://cdn-icons-png.flaticon.com/512/2920/2920320.png" class="w-8 h-8" alt="Penyuntingan Film">
        </div>
        <p class="text-gray-800 font-semibold text-lg">Penyuntingan Film</p>
      </div>
    </div>
  </section>

  <!-- ============================= -->
  <!-- RENTAL KAMERA (Sederhana) -->
  <!-- ============================= -->
  <section id="rental" class="max-w-4xl mx-auto mt-24 px-6 text-center">
    <h2 class="text-4xl font-extrabold text-gray-900 mb-6 tracking-tight">Layanan Rental Kamera</h2>
    <p class="text-lg text-gray-700 mb-12 leading-relaxed">
      Kami menyediakan berbagai jenis kamera, lensa, lighting kit, dan perlengkapan profesional lainnya 
      untuk kebutuhan fotografi dan videografi Anda.  
      Nikmati kualitas terbaik, harga terjangkau, dan pelayanan ramah untuk setiap proyek Anda.
    </p>

    <a href="https://www.rama-rental.my.id" target="_blank"
       class="inline-block bg-gradient-to-r from-amber-500 to-yellow-500 text-gray-900 font-bold px-10 py-4 rounded-full shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
      Kunjungi Website Rental Kamera
    </a>
  </section>
</x-layout>
