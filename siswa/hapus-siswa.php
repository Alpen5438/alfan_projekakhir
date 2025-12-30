<?php
session_start();
require_once "../config.php";

$nis = $_GET['nis'];
$foto = $_GET['foto'];

// Ambil data kelas dulu untuk redirect
$qCek = mysqli_query($koneksi, "SELECT kelas FROM tbl_siswa WHERE nis = '$nis'");
$data = mysqli_fetch_assoc($qCek);
$kelasTarget = $data['kelas'];

// Hapus Foto (Kecuali default)
if ($foto != 'default.png' && file_exists("../asset/image/" . $foto)) {
    unlink("../asset/image/" . $foto);
}

// Hapus Data Database
$query = "DELETE FROM tbl_siswa WHERE nis = '$nis'";

if (mysqli_query($koneksi, $query)) {
    echo "<script>
            alert('Data siswa berhasil dihapus');
            document.location.href='siswa.php?kelas=" . urlencode($kelasTarget) . "';
          </script>";
} else {
    echo "<script>
            alert('Gagal menghapus data');
            document.location.href='siswa.php';
          </script>";
}
?>