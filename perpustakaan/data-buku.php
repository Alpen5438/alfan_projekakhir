<?php
session_start();
if (!isset($_SESSION['ssLogin'])) {
    header("location:../auth/login.php");
    exit;
}

require_once "../config.php";
$title = "Data Buku - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

// Logika Pencarian
$keyword = "";
if (isset($_GET['keyword'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_GET['keyword']);
    $query = "SELECT * FROM tbl_buku WHERE judul_buku LIKE '%$keyword%' OR penulis LIKE '%$keyword%' ORDER BY id_buku DESC";
} else {
    $query = "SELECT * FROM tbl_buku ORDER BY id_buku DESC";
}
$result = mysqli_query($koneksi, $query);
?>



<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4">
            
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="mt-4">Manajemen Buku</h1>
                    <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="perpustakaan.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Data Buku</li>
                    </ol>
                </div>
                <a href="tambah-buku.php" class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold">
                    <i class="fas fa-plus me-2"></i> Tambah Buku
                </a>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center rounded-top-4">
                    <h6 class="m-0 fw-bold text-primary"><i class="fas fa-table me-2"></i>Daftar Koleksi Buku</h6>
                    <form action="" method="GET" class="d-flex">
                        <input type="text" name="keyword" class="form-control form-control-sm rounded-pill px-3" placeholder="Cari buku..." value="<?= $keyword ?>">
                    </form>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center">No</th>
                                    <th>Cover</th>
                                    <th>Info Buku</th>
                                    <th>Kategori</th>
                                    <th>Tahun</th>
                                    <th>Rating</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($result) > 0) : ?>
                                    <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) : ?>
                                    <tr>
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td>
                                            <?php if($row['cover'] != ''): ?>
                                                <img src="../assets/img/<?= $row['cover'] ?>" alt="Cover" class="rounded shadow-sm" style="width: 50px; height: 70px; object-fit: cover;">
                                            <?php else: ?>
                                                <span class="text-muted"><i class="fas fa-image fa-2x"></i></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= $row['judul_buku'] ?></div>
                                            <small class="text-secondary">Penulis: <?= $row['penulis'] ?></small><br>
                                            <small class="text-secondary">Penerbit: <?= $row['penerbit'] ?></small>
                                        </td>
                                        <td><span class="badge bg-light text-primary border"><?= $row['kategori'] ?></span></td>
                                        <td><?= $row['tahun_terbit'] ?></td>
                                        <td>
                                            <?php if($row['rating'] > 0): ?>
                                                <span class="text-warning"><i class="fas fa-star"></i> <?= $row['rating'] ?></span>
                                            <?php else: ?>
                                                <span class="text-muted small">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group" role="group">
                                                <a href="detail-buku.php?id=<?= $row['id_buku'] ?>" class="btn btn-sm btn-info text-white" title="Detail"><i class="fas fa-eye"></i></a>
                                                <a href="edit-buku.php?id=<?= $row['id_buku'] ?>" class="btn btn-sm btn-warning text-white" title="Edit"><i class="fas fa-pen"></i></a>
                                                <a href="hapus-buku.php?id=<?= $row['id_buku'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus buku ini?')" title="Hapus"><i class="fas fa-trash"></i></a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">Belum ada data buku.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </main>
<?php require_once "../template/footer.php"; ?>