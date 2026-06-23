<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: 20px;">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h4 class="font-heading mb-1">Daftar Tempat Kuliner Terdaftar</h4>
            <p class="text-muted small mb-0">Kelola status aktifasi kuliner yang diajukan oleh mitra.</p>
        </div>
        
        <!-- Filter Form -->
        <form action="<?= base_url('admin/kuliner') ?>" method="GET" class="d-flex gap-2">
            <select name="status" class="form-select border rounded-3" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="pending" <?= $statusFilter === 'pending' ? 'selected' : '' ?>>Menunggu Review</option>
                <option value="approved" <?= $statusFilter === 'approved' ? 'selected' : '' ?>>Disetujui</option>
                <option value="rejected" <?= $statusFilter === 'rejected' ? 'selected' : '' ?>>Ditolak</option>
                <option value="closed_permanent" <?= $statusFilter === 'closed_permanent' ? 'selected' : '' ?>>Tutup Permanen</option>
            </select>
            <?php if (!empty($statusFilter)): ?>
                <a href="<?= base_url('admin/kuliner') ?>" class="btn btn-outline-secondary"><i class="fa-solid fa-times"></i></a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kuliner</th>
                    <th>Kategori</th>
                    <th>Mitra Pengaju</th>
                    <th>Status</th>
                    <th>Rating</th>
                    <th>Promosi</th>
                    <th>Aksi Administrasi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($kulinerList)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            Tidak ada data kuliner dengan status terpilih.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($kulinerList as $item): ?>
                        <tr>
                            <td>
                                <strong class="text-dark d-block"><?= esc($item['name']) ?></strong>
                                <span class="text-muted small"><?= esc($item['address']) ?></span>
                            </td>
                            <td><?= esc($item['category_name']) ?></td>
                            <td><?= esc($item['contributor_name']) ?></td>
                            <td>
                                <?php if ($item['status'] === 'approved'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success py-2 px-3 rounded-pill fw-semibold">Disetujui</span>
                                <?php elseif ($item['status'] === 'pending'): ?>
                                    <span class="badge bg-warning bg-opacity-10 text-warning py-2 px-3 rounded-pill fw-semibold">Menunggu Review</span>
                                <?php elseif ($item['status'] === 'rejected'): ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger py-2 px-3 rounded-pill fw-semibold">Ditolak</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary py-2 px-3 rounded-pill fw-semibold">Tutup Permanen</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <i class="fa-solid fa-star text-warning me-1"></i><?= number_format($item['average_rating'], 1) ?>
                            </td>
                            <td>
                                <?php if ($item['is_promoted']): ?>
                                    <span class="badge bg-warning text-dark fw-bold"><i class="fa-solid fa-crown me-1"></i>Sponsored</span>
                                    <div class="text-muted mt-1" style="font-size: 0.7rem;">S/d: <?= date('d M Y', strtotime($item['promoted_until'])) ?></div>
                                <?php else: ?>
                                    <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <?php if ($item['status'] === 'pending' || $item['status'] === 'rejected' || $item['status'] === 'closed_permanent'): ?>
                                        <form action="<?= base_url('admin/kuliner/approve/' . esc($item['id'])) ?>" method="POST" onsubmit="return confirm('Setujui kuliner ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-success py-1 px-3" style="border-radius: 8px;">Setujui</button>
                                        </form>
                                    <?php endif; ?>
                                    
                                    <?php if ($item['status'] === 'pending' || $item['status'] === 'approved'): ?>
                                        <form action="<?= base_url('admin/kuliner/reject/' . esc($item['id'])) ?>" method="POST" onsubmit="return confirm('Tolak kuliner ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-3" style="border-radius: 8px;">Tolak</button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if ($item['status'] === 'approved'): ?>
                                        <form action="<?= base_url('admin/kuliner/close/' . esc($item['id'])) ?>" method="POST" onsubmit="return confirm('Tandai kuliner ini sebagai tutup permanen?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-secondary py-1 px-3" style="border-radius: 8px;">Tutup</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
