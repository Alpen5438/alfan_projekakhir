<?php
session_start();
if (!isset($_SESSION['ssLogin'])) {
    header("location:../auth/login.php");
    exit;
}

require_once "../config.php";
$title = "Data Guru - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

// Logika Pencarian
$keyword = "";
if(isset($_GET['keyword'])){
    $keyword = mysqli_real_escape_string($koneksi, $_GET['keyword']);
    $query = "SELECT * FROM tbl_guru WHERE nama LIKE '%$keyword%' OR nip LIKE '%$keyword%' OR jabatan LIKE '%$keyword%' ORDER BY nama ASC";
} else {
    $query = "SELECT * FROM tbl_guru ORDER BY nama ASC";
}
$result = mysqli_query($koneksi, $query);
?>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-4">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h2 mb-2 text-gray-800 fw-bold">Data Guru & Staf</h1>
                    <p class="text-muted mb-0">Manajemen data pengajar sekolah.</p>
                </div>
                <a href="add-guru.php" class="btn btn-primary rounded-pill shadow-sm">
                    <i class="fas fa-plus me-2"></i>Tambah Guru
                </a>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-chalkboard-teacher me-2"></i>Daftar Guru</h6>
                    <form action="" method="GET" class="d-flex">
                        <input type="text" name="keyword" class="form-control form-control-sm rounded-pill px-3 me-2" placeholder="Cari Guru/NIP..." value="<?= $keyword ?>">
                        <button type="submit" class="btn btn-sm btn-primary rounded-circle"><i class="fas fa-search"></i></button>
                    </form>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th class="text-center">Foto</th>
                                    <th>NIP</th>
                                    <th>Nama Lengkap</th>
                                    <th>Jabatan</th> 
                                    <th>Telepon / WhatsApp</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $no = 1;
                                if(mysqli_num_rows($result) > 0):
                                    while($data = mysqli_fetch_assoc($result)): 
                                        
                                        // --- LOGIKA CERDAS VALIDASI NO HP ---
                                        $telepon_db = $data['telepon'];
                                        
                                        // 1. Bersihkan semua karakter SELAIN angka (Hapus spasi, strip -, titik, dll)
                                        $hp_bersih = preg_replace('/[^0-9]/', '', $telepon_db);
                                        
                                        $tampil_wa = false;
                                        $link_wa = "";

                                        // 2. Cek Validitas: Tidak kosong DAN Panjangnya minimal 10 digit (Standar HP Indo 10-13 digit)
                                        // Jika isinya "-" maka $hp_bersih akan kosong (""), jadi icon tidak muncul.
                                        if (!empty($hp_bersih) && strlen($hp_bersih) >= 10 && strlen($hp_bersih) <= 14) {
                                            $tampil_wa = true;
                                            
                                            // 3. Format ke 62 (Internasional)
                                            if (substr($hp_bersih, 0, 1) == '0') {
                                                // Ubah 08... jadi 628...
                                                $link_wa = '62' . substr($hp_bersih, 1);
                                            } elseif (substr($hp_bersih, 0, 2) == '62') {
                                                // Sudah format 62... biarkan
                                                $link_wa = $hp_bersih;
                                            } else {
                                                // Kasus jarang (misal input 812...), tambahkan 62 di depan
                                                $link_wa = '62' . $hp_bersih;
                                            }
                                        }
                                        // ------------------------------------
                                    ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td class="text-center">
                                            <a href="#" class="photo-trigger" data-bs-toggle="modal" data-bs-target="#photoModal" data-bs-img-src="../asset/image/<?= $data['foto'] ?>">
                                                <?php if($data['foto'] != 'default.png'): ?>
                                                    <img src="../asset/image/<?= $data['foto'] ?>" class="rounded-circle shadow-sm photo-zoom" width="45" height="45" style="object-fit:cover; cursor:pointer;">
                                                <?php else: ?>
                                                    <img src="../asset/image/default.png" class="rounded-circle shadow-sm photo-zoom" width="45" height="45" style="object-fit:cover; cursor:pointer;">
                                                <?php endif; ?>
                                            </a>
                                        </td>
                                        <td class="fw-bold"><?= $data['nip'] ?></td>
                                        <td class="fw-bold text-dark"><?= $data['nama'] ?></td>
                                        
                                        <td><span class="badge bg-primary bg-opacity-10 text-primary border border-primary"><?= $data['jabatan'] ?></span></td>
                                        
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span><?= $data['telepon'] ?></span>
                                                
                                                <?php if($tampil_wa): ?>
                                                    <a href="https://wa.me/<?= $link_wa ?>?text=Assalamualaikum,%20Bapak/Ibu%20<?= $data['nama'] ?>" target="_blank" class="ms-2 text-decoration-none" title="Chat via WhatsApp">
                                                        <i class="fa-brands fa-whatsapp fa-lg text-success bg-white rounded-circle shadow-sm" style="padding: 2px;"></i>
                                                    </a>
                                                <?php endif; ?>

                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <a href="edit-guru.php?id=<?= $data['id'] ?>" class="btn btn-sm btn-warning text-white rounded-circle" title="Edit"><i class="fas fa-pen"></i></a>
                                            <a href="hapus-guru.php?id=<?= $data['id'] ?>&foto=<?= $data['foto'] ?>" class="btn btn-sm btn-danger rounded-circle" onclick="return confirm('Hapus data guru ini?')" title="Hapus"><i class="fas fa-trash"></i></a>
                                        </td>
                                    </tr>
                                    <?php endwhile; 
                                else: ?>
                                    <tr><td colspan="8" class="text-center py-5 text-muted">Data guru tidak ditemukan.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <div class="modal fade" id="photoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-transparent border-0 shadow-none">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-index-3" data-bs-dismiss="modal" aria-label="Close" style="filter: invert(1); z-index: 1056;"></button>
                <div class="modal-body p-0 text-center">
                    <img src="" id="modalImagePreview" class="img-fluid rounded shadow-lg" style="max-height: 80vh; object-fit: contain; border: 4px solid white;">
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var photoModal = document.getElementById('photoModal');
            if(photoModal){
                photoModal.addEventListener('show.bs.modal', function (event) {
                    var button = event.relatedTarget;
                    var imgSrc = button.getAttribute('data-bs-img-src');
                    var modalImage = document.getElementById('modalImagePreview');
                    modalImage.src = imgSrc;
                });
                photoModal.addEventListener('hidden.bs.modal', function (event) {
                     document.getElementById('modalImagePreview').src = '';
                });
            }
        });
    </script>

    <style>
        .modal-backdrop.show {
            backdrop-filter: blur(5px);
            background-color: rgba(0, 0, 0, 0.7);
            opacity: 1 !important; 
        }
        .photo-zoom { transition: transform 0.2s; }
        .photo-zoom:hover { transform: scale(1.1); }
        .fa-whatsapp:hover { transform: scale(1.2); transition: 0.2s; cursor: pointer; }
    </style>

<?php require_once "../template/footer.php"; ?>