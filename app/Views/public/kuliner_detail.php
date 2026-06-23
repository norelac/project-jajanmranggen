<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .detail-img-main {
        height: 400px;
        object-fit: cover;
        border-radius: 24px;
        border: 1px solid var(--border-color);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    }
    .thumbnail-img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 12px;
        cursor: pointer;
        border: 2px solid transparent;
        transition: all 0.2s ease;
    }
    .thumbnail-img:hover, .thumbnail-img.active {
        border-color: var(--primary);
    }
    #detail-map {
        height: 300px;
        border-radius: 20px;
        border: 1px solid var(--border-color);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        z-index: 10;
    }
    .review-bubble {
        background: #F8FAFC;
        border-radius: 16px;
        padding: 20px;
        border: 1px solid var(--border-color);
        margin-bottom: 16px;
    }
    .rating-select {
        color: #94A3B8;
        font-size: 1.5rem;
        cursor: pointer;
        display: inline-flex;
        gap: 4px;
    }
    .rating-select i:hover, .rating-select i.active {
        color: #FFB800;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="row g-4 animate-fade-in-up">
    <!-- Image Gallery & Details -->
    <div class="col-lg-7">
        <div class="d-flex flex-column gap-3">
            <!-- Main Photo -->
            <?php 
            $primaryFilename = 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=800&auto=format&fit=crop';
            foreach ($photos as $p) {
                if ($p['is_primary']) {
                    $primaryFilename = base_url('uploads/' . $p['filename']);
                    break;
                }
            }
            if (empty($photos) == false && empty($primaryFilename)) {
                $primaryFilename = base_url('uploads/' . $photos[0]['filename']);
            }
            ?>
            <img src="<?= $primaryFilename ?>" id="main-image" class="detail-img-main w-100" alt="<?= esc($kuliner['name']) ?>">
            
            <!-- Gallery Thumbnails -->
            <?php if (!empty($photos) && count($photos) > 1): ?>
                <div class="d-flex gap-2 flex-wrap">
                    <?php foreach ($photos as $idx => $photo): ?>
                        <img src="<?= base_url('uploads/' . $photo['filename']) ?>" 
                             class="thumbnail-img <?= $photo['is_primary'] ? 'active' : '' ?>" 
                             onclick="changeImage(this, '<?= base_url('uploads/' . $photo['filename']) ?>')" 
                             alt="thumbnail">
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="card card-premium p-4 mt-3">
                <h4 class="font-heading mb-3">Deskripsi Kuliner</h4>
                <p class="text-muted leading-relaxed" style="white-space: pre-line;">
                    <?= esc($kuliner['description'] ?: 'Tidak ada deskripsi tambahan mengenai kuliner ini.') ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Info Panel & Map -->
    <div class="col-lg-5">
        <div class="d-flex flex-column gap-4">
            
            <!-- Quick Info Card -->
            <div class="card card-premium p-4 shadow-sm">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="badge-category"><?= esc($kuliner['category_name']) ?></span>
                    <?php if ($kuliner['is_promoted']): ?>
                        <span class="badge-promoted"><i class="fa-solid fa-crown me-1"></i> SPONSORED</span>
                    <?php endif; ?>
                </div>

                <h3 class="font-heading my-2"><?= esc($kuliner['name']) ?></h3>

                <!-- Rating -->
                <div class="d-flex align-items-center gap-2 mb-4">
                    <div class="stars-wrapper fs-5">
                        <?php 
                        $ratingInt = floor($kuliner['average_rating']);
                        for ($i = 1; $i <= 5; $i++) {
                            if ($i <= $ratingInt) {
                                echo '<i class="fa-solid fa-star"></i>';
                            } else {
                                echo '<i class="fa-regular fa-star"></i>';
                            }
                        }
                        ?>
                    </div>
                    <span class="fw-bold text-dark fs-5"><?= number_format($kuliner['average_rating'], 1) ?></span>
                    <span class="text-muted small">(<?= count($reviews) ?> Ulasan)</span>
                </div>

                <!-- Favorite & Directions Action Buttons -->
                <div class="d-flex gap-2 mb-4">
                    <!-- Favorite Action -->
                    <?php if (session()->get('logged_in')): ?>
                        <form action="<?= base_url('kuliner/favorite/toggle') ?>" method="POST" class="flex-grow-1">
                            <?= csrf_field() ?>
                            <input type="hidden" name="kuliner_id" value="<?= esc($kuliner['id']) ?>">
                            <button type="submit" class="btn w-100 py-3 d-flex align-items-center justify-content-center gap-2 <?= $isFavorite ? 'btn-danger' : 'btn-outline-danger' ?>" style="border-radius: 12px;">
                                <i class="fa-<?= $isFavorite ? 'solid' : 'regular' ?> fa-heart"></i>
                                <?= $isFavorite ? 'Favorit' : 'Tambah Favorit' ?>
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="<?= base_url('login') ?>" class="btn btn-outline-danger flex-grow-1 py-3 d-flex align-items-center justify-content-center gap-2" style="border-radius: 12px;">
                            <i class="fa-regular fa-heart"></i> Tambah Favorit
                        </a>
                    <?php endif; ?>

                    <!-- Rute / Directions -->
                    <?php if ($kuliner['latitude'] && $kuliner['longitude']): ?>
                        <a href="https://www.google.com/maps/dir/?api=1&destination=<?= esc($kuliner['latitude']) ?>,<?= esc($kuliner['longitude']) ?>" 
                           target="_blank" 
                           class="btn btn-premium flex-grow-1 py-3 d-flex align-items-center justify-content-center gap-2">
                            <i class="fa-solid fa-diamond-turn-right"></i> Petunjuk Rute
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Address -->
                <div class="d-flex align-items-start gap-3 text-muted small mb-2 border-top pt-3">
                    <i class="fa-solid fa-location-dot text-primary fs-5 mt-1 flex-shrink-0"></i>
                    <div>
                        <strong class="text-dark">Alamat</strong>
                        <p class="mb-0 mt-1 text-secondary"><?= esc($kuliner['address']) ?></p>
                    </div>
                </div>
            </div>

            <!-- Leaflet Map Placement -->
            <div class="card card-premium p-4 shadow-sm">
                <h5 class="font-heading mb-3"><i class="fa-solid fa-map-location-dot text-primary me-2"></i> Lokasi Peta</h5>
                <div id="detail-map"></div>
            </div>

        </div>
    </div>
</div>

<!-- Reviews Section -->
<div class="row g-4 mt-4 mb-5">
    <div class="col-lg-7">
        <div class="card card-premium p-4">
            <h4 class="font-heading mb-4">Ulasan Pembeli (<?= count($reviews) ?>)</h4>
            
            <!-- List Reviews -->
            <div class="reviews-list">
                <?php if (empty($reviews)): ?>
                    <div class="text-center py-4 text-muted">
                        <i class="fa-regular fa-comments fs-2 mb-2"></i>
                        <p class="mb-0">Belum ada ulasan untuk tempat ini. Jadilah yang pertama memberikan ulasan!</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($reviews as $rev): ?>
                        <div class="review-bubble animate-fade-in-up">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="font-heading mb-0 text-dark"><?= esc($rev['username']) ?></h6>
                                <span class="text-muted small"><?= date('d M Y H:i', strtotime($rev['created_at'])) ?></span>
                            </div>
                            <div class="stars-wrapper mb-2 small">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fa-<?= $i <= $rev['rating'] ? 'solid' : 'regular' ?> fa-star"></i>
                                <?php endfor; ?>
                            </div>
                            <p class="mb-0 text-secondary small"><?= esc($rev['comment'] ?: 'Hanya memberikan rating.') ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Submit Review Form -->
            <div class="submit-review-form border-top pt-4 mt-4">
                <h5 class="font-heading mb-3">Tulis Ulasan Anda</h5>
                <?php if (session()->get('logged_in')): ?>
                    <form action="<?= base_url('kuliner/review/store') ?>" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="kuliner_id" value="<?= esc($kuliner['id']) ?>">
                        
                        <!-- Star Selection -->
                        <div class="mb-3">
                            <label class="form-label small fw-semibold d-block">Rating Anda</label>
                            <div class="rating-select" id="star-selector">
                                <i class="fa-regular fa-star" data-rating="1"></i>
                                <i class="fa-regular fa-star" data-rating="2"></i>
                                <i class="fa-regular fa-star" data-rating="3"></i>
                                <i class="fa-regular fa-star" data-rating="4"></i>
                                <i class="fa-regular fa-star" data-rating="5"></i>
                            </div>
                            <input type="hidden" name="rating" id="rating-value" value="" required>
                        </div>

                        <!-- Review Comment -->
                        <div class="mb-3">
                            <label for="comment" class="form-label small fw-semibold">Komentar / Ulasan</label>
                            <textarea name="comment" id="comment" rows="4" class="form-control" style="border-radius: 12px;" placeholder="Tulis bagaimana cita rasa makanan, pelayanan, atau kebersihan tempat makan ini..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-premium py-2 px-4">Kirim Ulasan</button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-warning border-0 p-3 small mb-0" style="border-radius: 12px; background-color: #fff3cd; color: #664d03;">
                        <i class="fa-solid fa-lock me-1"></i> Anda harus <a href="<?= base_url('login') ?>" class="alert-link">login</a> terlebih dahulu untuk mengirimkan ulasan.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Leaflet.js Detail Map Setup
    document.addEventListener('DOMContentLoaded', function() {
        const lat = <?= esc($kuliner['latitude']) ?>;
        const lng = <?= esc($kuliner['longitude']) ?>;
        
        const map = L.map('detail-map').setView([lat, lng], 15);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        const customIcon = L.divIcon({
            className: 'custom-pin-marker',
            iconAnchor: [0, 24],
            popupAnchor: [0, -36],
            html: `
                <span style="
                    background-color: <?= $kuliner['is_promoted'] ? '#FFB800' : '#FF5A36' ?>;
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
                " />
            `
        });

        L.marker([lat, lng], {icon: customIcon}).addTo(map)
            .bindPopup('<h6 class="font-heading mb-0"><?= esc($kuliner['name']) ?></h6><p class="text-muted small mb-0"><?= esc($kuliner['address']) ?></p>').openPopup();
    });

    // Image Swap Helper
    function changeImage(el, src) {
        document.getElementById('main-image').src = src;
        document.querySelectorAll('.thumbnail-img').forEach(function(img) {
            img.classList.remove('active');
        });
        el.classList.add('active');
    }

    // Star Rating Selection Selector
    const stars = document.querySelectorAll('#star-selector i');
    const ratingVal = document.getElementById('rating-value');
    
    stars.forEach(function(star) {
        star.addEventListener('click', function() {
            const rating = this.getAttribute('data-rating');
            ratingVal.value = rating;
            
            stars.forEach(function(s, idx) {
                if (idx < rating) {
                    s.classList.remove('fa-regular');
                    s.classList.add('fa-solid', 'active');
                } else {
                    s.classList.remove('fa-solid', 'active');
                    s.classList.add('fa-regular');
                }
            });
        });
    });
</script>
<?= $this->endSection() ?>
