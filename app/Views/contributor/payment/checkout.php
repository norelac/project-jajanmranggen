<?= $this->extend('layouts/contributor') ?>

<?= $this->section('content') ?>

<div class="row g-4 animate-fade-in-up">
    <div class="col-lg-6 col-md-8 mx-auto">
        <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: 20px;">
            <h4 class="font-heading mb-4 text-center border-bottom pb-3"><i class="fa-solid fa-receipt text-primary me-2"></i> Rincian Pembayaran</h4>

            <!-- Invoice info -->
            <div class="d-flex flex-column gap-3 mb-4">
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Nomor Invoice</span>
                    <strong class="text-dark"><?= esc($invoice) ?></strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Kuliner Teriklan</span>
                    <strong class="text-dark"><?= esc($kuliner['name']) ?></strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Durasi Paket</span>
                    <strong class="text-dark"><?= esc($duration) ?> Hari</strong>
                </div>
                <hr class="my-2 border-secondary opacity-10">
                <div class="d-flex justify-content-between fs-5">
                    <span class="text-dark font-heading">Total Bayar</span>
                    <strong class="text-primary font-heading">Rp <?= number_format($amount, 0, ',', '.') ?></strong>
                </div>
            </div>

            <!-- Warning if using mock integration -->
            <?php if ($isMock): ?>
                <div class="alert alert-warning border-0 p-3 small mb-4" style="border-radius: 12px; background-color: #fff3cd; color: #664d03;">
                    <h6 class="font-heading mb-1"><i class="fa-solid fa-triangle-exclamation me-1"></i> Mode Simulasi Pembayaran</h6>
                    <p class="mb-2">API Key Midtrans belum dikonfigurasi atau tidak valid. Anda dapat mensimulasikan transaksi lunas langsung untuk pengetesan offline.</p>
                    <button onclick="simulatePayment()" class="btn btn-warning w-100 py-2 btn-sm fw-bold d-flex align-items-center justify-content-center gap-2">
                        <i class="fa-solid fa-circle-check"></i> Simulasikan Sukses (Demo Lunas)
                    </button>
                </div>
            <?php else: ?>
                <!-- Midtrans Pay button -->
                <button id="pay-button" class="btn btn-premium w-100 py-3 mb-3 d-flex align-items-center justify-content-center gap-2">
                    <i class="fa-solid fa-credit-card"></i> Bayar Sekarang (Midtrans)
                </button>
            <?php endif; ?>
            
            <a href="<?= base_url('contributor/kuliner') ?>" class="btn btn-light border w-100 py-3" style="border-radius: 12px;">Batalkan Transaksi</a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if (!$isMock): ?>
    <!-- Load Midtrans Snap JS -->
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?= esc($clientKey) ?>"></script>
    <script>
        const payButton = document.getElementById('pay-button');
        if (payButton) {
            payButton.addEventListener('click', function () {
                window.snap.pay('<?= esc($snapToken) ?>', {
                    onSuccess: function (result) {
                        alert("Pembayaran berhasil!");
                        window.location.href = "<?= base_url('contributor/kuliner') ?>";
                    },
                    onPending: function (result) {
                        alert("Menunggu pembayaran Anda.");
                        window.location.href = "<?= base_url('contributor/kuliner') ?>";
                    },
                    onError: function (result) {
                        alert("Pembayaran gagal!");
                        window.location.href = "<?= base_url('contributor/kuliner') ?>";
                    },
                    onClose: function () {
                        alert('Anda menutup popup sebelum menyelesaikan pembayaran.');
                    }
                });
            });
        }
    </script>
<?php else: ?>
    <script>
        function simulatePayment() {
            if (confirm("Simulasikan pembayaran sukses via webhook?")) {
                fetch(`<?= base_url('api/payment/notification') ?>?mock_invoice=<?= esc($invoice) ?>&status=success`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'success') {
                            alert("Simulasi pembayaran lunas sukses! Kuliner Anda sekarang berstatus sponsored.");
                            window.location.href = "<?= base_url('contributor/kuliner') ?>";
                        } else {
                            alert("Gagal melakukan simulasi: " + data.message);
                        }
                    })
                    .catch(err => {
                        alert("Terjadi kesalahan koneksi simulasi.");
                    });
            }
        }
    </script>
<?php endif; ?>
<?= $this->endSection() ?>
