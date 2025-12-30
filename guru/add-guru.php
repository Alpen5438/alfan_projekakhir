<?php
session_start();
require_once "../config.php";
$title = "Tambah Guru - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";
?>

<style>
    /* === NU COLOR THEME === */
    :root {
        --nu-green: #198754;
        --nu-dark: #0f5132;
        --nu-light: #e9f7ef;
        --nu-gradient: linear-gradient(135deg, #198754, #20c997);
    }

    /* Background halaman */
    main {
        background: var(--nu-light) !important;
    }

    /* Card NU */
    .card-nu {
        border: none;
        border-radius: 1.25rem;
        box-shadow: 0 10px 25px rgba(25, 135, 84, 0.15);
    }

    /* Header card */
    .card-header-nu {
        background: var(--nu-gradient);
        color: white;
        border-radius: 1.25rem 1.25rem 0 0;

    }

    /* Button NU */
    .btn-nu {
        background: var(--nu-gradient);
        border: none;
        color: #fff;
    }

    .btn-nu:hover {
        background: linear-gradient(135deg, #157347, #198754);
        transform: translateY(-1px);
    }

    /* Label */
    .form-label {
        color: var(--nu-dark);
    }

    /* Foto preview */
    .foto-nu {
        border: 3px solid #fff;
        box-shadow: 0 8px 20px rgba(25, 135, 84, .25);
    }
</style>


<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4 py-5">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header card-header-nu py-2 d-flex justify-content-between align-items-center">
                            <h5 class="m-0 fw-bold">
                                <i class="fas fa-user-plus me-2"></i>
                                Tambah Guru Baru
                            </h5>
                            <a href="guru.php" class="btn btn-light btn-sm rounded-pill fw-semibold">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>

                        <div class="card card-nu">

                            <form action="proses-guru.php" method="POST" enctype="multipart/form-data">
                                <div class="row g-4">

                                    <!-- FOTO (KIRI) -->
                                    <div class="col-md-4 text-center">
                                        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
                                            <img id="previewFoto" src="<?= $main_url ?>asset/image/default.png"
                                                class="img-fluid rounded-4 mb-3 foto-nu"
                                                style="height:260px; object-fit:cover;" alt="Foto Guru">


                                            <label class="form-label fw-bold small">Foto Guru</label>
                                            <input type="file" name="foto" class="form-control" accept="image/*"
                                                onchange="previewImage(this)">
                                            <div class="form-text text-muted">
                                            Format: jpg, jpeg, png. Maksimal 1MB.
                                            </div>
                                        </div>
                                    </div>

                                    <!-- FORM INPUT (KANAN) -->
                                    <div class="col-md-8">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold mt-4">NIP</label>
                                                <input type="text" name="nip" class="form-control"
                                                    placeholder="Nomor Induk Pegawai" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold mt-4">Nama Lengkap</label>
                                                <input type="text" name="nama" class="form-control"
                                                    placeholder="Nama beserta gelar" required>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Jabatan</label>
                                            <input type="text" name="jabatan" class="form-control"
                                                placeholder="Wali Kelas / Guru Mapel" required>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Telepon</label>
                                                <input type="text" name="telepon" class="form-control"
                                                    placeholder="08xxxxxxxxxx" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Agama</label>
                                                <select name="agama" class="form-select" required>
                                                    <option value="">-- Pilih --</option>
                                                    <option value="Islam">Islam</option>
                                                    <option value="Kristen">Kristen</option>
                                                    <option value="Katolik">Katolik</option>
                                                    <option value="Hindu">Hindu</option>
                                                    <option value="Buddha">Buddha</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <label class="form-label small fw-bold">Alamat</label>
                                            <textarea name="alamat" class="form-control" rows="3" required></textarea>
                                        </div>

                                        <div class="d-flex justify-content-end mb-3 me-2">
                                            <button type="submit" name="simpan"
                                                class="btn btn-nu px-4 rounded-pill fw-bold">
                                                <i class="fas fa-save me-2"></i>
                                                Simpan Data
                                            </button>

                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('previewFoto');
            const file = input.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        }
    </script>

    <?php require_once "../template/footer.php"; ?>