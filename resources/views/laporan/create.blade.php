@extends('layouts.app')

@section('title', 'Tambah Laporan')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-body p-4">
                <h2 class="fw-bold mb-4 text-success">Tambah Laporan</h2>

                {{-- Menampilkan error validasi --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('laporan.store') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    {{-- Judul dengan dropdown + opsi Lainnya --}}
                    <div class="mb-3">
                        <label class="form-label">Judul</label>

                        <select id="judul_select"
                                class="form-select"
                                onchange="toggleJudulLainnya()">
                            <option value="">-- Pilih Judul Laporan --</option>
                            <option value="Sampah Menumpuk">Sampah Menumpuk</option>
                            <option value="Pencemaran Sungai">Pencemaran Sungai</option>
                            <option value="Pohon Tumbang">Pohon Tumbang</option>
                            <option value="Jalan Rusak">Jalan Rusak</option>
                            <option value="Banjir">Banjir</option>
                            <option value="Kebakaran Hutan">Kebakaran Hutan</option>
                            <option value="Pembuangan Limbah">Pembuangan Limbah</option>
                            <option value="Polusi Udara">Polusi Udara</option>
                            <option value="Saluran Tersumbat">Saluran Tersumbat</option>
                            <option value="Tanah Longsor">Tanah Longsor</option>
                            <option value="lainnya">Lainnya...</option>
                        </select>

                        <input type="hidden"
                               name="judul"
                               id="judul"
                               value="{{ old('judul') }}">

                        <div id="judul_lainnya_container"
                             class="mt-2"
                             style="display: none;">
                            <input type="text"
                                   id="judul_lainnya"
                                   class="form-control"
                                   placeholder="Masukkan judul laporan baru">
                        </div>

                        <small class="text-muted">
                            Pilih judul dari daftar atau pilih "Lainnya" untuk menulis judul sendiri.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi"
                                  class="form-control"
                                  rows="5"
                                  required>{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date"
                               name="tanggal"
                               class="form-control"
                               value="{{ old('tanggal') }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lokasi (Deskripsi Alamat)</label>
                        <input type="text"
                               name="lokasi"
                               class="form-control"
                               value="{{ old('lokasi') }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pilih Titik Lokasi pada Peta</label>
                        <div id="map"
                             class="rounded border"
                             style="height: 400px;"></div>
                    </div>

                    <input type="hidden"
                           name="latitude"
                           id="latitude"
                           value="{{ old('latitude') }}">

                    <input type="hidden"
                           name="longitude"
                           id="longitude"
                           value="{{ old('longitude') }}">

                    <div class="alert alert-info">
                        <strong>Latitude:</strong>
                        <span id="lat-display">-</span>
                        <br>
                        <strong>Longitude:</strong>
                        <span id="lng-display">-</span>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Foto Laporan</label>
                        <input type="file"
                               name="foto"
                               class="form-control"
                               accept="image/*">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            Simpan
                        </button>

                        <a href="{{ route('laporan.index') }}"
                           class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
    // Dropdown Judul
    function toggleJudulLainnya() {
        const select = document.getElementById('judul_select');
        const hiddenInput = document.getElementById('judul');
        const container = document.getElementById('judul_lainnya_container');
        const inputLainnya = document.getElementById('judul_lainnya');

        if (select.value === 'lainnya') {
            container.style.display = 'block';
            hiddenInput.value = inputLainnya.value;
            inputLainnya.required = true;
        } else {
            container.style.display = 'none';
            inputLainnya.required = false;
            inputLainnya.value = '';
            hiddenInput.value = select.value;
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const inputLainnya = document.getElementById('judul_lainnya');
        const hiddenInput = document.getElementById('judul');
        const select = document.getElementById('judul_select');

        inputLainnya.addEventListener('input', function () {
            hiddenInput.value = this.value;
        });

        const oldJudul = hiddenInput.value;
        const optionValues = Array.from(select.options).map(option => option.value);

        if (oldJudul && optionValues.includes(oldJudul)) {
            select.value = oldJudul;
        } else if (oldJudul) {
            select.value = 'lainnya';
            document.getElementById('judul_lainnya_container').style.display = 'block';
            inputLainnya.value = oldJudul;
            inputLainnya.required = true;
        }

        // Leaflet Map
        let defaultLat = -0.8917;
        let defaultLng = 119.8707;

        let oldLat = document.getElementById('latitude').value;
        let oldLng = document.getElementById('longitude').value;

        if (oldLat && oldLng) {
            defaultLat = parseFloat(oldLat);
            defaultLng = parseFloat(oldLng);
        }

        const map = L.map('map').setView([defaultLat, defaultLng], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        let marker = L.marker([defaultLat, defaultLng], {
            draggable: true
        }).addTo(map);

        function updateCoordinates(lat, lng) {
            document.getElementById('latitude').value = lat.toFixed(7);
            document.getElementById('longitude').value = lng.toFixed(7);

            document.getElementById('lat-display').textContent = lat.toFixed(7);
            document.getElementById('lng-display').textContent = lng.toFixed(7);
        }

        updateCoordinates(defaultLat, defaultLng);

        map.on('click', function (e) {
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;

            marker.setLatLng([lat, lng]);
            updateCoordinates(lat, lng);
        });

        marker.on('dragend', function () {
            const position = marker.getLatLng();
            updateCoordinates(position.lat, position.lng);
        });

        if (navigator.geolocation && !oldLat && !oldLng) {
            navigator.geolocation.getCurrentPosition(function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;

                map.setView([lat, lng], 15);
                marker.setLatLng([lat, lng]);
                updateCoordinates(lat, lng);
            });
        }
    });
</script>
@endpush