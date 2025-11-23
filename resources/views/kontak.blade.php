<x-layout>
  <x-slot:title>{{ $title }}</x-slot:title>

  <!-- HERO / JUDUL HALAMAN -->
  <section class="relative text-white py-28 text-center overflow-hidden shadow-lg"
           style="background-image: url('/images/dekorasi.jpg'); background-size: cover; background-position: center;">
    <!-- Overlay hitam semi-transparan agar teks terbaca -->
    <div class="absolute inset-0 bg-blue bg-opacity-40"></div>

    <!-- Konten teks -->
    <div class="relative z-10 max-w-3xl mx-auto px-6">
      <h1 class="text-4xl md:text-5xl font-extrabold mb-3 tracking-wide">Hubungi Saya</h1>
      <p class="text-lg text-gray-200 mb-8 italic">
       ami adalah solusi terpadu untuk segala kebutuhan visual Anda, menawarkan layanan Rental Kamera & Lensa lengkap dengan peralatan terbaru bagi Anda yang ingin membuat konten secara mandiri, sekaligus menyediakan Jasa Videografi Profesional dan Produksi Film untuk mengabadikan event spesial, membuat film pendek sinematik, hingga video profile perusahaan dengan hasil yang berkualitas tinggi dan berkesan.
      </p>

      <!-- CTA Utama -->
      <a href="mailto:bchtrramadhani@gmail.com" 
         class="inline-block bg-yellow-500 text-gray-900 font-semibold px-6 py-3 rounded-md shadow hover:bg-yellow-400 transition mb-4">
        Kirim Email
      </a>
    </div>
  </section>

  <!-- INFORMASI KONTAK -->
  <section class="max-w-5xl mx-auto mt-16 px-6 text-center">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">Cara Menghubungi Saya</h2>
    <p class="text-gray-600 mb-12">
      Anda bisa menghubungi saya melalui email, WhatsApp, atau sosial media untuk diskusi lebih lanjut mengenai proyek fotografi.
    </p>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-8">
      <!-- Email -->
      <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition">
        <h3 class="text-xl font-semibold mb-2 text-gray-800">Email</h3>
        <a href="bchtrramadhani.com" 
           class="inline-block bg-yellow-500 text-gray-900 px-4 py-2 rounded-md font-semibold hover:bg-yellow-400 transition">
          Kirim Email
        </a>
      </div>

      <!-- WhatsApp -->
      <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition">
        <h3 class="text-xl font-semibold mb-2 text-gray-800">WhatsApp</h3>
        <a href="https://wa.me/6285695560757" target="_blank" 
           class="inline-block bg-green-500 text-white px-4 py-2 rounded-md font-semibold hover:bg-green-400 transition">
          Chat WA
        </a>
      </div>

      <!-- Sosial Media -->
      <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition">
        <h3 class="text-xl font-semibold mb-2 text-gray-800">Sosial Media</h3>
        <div class="flex justify-center gap-4 mt-2">
          <a href="https://www.instagram.com/" target="_blank" 
             class="bg-pink-600 px-4 py-2 rounded-md text-white font-semibold hover:bg-pink-500 transition">
            Instagram
          </a>
          <a href="https://www.instagram.com/ramzy_project?igsh=MWI0Ym5ud3RjN3Rnbw==/" target="_blank" 
             class="bg-blue-700 px-4 py-2 rounded-md text-white font-semibold hover:bg-blue-600 transition">
            Behance
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- FORM KONTAK LANGSUNG -->
  <section class="max-w-3xl mx-auto mt-20 px-6 text-center">
    <h2 class="text-3xl font-bold mb-6 text-gray-800">Kirim Pesan Langsung</h2>
    <p class="text-gray-600 mb-8">Isi form berikut untuk mengirim pesan langsung ke saya, saya akan merespon secepatnya.</p>

    <form action="mailto:bchtrramadhani@gmail.com" method="post" class="bg-white rounded-xl shadow-lg p-8 grid gap-6">
      <input type="text" name="name" placeholder="Nama Anda" class="w-full border border-gray-300 rounded-md p-3 focus:ring-yellow-500 focus:border-yellow-500">
      <input type="email" name="email" placeholder="Email Anda" class="w-full border border-gray-300 rounded-md p-3 focus:ring-yellow-500 focus:border-yellow-500">
      <textarea name="message" rows="5" placeholder="Pesan Anda" class="w-full border border-gray-300 rounded-md p-3 focus:ring-yellow-500 focus:border-yellow-500"></textarea>
      <button type="submit" class="bg-yellow-500 text-gray-900 font-semibold px-6 py-3 rounded-md hover:bg-yellow-400 transition">
        Kirim Pesan
      </button>
    </form>
  </section>

  <!-- MAP / LOKASI -->
  <section class="mt-20 max-w-5xl mx-auto px-6 text-center">
    <h2 class="text-3xl font-bold mb-6 text-gray-800">Lokasi Saya</h2>
    <p class="text-gray-600 mb-8">Berikut perkiraan lokasi untuk sesi foto atau konsultasi langsung.</p>
    <div class="w-full h-80 rounded-xl overflow-hidden shadow-lg">
      <iframe class="w-full h-full" 
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.764360917091!2d106.79859061476924!3d-6.190301395518132!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5e6f8c06d9f%3A0x123456789abcdef!2sJakarta%2C%20Indonesia!5e0!3m2!1sid!2sid!4v1699999999999!5m2!1sid!2sid" 
              style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </section>

  <!-- CTA AKHIR -->
  <section class="mt-20 text-center py-16 bg-gray-900 text-white rounded-lg">
    <h2 class="text-3xl font-bold mb-4">Siap Memulai Proyek Anda?</h2>
    <p class="text-gray-300 mb-6">Jangan ragu untuk menghubungi saya. Mari wujudkan visi fotografi Anda menjadi kenyataan.</p>
    <a href="mailto:bchtrramadhanigmail.com" class="bg-yellow-500 px-6 py-3 rounded-md font-semibold text-gray-900 hover:bg-yellow-400 transition">
      Hubungi Saya Sekarang
    </a>
  </section>
</x-layout>
