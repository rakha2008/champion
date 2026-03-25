<?php
// admin/berita.php
include "../koneksi.php";

// Tambah berita
if (isset($_POST['tambah'])) {
    $judul = $_POST['judul'];
    $isi   = $_POST['isi'];

    $file = $_FILES['gambar'];
    if ($file['error'] === 0) {
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $nama_file = time() . "-" . bin2hex(random_bytes(5)) . "." . $ext;
        move_uploaded_file($file['tmp_name'], "../uploads/$nama_file");

        $stmt = $conn->prepare("INSERT INTO berita (judul, isi, gambar) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $judul, $isi, $nama_file);
        $stmt->execute();
    }
    header("Location: berita.php");
    exit;
}

// Hapus berita
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $res = $conn->query("SELECT gambar FROM berita WHERE id=$id");
    if ($row = $res->fetch_assoc()) {
        @unlink("../uploads/".$row['gambar']);
    }
    $conn->query("DELETE FROM berita WHERE id=$id");
    header("Location: berita.php");
    exit;
}

// Update berita
if (isset($_POST['update'])) {
    $id    = (int)$_POST['id'];
    $judul = $_POST['judul'];
    $isi   = $_POST['isi'];

    $gambar_baru = "";
    if ($_FILES['gambar']['error'] === 0) {
        $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $nama_file = time()."-".bin2hex(random_bytes(5)).".".$ext;
        move_uploaded_file($_FILES['gambar']['tmp_name'], "../uploads/$nama_file");
        $gambar_baru = $nama_file;

        // hapus gambar lama
        $res = $conn->query("SELECT gambar FROM berita WHERE id=$id");
        if ($row = $res->fetch_assoc()) {
            @unlink("../uploads/".$row['gambar']);
        }
    }

    if ($gambar_baru) {
        $stmt = $conn->prepare("UPDATE berita SET judul=?, isi=?, gambar=? WHERE id=?");
        $stmt->bind_param("sssi", $judul, $isi, $gambar_baru, $id);
    } else {
        $stmt = $conn->prepare("UPDATE berita SET judul=?, isi=? WHERE id=?");
        $stmt->bind_param("ssi", $judul, $isi, $id);
    }
    $stmt->execute();

    header("Location: berita.php");
    exit;
}

// Ambil semua berita
$berita = $conn->query("SELECT * FROM berita ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>CRUD Berita - Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

  <h1 class="text-3xl font-bold mb-6">Manajemen Berita</h1>

  <!-- Form Tambah/Edit -->
  <?php if (isset($_GET['edit'])): 
      $id = (int)$_GET['edit'];
      $res = $conn->query("SELECT * FROM berita WHERE id=$id");
      $edit = $res->fetch_assoc();
  ?>
  <form action="" method="post" enctype="multipart/form-data" class="bg-white p-6 rounded shadow mb-6">
    <input type="hidden" name="id" value="<?= $edit['id'] ?>">
    <h2 class="text-xl font-semibold mb-4">Edit Berita</h2>
    <input type="text" name="judul" value="<?= htmlspecialchars($edit['judul']) ?>" required
           class="w-full border p-2 mb-3 rounded" placeholder="Judul">
    <textarea name="isi" rows="5" required class="w-full border p-2 mb-3 rounded"><?= htmlspecialchars($edit['isi']) ?></textarea>
    <p class="text-sm mb-2">Gambar saat ini: <img src="../uploads/<?= $edit['gambar'] ?>" class="h-20 inline"></p>
    <input type="file" name="gambar" class="mb-3">
    <button type="submit" name="update" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
    <a href="berita.php" class="ml-2 text-gray-600">Batal</a>
  </form>

  <?php else: ?>
  <form action="" method="post" enctype="multipart/form-data" class="bg-white p-6 rounded shadow mb-6">
    <h2 class="text-xl font-semibold mb-4">Tambah Berita</h2>
    <input type="text" name="judul" required class="w-full border p-2 mb-3 rounded" placeholder="Judul">
    <textarea name="isi" rows="5" required class="w-full border p-2 mb-3 rounded" placeholder="Isi berita..."></textarea>
    <input type="file" name="gambar" required class="mb-3">
    <button type="submit" name="tambah" class="bg-green-600 text-white px-4 py-2 rounded">Tambah</button>
  </form>
  <?php endif; ?>

  <!-- Tabel Berita -->
  <div class="bg-white p-6 rounded shadow">
    <h2 class="text-xl font-semibold mb-4">Daftar Berita</h2>
    <table class="w-full border-collapse">
      <thead>
        <tr class="bg-gray-200 text-left">
          <th class="p-2 border">Gambar</th>
          <th class="p-2 border">Judul</th>
          <th class="p-2 border">Tanggal</th>
          <th class="p-2 border">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $berita->fetch_assoc()): ?>
        <tr>
          <td class="p-2 border"><img src="../uploads/<?= $row['gambar'] ?>" class="h-16"></td>
          <td class="p-2 border"><?= htmlspecialchars($row['judul']) ?></td>
          <td class="p-2 border"><?= $row['tanggal'] ?></td>
          <td class="p-2 border">
            <a href="?edit=<?= $row['id'] ?>" class="text-blue-600">Edit</a> | 
            <a href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus?')" class="text-red-600">Hapus</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

</body>
</html>
