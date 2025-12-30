<body class="sb-nav-fixed">
<nav class="sb-topnav navbar navbar-expand navbar-dark navbar-nu shadow">
    
    <a class="navbar-brand ps-3 fw-bold text-uppercase" href="<?= $main_url ?>index.php">
        <i class="fas fa-school me-2"></i>SMK NU KEJAJAR
    </a>

    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0 ms-2 text-white"
        id="sidebarToggle">
        <i class="fas fa-bars fa-lg"></i>
    </button>

    <form class="d-none d-md-inline-block ms-auto me-3">
        <span class="text-white small">
            Selamat Datang, <strong class="text-warning"><?= $_SESSION["ssUser"] ?></strong>
        </span>
    </form>

    <ul class="navbar-nav me-3 me-lg-4">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-white" id="navbarDropdown" href="#"
               role="button" data-bs-toggle="dropdown">
                <i class="fas fa-user-circle fa-fw fa-lg"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4">
                <li>
                    <a class="dropdown-item py-2" data-bs-toggle="modal" href="#mdlProfileUser">
                        <i class="fas fa-user me-2 text-primary"></i> Profile User
                    </a>
                </li>
                <li>
                    <a class="dropdown-item py-2" href="<?= $main_url ?>school/profile-sekolah.php">
                        <i class="fas fa-school me-2 text-success"></i> Profile Sekolah
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item py-2 text-danger" href="<?= $main_url ?>auth/logout.php">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a>
                </li>
            </ul>
        </li>
    </ul>

</nav>


    <?php
    $username = $_SESSION["ssUser"];
    $queryUser = mysqli_query($koneksi, "SELECT * FROM tbl_user WHERE username = '$username'");
    $profile = mysqli_fetch_array($queryUser);
    ?>

    <div class="modal fade" tabindex="-1" id="mdlProfileUser">
        <div class="modal-dialog modal-dialog-centered modal-lg"> <div class="modal-content border-0 rounded-4 shadow-lg">
                <div class="modal-header bg-light border-0 rounded-top-4">
                    <h5 class="modal-title fw-bold text-dark"><i class="fas fa-id-card me-2"></i> Profile Pengguna</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body p-4">
                    <div class="row g-4 align-items-center">
                        
                        <div class="col-md-4 text-center">
                            <div class="position-relative d-inline-block">
                                <img src="<?= $main_url ?>asset/image/<?= $profile['foto'] ?>" 
                                     class="img-fluid rounded-4 shadow" 
                                     style="width: 180px; height: 180px; object-fit: cover; border: 4px solid #fff;" 
                                     alt="Foto Profil">
                            </div>
                            <h5 class="mt-3 mb-1 fw-bold text-capitalize"><?= $profile['username'] ?></h5>
                            <span class="badge bg-primary rounded-pill"><?= $profile['jabatan'] ?></span>
                        </div>

                        <div class="col-md-8">
                            <div class="card card-body border-0 bg-light rounded-3">
                                
                                <div class="row mb-2">
                                    <label class="col-sm-4 col-form-label text-muted fw-semibold">Nama Lengkap</label>
                                    <div class="col-sm-8">
                                        <input type="text" readonly class="form-control-plaintext fw-bold text-dark" value=": <?= $profile['nama'] ?>">
                                    </div>
                                </div>

                                <div class="row mb-2">
                                    <label class="col-sm-4 col-form-label text-muted fw-semibold">Jabatan</label>
                                    <div class="col-sm-8">
                                        <input type="text" readonly class="form-control-plaintext fw-bold text-dark" value=": <?= $profile['jabatan'] ?>">
                                    </div>
                                </div>

                                <div class="row">
                                    <label class="col-sm-4 col-form-label text-muted fw-semibold">Alamat Domisili</label>
                                    <div class="col-sm-8">
                                        <input type="text" readonly class="form-control-plaintext fw-bold text-dark" value=": <?= $profile['alamat'] ?>">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary px-4 rounded-pill" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>