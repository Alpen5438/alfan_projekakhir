<?php
session_start();
require_once "../config.php";

// 1. PROSES SIMPAN BARU
if (isset($_POST['simpan'])) {
    $tanggal    = $_POST['tanggal'];
    $kelas      = $_POST['kelas'];
    $nama       = htmlspecialchars($_POST['nama_siswa']);
    $status     = $_POST['status'];
    $keterangan = htmlspecialchars($_POST['keterangan']);

    $query = "INSERT INTO tbl_absensi (tanggal, nama_siswa, kelas, status, keterangan) 
              VALUES ('$tanggal', '$nama', '$kelas', '$status', '$keterangan')";

    if (mysqli_query($koneksi, $query)) {
        header("location:absensi.php?kelas=" . urlencode($kelas));
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}

// 2. PROSES UPDATE
if (isset($_POST['update'])) {
    $id         = $_POST['id_absensi'];
    $tanggal    = $_POST['tanggal'];
    $kelas      = $_POST['kelas'];
    $nama       = htmlspecialchars($_POST['nama_siswa']);
    $status     = $_POST['status'];
    $keterangan = htmlspecialchars($_POST['keterangan']);

    $query = "UPDATE tbl_absensi SET 
              tanggal = '$tanggal',
              nama_siswa = '$nama',
              kelas = '$kelas',
              status = '$status',
              keterangan = '$keterangan'
              WHERE id_absensi = '$id'";

    if (mysqli_query($koneksi, $query)) {
        header("location:absensi.php?kelas=" . urlencode($kelas));
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}

// 3. PROSES HAPUS
if (isset($_GET['hapus_id'])) {
    $id = $_GET['hapus_id'];
    
    // Cek kelas dulu agar redirect-nya benar
    $qCek = mysqli_query($koneksi, "SELECT kelas FROM tbl_absensi WHERE id_absensi = '$id'");
    $data = mysqli_fetch_assoc($qCek);
    $kelasTarget = $data['kelas'];

    $query = "DELETE FROM tbl_absensi WHERE id_absensi = '$id'";
    
    if (mysqli_query($koneksi, $query)) {
        header("location:absensi.php?kelas=" . urlencode($kelasTarget));
    } else {
        echo "Gagal menghapus.";
    }
}
?>