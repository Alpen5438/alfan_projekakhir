<?php
session_start();
require_once "../config.php";
$title = "Tambah Peminjaman";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

// Ambil data User dan Buku untuk Dropdown
$users = mysqli_query($koneksi, "SELECT * FROM tbl_user ORDER BY nama ASC");
$books = mysqli_query($koneksi, "SELECT * FROM tbl_buku ORDER BY judul_buku ASC");

// Generate No Peminjaman Otomatis (Contoh: PJ-20251227001)
$today = date("Ymd");
$queryNo = mysqli_query($koneksi, "SELECT max(no_peminjaman) as maxCode FROM tbl_peminjaman WHERE no_peminjaman LIKE 'PJ-$today%'");
$dataNo = mysqli_fetch_assoc($queryNo);
$noUrut = (int) substr($dataNo['maxCode'], 11, 3);
$noUrut++;
$char = "PJ-";
$noPeminjaman = $char . $today . sprintf("%03s", $noUrut);
?>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-5">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="m-0 fw-bold text-dark">Form Transaksi Peminjaman</h5>
                        </div>
                        <div class="card-body p-4">
                            <form action="proses-tambah-pinjam.php" method="POST">
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">No Peminjaman</label>
                                    <input type="text" name="no_pinjam" class="form-control bg-light" value="<?= $noPeminjaman ?>" readonly>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Nama Peminjam</label>
                                    <select name="id_user" class="form-select" required>
                                        <option value="">-- Pilih Anggota --</option>
                                        <?php while($u = mysqli_fetch_assoc($users)): ?>
                                            <option value="<?= $u['id'] ?>"><?= $u['nama'] ?> (<?= $u['username'] ?>)</option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Pilih Buku</label>
                                    <select name="id_buku" class="form-select" required>
                                        <option value="">-- Pilih Buku --</option>
                                        <?php while($b = mysqli_fetch_assoc($books)): ?>
                                            <option value="<?= $b['id_buku'] ?>"><?= $b['judul_buku'] ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-6">
                                        <label class="form-label fw-bold small">Tgl Pinjam</label>
                                        <input type="date" name="tgl_pinjam" class="form-control" value="<?= date('Y-m-d') ?>" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label fw-bold small">Durasi (Hari)</label>
                                        <input type="number" name="durasi" class="form-control" value="7" required>
                                        <div class="form-text">Default 7 hari</div>
                                    </div>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" name="simpan" class="btn btn-primary rounded-pill fw-bold">Simpan Transaksi</button>
                                    <a href="peminjaman.php" class="btn btn-light rounded-pill border">Batal</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
<?php require_once "../template/footer.php"; ?>