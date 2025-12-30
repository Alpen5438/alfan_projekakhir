<?php
session_start();
require_once "../config.php";
$title = "Input Absensi - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

// Ambil kelas dari URL jika ada
$kelasTerpilih = isset($_GET['kelas']) ? urldecode($_GET['kelas']) : '';

// Daftar Kelas (Bisa disimpan di config atau database terpisah biar tidak berulang)
$daftarKelas = [
    "X RPL 1", "X RPL 2", "X TKJ 1", "X TKJ 2", "X TSM 1", "X TSM 2",
    "XI RPL 1", "XI RPL 2", "XI TKJ 1", "XI TKJ 2", "XI TSM 1", "XI TSM 2",
    "XII RPL 1", "XII RPL 2", "XII TKJ 1", "XII TKJ 2", "XII TSM 1", "XII TSM 2"
];
?>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h5 class="m-0 fw-bold text-dark">Input Absensi Siswa</h5>
                            <a href="absensi.php?kelas=<?= urlencode($kelasTerpilih) ?>" class="btn btn-sm btn-outline-secondary rounded-pill">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                        <div class="card-body p-4">
                            <form action="proses-absensi.php" method="POST">
                                
                                <div class="alert alert-primary py-2 small fw-bold mb-4">
                                    <i class="fas fa-info-circle me-1"></i> Mencatat absensi untuk kelas: <?= $kelasTerpilih ? $kelasTerpilih : 'Umum' ?>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Tanggal</label>
                                        <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Kelas</label>
                                        <select name="kelas" class="form-select bg-light" required>
                                            <option value="">-- Pilih Kelas --</option>
                                            <?php foreach ($daftarKelas as $kls): ?>
                                                <option value="<?= $kls ?>" <?= ($kls == $kelasTerpilih) ? 'selected' : '' ?>><?= $kls ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Nama Siswa</label>
                                    <input type="text" name="nama_siswa" class="form-control" placeholder="Nama Lengkap Siswa..." required>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Status Kehadiran</label>
                                        <select name="status" class="form-select" required>
                                            <option value="Hadir">Hadir</option>
                                            <option value="Sakit">Sakit</option>
                                            <option value="Izin">Izin</option>
                                            <option value="Alpha">Alpha</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Keterangan</label>
                                        <input type="text" name="keterangan" class="form-control" placeholder="Opsional (misal: Sakit Demam)">
                                    </div>
                                </div>

                                <div class="d-grid mt-4">
                                    <button type="submit" name="simpan" class="btn btn-primary rounded-pill fw-bold">
                                        <i class="fas fa-save me-2"></i> Simpan Absensi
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