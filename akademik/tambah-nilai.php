<?php
session_start();
require_once "../config.php";
$title = "Input Nilai - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

// Ambil kelas dari URL
$kelasTerpilih = isset($_GET['kelas']) ? urldecode($_GET['kelas']) : '';

// Daftar Mapel (Bisa disesuaikan atau ambil dari database jika ada tabel mapel)
$daftarMapel = [
    "Matematika", "Bahasa Indonesia", "Bahasa Inggris", 
    "Pemrograman Dasar", "Basis Data", "Desain Grafis", 
    "Pendidikan Agama", "PKN"
];
?>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h5 class="m-0 fw-bold text-dark">Input Nilai Siswa</h5>
                            <a href="nilai-raport.php?kelas=<?= urlencode($kelasTerpilih) ?>" class="btn btn-sm btn-outline-secondary rounded-pill">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                        <div class="card-body p-4">
                            <form action="proses-nilai.php" method="POST">
                                <input type="hidden" name="kelas" value="<?= $kelasTerpilih ?>">

                                <div class="alert alert-info py-2 small fw-bold">
                                    <i class="fas fa-info-circle me-1"></i> Menginput nilai untuk kelas: <?= $kelasTerpilih ?>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Nama Siswa</label>
                                        <input type="text" name="nama_siswa" class="form-control" required placeholder="Nama Lengkap...">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">NIS</label>
                                        <input type="text" name="nis" class="form-control" required placeholder="Nomor Induk...">
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label small fw-bold">Mata Pelajaran</label>
                                    <select name="mapel" class="form-select bg-light" required>
                                        <option value="">-- Pilih Mapel --</option>
                                        <?php foreach ($daftarMapel as $mapel): ?>
                                            <option value="<?= $mapel ?>"><?= $mapel ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <h6 class="fw-bold text-primary mb-3">Rincian Nilai</h6>
                                <div class="row mb-4">
                                    <div class="col-md-4">
                                        <label class="form-label small fw-bold">Nilai Tugas</label>
                                        <input type="number" name="tugas" class="form-control" min="0" max="100" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-bold">Nilai UTS</label>
                                        <input type="number" name="uts" class="form-control" min="0" max="100" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-bold">Nilai UAS</label>
                                        <input type="number" name="uas" class="form-control" min="0" max="100" required>
                                    </div>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" name="simpan" class="btn btn-success rounded-pill fw-bold">
                                        <i class="fas fa-save me-2"></i> Simpan Nilai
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