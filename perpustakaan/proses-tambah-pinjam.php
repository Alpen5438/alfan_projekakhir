<?php
session_start();
require_once "../config.php";

if(isset($_POST['simpan'])){
    $no      = $_POST['no_pinjam'];
    $idUser  = $_POST['id_user'];
    $idBuku  = $_POST['id_buku'];
    $tglPinjam = $_POST['tgl_pinjam'];
    $durasi  = $_POST['durasi'];

    // Hitung tanggal kembali
    $tglKembali = date('Y-m-d', strtotime($tglPinjam . ' + ' . $durasi . ' days'));

    $query = "INSERT INTO tbl_peminjaman VALUES (NULL, '$no', '$idBuku', '$idUser', '$tglPinjam', '$tglKembali', NULL, 'Dipinjam')";
    
    if(mysqli_query($koneksi, $query)){
        // Opsional: Update stok buku di tbl_buku jika ada kolom stok
        echo "<script>alert('Peminjaman berhasil dicatat!'); window.location='peminjaman.php';</script>";
    } else {
        echo "<script>alert('Gagal!'); window.history.back();</script>";
    }
}
?>