<?php
session_start();
require_once "../config.php";

if(isset($_POST['simpan'])){
    $nis        = $_POST['nis'];
    $bulan      = $_POST['bulan'];
    $tingkat    = $_POST['tingkat'];

    // Ambil input nominal (jika kosong dianggap 0)
    $spp_nom    = !empty($_POST['spp_nominal']) ? $_POST['spp_nominal'] : 0;
    $spp_tgl    = $_POST['spp_tgl'];

    $keg_nom    = !empty($_POST['kegiatan_nominal']) ? $_POST['kegiatan_nominal'] : 0;
    $keg_tgl    = $_POST['kegiatan_tgl'];

    $ujian_nom  = !empty($_POST['ujian_nominal']) ? $_POST['ujian_nominal'] : 0;
    $ujian_tgl  = $_POST['ujian_tgl'];

    // Cek Status Verifikasi (Checkbox)
    // Jika dicentang value=1, jika tidak value=0
    $status     = isset($_POST['status_verifikasi']) ? '1' : '0';

    // 1. Cek apakah data bulan ini sudah ada di database?
    $cekData = mysqli_query($koneksi, "SELECT id FROM tbl_pembayaran WHERE nis = '$nis' AND bulan = '$bulan' AND tingkat = '$tingkat'");

    if(mysqli_num_rows($cekData) > 0) {
        // --- SKENARIO UPDATE (Data Sudah Ada) ---
        $query = "UPDATE tbl_pembayaran SET 
                  spp_nominal = '$spp_nom', spp_tgl = '$spp_tgl',
                  kegiatan_nominal = '$keg_nom', kegiatan_tgl = '$keg_tgl',
                  ujian_nominal = '$ujian_nom', ujian_tgl = '$ujian_tgl',
                  status_verifikasi = '$status'
                  WHERE nis = '$nis' AND bulan = '$bulan' AND tingkat = '$tingkat'";
    } else {
        // --- SKENARIO INSERT (Data Baru) ---
        $query = "INSERT INTO tbl_pembayaran 
                  (nis, bulan, tingkat, spp_nominal, spp_tgl, kegiatan_nominal, kegiatan_tgl, ujian_nominal, ujian_tgl, status_verifikasi)
                  VALUES 
                  ('$nis', '$bulan', '$tingkat', '$spp_nom', '$spp_tgl', '$keg_nom', '$keg_tgl', '$ujian_nom', '$ujian_tgl', '$status')";
    }

    // Eksekusi Query
    if(mysqli_query($koneksi, $query)){
        // Redirect kembali ke tabel rincian
        header("location:rincian.php?nis=$nis&tingkat=$tingkat");
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
}
?>