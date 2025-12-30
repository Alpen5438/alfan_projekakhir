<?php
session_start();

if (!isset($_SESSION["ssLogin"])) {
    header("location:../auth/login.php");
    exit;
}

require_once "config.php";

$title = "Dashboard - SMK NU Kejajar";
require_once "template/header.php";
require_once "template/navbar.php";
require_once "template/sidebar.php";

$querySiswa = mysqli_query($koneksi, "SELECT * FROM tbl_siswa ");
$jmlSiswa = mysqli_num_rows($querySiswa);

$queryGuru = mysqli_query($koneksi, "SELECT * FROM tbl_guru ");
$jmlGuru = mysqli_num_rows($queryGuru);

// Hapus query lulus ujian karena card diganti
// $lulusUjian = mysqli_query($koneksi, "SELECT * FROM tbl_ujian WHERE hasil_ujian = 'LULUS' ");
// $jmlLulus = mysqli_num_rows($lulusUjian);

$gagalUjian = mysqli_query($koneksi, "SELECT * FROM tbl_ujian WHERE hasil_ujian = 'GAGAL' ");
$jmlGagal = mysqli_num_rows($gagalUjian);

// Tambahan: Query untuk jumlah buku (dari modifikasi sebelumnya)
$queryBuku = mysqli_query($koneksi, "SELECT * FROM tbl_buku ");
$jmlBuku = mysqli_num_rows($queryBuku);

// Tambahan: Query untuk jumlah user
$queryUser = mysqli_query($koneksi, "SELECT * FROM tbl_user ");
$jmlUser = mysqli_num_rows($queryUser);

