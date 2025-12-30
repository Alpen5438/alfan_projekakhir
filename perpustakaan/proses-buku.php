<?php
session_start();
require_once "../config.php";

// Jika tombol simpan ditekan
if (isset($_POST['simpan'])) {
    // 1. Ambil data teks
    $isbn     = htmlspecialchars($_POST['isbn']);
    $judul    = htmlspecialchars($_POST['judul']);
    $penulis  = htmlspecialchars($_POST['penulis']);
    $penerbit = htmlspecialchars($_POST['penerbit']);
    $tahun    = htmlspecialchars($_POST['tahun']);
    $kategori = htmlspecialchars($_POST['kategori']);
    $sinopsis = htmlspecialchars($_POST['sinopsis']);

    // 2. PROSES UPLOAD COVER (GAMBAR)
    $coverName = 'default_cover.jpg'; // Default jika tidak ada upload
    if ($_FILES['cover']['error'] === 0) {
        $namaFile   = $_FILES['cover']['name'];
        $ukuranFile = $_FILES['cover']['size'];
        $tmpName    = $_FILES['cover']['tmp_name'];
        
        // Cek ekstensi
        $ekstensiValid = ['jpg', 'jpeg', 'png'];
        $ekstensi = explode('.', $namaFile);
        $ekstensi = strtolower(end($ekstensi));

        if (!in_array($ekstensi, $ekstensiValid)) {
            echo "<script>alert('Format cover harus JPG, JPEG, atau PNG!'); window.location='tambah-buku.php';</script>";
            exit;
        }

        // Cek ukuran (max 2MB)
        if ($ukuranFile > 2000000) {
            echo "<script>alert('Ukuran cover terlalu besar! Max 2MB'); window.location='tambah-buku.php';</script>";
            exit;
        }

        // Generate nama baru & Upload
        $coverName = uniqid() . '.' . $ekstensi;
        move_uploaded_file($tmpName, '../assets/img/' . $coverName);
    }

    // 3. PROSES UPLOAD FILE BUKU (PDF)
    $fileName = null;
    if ($_FILES['file_buku']['error'] === 0) {
        $namaPdf   = $_FILES['file_buku']['name'];
        $ukuranPdf = $_FILES['file_buku']['size'];
        $tmpPdf    = $_FILES['file_buku']['tmp_name'];

        // Cek ekstensi PDF
        $extPdf = explode('.', $namaPdf);
        $extPdf = strtolower(end($extPdf));

        if ($extPdf != 'pdf') {
            echo "<script>alert('File buku harus format PDF!'); window.location='tambah-buku.php';</script>";
            exit;
        }

        // Generate nama PDF baru & Upload ke folder pdf
        $fileName = uniqid() . '.pdf';
        move_uploaded_file($tmpPdf, '../assets/pdf/' . $fileName);
    } else {
        // Jika wajib upload PDF, uncomment baris bawah ini:
        // echo "<script>alert('Wajib upload file PDF!'); window.location='tambah-buku.php';</script>"; exit;
    }

    // 4. SIMPAN KE DATABASE
    $query = "INSERT INTO tbl_buku (isbn, judul_buku, penulis, penerbit, tahun_terbit, kategori, sinopsis, cover, file_buku) 
              VALUES ('$isbn', '$judul', '$penulis', '$penerbit', '$tahun', '$kategori', '$sinopsis', '$coverName', '$fileName')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Buku berhasil ditambahkan!'); window.location='data-buku.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>