<?php
session_start();

if (!isset($_SESSION['ssLogin'])) {
    header("location:../auth/login.php");
    exit;
}

require_once "../config.php";
$title = "Siswa - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

// --- 1. DAFTAR 18 KELAS ---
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

// --- 2. LOGIKA PENENTUAN TAMPILAN ---
$kelasTerpilih = null;
if (isset($_GET['kelas'])) {
    $kelasTerpilih = mysqli_real_escape_string($koneksi, urldecode($_GET['kelas']));

    // Query Siswa
    $querySiswa = mysqli_query($koneksi, "SELECT * FROM tbl_siswa WHERE kelas = '$kelasTerpilih' ORDER BY nama ASC");
}
?>

<style>
    /* Custom Styling */
    .breadcrumb-item a {
        text-decoration: none;
        color: #4e73df;
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
    }

    .card-header {
        background-color: #f8f9fc;
        border-bottom: 1px solid #e3e6f0;
        border-radius: 12px 12px 0 0 !important;
    }

    .table thead th {
        background-color: #f8f9fc;
        color: #4e73df;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.85rem;
        border-top: none;
    }

    .align-middle {
        vertical-align: middle !important;
    }

    .img-profile-table {
        object-fit: cover;
        border: 2px solid #e3e6f0;
        padding: 2px;
        transition: transform 0.2s;
    }

    .photo-trigger:hover .img-profile-table {
        transform: scale(1.1);
        border-color: #4e73df;
        cursor: pointer;
    }

    .badge-jurusan {
        background-color: #eaf2ff;
        color: #2e59d9;
        font-weight: 600;
        padding: 0.5em 0.8em;
        border-radius: 6px;
    }

    .btn-action {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all 0.2s;
    }

    .btn-action:hover {
        transform: translateY(-2px);
    }

    .btn-close-white-custom {
        filter: invert(1) grayscale(100%) brightness(200%);
    }

    .hover-scale {
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .hover-scale:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
        cursor: pointer;
    }