// ================== DATA GRAFIK SISWA PER KELAS ==================
$queryGrafik = mysqli_query($koneksi, "
    SELECT kelas, COUNT(*) as total 
    FROM tbl_siswa 
    GROUP BY kelas 
    ORDER BY kelas ASC
");

$kelas = [];
$totalSiswa = [];

while ($row = mysqli_fetch_assoc($queryGrafik)) {
    $kelas[] = $row['kelas'];
    $totalSiswa[] = $row['total'];
}

// Hapus array nis dan total karena grafik lulus ujian dihapus
// $nis = array();
// $total = array();
// while ($data = mysqli_fetch_array($lulusUjian)) {
//     $nis[] = $data['nis'];
//     $total[] = $data['total_nilai'];
// }
?>
<style>
    .card-dashboard {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
        position: relative;
    }

    .card-dashboard:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .card-dashboard .card-body {
        z-index: 2;
        position: relative;
    }

    .bg-gradient-primary {
        background: linear-gradient(45deg, #4e73df, #224abe);
    }

    .bg-gradient-warning {
        background: linear-gradient(45deg, #f6c23e, #dda20a);
    }

    .bg-gradient-success {
        background: linear-gradient(45deg, #1cc88a, #13855c);
    }

    .bg-gradient-danger {
        background: linear-gradient(45deg, #e74a3b, #be2617);
    }

    .bg-gradient-info {
        background: linear-gradient(45deg, #17a2b8, #117a8b);
    }

    /* Untuk card buku */
    .bg-gradient-secondary {
        background: linear-gradient(45deg, #6c757d, #495057);
    }

    /* Tambahan untuk card user */

    .icon-bg {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 4rem;
        opacity: 0.2;
        z-index: 1;
        color: #fff;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 700;
    }
</style>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4">
            <h1 class="mt-4">Dashboard</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Home</li>
            </ol>

            <div class="row">
                <div class="col-xl-3 col-md-6">
                    <div class="card card-dashboard bg-gradient-primary text-white mb-4">
                        <div class="card-body">
                            <h5 class="card-title text-uppercase font-weight-bold font-size-sm">Jumlah Siswa</h5>
                            <div class="stat-number"><?= $jmlSiswa ?> <span class="fs-6 font-weight-normal">Orang</span>
                            </div>
                            <i class="fas fa-user-graduate icon-bg"></i>
                        </div>
                        <div
                            class="card-footer d-flex align-items-center justify-content-between border-0 bg-transparent">
                            <a class="small text-white stretched-link text-decoration-none" href="siswa/siswa.php">View
                                Details</a>
                            <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card card-dashboard bg-gradient-warning text-white mb-4">
                        <div class="card-body">
                            <h5 class="card-title text-uppercase font-weight-bold font-size-sm">Jumlah Guru</h5>
                            <div class="stat-number"><?= $jmlGuru ?> <span class="fs-6 font-weight-normal">Orang</span>
                            </div>
                            <i class="fas fa-chalkboard-teacher icon-bg"></i>
                        </div>
                        <div
                            class="card-footer d-flex align-items-center justify-content-between border-0 bg-transparent">
                            <a class="small text-white stretched-link text-decoration-none" href="guru/guru.php">View
                                Details</a>
                            <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                        </div>
                    </div>
                </div>

                <!-- Card yang diubah: Dari Lulus Ujian menjadi Jumlah User -->
                <div class="col-xl-3 col-md-6">
                    <div class="card card-dashboard bg-gradient-secondary text-white mb-4">
                        <!-- Warna diubah ke secondary -->
                        <div class="card-body">
                            <h5 class="card-title text-uppercase font-weight-bold font-size-sm">Jumlah User</h5>
                            <div class="stat-number"><?= $jmlUser ?> <span class="fs-6 font-weight-normal">Orang</span>
                            </div>
                            <i class="fas fa-users icon-bg"></i> <!-- Ikon diubah -->
                        </div>
                        <div
                            class="card-footer d-flex align-items-center justify-content-between border-0 bg-transparent">
                            <a class="small text-white stretched-link text-decoration-none" href="user/user.php">View
                                Details</a> <!-- Link diubah -->
                            <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                        </div>
                    </div>
                </div>

                <!-- Card Jumlah Buku (dari modifikasi sebelumnya) -->
                <div class="col-xl-3 col-md-6">
                    <div class="card card-dashboard bg-gradient-info text-white mb-4">
                        <div class="card-body">
                            <h5 class="card-title text-uppercase font-weight-bold font-size-sm">Jumlah Buku</h5>
                            <div class="stat-number"><?= $jmlBuku ?> <span class="fs-6 font-weight-normal">Buku</span>
                            </div>
                            <i class="fas fa-book icon-bg"></i>
                        </div>
                        <div
                            class="card-footer d-flex align-items-center justify-content-between border-0 bg-transparent">
                            <a class="small text-white stretched-link text-decoration-none"
                                href="perpustakaan/perpustakaan.php">View Details</a>
                            <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-lg-12">
                    <div class="card shadow-sm border-0 rounded-4 mb-4">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 fw-bold text-primary">
                                <i class="fas fa-chart-bar me-2"></i>Grafik Jumlah Siswa per Kelas
                            </h6>
                        </div>
                        <div class="card-body">
                            <canvas id="grafikSiswa" height="100"></canvas>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Bagian grafik dihapus karena data lulus ujian tidak lagi ada -->
            <!-- Jika ingin grafik baru, tambahkan di sini -->
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const ctx = document.getElementById('grafikSiswa').getContext('2d');

            const kelas = <?= json_encode($kelas); ?>;
            const total = <?= json_encode($totalSiswa); ?>;

            const grafikSiswa = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: kelas,
                    datasets: [{
                        label: 'Jumlah Siswa',
                        data: total,
                        backgroundColor: '#4e73df',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return context.raw + ' siswa';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 5
                            }
                        }
                    },
                    // 👉 KLIK BAR KE HALAMAN SISWA
                    onClick: function (evt, elements) {
                        if (elements.length > 0) {
                            const index = elements[0].index;
                            const kelasDipilih = kelas[index];
                            window.location.href = "siswa/siswa.php?kelas=" + encodeURIComponent(kelasDipilih);
                        }
                    }
                }
            });
        });
    </script>

    <!-- Script Chart.js dihapus karena grafik dihapus -->
    <!-- Jika perlu grafik baru, tambahkan script di sini -->
    
    <?php
    require_once "template/footer.php";
    ?>