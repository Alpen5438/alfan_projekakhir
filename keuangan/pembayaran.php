<?php
session_start();
if (!isset($_SESSION['ssLogin'])) {
    header("location:../auth/login.php");
    exit;
}

require_once "../config.php";
$title = "Pembayaran - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";
?>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-4">
            
            <div class="mb-4">
                <h1 class="h3 mb-2 text-gray-800 fw-bold">Menu Pembayaran</h1>
                <p class="text-muted">Pilih tingkat kelas untuk melihat data tagihan siswa.</p>
            </div>

            <div class="row g-4 justify-content-center">
                <?php 
                $tingkat = ['X', 'XI', 'XII'];
                foreach ($tingkat as $t): 
                    // Logika warna card
                    if($t == 'X') { $color = 'success'; $icon = 'fa-users'; }
                    elseif($t == 'XI') { $color = 'primary'; $icon = 'fa-user-graduate'; }
                    else { $color = 'warning'; $icon = 'fa-graduation-cap'; }
                ?>
                    <div class="col-md-4">
                        <a href="siswa-bayar.php?tingkat=<?= $t ?>" class="text-decoration-none">
                            <div class="card h-100 border-0 shadow-sm hover-scale rounded-4 border-top border-4 border-<?= $color ?>">
                                <div class="card-body text-center py-5">
                                    <div class="mb-4">
                                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                            <i class="fas <?= $icon ?> fa-3x text-<?= $color ?>"></i>
                                        </div>
                                    </div>
                                    <h2 class="fw-bold text-dark mb-1">Kelas <?= $t ?></h2>
                                    <p class="text-muted small mb-0">Kelola Pembayaran</p>
                                </div>
                                <div class="card-footer bg-white border-0 pb-4 text-center">
                                    <span class="btn btn-outline-<?= $color ?> rounded-pill px-4">Buka Data</span>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>
    </main>

<style>
    .hover-scale { transition: transform 0.2s; }
    .hover-scale:hover { transform: translateY(-5px); }
</style>

<?php require_once "../template/footer.php"; ?>