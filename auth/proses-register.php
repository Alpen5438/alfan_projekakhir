<?php
session_start();
require_once "../config.php";

// Fungsi Upload Foto
function uploadFoto() {
    $namaFile   = $_FILES['foto']['name'];
    $ukuranFile = $_FILES['foto']['size'];
    $error      = $_FILES['foto']['error'];
    $tmpName    = $_FILES['foto']['tmp_name'];

    // Jika tidak ada gambar yang diupload
    if ($error === 4) {
        return 'default.png'; 
    }

    // Cek ekstensi file
    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $ekstensi = explode('.', $namaFile);
    $ekstensi = strtolower(end($ekstensi));

    if (!in_array($ekstensi, $ekstensiValid)) {
        echo "<script>alert('Format file tidak valid! Gunakan JPG/PNG.'); window.history.back();</script>";
        return false;
    }

    // Cek ukuran file (Max 1MB)
    if ($ukuranFile > 1000000) {
        echo "<script>alert('Ukuran foto terlalu besar! Maksimal 1MB.'); window.history.back();</script>";
        return false;
    }

    // Generate nama baru agar tidak duplikat
    $namaBaru = uniqid() . '.' . $ekstensi;
    
    // Pindahkan file ke folder tujuan
    move_uploaded_file($tmpName, '../asset/image/' . $namaBaru);

    return $namaBaru;
}

if (isset($_POST['register'])) {
    $username   = stripslashes(htmlspecialchars($_POST['username']));
    $nama       = htmlspecialchars($_POST['nama']);
    $jabatan    = $_POST['jabatan'];
    $alamat     = htmlspecialchars($_POST['alamat']);
    $password   = mysqli_real_escape_string($koneksi, $_POST['password']);
    $konfirmasi = mysqli_real_escape_string($koneksi, $_POST['konfirmasi_password']);

    // 1. Cek Username Duplikat
    $cekUser = mysqli_query($koneksi, "SELECT username FROM tbl_user WHERE username = '$username'");
    if (mysqli_num_rows($cekUser) > 0) {
        echo "<script>
                alert('Username sudah digunakan! Silakan cari username lain.');
                document.location.href = 'register.php';
              </script>";
        exit;
    }

    // 2. Cek Password Match
    if ($password !== $konfirmasi) {
        echo "<script>
                alert('Konfirmasi password tidak sesuai!');
                document.location.href = 'register.php';
              </script>";
        exit;
    }

    // 3. Upload Foto
    $foto = uploadFoto();
    if (!$foto) {
        exit; // Berhenti jika upload gagal (error message sudah ada di fungsi)
    }

    // 4. Enkripsi & Simpan
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO tbl_user (username, password, nama, alamat, jabatan, foto) 
              VALUES ('$username', '$passwordHash', '$nama', '$alamat', '$jabatan', '$foto')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Registrasi Berhasil! Silakan Login.');
                document.location.href = 'login.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal Mendaftar: " . mysqli_error($koneksi) . "');
                document.location.href = 'register.php';
              </script>";
    }
}
?>