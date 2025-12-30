<?php
session_start();
if (!isset($_SESSION['ssLogin']))
    header("location:../auth/login.php");
require_once "../config.php";
$title = "Nilai & Rapor - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

// --- 1. DAFTAR 18 KELAS ---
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

// --- 2. LOGIKA PENENTUAN TAMPILAN ---
$kelasTerpilih = null;
if (isset($_GET['kelas'])) {
    $kelasTerpilih = mysqli_real_escape_string($koneksi, $_GET['kelas']);

    // REVISI DISINI: Menggunakan 'mata_pelajaran' bukan 'mapel'
    $query = "SELECT * FROM tbl_nilai WHERE kelas = '$kelasTerpilih' ORDER BY mata_pelajaran ASC, nama_siswa ASC";
    $result = mysqli_query($koneksi, $query);

    // DEBUGGING: Cek jika query error
    if (!$result) {
        die("Query Error: " . mysqli_error($koneksi));
    }
}
?>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-4">

            <?php if ($kelasTerpilih): ?>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h3 mb-0 text-gray-800 fw-bold">Nilai Kelas <?= htmlspecialchars($kelasTerpilih) ?></h1>
                        <p class="text-muted mb-0">Rekapitulasi nilai siswa.</p>
                    </div>
                    <div>
                        <a href="nilai-raport.php" class="btn btn-outline-secondary rounded-pill me-2">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <a href="tambah-nilai.php?kelas=<?= urlencode($kelasTerpilih) ?>"
                            class="btn btn-success rounded-pill shadow-sm">
                            <i class="fas fa-plus me-2"></i>Input Nilai
                        </a>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead class="bg-primary text-white">
                                    <tr>
                                        <th rowspan="2" class="text-center align-middle" width="5%">No</th>
                                        <th rowspan="2" class="align-middle">Nama Siswa / Mapel</th>
                                        <th colspan="3" class="text-center">Komponen Nilai</th>
                                        <th rowspan="2" class="text-center align-middle">Nilai Akhir</th>
                                        <th rowspan="2" class="text-center align-middle">Predikat</th>
                                        <th rowspan="2" class="text-center align-middle">Aksi</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center" width="10%">Tugas</th>
                                        <th class="text-center" width="10%">UTS</th>
                                        <th class="text-center" width="10%">UAS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($result) > 0): ?>
                                        <?php $no = 1;
                                        while ($row = mysqli_fetch_assoc($result)):
                                            $na = ($row['nilai_tugas'] + $row['nilai_uts'] + $row['nilai_uas']) / 3;
                                            $predikat = ($na >= 90) ? 'A' : (($na >= 80) ? 'B' : (($na >= 70) ? 'C' : 'D'));
                                            $warna = ($na < 70) ? 'text-danger fw-bold' : 'text-dark';
                                            ?>
                                            <tr>
                                                <td class="text-center"><?= $no++ ?></td>
                                                <td>
                                                    <div class="fw-bold text-dark"><?= $row['nama_siswa'] ?></div>
                                                    <small class="text-muted"><i
                                                            class="fas fa-book me-1"></i><?= $row['mata_pelajaran'] ?></small>
                                                    <div class="small text-secondary">NIS: <?= $row['nis'] ?></div>
                                                </td>
                                                <td class="text-center"><?= $row['nilai_tugas'] ?></td>
                                                <td class="text-center"><?= $row['nilai_uts'] ?></td>
                                                <td class="text-center"><?= $row['nilai_uas'] ?></td>
                                                <td class="text-center fs-5 <?= $warna ?>"><?= number_format($na, 1) ?></td>
                                                <td class="text-center">
                                                    <span
                                                        class="badge <?= ($predikat == 'D') ? 'bg-danger' : 'bg-success' ?> rounded-pill px-3">
                                                        <?= $predikat ?>
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <a href="edit-nilai.php?id=<?= $row['id_nilai'] ?>"
                                                        class="btn btn-sm btn-warning text-white rounded-circle" title="Edit">
                                                        <i class="fas fa-pen"></i>
                                                    </a>

                                                    <a href="proses-nilai.php?hapus_id=<?= $row['id_nilai'] ?>"
                                                        class="btn btn-sm btn-danger rounded-circle"
                                                        onclick="return confirm('Yakin hapus nilai ini?')" title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </td>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="8" class="text-center py-5 text-muted">
                                                <i class="fas fa-clipboard-list fa-3x mb-3 opacity-50"></i><br>
                                                Belum ada data nilai untuk kelas ini.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <?php else: ?>

                <div class="mb-4">
                    <h1 class="h3 mb-2 text-gray-800 fw-bold">Nilai & Rapor Siswa</h1>
                    <p class="text-muted">Pilih kelas untuk mengelola nilai siswa.</p>
                </div>

                <div class="row g-4">
                    <?php foreach ($daftarKelas as $kelas): ?>
                        <?php
                        if (strpos($kelas, 'X ') !== false) {
                            $borderClass = 'border-success';
                            $iconColor = 'text-success';
                        } elseif (strpos($kelas, 'XI ') !== false) {
                            $borderClass = 'border-primary';
                            $iconColor = 'text-primary';
                        } else {
                            $borderClass = 'border-warning';
                            $iconColor = 'text-warning';
                        }
                        ?>

                        <div class="col-xl-2 col-md-3 col-sm-6">
                            <a href="nilai-raport.php?kelas=<?= urlencode($kelas) ?>" class="text-decoration-none">
                                <div
                                    class="card h-100 border-0 shadow-sm hover-scale rounded-4 border-top border-4 <?= $borderClass ?>">
                                    <div class="card-body text-center py-4">
                                        <div class="mb-3">
                                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center"
                                                style="width: 60px; height: 60px;">
                                                <i class="fas fa-graduation-cap fa-2x <?= $iconColor ?>"></i>
                                            </div>
                                        </div>
                                        <h6 class="fw-bold text-dark mb-1"><?= $kelas ?></h6>
                                        <span class="small text-muted">Lihat Nilai <i
                                                class="fas fa-chevron-right ms-1"></i></span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>

            <?php endif; ?>

        </div>
    </main>

    <style>
        .hover-scale {
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .hover-scale:hover {
            transform: translateY(-5px);
            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
        }
    </style>

    <?php require_once "../template/footer.php"; ?>