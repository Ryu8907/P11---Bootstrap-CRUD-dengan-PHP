<?php
require_once "../koneksi.php";
header("Content-Type: application/json; charset=utf-8");
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT) ?: 0;
$nama=trim($_POST["nama"]??""); $jk=$_POST["jenis_kelamin"]??"";
$alamat=trim($_POST["alamat"]??""); $telp=trim($_POST["no_telp"]??"");
if ($nama==="" || $alamat==="" || $telp==="" || !in_array($jk,["Laki-laki","Perempuan"],true)) {
    http_response_code(422); echo json_encode(["success"=>false,"message"=>"Semua kolom wajib diisi."]); exit;
}
if ($id > 0) {
    $stmt=$koneksi->prepare("UPDATE anggota SET nama=?,jenis_kelamin=?,alamat=?,no_telp=? WHERE id=?");
    $stmt->bind_param("ssssi",$nama,$jk,$alamat,$telp,$id);
} else {
    $stmt=$koneksi->prepare("INSERT INTO anggota(nama,jenis_kelamin,alamat,no_telp) VALUES(?,?,?,?)");
    $stmt->bind_param("ssss",$nama,$jk,$alamat,$telp);
}
if ($stmt->execute()) echo json_encode(["success"=>true,"message"=>"Data berhasil disimpan."]);
else { http_response_code(500); echo json_encode(["success"=>false,"message"=>"Gagal menyimpan data."]); }
?>
