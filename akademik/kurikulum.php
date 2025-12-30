<?php
session_start();
if (!isset($_SESSION['ssLogin'])) header("location:../auth/login.php");
require_once "../config.php";
$title = "Kurikulum - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

$query = "SELECT * FROM tbl_kurikulum ORDER BY jurusan ASC, tingkat ASC";
$result = mysqli_query($koneksi, $query);
?>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800 fw-bold">Data Kurikulum</h1>
                <a href="#" class="btn btn-primary rounded-pill shadow-sm"><i class="fas fa-plus me-2"></i>Tambah Mapel</a>
            </div>

            <div class="row g-4">
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100 rounded-4 border-start border-4 border-primary">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-primary bg-opacity-10 text-primary"><?= $row['jurusan'] ?></span>
                                <span class="badge bg-secondary"><?= $row['tingkat'] ?></span>
                            </div>
                            <h5 class="fw-bold text-dark mb-1"><?= $row['nama_mapel'] ?></h5>
                            <p class="text-muted small mb-3"><?= $row['deskripsi'] ?></p>
                            <div class="d-flex justify-content-end gap-2">
                                <a href="#" class="btn btn-sm btn-light text-warning"><i class="fas fa-pen"></i></a>
                                <a href="#" class="btn btn-sm btn-light text-danger"><i class="fas fa-trash"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>

        </div>
    </main>
<?php require_once "../template/footer.php"; ?>