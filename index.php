<?php
// index.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Company Profile | Indo Bladders</title>
  <link rel="icon" type="image/png" href="assets/logo.png">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    .animate-on-scroll {
      opacity: 0;
      transform: translateY(40px);
      transition: all 1s ease-out;
    }
    .animate-on-scroll.show {
      opacity: 1;
      transform: translateY(0);
    }
  </style>
</head>
<body class="bg-gray-50 font-sans">


<!-- Header/Navbar -->
      <header class="fixed top-0 left-0 w-full bg-white shadow-md z-50">
        <div class="max-w-6xl mx-auto flex justify-between items-center p-4">
          <!-- Logo -->
          <img src="assets/logo.png" alt="Indo Bladders" class="h-12 w-auto">

          <!-- Menu -->
          <nav class="hidden md:flex gap-8 text-gray-700 font-semibold relative">
            <a href="#beranda" class="hover:text-red-700 transition">Beranda</a>
            <a href="#tentang" class="hover:text-red-700 transition">Tentang Kami</a>
            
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





  <!-- Hero Section dengan Video -->
  <section id="beranda" class="pt-16">
    <div class="relative w-full h-screen overflow-hidden">
      <video autoplay loop muted playsinline class="w-full h-full object-cover">
        <source src="assets/profil_perusahaan.mp4" type="video/mp4">
        Browser Anda tidak mendukung video.
      </video>
      <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
        <h2 id="heroText" class="text-white text-4xl md:text-6xl font-bold tracking-wide text-center opacity-0 translate-y-10 transition-all duration-1000">
          Solusi Inovatif untuk Industri Karet Ban
        </h2>
      </div>
    </div>
  </section>

  <!-- Tentang Kami -->
  <section id="tentang" class="animate-on-scroll relative bg-white py-24">
    <div class="flex gap-4">
    <div class="">
      <img src="assets/perusahaan.jpg" alt="" class="rounded-2xl size-2xl">
    </div>
    <div class="p-4 rounded-xl size-1/2">
    <h2 class="text-4xl font-extrabold text-gray-900 mb-6 border-l-8 border-red-900 pl-4">
          Tentang Indo Bladders
        </h2>
        <p class="text-gray-700 leading-relaxed mb-4 text-lg">
          Indo Bladders adalah perusahaan yang bergerak di bidang <span class="font-semibold text-red-900">industri karet ban</span>, 
          menghadirkan produk inovatif dengan standar kualitas internasional. 
          Kami berkomitmen untuk mendukung kebutuhan industri otomotif dan pertambangan dengan teknologi terkini.
        </p>
    </div>
  </div>
  </section>

     <!-- Produk -->
<section id="produk" class="relative bg-gradient-to-b from-black via-gray-900 to-black py-24">
  <div class="max-w-6xl mx-auto px-6 text-center">
    <h2 class="text-4xl font-extrabold text-white mb-16 relative">
      Produk Kami
      <span class="block w-24 h-1 mx-auto mt-3 bg-gradient-to-r from-red-900 via-red-700 to-red-900 rounded-full animate-pulse"></span>
    </h2>

    <div class="grid md:grid-cols-2 gap-12 justify-center">
      
      <!-- Produk 1 -->
      <div class="group relative bg-white/10 backdrop-blur-md rounded-2xl shadow-lg overflow-hidden border border-red-900/50 transition transform hover:-translate-y-3 hover:shadow-2xl hover:rotate-1 hover:shadow-red-500/50">
        <div class="overflow-hidden ">
          <img src="assets/produk1.jpg" alt="MC (Motorcycle)" 
               class="w-full h-64 object-contain p-6 transition-transform duration-700 group-hover:scale-110 ">
        </div>
        <div class="p-6 text-left">
          <h3 class="text-xl font-bold text-white mb-3">MC (Motorcycle)</h3>
          <p class="text-gray-300 text-sm mb-6">
            Dirancang untuk presisi dalam membentuk dan memvulkanisasi ban sepeda motor.
          </p>
          <a href="produk1.php" 
             class="inline-block px-5 py-2 rounded-full border border-red-800 text-red-200 font-medium hover:bg-red-800 hover:text-white transition">
            Lihat Detail
          </a>
        </div>
      </div>

      <!-- Produk 2 -->
      <div class="group relative bg-white/10 backdrop-blur-md rounded-2xl shadow-lg overflow-hidden border border-red-900/50 transition transform hover:-translate-y-3 hover:shadow-2xl hover:-rotate-1 hover:shadow-red-500/50">
        <div class="overflow-hidden">
          <img src="assets/produk2.jpg" alt="PCR (Passenger Car Radial)" 
               class="w-full h-64 object-contain p-6 transition-transform duration-700 group-hover:scale-110">
        </div>
        <div class="p-6 text-left">
          <h3 class="text-xl font-bold text-white mb-3">PCR (Passenger Car Radial)</h3>
          <p class="text-gray-300 text-sm mb-6">
            Membentuk ban mobil dengan presisi, memastikan setiap ban aman, tahan lama, dan siap berakselerasi.
          </p>
          <a href="produk2.php" 
             class="inline-block px-5 py-2 rounded-full border border-red-800 text-red-200 font-medium hover:bg-red-800 hover:text-white transition">
            Lihat Detail
          </a>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- Berita & Acara -->
