<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? esc($title) : 'JajanMranggen' ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <!-- Leaflet.js CSS (only loaded if map is needed, or load globally for simplicity) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Custom Premium Stylesheet -->
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
    
    <?= $this->renderSection('styles') ?>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Header / Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark glass-nav sticky-top py-3">
        <div class="container">
            <a class="navbar-brand navbar-brand-premium d-flex align-items-center gap-2 text-white" href="<?= base_url() ?>">
                <span class="p-2 bg-gradient rounded-3 text-white" style="background: linear-gradient(135deg, #FF5A36 0%, #FF9900 100%);">
                    <i class="fa-solid fa-bowl-food"></i>
                </span>
                <span style="font-weight: 800;">Jajan<span style="color: #FF5A36;">Mranggen</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                    <li class="nav-item">
                        <a class="nav-link text-white-50 px-3" href="<?= base_url() ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white-50 px-3" href="<?= base_url('kuliner') ?>">Jelajah Kuliner</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-3">
                    <?php if (session()->get('logged_in')): ?>
                        <div class="dropdown">
                            <button class="btn btn-premium dropdown-toggle d-flex align-items-center gap-2" type="button" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-regular fa-user"></i> Hai, <?= esc(session()->get('username')) ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2" aria-labelledby="userMenu" style="border-radius: 12px; overflow: hidden;">
                                <?php if (session()->get('role') === 'admin'): ?>
                                    <li><a class="dropdown-item py-2" href="<?= base_url('admin/dashboard') ?>"><i class="fa-solid fa-gauge me-2 text-primary"></i> Admin Panel</a></li>
                                <?php else: ?>
                                    <li><a class="dropdown-item py-2" href="<?= base_url('contributor/dashboard') ?>"><i class="fa-solid fa-gauge me-2 text-primary"></i> Dashboard</a></li>
                                    <li><a class="dropdown-item py-2" href="<?= base_url('contributor/profile') ?>"><i class="fa-solid fa-circle-user me-2 text-primary"></i> Profil Saya</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li><a class="dropdown-item py-2 text-danger" href="<?= base_url('logout') ?>"><i class="fa-solid fa-right-from-bracket me-2"></i> Keluar</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="<?= base_url('login') ?>" class="text-white text-decoration-none fw-semibold me-2">Masuk</a>
                        <a href="<?= base_url('register') ?>" class="btn btn-premium">Daftar</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="flex-shrink-0 my-4">
        <div class="container">
            <!-- Alert Messages -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px; background-color: #d1e7dd; color: #0f5132;">
                    <i class="fa-solid fa-circle-check me-2"></i> <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 12px; background-color: #f8d7da; color: #842029;">
                    <i class="fa-solid fa-circle-exclamation me-2"></i> <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer-dark py-5 mt-auto text-white-50">
        <div class="container">
            <div class="row g-4 justify-content-between">
                <div class="col-lg-4 col-md-6">
                    <a class="navbar-brand navbar-brand-premium d-flex align-items-center gap-2 text-white mb-3" href="<?= base_url() ?>">
                        <span class="p-2 bg-gradient rounded-3 text-white" style="background: linear-gradient(135deg, #FF5A36 0%, #FF9900 100%);">
                            <i class="fa-solid fa-bowl-food"></i>
                        </span>
                        <span style="font-weight: 800;">Jajan<span style="color: #FF5A36;">Mranggen</span></span>
                    </a>
                    <p class="small text-white-50">Temukan, ulas, dan bagikan info tempat kuliner paling enak dan legendaris di sekitar Kecamatan Mranggen. Dibuat dengan cinta untuk kuliner lokal.</p>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5 class="text-white mb-3 font-heading text-uppercase tracking-wide" style="font-size: 0.9rem;">Navigasi</h5>
                    <ul class="list-unstyled d-flex flex-column gap-2 small">
                        <li><a href="<?= base_url() ?>" class="text-white-50 text-decoration-none hover-white">Home</a></li>
                        <li><a href="<?= base_url('kuliner') ?>" class="text-white-50 text-decoration-none hover-white">Jelajah Kuliner</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-white mb-3 font-heading text-uppercase tracking-wide" style="font-size: 0.9rem;">Kontak</h5>
                    <p class="small mb-1"><i class="fa-solid fa-envelope me-2 text-primary"></i> support@jajanmranggen.com</p>
                    <p class="small"><i class="fa-solid fa-phone me-2 text-primary"></i> +62 821-3456-7890</p>
                </div>
            </div>
            <hr class="my-4 border-secondary opacity-25">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small">
                <p class="mb-0">&copy; <?= date('Y') ?> JajanMranggen. Seluruh Hak Cipta Dilindungi Undang-Undang.</p>
                <div class="d-flex gap-3">
                    <a href="#" class="text-white-50"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="text-white-50"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#" class="text-white-50"><i class="fa-brands fa-twitter"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Leaflet.js JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <?= $this->renderSection('scripts') ?>
</body>
</html>
