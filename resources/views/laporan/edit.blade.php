@extends('layouts.app')

@section('title', 'Edit Laporan')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-body p-4">
                <h2 class="fw-bold mb-4 text-success">Edit Laporan Lingkungan</h2>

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

                <form action="{{ route('laporan.update', $laporan->id) }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Judul --}}
                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text"
                               name="judul"
                               class="form-control"
                               value="{{ old('judul', $laporan->judul) }}"
                               required>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi"
                                  class="form-control"
                                  rows="5"
                                  required>{{ old('deskripsi', $laporan->deskripsi) }}</textarea>
                    </div>

                    {{-- Tanggal --}}
                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date"
                               name="tanggal"
                               class="form-control"
                               value="{{ old('tanggal', $laporan->tanggal) }}"
                               required>
                    </div>

                    {{-- Lokasi --}}
                    <div class="mb-3">
                        <label class="form-label">Lokasi</label>
                        <input type="text"
                               name="lokasi"
                               class="form-control"
                               value="{{ old('lokasi', $laporan->lokasi) }}"
                               required>
                    </div>

                    {{-- Peta --}}
                    <div class="mb-3">
                        <label class="form-label">Pilih Titik Lokasi pada Peta</label>
                        <div id="map"
                             class="rounded border"
                             style="height: 400px;"></div>
                    </div>

                    {{-- Koordinat tersembunyi --}}
                    <input type="hidden"
                           name="latitude"
                           id="latitude"
                           value="{{ old('latitude', $laporan->latitude) }}">

                    <input type="hidden"
                           name="longitude"
                           id="longitude"
                           value="{{ old('longitude', $laporan->longitude) }}">

                    {{-- Menampilkan koordinat --}}
                    <div class="alert alert-info">
                        <strong>Latitude:</strong>
                        <span id="lat-display">-</span>
                        <br>
                        <strong>Longitude:</strong>
                        <span id="lng-display">-</span>
                    </div>

                    {{-- Status --}}
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="Menunggu"
                                {{ old('status', $laporan->status) == 'Menunggu' ? 'selected' : '' }}>
                                Menunggu
                            </option>
                            <option value="Diproses"
                                {{ old('status', $laporan->status) == 'Diproses' ? 'selected' : '' }}>
                                Diproses
                            </option>
                            <option value="Selesai"
                                {{ old('status', $laporan->status) == 'Selesai' ? 'selected' : '' }}>
                                Selesai
                            </option>
                        </select>
                    </div>

                    {{-- Upload Foto --}}
                    <div class="mb-3">
                        <label class="form-label">Foto Laporan</label>
                        <input type="file"
                               name="foto"
                               class="form-control"
                               accept="image/*">
                    </div>

                    {{-- Preview Foto Lama --}}
                    @if($laporan->foto)
                        <div class="mb-4">
                            <label class="form-label">Foto Saat Ini</label><br>
                            <img src="{{ asset('storage/' . $laporan->foto) }}"
                                 width="200"
                                 class="img-thumbnail"
                                 alt="Foto Laporan">
                        </div>
                    @endif

                    {{-- Tombol --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">
                            Update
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
document.addEventListener('DOMContentLoaded', function () {
    // Koordinat default
    let defaultLat =
        parseFloat(document.getElementById('latitude').value) || -0.8917;
    let defaultLng =
        parseFloat(document.getElementById('longitude').value) || 119.8707;

    // Inisialisasi peta
    const map = L.map('map').setView([defaultLat, defaultLng], 13);

    // Tile OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Marker
    let marker = L.marker([defaultLat, defaultLng], {
        draggable: true
    }).addTo(map);

    // Update koordinat ke form
    function updateCoordinates(lat, lng) {
        document.getElementById('latitude').value = lat.toFixed(7);
        document.getElementById('longitude').value = lng.toFixed(7);

        document.getElementById('lat-display').textContent = lat.toFixed(7);
        document.getElementById('lng-display').textContent = lng.toFixed(7);
    }

    // Tampilkan koordinat awal
    updateCoordinates(defaultLat, defaultLng);

    // Klik peta
    map.on('click', function (e) {
        const lat = e.latlng.lat;
        const lng = e.latlng.lng;

        marker.setLatLng([lat, lng]);
        updateCoordinates(lat, lng);
    });

    // Drag marker
    marker.on('dragend', function () {
        const position = marker.getLatLng();
        updateCoordinates(position.lat, position.lng);
    });
});
</script>
@endpush