<section id="berita" class="bg-gray-50 py-24 animate-on-scroll">
  <div class="max-w-7xl mx-auto px-6">
    <h2 class="text-4xl font-extrabold text-gray-900 text-center mb-16 relative">
      Berita & Acara
      <span class="block w-24 h-1 mx-auto mt-3 bg-gradient-to-r from-red-900 via-red-700 to-red-900 rounded-full"></span>
    </h2>

    <div class="text-right mb-8">
      <a href="berita.php" 
         class="text-red-700 font-semibold hover:underline hover:text-red-900 transition">
        Selengkapnya →
      </a>
    </div>

    <div class="grid md:grid-cols-3 gap-10">
      <?php
      include 'koneksi.php';
      // ambil 3 berita terbaru
      $result = $conn->query("SELECT * FROM berita ORDER BY tanggal DESC LIMIT 3");
      while ($row = $result->fetch_assoc()):
      ?>
        <div class="group bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition transform hover:-translate-y-2">
          <div class="overflow-hidden">
            <img src="<?= !empty($row['gambar']) ? 'uploads/' . htmlspecialchars($row['gambar']) : 'assets/no-image.png' ?>" 
                alt="Berita"
                class="w-full h-48 object-cover transition-transform duration-500 group-hover:scale-110">
          </div>
          <div class="p-6">
            <span class="text-sm text-gray-500">
              <?= date('d F Y', strtotime($row['tanggal'])) ?>
            </span>
            <h3 class="text-xl font-bold text-gray-900 mt-2 mb-3 group-hover:text-red-700 transition">
              <?= htmlspecialchars($row['judul']) ?>
            </h3>
            <p class="text-gray-600 mb-4">
              <?= substr(strip_tags($row['isi']), 0, 100) ?>...
            </p>
            <a href="detail_berita.php?id=<?= $row['id'] ?>" 
               class="text-red-700 font-semibold hover:underline">
              Baca Selengkapnya →
            </a>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>


<!-- Karir Section -->
<section class="bg-gray-50 py-16">
  <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
    
    <!-- Teks -->
    <div>
      <h2 class="text-3xl font-extrabold text-black-900 mb-4">Karier Bersama Kami</h2>
      <p class="text-lg text-gray-700 leading-relaxed mb-6">
        Kami menciptakan lingkungan kerja yang terbuka, dinamis, dan penuh kesempatan,
        di mana setiap individu didorong untuk tumbuh, belajar, dan memberikan kontribusi nyata.
      </p>
      <a href="karir.php" class="inline-flex items-center text-red-700 font-semibold hover:text-blue-900 transition">
        Selengkapnya
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
        </svg>
      </a>
    </div>

    <!-- Gambar Ilustrasi PNG -->
    <div class="flex justify-center">
      <img src="assets/karir.png" 
           alt="Career Illustration" 
           class="max-h-80 w-auto rounded-lg shadow-xl">
    </div>

  </div>
</section>




    <!-- Our Clients -->
<section class="bg-gray-50 py-16">
  <div class="max-w-7xl mx-auto px-6 text-center">
    <h2 class="text-3xl font-extrabold text-gray-900 mb-10">
      Our Clients
    </h2>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-8 items-center justify-center">
      <?php for ($i = 1; $i <= 10; $i++): ?>
        <div class="flex justify-center">
          <img src="assets/<?= $i ?>.png" alt="Client <?= $i ?>" 
               class="h-16 transition-transform duration-300 hover:scale-110 hover:shadow-lg rounded-lg">
        </div>
      <?php endfor; ?>
    </div>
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


<!-- Font Awesome untuk ikon sosmed -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>




  <!-- JS Animasi Scroll -->
  <script>
    
    document.addEventListener("DOMContentLoaded", function() {
      const heroText = document.getElementById("heroText");
      setTimeout(() => {
        heroText.classList.remove("opacity-0", "translate-y-10");
        heroText.classList.add("opacity-100", "translate-y-0");
      }, 500);

      const items = document.querySelectorAll(".animate-on-scroll");
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add("show");
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.2 });

      items.forEach(item => observer.observe(item));
    });
  </script>

</body>
</html>
