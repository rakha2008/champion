<!-- karir.php -->
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Karir - PT. Indo Bladders</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 text-gray-900">

 <!-- Header/Navbar -->
      <header class="fixed top-0 left-0 w-full bg-white shadow-md z-50">
        <div class="max-w-6xl mx-auto flex justify-between items-center p-4">
          <!-- Logo -->
          <img src="assets/logo.png" alt="Indo Bladders" class="h-12 w-auto">

          <!-- Menu -->
          <nav class="hidden md:flex gap-8 text-gray-700 font-semibold relative">
            <a href="index.php" class="hover:text-red-700 transition">Beranda</a>
            <a href="index.php" class="hover:text-red-700 transition">Tentang Kami</a>
            
            <!-- Dropdown Produk -->
            <div class="group relative">
              <button class="hover:text-red-700 transition flex items-center">
                Produk
                <svg class="w-4 h-4 ml-1 transition-transform duration-300 group-hover:rotate-180" 
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
              </button>
              <!-- Dropdown Menu -->
              <div class="absolute left-0 mt-2 w-40 bg-white shadow-lg rounded-lg 
                          transform transition-all duration-300 ease-out
                          opacity-0 translate-y-2 invisible 
                          group-hover:opacity-100 group-hover:translate-y-0 group-hover:visible">
                <a href="produk1.php" class="block px-4 py-2 hover:bg-red-700 hover:text-white rounded-t-lg">Produk 1</a>
                <a href="produk2.php" class="block px-4 py-2 hover:bg-red-700 hover:text-white rounded-b-lg">Produk 2</a>
              </div>
            </div>

            <a href="kontak.php" class="hover:text-red-700 transition">Kontak</a>
          </nav>
        </div>
      </header>

      <!-- Smooth scroll -->
      <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
          anchor.addEventListener("click", function(e) {
            e.preventDefault();
            document.querySelector(this.getAttribute("href")).scrollIntoView({
              behavior: "smooth"
            });
          });
        });
      </script>


  <!-- Hero Section -->
  <section class="relative bg-gradient-to-r from-gray-900 via-black to-gray-900 text-white py-20 pt-28 overflow-hidden">
    <div class="absolute inset-0 opacity-20">
      <img src="assets/bg-pattern.png" alt="pattern" class="w-full h-full object-cover">
    </div>
    <div class="relative max-w-7xl mx-auto px-6 text-center" data-aos="fade-up">
      <h1 class="text-4xl md:text-6xl font-extrabold mb-4 tracking-tight">Karier di PT. Indo Bladders</h1>
      <p class="text-lg md:text-xl text-gray-300 max-w-2xl mx-auto">
        Bergabunglah bersama kami untuk menciptakan inovasi, tumbuh, dan memberikan kontribusi nyata bagi masa depan.
      </p>
      <a href="#posisi" class="mt-8 inline-block bg-red-700 hover:bg-red-800 px-8 py-3 rounded-full shadow-lg text-white font-semibold transition transform hover:scale-105">
        Lihat Lowongan
      </a>
    </div>
  </section>

  <!-- Posisi yang Dibutuhkan -->
  <section id="posisi" class="py-20">
    <div class="max-w-7xl mx-auto px-6">
      <h2 class="text-3xl md:text-4xl font-bold mb-12 text-center text-gray-800" data-aos="fade-down">
        Posisi yang Dibutuhkan
      </h2>

      <div class="grid md:grid-cols-2 gap-10">
        <!-- Card Lowongan -->
        <div class="bg-white rounded-2xl shadow-xl p-8 border-t-4 border-red-700 hover:shadow-2xl transition transform hover:-translate-y-2" data-aos="fade-up">
          <h3 class="text-2xl font-semibold text-red-700 mb-4">Marketing Specialist</h3>
          <p class="text-gray-700 mb-4">
            Kami mencari <span class="font-semibold">Marketing Specialist</span> yang bersemangat untuk
            bergabung dalam tim kami dan berkontribusi dalam mengembangkan strategi pemasaran yang efektif.
          </p>
          <ul class="list-disc list-inside text-gray-600 space-y-2">
            <li>Mengembangkan strategi pemasaran produk.</li>
            <li>Melakukan riset pasar dan analisis kompetitor.</li>
            <li>Berkoordinasi dengan tim sales dan produk.</li>
            <li>Membangun hubungan dengan pelanggan dan mitra bisnis.</li>
          </ul>
        </div>

        <!-- Bisa ditambahkan posisi lain di sini -->
        <div class="bg-gradient-to-br from-red-600 to-red-800 text-white rounded-2xl shadow-xl p-8 flex flex-col justify-center items-center" data-aos="zoom-in">
          <h3 class="text-2xl font-bold mb-4">Tidak menemukan posisi yang sesuai?</h3>
          <p class="text-gray-100 mb-6 text-center">Kami selalu mencari talenta terbaik. Kirimkan CV Anda dan kami akan menghubungi jika ada peluang yang cocok.</p>
          <a href="mailto:hrd@indobladders.com" class="bg-white text-red-700 px-6 py-3 rounded-full font-semibold shadow-md hover:shadow-xl transition transform hover:scale-105">
            Kirim CV
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Alur Proses Rekrutmen -->
  <section class="bg-gray-100 py-20 relative overflow-hidden">
    <div class="absolute top-0 left-0 w-40 h-40 bg-red-700 rounded-full opacity-10 blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-60 h-60 bg-red-900 rounded-full opacity-10 blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-6 relative">
      <h2 class="text-3xl md:text-4xl font-bold mb-16 text-center text-gray-800" data-aos="fade-down">
        Alur Proses Rekrutmen
      </h2>

      <div class="flex flex-col md:flex-row justify-between items-center gap-10">

        <!-- Step -->
        <div class="w-full md:w-1/4 text-center" data-aos="fade-up" data-aos-delay="100">
          <div class="bg-white shadow-xl rounded-2xl p-6 hover:-translate-y-2 hover:shadow-2xl transition transform">
            <div class="flex justify-center mb-4">
              <div class="bg-red-700 p-5 rounded-full flex items-center justify-center">
                <img src="assets/form.png" alt="Kirim Lamaran" class="h-10 w-10">
              </div>
            </div>
            <h4 class="font-semibold text-lg mb-2">1. Submit Application</h4>
            <p class="text-gray-600 text-sm">Kirimkan resume dan surat lamaran Anda.</p>
          </div>
        </div>

        <!-- Arrow -->
        <div class="hidden md:block w-12">
          <img src="assets/next.png" alt="arrow" class="mx-auto h-8 animate-bounce">
        </div>

        <!-- Step -->
        <div class="w-full md:w-1/4 text-center" data-aos="fade-up" data-aos-delay="200">
          <div class="bg-white shadow-xl rounded-2xl p-6 hover:-translate-y-2 hover:shadow-2xl transition transform">
            <div class="flex justify-center mb-4">
              <div class="bg-red-700 p-5 rounded-full flex items-center justify-center">
                <img src="assets/review.png" alt="Seleksi Administrasi" class="h-10 w-10">
              </div>
            </div>
            <h4 class="font-semibold text-lg mb-2">2. Initial Review</h4>
            <p class="text-gray-600 text-sm">Tim HR meninjau lamaran Anda.</p>
          </div>
        </div>

        <!-- Arrow -->
        <div class="hidden md:block w-12">
          <img src="assets/next.png" alt="arrow" class="mx-auto h-8 animate-bounce">
        </div>

        <!-- Step -->
        <div class="w-full md:w-1/4 text-center" data-aos="fade-up" data-aos-delay="300">
          <div class="bg-white shadow-xl rounded-2xl p-6 hover:-translate-y-2 hover:shadow-2xl transition transform">
            <div class="flex justify-center mb-4">
              <div class="bg-red-700 p-5 rounded-full flex items-center justify-center">
                <img src="assets/interview.png" alt="Wawancara" class="h-10 w-10">
              </div>
            </div>
            <h4 class="font-semibold text-lg mb-2">3. Interview</h4>
            <p class="text-gray-600 text-sm">Proses wawancara dengan HR dan user.</p>
          </div>
        </div>

        <!-- Arrow -->
        <div class="hidden md:block w-12">
          <img src="assets/next.png" alt="arrow" class="mx-auto h-8 animate-bounce">
        </div>

        <!-- Step -->
        <div class="w-full md:w-1/4 text-center" data-aos="fade-up" data-aos-delay="400">
          <div class="bg-white shadow-xl rounded-2xl p-6 hover:-translate-y-2 hover:shadow-2xl transition transform">
            <div class="flex justify-center mb-4">
              <div class="bg-red-700 p-5 rounded-full flex items-center justify-center">
                <img src="assets/trophy.png" alt="Pengumuman" class="h-10 w-10">
              </div>
            </div>
            <h4 class="font-semibold text-lg mb-2">4. Final Decision</h4>
            <p class="text-gray-600 text-sm">Kami akan menghubungi Anda setelah keputusan dibuat.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Apply -->
  <section class="py-20 text-center bg-gradient-to-r from-red-700 to-red-800 text-white relative overflow-hidden">
    <div class="absolute inset-0 opacity-20">
      <img src="assets/bg-lines.png" alt="pattern" class="w-full h-full object-cover">
    </div>
    <div class="relative max-w-3xl mx-auto" data-aos="zoom-in">
      <h2 class="text-3xl md:text-4xl font-bold mb-6">Tertarik Bergabung?</h2>
      <p class="mb-8 text-gray-100">Jadilah bagian dari perjalanan kami untuk menciptakan inovasi yang berdampak.</p>
      <a href="https://docs.google.com/forms/d/1sMjWd5vVCkHkDdUZzm3m-MoxoVrxQLe-33JVri-pzD8/viewform?edit_requested=true" 
         class="bg-white text-red-700 px-10 py-4 rounded-full font-semibold shadow-lg hover:shadow-xl transition transform hover:scale-105">
        Apply Sekarang
      </a>
    </div>
  </section>

  <!-- Footer -->
