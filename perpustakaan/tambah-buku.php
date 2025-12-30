<?php
session_start();
if (!isset($_SESSION['ssLogin'])) {
    header("location:../auth/login.php");
    exit;
}

require_once "../config.php";
$title = "Tambah Buku - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";
?>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-5">
            <div class="row justify-content-center">
                <div class="col-lg-10">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="fw-bold text-dark">Tambah Buku Baru</h2>
                        <a href="data-buku.php" class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>

                    <form action="proses-buku.php" method="POST" enctype="multipart/form-data">
                        <div class="row">

                            <div class="col-md-4 mb-4">
                                <div class="card border-0 shadow-sm rounded-4 h-100">
                                    <div class="card-body text-center p-4">
                                        <h6 class="fw-bold mb-3 text-start">Cover Buku</h6>

                                        <div class="mb-3 d-flex justify-content-center align-items-center bg-light rounded-3 overflow-hidden"
                                            style="height: 300px; border: 2px dashed #ccc;">
                                            <img src="../assets/img/default-placeholder.png" alt="Preview Cover"
                                                class="img-preview img-fluid"
                                                style="display: none; height: 100%; object-fit: cover;">
                                            <div class="text-muted placeholder-text">
                                                <i class="fas fa-image fa-3x mb-2"></i><br>
                                                Preview Cover
                                            </div>
                                        </div>

                                        <input class="form-control mb-2" type="file" id="cover" name="cover"
                                            onchange="previewImage()">
                                        <div class="form-text text-start text-muted small">
                                            Format: jpg, jpeg, png. Max: 2MB.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="card border-0 shadow-sm rounded-4">
                                    <div class="card-body p-4">
                                        <h5 class="fw-bold mb-4 text-primary"><i class="fas fa-edit me-2"></i>Informasi
                                            Buku</h5>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="isbn" class="form-label fw-bold small">ISBN</label>
                                                <input type="text" class="form-control bg-light" id="isbn" name="isbn"
                                                    placeholder="Contoh: 978-602-xxxxx">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="tahun" class="form-label fw-bold small">Tahun Terbit</label>
                                                <input type="number" class="form-control bg-light" id="tahun"
                                                    name="tahun" required placeholder="YYYY">
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="judul" class="form-label fw-bold small">Judul Buku <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control bg-light" id="judul" name="judul"
                                                required placeholder="Masukkan judul buku lengkap...">
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="penulis" class="form-label fw-bold small">Penulis <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control bg-light" id="penulis"
                                                    name="penulis" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="penerbit" class="form-label fw-bold small">Penerbit</label>
                                                <input type="text" class="form-control bg-light" id="penerbit"
                                                    name="penerbit">
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="kategori" class="form-label fw-bold small">Kategori</label>
                                            <select class="form-select bg-light" name="kategori" id="kategori">
                                                <option value="Umum">Umum</option>
                                                <option value="Fiksi">Fiksi / Novel</option>
                                                <option value="Pelajaran">Pelajaran / Edukasi</option>
                                                <option value="Teknologi">Teknologi</option>
                                                <option value="Bisnis">Bisnis</option>
                                                <option value="Agama">Agama</option>
                                                <option value="Self Improvement">Self Improvement</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="file_buku" class="form-label fw-bold small">File E-Book (PDF)
                                                <span class="text-danger">*</span></label>
                                            <input class="form-control" type="file" id="file_buku" name="file_buku"
                                                accept="application/pdf" required>
                                            <div class="form-text text-muted">Hanya menerima format PDF. Maksimal ukuran
                                                file disesuaikan server (misal 10MB).</div>
                                        </div>

                                        <div class="mb-4">
                                            <label for="sinopsis" class="form-label fw-bold small">Sinopsis /
                                                Ringkasan</label>
                                            <textarea class="form-control bg-light" id="sinopsis" name="sinopsis"
                                                rows="5" placeholder="Tuliskan ringkasan isi buku disini..."></textarea>
                                        </div>

                                        <div class="d-grid">
                                            <button type="submit" name="simpan"
                                                class="btn btn-primary py-2 fw-bold rounded-3">
                                                <i class="fas fa-save me-2"></i> Simpan Buku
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
            const placeholderText = document.querySelector('.placeholder-text');

            imgPreview.style.display = 'block';
            placeholderText.style.display = 'none';

            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);

            oFReader.onload = function (oFREvent) {
                imgPreview.src = oFREvent.target.result;
            }
        }
    </script>

    <?php
    require_once "../template/footer.php";
    ?>