<?php
require_once "koneksi.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $jk = $_POST["jenis_kelamin"] ?? "";
    $alamat = trim($_POST["alamat"] ?? "");
    $telp = trim($_POST["no_telp"] ?? "");
    if ($nama === "" || $alamat === "" || $telp === "" || !in_array($jk, ["Laki-laki","Perempuan"], true)) {
        $error = "Semua kolom wajib diisi dengan benar.";
    } else {
        $stmt = $koneksi->prepare("INSERT INTO anggota (nama, jenis_kelamin, alamat, no_telp) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nama, $jk, $alamat, $telp);
        if ($stmt->execute()) { header("Location: index.php?pesan=Data berhasil ditambahkan"); exit; }
        $error = "Gagal menyimpan data: " . $stmt->error;
    }
}
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tambah Anggota</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container py-4"><div class="card mx-auto shadow-sm" style="max-width:650px"><div class="card-header bg-success text-white"><h4 class="mb-0">Tambah Anggota</h4></div><div class="card-body">
<?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post">
<div class="mb-3"><label class="form-label">Nama</label><input class="form-control" name="nama" value="<?= e($_POST['nama'] ?? '') ?>" required></div>
<div class="mb-3"><label class="form-label">Jenis Kelamin</label><select class="form-select" name="jenis_kelamin" required><option value="">Pilih</option><?php foreach(["Laki-laki","Perempuan"] as $v): ?><option <?= (($_POST['jenis_kelamin'] ?? '')===$v?'selected':'') ?>><?= e($v) ?></option><?php endforeach; ?></select></div>
<div class="mb-3"><label class="form-label">Alamat</label><textarea class="form-control" name="alamat" rows="3" required><?= e($_POST['alamat'] ?? '') ?></textarea></div>
<div class="mb-3"><label class="form-label">No. Telepon</label><input class="form-control" name="no_telp" value="<?= e($_POST['no_telp'] ?? '') ?>" required></div>
<button class="btn btn-success">Simpan</button> <a href="index.php" class="btn btn-secondary">Kembali</a>
</form></div></div></div></body></html>
