<?php
session_start();

if (!isset($_SESSION['ssLogin'])) {
    header("location:../auth/login.php");
    exit;
}

require_once "../config.php";
$title = "Data Perpustakaan - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

// --- 1. DEFINISI DATA FILTER ---
// Array ini digunakan untuk membuat dropdown menu secara otomatis
$genreList = ["Umum", "Fiksi", "Pelajaran", "Teknologi", "Bisnis", "Agama", "Self Improvement"];
$usiaList = ["Anak-anak", "Remaja", "Dewasa", "Semua Umur"];
$ratingList = ["4.5", "4.0", "3.0"]; // Rating minimal

// --- 2. LOGIKA QUERY FILTER (FILTERING) ---
// Kita mulai dengan query dasar "WHERE 1=1" agar mudah menyambung kondisi "AND"
$query = "SELECT * FROM tbl_buku WHERE 1=1";

// A. Filter Keyword (Pencarian)
if (isset($_GET['keyword']) && !empty($_GET['keyword'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_GET['keyword']);
    $query .= " AND (judul_buku LIKE '%$keyword%' OR penulis LIKE '%$keyword%' OR isbn LIKE '%$keyword%')";
}

// B. Filter Genre
if (isset($_GET['genre']) && !empty($_GET['genre'])) {
    $genreFilter = mysqli_real_escape_string($koneksi, $_GET['genre']);
    $query .= " AND kategori = '$genreFilter'";
}

// C. Filter Usia
if (isset($_GET['usia']) && !empty($_GET['usia'])) {
    $usiaFilter = mysqli_real_escape_string($koneksi, $_GET['usia']);
    $query .= " AND target_usia = '$usiaFilter'";
}

// D. Filter Rating (Menampilkan rating >= nilai yang dipilih)
if (isset($_GET['rating']) && !empty($_GET['rating'])) {
    $ratingFilter = (float) $_GET['rating'];
    $query .= " AND rating >= $ratingFilter";
}

// --- 3. LOGIKA PENGURUTAN (SORTING) ---
// Default urutan (jika tombol rekomendasi diklik atau default)
$orderBy = "ORDER BY id_buku DESC";

if (isset($_GET['waktu'])) {
    if ($_GET['waktu'] == 'terbaru') {
        $orderBy = "ORDER BY created_at DESC"; // Asumsi ada kolom created_at, kalau tidak ada ganti id_buku DESC
    } elseif ($_GET['waktu'] == 'terlama') {
        $orderBy = "ORDER BY created_at ASC";
    }
} elseif (isset($_GET['rekomendasi'])) {
    // Jika tombol rekomendasi diklik, urutkan secara acak
    $orderBy = "ORDER BY RAND()";
}

// Gabungkan Query Filter + Urutan
$finalQuery = "$query $orderBy";

// Eksekusi Query
$result = mysqli_query($koneksi, $finalQuery);
$namaUser = isset($_SESSION['ssUser']) ? $_SESSION['ssUser'] : "Admin";

// Fungsi untuk menjaga parameter URL saat ganti filter (agar filter bisa ditumpuk)
function buildUrl($key, $value)
{
    $params = $_GET;
    $params[$key] = $value;
    return '?' . http_build_query($params);
}
?>

<style>
    /* CSS SAMA SEPERTI SEBELUMNYA, DITAMBAH CSS DROPDOWN */
    .library-header {
        background-color: #fff;
        padding: 20px;
        border-radius: 15px;
        margin-bottom: 20px;
    }

    .search-input {
        background-color: #f1f3f9;
        border: none;
        border-radius: 50px;
        padding: 10px 20px;
        width: 100%;
    }

    .filter-btn {
        border: 1px solid #ddd;
        background-color: white;
        font-weight: 500;
        color: #6c757d;
        padding: 8px 16px;
        border-radius: 20px;
        transition: 0.3s;
        font-size: 14px;
    }

    .filter-btn:hover,
    .filter-btn.active,
    .dropdown-toggle.active {
        background-color: #e3f2fd;
        color: #0d6efd;
        border-color: #e3f2fd;
    }

    .book-card {
        position: relative;
        background: #fff;
        border: 1px solid #f0f0f0;
        border-radius: 15px;
        overflow: hidden;
        transition: transform 0.2s;
        height: 100%;
    }

    .book-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .book-cover-container {
        width: 100px;
        min-width: 100px;
        background-color: #eee;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .book-cover-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .book-info {
        padding: 15px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .book-title {
        font-size: 15px;
        font-weight: bold;
        color: #2c2c54;
        margin-bottom: 3px;
        line-height: 1.2;
        white-space: normal;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }

    .book-meta {
        font-size: 10px;
        color: #888;
        margin-bottom: 5px;
        line-height: 1;
        white-space: normal;
        word-wrap: break-word;
    }

    /* .btn-delete-float {
        position: absolute;
        top: 110px;
        right: 10px;
        z-index: 10;
        background-color: rgba(255, 255, 255, 0.9);
        color: #dc3545;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        transition: all 0.2s;
        text-decoration: none;
    }

    .btn-delete-float:hover {
        background-color: #dc3545;
        color: white;
        transform: scale(1.1);
    } */

    /* Style Dropdown Bootstrap Custom */
    .dropdown-menu {
        border-radius: 15px;
        border: none;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    .dropdown-item {
        font-size: 14px;
        padding: 8px 20px;
    }

    .dropdown-item:active {
        background-color: #0d6efd;
    }
</style>

<div id="layoutSidenav_content">
    <main >
        <div class="container-fluid px-4">
            <div class="row">
                <div class="col-5">
                    <h1 class="mt-4">Library</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                        <li class="breadcrumb-item active">Perpustakaan</li>
                    </ol>
                </div>
                <div class="col-7">
                    <div class="card mt-4 border-0">
                        <h2 class="fw-bold text-dark">Halo <?= htmlspecialchars($namaUser) ?>, Selamat Datang</h2>
                        <p class="text-secondary mb-0">Perpustakaan digital Anda, nikmati pengalaman membaca modern.</p>
                    </div>
                </div>

                <main style="background-color: #f0f2f5; border-radius: 20px;" class="p-3">
                    <div class="container-fluid px-2 py-2">
                        <div class="row align-items-center mb-4 bg-black p-3 rounded-4 shadow-sm mx-1">
                            <div class="col-md-4">
                                <h4 class="mb-0 fw-bold" style="color: #ffffff;">Koleksi Buku</h4>
                            </div>

                            <div class="col-md-8 d-flex justify-content-end align-items-center gap-2">
                                <form action="" method="GET" style="width: 100%; ">
                                    <?php if (isset($_GET['genre'])): ?><input type="hidden" name="genre"
                                            value="<?= $_GET['genre'] ?>"><?php endif; ?>

                                    <div class="input-group position-relative">
                                        <input type="text" class="form-control search-input rounded-pill"
                                            placeholder="Cari judul, penulis..." name="keyword"
                                            value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : '' ?>">
                                        <button type="submit"
                                            class="btn position-absolute end-0 top-50 translate-middle-y me-2 text-primary border-0 bg-transparent"
                                            style="z-index: 5;">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </form>
                                <!-- <a href="tambah-buku.php" class="btn btn-light rounded-pill fw-bold text-nowrap"><i
                                        class="fas fa-plus"></i> Baru</a> -->
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mb-4 mx-1 align-items-center">

                            

                            <a href="?rekomendasi=true"
                                class="filter-btn text-decoration-none <?= isset($_GET['rekomendasi']) ? 'active' : '' ?>">
                                <i class="fas fa-star text-warning me-1"></i> Rekomendasi
                            </a>

                            <div class="dropdown">
                                <button class="filter-btn dropdown-toggle <?= isset($_GET['waktu']) ? 'active' : '' ?>"
                                    type="button" data-bs-toggle="dropdown">
                                    Waktu
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="<?= buildUrl('waktu', 'terbaru') ?>">Terbaru</a>
                                    </li>
                                    <li><a class="dropdown-item" href="<?= buildUrl('waktu', 'terlama') ?>">Terlama</a>
                                    </li>
                                </ul>
                            </div>

                            <div class="dropdown">
                                <button class="filter-btn dropdown-toggle <?= isset($_GET['genre']) ? 'active' : '' ?>"
                                    type="button" data-bs-toggle="dropdown">
                                    Genre
                                </button>
                                <ul class="dropdown-menu">
                                    <?php foreach ($genreList as $g): ?>
                                        <li><a class="dropdown-item" href="<?= buildUrl('genre', $g) ?>"><?= $g ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>

                            <div class="dropdown">
                                <button class="filter-btn dropdown-toggle <?= isset($_GET['usia']) ? 'active' : '' ?>"
                                    type="button" data-bs-toggle="dropdown">
                                    Usia
                                </button>
                                <ul class="dropdown-menu">
                                    <?php foreach ($usiaList as $u): ?>
                                        <li><a class="dropdown-item" href="<?= buildUrl('usia', $u) ?>"><?= $u ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>

                            <div class="dropdown">
                                <button class="filter-btn dropdown-toggle <?= isset($_GET['rating']) ? 'active' : '' ?>"
                                    type="button" data-bs-toggle="dropdown">
                                    Rating
                                </button>
                                <ul class="dropdown-menu">
                                    <?php foreach ($ratingList as $r): ?>
                                        <li><a class="dropdown-item" href="<?= buildUrl('rating', $r) ?>">
                                                <i class="fas fa-star text-warning"></i> <?= $r ?> ke atas
                                            </a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <?php if (!empty($_GET)): ?>
                                <a href="perpustakaan.php" class="btn btn-sm btn-danger rounded-pill px-3">
                                    <i class="fas fa-times"></i> Reset
                                </a>
                            <?php endif; ?>
                        </div>



                        <div class="row g-3">
                            <?php if (mysqli_num_rows($result) > 0): ?>
                                <?php while ($buku = mysqli_fetch_assoc($result)): ?>
                                    <div class="col-xl-4 col-md-6">
                                        <div class="book-card">

                                            <!-- <a href="hapus-buku.php?id=<?= $buku['id_buku'] ?>" class="btn-delete-float"
                                                onclick="return confirm('Hapus buku ini?')" title="Hapus">
                                                <i class="fas fa-trash-alt"></i>
                                            </a> -->

                                            <div class="d-flex h-100">
                                                <a href="detail-buku.php?id=<?= $buku['id_buku'] ?>"
                                                    class="book-cover-container text-decoration-none">
                                                    <?php if (file_exists('../assets/img/' . $buku['cover']) && $buku['cover'] != ""): ?>
                                                        <img src="../assets/img/<?= $buku['cover'] ?>" alt="Cover"
                                                            class="book-cover-img">
                                                    <?php else: ?>
                                                        <div class="text-center text-muted"><i class="fas fa-book fa-3x"></i></div>
                                                    <?php endif; ?>
                                                </a>

                                                <div class="book-info w-100">
                                                    <a href="detail-buku.php?id=<?= $buku['id_buku'] ?>"
                                                        class="text-decoration-none">
                                                        <div class="book-title text-truncate"
                                                            title="<?= $buku['judul_buku'] ?>"><?= $buku['judul_buku'] ?></div>
                                                    </a>
                                                    <div class="book-meta">by <?= $buku['penulis'] ?></div>
                                                    <div class="book-meta mt-2"><?= $buku['tahun_terbit'] ?></div>

                                                    <div class="mt-2">
                                                        <span
                                                            class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill">
                                                            <?= $buku['kategori'] ?>
                                                        </span>
                                                        <?php if ($buku['rating'] > 0): ?>
                                                            <span class="badge bg-warning text-dark rounded-pill ms-1">
                                                                <i class="fas fa-star small"></i> <?= $buku['rating'] ?>
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <div class="col-12 text-center py-5">
                                    <div class="mb-3"><i class="fas fa-search fa-3x text-muted opacity-25"></i></div>
                                    <h5 class="text-muted fw-bold">Tidak ada buku yang cocok.</h5>
                                    <p class="text-secondary">Coba atur ulang filter atau gunakan kata kunci lain.</p>
                                    <a href="perpustakaan.php" class="btn btn-primary btn-sm rounded-pill px-4">Reset
                                        Filter</a>
                                </div>
                            <?php endif; ?>
                        </div>

                    </div>
                </main>
            </div>
        </div>
    </main>

    <?php require_once "../template/footer.php"; ?>