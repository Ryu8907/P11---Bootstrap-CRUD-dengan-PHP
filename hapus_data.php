<?php
require_once "../koneksi.php";
header("Content-Type: application/json; charset=utf-8");
$id=filter_input(INPUT_POST,"id",FILTER_VALIDATE_INT);
if (!$id) { http_response_code(400); echo json_encode(["success"=>false,"message"=>"ID tidak valid"]); exit; }
$stmt=$koneksi->prepare("DELETE FROM anggota WHERE id=?");
$stmt->bind_param("i",$id);
if($stmt->execute() && $stmt->affected_rows>0) echo json_encode(["success"=>true,"message"=>"Data berhasil dihapus."]);
else { http_response_code(404); echo json_encode(["success"=>false,"message"=>"Data tidak ditemukan atau gagal dihapus."]); }
?>
