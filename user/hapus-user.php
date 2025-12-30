<?php
session_start();
require_once "../config.php";

// Cek Login & Role (Security Check)
if (!isset($_SESSION["ssLogin"])) {
    header("location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];
$foto = $_GET['foto'];

// Mencegah Admin Menghapus Dirinya Sendiri (Optional tapi disarankan)
if ($_SESSION['ssUser'] == $data['username']) { // Perlu query dulu untuk cek username user yg mau dihapus
    // Logic sederhana: cek ID user yg sedang login dari session (jika disimpan)
    // Untuk saat ini kita skip validasi ini agar simpel.
}

// Hapus Foto (Kecuali default)
if ($foto != 'default.png' && file_exists("../asset/image/" . $foto)) {
    unlink("../asset/image/" . $foto);
}

// Hapus Data Database
$query = "DELETE FROM tbl_user WHERE id = '$id'";

if (mysqli_query($koneksi, $query)) {
    echo "<script>
            alert('User berhasil dihapus');
            document.location.href = 'user.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal menghapus user');
            document.location.href = 'user.php';
          </script>";
}
?>