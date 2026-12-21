<?php
require_once "koneksi.php";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) { header("Location: index.php"); exit; }
$stmt = $koneksi->prepare("SELECT * FROM anggota WHERE id=?");
$stmt->bind_param("i", $id); $stmt->execute(); $data = $stmt->get_result()->fetch_assoc();
if (!$data) { header("Location: index.php?pesan=Data tidak ditemukan"); exit; }
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama=trim($_POST["nama"]??""); $jk=$_POST["jenis_kelamin"]??"";
    $alamat=trim($_POST["alamat"]??""); $telp=trim($_POST["no_telp"]??"");
    if ($nama==="" || $alamat==="" || $telp==="" || !in_array($jk,["Laki-laki","Perempuan"],true)) $error="Semua kolom wajib diisi dengan benar.";
    else {
        $up=$koneksi->prepare("UPDATE anggota SET nama=?, jenis_kelamin=?, alamat=?, no_telp=? WHERE id=?");
        $up->bind_param("ssssi",$nama,$jk,$alamat,$telp,$id);
        if($up->execute()){header("Location: index.php?pesan=Data berhasil diperbarui");exit;}
        $error="Gagal memperbarui data: ".$up->error;
    }
}
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
$nama=$_POST['nama']??$data['nama']; $jk=$_POST['jenis_kelamin']??$data['jenis_kelamin'];
$alamat=$_POST['alamat']??$data['alamat']; $telp=$_POST['no_telp']??$data['no_telp'];
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Anggota</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container py-4"><div class="card mx-auto shadow-sm" style="max-width:650px"><div class="card-header bg-warning"><h4 class="mb-0">Edit Anggota</h4></div><div class="card-body">
<?php if($error): ?><div class="alert alert-danger"><?=e($error)?></div><?php endif; ?>
<form method="post">
<div class="mb-3"><label class="form-label">Nama</label><input class="form-control" name="nama" value="<?=e($nama)?>" required></div>
<div class="mb-3"><label class="form-label">Jenis Kelamin</label><select class="form-select" name="jenis_kelamin" required><?php foreach(["Laki-laki","Perempuan"] as $v): ?><option value="<?=e($v)?>" <?=$jk===$v?'selected':''?>><?=e($v)?></option><?php endforeach; ?></select></div>
<div class="mb-3"><label class="form-label">Alamat</label><textarea class="form-control" name="alamat" rows="3" required><?=e($alamat)?></textarea></div>
<div class="mb-3"><label class="form-label">No. Telepon</label><input class="form-control" name="no_telp" value="<?=e($telp)?>" required></div>
<button class="btn btn-primary">Update</button> <a href="index.php" class="btn btn-secondary">Kembali</a>
</form></div></div></div></body></html>
