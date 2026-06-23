<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .hero-section {
        background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
        border-radius: 30px;
        padding: 60px 40px;
        color: #FFFFFF;
        position: relative;
        overflow: hidden;
        margin-bottom: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }
    .hero-section::after {
        content: '';
        position: absolute;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255, 90, 54, 0.25) 0%, transparent 70%);
        right: -50px;
        bottom: -50px;
        z-index: 1;
    }
    .hero-content {
        position: relative;
        z-index: 2;
    }
    .search-input-group {
        background: #FFFFFF;
        border-radius: 16px;
        padding: 8px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    .search-input-group input {
        border: none;
        padding: 12px 20px;
        font-size: 1rem;
        width: 100%;
    }
    .search-input-group input:focus {
        outline: none;
    }
    .category-card {
        background: #FFFFFF;
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 15px;
        text-align: center;
        text-decoration: none;
        color: var(--secondary);
        font-weight: 600;
        transition: all 0.3s ease;
        display: block;
    }
    .category-card:hover {
        border-color: var(--primary);
        box-shadow: 0 10px 20px rgba(255, 90, 54, 0.08);
        color: var(--primary);
        transform: translateY(-5px);
    }
    #home-map {
        height: 450px;
        border-radius: 24px;
        border: 1px solid var(--border-color);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        z-index: 10;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<div class="hero-section">
    <div class="row align-items-center hero-content g-4">
        <div class="col-lg-7">
            <span class="badge bg-danger bg-opacity-25 text-danger px-3 py-2 rounded-pill fw-bold mb-3" style="font-size: 0.85rem; border: 1px solid rgba(255,90,54,0.3);">
                🍜 Info Kuliner Terlengkap di Mranggen
            </span>
            <h1 class="text-white display-4 fw-extrabold mb-3" style="letter-spacing: -1px;">Mau Jajan Apa Hari Ini?</h1>
            <p class="text-white-50 fs-5 mb-4">Temukan info kuliner lezat, ulasan jujur dari pembeli, dan navigasi langsung ke lokasi dengan peta interaktif.</p>
            
            <!-- Search Form -->
            <form action="<?= base_url('kuliner') ?>" method="GET" class="search-input-group d-flex flex-column flex-md-row gap-2">
                <div class="flex-grow-1 d-flex align-items-center text-secondary">
                    <i class="fa-solid fa-magnifying-glass ms-3"></i>
                    <input type="text" name="q" placeholder="Cari bakso, sate, mie ayam, geprek..." required>
                </div>
                <button type="submit" class="btn btn-premium py-3 px-4">Temukan Jajanan</button>
            </form>
        </div>
        
        <div class="col-lg-5 d-none d-lg-block text-center">
            <div class="p-4 bg-white bg-opacity-10 rounded-4 border border-white border-opacity-10 backdrop-blur" style="backdrop-filter: blur(10px);">
                <div class="stars-wrapper mb-2 fs-4">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                <h5 class="text-white font-heading mb-1">“Info Tempat Makan Paling Valid”</h5>
                <p class="text-white-50 small mb-0">Ratusan tempat kuliner terverifikasi dengan ulasan tepercaya.</p>
            </div>
        </div>
    </div>
</div>

<!-- Proximity Location Banner -->
<div class="row mb-5 animate-fade-in-up">
    <div class="col-12">
        <div class="card border-0 shadow-sm p-4 bg-gradient" style="background: linear-gradient(135deg, rgba(255, 90, 54, 0.05) 0%, rgba(255, 184, 0, 0.05) 100%); border-radius: 20px; border: 1px solid rgba(255, 90, 54, 0.1) !important;">
            <div class="row align-items-center justify-content-between g-3">
                <div class="col-md-8">
                    <h4 class="font-heading mb-1"><i class="fa-solid fa-location-crosshairs text-primary me-2"></i> Cari Kuliner Terdekat Anda</h4>
                    <p class="text-muted mb-0 small">Aktifkan lokasi GPS Anda untuk memetakan jajanan yang ada di sekitar Anda dalam radius tertentu.</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <button onclick="getUserLocation()" class="btn btn-premium d-inline-flex align-items-center gap-2">
                        <i class="fa-solid fa-gps-fixed"></i> Temukan di Sekitar Saya
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Categories -->
<div class="mb-5">
    <h3 class="font-heading mb-4 text-center">Kategori Kuliner</h3>
    <div class="row row-cols-2 row-cols-md-4 row-cols-lg-6 g-3">
        <?php foreach ($categories as $cat): ?>
            <div class="col">
                <a href="<?= base_url('kuliner?category=' . esc($cat['slug'])) ?>" class="category-card">
                    <div class="fs-3 mb-2 text-primary">
                        <?php 
                        $icon = 'fa-bowl-food';
                        if (stripos($cat['name'], 'minuman') !== false || stripos($cat['name'], 'kopi') !== false) $icon = 'fa-mug-hot';
                        if (stripos($cat['name'], 'bakso') !== false || stripos($cat['name'], 'mie') !== false) $icon = 'fa-bowl-rice';
                        if (stripos($cat['name'], 'sate') !== false || stripos($cat['name'], 'bakar') !== false) $icon = 'fa-fire';
                        if (stripos($cat['name'], 'roti') !== false || stripos($cat['name'], 'kue') !== false) $icon = 'fa-cake-candles';
                        if (stripos($cat['name'], 'cemilan') !== false || stripos($cat['name'], 'snack') !== false) $icon = 'fa-cookie';
                        ?>
                        <i class="fa-solid <?= $icon ?>"></i>
                    </div>
                    <div class="small text-truncate"><?= esc($cat['name']) ?></div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Leaflet Map Section -->
<div class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="font-heading mb-1">Peta Kuliner Mranggen</h3>
            <p class="text-muted small mb-0">Lihat persebaran tempat makan berstatus aktif langsung pada peta.</p>
        </div>
    </div>
    <div id="home-map"></div>
</div>

<!-- Featured / Latest Items -->
<div class="mb-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h3 class="font-heading mb-1">Rekomendasi Terpopuler</h3>
            <p class="text-muted small mb-0">Daftar jajanan terbaik yang wajib dicoba di Mranggen.</p>
        </div>
        <a href="<?= base_url('kuliner') ?>" class="text-primary text-decoration-none fw-semibold">Lihat Semua <i class="fa-solid fa-arrow-right-long ms-1"></i></a>
    </div>

    <div class="row g-4">
        <?php if (empty($kulinerList)): ?>
            <div class="col-12 text-center py-5 card-premium p-4">
                <i class="fa-solid fa-utensils fs-1 text-muted mb-3"></i>
                <h5>Belum Ada Data Kuliner</h5>
                <p class="text-muted mb-0">Silakan login sebagai contributor dan ajukan jajanan favorit Anda.</p>
            </div>
        <?php else: ?>
            <?php foreach ($kulinerList as $item): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="card card-premium h-100 d-flex flex-column">
                        <div class="card-img-wrapper" style="height: 200px;">
                            <?php if ($item['is_promoted']): ?>
                                <span class="position-absolute top-0 start-0 m-3 z-3 badge-promoted">
                                    <i class="fa-solid fa-crown me-1"></i> SPONSORED
                                </span>
                            <?php endif; ?>
                            <span class="position-absolute top-0 end-0 m-3 z-3 badge-category bg-dark text-white bg-opacity-75">
                                <?= esc($item['category_name']) ?>
                            </span>
                            <?php if ($item['primary_photo']): ?>
                                <img src="<?= base_url('uploads/' . $item['primary_photo']) ?>" class="w-100 h-100 object-fit-cover" alt="<?= esc($item['name']) ?>">
                            <?php else: ?>
                                <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&auto=format&fit=crop&q=60" class="w-100 h-100 object-fit-cover" alt="default picture">
                            <?php endif; ?>
                        </div>
                        
                        <div class="card-body p-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="stars-wrapper">
                                    <i class="fa-solid fa-star small"></i>
                                    <span class="small fw-bold text-dark ms-1"><?= number_format($item['average_rating'], 1) ?></span>
                                </div>
                            </div>
                            <h5 class="card-title font-heading text-truncate mb-2" style="font-size: 1.15rem;"><?= esc($item['name']) ?></h5>
                            <p class="card-text text-muted small mb-3 flex-grow-1 text-line-clamp" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                <?= esc($item['description'] ?: 'Tidak ada deskripsi.') ?>
                            </p>
                            <div class="d-flex align-items-center text-muted small mb-3">
                                <i class="fa-solid fa-location-dot text-primary me-2 flex-shrink-0"></i>
                                <span class="text-truncate"><?= esc($item['address']) ?></span>
                            </div>
                            <a href="<?= base_url('kuliner/' . esc($item['slug'])) ?>" class="btn btn-outline-premium w-100 mt-auto">Detail Kuliner</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Leaflet.js Map Initialization
    document.addEventListener('DOMContentLoaded', function() {
        // Center around Mranggen
        const mranggenCenter = [-7.025, 110.51];
        const map = L.map('home-map').setView(mranggenCenter, 13);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        // Marker data
        const kulinerData = <?= json_encode($kulinerList) ?>;
        
        kulinerData.forEach(function(item) {
            if (item.latitude && item.longitude) {
                const lat = parseFloat(item.latitude);
                const lng = parseFloat(item.longitude);
                
                let imageUrl = 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=100&auto=format&fit=crop';
                if (item.primary_photo) {
                    imageUrl = '<?= base_url('uploads/') ?>' + item.primary_photo;
                }

                // Custom marker color depending on promo status
                const markerHtmlStyles = `
                    background-color: ${item.is_promoted ? '#FFB800' : '#FF5A36'};
                    width: 32px;
                    height: 32px;
                    display: block;
                    left: -15px;
                    top: -15px;
                    position: relative;
                    border-radius: 32px 32px 0;
                    transform: rotate(45deg);
                    border: 2px solid #FFFFFF;
                    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
                `;
                
                const customIcon = L.divIcon({
                    className: 'custom-pin-marker',
                    iconAnchor: [0, 24],
                    popupAnchor: [0, -36],
                    html: `<span style="${markerHtmlStyles}" />`
                });

                const popupContent = `
                    <div style="width: 220px; font-family: 'Plus Jakarta Sans', sans-serif;">
                        <img src="${imageUrl}" class="w-100 rounded-3 mb-2" style="height: 100px; object-fit: cover;">
                        <h6 class="font-heading mb-1 text-truncate">${item.name}</h6>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge bg-danger bg-opacity-10 text-danger small">${item.category_name}</span>
                            <span class="small fw-bold"><i class="fa-solid fa-star text-warning me-1"></i>${parseFloat(item.average_rating).toFixed(1)}</span>
                        </div>
                        <p class="text-muted small mb-2 text-truncate">${item.address}</p>
                        <a href="<?= base_url('kuliner/') ?>${item.slug}" class="btn btn-premium btn-sm w-100 py-1" style="font-size: 0.8rem;">Lihat Detail</a>
                    </div>
                `;

                L.marker([lat, lng], {icon: customIcon})
                    .addTo(map)
                    .bindPopup(popupContent);
            }
        });
    });

    // Geolocation API helper
    function getUserLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    // Redirect to search proximity
                    window.location.href = `<?= base_url('kuliner') ?>?lat=${lat}&lng=${lng}&radius=5`;
                },
                function(error) {
                    alert('Gagal mendeteksi lokasi Anda. Pastikan izin lokasi aktif.');
                }
            );
        } else {
            alert('Browser Anda tidak mendukung deteksi lokasi.');
        }
    }
</script>
<?= $this->endSection() ?>
