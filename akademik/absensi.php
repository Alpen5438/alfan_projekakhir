<?php
session_start();
if (!isset($_SESSION['ssLogin']))
    header("location:../auth/login.php");
require_once "../config.php";
$title = "Absensi Siswa - SMK NU Kejajar";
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

    // Ambil data absensi berdasarkan kelas
    $query = "SELECT * FROM tbl_absensi WHERE kelas = '$kelasTerpilih' ORDER BY tanggal DESC, nama_siswa ASC";
    $result = mysqli_query($koneksi, $query);
}
?>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-4">

            <?php if ($kelasTerpilih): ?>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h3 mb-0 text-gray-800 fw-bold">Absensi Kelas <?= htmlspecialchars($kelasTerpilih) ?></h1>
                        <p class="text-muted mb-0">Rekap kehadiran siswa.</p>
                    </div>
                    <div>
                        <a href="absensi.php" class="btn btn-outline-secondary rounded-pill me-2">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <a href="tambah-absensi.php?kelas=<?= urlencode($kelasTerpilih) ?>"
                            class="btn btn-primary rounded-pill shadow-sm">
                            <i class="fas fa-plus me-2"></i>Input Absensi
                        </a>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Nama Siswa</th>
                                        <th class="text-center">Status Kehadiran</th>
                                        <th>Keterangan</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($result) > 0): ?>
                                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                            <tr>
                                                <td>
                                                    <i class="far fa-calendar-alt me-2 text-muted"></i>
                                                    <?= date('d M Y', strtotime($row['tanggal'])) ?>
                                                </td>
                                                <td class="fw-bold"><?= $row['nama_siswa'] ?></td>
                                                <td class="text-center">
                                                    <?php if ($row['status'] == 'Hadir'): ?>
                                                        <span
                                                            class="badge bg-success bg-opacity-10 text-success border border-success px-3 rounded-pill">Hadir</span>
                                                    <?php elseif ($row['status'] == 'Sakit'): ?>
                                                        <span
                                                            class="badge bg-warning bg-opacity-10 text-warning border border-warning px-3 rounded-pill">Sakit</span>
                                                    <?php elseif ($row['status'] == 'Izin'): ?>
                                                        <span
                                                            class="badge bg-info bg-opacity-10 text-info border border-info px-3 rounded-pill">Izin</span>
                                                    <?php else: ?>
                                                        <span
                                                            class="badge bg-danger bg-opacity-10 text-danger border border-danger px-3 rounded-pill">Alpha</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-muted small"><?= $row['keterangan'] ? $row['keterangan'] : '-' ?>
                                                </td>
                                                <td class="text-center">
                                                    <a href="edit-absensi.php?id=<?= $row['id_absensi'] ?>"
                                                        class="btn btn-sm btn-light text-warning rounded-circle" title="Edit">
                                                        <i class="fas fa-pen"></i>
                                                    </a>

                                                    <a href="proses-absensi.php?hapus_id=<?= $row['id_absensi'] ?>"
                                                        class="btn btn-sm btn-light text-danger rounded-circle"
                                                        onclick="return confirm('Yakin hapus data absensi ini?')" title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted">
                                                <i class="fas fa-user-clock fa-3x mb-3 opacity-50"></i><br>
                                                Belum ada data absensi untuk kelas ini.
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
                    <h1 class="h3 mb-2 text-gray-800 fw-bold">Absensi Siswa</h1>
                    <p class="text-muted">Pilih kelas untuk melihat rekap kehadiran.</p>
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
                            <a href="absensi.php?kelas=<?= urlencode($kelas) ?>" class="text-decoration-none">
                                <div
                                    class="card h-100 border-0 shadow-sm hover-scale rounded-4 border-top border-4 <?= $borderClass ?>">
                                    <div class="card-body text-center py-4">
                                        <div class="mb-3">
                                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center"
                                                style="width: 60px; height: 60px;">
                                                <i class="fas fa-clipboard-user fa-2x <?= $iconColor ?>"></i>
                                            </div>
                                        </div>
                                        <h6 class="fw-bold text-dark mb-1"><?= $kelas ?></h6>
                                        <span class="small text-muted">Lihat Absensi <i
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