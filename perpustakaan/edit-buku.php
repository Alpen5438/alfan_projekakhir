<?php
session_start();
if (!isset($_SESSION['ssLogin'])) {
    header("location:../auth/login.php");
    exit;
}

require_once "../config.php";
$title = "Edit Buku - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

// Cek ID Buku
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = mysqli_query($koneksi, "SELECT * FROM tbl_buku WHERE id_buku = '$id'");
    $data = mysqli_fetch_assoc($query);

    if (!$data) {
        echo "<script>alert('Data tidak ditemukan'); window.location='perpustakaan.php';</script>";
        exit;
    }
} else {
    header("location:perpustakaan.php");
    exit;
}
?>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-5">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="fw-bold text-dark">Edit Data Buku</h2>
                        <a href="perpustakaan.php" class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>

                    <form action="proses-edit-buku.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= $data['id_buku'] ?>">
                        <input type="hidden" name="coverLama" value="<?= $data['cover'] ?>">
                        <input type="hidden" name="fileLama" value="<?= $data['file_buku'] ?>">

                        <div class="row">
                            
                            <div class="col-md-4 mb-4">
                                <div class="card border-0 shadow-sm rounded-4 h-100">
                                    <div class="card-body text-center p-4">
                                        <h6 class="fw-bold mb-3 text-start">Cover Buku</h6>
                                        
                                        <div class="mb-3 d-flex justify-content-center align-items-center bg-light rounded-3 overflow-hidden" 
                                             style="height: 300px; border: 2px dashed #ccc;">
                                            <img src="../assets/img/<?= $data['cover'] ?>" alt="Preview Cover" 
                                                 class="img-preview img-fluid" style="height: 100%; object-fit: cover;">
                                        </div>

                                        <input class="form-control mb-2" type="file" id="cover" name="cover" onchange="previewImage()">
                                        <div class="form-text text-start text-muted small">
                                            Biarkan kosong jika tidak ingin mengganti cover.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="card border-0 shadow-sm rounded-4">
                                    <div class="card-body p-4">
                                        <h5 class="fw-bold mb-4 text-warning"><i class="fas fa-pen-to-square me-2"></i>Edit Informasi</h5>
                                        
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="isbn" class="form-label fw-bold small">ISBN</label>
                                                <input type="text" class="form-control bg-light" id="isbn" name="isbn" value="<?= $data['isbn'] ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="tahun" class="form-label fw-bold small">Tahun Terbit</label>
                                                <input type="number" class="form-control bg-light" id="tahun" name="tahun" required value="<?= $data['tahun_terbit'] ?>">
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="judul" class="form-label fw-bold small">Judul Buku</label>
                                            <input type="text" class="form-control bg-light" id="judul" name="judul" required value="<?= $data['judul_buku'] ?>">
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="penulis" class="form-label fw-bold small">Penulis</label>
                                                <input type="text" class="form-control bg-light" id="penulis" name="penulis" required value="<?= $data['penulis'] ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="penerbit" class="form-label fw-bold small">Penerbit</label>
                                                <input type="text" class="form-control bg-light" id="penerbit" name="penerbit" value="<?= $data['penerbit'] ?>">
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="kategori" class="form-label fw-bold small">Kategori</label>
                                            <select class="form-select bg-light" name="kategori" id="kategori">
                                                <?php
                                                $kategori = ["Umum", "Fiksi", "Pelajaran", "Teknologi", "Bisnis", "Agama", "Self Improvement"];
                                                foreach($kategori as $kat){
                                                    $selected = ($data['kategori'] == $kat) ? 'selected' : '';
                                                    echo "<option value='$kat' $selected>$kat</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="file_buku" class="form-label fw-bold small">File E-Book (PDF)</label>
                                            <p class="small text-primary mb-1">File saat ini: <?= $data['file_buku'] ?></p>
                                            <input class="form-control" type="file" id="file_buku" name="file_buku" accept="application/pdf">
                                            <div class="form-text text-muted">Upload file baru HANYA jika ingin mengganti file lama.</div>
                                        </div>

                                        <div class="mb-4">
                                            <label for="sinopsis" class="form-label fw-bold small">Sinopsis</label>
                                            <textarea class="form-control bg-light" id="sinopsis" name="sinopsis" rows="5"><?= $data['sinopsis'] ?></textarea>
                                        </div>

                                        <div class="d-grid">
                                            <button type="submit" name="update" class="btn btn-warning py-2 fw-bold rounded-3 text-white">
                                                <i class="fas fa-save me-2"></i> Update Data
                                            </button>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </main>

    <script>
        function previewImage() {
            const image = document.querySelector('#cover');
            const imgPreview = document.querySelector('.img-preview');
            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);
            oFReader.onload = function(oFREvent) {
                imgPreview.src = oFREvent.target.result;
            }
        }
    </script>

<?php
require_once "../template/footer.php";
?>