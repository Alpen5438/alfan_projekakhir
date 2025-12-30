<?php
session_start();
if (!isset($_SESSION['ssLogin']))
    header("location:../auth/login.php");
require_once "../config.php";
$title = "Jadwal Pelajaran - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

// --- 1. DAFTAR 18 KELAS (Sesuaikan nama kelas dengan database kamu) ---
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

    // Query khusus untuk kelas yang dipilih
    $query = "SELECT * FROM tbl_jadwal 
              WHERE kelas = '$kelasTerpilih' 
              ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'), jam_mulai ASC";
    $result = mysqli_query($koneksi, $query);
}
?>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-4">

            <?php if ($kelasTerpilih): ?>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h3 mb-0 text-gray-800 fw-bold">Jadwal Kelas <?= htmlspecialchars($kelasTerpilih) ?></h1>
                        <p class="text-muted mb-0">Daftar mata pelajaran aktif.</p>
                    </div>
                    <div>
                        <a href="jadwal-pelajaran.php" class="btn btn-outline-secondary rounded-pill me-2">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <a href="tambah-jadwal.php?kelas=<?= urlencode($kelasTerpilih) ?>"
                            class="btn btn-primary rounded-pill shadow-sm">
                            <i class="fas fa-plus me-2"></i>Tambah Jadwal
                        </a>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Hari</th>
                                        <th>Jam</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Guru Pengampu</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($result) > 0): ?>
                                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                            <tr>
                                                <td>
                                                    <?php
                                                    $warnaHari = ($row['hari'] == 'Senin') ? 'bg-primary' : (($row['hari'] == 'Jumat') ? 'bg-success' : 'bg-info');
                                                    ?>
                                                    <span class="badge <?= $warnaHari ?> text-white"><?= $row['hari'] ?></span>
                                                </td>
                                                <td><?= date('H:i', strtotime($row['jam_mulai'])) ?> -
                                                    <?= date('H:i', strtotime($row['jam_selesai'])) ?>
                                                </td>
                                                <td class="fw-bold"><?= $row['mata_pelajaran'] ?></td>
                                                <td><?= $row['guru_pengampu'] ?></td>
                                                <td class="text-center">
                                                    <a href="edit-jadwal.php?id=<?= $row['id_jadwal'] ?>"
                                                        class="btn btn-sm btn-warning text-white" title="Edit">
                                                        <i class="fas fa-pen"></i>
                                                    </a>

                                                    <a href="proses-jadwal.php?hapus_id=<?= $row['id_jadwal'] ?>"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Yakin hapus jadwal ini?')" title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted">
                                                <i class="fas fa-calendar-times fa-3x mb-3"></i><br>
                                                Belum ada jadwal untuk kelas ini.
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
                    <h1 class="h3 mb-2 text-gray-800 fw-bold">Jadwal Pelajaran</h1>
                    <p class="text-muted">Silakan pilih kelas untuk melihat jadwal.</p>
                </div>

                <div class="row g-4">
                    <?php foreach ($daftarKelas as $kelas): ?>
                        <?php
                        if (strpos($kelas, 'X ') !== false)
                            $borderClass = 'border-success'; // Kelas 10 Hijau
                        elseif (strpos($kelas, 'XI ') !== false)
                            $borderClass = 'border-primary'; // Kelas 11 Biru
                        else
                            $borderClass = 'border-warning'; // Kelas 12 Kuning/Oranye
                        ?>

                        <div class="col-xl-2 col-md-3 col-sm-6">
                            <a href="jadwal-pelajaran.php?kelas=<?= urlencode($kelas) ?>" class="text-decoration-none">
                                <div
                                    class="card h-100 border-0 shadow-sm hover-scale rounded-4 border-start border-4 <?= $borderClass ?>">
                                    <div class="card-body text-center py-4">
                                        <div class="mb-3">
                                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center"
                                                style="width: 60px; height: 60px;">
                                                <i class="fas fa-users fa-2x text-secondary"></i>
                                            </div>
                                        </div>
                                        <h6 class="fw-bold text-dark mb-1"><?= $kelas ?></h6>
                                        <span class="small text-muted">Lihat Jadwal <i
                                                class="fas fa-arrow-right ms-1"></i></span>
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
            transition: transform 0.2s;
        }

        .hover-scale:hover {
            transform: translateY(-5px);
            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
        }
    </style>

    <?php require_once "../template/footer.php"; ?>