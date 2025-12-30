<?php
session_start();
if (!isset($_SESSION['ssLogin'])) {
    header("location:../auth/login.php");
    exit;
}

require_once "../config.php";
$title = "Peminjaman - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

// Query Join untuk mengambil Nama User dan Judul Buku
// Pastikan nama kolom 'nama' di tbl_user sesuai dengan database kamu (di screenshot namanya 'nama')
$query = "SELECT p.*, b.judul_buku, u.nama 
          FROM tbl_peminjaman p 
          JOIN tbl_buku b ON p.id_buku = b.id_buku 
          JOIN tbl_user u ON p.id_user = u.id 
          ORDER BY p.id_peminjaman DESC";

$result = mysqli_query($koneksi, $query);
?>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-4">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="mt-2 mb-0 fw-bold text-dark">Data Peminjaman</h1>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="perpustakaan.php">Dashboard</a></li>
                        <li class="breadcrumb-item active">Peminjaman</li>
                    </ol>
                </div>
                <a href="tambah-peminjaman.php" class="btn btn-success rounded-pill px-4 shadow-sm fw-bold">
                    <i class="fas fa-exchange-alt me-2"></i> Transaksi Baru
                </a>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No Peminjaman</th>
                                    <th>Peminjam</th>
                                    <th>Buku</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Jatuh Tempo</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($result) > 0) : ?>
                                    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                                    <tr>
                                        <td class="fw-bold text-secondary"><?= $row['no_peminjaman'] ?></td>
                                        <td><?= $row['nama'] ?></td>
                                        <td><?= $row['judul_buku'] ?></td>
                                        <td><?= date('d M Y', strtotime($row['tgl_pinjam'])) ?></td>
                                        <td><?= date('d M Y', strtotime($row['tgl_kembali'])) ?></td>
                                        <td>
                                            <?php if($row['status_peminjaman'] == 'Dipinjam'): ?>
                                                <?php 
                                                    // Cek Terlambat
                                                    $hariIni = date('Y-m-d');
                                                    if($hariIni > $row['tgl_kembali']) {
                                                        echo '<span class="badge bg-danger">Terlambat</span>';
                                                    } else {
                                                        echo '<span class="badge bg-warning text-dark">Dipinjam</span>';
                                                    }
                                                ?>
                                            <?php else: ?>
                                                <span class="badge bg-success">Kembali</span>
                                                <br><small class="text-muted"><?= date('d/m/y', strtotime($row['tgl_dikembalikan'])) ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if($row['status_peminjaman'] == 'Dipinjam'): ?>
                                                <a href="proses-kembali.php?id=<?= $row['id_peminjaman'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="return confirm('Buku sudah dikembalikan?')">
                                                    <i class="fas fa-check me-1"></i> Selesai
                                                </a>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-light text-muted border rounded-pill px-3" disabled><i class="fas fa-lock"></i></button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else : ?>
                                    <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data peminjaman.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </main>
<?php require_once "../template/footer.php"; ?>