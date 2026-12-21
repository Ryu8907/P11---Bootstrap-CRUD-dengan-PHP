<?php
require_once "../koneksi.php";
header("Content-Type: application/json; charset=utf-8");
$result = $koneksi->query("SELECT id,nama,jenis_kelamin,alamat,no_telp FROM anggota ORDER BY id DESC");
$data = [];
while ($row = $result->fetch_assoc()) $data[] = $row;
echo json_encode($data);
?>
