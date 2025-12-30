<?php
// Mendapatkan nama file saat ini untuk class 'active'
$current_page = basename($_SERVER['PHP_SELF']);
?>

<style>
    /* Custom CSS untuk mempercantik */
    #sidenavAccordion {
        background-color: #f8f9fa;
        /* Warna background yang lebih bersih */
        border-right: 1px solid #e3e6f0;
    }

    .sb-sidenav-menu .nav-link {
        margin: 4px 12px;
        /* Memberi jarak antar menu */
        border-radius: 8px;
        /* Sudut melengkung agar modern */
        transition: all 0.3s ease;
        /* Efek transisi halus */
        font-weight: 500;
        color: #5a5c69;
    }

    .sb-sidenav-menu .nav-link:hover {
        background-color: #e9ecef;
        /* Warna saat mouse menempel */
        color: #4e73df;
        /* Warna teks saat hover */
        transform: translateX(5px);
        /* Efek sedikit bergeser ke kanan */
    }

    .sb-sidenav-menu .nav-link.active {
        background-color: #4e73df !important;
        /* Warna biru untuk menu aktif */
        color: #fff !important;
        box-shadow: 0 4px 12px rgba(78, 115, 223, 0.25);
    }

    .sb-sidenav-menu .nav-link.active .sb-nav-link-icon {
        color: #fff !important;
    }

    .sb-nav-link-icon {
        width: 1.5rem;
        text-align: center;
        margin-right: 10px;
        transition: color 0.3s ease;
    }

    .sb-sidenav-menu-heading {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05rem;
        color: #b7b9cc !important;
        padding-left: 20px !important;
    }

    .sb-sidenav-footer {
        background-color: #f1f3f9 !important;
        border-top: 1px solid #e3e6f0 !important;
        color: #5a5c69 !important;
    }
</style>

<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion bg-light" id="sidenavAccordion">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <div class="sb-sidenav-menu-heading">Home</div>
                    <a class="nav-link <?= $current_page == 'index.php' ? 'active' : '' ?>"
                        href="<?= $main_url ?>index.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                        Dashboard
                    </a>
                    <hr class="mx-3 my-2">
                    <div class="sb-sidenav-menu-heading">Admin</div>
                    <a class="nav-link <?= $current_page == 'user.php' ? 'active' : '' ?> "
                        href="<?= $main_url ?>user/user.php">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-user"></i></div>
                        User
                    </a>
                    <hr class="mx-3 my-2">
                    <div class="sb-sidenav-menu-heading">Data</div>
                    <a class="nav-link <?= $current_page == 'siswa.php' ? 'active' : '' ?> "
                        href="<?= $main_url ?>siswa/siswa.php">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-users"></i></div>
                        Siswa
                    </a>
                    <a class="nav-link <?= $current_page == 'guru.php' ? 'active' : '' ?> "
                        href="<?= $main_url ?>guru/guru.php">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-person-chalkboard"></i></div>
                        Guru
                    </a>
                    <a class="nav-link <?= $current_page == 'ujian.php' ? 'active' : '' ?> "
                        href="<?= $main_url ?>ujian/ujian.php">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-user-graduate"></i></div>
                        Ujian
                    </a>
                    <hr class="mx-3 my-2">
                    <div class="sb-sidenav-menu-heading">Akademik</div>
                    <a class="nav-link <?= $current_page == 'pelajaran.php' ? 'active' : '' ?> "
                        href="<?= $main_url ?>pelajaran/pelajaran.php">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-book"></i></div>
                        Mata Pelajaran
                    </a>
                    <a class="nav-link <?= $current_page == 'jadwal-pelajaran.php' ? 'active' : '' ?>"
                        href="<?= $main_url ?>akademik/jadwal-pelajaran.php">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-calendar-alt"></i></div>
                        Jadwal Pelajaran
                    </a>
                    <a class="nav-link <?= $current_page == 'nilai.php' ? 'active' : '' ?>"
                        href="<?= $main_url ?>akademik/nilai-raport.php">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-chart-line"></i></div>
                        Nilai & Raport
                    </a>
                    <a class="nav-link <?= $current_page == 'absensi.php' ? 'active' : '' ?>"
                        href="<?= $main_url ?>akademik/absensi.php">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-clipboard-check"></i></div>
                        Absensi
                    </a>
                    <a class="nav-link <?= $current_page == 'kurikulum.php' ? 'active' : '' ?>"
                        href="<?= $main_url ?>akademik/kurikulum.php">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                        Kurikulum
                    </a>
                    <hr class="mx-3 my-2">
                    <div class="sb-sidenav-menu-heading">Perpustakaan</div>
                    <a class="nav-link <?= $current_page == 'perpustakaan.php' ? 'active' : '' ?> "
                        href="<?= $main_url ?>perpustakaan/perpustakaan.php">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-book"></i></div>
                        Dashboard Perpustakaan
                    </a>
                    <a class="nav-link <?= $current_page == 'data-buku.php' ? 'active' : '' ?> "
                        href="<?= $main_url ?>perpustakaan/data-buku.php">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-book-bookmark"></i></div>
                        Data Buku
                    </a>
                    <a class="nav-link <?= $current_page == 'peminjaman.php' ? 'active' : '' ?> "
                        href="<?= $main_url ?>perpustakaan/peminjaman.php">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-hand-holding"></i></div>
                        Peminjaman
                    </a>
                    <hr class="mx-3 my-2">
                    <div class="sb-sidenav-menu-heading">Keuangan</div>
                    <a class="nav-link <?= $current_page == 'pembayaran.php' ? 'active' : '' ?>"
                        href="<?= $main_url ?>keuangan/pembayaran.php">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-money-bill-wave"></i></div>
                        Pembayaran
                    </a>
                    <a class="nav-link <?= $current_page == 'uang-kas.php' ? 'active' : '' ?>"
                        href="<?= $main_url ?>keuangan/uang-kas.php">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-cash-register"></i></div>
                        Uang Kas
                    </a>
                    <a class="nav-link <?= $current_page == 'laporan-keuangan.php' ? 'active' : '' ?>"
                        href="<?= $main_url ?>keuangan/laporan-keuangan.php">
                        <div class="sb-nav-link-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                        Laporan Keuangan
                    </a>
                    <hr class="mx-3 my-2">

                </div>
            </div>
            <div class="sb-sidenav-footer">
                <div class="small text-muted">Logged in as:</div>
                <div class="fw-bold text-primary"><?= $_SESSION["ssUser"] ?></div>
            </div>
        </nav>
    </div>