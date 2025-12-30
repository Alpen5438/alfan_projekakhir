<?php
session_start();
require_once "../config.php";

if (isset($_POST['update'])) {
    $id         = $_POST['id'];
    $isbn       = htmlspecialchars($_POST['isbn']);
    $judul      = htmlspecialchars($_POST['judul']);
    $penulis    = htmlspecialchars($_POST['penulis']);
    $penerbit   = htmlspecialchars($_POST['penerbit']);
    $tahun      = htmlspecialchars($_POST['tahun']);
    $kategori   = htmlspecialchars($_POST['kategori']);
    $sinopsis   = htmlspecialchars($_POST['sinopsis']);
    
    $coverLama  = $_POST['coverLama'];
    $fileLama   = $_POST['fileLama'];

    // 1. CEK UPLOAD COVER
    if ($_FILES['cover']['error'] === 4) {
        $cover = $coverLama; // Pakai lama
    } else {
        // Upload Baru
        $namaFile   = $_FILES['cover']['name'];
        $tmpName    = $_FILES['cover']['tmp_name'];
        $ekstensi   = explode('.', $namaFile);
        $ekstensi   = strtolower(end($ekstensi));
        
        // Generate nama & Upload
        $cover = uniqid() . '.' . $ekstensi;
        move_uploaded_file($tmpName, '../assets/img/' . $cover);

        // Hapus file lama (jika bukan default)
        if ($coverLama != 'default_cover.jpg' && file_exists("../assets/img/$coverLama")) {
            unlink("../assets/img/$coverLama");
        }
    }

    // 2. CEK UPLOAD FILE PDF
    if ($_FILES['file_buku']['error'] === 4) {
        $file_buku = $fileLama; // Pakai lama
    } else {
        $namaPdf = $_FILES['file_buku']['name'];
        $tmpPdf  = $_FILES['file_buku']['tmp_name'];
        
        // Validasi PDF
        $extPdf = pathinfo($namaPdf, PATHINFO_EXTENSION);
        if(strtolower($extPdf) != 'pdf'){
            echo "<script>alert('File harus PDF!'); window.history.back();</script>";
            exit;
        }

        $file_buku = uniqid() . '.pdf';
        move_uploaded_file($tmpPdf, '../assets/pdf/' . $file_buku);

        // Hapus file lama
        if ($fileLama != '' && file_exists("../assets/pdf/$fileLama")) {
            unlink("../assets/pdf/$fileLama");
        }
    }

    // 3. QUERY UPDATE
    $query = "UPDATE tbl_buku SET 
                isbn = '$isbn',
                judul_buku = '$judul',
                penulis = '$penulis',
                penerbit = '$penerbit',
                tahun_terbit = '$tahun',
                kategori = '$kategori',
                sinopsis = '$sinopsis',
                cover = '$cover',
                file_buku = '$file_buku'
              WHERE id_buku = '$id'";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data buku berhasil diupdate!'); window.location='detail-buku.php?id=$id';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>