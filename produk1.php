<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Produk - MC (Motorcycle) | IndoBladders</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 text-gray-800">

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


  <!-- Hero Produk -->
  <section class="bg-gradient-to-r from-gray-100 to-gray-200 py-16 pt-28">
    <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
      
      <!-- Teks -->
      <div>
        <h1 class="text-4xl font-extrabold text-gray-900 mb-4">PCR (Passenger Car Radial)</h1>
        <p class="text-lg text-gray-700 mb-6 leading-relaxed text-justify">
          Indobladders menghadirkan solusi optimal untuk Passenger Car Radial (PCR) dengan bladders 
          berkualitas tinggi yang tersedia dalam berbagai diameter. Dirancang dengan presisi untuk memastikan kinerja maksimal. 
          Bladder kami membantu anda memproduksi ban dengan kualitas terbaik serta menghadirkan kenyamanan dan keamanan di setiap perjalanan
        </p>
          <a href="assets/mc.pdf" 
          download="catalog-mc.pdf"
          class="inline-block bg-yellow-500 hover:bg-yellow-600 text-white font-semibold px-6 py-3 rounded-lg shadow-md transition">
          Unduh Catalog
        </a>

      </div>

      <!-- Gambar Produk -->
      <div class="flex justify-center">
        <img src="assets/produk1.jpg" alt="MC Motorcycle" class="h-64 object-contain drop-shadow-xl">
      </div>
    </div>
  </section>

  <!-- Tabel Spesifikasi -->
  <section class="py-16">
    <div class="max-w-7xl mx-auto px-6">
      <h2 class="text-2xl font-bold text-gray-900 mb-6">Spesifikasi Produk</h2>
      <div class="overflow-x-auto rounded-lg shadow-lg">
        <table class="w-full border-collapse text-sm text-center">
          <thead class="bg-gray-800 text-white">
            <tr>
              <th class="p-3">Bladder Code</th>
              <th class="p-3">Reference RIM Diameter (Inch)</th>
              <th class="p-3">Foot Diameter (mm)</th>
              <th class="p-3">Periphery (mm)</th>
              <th class="p-3">Outside Diameter (mm)</th>
              <th class="p-3">Overall Height (mm)</th>
              <th class="p-3">Crown Gauge (mm)</th>
              <th class="p-3">Neck Gauge (mm)</th>
              <th class="p-3">Foot Width (mm)</th>
              <th class="p-3">Foot Height (mm)</th>
              <th class="p-3">Surface Design</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr>
              <td class="p-3">IB13G359</td>
              <td class="p-3">13</td>
              <td class="p-3">228</td>
              <td class="p-3">359</td>
              <td class="p-3">442</td>
              <td class="p-3">274</td>
              <td class="p-3">4.2</td>
              <td class="p-3">8</td>
              <td class="p-3">12</td>
              <td class="p-3">23</td>
              <td class="p-3">Crushed Stone</td>
            </tr>
            <tr class="bg-gray-50">
              <td class="p-3">IB13G372</td>
              <td class="p-3">13</td>
              <td class="p-3">220</td>
              <td class="p-3">372</td>
              <td class="p-3">450</td>
              <td class="p-3">265</td>
              <td class="p-3">4.5</td>
              <td class="p-3">8</td>
              <td class="p-3">12.5</td>
              <td class="p-3">23</td>
              <td class="p-3">Crushed Stone</td>
            </tr>
            <tr>
              <td class="p-3">IB14G389</td>
              <td class="p-3">14</td>
              <td class="p-3">254</td>
              <td class="p-3">389</td>
              <td class="p-3">480</td>
              <td class="p-3">293</td>
              <td class="p-3">4.2</td>
              <td class="p-3">8</td>
              <td class="p-3">12</td>
              <td class="p-3">23</td>
              <td class="p-3">Crushed Stone</td>
            </tr>
            <tr>
              <td class="p-3">IB15G320</td>
              <td class="p-3">15</td>
              <td class="p-3">276</td>
              <td class="p-3">320</td>
              <td class="p-3">470</td>
              <td class="p-3">250</td>
              <td class="p-3">5</td>
              <td class="p-3">8</td>
              <td class="p-3">12</td>
              <td class="p-3">23</td>
              <td class="p-3">Crushed Stone</td>
            </tr>
          </tbody>
        </table>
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

</body>
</html>