</style>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-4">

            <?php if ($kelasTerpilih): ?>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h2 mb-2 text-gray-800 fw-bold">Data Siswa Kelas <?= htmlspecialchars($kelasTerpilih) ?>
                        </h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                                <li class="breadcrumb-item"><a href="siswa.php">Kelas</a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    <?= htmlspecialchars($kelasTerpilih) ?></li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="siswa.php" class="btn btn-outline-secondary rounded-pill me-2 shadow-sm">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <a href="add-siswa.php?kelas=<?= urlencode($kelasTerpilih) ?>"
                            class="btn btn-primary rounded-pill shadow-sm">
                            <i class="fas fa-user-plus me-2"></i>Tambah Siswa
                        </a>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm rounded-4">
                    <div class="card-header py-3 bg-white d-flex align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-users me-2"></i>Daftar Siswa</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle" id="datatablesSimple">
                                <thead>
                                    <tr>
                                        <th width="5%">No</th>
                                        <th class="text-center">Foto</th>
                                        <th>NIS</th>
                                        <th>Nama Lengkap</th>
                                        <th class="text-center">L/P</th>
                                        <th>TTL</th>
                                        <th>Jurusan</th>
                                        <th>Alamat</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    // Cek apakah ada data siswa
                                    if (mysqli_num_rows($querySiswa) > 0) {
                                        while ($data = mysqli_fetch_array($querySiswa)) { ?>
                                            <tr>
                                                <td><span class="text-muted fw-bold"><?= $no++ ?></span></td>
                                                <td class="text-center">
                                                    <a href="#" class="photo-trigger" data-bs-toggle="modal"
                                                        data-bs-target="#photoModal"
                                                        data-bs-img-src="../asset/image/<?= $data['foto'] ?>">
                                                        <?php if (!empty($data['foto']) && file_exists("../asset/image/" . $data['foto'])): ?>
                                                            <img src="../asset/image/<?= $data['foto'] ?>"
                                                                class="rounded-circle img-profile-table shadow-sm" width="45px"
                                                                height="45px" alt="foto">
                                                        <?php else: ?>
                                                            <img src="../asset/image/default.png"
                                                                class="rounded-circle img-profile-table shadow-sm" width="45px"
                                                                height="45px" alt="default">
                                                        <?php endif; ?>
                                                    </a>
                                                </td>
                                                <td><span class="fw-bold text-dark"><?= $data['nis'] ?></span></td>
                                                <td>
                                                    <div class="fw-bold text-dark"><?= $data['nama'] ?></div>
                                                </td>
                                                <td class="text-center"><?= $data['gender'] ?? '-' ?></td>
                                                <td><?= $data['ttl'] ?></td> 
                                                <td><span class="badge-jurusan"><?= $data['jurusan'] ?></span></td>
                                                <td class="small text-muted text-truncate" style="max-width: 150px;">
                                                    <?= $data['alamat'] ?></td>
                                                <td class="text-center">
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <a href="edit-siswa.php?nis=<?= $data['nis'] ?>"
                                                            class="btn btn-warning btn-sm btn-action text-white shadow-sm"
                                                            title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                                                        <a href="hapus-siswa.php?nis=<?= $data['nis'] ?>&foto=<?= $data['foto'] ?>"
                                                            class="btn btn-danger btn-sm btn-action shadow-sm" title="Hapus"
                                                            onclick="return confirm('Yakin hapus data <?= $data['nama'] ?>?')"><i
                                                                class="fa-solid fa-trash-can"></i></a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php }
                                    } else { ?>
                                        <tr>
                                            <td colspan="8" class="text-center py-5 text-muted">
                                                <div class="d-flex flex-column align-items-center justify-content-center">
                                                    <i class="fas fa-user-slash fa-4x mb-3 text-gray-300"></i>
                                                    <h5 class="fw-bold text-gray-600">Belum ada data siswa</h5>
                                                    <p class="small mb-0">Silakan klik tombol "Tambah Siswa" untuk mengisi data
                                                        kelas <?= $kelasTerpilih ?>.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <?php else: ?>

                <div class="mb-4">
                    <h1 class="h3 mb-2 text-gray-800 fw-bold">Data Siswa</h1>
                    <p class="text-muted">Silakan pilih kelas untuk melihat daftar siswa.</p>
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
                            <a href="siswa.php?kelas=<?= urlencode($kelas) ?>" class="text-decoration-none">
                                <div
                                    class="card h-100 border-0 shadow-sm hover-scale rounded-4 border-top border-4 <?= $borderClass ?>">
                                    <div class="card-body text-center py-4">
                                        <div class="mb-3">
                                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center"
                                                style="width: 60px; height: 60px;">
                                                <i class="fas fa-user-graduate fa-2x <?= $iconColor ?>"></i>
                                            </div>
                                        </div>
                                        <h6 class="fw-bold text-dark mb-1"><?= $kelas ?></h6>
                                        <span class="small text-muted">Lihat Siswa <i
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

    <div class="modal fade" id="photoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-transparent border-0 shadow-none">
                <div class="modal-body p-0 text-center position-relative">
                    <button type="button"
                        class="btn-close btn-close-white-custom position-absolute top-0 end-0 m-3 z-index-3"
                        data-bs-dismiss="modal" aria-label="Close"></button>
                    <img src="" id="modalImagePreview" class="img-fluid rounded shadow-lg"
                        style="max-height: 90vh; object-fit: contain;" alt="Preview Foto Siswa">
                </div>
            </div>
        </div>
    </div>

    <?php require_once "../template/footer.php"; ?>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var photoModal = document.getElementById('photoModal');
            if (photoModal) {
                photoModal.addEventListener('show.bs.modal', function (event) {
                    var button = event.relatedTarget;
                    var imgSrc = button.getAttribute('data-bs-img-src');
                    var modalImage = document.getElementById('modalImagePreview');
                    modalImage.src = imgSrc;
                });
                photoModal.addEventListener('hidden.bs.modal', function (event) {
                    document.getElementById('modalImagePreview').src = '';
                });
            }
        });
    </script>