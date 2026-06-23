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
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="row g-4 animate-fade-in-up">
    <div class="col-lg-10 mx-auto">
        <div class="card border-0 shadow-sm p-4 bg-white" style="border-radius: 20px;">
            <h4 class="font-heading mb-4 border-bottom pb-3"><i class="fa-solid fa-store text-primary me-2"></i> Tambah Kuliner Baru</h4>

            <form action="<?= base_url('contributor/kuliner/store') ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="row g-4">
                    <!-- Kuliner Name -->
                    <div class="col-md-6">
                        <label for="name" class="form-label small fw-semibold">Nama Tempat Kuliner</label>
                        <input type="text" name="name" id="name" class="form-control" style="border-radius: 10px;" placeholder="Bakso Balungan Mas Kribo" value="<?= old('name') ?>" required>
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
                                <option value="<?= esc($cat['id']) ?>" <?= old('category_id') == $cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset(session()->get('errors')['category_id'])): ?>
                            <div class="text-danger small mt-1"><?= session()->get('errors')['category_id'] ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Description -->
                    <div class="col-md-12">
                        <label for="description" class="form-label small fw-semibold">Deskripsi / Detail Kuliner</label>
                        <textarea name="description" id="description" rows="4" class="form-control" style="border-radius: 10px;" placeholder="Menyediakan bakso balungan sapi segar dengan cita rasa kuah gurih tanpa pengawet. Menyediakan parkir luas..."><?= old('description') ?></textarea>
                    </div>

                    <!-- Address & Geocoding -->
                    <div class="col-md-12">
                        <label for="address" class="form-label small fw-semibold">Alamat Lengkap</label>
                        <textarea name="address" id="address" rows="2" class="form-control" style="border-radius: 10px;" placeholder="Jl. Raya Mranggen No. 123, Depan Pasar Mranggen, Demak" required><?= old('address') ?></textarea>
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
                        <input type="text" name="latitude" id="latitude" class="form-control" style="border-radius: 10px;" value="<?= old('latitude') ?>" placeholder="-7.0250000" readonly required>
                        <?php if (isset(session()->get('errors')['latitude'])): ?>
                            <div class="text-danger small mt-1"><?= session()->get('errors')['latitude'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label for="longitude" class="form-label small fw-semibold">Longitude</label>
                        <input type="text" name="longitude" id="longitude" class="form-control" style="border-radius: 10px;" value="<?= old('longitude') ?>" placeholder="110.510000" readonly required>
                        <?php if (isset(session()->get('errors')['longitude'])): ?>
                            <div class="text-danger small mt-1"><?= session()->get('errors')['longitude'] ?></div>
                        <?php endif; ?>
                    </div>

                    <hr class="my-4 border-secondary opacity-10">

                    <!-- Image Upload -->
                    <div class="col-md-6">
                        <label for="primary_photo" class="form-label small fw-semibold">Foto Utama Kuliner</label>
                        <input type="file" name="primary_photo" id="primary_photo" class="form-control" style="border-radius: 10px;" accept="image/*" required>
                        <div class="text-muted small mt-1" style="font-size: 0.75rem;">Maksimal ukuran file 2MB (format JPG, PNG, WEBP).</div>
                        <?php if (isset(session()->get('errors')['primary_photo'])): ?>
                            <div class="text-danger small mt-1"><?= session()->get('errors')['primary_photo'] ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-6">
                        <label for="additional_photos" class="form-label small fw-semibold">Foto Tambahan (Opsional, Bisa Lebih Dari Satu)</label>
                        <input type="file" name="additional_photos[]" id="additional_photos" class="form-control" style="border-radius: 10px;" accept="image/*" multiple>
                        <div class="text-muted small mt-1" style="font-size: 0.75rem;">Unggah gambar detail menu atau area makan Anda.</div>
                    </div>

                    <!-- Submit -->
                    <div class="col-md-12 mt-4">
                        <button type="submit" class="btn btn-premium w-100 py-3">
                            <i class="fa-solid fa-paper-plane me-2"></i> Ajukan Kuliner Baru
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
        // Center around Mranggen
        const defaultCoord = [-7.025, 110.51];
        
        map = L.map('map-selector').setView(defaultCoord, 14);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        // Click Event on Map
        map.on('click', function(e) {
            updateMarker(e.latlng.lat, e.latlng.lng);
        });
        
        // If there is old input, restore marker
        const oldLat = document.getElementById('latitude').value;
        const oldLng = document.getElementById('longitude').value;
        if (oldLat && oldLng) {
            updateMarker(parseFloat(oldLat), parseFloat(oldLng), true);
        }
    });

    function updateMarker(lat, lng, centerMap = false) {
        document.getElementById('latitude').value = lat.toFixed(7);
        document.getElementById('longitude').value = lng.toFixed(7);

        if (marker) {
            marker.setLatLng([lat, lng]);
        } else {
            marker = L.marker([lat, lng], {draggable: true}).addTo(map);
            marker.on('dragend', function(e) {
                const pos = marker.getLatLng();
                document.getElementById('latitude').value = pos.lat.toFixed(7);
                document.getElementById('longitude').value = pos.lng.toFixed(7);
            });
        }
        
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

        // Call the proxy Geocode endpoint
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
</script>
<?= $this->endSection() ?>