<footer class="bg-gradient-to-b from-gray-900 to-black text-gray-300 pt-16 pb-8">
  <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-4 gap-12">
    
    <!-- Alamat -->
    <div>
      <h3 class="text-xl font-semibold text-white mb-4">Alamat</h3>
      <p class="text-gray-400">
        PT. Indo Bladders<br>
        Jl. Raya Industri No.123<br>
        Citeureup, Bogor, Jawa Barat<br>
        Indonesia
      </p>
    </div>

    <!-- Produk -->
    <div>
      <h3 class="text-xl font-semibold text-white mb-4">Produk</h3>
      <ul class="space-y-2">
        <li>
          <a href="produk1.php" class="hover:text-red-500 transition">MC</a>
        </li>
        <li>
          <a href="produk2.php" class="hover:text-red-500 transition">PCR</a>
        </li>
      </ul>
    </div>

    <!-- Kontak -->
    <div>
      <h3 class="text-xl font-semibold text-white mb-4">Kontak</h3>
      <p>Email: <a href="mailto:info@indobladders.com" class="text-red-500 hover:underline">info@indobladders.com</a></p>
      <p>Telepon: <a href="tel:+622112345678" class="hover:text-red-500">+62 21 1234 5678</a></p>
    </div>

    <!-- Sosial Media -->
    <div>
      <h3 class="text-xl font-semibold text-white mb-4">Ikuti Kami</h3>
      <div class="flex space-x-6">
        <a href="https://facebook.com" target="_blank" class="text-gray-400 hover:text-red-500 transition">
          <i class="fab fa-facebook-f text-2xl"></i>
        </a>
        <a href="https://www.instagram.com/rakhafyizz_?igsh=MWs1MXpyZGkwcGt0Ng%3D%3D&utm_source=qr " target="_blank" class="text-gray-400 hover:text-red-500 transition">
          <i class="fab fa-instagram text-2xl"></i>
        </a>
        <a href="https://linkedin.com" target="_blank" class="text-gray-400 hover:text-red-500 transition">
          <i class="fab fa-linkedin-in text-2xl"></i>
        </a>
        <a href="https://www.youtube.com/@HASCreative" target="_blank" class="text-gray-400 hover:text-red-500 transition">
          <i class="fab fa-youtube text-2xl"></i>
        </a>
      </div>
    </div>

  </div>

  <!-- Copyright -->
  <div class="border-t border-gray-700 mt-12 pt-6 text-center text-gray-500 text-sm">
    &copy; <?= date("Y"); ?> PT. Indo Bladders. All Rights Reserved.
  </div>
</footer>

  <!-- AOS -->
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 800,
      once: true
    });
  </script>
</body>
</html>
