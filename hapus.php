<?php
require_once "koneksi.php";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if ($id) {
    $stmt = $koneksi->prepare("DELETE FROM anggota WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
header("Location: index.php?pesan=Data berhasil dihapus");
exit;
?>
