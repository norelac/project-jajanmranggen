<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    #list-map {
        height: 350px;
        border-radius: 20px;
        border: 1px solid var(--border-color);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        margin-bottom: 30px;
        z-index: 10;
    }
    .filter-card {
        background: #FFFFFF;
        border: 1px solid var(--border-color);
        border-radius: 20px;
        padding: 24px;
        position: sticky;
        top: 110px;
    }
    .list-group-item-action {
        border-radius: 10px;
        margin-bottom: 4px;
        border: none;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    .list-group-item-action.active {
        background-color: rgba(255, 90, 54, 0.1);
        color: var(--primary);
    }
    .list-group-item-action:hover:not(.active) {
        background-color: #F8FAFC;
        color: var(--primary);
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="row g-4 mb-4">
    <div class="col-lg-12">
        <h2 class="font-heading mb-1"><?= esc($title) ?></h2>
        <p class="text-muted small">Temukan makanan terenak dan nikmati penjelajahan rasa di Mranggen.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Filters Sidebar -->
    <div class="col-lg-4 col-md-5">
        <div class="filter-card shadow-sm animate-fade-in-up">
            <h5 class="font-heading mb-4"><i class="fa-solid fa-sliders text-primary me-2"></i> Filter Pencarian</h5>
            
            <!-- Standard Search Form -->
            <form action="<?= base_url('kuliner') ?>" method="GET" class="mb-4">
                <?php if (!empty($category)): ?>
                    <input type="hidden" name="category" value="<?= esc($category) ?>">
                <?php endif; ?>
                <?php if (!empty($lat)): ?>
                    <input type="hidden" name="lat" value="<?= esc($lat) ?>">
                    <input type="hidden" name="lng" value="<?= esc($lng) ?>">
                    <input type="hidden" name="radius" value="<?= esc($radius) ?>">
                <?php endif; ?>

                <label class="form-label small fw-semibold">Kata Kunci</label>
                <div class="input-group border rounded-3 p-1">
                    <span class="input-group-text bg-transparent border-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" name="q" class="form-control border-0 shadow-none ps-0" placeholder="Bakso, geprek, mie..." value="<?= esc($query) ?>">
                </div>
                <button type="submit" class="btn btn-premium w-100 mt-2">Terapkan</button>
            </form>

            <hr class="my-4 border-secondary opacity-10">

            <!-- Geolocation GPS Proximity Filter -->
            <div class="mb-4">
                <label class="form-label small fw-semibold d-flex justify-content-between align-items-center">
                    <span>Proximity GPS</span>
                    <?php if (!empty($lat)): ?>
                        <span class="badge bg-success rounded-pill small">Lokasi Aktif</span>
                    <?php endif; ?>
                </label>

                <?php if (!empty($lat)): ?>
                    <div class="alert alert-info border-0 p-3 small mb-2" style="border-radius: 12px; background-color: #e0f2fe; color: #0369a1;">
                        <i class="fa-solid fa-location-crosshairs me-1 text-primary"></i> 
                        Radius: <strong><?= esc($radius) ?> km</strong> dari koordinat Anda.
                    </div>
                    <form action="<?= base_url('kuliner') ?>" method="GET" class="d-flex gap-2">
                        <?php if (!empty($category)): ?><input type="hidden" name="category" value="<?= esc($category) ?>"><?php endif; ?>
                        <?php if (!empty($query)): ?><input type="hidden" name="q" value="<?= esc($query) ?>"><?php endif; ?>
                        <input type="hidden" name="lat" value="<?= esc($lat) ?>">
                        <input type="hidden" name="lng" value="<?= esc($lng) ?>">
                        
                        <select name="radius" class="form-select border rounded-3" onchange="this.form.submit()">
                            <option value="1" <?= $radius == 1 ? 'selected' : '' ?>>Radius 1 KM</option>
                            <option value="3" <?= $radius == 3 ? 'selected' : '' ?>>Radius 3 KM</option>
                            <option value="5" <?= $radius == 5 ? 'selected' : '' ?>>Radius 5 KM</option>
                            <option value="10" <?= $radius == 10 ? 'selected' : '' ?>>Radius 10 KM</option>
                        </select>
                        <a href="<?= base_url('kuliner') . '?q=' . esc($query) . '&category=' . esc($category) ?>" class="btn btn-outline-danger" title="Nonaktifkan GPS"><i class="fa-solid fa-times-circle"></i></a>
                    </form>
                <?php else: ?>
                    <button onclick="getGPSLocation()" class="btn btn-outline-premium w-100 d-flex align-items-center justify-content-center gap-2">
                        <i class="fa-solid fa-location-dot"></i> Gunakan Lokasi GPS
                    </button>
                <?php endif; ?>
            </div>

            <hr class="my-4 border-secondary opacity-10">

            <!-- Category List -->
            <div class="mb-4">
                <label class="form-label small fw-semibold mb-3">Pilih Kategori</label>
                <div class="list-group list-group-flush">
                    <a href="<?= base_url('kuliner') . '?q=' . esc($query) . ($lat ? "&lat=$lat&lng=$lng&radius=$radius" : "") ?>" class="list-group-item list-group-item-action <?= empty($category) ? 'active' : '' ?>">
                        Semua Kategori
                    </a>
                    <?php foreach ($categories as $cat): ?>
                        <a href="<?= base_url('kuliner?category=' . esc($cat['slug'])) . (!empty($query) ? '&q=' . esc($query) : '') . ($lat ? "&lat=$lat&lng=$lng&radius=$radius" : "") ?>" class="list-group-item list-group-item-action <?= $category == $cat['slug'] ? 'active' : '' ?>">
                            <?= esc($cat['name']) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php if (!empty($category) || !empty($query) || !empty($lat)): ?>
                <a href="<?= base_url('kuliner') ?>" class="btn btn-danger w-100 py-2 border-0" style="border-radius: 10px; background-color: #EF4444;"><i class="fa-solid fa-trash me-2"></i> Reset Filter</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Culinary List & Active Map -->
    <div class="col-lg-8 col-md-7">
        <!-- Filter Map -->
        <div id="list-map" class="animate-fade-in-up"></div>

        <div class="row g-4">
            <?php if (empty($kulinerList)): ?>
                <div class="col-12 text-center py-5 card-premium p-4">
                    <i class="fa-solid fa-utensils fs-1 text-muted mb-3"></i>
                    <h5>Tidak Ada Kuliner yang Cocok</h5>
                    <p class="text-muted mb-0">Coba ubah kata kunci atau nonaktifkan filter untuk menemukan kuliner lainnya.</p>
                </div>
            <?php else: ?>
                <?php foreach ($kulinerList as $item): ?>
                    <div class="col-lg-6 col-12">
                        <div class="card card-premium h-100 d-flex flex-column animate-fade-in-up">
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
                                    <?php if (isset($item['distance'])): ?>
                                        <span class="text-muted small"><i class="fa-solid fa-location-arrow me-1"></i><?= number_format($item['distance'], 2) ?> km</span>
                                    <?php endif; ?>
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
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const mranggenCenter = [-7.025, 110.51];
        
        // If GPS coordinate exists, center the map around the user's location
        const userLat = <?= !empty($lat) ? esc($lat) : 'null' ?>;
        const userLng = <?= !empty($lng) ? esc($lng) : 'null' ?>;
        const mapCenter = (userLat && userLng) ? [userLat, userLng] : mranggenCenter;
        
        const map = L.map('list-map').setView(mapCenter, 13);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        // Draw User Location Circle if active
        if (userLat && userLng) {
            L.marker([userLat, userLng], {
                icon: L.icon({
                    iconUrl: 'https://cdn-icons-png.flaticon.com/512/3177/3177361.png',
                    iconSize: [32, 32],
                    iconAnchor: [16, 32]
                })
            }).addTo(map).bindPopup('Lokasi Anda Saat Ini').openPopup();

            const radiusMeters = <?= !empty($radius) ? esc($radius) * 1000 : 5000 ?>;
            L.circle([userLat, userLng], {
                color: '#3b82f6',
                fillColor: '#3b82f6',
                fillOpacity: 0.1,
                radius: radiusMeters
            }).addTo(map);
        }

        const kulinerData = <?= json_encode($kulinerList) ?>;
        
        kulinerData.forEach(function(item) {
            if (item.latitude && item.longitude) {
                const lat = parseFloat(item.latitude);
                const lng = parseFloat(item.longitude);
                
                let imageUrl = 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=100&auto=format&fit=crop';
                if (item.primary_photo) {
                    imageUrl = '<?= base_url('uploads/') ?>' + item.primary_photo;
                }

                // Custom pin styles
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

    function getGPSLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    window.location.href = `<?= base_url('kuliner') ?>?lat=${lat}&lng=${lng}&radius=5<?= $query ? '&q=' . esc($query) : '' ?><?= $category ? '&category=' . esc($category) : '' ?>`;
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
