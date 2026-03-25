<!-- kontak.php -->
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kontak - PT. Indo Bladders</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- AOS Animation -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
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
        <a href="index.php#tentang" class="hover:text-red-700 transition">Tentang Kami</a>
        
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

  <!-- Hero -->
  <section class="bg-gradient-to-r from-gray-900 to-black text-white py-20 pt-28 text-center relative overflow-hidden">
    <div data-aos="fade-down">
      <h1 class="text-4xl md:text-5xl font-extrabold tracking-wide">Kontak Kami</h1>
      <p class="mt-4 text-lg text-gray-300">Hubungi kami untuk pemesanan dan informasi lebih lanjut.</p>
    </div>
    <!-- Decorative background -->
    <div class="absolute inset-0 opacity-10 bg-[url('https://www.toptal.com/designers/subtlepatterns/uploads/dot-grid.png')]"></div>
  </section>

  <!-- Kontak Section -->
  <section id="kontak" class="py-20">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
      
      <!-- Maps -->
      <div class="rounded-xl overflow-hidden shadow-xl transform hover:scale-[1.02] transition duration-500" data-aos="fade-right">
        <iframe 
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.104586444558!2d106.8878011743476!3d-6.508443893483883!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c08aed0d73a7%3A0x4c3db35135b3afe!2sPT%20INDUSTRI%20KARET%20CIBINONG%20(INDOBLADDERS)!5e0!3m2!1sid!2sid!4v1758636668452!5m2!1sid!2sid" 
          width="100%" height="420" style="border:0;" allowfullscreen="" loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>

      <!-- Info Kontak -->
      <div data-aos="fade-left">
        <h2 class="text-3xl font-bold mb-8 border-l-4 border-red-700 pl-4">Informasi Kontak</h2>
        <ul class="space-y-8 text-lg">
          <li class="flex items-center gap-4 p-4 bg-white shadow-md rounded-lg hover:shadow-xl transition">
            <div class="bg-red-700 text-white p-3 rounded-full">
              <i class="fas fa-phone-alt"></i>
            </div>
            <span>+62 21 1234 5678</span>
          </li>
          <li class="flex items-center gap-4 p-4 bg-white shadow-md rounded-lg hover:shadow-xl transition">
            <div class="bg-green-600 text-white p-3 rounded-full">
              <i class="fab fa-whatsapp"></i>
            </div>
            <a href="https://wa.me/6281234567890" target="_blank" class="hover:underline">+62 812 3456 7890</a>
          </li>
          <li class="flex items-center gap-4 p-4 bg-white shadow-md rounded-lg hover:shadow-xl transition">
            <div class="bg-blue-600 text-white p-3 rounded-full">
              <i class="fas fa-envelope"></i>
            </div>
            <a href="mailto:info@indobladders.com" class="hover:underline">info@indobladders.com</a>
          </li>
        </ul>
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

  <!-- AOS Script -->
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 1000,
      once: true
    });
  </script>
</body>
</html>
