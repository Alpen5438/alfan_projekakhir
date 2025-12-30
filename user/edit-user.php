<?php
session_start();

// Cek Login & Role Admin
if (!isset($_SESSION["ssLogin"])) {
    header("location: ../auth/login.php");
    exit;
}

require_once "../config.php";
$title = "Edit User - SMK NU Kejajar";
require_once "../template/header.php";
require_once "../template/navbar.php";
require_once "../template/sidebar.php";

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM tbl_user WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);
?>

<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #007bff 0%, #6f42c1 100%);
    }

    .transition-all {
        transition: all 0.3s ease;
    }

    .transition-all:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .form-floating>label {
        color: #6c757d;
    }

    .form-floating>.form-control:focus~label,
    .form-floating>.form-control:not(:placeholder-shown)~label {
        color: #007bff;
    }
</style>

<div id="layoutSidenav_content">
    <main style="background-color: #f0f2f5;">
        <div class="container-fluid px-4">
            <h1 class="mt-4">Edit Data User</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="../user/user.php">User</a></li>
                <li class="breadcrumb-item active">Edit Data User</li>
            </ol>

            <form action="proses-user.php" method="POST" enctype="multipart/form-data">
                <!-- Bagian Card yang Direvisi -->
                <div class="card shadow-lg rounded-4 border-0 mb-4">
                    <div
                        class="card-header bg-gradient-primary text-white py-2 d-flex justify-content-between align-items-center rounded-top-4">
                        <span class="h6 mb-0 fw-bold"><i class="fas fa-user-edit me-1"></i> Edit Data </span>
                        <div>
                            <button type="submit" name="update"
                                class="btn btn-sm btn-warning text-white rounded-pill fw-bold me-1 transition-all">
                                <i class="fas fa-save me-1"></i> Update 
                            </button>
                            <a href="user.php" class="btn btn-sm btn-outline-light rounded-pill transition-all">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                    <div class="card-body bg-light p-4 rounded-bottom-4">
                        <div class="row">
                            <div class="col-4 text-center px-5">
                                <input type="hidden" name="foto_lama" value="<?= $data['foto'] ?>">
                                <input type="hidden" name="id" value="<?= $data['id'] ?>">
                                <input type="hidden" name="username_lama" value="<?= $data['username'] ?>">
                                <img id="previewFoto" src="../asset/image/<?= $data['foto'] ?>" alt="Foto Profil"
                                    class="mb-3 rounded-circle shadow-sm" width="100%" style="max-width: 200px;">

                                <input type="file" name="foto" id="inputFoto" class="form-control" accept="image/*"
                                    placeholder="Pilih foto">
                                <!-- <label for="inputFoto">Pilih Foto Profil</label> -->

                                <small class="text-muted">Pilih gambar PNG, JPG atau JPEG dengan ukuran maksimal 1
                                    MB</small>
                            </div>
                            <div class="col-8">
                                <div class="mb-3">
                                    <div class="form-floating">
                                        <input type="text" name="username"
                                            class="form-control border-0 border-bottom bg-transparent" id="username"
                                            value="<?= $data['username'] ?>" placeholder="Username" required>
                                        <label for="username">Username</label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="form-floating">
                                        <input type="text" name="nama"
                                            class="form-control border-0 border-bottom bg-transparent" id="nama"
                                            value="<?= $data['nama'] ?>" placeholder="Nama Lengkap" required>
                                        <label for="nama">Nama Lengkap</label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="form-floating">
                                        <select name="jabatan" id="jabatan"
                                            class="form-select border-0 border-bottom bg-transparent" required>
                                            <option value="Siswa" <?= ($data['jabatan'] == 'Siswa') ? 'selected' : '' ?>>
                                                Siswa</option>
                                            <option value="Guru" <?= ($data['jabatan'] == 'Guru') ? 'selected' : '' ?>>Guru
                                            </option>
                                            <option value="Admin" <?= ($data['jabatan'] == 'Admin') ? 'selected' : '' ?>>
                                                Admin</option>
                                        </select>
                                        <label for="jabatan">Jabatan (Role)</label>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="form-floating">
                                        <textarea name="alamat" id="alamat"
                                            class="form-control border-0 border-bottom bg-transparent"
                                            style="height: 100px;" required><?= $data['alamat'] ?></textarea>
                                        <label for="alamat">Alamat</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <!-- JavaScript untuk Preview Foto -->
    <script>
        document.getElementById('inputFoto').addEventListener('change', function (event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById('previewFoto').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    </script>

    <?php require_once "../template/footer.php"; ?>