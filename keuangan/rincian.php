<?php
session_start();
require_once "../config.php";
$title = "Rincian Pembayaran - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

$nis = $_GET['nis'];
$tingkat = $_GET['tingkat'];

// Ambil Data Siswa
$qSiswa = mysqli_query($koneksi, "SELECT * FROM tbl_siswa WHERE nis = '$nis'");
$siswa = mysqli_fetch_assoc($qSiswa);

// Daftar Bulan Ajaran Baru (Juli - Juni)
$daftarBulan = [
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni'
];
?>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-4">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-0 text-gray-800 fw-bold">Kartu Pembayaran</h1>
                    <p class="text-muted mb-0">
                        Siswa: <span class="fw-bold text-dark"><?= $siswa['nama'] ?></span> | 
                        Kelas: <span class="fw-bold text-dark"><?= $siswa['kelas'] ?></span>
                    </p>
                </div>
                <a href="siswa-bayar.php?tingkat=<?= $tingkat ?>" class="btn btn-outline-secondary rounded-pill shadow-sm">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-primary text-white py-3">
                    <h6 class="m-0 fw-bold"><i class="fas fa-table me-2"></i>Tabel Rincian Pembayaran (Tingkat <?= $tingkat ?>)</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle mb-0 text-center">
                            <thead class="bg-light text-uppercase small fw-bold">
                                <tr>
                                    <th rowspan="2" class="align-middle" width="5%">No</th>
                                    <th rowspan="2" class="align-middle">Bulan</th>
                                    
                                    <th colspan="2" class="bg-success bg-opacity-10 text-success">SPP</th>
                                    <th colspan="2" class="bg-warning bg-opacity-10 text-warning">KEGIATAN (KEG)</th>
                                    <th colspan="2" class="bg-info bg-opacity-10 text-info">PTS & PSAT</th>
                                    
                                    <th rowspan="2" class="align-middle" width="10%">TTG (Ceklis)</th>
                                    <th rowspan="2" class="align-middle" width="10%">Aksi</th>
                                </tr>
                                <tr>
                                    <th class="small text-muted">Nominal</th>
                                    <th class="small text-muted">Tgl Bayar</th>
                                    
                                    <th class="small text-muted">Nominal</th>
                                    <th class="small text-muted">Tgl Bayar</th>
                                    
                                    <th class="small text-muted">Nominal</th>
                                    <th class="small text-muted">Tgl Bayar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                foreach($daftarBulan as $bulan): 
                                    // Query Data
                                    $qBayar = mysqli_query($koneksi, "SELECT * FROM tbl_pembayaran WHERE nis = '$nis' AND bulan = '$bulan' AND tingkat = '$tingkat'");
                                    $data = mysqli_fetch_assoc($qBayar);
                                    
                                    if ($data) {
                                        $spp = $data['spp_nominal'];
                                        $spp_tgl = ($data['spp_tgl'] != '0000-00-00' && $data['spp_tgl'] != null) ? date('d/m/y', strtotime($data['spp_tgl'])) : '-';

                                        $keg = $data['kegiatan_nominal'];
                                        $keg_tgl = ($data['kegiatan_tgl'] != '0000-00-00' && $data['kegiatan_tgl'] != null) ? date('d/m/y', strtotime($data['kegiatan_tgl'])) : '-';

                                        $ujian = $data['ujian_nominal'];
                                        $ujian_tgl = ($data['ujian_tgl'] != '0000-00-00' && $data['ujian_tgl'] != null) ? date('d/m/y', strtotime($data['ujian_tgl'])) : '-';

                                        $status = $data['status_verifikasi'];
                                    } else {
                                        $spp = 0; $spp_tgl = '-';
                                        $keg = 0; $keg_tgl = '-';
                                        $ujian = 0; $ujian_tgl = '-';
                                        $status = '0';
                                    }
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td class="fw-bold text-start ps-4"><?= $bulan ?></td>

                                    <td><?= ($spp > 0) ? "Rp " . number_format($spp, 0, ',', '.') : '-' ?></td>
                                    <td class="small"><?= $spp_tgl ?></td>

                                    <td><?= ($keg > 0) ? "Rp " . number_format($keg, 0, ',', '.') : '-' ?></td>
                                    <td class="small"><?= $keg_tgl ?></td>

                                    <td><?= ($ujian > 0) ? "Rp " . number_format($ujian, 0, ',', '.') : '-' ?></td>
                                    <td class="small"><?= $ujian_tgl ?></td>

                                    <td>
                                        <?php if($status == '1'): ?>
                                            <i class="fas fa-check-circle fa-2x text-success"></i>
                                        <?php else: ?>
                                            <i class="fas fa-circle fa-2x text-secondary opacity-25"></i>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php if($_SESSION['ssRole'] == 'admin'): ?>
                                            <a href="form-bayar.php?nis=<?= $nis ?>&bulan=<?= $bulan ?>&tingkat=<?= $tingkat ?>" class="btn btn-sm btn-primary rounded-circle shadow-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Read Only</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </main>
<?php require_once "../template/footer.php"; ?>