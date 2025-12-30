<?php
session_start();
require_once "../config.php";

// Fungsi Upload Foto
function uploadFoto() {
    $namaFile   = $_FILES['foto']['name'];
    $ukuranFile = $_FILES['foto']['size'];
    $error      = $_FILES['foto']['error'];
    $tmpName    = $_FILES['foto']['tmp_name'];

    // Cek apakah ada file yang diupload
    if ($error === 4) {
        return 'default.png'; // Jika tidak ada, pakai default
    }

    // Cek ekstensi
    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $ekstensi = explode('.', $namaFile);
    $ekstensi = strtolower(end($ekstensi));

    if (!in_array($ekstensi, $ekstensiValid)) {
        echo "<script>alert('Format file tidak valid!'); window.history.back();</script>";
        return false;
    }

    // Cek ukuran (max 1MB)
    if ($ukuranFile > 1000000) {
        echo "<script>alert('Ukuran foto terlalu besar!'); window.history.back();</script>";
        return false;
    }

    // Generate nama baru
    $namaBaru = uniqid() . '.' . $ekstensi;
    move_uploaded_file($tmpName, '../asset/image/' . $namaBaru);

    return $namaBaru;
}

// 1. PROSES SIMPAN
if (isset($_POST['simpan'])) {
    $nis     = htmlspecialchars($_POST['nis']);
    $nama    = htmlspecialchars($_POST['nama']);
    $ttl     = htmlspecialchars($_POST['ttl']); // Ambil data TTL
    $kelas   = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];
    $gender  = $_POST['gender'];
    $alamat  = htmlspecialchars($_POST['alamat']);
    
    // Cek NIS Duplikat
    $cekNIS = mysqli_query($koneksi, "SELECT nis FROM tbl_siswa WHERE nis = '$nis'");
    if(mysqli_num_rows($cekNIS) > 0){
        echo "<script>alert('NIS sudah terdaftar!'); window.history.back();</script>";
        exit;
    }

    $foto = uploadFoto();
    if (!$foto) return false;

    // QUERY INSERT (Bersih tanpa komentar di dalam string)
    $query = "INSERT INTO tbl_siswa (nis, nama, ttl, kelas, jurusan, gender, alamat, foto) 
              VALUES ('$nis', '$nama', '$ttl', '$kelas', '$jurusan', '$gender', '$alamat', '$foto')";

    if (mysqli_query($koneksi, $query)) {
        header("location:siswa.php?kelas=" . urlencode($kelas));
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}

// 2. PROSES UPDATE
if (isset($_POST['update'])) {
    $nis_lama  = $_POST['nis_lama']; // ID kunci untuk WHERE
    $nis       = htmlspecialchars($_POST['nis']);
    $nama      = htmlspecialchars($_POST['nama']);
    $ttl       = htmlspecialchars($_POST['ttl']); // Ambil data TTL
    $kelas     = $_POST['kelas'];
    $jurusan   = $_POST['jurusan'];
    $gender    = $_POST['gender'];
    $alamat    = htmlspecialchars($_POST['alamat']);
    $foto_lama = $_POST['foto_lama'];

    // Cek Upload Foto Baru
    if ($_FILES['foto']['error'] === 4) {
        $foto = $foto_lama;
    } else {
        $foto = uploadFoto();
        // Hapus foto lama jika bukan default
        if ($foto_lama != 'default.png' && file_exists("../asset/image/" . $foto_lama)) {
            unlink("../asset/image/" . $foto_lama);
        }
    }

    // QUERY UPDATE (Bersih tanpa komentar di dalam string)
    $query = "UPDATE tbl_siswa SET 
              nis = '$nis',
              nama = '$nama',
              ttl = '$ttl',
              kelas = '$kelas',
              jurusan = '$jurusan',
              gender = '$gender',
              alamat = '$alamat',
              foto = '$foto'
              WHERE nis = '$nis_lama'";

    if (mysqli_query($koneksi, $query)) {
        header("location:siswa.php?kelas=" . urlencode($kelas));
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}
?>