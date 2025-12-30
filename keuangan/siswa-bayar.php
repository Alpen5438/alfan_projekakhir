<?php
session_start();
require_once "../config.php";
$title = "Pilih Siswa - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

$tingkat = $_GET['tingkat'];

// REVISI LOGIKA:
// Menambahkan spasi (' ') setelah variabel $tingkat di dalam LIKE
// Tujuannya agar:
// 'X %'  -> Hanya cocok dengan "X RPL", "X TKJ". TIDAK cocok dengan "XI RPL"
// 'XI %' -> Hanya cocok dengan "XI RPL". TIDAK cocok dengan "XII RPL"

$querySiswa = mysqli_query($koneksi, "SELECT * FROM tbl_siswa WHERE kelas LIKE '$tingkat %' ORDER BY kelas ASC, nama ASC");
?>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-4">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800 fw-bold">Siswa Kelas <?= $tingkat ?></h1>
                <a href="pembayaran.php" class="btn btn-outline-secondary rounded-pill shadow-sm"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="datatablesSimple">
                            <thead class="table-light">
                                <tr>
                                    <th>NIS</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th>Jurusan</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($data = mysqli_fetch_assoc($querySiswa)): ?>
                                <tr>
                                    <td class="fw-bold"><?= $data['nis'] ?></td>
                                    <td><?= $data['nama'] ?></td>
                                    <td><span class="badge bg-primary"><?= $data['kelas'] ?></span></td>
                                    <td><?= $data['jurusan'] ?></td>
                                    <td class="text-center">
                                        <a href="rincian.php?nis=<?= $data['nis'] ?>&tingkat=<?= $tingkat ?>" class="btn btn-sm btn-success rounded-pill px-3 fw-bold">
                                            <i class="fas fa-money-bill-wave me-1"></i> Lihat Pembayaran
                                        </a>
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
<?php require_once "../template/footer.php"; ?>