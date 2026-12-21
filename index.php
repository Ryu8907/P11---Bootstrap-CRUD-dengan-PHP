<?php
require_once "koneksi.php";
$result = $koneksi->query("SELECT * FROM anggota ORDER BY id DESC");
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Anggota - CRUD PHP</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary"><div class="container"><span class="navbar-brand">Praktikum PHP CRUD</span></div></nav>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Anggota</h3><a href="tambah.php" class="btn btn-success">+ Tambah Anggota</a>
  </div>
  <?php if (isset($_GET['pesan'])): ?>
    <div class="alert alert-success"><?= e($_GET['pesan']) ?></div>
  <?php endif; ?>
  <div class="card shadow-sm"><div class="card-body table-responsive">
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-primary"><tr><th>No.</th><th>Nama</th><th>Jenis Kelamin</th><th>Alamat</th><th>No. Telepon</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php if ($result && $result->num_rows): $no=1; while($row=$result->fetch_assoc()): ?>
        <tr>
          <td><?= $no++ ?></td><td><?= e($row['nama']) ?></td><td><?= e($row['jenis_kelamin']) ?></td>
          <td><?= e($row['alamat']) ?></td><td><?= e($row['no_telp']) ?></td>
          <td class="text-nowrap">
            <a class="btn btn-warning btn-sm" href="edit.php?id=<?= (int)$row['id'] ?>">Edit</a>
            <a class="btn btn-danger btn-sm" href="hapus.php?id=<?= (int)$row['id'] ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
          </td>
        </tr>
      <?php endwhile; else: ?><tr><td colspan="6" class="text-center">Belum ada data anggota.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div></div>
  <p class="text-muted mt-3 mb-0">Contoh aplikasi pengelolaan data anggota menggunakan PHP, MySQL, dan Bootstrap.</p>
</div>
</body></html>
