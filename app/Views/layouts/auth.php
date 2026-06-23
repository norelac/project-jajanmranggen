<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? esc($title) : 'Autentikasi' ?> - JajanMranggen</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <!-- Custom Stylesheet -->
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 50%, #FF5A36 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
        }
        .auth-container {
            width: 100%;
            max-width: 450px;
            padding: 15px;
        }
        .auth-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 24px;
            color: #FFFFFF;
            padding: 40px 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
        .auth-input {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #FFFFFF;
            border-radius: 12px;
            padding: 12px 16px;
            transition: all 0.3s ease;
        }
        .auth-input:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: #FF5A36;
            color: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(255, 90, 54, 0.25);
        }
        .auth-input::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }
    </style>
</head>
<body>

    <div class="auth-container animate-fade-in-up">
        
        <!-- Logo -->
        <div class="text-center mb-4">
            <a class="d-inline-flex align-items-center gap-2 text-white text-decoration-none" href="<?= base_url() ?>">
                <span class="p-3 bg-gradient rounded-3 text-white" style="background: linear-gradient(135deg, #FF5A36 0%, #FF9900 100%); font-size: 1.5rem;">
                    <i class="fa-solid fa-bowl-food"></i>
                </span>
                <span class="font-heading" style="font-weight: 800; font-size: 2rem;">Jajan<span style="color: #FF5A36;">Mranggen</span></span>
            </a>
        </div>

        <!-- Alert messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show border-0" role="alert" style="border-radius: 12px; background-color: rgba(25, 135, 84, 0.2); color: #75ec9c;">
                <i class="fa-solid fa-circle-check me-2"></i> <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show border-0" role="alert" style="border-radius: 12px; background-color: rgba(220, 53, 69, 0.2); color: #ff858d;">
                <i class="fa-solid fa-circle-exclamation me-2"></i> <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Card content -->
        <div class="auth-card">
            <?= $this->renderSection('content') ?>
        </div>

        <div class="text-center mt-4">
            <a href="<?= base_url() ?>" class="text-white-50 small text-decoration-none"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda</a>
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
