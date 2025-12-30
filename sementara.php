<?php
session_start();
if (isset($_SESSION["ssLogin"])) {
    header("location: ../index.php");
    exit;
}
require_once "../config.php";
$sekolah = mysqli_query($koneksi, "SELECT * FROM tbl_sekolah WHERE id = 1");
$data = mysqli_fetch_array($sekolah);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Register User - SMK NU Kejajar</title>
    <link href="<?= $main_url ?>asset/sb-admin/css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <link rel="icon" type="image/x-icon" href="<?= $main_url ?>asset/image/toga.png">
    <style>
        body#bgLogin {
            background: url("../asset/image/<?= $data['gambar'] ?>") center/cover no-repeat;
            min-height: 100vh;
            position: relative;
            display: flex;
            align-items: center;
        }

        body#bgLogin::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, .6);
            z-index: 0;
        }

        .login-card {
            background: rgba(255, 255, 255, .95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            position: relative;
            z-index: 2;
            margin: 0 auto;
            width: 100%;
            max-width: 900px;
        }

        .form-control,
        .form-select {
            border-radius: 30px;
            padding: 1rem 1rem 1rem 1rem;
            text-align: center;
        }

        .btn-register {
            border-radius: 30px;
            padding: 10px;
            font-weight: 600;
        }

        .img-preview {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #fff;
            margin: 0 auto 20px;
            display: block;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .transition-all {
            transition: all 0.3s ease;
        }

        .transition-all:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
        }

        .btn-register {
            background: linear-gradient(135deg, #007bff 0%, #6f42c1 100%);
            border: none;
        }

        .btn-register:hover {
            background: linear-gradient(135deg, #0056b3 0%, #5a32a3 100%);
            transform: translateY(-2px);
        }

        .form-floating>label {
            color: #6c757d;
            text-align: center;
            width: 100%;
            left: 0 !important;
            transform-origin: center;
        }

        .form-floating>.form-control:focus~label,
        .form-floating>.form-control:not(:placeholder-shown)~label {
            color: #007bff;
            transform: scale(0.85) translateY(-0.8rem) translateX(0rem);
        }
        
        /* Styling untuk layout landscape */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .photo-section {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 30px;
            border-right: 1px solid #eee;
        }
        
        .form-section {
            padding: 30px;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .login-card {
                max-width: 95%;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .photo-section {
                border-right: none;
                border-bottom: 1px solid #eee;
                padding-bottom: 20px;
            }
            
            .img-preview {
                width: 120px;
                height: 120px;
            }
        }
        
        /* Perbaikan untuk textarea */
        .form-floating textarea.form-control {
            min-height: 100px;
            border-radius: 15px !important;
            padding: 1.5rem 1rem !important;
            text-align: left;
        }
        
        .form-floating textarea.form-control:focus {
            min-height: 120px;
        }
        
        /* Perbaikan untuk select */
        .form-floating>.form-select {
            padding-top: 1.625rem;
            padding-bottom: 0.625rem;
            text-align-last: center;
        }
        
        /* Header styling */
        .card-header {
            padding-top: 2rem !important;
            padding-bottom: 1rem !important;
        }
        
        /* Toggle password */
        .password-wrapper {
            position: relative;
        }
        
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6c757d;
            cursor: pointer;
            z-index: 10;
        }
        
        .password-toggle:hover {
            color: #007bff;
        }
        
        /* Adjust form floating for password toggle */
        .form-floating .form-control.password-field {
            padding-right: 45px;
        }
        
        /* Center placeholder text */
        .form-control::placeholder {
            text-align: center;
            color: transparent;
        }
        
        .form-control:focus::placeholder {
            color: #6c757d;
        }
        
        /* Center the text in select */
        .form-select {
            background-position: right 1rem center;
        }
    </style>
</head>

<body id="bgLogin">
    <div class="container-fluid px-4">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10">
                <div class="card shadow-lg border-0 login-card">
                    <div class="card-header bg-transparent border-0 text-center">
                        <h4 class="fw-bold text-primary mb-2"><i class="fas fa-user-plus me-2"></i>Registrasi Akun</h4>
                        <p class="text-muted small mb-0">Buat akun untuk mengakses sistem sekolah</p>
                    </div>
                    <div class="card-body p-0">
                        <form action="proses-register.php" method="POST" enctype="multipart/form-data">
                            <div class="form-grid">
                                <!-- Bagian Kiri: Upload Foto -->
                                <div class="photo-section">
                                    <img src="<?= $main_url ?>asset/image/default.png" alt="Preview Foto"
                                        id="imgPreview" class="img-preview shadow-lg transition-all">
                                    <div class="text-center mt-3">
                                        <label class="form-label fw-bold text-muted">Foto Profil</label>
                                        <input class="form-control form-control-sm rounded-pill mt-2" type="file" name="foto"
                                            id="imageInput" accept="image/*" onchange="previewImage()">
                                        <div class="form-text small text-muted mt-1">Format: JPG, PNG. Max: 1 MB.</div>
                                    </div>
                                    <div class="mt-4 text-center">
                                        <span class="small">Sudah punya akun?<br>
                                            <a href="login.php" class="text-decoration-none fw-bold">
                                                Login disini
                                            </a>
                                        </span>
                                    </div>
                                </div>
                                
                                <!-- Bagian Kanan: Form Input -->
                                <div class="form-section">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input class="form-control rounded-pill" name="username" type="text"
                                                    placeholder="Username" required autocomplete="off">
                                                <label>Username</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input class="form-control rounded-pill" name="nama" type="text"
                                                    placeholder="Nama Lengkap" required>
                                                <label>Nama Lengkap</label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row g-3 mt-1">
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <select class="form-select rounded-pill" name="jabatan" required>
                                                    <option value="" selected disabled>-- Pilih Status --</option>
                                                    <option value="Siswa">Siswa</option>
                                                    <option value="Guru">Guru / Staf</option>
                                                </select>
                                                <label>Mendaftar Sebagai</label>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating password-wrapper">
                                                <input class="form-control rounded-pill password-field" name="password" type="password"
                                                    placeholder="Password" minlength="4" required id="password">
                                                <label>Password</label>
                                                <button type="button" class="password-toggle" id="togglePassword">
                                                    <i class="fas fa-lock"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row g-3 mt-1">
                                        <div class="col-md-6">
                                            <div class="form-floating password-wrapper">
                                                <input class="form-control rounded-pill password-field" name="konfirmasi_password"
                                                    type="password" placeholder="Ulangi Password" required id="confirmPassword">
                                                <label>Ulangi Password</label>
                                                <button type="button" class="password-toggle" id="toggleConfirmPassword">
                                                    <i class="fas fa-lock"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input class="form-control rounded-pill" name="telepon" type="text"
                                                    placeholder="No. Telepon">
                                                <label>No. Telepon (Opsional)</label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-floating mt-3">
                                        <textarea class="form-control" name="alamat" placeholder="Alamat"
                                            style="height: 100px; border-radius: 15px"></textarea>
                                        <label>Alamat Domisili</label>
                                    </div>
                                    
                                    <button type="submit" name="register"
                                        class="btn btn-primary col-12 btn-register mt-4 transition-all">
                                        <i class="fas fa-paper-plane me-1"></i> Daftar Sekarang
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewImage() {
            const image = document.querySelector('#imageInput');
            const imgPreview = document.querySelector('#imgPreview');

            if (image.files && image.files[0]) {
                const oFReader = new FileReader();
                oFReader.readAsDataURL(image.files[0]);

                oFReader.onload = function (oFREvent) {
                    imgPreview.src = oFREvent.target.result;
                    imgPreview.classList.add('transition-all');
                }
            }
        }
        
        // Menambahkan efek hover untuk preview gambar
        document.addEventListener('DOMContentLoaded', function() {
            const imgPreview = document.querySelector('#imgPreview');
            imgPreview.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.05)';
            });
            
            imgPreview.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });
            
            // Toggle password visibility
            const togglePassword = document.getElementById('togglePassword');
            const password = document.getElementById('password');
            
            const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
            const confirmPassword = document.getElementById('confirmPassword');
            
            togglePassword.addEventListener('click', function() {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                
                // Toggle icon
                if (type === 'text') {
                    this.innerHTML = '<i class="fas fa-eye"></i>';
                    this.setAttribute('title', 'Sembunyikan password');
                } else {
                    this.innerHTML = '<i class="fas fa-eye-slash"></i>';
                    this.setAttribute('title', 'Tampilkan password');
                }
            });
            
            toggleConfirmPassword.addEventListener('click', function() {
                const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
                confirmPassword.setAttribute('type', type);
                
                // Toggle icon
                if (type === 'text') {
                    this.innerHTML = '<i class="fas fa-eye"></i>';
                    this.setAttribute('title', 'Sembunyikan password');
                } else {
                    this.innerHTML = '<i class="fas fa-eye-slash"></i>';
                    this.setAttribute('title', 'Tampilkan password');
                }
            });
            
            // Password strength indicator (opsional)
            password.addEventListener('input', function() {
                const passwordValue = this.value;
                const strengthIndicator = document.getElementById('passwordStrength');
                
                if (!strengthIndicator) {
                    // Create strength indicator if it doesn't exist
                    const indicator = document.createElement('div');
                    indicator.id = 'passwordStrength';
                    indicator.className = 'small mt-1';
                    this.parentNode.parentNode.appendChild(indicator);
                }
                
                // Simple password strength check
                let strength = '';
                let strengthClass = '';
                
                if (passwordValue.length === 0) {
                    strength = '';
                } else if (passwordValue.length < 4) {
                    strength = 'Lemah';
                    strengthClass = 'text-danger';
                } else if (passwordValue.length < 8) {
                    strength = 'Sedang';
                    strengthClass = 'text-warning';
                } else {
                    strength = 'Kuat';
                    strengthClass = 'text-success';
                }
                
                if (strengthIndicator) {
                    if (strength) {
                        strengthIndicator.innerHTML = `Kekuatan password: <span class="${strengthClass} fw-bold">${strength}</span>`;
                    } else {
                        strengthIndicator.innerHTML = '';
                    }
                }
            });
            
            // Confirm password match check
            confirmPassword.addEventListener('input', function() {
                const passwordValue = password.value;
                const confirmValue = this.value;
                
                if (confirmValue.length > 0 && passwordValue !== confirmValue) {
                    this.style.borderColor = '#dc3545';
                } else {
                    this.style.borderColor = '';
                }
            });
        });
    </script>
</body>

</html>