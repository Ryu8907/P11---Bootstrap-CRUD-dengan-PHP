<?php
require_once "../koneksi.php";
header("Content-Type: application/json; charset=utf-8");
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) { http_response_code(400); echo json_encode(["success"=>false,"message"=>"ID tidak valid"]); exit; }
$stmt=$koneksi->prepare("SELECT id,nama,jenis_kelamin,alamat,no_telp FROM anggota WHERE id=?");
$stmt->bind_param("i",$id); $stmt->execute(); $row=$stmt->get_result()->fetch_assoc();
if (!$row) { http_response_code(404); echo json_encode(["success"=>false,"message"=>"Data tidak ditemukan"]); exit; }
echo json_encode($row);
?>
