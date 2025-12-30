<?php
session_start();
require_once "../config.php";
$title = "Edit Absensi - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM tbl_absensi WHERE id_absensi = '$id'");
$data = mysqli_fetch_assoc($query);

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
                            <h5 class="m-0 fw-bold text-warning"><i class="fas fa-edit me-2"></i>Edit Data Absensi</h5>
                            <a href="absensi.php?kelas=<?= urlencode($data['kelas']) ?>" class="btn btn-sm btn-outline-secondary rounded-pill">Kembali</a>
                        </div>
                        <div class="card-body p-4">
                            <form action="proses-absensi.php" method="POST">
                                <input type="hidden" name="id_absensi" value="<?= $data['id_absensi'] ?>">

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Tanggal</label>
                                        <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal'] ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Kelas</label>
                                        <select name="kelas" class="form-select bg-light" required>
                                            <?php foreach ($daftarKelas as $kls): ?>
                                                <option value="<?= $kls ?>" <?= ($kls == $data['kelas']) ? 'selected' : '' ?>><?= $kls ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Nama Siswa</label>
                                    <input type="text" name="nama_siswa" class="form-control" value="<?= $data['nama_siswa'] ?>" required>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Status Kehadiran</label>
                                        <select name="status" class="form-select" required>
                                            <option value="Hadir" <?= ($data['status'] == 'Hadir') ? 'selected' : '' ?>>Hadir</option>
                                            <option value="Sakit" <?= ($data['status'] == 'Sakit') ? 'selected' : '' ?>>Sakit</option>
                                            <option value="Izin" <?= ($data['status'] == 'Izin') ? 'selected' : '' ?>>Izin</option>
                                            <option value="Alpha" <?= ($data['status'] == 'Alpha') ? 'selected' : '' ?>>Alpha</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Keterangan</label>
                                        <input type="text" name="keterangan" class="form-control" value="<?= $data['keterangan'] ?>">
                                    </div>
                                </div>

                                <div class="d-grid mt-4">
                                    <button type="submit" name="update" class="btn btn-warning text-white rounded-pill fw-bold">
                                        Update Data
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