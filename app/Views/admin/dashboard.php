<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<!-- Stat Widgets Grid -->
<div class="row g-4 mb-4">
    <!-- Stat 1 -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-4 bg-white d-flex align-items-center justify-content-between flex-row" style="border-radius: 20px;">
            <div>
                <span class="text-muted small fw-semibold">Total Kuliner</span>
                <h2 class="font-heading mb-0 mt-1"><?= esc($totalKuliner) ?></h2>
            </div>
            <span class="p-3 rounded-4 bg-primary bg-opacity-10 text-primary">
                <i class="fa-solid fa-utensils fs-4"></i>
            </span>
        </div>
    </div>
    
    <!-- Stat 2 -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-4 bg-white d-flex align-items-center justify-content-between flex-row" style="border-radius: 20px;">
            <div>
                <span class="text-muted small fw-semibold">Pending Review</span>
                <h2 class="font-heading mb-0 mt-1 <?= $pendingKuliner > 0 ? 'text-warning animate-pulse' : '' ?>"><?= esc($pendingKuliner) ?></h2>
            </div>
            <span class="p-3 rounded-4 bg-warning bg-opacity-10 text-warning">
                <i class="fa-solid fa-clock-rotate-left fs-4"></i>
            </span>
        </div>
    </div>

    <!-- Stat 3 -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-4 bg-white d-flex align-items-center justify-content-between flex-row" style="border-radius: 20px;">
            <div>
                <span class="text-muted small fw-semibold">Total Pengguna</span>
                <h2 class="font-heading mb-0 mt-1 text-info"><?= esc($totalUsers) ?></h2>
            </div>
            <span class="p-3 rounded-4 bg-info bg-opacity-10 text-info">
                <i class="fa-solid fa-users fs-4"></i>
            </span>
        </div>
    </div>

    <!-- Stat 4 -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-4 bg-white d-flex align-items-center justify-content-between flex-row" style="border-radius: 20px;">
            <div>
                <span class="text-muted small fw-semibold">Pendapatan Sponsor</span>
                <h2 class="font-heading mb-0 mt-1 text-success" style="font-size: 1.5rem;">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></h2>
            </div>
            <span class="p-3 rounded-4 bg-success bg-opacity-10 text-success">
                <i class="fa-solid fa-hand-holding-dollar fs-4"></i>
            </span>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent culinary submissions needing review -->
    <div class="col-lg-12">
        <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: 20px;">
            <h5 class="font-heading mb-4"><i class="fa-solid fa-list-check text-primary me-2"></i> Pengajuan Kuliner Terbaru</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Kuliner</th>
                            <th>Kategori</th>
                            <th>Pengaju (Mitra)</th>
                            <th>Status</th>
                            <th>Tanggal Diajukan</th>
                            <th>Aksi Cepat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentKuliner)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Tidak ada pengajuan kuliner baru.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recentKuliner as $item): ?>
                                <tr>
                                    <td>
                                        <strong class="text-dark d-block"><?= esc($item['name']) ?></strong>
                                        <span class="text-muted small"><?= esc($item['address']) ?></span>
                                    </td>
                                    <td><?= esc($item['category_name']) ?></td>
                                    <td><?= esc($item['username']) ?></td>
                                    <td>
                                        <?php if ($item['status'] === 'approved'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success py-2 px-3 rounded-pill fw-semibold">Disetujui</span>
                                        <?php elseif ($item['status'] === 'pending'): ?>
                                            <span class="badge bg-warning bg-opacity-10 text-warning py-2 px-3 rounded-pill fw-semibold">Menunggu Review</span>
                                        <?php elseif ($item['status'] === 'rejected'): ?>
                                            <span class="badge bg-danger bg-opacity-10 text-danger py-2 px-3 rounded-pill fw-semibold">Ditolak</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary py-2 px-3 rounded-pill fw-semibold">Tutup</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= date('d M Y H:i', strtotime($item['created_at'])) ?></td>
                                    <td>
                                        <?php if ($item['status'] === 'pending'): ?>
                                            <div class="d-flex gap-2">
                                                <form action="<?= base_url('admin/kuliner/approve/' . esc($item['id'])) ?>" method="POST" onsubmit="return confirm('Setujui kuliner ini?')">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-sm btn-success px-3" style="border-radius: 8px;">Setujui</button>
                                                </form>
                                                <form action="<?= base_url('admin/kuliner/reject/' . esc($item['id'])) ?>" method="POST" onsubmit="return confirm('Tolak kuliner ini?')">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-sm btn-outline-danger px-3" style="border-radius: 8px;">Tolak</button>
                                                </form>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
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
