<?php
session_start();
require_once "../config.php";
$title = "Edit Nilai - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM tbl_nilai WHERE id_nilai = '$id'");
$data = mysqli_fetch_assoc($query);

$daftarMapel = ["Matematika", "Bahasa Indonesia", "Bahasa Inggris", "Pemrograman Dasar", "Basis Data", "Desain Grafis", "Pendidikan Agama", "PKN"];
?>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h5 class="m-0 fw-bold text-warning"><i class="fas fa-edit me-2"></i>Edit Nilai Siswa</h5>
                            <a href="nilai-raport.php?kelas=<?= urlencode($data['kelas']) ?>" class="btn btn-sm btn-outline-secondary rounded-pill">Kembali</a>
                        </div>
                        <div class="card-body p-4">
                            <form action="proses-nilai.php" method="POST">
                                <input type="hidden" name="id_nilai" value="<?= $data['id_nilai'] ?>">
                                <input type="hidden" name="kelas" value="<?= $data['kelas'] ?>">

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Nama Siswa</label>
                                        <input type="text" name="nama_siswa" class="form-control" value="<?= $data['nama_siswa'] ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">NIS</label>
                                        <input type="text" name="nis" class="form-control" value="<?= $data['nis'] ?>" required>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label small fw-bold">Mata Pelajaran</label>
                                    <select name="mapel" class="form-select bg-light" required>
                                        <?php foreach ($daftarMapel as $mapel): ?>
                                            <option value="<?= $mapel ?>" <?= ($mapel == $data['mata_pelajaran']) ? 'selected' : '' ?>><?= $mapel ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <h6 class="fw-bold text-primary mb-3">Update Rincian Nilai</h6>
                                <div class="row mb-4">
                                    <div class="col-md-4">
                                        <label class="form-label small fw-bold">Nilai Tugas</label>
                                        <input type="number" name="tugas" class="form-control" min="0" max="100" value="<?= $data['nilai_tugas'] ?>" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-bold">Nilai UTS</label>
                                        <input type="number" name="uts" class="form-control" min="0" max="100" value="<?= $data['nilai_uts'] ?>" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-bold">Nilai UAS</label>
                                        <input type="number" name="uas" class="form-control" min="0" max="100" value="<?= $data['nilai_uas'] ?>" required>
                                    </div>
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