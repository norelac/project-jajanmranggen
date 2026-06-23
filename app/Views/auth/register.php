<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<h3 class="text-center font-heading mb-4">Daftar Akun Baru</h3>

<form action="<?= base_url('register') ?>" method="POST">
    <?= csrf_field() ?>
    
    <div class="mb-3">
        <label for="username" class="form-label small fw-semibold">Nama Pengguna (Username)</label>
        <input type="text" name="username" id="username" class="form-control auth-input" placeholder="johndoe" value="<?= old('username') ?>" required>
        <?php if (isset(session()->get('errors')['username'])): ?>
            <div class="text-danger small mt-1"><?= session()->get('errors')['username'] ?></div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label small fw-semibold">Alamat Email</label>
        <input type="email" name="email" id="email" class="form-control auth-input" placeholder="name@domain.com" value="<?= old('email') ?>" required>
        <?php if (isset(session()->get('errors')['email'])): ?>
            <div class="text-danger small mt-1"><?= session()->get('errors')['email'] ?></div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label for="phone" class="form-label small fw-semibold">Nomor WhatsApp (Aktif)</label>
        <input type="text" name="phone" id="phone" class="form-control auth-input" placeholder="08123456789" value="<?= old('phone') ?>">
        <div class="text-white-50 small mt-1" style="font-size: 0.75rem;">Digunakan untuk pengiriman notifikasi status iklan kuliner Anda.</div>
        <?php if (isset(session()->get('errors')['phone'])): ?>
            <div class="text-danger small mt-1"><?= session()->get('errors')['phone'] ?></div>
        <?php endif; ?>
    </div>
    
    <div class="mb-4">
        <label for="password" class="form-label small fw-semibold">Password</label>
        <input type="password" name="password" id="password" class="form-control auth-input" placeholder="••••••••" required>
        <?php if (isset(session()->get('errors')['password'])): ?>
            <div class="text-danger small mt-1"><?= session()->get('errors')['password'] ?></div>
        <?php endif; ?>
    </div>
    
    <button type="submit" class="btn btn-premium w-100 py-3 mb-3">
        <i class="fa-solid fa-user-plus me-2"></i> Daftar Akun
    </button>
</form>

<div class="text-center mt-3">
    <p class="small text-white-50 mb-0">Sudah punya akun? <a href="<?= base_url('login') ?>" class="text-primary fw-semibold text-decoration-none">Masuk di sini</a></p>
</div>
<?= $this->endSection() ?>
