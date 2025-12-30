<?php
session_start();
require_once "../config.php";
$title = "Input Pembayaran - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

$nis = $_GET['nis'];
$bulan = $_GET['bulan'];
$tingkat = $_GET['tingkat'];

// Ambil Data Siswa
$siswa = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM tbl_siswa WHERE nis = '$nis'"));

// Cek apakah sudah ada data pembayaran di bulan ini?
$qCek = mysqli_query($koneksi, "SELECT * FROM tbl_pembayaran WHERE nis = '$nis' AND bulan = '$bulan' AND tingkat = '$tingkat'");
$data = mysqli_fetch_assoc($qCek);

// Siapkan variabel default (jika data belum ada)
$spp_nom = $data['spp_nominal'] ?? '';
$spp_tgl = $data['spp_tgl'] ?? date('Y-m-d'); // Default tanggal hari ini

$keg_nom = $data['kegiatan_nominal'] ?? '';
$keg_tgl = $data['kegiatan_tgl'] ?? date('Y-m-d');

$ujian_nom = $data['ujian_nominal'] ?? '';
$ujian_tgl = $data['ujian_tgl'] ?? date('Y-m-d');

$status = $data['status_verifikasi'] ?? '0';
?>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h5 class="m-0 fw-bold text-primary">Input Pembayaran: <?= $bulan ?></h5>
                            <a href="rincian.php?nis=<?= $nis ?>&tingkat=<?= $tingkat ?>" class="btn btn-sm btn-outline-secondary rounded-pill">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                        <div class="card-body p-4">
                            
                            <div class="alert alert-light border mb-4">
                                <i class="fas fa-user me-2"></i> Siswa: <strong><?= $siswa['nama'] ?></strong> (<?= $siswa['kelas'] ?>)
                            </div>

                            <form action="proses-bayar.php" method="POST">
                                <input type="hidden" name="nis" value="<?= $nis ?>">
                                <input type="hidden" name="bulan" value="<?= $bulan ?>">
                                <input type="hidden" name="tingkat" value="<?= $tingkat ?>">

                                <h6 class="fw-bold text-success border-bottom pb-2 mb-3">1. Pembayaran SPP</h6>
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label small text-muted">Nominal (Rp)</label>
                                        <input type="number" name="spp_nominal" class="form-control" value="<?= $spp_nom ?>" placeholder="0">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small text-muted">Tanggal Bayar</label>
                                        <input type="date" name="spp_tgl" class="form-control" value="<?= $spp_tgl ?>">
                                    </div>
                                </div>

                                <h6 class="fw-bold text-warning border-bottom pb-2 mb-3">2. Pembayaran Kegiatan</h6>
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label small text-muted">Nominal (Rp)</label>
                                        <input type="number" name="kegiatan_nominal" class="form-control" value="<?= $keg_nom ?>" placeholder="0">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small text-muted">Tanggal Bayar</label>
                                        <input type="date" name="kegiatan_tgl" class="form-control" value="<?= $keg_tgl ?>">
                                    </div>
                                </div>

                                <h6 class="fw-bold text-info border-bottom pb-2 mb-3">3. Pembayaran Ujian (PTS & PSAT)</h6>
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label small text-muted">Nominal (Rp)</label>
                                        <input type="number" name="ujian_nominal" class="form-control" value="<?= $ujian_nom ?>" placeholder="0">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small text-muted">Tanggal Bayar</label>
                                        <input type="date" name="ujian_tgl" class="form-control" value="<?= $ujian_tgl ?>">
                                    </div>
                                </div>

                                <div class="card bg-light border-0 mb-4">
                                    <div class="card-body">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="status_verifikasi" value="1" id="verifSwitch" <?= ($status == '1') ? 'checked' : '' ?> style="transform: scale(1.3);">
                                            <label class="form-check-label fw-bold ms-2 pt-1" for="verifSwitch">Verifikasi Lunas (TTG)</label>
                                            <div class="form-text text-muted small">Centang jika pembayaran bulan ini sudah valid/lunas.</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" name="simpan" class="btn btn-primary rounded-pill fw-bold shadow-sm">
                                        <i class="fas fa-save me-2"></i> Simpan Data Pembayaran
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>
<?php require_once "../template/footer.php"; ?>