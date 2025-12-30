<?php
session_start();
require_once "../config.php";
$title = "Tambah Mapel - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

$tingkatTerpilih = isset($_GET['tingkat']) ? $_GET['tingkat'] : '';
?>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h5 class="m-0 fw-bold text-dark">Tambah Mata Pelajaran</h5>
                            <a href="pelajaran.php?tingkat=<?= $tingkatTerpilih ?>" class="btn btn-sm btn-outline-secondary rounded-pill"><i class="fas fa-arrow-left"></i> Kembali</a>
                        </div>
                        <div class="card-body p-4">
                            <form action="proses-pelajaran.php" method="POST">
                                
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Mata Pelajaran</label>
                                    <input type="text" name="mapel" class="form-control" placeholder="Contoh: Matematika Wajib" required>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Tingkat Kelas</label>
                                        <select name="tingkat" class="form-select bg-light" required>
                                            <option value="">-- Pilih --</option>
                                            <option value="X" <?= ($tingkatTerpilih == 'X') ? 'selected' : '' ?>>Kelas X</option>
                                            <option value="XI" <?= ($tingkatTerpilih == 'XI') ? 'selected' : '' ?>>Kelas XI</option>
                                            <option value="XII" <?= ($tingkatTerpilih == 'XII') ? 'selected' : '' ?>>Kelas XII</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Jurusan</label>
                                        <select name="jurusan" class="form-select" required>
                                            <option value="Umum">Umum (Semua Jurusan)</option>
                                            <option value="RPL">RPL</option>
                                            <option value="TKJ">TKJ</option>
                                            <option value="TSM">TSM</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label small fw-bold">Guru Pengampu</label>
                                    <input type="text" name="guru" class="form-control" placeholder="Nama Guru..." required>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" name="simpan" class="btn btn-primary rounded-pill fw-bold">Simpan Data</button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
<?php require_once "../template/footer.php"; ?>