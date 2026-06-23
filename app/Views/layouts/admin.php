<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? esc($title) : 'Admin Panel' ?> - JajanMranggen</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <!-- Custom Stylesheet -->
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">

    <style>
        .admin-wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }
        .admin-content {
            width: 100%;
            padding: 30px;
            min-height: 100vh;
            background-color: #F1F5F9;
        }
        @media (max-width: 991.98px) {
            .admin-wrapper {
                flex-direction: column;
            }
            .sidebar-premium {
                min-height: auto;
            }
        }
    </style>
    <?= $this->renderSection('styles') ?>
</head>
<body>

    <div class="admin-wrapper">
        <!-- Sidebar -->
        <nav class="sidebar-premium col-lg-2 px-0 d-flex flex-column">
            <div class="px-4 py-4 d-flex align-items-center gap-2 border-bottom border-secondary border-opacity-25">
                <span class="p-2 bg-gradient rounded-3 text-white" style="background: linear-gradient(135deg, #FF5A36 0%, #FF9900 100%);">
                    <i class="fa-solid fa-bowl-food"></i>
                </span>
                <span class="text-white font-heading" style="font-weight: 800; font-size: 1.25rem;">Jajan<span style="color: #FF5A36;">Admin</span></span>
            </div>
            
            <div class="py-3 flex-grow-1">
                <a href="<?= base_url('admin/dashboard') ?>" class="sidebar-link <?= url_is('admin/dashboard') ? 'active' : '' ?>">
                    <i class="fa-solid fa-gauge"></i> Dashboard
                </a>
                <a href="<?= base_url('admin/kuliner') ?>" class="sidebar-link <?= url_is('admin/kuliner*') ? 'active' : '' ?>">
                    <i class="fa-solid fa-utensils"></i> Kelola Kuliner
                </a>
                <a href="<?= base_url('admin/kategori') ?>" class="sidebar-link <?= url_is('admin/kategori*') ? 'active' : '' ?>">
                    <i class="fa-solid fa-tags"></i> Kelola Kategori
                </a>
                <a href="<?= base_url('admin/users') ?>" class="sidebar-link <?= url_is('admin/users*') ? 'active' : '' ?>">
                    <i class="fa-solid fa-users"></i> Kelola Users
                </a>
                <a href="<?= base_url() ?>" class="sidebar-link">
                    <i class="fa-solid fa-globe"></i> Lihat Website
                </a>
            </div>

            <div class="p-3 border-top border-secondary border-opacity-25">
                <div class="d-flex align-items-center gap-2 text-white-50 px-2 mb-3">
                    <i class="fa-regular fa-user-circle" style="font-size: 1.5rem;"></i>
                    <span class="small fw-semibold"><?= esc(session()->get('username')) ?></span>
                </div>
                <a href="<?= base_url('logout') ?>" class="btn btn-danger w-100 py-2 border-0" style="border-radius: 10px; background-color: #EF4444;">
                    <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                </a>
            </div>
        </nav>

        <!-- Page Content -->
        <div class="admin-content d-flex flex-column">
            <!-- Topbar / Greeting -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="font-heading mb-0"><?= isset($title) ? esc($title) : 'Dashboard' ?></h2>
                <div class="text-muted small">
                    <i class="fa-regular fa-calendar me-1"></i> <?= date('d M Y') ?>
                </div>
            </div>

            <!-- Alerts -->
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

            <div class="flex-grow-1">
                <?= $this->renderSection('content') ?>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
