<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="row g-4">
    <!-- List Categories -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: 20px;">
            <h5 class="font-heading mb-4">Daftar Kategori</h5>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Kategori</th>
                            <th>Slug</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($categories)): ?>
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    Belum ada kategori yang ditambahkan.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($categories as $cat): ?>
                                <tr>
                                    <td><strong><?= esc($cat['name']) ?></strong></td>
                                    <td><code><?= esc($cat['slug']) ?></code></td>
                                    <td class="small text-muted"><?= esc($cat['description'] ?: '-') ?></td>
                                    <td>
                                        <form action="<?= base_url('admin/kategori/delete/' . esc($cat['id'])) ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Semua kuliner dengan kategori ini akan terkunci (RESTRICT).')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger" style="border-radius: 8px;">
                                                <i class="fa-regular fa-trash-can"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Create Category Form -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: 20px;">
            <h5 class="font-heading mb-4">Tambah Kategori Baru</h5>

            <form action="<?= base_url('admin/kategori/store') ?>" method="POST">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="name" class="form-label small fw-semibold">Nama Kategori</label>
                    <input type="text" name="name" id="name" class="form-control" style="border-radius: 10px;" placeholder="Minuman & Kopi" value="<?= old('name') ?>" required>
                    <?php if (isset(session()->get('errors')['name'])): ?>
                        <div class="text-danger small mt-1"><?= session()->get('errors')['name'] ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label small fw-semibold">Deskripsi</label>
                    <textarea name="description" id="description" rows="3" class="form-control" style="border-radius: 10px;" placeholder="Kopi, teh, soda, jus, dsb."><?= old('description') ?></textarea>
                </div>

                <button type="submit" class="btn btn-premium w-100 py-3">
                    <i class="fa-solid fa-plus-circle me-1"></i> Tambah Kategori
                </button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
