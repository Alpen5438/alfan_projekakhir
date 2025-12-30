<?php
session_start();
require_once "../config.php";
$title = "Tambah Siswa - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

// Ambil data kelas dari URL jika ada
$kelasTerpilih = isset($_GET['kelas']) ? urldecode($_GET['kelas']) : '';

// Daftar Kelas
$daftarKelas = [
    "X RPL 1",
    "X RPL 2",
    "X AKL",
    "X MPLB",
    "X TSM 1",
    "X TSM 2",
    "XI RPL 1",
    "XI RPL 2",
    "XI AKL",
    "XI MPLB",
    "XI TSM 1",
    "XI TSM 2",
    "XII RPL 1",
    "XII RPL 2",
    "XII AKL",
    "XII MPLB",
    "XII TSM 1",
    "XII TSM 2"
];

// Daftar Jurusan
$daftarJurusan = ["RPL", "MPLB", "AKL", "TSM"];
?>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h5 class="m-0 fw-bold text-dark">Tambah Siswa Baru</h5>
                            <a href="siswa.php?kelas=<?= urlencode($kelasTerpilih) ?>"
                                class="btn btn-sm btn-outline-secondary rounded-pill">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                        <div class="card-body p-4">
                            <form action="proses-siswa.php" method="POST" enctype="multipart/form-data">

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">NIS <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="nis" class="form-control" required
                                            placeholder="Nomor Induk Siswa" maxlength="20">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Nama Lengkap <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="nama" class="form-control" required
                                            placeholder="Nama Siswa">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">TTL (Tempat, Tanggal Lahir)</label>
                                        <input type="text" name="ttl" class="form-control"
                                            placeholder="Contoh: Wonosobo, 20 Agustus 2005" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Kelas <span
                                                class="text-danger">*</span></label>
                                        <select name="kelas" class="form-select bg-light" required>
                                            <option value="">-- Pilih Kelas --</option>
                                            <?php foreach ($daftarKelas as $kls): ?>
                                                <option value="<?= $kls ?>" <?= ($kls == $kelasTerpilih) ? 'selected' : '' ?>>
                                                    <?= $kls ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Jurusan <span
                                                class="text-danger">*</span></label>
                                        <select name="jurusan" class="form-select bg-light" required>
                                            <option value="">-- Pilih Jurusan --</option>
                                            <?php foreach ($daftarJurusan as $jrs): ?>
                                                <option value="<?= $jrs ?>"><?= $jrs ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Jenis Kelamin</label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="gender" id="L" value="L"
                                                checked>
                                            <label class="form-check-label" for="L">Laki-laki</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="gender" id="P" value="P">
                                            <label class="form-check-label" for="P">Perempuan</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Alamat</label>
                                    <textarea name="alamat" class="form-control" rows="3"
                                        placeholder="Alamat lengkap..."></textarea>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label small fw-bold">Foto Siswa</label>
                                    <input type="file" name="foto" class="form-control" accept="image/*">
                                    <div class="form-text text-muted">Format: jpg, jpeg, png. Maksimal 1MB.</div>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" name="simpan" class="btn btn-primary rounded-pill fw-bold">
                                        <i class="fas fa-save me-2"></i> Simpan Data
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