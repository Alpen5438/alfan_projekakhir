<?php
session_start();
if (!isset($_SESSION['ssLogin'])) {
    header("location:../auth/login.php");
    exit;
}

require_once "../config.php";
$title = "Mata Pelajaran - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

// --- 1. DATA MASTER KELAS ---
// Kita kelompokkan kelas berdasarkan tingkatnya
$dataKelas = [
    "X" => ["X RPL 1", "X RPL 2", "X TKJ 1", "X TKJ 2", "X TSM 1", "X TSM 2", "X AKL", "X OTKP"],
    "XI" => ["XI RPL 1", "XI RPL 2", "XI TKJ 1", "XI TKJ 2", "XI TSM 1", "XI TSM 2", "XI AKL", "XI OTKP"],
    "XII" => ["XII RPL 1", "XII RPL 2", "XII TKJ 1", "XII TKJ 2", "XII TSM 1", "XII TSM 2", "XII AKL", "XII OTKP"]
];

// --- 2. LOGIKA NAVIGASI ---
$tingkat = isset($_GET['tingkat']) ? $_GET['tingkat'] : null;
$kelas   = isset($_GET['kelas']) ? $_GET['kelas'] : null;

// --- 3. QUERY DATA (Hanya dijalankan jika KELAS sudah dipilih) ---
if ($kelas) {
    // Deteksi Jurusan dari Nama Kelas (Misal: "X RPL 1" -> Ambil "RPL")
    $pecahString = explode(" ", $kelas); // Pecah berdasarkan spasi
    $jurusanDiambil = isset($pecahString[1]) ? $pecahString[1] : ''; 

    // Query Pintar: Ambil Mapel UMUM + Mapel JURUSAN tersebut
    // Contoh: Jika pilih X RPL 1, tampilkan Mapel UMUM dan Mapel RPL untuk kelas X
    $query = "SELECT * FROM tbl_pelajaran 
              WHERE tingkat = '$tingkat' 
              AND (jurusan = 'Umum' OR jurusan = '$jurusanDiambil') 
              ORDER BY jurusan DESC, mata_pelajaran ASC";
    
    $result = mysqli_query($koneksi, $query);
}
?>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-4">
            
            <?php if ($kelas): ?>
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h3 mb-0 text-gray-800 fw-bold">Mapel <?= $kelas ?></h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="pelajaran.php">Tingkat</a></li>
                                <li class="breadcrumb-item"><a href="pelajaran.php?tingkat=<?= $tingkat ?>">Kelas</a></li>
                                <li class="breadcrumb-item active"><?= $kelas ?></li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="pelajaran.php?tingkat=<?= $tingkat ?>" class="btn btn-outline-secondary rounded-pill me-2 shadow-sm">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <a href="add-pelajaran.php?tingkat=<?= $tingkat ?>" class="btn btn-primary rounded-pill shadow-sm">
                            <i class="fas fa-plus me-2"></i>Tambah Mapel
                        </a>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-book-open me-2"></i>Daftar Mata Pelajaran</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Kategori</th>
                                        <th>Guru Pengampu</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = 1;
                                    if(mysqli_num_rows($result) > 0):
                                        while($data = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td class="fw-bold text-dark"><?= $data['mata_pelajaran'] ?></td>
                                            <td>
                                                <?php if($data['jurusan'] == 'Umum'): ?>
                                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary">UMUM</span>
                                                <?php else: ?>
                                                    <span class="badge bg-info bg-opacity-10 text-info border border-info">KEJURUAN (<?= $data['jurusan'] ?>)</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $data['guru_pengampu'] ?></td>
                                            <td class="text-center">
                                                <a href="edit-pelajaran.php?id=<?= $data['id'] ?>" class="btn btn-sm btn-warning text-white rounded-circle" title="Edit"><i class="fas fa-pen"></i></a>
                                                <a href="hapus-pelajaran.php?id=<?= $data['id'] ?>" class="btn btn-sm btn-danger rounded-circle" onclick="return confirm('Hapus mapel ini?')" title="Hapus"><i class="fas fa-trash"></i></a>
                                            </td>
                                        </tr>
                                        <?php endwhile; 
                                    else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted">
                                                <i class="fas fa-clipboard-list fa-3x mb-3 opacity-50"></i><br>
                                                Belum ada data mata pelajaran untuk kelas ini.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <?php elseif ($tingkat): ?>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h3 mb-2 text-gray-800 fw-bold">Kelas Tingkat <?= $tingkat ?></h1>
                        <p class="text-muted mb-0">Pilih kelas spesifik untuk melihat daftar mapel.</p>
                    </div>
                    <a href="pelajaran.php" class="btn btn-outline-secondary rounded-pill shadow-sm">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                <div class="row g-4">
                    <?php 
                        // Ambil daftar kelas sesuai tingkat yang dipilih (X, XI, atau XII)
                        $kelasTingkatIni = $dataKelas[$tingkat]; 
                        
                        foreach ($kelasTingkatIni as $namaKelas): 
                            // Styling Card
                            if(strpos($namaKelas, 'RPL') !== false) { $border = 'primary'; $icon = 'fa-laptop-code'; }
                            elseif(strpos($namaKelas, 'TKJ') !== false) { $border = 'info'; $icon = 'fa-network-wired'; }
                            elseif(strpos($namaKelas, 'TSM') !== false) { $border = 'warning'; $icon = 'fa-motorcycle'; }
                            elseif(strpos($namaKelas, 'AKL') !== false) { $border = 'success'; $icon = 'fa-calculator'; }
                            else { $border = 'secondary'; $icon = 'fa-users'; }
                    ?>
                        <div class="col-xl-3 col-md-4 col-sm-6">
                            <a href="pelajaran.php?tingkat=<?= $tingkat ?>&kelas=<?= urlencode($namaKelas) ?>" class="text-decoration-none">
                                <div class="card h-100 border-0 shadow-sm hover-scale rounded-4 border-top border-4 border-<?= $border ?>">
                                    <div class="card-body text-center py-4">
                                        <div class="mb-3">
                                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                <i class="fas <?= $icon ?> fa-2x text-<?= $border ?>"></i>
                                            </div>
                                        </div>
                                        <h6 class="fw-bold text-dark mb-1"><?= $namaKelas ?></h6>
                                        <span class="small text-muted">Lihat Mapel <i class="fas fa-chevron-right ms-1"></i></span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>

            <?php else: ?>

                <div class="mb-4">
                    <h1 class="h3 mb-2 text-gray-800 fw-bold">Mata Pelajaran</h1>
                    <p class="text-muted">Silakan pilih tingkat kelas terlebih dahulu.</p>
                </div>

                <div class="row g-4 justify-content-center">
                    <?php foreach (['X', 'XI', 'XII'] as $t): ?>
                        <?php 
                            if($t == 'X') { $color = 'success'; $icon = 'fa-seedling'; $desc = 'Fase E'; }
                            elseif($t == 'XI') { $color = 'primary'; $icon = 'fa-tree'; $desc = 'Fase F'; }
                            else { $color = 'warning'; $icon = 'fa-graduation-cap'; $desc = 'Fase F Tingkat Akhir'; }
                        ?>
                        <div class="col-md-4">
                            <a href="pelajaran.php?tingkat=<?= $t ?>" class="text-decoration-none">
                                <div class="card h-100 border-0 shadow-sm hover-scale rounded-4 border-start border-5 border-<?= $color ?>">
                                    <div class="card-body text-center py-5">
                                        <div class="mb-4">
                                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                                <i class="fas <?= $icon ?> fa-3x text-<?= $color ?>"></i>
                                            </div>
                                        </div>
                                        <h2 class="fw-bold text-dark mb-1">Tingkat <?= $t ?></h2>
                                        <p class="text-muted small mb-0"><?= $desc ?></p>
                                    </div>
                                    <div class="card-footer bg-white border-0 pb-4 text-center">
                                        <span class="btn btn-outline-<?= $color ?> rounded-pill px-4">Pilih Tingkat</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>

            <?php endif; ?>

        </div>
    </main>

<style>
    .hover-scale { transition: transform 0.2s, box-shadow 0.2s; }
    .hover-scale:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
</style>

<?php require_once "../template/footer.php"; ?>