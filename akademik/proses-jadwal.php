<?php
session_start();
require_once "../config.php";

// 1. PROSES SIMPAN BARU
if (isset($_POST['simpan'])) {
    $hari = $_POST['hari'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $mapel = htmlspecialchars($_POST['mapel']);
    $kelas = $_POST['kelas'];
    $guru = htmlspecialchars($_POST['guru']);

    $query = "INSERT INTO tbl_jadwal (hari, jam_mulai, jam_selesai, mata_pelajaran, kelas, guru_pengampu) 
              VALUES ('$hari', '$jam_mulai', '$jam_selesai', '$mapel', '$kelas', '$guru')";

    if (mysqli_query($koneksi, $query)) {
        header("location:jadwal-pelajaran.php?kelas=" . urlencode($kelas));
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}

// 2. PROSES UPDATE
if (isset($_POST['update'])) {
    $id = $_POST['id_jadwal'];
    $hari = $_POST['hari'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $mapel = htmlspecialchars($_POST['mapel']);
    $kelas = $_POST['kelas'];
    $guru = htmlspecialchars($_POST['guru']);

    $query = "UPDATE tbl_jadwal SET 
              hari = '$hari',
              jam_mulai = '$jam_mulai',
              jam_selesai = '$jam_selesai',
              mata_pelajaran = '$mapel',
              kelas = '$kelas',
              guru_pengampu = '$guru'
              WHERE id_jadwal = '$id'";

    if (mysqli_query($koneksi, $query)) {
        header("location:jadwal-pelajaran.php?kelas=" . urlencode($kelas));
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}

// 3. PROSES HAPUS (GET METHOD)
if (isset($_GET['hapus_id'])) {
    $id = $_GET['hapus_id'];
    
    // Ambil info kelas dulu sebelum dihapus (untuk redirect)
    $qCek = mysqli_query($koneksi, "SELECT kelas FROM tbl_jadwal WHERE id_jadwal = '$id'");
    $data = mysqli_fetch_assoc($qCek);
    $kelasTarget = $data['kelas'];

    $query = "DELETE FROM tbl_jadwal WHERE id_jadwal = '$id'";
    
    if (mysqli_query($koneksi, $query)) {
        header("location:jadwal-pelajaran.php?kelas=" . urlencode($kelasTarget));
    } else {
        echo "Gagal menghapus.";
    }
}
?>