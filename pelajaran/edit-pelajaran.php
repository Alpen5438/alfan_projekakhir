<?php
session_start();
require_once "../config.php";
$title = "Edit Mapel - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM tbl_pelajaran WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);
?>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h5 class="m-0 fw-bold text-warning">Edit Mata Pelajaran</h5>
                            <a href="pelajaran.php?tingkat=<?= $data['tingkat'] ?>" class="btn btn-sm btn-outline-secondary rounded-pill">Kembali</a>
                        </div>
                        <div class="card-body p-4">
                            <form action="proses-pelajaran.php" method="POST">
                                <input type="hidden" name="id" value="<?= $data['id'] ?>">

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Mata Pelajaran</label>
                                    <input type="text" name="mapel" class="form-control" value="<?= $data['mata_pelajaran'] ?>" required>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Tingkat Kelas</label>
                                        <select name="tingkat" class="form-select bg-light" required>
                                            <option value="X" <?= ($data['tingkat'] == 'X') ? 'selected' : '' ?>>Kelas X</option>
                                            <option value="XI" <?= ($data['tingkat'] == 'XI') ? 'selected' : '' ?>>Kelas XI</option>
                                            <option value="XII" <?= ($data['tingkat'] == 'XII') ? 'selected' : '' ?>>Kelas XII</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Jurusan</label>
                                        <select name="jurusan" class="form-select" required>
                                            <option value="Umum" <?= ($data['jurusan'] == 'Umum') ? 'selected' : '' ?>>Umum</option>
                                            <option value="RPL" <?= ($data['jurusan'] == 'RPL') ? 'selected' : '' ?>>RPL</option>
                                            <option value="TKJ" <?= ($data['jurusan'] == 'TKJ') ? 'selected' : '' ?>>TKJ</option>
                                            <option value="TSM" <?= ($data['jurusan'] == 'TSM') ? 'selected' : '' ?>>TSM</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label small fw-bold">Guru Pengampu</label>
                                    <input type="text" name="guru" class="form-control" value="<?= $data['guru_pengampu'] ?>" required>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" name="update" class="btn btn-warning text-white rounded-pill fw-bold">Update Data</button>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
<?php require_once "../template/footer.php"; ?>