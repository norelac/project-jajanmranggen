<?= $this->extend('layouts/contributor') ?>

<?= $this->section('styles') ?>
<style>
    #map-selector {
        height: 350px;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        margin-top: 10px;
        z-index: 10;
    }
    .img-preview-card {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        width: 120px;
        height: 120px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    }
    .img-preview-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .img-delete-btn {
        position: absolute;
        top: 5px;
        right: 5px;
        background: rgba(220, 53, 69, 0.9);
        color: white;
        border: none;
        border-radius: 50%;
        width: 26px;
        height: 26px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .img-delete-btn:hover {
        background: rgb(220, 53, 69);
        transform: scale(1.1);
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="row g-4 animate-fade-in-up">
    <div class="col-lg-10 mx-auto">
        <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: 20px;">
            <h4 class="font-heading mb-4 border-bottom pb-3"><i class="fa-solid fa-store text-primary me-2"></i> Edit Tempat Kuliner</h4>

            <form action="<?= base_url('contributor/kuliner/update/' . esc($kuliner['id'])) ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="row g-4">
                    <!-- Kuliner Name -->
                    <div class="col-md-6">
                        <label for="name" class="form-label small fw-semibold">Nama Tempat Kuliner</label>
                        <input type="text" name="name" id="name" class="form-control" style="border-radius: 10px;" value="<?= old('name', $kuliner['name']) ?>" required>
                        <?php if (isset(session()->get('errors')['name'])): ?>
                            <div class="text-danger small mt-1"><?= session()->get('errors')['name'] ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Category -->
                    <div class="col-md-6">
                        <label for="category_id" class="form-label small fw-semibold">Kategori Kuliner</label>
                        <select name="category_id" id="category_id" class="form-select" style="border-radius: 10px;" required>
                            <option value="">Pilih Kategori</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= esc($cat['id']) ?>" <?= old('category_id', $kuliner['category_id']) == $cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset(session()->get('errors')['category_id'])): ?>
                            <div class="text-danger small mt-1"><?= session()->get('errors')['category_id'] ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Description -->
                    <div class="col-md-12">
                        <label for="description" class="form-label small fw-semibold">Deskripsi / Detail Kuliner</label>
                        <textarea name="description" id="description" rows="4" class="form-control" style="border-radius: 10px;"><?= old('description', $kuliner['description']) ?></textarea>
                    </div>

                    <!-- Address -->
                    <div class="col-md-12">
                        <label for="address" class="form-label small fw-semibold">Alamat Lengkap</label>
                        <textarea name="address" id="address" rows="2" class="form-control" style="border-radius: 10px;" required><?= old('address', $kuliner['address']) ?></textarea>
                        <?php if (isset(session()->get('errors')['address'])): ?>
                            <div class="text-danger small mt-1"><?= session()->get('errors')['address'] ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Map Selection Leaflet -->
                    <div class="col-md-12">
                        <label class="form-label small fw-semibold d-flex justify-content-between align-items-center">
                            <span>Tentukan Titik Koordinat Peta</span>
                            <span class="text-muted small">Cari alamat atau klik langsung pada peta untuk memposisikan pin</span>
                        </label>
                        
                        <!-- Address Finder Search Box -->
                        <div class="input-group mb-2">
                            <input type="text" id="map-search-input" class="form-control" style="border-radius: 10px 0 0 10px;" placeholder="Cari lokasi (cth: Pasar Mranggen Demak)">
                            <button type="button" class="btn btn-premium py-2 px-3" style="border-radius: 0 10px 10px 0;" onclick="searchGeocode()"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
                        </div>
                        <div id="geocode-results" class="list-group small mb-2 d-none" style="max-height: 200px; overflow-y: auto;"></div>

                        <div id="map-selector"></div>
                    </div>

                    <!-- Coordinates inputs -->
                    <div class="col-md-6">
                        <label for="latitude" class="form-label small fw-semibold">Latitude</label>
                        <input type="text" name="latitude" id="latitude" class="form-control" style="border-radius: 10px;" value="<?= old('latitude', $kuliner['latitude']) ?>" placeholder="-7.0250000" readonly required>
                        <?php if (isset(session()->get('errors')['latitude'])): ?>
                            <div class="text-danger small mt-1"><?= session()->get('errors')['latitude'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label for="longitude" class="form-label small fw-semibold">Longitude</label>
                        <input type="text" name="longitude" id="longitude" class="form-control" style="border-radius: 10px;" value="<?= old('longitude', $kuliner['longitude']) ?>" placeholder="110.510000" readonly required>
                        <?php if (isset(session()->get('errors')['longitude'])): ?>
                            <div class="text-danger small mt-1"><?= session()->get('errors')['longitude'] ?></div>
                        <?php endif; ?>
                    </div>

                    <hr class="my-4 border-secondary opacity-10">

                    <!-- Photos Section -->
                    <div class="col-md-6">
                        <label for="primary_photo" class="form-label small fw-semibold">Ganti Foto Utama</label>
                        <input type="file" name="primary_photo" id="primary_photo" class="form-control mb-3" style="border-radius: 10px;" accept="image/*">
                        
                        <?php if ($primaryPhoto): ?>
                            <div class="d-flex flex-column gap-1">
                                <span class="small text-muted">Foto Utama Saat Ini:</span>
                                <div class="img-preview-card">
                                    <img src="<?= base_url('uploads/' . $primaryPhoto['filename']) ?>" alt="primary photo">
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label for="additional_photos" class="form-label small fw-semibold">Tambah Foto Lainnya (Bisa Lebih Dari Satu)</label>
                        <input type="file" name="additional_photos[]" id="additional_photos" class="form-control mb-3" style="border-radius: 10px;" accept="image/*" multiple>
                        
                        <?php if (!empty($additionalPhotos)): ?>
                            <div class="d-flex flex-column gap-2">
                                <span class="small text-muted">Foto Tambahan (Klik tanda silang merah untuk menghapus):</span>
                                <div class="d-flex gap-2 flex-wrap">
                                    <?php foreach ($additionalPhotos as $photo): ?>
                                        <div class="img-preview-card" id="photo-card-<?= $photo['id'] ?>">
                                            <img src="<?= base_url('uploads/' . $photo['filename']) ?>" alt="additional">
                                            <button type="button" class="img-delete-btn" onclick="queuePhotoDeletion(<?= $photo['id'] ?>)" title="Hapus Foto">
                                                <i class="fa-solid fa-times"></i>
                                            </button>
                                            <!-- Hidden inputs for deleting queued photos -->
                                            <input type="checkbox" name="delete_photos[]" value="<?= $photo['id'] ?>" id="delete-check-<?= $photo['id'] ?>" class="d-none">
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Submit -->
                    <div class="col-md-12 mt-4 border-top pt-4">
                        <button type="submit" class="btn btn-premium w-100 py-3">
                            <i class="fa-solid fa-save me-2"></i> Perbarui Data Kuliner
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let map, marker;
    
    document.addEventListener('DOMContentLoaded', function() {
        const latVal = parseFloat(document.getElementById('latitude').value || -7.025);
        const lngVal = parseFloat(document.getElementById('longitude').value || 110.51);
        
        map = L.map('map-selector').setView([latVal, lngVal], 15);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        // Marker setting
        marker = L.marker([latVal, lngVal], {draggable: true}).addTo(map);
        marker.on('dragend', function(e) {
            const pos = marker.getLatLng();
            document.getElementById('latitude').value = pos.lat.toFixed(7);
            document.getElementById('longitude').value = pos.lng.toFixed(7);
        });

        // Click Event on Map
        map.on('click', function(e) {
            updateMarker(e.latlng.lat, e.latlng.lng);
        });
    });

    function updateMarker(lat, lng, centerMap = false) {
        document.getElementById('latitude').value = lat.toFixed(7);
        document.getElementById('longitude').value = lng.toFixed(7);
        marker.setLatLng([lat, lng]);
        
        if (centerMap) {
            map.setView([lat, lng], 16);
        }
    }

    // Geocoding function
    function searchGeocode() {
        const query = document.getElementById('map-search-input').value;
        const resultsDiv = document.getElementById('geocode-results');
        
        if (!query) return;

        resultsDiv.classList.remove('d-none');
        resultsDiv.innerHTML = '<div class="list-group-item text-center">Mencari lokasi...</div>';

        fetch(`<?= base_url('contributor/kuliner/geocode') ?>?q=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {
                resultsDiv.innerHTML = '';
                if (data.length === 0) {
                    resultsDiv.innerHTML = '<div class="list-group-item text-muted">Lokasi tidak ditemukan.</div>';
                    return;
                }

                data.forEach(item => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'list-group-item list-group-item-action py-2';
                    btn.innerHTML = `<i class="fa-solid fa-map-pin text-primary me-2"></i>${item.display_name}`;
                    btn.onclick = function() {
                        const lat = parseFloat(item.lat);
                        const lng = parseFloat(item.lon);
                        updateMarker(lat, lng, true);
                        resultsDiv.classList.add('d-none');
                        document.getElementById('map-search-input').value = item.display_name;
                    };
                    resultsDiv.appendChild(btn);
                });
            })
            .catch(err => {
                resultsDiv.innerHTML = '<div class="list-group-item text-danger">Terjadi kesalahan koneksi.</div>';
            });
    }

    // Client-side photo deletion trigger
    function queuePhotoDeletion(photoId) {
        if (confirm('Yakin ingin menghapus foto ini? Penghapusan akan diproses permanen setelah Anda klik tombol simpan.')) {
            const check = document.getElementById('delete-check-' + photoId);
            const card = document.getElementById('photo-card-' + photoId);
            if (check) {
                check.checked = true;
                card.style.opacity = '0.3';
                card.style.border = '2px dashed red';
            }
        }
    }
</script>
<?= $this->endSection() ?>
