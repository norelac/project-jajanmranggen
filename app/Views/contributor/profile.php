<?= $this->extend('layouts/contributor') ?>

<?= $this->section('content') ?>

<div class="row g-4 animate-fade-in-up">
    <div class="col-lg-8 col-12 mx-auto">
        <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: 20px;">
            <h4 class="font-heading mb-4 border-bottom pb-3"><i class="fa-solid fa-user-circle text-primary me-2"></i> Pengaturan Profil</h4>

            <form action="<?= base_url('contributor/profile/update') ?>" method="POST">
                <?= csrf_field() ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="username" class="form-label small fw-semibold">Nama Pengguna (Username)</label>
                        <input type="text" name="username" id="username" class="form-control" style="border-radius: 10px;" placeholder="Username" value="<?= esc($user['username']) ?>" required>
                        <?php if (isset(session()->get('errors')['username'])): ?>
                            <div class="text-danger small mt-1"><?= session()->get('errors')['username'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label small fw-semibold">Alamat Email</label>
                        <input type="email" name="email" id="email" class="form-control" style="border-radius: 10px;" placeholder="name@domain.com" value="<?= esc($user['email']) ?>" required>
                        <?php if (isset(session()->get('errors')['email'])): ?>
                            <div class="text-danger small mt-1"><?= session()->get('errors')['email'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-12">
                        <label for="phone" class="form-label small fw-semibold">Nomor WhatsApp</label>
                        <input type="text" name="phone" id="phone" class="form-control" style="border-radius: 10px;" placeholder="08123456789" value="<?= esc($user['phone']) ?>">
                        <div class="text-muted small mt-1" style="font-size: 0.75rem;">Simpan dengan format angka lengkap (contoh: 08123456789). Digunakan untuk notifikasi sistem.</div>
                        <?php if (isset(session()->get('errors')['phone'])): ?>
                            <div class="text-danger small mt-1"><?= session()->get('errors')['phone'] ?></div>
                        <?php endif; ?>
                    </div>

                    <hr class="my-4 border-secondary opacity-10">

                    <div class="col-md-12">
                        <h5 class="font-heading mb-2">Ubah Password</h5>
                        <p class="text-muted small mb-3">Kosongkan jika Anda tidak berniat mengubah password saat ini.</p>
                        
                        <label for="password" class="form-label small fw-semibold">Password Baru</label>
                        <input type="password" name="password" id="password" class="form-control" style="border-radius: 10px;" placeholder="••••••••">
                        <?php if (isset(session()->get('errors')['password'])): ?>
                            <div class="text-danger small mt-1"><?= session()->get('errors')['password'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-12 mt-4">
                        <button type="submit" class="btn btn-premium w-100 py-3">
                            <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Perubahan Profil
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
