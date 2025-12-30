<?php
session_start();
require_once "../config.php";

// SIMPAN DATA
if(isset($_POST['simpan'])){
    $mapel   = htmlspecialchars($_POST['mapel']);
    $jurusan = $_POST['jurusan'];
    $tingkat = $_POST['tingkat'];
    $guru    = htmlspecialchars($_POST['guru']);

    $query = "INSERT INTO tbl_pelajaran (mata_pelajaran, jurusan, guru_pengampu, tingkat) 
              VALUES ('$mapel', '$jurusan', '$guru', '$tingkat')";
    
    if(mysqli_query($koneksi, $query)) header("location:pelajaran.php?tingkat=$tingkat");
    else echo "Gagal: " . mysqli_error($koneksi);
}

// UPDATE DATA
if(isset($_POST['update'])){
    $id      = $_POST['id'];
    $mapel   = htmlspecialchars($_POST['mapel']);
    $jurusan = $_POST['jurusan'];
    $tingkat = $_POST['tingkat'];
    $guru    = htmlspecialchars($_POST['guru']);

    $query = "UPDATE tbl_pelajaran SET 
              mata_pelajaran='$mapel', 
              jurusan='$jurusan', 
              guru_pengampu='$guru', 
              tingkat='$tingkat' 
              WHERE id='$id'";
    
    if(mysqli_query($koneksi, $query)) header("location:pelajaran.php?tingkat=$tingkat");
    else echo "Gagal: " . mysqli_error($koneksi);
}
?>