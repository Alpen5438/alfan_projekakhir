<?php
session_start();
if (!isset($_SESSION['ssLogin'])) {
    header("location:../auth/login.php");
    exit;
}

require_once "../config.php";
$title = "Detail Buku - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

// 1. Cek ID Buku dari URL
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    $query = mysqli_query($koneksi, "SELECT * FROM tbl_buku WHERE id_buku = '$id'");
    $data = mysqli_fetch_assoc($query);

    if (!$data) {
        echo "<script>alert('Buku tidak ditemukan!'); window.location='perpustakaan.php';</script>";
        exit;
    }
} else {
    header("location:perpustakaan.php");
    exit;
}

// 2. Logika Rating & Session User
// Pastikan 'ssIdUser' sesuai dengan nama session yang Anda set saat login
$idUser = isset($_SESSION['ssIdUser']) ? $_SESSION['ssIdUser'] : 0;

// Cek apakah user ini sudah pernah memberi rating untuk buku ini
$cekRating = mysqli_query($koneksi, "SELECT * FROM tbl_rating WHERE id_buku = '$id' AND id_user = '$idUser'");
$dataRatingUser = mysqli_fetch_assoc($cekRating);
$sudahRate = ($dataRatingUser) ? true : false;
?>

<style>
    /* Styling Rating Bintang yang Responsif */
    .star-rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
    }

    .star-rating input {
        display: none;
    }

    .star-rating label {
        font-size: 32px;
        color: #ccc;
        cursor: pointer;
        transition: color 0.2s ease-in-out;
        margin-bottom: 0;
        padding: 0 2px;
    }

    /* Warna kuning saat di-hover atau dipilih */
    .star-rating input:checked ~ label,
    .star-rating label:hover,
    .star-rating label:hover ~ label {
        color: #ffc107;
    }

    .star-rating label:before {
        content: '\2605'; /* Karakter Bintang Solid */
    }

    .book-cover-container {
        min-height: 500px;
        background-color: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .book-cover-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-5">
            <div class="card border-0 shadow-lg overflow-hidden rounded-4">
                <div class="row g-0">
                    
                    <div class="col-md-5 book-cover-container">
                        <?php if (!empty($data['cover']) && file_exists('../assets/img/' . $data['cover'])): ?>
                            <img src="../assets/img/<?= $data['cover'] ?>" alt="<?= htmlspecialchars($data['judul_buku']) ?>">
                        <?php else: ?>
                            <div class="text-center text-muted p-5">
                                <i class="fas fa-book fa-5x mb-3"></i>
                                <p>Cover tidak tersedia</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-7 bg-white">
                        <div class="card-body p-5 d-flex flex-column h-100">
                            
                            <p class="text-muted fw-bold mb-1">
                                <i class="far fa-calendar-alt me-1"></i> Tahun Terbit: <?= $data['tahun_terbit'] ?>
                            </p>
                            <h1 class="fw-bold text-dark display-6 mb-1"><?= htmlspecialchars($data['judul_buku']) ?></h1>
                            <p class="text-secondary fs-5 mb-4">Penulis: <?= htmlspecialchars($data['penulis']) ?></p>

                            <div class="mb-4 border-top border-bottom py-3">
                                <div class="row align-items-center">
                                    <div class="col-sm-6">
                                        <span class="fw-bold text-dark d-block">Rating Keseluruhan:</span>
                                        <span class="text-warning fs-5">
                                            <i class="fas fa-star"></i> 
                                            <?= $data['rating'] > 0 ? $data['rating'] : 'Belum ada' ?> / 5.0
                                        </span>
                                    </div>
                                    <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
                                        <?php if (!$sudahRate): ?>
                                            <span class="text-muted small d-block mb-1">Berikan Rating:</span>
                                            <form action="proses-rating.php" method="POST" id="formRating">
                                                <input type="hidden" name="id_buku" value="<?= $id ?>">
                                                <input type="hidden" name="id_user" value="<?= $idUser ?>">
                                                <div class="star-rating">
                                                    <input type="radio" name="rating" value="5" id="rate5" onchange="this.form.submit()"><label for="rate5"></label>
                                                    <input type="radio" name="rating" value="4" id="rate4" onchange="this.form.submit()"><label for="rate4"></label>
                                                    <input type="radio" name="rating" value="3" id="rate3" onchange="this.form.submit()"><label for="rate3"></label>
                                                    <input type="radio" name="rating" value="2" id="rate2" onchange="this.form.submit()"><label for="rate2"></label>
                                                    <input type="radio" name="rating" value="1" id="rate1" onchange="this.form.submit()"><label for="rate1"></label>
                                                </div>
                                            </form>
                                        <?php else: ?>
                                            <div class="text-warning">
                                                <span class="text-muted small d-block">Rating Anda:</span>
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                    <i class="<?= $i <= $dataRatingUser['skor_rating'] ? 'fas' : 'far' ?> fa-star"></i>
                                                <?php endfor; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4 text-secondary flex-grow-1" style="line-height: 1.8; text-align: justify;">
                                <h5 class="text-dark fw-bold">Sinopsis</h5>
                                <?= !empty($data['sinopsis']) ? nl2br(htmlspecialchars($data['sinopsis'])) : "Belum ada sinopsis untuk buku ini." ?>
                            </div>

                            <div class="mt-4">
                                <span class="badge bg-light text-primary border border-primary px-3 py-2 rounded-pill mb-4">
                                    <i class="fas fa-tag me-1"></i> <?= $data['kategori'] ?? 'Umum' ?>
                                </span>

                                <div class="d-flex flex-wrap gap-2">
                                    <?php if (!empty($data['file_buku']) && file_exists('../assets/pdf/' . $data['file_buku'])): ?>
                                        <a href="../assets/pdf/<?= $data['file_buku'] ?>" target="_blank" class="btn btn-primary px-4 py-2 rounded-3 fw-bold">
                                            <i class="fas fa-book-open me-2"></i> Baca Sekarang
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-secondary px-4 py-2 rounded-3 fw-bold" disabled>
                                            <i class="fas fa-times-circle me-2"></i> PDF Tidak Tersedia
                                        </button>
                                    <?php endif; ?>

                                    <a href="edit-buku.php?id=<?= $data['id_buku'] ?>" class="btn btn-warning px-4 py-2 rounded-3 fw-bold text-white">
                                        <i class="fas fa-edit me-2"></i> Edit
                                    </a>

                                    <a href="perpustakaan.php" class="btn btn-outline-secondary px-4 py-2 rounded-3 fw-bold">
                                        Kembali
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

<?php 
require_once "../template/footer.php"; 
?>