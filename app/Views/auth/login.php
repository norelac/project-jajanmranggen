<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<h3 class="text-center font-heading mb-4">Masuk ke Akun Anda</h3>

<form action="<?= base_url('login') ?>" method="POST">
    <?= csrf_field() ?>
    
    <div class="mb-3">
        <label for="email" class="form-label small fw-semibold">Alamat Email</label>
        <input type="email" name="email" id="email" class="form-control auth-input" placeholder="name@domain.com" value="<?= old('email') ?>" required>
        <?php if (isset(session()->get('errors')['email'])): ?>
            <div class="text-danger small mt-1"><?= session()->get('errors')['email'] ?></div>
        <?php endif; ?>
    </div>
    
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <label for="password" class="form-label small fw-semibold mb-0">Password</label>
        </div>
        <input type="password" name="password" id="password" class="form-control auth-input" placeholder="••••••••" required>
        <?php if (isset(session()->get('errors')['password'])): ?>
            <div class="text-danger small mt-1"><?= session()->get('errors')['password'] ?></div>
        <?php endif; ?>
    </div>
    
    <button type="submit" class="btn btn-premium w-100 py-3 mb-3">
        <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk Sekarang
    </button>
</form>

<div class="text-center mt-3">
    <p class="small text-white-50 mb-0">Belum punya akun? <a href="<?= base_url('register') ?>" class="text-primary fw-semibold text-decoration-none">Daftar di sini</a></p>
</div>
<?= $this->endSection() ?>
