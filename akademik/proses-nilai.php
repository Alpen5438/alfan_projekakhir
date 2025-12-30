<?php
session_start();
require_once "../config.php";

// 1. PROSES SIMPAN BARU
if (isset($_POST['simpan'])) {
    $nama   = htmlspecialchars($_POST['nama_siswa']);
    $nis    = htmlspecialchars($_POST['nis']);
    $mapel  = htmlspecialchars($_POST['mapel']);
    $kelas  = $_POST['kelas'];
    $tugas  = $_POST['tugas'];
    $uts    = $_POST['uts'];
    $uas    = $_POST['uas'];

    // Query Insert
    $query = "INSERT INTO tbl_nilai (nama_siswa, nis, mata_pelajaran, kelas, nilai_tugas, nilai_uts, nilai_uas) 
              VALUES ('$nama', '$nis', '$mapel', '$kelas', '$tugas', '$uts', '$uas')";

    if (mysqli_query($koneksi, $query)) {
        header("location:nilai-raport.php?kelas=" . urlencode($kelas));
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}

// 2. PROSES UPDATE
if (isset($_POST['update'])) {
    $id     = $_POST['id_nilai'];
    $nama   = htmlspecialchars($_POST['nama_siswa']);
    $nis    = htmlspecialchars($_POST['nis']);
    $mapel  = htmlspecialchars($_POST['mapel']);
    $kelas  = $_POST['kelas'];
    $tugas  = $_POST['tugas'];
    $uts    = $_POST['uts'];
    $uas    = $_POST['uas'];

    $query = "UPDATE tbl_nilai SET 
              nama_siswa = '$nama',
              nis = '$nis',
              mata_pelajaran = '$mapel',
              nilai_tugas = '$tugas',
              nilai_uts = '$uts',
              nilai_uas = '$uas'
              WHERE id_nilai = '$id'";

    if (mysqli_query($koneksi, $query)) {
        header("location:nilai-raport.php?kelas=" . urlencode($kelas));
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}

// 3. PROSES HAPUS
if (isset($_GET['hapus_id'])) {
    $id = $_GET['hapus_id'];
    
    // Cek kelas dulu untuk redirect
    $qCek = mysqli_query($koneksi, "SELECT kelas FROM tbl_nilai WHERE id_nilai = '$id'");
    $data = mysqli_fetch_assoc($qCek);
    $kelasTarget = $data['kelas'];

    $query = "DELETE FROM tbl_nilai WHERE id_nilai = '$id'";
    
    if (mysqli_query($koneksi, $query)) {
        header("location:nilai-raport.php?kelas=" . urlencode($kelasTarget));
    } else {
        echo "Gagal menghapus.";
    }
}
?>