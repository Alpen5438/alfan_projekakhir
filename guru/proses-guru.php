<?php
session_start();
require_once "../config.php";

// Fungsi Upload
function uploadFoto() {
    $namaFile   = $_FILES['foto']['name'];
    $ukuranFile = $_FILES['foto']['size'];
    $error      = $_FILES['foto']['error'];
    $tmpName    = $_FILES['foto']['tmp_name'];

    if ($error === 4) return 'default.png';

    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $ekstensi = explode('.', $namaFile);
    $ekstensi = strtolower(end($ekstensi));

    if (!in_array($ekstensi, $ekstensiValid) || $ukuranFile > 1000000) {
        return false;
    }

    $namaBaru = uniqid() . '.' . $ekstensi;
    move_uploaded_file($tmpName, '../asset/image/' . $namaBaru);
    return $namaBaru;
}

// SIMPAN DATA
if(isset($_POST['simpan'])){
    $nip    = htmlspecialchars($_POST['nip']);
    $nama   = htmlspecialchars($_POST['nama']);
    $jabatan= htmlspecialchars($_POST['jabatan']); // Ambil Jabatan
    $telp   = htmlspecialchars($_POST['telepon']);
    $agama  = $_POST['agama'];
    $alamat = htmlspecialchars($_POST['alamat']);

    $foto = uploadFoto();
    if(!$foto) { echo "<script>alert('Gagal Upload Foto');window.history.back();</script>"; exit; }

    // Tambahkan jabatan ke Query INSERT
    $query = "INSERT INTO tbl_guru (nip, nama, jabatan, telepon, agama, alamat, foto) 
              VALUES ('$nip', '$nama', '$jabatan', '$telp', '$agama', '$alamat', '$foto')";
    
    if(mysqli_query($koneksi, $query)) header("location:guru.php");
    else echo "Gagal: " . mysqli_error($koneksi);
}

// UPDATE DATA
if(isset($_POST['update'])){
    $id     = $_POST['id'];
    $nip    = htmlspecialchars($_POST['nip']);
    $nama   = htmlspecialchars($_POST['nama']);
    $jabatan= htmlspecialchars($_POST['jabatan']); // Ambil Jabatan
    $telp   = htmlspecialchars($_POST['telepon']);
    $agama  = $_POST['agama'];
    $alamat = htmlspecialchars($_POST['alamat']);
    $fotoLama = $_POST['foto_lama'];

    if($_FILES['foto']['error'] === 4){
        $foto = $fotoLama;
    } else {
        $foto = uploadFoto();
        if($fotoLama != 'default.png' && file_exists("../asset/image/$fotoLama")) unlink("../asset/image/$fotoLama");
    }

    // Tambahkan jabatan ke Query UPDATE
    $query = "UPDATE tbl_guru SET 
              nip='$nip', 
              nama='$nama', 
              jabatan='$jabatan', 
              telepon='$telp', 
              agama='$agama', 
              alamat='$alamat', 
              foto='$foto' 
              WHERE id='$id'";
    
    if(mysqli_query($koneksi, $query)) header("location:guru.php");
    else echo "Gagal: " . mysqli_error($koneksi);
}
?>

