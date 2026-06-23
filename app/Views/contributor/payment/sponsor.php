<?= $this->extend('layouts/contributor') ?>

<?= $this->section('styles') ?>
<style>
    .pricing-card {
        background: #FFFFFF;
        border: 1px solid var(--border-color);
        border-radius: 24px;
        padding: 40px 30px;
        text-align: center;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .pricing-card.featured {
        border-color: var(--primary);
        box-shadow: 0 10px 30px rgba(255, 90, 54, 0.1);
    }
    .pricing-card.featured::after {
        content: 'POPULER';
        position: absolute;
        top: 20px;
        right: -30px;
        background: var(--primary);
        color: white;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 4px 30px;
        transform: rotate(45deg);
    }
    .pricing-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 30px rgba(0, 0, 0, 0.05);
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="row mb-4 animate-fade-in-up">
    <div class="col-lg-8 mx-auto text-center">
        <h3 class="font-heading mb-2">Promosikan Kuliner Anda</h3>
        <p class="text-muted">Tampilkan tempat kuliner Anda di halaman utama paling atas dan naikkan omset penjualan Anda.</p>
    </div>
</div>

<div class="row g-4 justify-content-center animate-fade-in-up">
    <!-- Packet 7 Days -->
    <div class="col-md-5 col-lg-4">
        <div class="pricing-card h-100 d-flex flex-column">
            <h4 class="font-heading mb-1">Paket Standar</h4>
            <span class="text-muted small">Promosi Mingguan</span>
            
            <div class="my-4">
                <span class="fs-2 fw-bold text-dark font-heading">Rp 50.000</span>
                <span class="text-muted small">/ 7 Hari</span>
            </div>

            <ul class="list-unstyled text-start mb-5 flex-grow-1">
                <li class="mb-3"><i class="fa-solid fa-circle-check text-success me-2"></i> Tampil di halaman utama</li>
                <li class="mb-3"><i class="fa-solid fa-circle-check text-success me-2"></i> Badge "Sponsored" khusus</li>
                <li class="mb-3"><i class="fa-solid fa-circle-check text-success me-2"></i> Prioritas di list pencarian</li>
            </ul>

            <form action="<?= base_url('contributor/payment/checkout') ?>" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="kuliner_id" value="<?= esc($kuliner['id']) ?>">
                <input type="hidden" name="duration" value="7">
                <button type="submit" class="btn btn-outline-premium w-100 py-3">Pilih Paket</button>
            </form>
        </div>
    </div>

    <!-- Packet 30 Days -->
    <div class="col-md-5 col-lg-4">
        <div class="pricing-card featured h-100 d-flex flex-column">
            <h4 class="font-heading mb-1">Paket Premium</h4>
            <span class="text-muted small">Promosi Bulanan</span>
            
            <div class="my-4">
                <span class="fs-2 fw-bold text-dark font-heading">Rp 100.000</span>
                <span class="text-muted small">/ 30 Hari</span>
            </div>

            <ul class="list-unstyled text-start mb-5 flex-grow-1">
                <li class="mb-3"><i class="fa-solid fa-circle-check text-success me-2"></i> Tampil di halaman utama</li>
                <li class="mb-3"><i class="fa-solid fa-circle-check text-success me-2"></i> Badge "Sponsored" khusus</li>
                <li class="mb-3"><i class="fa-solid fa-circle-check text-success me-2"></i> Prioritas di list pencarian</li>
                <li class="mb-3"><i class="fa-solid fa-circle-check text-success me-2"></i> Hemat 30% dibanding mingguan</li>
            </ul>

            <form action="<?= base_url('contributor/payment/checkout') ?>" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="kuliner_id" value="<?= esc($kuliner['id']) ?>">
                <input type="hidden" name="duration" value="30">
                <button type="submit" class="btn btn-premium w-100 py-3">Pilih Paket</button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
