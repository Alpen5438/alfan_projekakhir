<?php
session_start();
require_once "../config.php";
$title = "Tambah Jadwal - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

// Array Daftar Kelas (Agar dropdown konsisten)
$daftarKelas = [
    "X RPL 1", "X RPL 2", "X TKJ 1", "X TKJ 2", "X TSM 1", "X TSM 2",
    "XI RPL 1", "XI RPL 2", "XI TKJ 1", "XI TKJ 2", "XI TSM 1", "XI TSM 2",
    "XII RPL 1", "XII RPL 2", "XII TKJ 1", "XII TKJ 2", "XII TSM 1", "XII TSM 2"
];

// Ambil kelas dari URL jika ada (Auto Select)
$kelasTerpilih = isset($_GET['kelas']) ? urldecode($_GET['kelas']) : '';
?>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h5 class="m-0 fw-bold text-dark">Tambah Jadwal Pelajaran</h5>
                            <a href="jadwal-pelajaran.php?kelas=<?= urlencode($kelasTerpilih) ?>" class="btn btn-sm btn-outline-secondary rounded-pill">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                        <div class="card-body p-4">
                            <form action="proses-jadwal.php" method="POST">
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Kelas</label>
                                        <select name="kelas" class="form-select bg-light" required>
                                            <option value="">-- Pilih Kelas --</option>
                                            <?php foreach ($daftarKelas as $kls): ?>
                                                <option value="<?= $kls ?>" <?= ($kls == $kelasTerpilih) ? 'selected' : '' ?>>
                                                    <?= $kls ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Hari</label>
                                        <select name="hari" class="form-select bg-light" required>
                                            <option value="">-- Pilih Hari --</option>
                                            <option value="Senin">Senin</option>
                                            <option value="Selasa">Selasa</option>
                                            <option value="Rabu">Rabu</option>
                                            <option value="Kamis">Kamis</option>
                                            <option value="Jumat">Jumat</option>
                                            <option value="Sabtu">Sabtu</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Mata Pelajaran</label>
                                        <input type="text" name="mapel" class="form-control" placeholder="Contoh: Matematika Wajib" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Guru Pengampu</label>
                                        <input type="text" name="guru" class="form-control" placeholder="Nama Guru..." required>
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Jam Mulai</label>
                                        <input type="time" name="jam_mulai" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Jam Selesai</label>
                                        <input type="time" name="jam_selesai" class="form-control" required>
                                    </div>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" name="simpan" class="btn btn-primary rounded-pill fw-bold">Simpan Jadwal</button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
<?php require_once "../template/footer.php"; ?>