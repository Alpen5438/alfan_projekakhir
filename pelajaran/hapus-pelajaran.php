<?php
session_start();
require_once "../config.php";

$id = $_GET['id'];

// Ambil tingkat dulu untuk redirect
$cek = mysqli_query($koneksi, "SELECT tingkat FROM tbl_pelajaran WHERE id = '$id'");
$data = mysqli_fetch_assoc($cek);
$tingkat = $data['tingkat'];

$query = "DELETE FROM tbl_pelajaran WHERE id = '$id'";

if (mysqli_query($koneksi, $query)) {
    echo "<script>alert('Data berhasil dihapus');document.location.href='pelajaran.php?tingkat=$tingkat';</script>";
} else {
    echo "<script>alert('Gagal menghapus');document.location.href='pelajaran.php';</script>";
}
?>