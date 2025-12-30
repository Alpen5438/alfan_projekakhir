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
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Login - SMK NU Kejajar</title>

    <link href="<?= $main_url ?>asset/sb-admin/css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <link rel="icon" type="image/x-icon" href="<?= $main_url ?>asset/image/toga.png">

    <style>
        body#bgLogin {
            background: url("../asset/image/<?= $data['gambar'] ?>") center/cover no-repeat;
            min-height: 100vh;
            position: relative;
        }

        body#bgLogin::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, .55);
            backdrop-filter: blur(0px);
            z-index: 0;
        }

        #layoutAuthentication {
            position: relative;
            z-index: 1;
        }

        .login-card {
            background: rgba(255, 255, 255, .92);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            animation: fadeSlide 0.7s ease;
        }
/* 
        @keyframes fadeSlide {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        } */

        .form-control {
            border-radius: 30px;
            padding-left: 45px;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 18px;
            transform: translateY(-50%);
            color: #6c757d;
        }

        .btn-login {
            border-radius: 30px;
            padding: 10px;
            font-weight: 600;
        }

        .login-title {
            font-weight: 600;
            letter-spacing: .5px;
        }
    </style>
</head>

<body id="bgLogin">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container mt-1">
                    <div class="row justify-content-center">
                        <div class="col-lg-5">
                            <div class="card shadow-lg border-0 login-card mt-5">
                                <div class="card-header bg-transparent border-0 text-center pt-4">
                                    <img src="<?= $main_url ?>asset/image/toga.png" width="70" class="mb-2">
                                    <h4 class="login-title">Login SMK NU Kejajar</h4>
                                    <p class="text-muted small mb-0">Silakan masuk untuk melanjutkan</p>
                                </div>

                                <div class="card-body px-4 py-4">
                                    <form action="proseslogin.php" method="POST">

                                        <div class="form-floating mb-3 position-relative">
                                            <!-- <i class="fas fa-user input-icon"></i> -->
                                            <input class="form-control" id="username" name="username" type="text"
                                                pattern="[A-Za-z0-9]{3,}"
                                                title="kombinasi angka dan huruf minimal 3 karakter"
                                                placeholder="Username" autocomplete="off" required>
                                            <label for="username">Username</label>
                                        </div>

                                        <div class="form-floating mb-4 position-relative">
                                            <!-- <i class="fas fa-lock input-icon"></i> -->
                                            <input class="form-control" id="inputPassword" type="password"
                                                name="password" placeholder="Password" minlength="4" required>
                                            <label for="inputPassword"> Password</label>
                                        </div>

                                        <button type="submit" name="login" class="btn btn-primary col-12 btn-login">
                                            <i class="fas fa-sign-in-alt me-1"></i> Login
                                        </button>
                                    </form>
                                    <div class="text-center mt-3">
                                        <span class="small text-muted">Belum punya akun?</span>
                                        <a href="register.php" class="small text-decoration-none fw-bold ms-1">Daftar
                                            Akun Siswa</a>
                                    </div>
                                </div>

                                <div class="card-footer bg-transparent border-0 text-center pb-4">
                                    <div class="text-muted small">
                                        © <?= date("Y") ?> SMK NU Kejajar
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= $main_url ?>asset/sb-admin/js/scripts.js"></script>
</body>

</html>