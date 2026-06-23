<?= $this->extend('layouts/contributor') ?>

<?= $this->section('content') ?>

<div class="row g-4 mb-4">
    <!-- Stat Cards -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 bg-white d-flex align-items-center justify-content-between flex-row" style="border-radius: 20px;">
            <div>
                <span class="text-muted small fw-semibold">Total Pengajuan</span>
                <h2 class="font-heading mb-0 mt-1"><?= esc($totalSubmitted) ?></h2>
            </div>
            <span class="p-3 rounded-4 bg-primary bg-opacity-10 text-primary">
                <i class="fa-solid fa-file-invoice fs-4"></i>
            </span>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 bg-white d-flex align-items-center justify-content-between flex-row" style="border-radius: 20px;">
            <div>
                <span class="text-muted small fw-semibold">Disetujui</span>
                <h2 class="font-heading mb-0 mt-1 text-success"><?= esc($totalApproved) ?></h2>
            </div>
            <span class="p-3 rounded-4 bg-success bg-opacity-10 text-success">
                <i class="fa-solid fa-circle-check fs-4"></i>
            </span>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 bg-white d-flex align-items-center justify-content-between flex-row" style="border-radius: 20px;">
            <div>
                <span class="text-muted small fw-semibold">Menunggu Review</span>
                <h2 class="font-heading mb-0 mt-1 text-warning"><?= esc($totalPending) ?></h2>
            </div>
            <span class="p-3 rounded-4 bg-warning bg-opacity-10 text-warning">
                <i class="fa-solid fa-clock fs-4"></i>
            </span>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Submissions -->
    <div class="col-lg-12">
        <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: 20px;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="font-heading mb-0">Kuliner Baru Diajukan</h4>
                <a href="<?= base_url('contributor/kuliner') ?>" class="btn btn-outline-premium btn-sm">Lihat Semua</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Kuliner</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Rating</th>
                            <th>Promosi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentSubmissions)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="fa-regular fa-folder-open fs-3 mb-2 d-block"></i>
                                    Anda belum pernah mengajukan tempat kuliner.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recentSubmissions as $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <?php if ($item['primary_photo']): ?>
                                                <img src="<?= base_url('uploads/' . $item['primary_photo']) ?>" class="rounded-3" style="width: 48px; height: 48px; object-fit: cover;">
                                            <?php else: ?>
                                                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center text-muted" style="width: 48px; height: 48px;"><i class="fa-solid fa-utensils"></i></div>
                                            <?php endif; ?>
                                            <div>
                                                <strong class="text-dark d-block"><?= esc($item['name']) ?></strong>
                                                <span class="text-muted small"><?= esc($item['address']) ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= esc($item['category_name']) ?></td>
                                    <td>
                                        <?php if ($item['status'] === 'approved'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success py-2 px-3 rounded-pill fw-semibold">Aktif / Disetujui</span>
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
                                            <?php if ($item['status'] === 'approved'): ?>
                                                <a href="<?= base_url('contributor/payment/sponsor/' . esc($item['id'])) ?>" class="btn btn-sm btn-outline-warning text-dark d-inline-flex align-items-center gap-1">
                                                    <i class="fa-solid fa-rocket"></i> Promosikan
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted small">-</span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="<?= base_url('contributor/kuliner/edit/' . esc($item['id'])) ?>" class="btn btn-sm btn-light border" title="Edit"><i class="fa-regular fa-edit"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
