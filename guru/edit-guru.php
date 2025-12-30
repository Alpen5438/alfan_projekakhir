<?php
session_start();
require_once "../config.php";
$title = "Edit Guru - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM tbl_guru WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);
?>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h5 class="m-0 fw-bold text-warning">Edit Data Guru</h5>
                            <a href="guru.php" class="btn btn-sm btn-outline-secondary rounded-pill">Kembali</a>
                        </div>
                        <div class="card-body p-4">
                            <form action="proses-guru.php" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="id" value="<?= $data['id'] ?>">
                                <input type="hidden" name="foto_lama" value="<?= $data['foto'] ?>">

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">NIP</label>
                                        <input type="text" name="nip" class="form-control" value="<?= $data['nip'] ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Nama Lengkap</label>
                                        <input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?>" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Jabatan</label>
                                    <input type="text" name="jabatan" class="form-control" value="<?= $data['jabatan'] ?>" required>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Telepon</label>
                                        <input type="text" name="telepon" class="form-control" value="<?= $data['telepon'] ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Agama</label>
                                        <select name="agama" class="form-select" required>
                                            <option value="Islam" <?= ($data['agama'] == 'Islam') ? 'selected' : '' ?>>Islam</option>
                                            <option value="Kristen" <?= ($data['agama'] == 'Kristen') ? 'selected' : '' ?>>Kristen</option>
                                            <option value="Katolik" <?= ($data['agama'] == 'Katolik') ? 'selected' : '' ?>>Katolik</option>
                                            <option value="Hindu" <?= ($data['agama'] == 'Hindu') ? 'selected' : '' ?>>Hindu</option>
                                            <option value="Buddha" <?= ($data['agama'] == 'Buddha') ? 'selected' : '' ?>>Buddha</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Alamat</label>
                                    <textarea name="alamat" class="form-control" rows="3" required><?= $data['alamat'] ?></textarea>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label small fw-bold">Foto</label><br>
                                    <img src="../asset/image/<?= $data['foto'] ?>" width="60" class="mb-2 rounded">
                                    <input type="file" name="foto" class="form-control" accept="image/*">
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