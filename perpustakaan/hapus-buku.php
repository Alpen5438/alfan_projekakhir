<?php
session_start();
require_once "../config.php";

if (!isset($_GET['id'])) {
    header("location:perpustakaan.php");
    exit;
}

$id = $_GET['id'];

// 1. Ambil nama file gambar dulu sebelum menghapus data
$queryAmbil = mysqli_query($koneksi, "SELECT cover FROM tbl_buku WHERE id_buku = '$id'");
$data = mysqli_fetch_assoc($queryAmbil);
$fotoBuku = $data['cover'];

// 2. Hapus data dari database
$queryHapus = mysqli_query($koneksi, "DELETE FROM tbl_buku WHERE id_buku = '$id'");

if ($queryHapus) {
    // 3. Jika berhasil hapus DB, hapus juga file gambarnya (Kecuali gambar default)
    if ($fotoBuku != 'default_cover.jpg') {
        if (file_exists("../assets/img/" . $fotoBuku)) {
            unlink("../assets/img/" . $fotoBuku);
        }
    }
    echo "<script>alert('Buku berhasil dihapus!'); window.location='perpustakaan.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus buku!'); window.location='perpustakaan.php';</script>";
}
?>