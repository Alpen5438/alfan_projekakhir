<?php
session_start();
require_once "../config.php";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']); // Bisa Username, NIP, atau NIS
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // 1. CEK KE TABEL ADMIN (tbl_user)
    $queryAdmin = mysqli_query($koneksi, "SELECT * FROM tbl_user WHERE username = '$username'");
    
    if (mysqli_num_rows($queryAdmin) === 1) {
        $row = mysqli_fetch_assoc($queryAdmin);
        if (password_verify($password, $row['password'])) {
            $_SESSION["ssLogin"] = true;
            $_SESSION["ssUser"] = $username;
            $_SESSION["ssRole"] = "admin"; // SET ROLE ADMIN
            header("location:../index.php");
            exit;
        }
    }

    // 2. CEK KE TABEL GURU (tbl_guru) - Login pakai NIP
    $queryGuru = mysqli_query($koneksi, "SELECT * FROM tbl_guru WHERE nip = '$username'");
    
    if (mysqli_num_rows($queryGuru) === 1) {
        $row = mysqli_fetch_assoc($queryGuru);
        // Anggap password default '123456' jika belum di-hash (untuk migrasi data lama)
        // Disini kita pakai password_verify standard
        if (password_verify($password, $row['password'])) {
            $_SESSION["ssLogin"] = true;
            $_SESSION["ssUser"] = $row['nama']; // Tampilkan Nama Guru
            $_SESSION["ssRole"] = "guru"; // SET ROLE GURU
            header("location:../index.php");
            exit;
        }
    }

    // 3. CEK KE TABEL SISWA (tbl_siswa) - Login pakai NIS
    $querySiswa = mysqli_query($koneksi, "SELECT * FROM tbl_siswa WHERE nis = '$username'");
    
    if (mysqli_num_rows($querySiswa) === 1) {
        $row = mysqli_fetch_assoc($querySiswa);
        if (password_verify($password, $row['password'])) {
            $_SESSION["ssLogin"] = true;
            $_SESSION["ssUser"] = $row['nama']; // Tampilkan Nama Siswa
            $_SESSION["ssRole"] = "siswa"; // SET ROLE SISWA
            header("location:../index.php");
            exit;
        }
    }

    // JIKA GAGAL SEMUA
    echo "<script>
            alert('Username atau Password salah!');
            document.location.href = 'login.php';
          </script>";
}
?>