<?= $this->extend('layouts/contributor') ?>

<?= $this->section('content') ?>

<div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: 20px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="font-heading mb-1">Daftar Pengajuan Kuliner</h4>
            <p class="text-muted small mb-0">Kelola dan lihat status pengajuan tempat kuliner Anda.</p>
        </div>
        <a href="<?= base_url('contributor/kuliner/create') ?>" class="btn btn-premium d-flex align-items-center gap-2">
            <i class="fa-solid fa-circle-plus"></i> Tambah Kuliner Baru
        </a>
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
                <?php if (empty($kulinerList)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-utensils fs-1 d-block mb-3 text-secondary opacity-50"></i>
                            <h5>Belum Ada Data Kuliner</h5>
                            <p class="small text-muted mb-3">Mulailah dengan menambahkan tempat kuliner pertama Anda.</p>
                            <a href="<?= base_url('contributor/kuliner/create') ?>" class="btn btn-premium btn-sm">Tambah Sekarang</a>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($kulinerList as $item): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <?php if ($item['primary_photo']): ?>
                                        <img src="<?= base_url('uploads/' . $item['primary_photo']) ?>" class="rounded-3" style="width: 60px; height: 60px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-light rounded-3 d-flex align-items-center justify-content-center text-muted" style="width: 60px; height: 60px;"><i class="fa-solid fa-utensils"></i></div>
                                    <?php endif; ?>
                                    <div>
                                        <strong class="text-dark d-block"><?= esc($item['name']) ?></strong>
                                        <span class="text-muted small"><i class="fa-solid fa-map-marker-alt me-1 text-primary"></i> <?= esc($item['address']) ?></span>
                                    </div>
                                </div>
                            </td>
                            <td><?= esc($item['category_name']) ?></td>
                            <td>
                                <?php if ($item['status'] === 'approved'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success py-2 px-3 rounded-pill fw-semibold">Disetujui / Aktif</span>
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
                                    <div class="text-muted small mt-1" style="font-size: 0.7rem;">S/d: <?= date('d M Y H:i', strtotime($item['promoted_until'])) ?></div>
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
                                <div class="d-flex gap-2">
                                    <a href="<?= base_url('contributor/kuliner/edit/' . esc($item['id'])) ?>" class="btn btn-sm btn-light border" title="Edit"><i class="fa-regular fa-edit text-primary"></i></a>
                                    <form action="<?= base_url('contributor/kuliner/delete/' . esc($item['id'])) ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kuliner ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-light border" title="Hapus"><i class="fa-regular fa-trash-can text-danger"></i></button>
                                    </form>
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
