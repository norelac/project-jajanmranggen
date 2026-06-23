<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: 20px;">
    <h5 class="font-heading mb-4">Daftar Pengguna Terdaftar</h5>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Username</th>
                    <th>Email</th>
                    <th>No. WhatsApp</th>
                    <th>Role (Hak Akses)</th>
                    <th>Tanggal Mendaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td>
                            <strong class="text-dark"><?= esc($user['username']) ?></strong>
                            <?php if ($user['id'] == session()->get('user_id')): ?>
                                <span class="badge bg-primary ms-1 small">Anda</span>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($user['email']) ?></td>
                        <td><?= esc($user['phone'] ?: '-') ?></td>
                        <td>
                            <?php if ($user['role'] === 'admin'): ?>
                                <span class="badge bg-danger bg-opacity-10 text-danger py-2 px-3 rounded-pill fw-semibold">Admin</span>
                            <?php else: ?>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary py-2 px-3 rounded-pill fw-semibold">Contributor</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('d M Y H:i', strtotime($user['created_at'])) ?></td>
                        <td>
                            <?php if ($user['id'] != session()->get('user_id')): ?>
                                <form action="<?= base_url('admin/users/delete/' . esc($user['id'])) ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini? Semua kuliner yang diajukan oleh pengguna ini juga akan ikut terhapus.')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 8px;">
                                        <i class="fa-regular fa-trash-can"></i> Hapus
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="text-muted small">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
