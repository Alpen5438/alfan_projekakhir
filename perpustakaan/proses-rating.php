<?php
session_start();
require_once "../config.php";


if (isset($_POST['rating']) && isset($_POST['id_buku'])) {
    $ratingScore = (int) $_POST['rating'];
    $idBuku      = (int) $_POST['id_buku'];
    $idUser      = (int) $_POST['id_user'];

    // Cek apakah ID User valid (Tidak 0)
    if ($idUser == 0) {
        echo "<script>alert('Gagal: ID User tidak terdeteksi (0). Silakan Logout lalu Login kembali.'); window.history.back();</script>";
        exit;
    }

    // 1. Simpan Rating
    $queryInsert = "INSERT INTO tbl_rating (id_buku, id_user, skor_rating) VALUES ('$idBuku', '$idUser', '$ratingScore')";
    
    if (mysqli_query($koneksi, $queryInsert)) {
        
        // 2. Hitung Rata-rata
        $queryAvg = "SELECT AVG(skor_rating) as rata_rata FROM tbl_rating WHERE id_buku = '$idBuku'";
        $resultAvg = mysqli_query($koneksi, $queryAvg);
        $dataAvg = mysqli_fetch_assoc($resultAvg);
        $rataRataBaru = number_format($dataAvg['rata_rata'], 1);

        // 3. Update Buku
        $queryUpdateBuku = "UPDATE tbl_buku SET rating = '$rataRataBaru' WHERE id_buku = '$idBuku'";
        mysqli_query($koneksi, $queryUpdateBuku);

        echo "<script>alert('Rating berhasil disimpan!'); window.location='detail-buku.php?id=$idBuku';</script>";
    } else {
        // TAMPILKAN ERROR ASLI MYSQL DISINI
        $errorMsg = mysqli_error($koneksi);
        echo "<script>alert('Gagal menyimpan rating. Error Database: $errorMsg'); window.history.back();</script>";
    }
} else {
    header("location:perpustakaan.php");
}
?>