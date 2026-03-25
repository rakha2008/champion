<?php
include 'koneksi.php';
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM berita WHERE id = $id");
$berita = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($berita['judul']) ?></title>
  <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body class="bg-gray-50">
  <div class="max-w-4xl mx-auto px-6 py-12 bg-white shadow rounded">
    <h1 class="text-3xl font-bold mb-4"><?= htmlspecialchars($berita['judul']) ?></h1>
    <p class="text-sm text-gray-500 mb-6"><?= date('d F Y', strtotime($berita['tanggal'])) ?></p>
    <img src="<?= !empty($berita['gambar']) ? 'uploads/' . htmlspecialchars($berita['gambar']) : 'assets/no-image.png' ?>" 
     class="w-full h-96 object-cover rounded mb-6">
    <p class="text-gray-700 leading-relaxed"><?= nl2br($berita['isi']) ?></p>
  </div>
</body>
</html>
