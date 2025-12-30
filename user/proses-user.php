<?php
session_start();
require_once "../config.php";

// Fungsi Upload Foto (Sama seperti modul lain)
function uploadFoto() {
    $namaFile   = $_FILES['foto']['name'];
    $ukuranFile = $_FILES['foto']['size'];
    $error      = $_FILES['foto']['error'];
    $tmpName    = $_FILES['foto']['tmp_name'];

    // Cek apakah ada file yang diupload
    if ($error === 4) {
        return 'default.png';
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

// PROSES UPDATE USER
if (isset($_POST['update'])) {
    $id           = $_POST['id'];
    $username     = htmlspecialchars($_POST['username']);
    $usernameLama = $_POST['username_lama'];
    $nama         = htmlspecialchars($_POST['nama']);
    $jabatan      = $_POST['jabatan'];
    $alamat       = htmlspecialchars($_POST['alamat']);
    $fotoLama     = $_POST['foto_lama'];

    // Cek Username Duplikat (Jika username diganti)
    if ($username != $usernameLama) {
        $cekUser = mysqli_query($koneksi, "SELECT username FROM tbl_user WHERE username = '$username'");
        if (mysqli_num_rows($cekUser) > 0) {
            echo "<script>alert('Username sudah digunakan user lain!'); window.history.back();</script>";
            exit;
        }
    }

    // Cek Upload Foto Baru
    if ($_FILES['foto']['error'] === 4) {
        $foto = $fotoLama;
    } else {
        $foto = uploadFoto();
        // Hapus foto lama jika bukan default
        if ($fotoLama != 'default.png' && file_exists("../asset/image/" . $fotoLama)) {
            unlink("../asset/image/" . $fotoLama);
        }
    }

    $query = "UPDATE tbl_user SET 
              username = '$username',
              nama = '$nama',
              jabatan = '$jabatan',
              alamat = '$alamat',
              foto = '$foto'
              WHERE id = '$id'";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Data user berhasil diupdate!');
                document.location.href = 'user.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal update user: " . mysqli_error($koneksi) . "');
                window.history.back();
              </script>";
    }
}
?>