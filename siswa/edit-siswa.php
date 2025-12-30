<?php
session_start();
require_once "../config.php";
$title = "Edit Siswa - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

$nis = $_GET['nis'];
$query = mysqli_query($koneksi, "SELECT * FROM tbl_siswa WHERE nis = '$nis'");
$data = mysqli_fetch_assoc($query);

// Daftar Kelas & Jurusan
$daftarKelas = [
    "X RPL 1",
    "X RPL 2",
    "X TKJ 1",
    "X TKJ 2",
    "X TSM 1",
    "X TSM 2",
    "XI RPL 1",
    "XI RPL 2",
    "XI TKJ 1",
    "XI TKJ 2",
    "XI TSM 1",
    "XI TSM 2",
    "XII RPL 1",
    "XII RPL 2",
    "XII TKJ 1",
    "XII TKJ 2",
    "XII TSM 1",
    "XII TSM 2"
];
$daftarJurusan = ["RPL", "TKJ", "TSM"];
?>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h5 class="m-0 fw-bold text-warning"><i class="fas fa-edit me-2"></i>Edit Data Siswa</h5>
                            <a href="siswa.php?kelas=<?= urlencode($data['kelas']) ?>"
                                class="btn btn-sm btn-outline-secondary rounded-pill">Kembali</a>
                        </div>
                        <div class="card-body p-4">
                            <form action="proses-siswa.php" method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="nis_lama" value="<?= $data['nis'] ?>">
                                <input type="hidden" name="foto_lama" value="<?= $data['foto'] ?>">

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">NIS</label>
                                        <input type="text" name="nis" class="form-control" value="<?= $data['nis'] ?>"
                                            readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Nama Lengkap</label>
                                        <input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?>"
                                            required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">TTL</label>
                                        <input type="text" name="ttl" class="form-control" value="<?= $data['ttl'] ?>"
                                            required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Kelas</label>
                                        <select name="kelas" class="form-select bg-light" required>
                                            <?php foreach ($daftarKelas as $kls): ?>
                                                <option value="<?= $kls ?>" <?= ($kls == $data['kelas']) ? 'selected' : '' ?>>
                                                    <?= $kls ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Jurusan</label>
                                        <select name="jurusan" class="form-select bg-light" required>
                                            <?php foreach ($daftarJurusan as $jrs): ?>
                                                <option value="<?= $jrs ?>" <?= ($jrs == $data['jurusan']) ? 'selected' : '' ?>><?= $jrs ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Jenis Kelamin</label>
                                    <div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="gender" id="L" value="L"
                                                <?= ($data['gender'] == 'L') ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="L">Laki-laki</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="gender" id="P" value="P"
                                                <?= ($data['gender'] == 'P') ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="P">Perempuan</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Alamat</label>
                                    <textarea name="alamat" class="form-control"
                                        rows="3"><?= $data['alamat'] ?></textarea>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label small fw-bold">Foto Siswa</label>
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <img src="../asset/image/<?= $data['foto'] ?>" alt="Foto Lama" width="50"
                                            class="rounded border">
                                        <span class="small text-muted">Foto saat ini</span>
                                    </div>
                                    <input type="file" name="foto" class="form-control" accept="image/*">
                                    <div class="form-text text-muted">Upload jika ingin mengganti foto.</div>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" name="update"
                                        class="btn btn-warning text-white rounded-pill fw-bold">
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