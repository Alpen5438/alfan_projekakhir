<?php
session_start();

// Cek Login & Cek Apakah Admin
if (!isset($_SESSION["ssLogin"])) {
    header("location: ../auth/login.php");
    exit;
}

require_once "../config.php";
$title = "Manajemen User - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

// Tampilkan semua user dari tbl_user
$queryUser = mysqli_query($koneksi, "SELECT * FROM tbl_user ORDER BY id DESC");
?>

<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #007bff 0%, #6f42c1 100%);
    }

    .transition-all {
        transition: all 0.3s ease;
    }

    .transition-all:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
    }

    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.1);
        transform: scale(1.01);
    }

    .badge {
        font-size: 0.85em;
    }

    /* Efek blur pada background saat modal terbuka */
    .modal-backdrop {
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
        /* Untuk Safari */
        background-color: rgba(0, 0, 0, 0.5);
        /* Fallback jika blur tidak didukung */
    }
</style>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4">
            <h1 class="mt-4">Manajemen User</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item active">User</li>
            </ol>
            <div class="card shadow-lg rounded-4 border-0 mb-4">
                <div class="card-header bg-gradient-primary text-white py-3 rounded-top-4">
                    <h6 class="m-0 fw-bold"><i class="fas fa-users-cog me-2"></i>Daftar Akun Terdaftar</h6>
                </div>
                <div class="card-body bg-light p-4 rounded-bottom-4">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped table-sm align-middle" id="datatablesSimple">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">Foto</th>
                                    <th>Username</th>
                                    <th>Nama Lengkap</th>
                                    <th>Status (Jabatan)</th>
                                    <th>Alamat</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                while ($data = mysqli_fetch_assoc($queryUser)): ?>
                                    <tr class="transition-all">
                                        <td class="text-center fw-bold"><?= $no++ ?></td>
                                        <td class="text-center">
                                            <a href="#" class="photo-trigger" data-bs-toggle="modal"
                                                data-bs-target="#photoModal"
                                                data-bs-img-src="../asset/image/<?= $data['foto'] ?>">
                                                <img src="../asset/image/<?= $data['foto'] ?>" alt="user" width="50"
                                                    height="50" class="rounded-circle border shadow-sm photo-zoom"
                                                    style="object-fit: cover;">
                                            </a>
                                        </td>
                                        <td class="fw-bold text-primary"><?= $data['username'] ?></td>
                                        <td class="text-dark"><?= $data['nama'] ?></td>
                                        <td>
                                            <?php
                                            // Badge warna-warni berdasarkan jabatan dengan efek shadow
                                            if ($data['jabatan'] == 'Admin')
                                                $badge = 'bg-danger';
                                            elseif ($data['jabatan'] == 'Guru')
                                                $badge = 'bg-warning text-dark';
                                            else
                                                $badge = 'bg-success';
                                            ?>
                                            <span
                                                class="badge <?= $badge ?> rounded-pill px-3 py-2 shadow-sm fw-bold"><?= $data['jabatan'] ?></span>
                                        </td>
                                        <td class="small text-muted"><?= $data['alamat'] ?></td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center align-items-center gap-2 py-1">
                                                <a href="edit-user.php?id=<?= $data['id'] ?>"
                                                    class="btn btn-sm btn-warning text-white rounded-pill shadow-sm transition-all"
                                                    title="Edit">
                                                    <i class="fas fa-pen"></i>
                                                </a>
                                                <a href="hapus-user.php?id=<?= $data['id'] ?>&foto=<?= $data['foto'] ?>"
                                                    class="btn btn-sm btn-danger rounded-pill shadow-sm transition-all"
                                                    title="Hapus" onclick="return confirm('Hapus user ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal untuk Foto (Mirip Data Guru) -->
    <div class="modal fade" id="photoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-transparent border-0 shadow-none">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-index-3"
                    data-bs-dismiss="modal" aria-label="Close" style="filter: invert(1); z-index: 1056;"></button>
                <div class="modal-body p-0 text-center">
                    <img src="" id="modalImagePreview" class="img-fluid rounded shadow-lg"
                        style="max-height: 80vh; object-fit: contain; border: 4px solid white;">
                </div>
            </div>
        </div>
    </div>

    <!-- Script untuk Modal -->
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

    <!-- Style Tambahan (Tambahkan ke <style> yang Sudah Ada) -->
    <style>
        .modal-backdrop.show {
            backdrop-filter: blur(5px);
            background-color: rgba(0, 0, 0, 0.7);
            opacity: 1 !important;
        }

        .photo-zoom {
            transition: transform 0.2s;
        }

        .photo-zoom:hover {
            transform: scale(1.1);
        }
    </style>
    <?php require_once "../template/footer.php"; ?>