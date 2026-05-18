@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Statistik Laporan -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h6 class="card-title">Total Laporan</h6>
                    <h2 class="mb-0">{{ $totalLaporan }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning">
                <div class="card-body">
                    <h6 class="card-title">Menunggu</h6>
                    <h2 class="mb-0">{{ $menunggu }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h6 class="card-title">Diproses</h6>
                    <h2 class="mb-0">{{ $diproses }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h6 class="card-title">Selesai</h6>
                    <h2 class="mb-0">{{ $selesai }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Laporan -->
    <div class="card">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Daftar Laporan</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>Pelapor</th>
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th>Tanggal</th>
                            <th>Lokasi</th>
                            <th>Foto</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporans as $laporan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $laporan->user->name ?? '-' }}</td>
                                <td>{{ $laporan->judul }}</td>
                                <td>{{ $laporan->deskripsi }}</td>
                                <td>{{ $laporan->tanggal }}</td>

                                <!-- Lokasi -->
                                <td>
                                    {{ $laporan->lokasi }}<br>

                                    @if($laporan->latitude && $laporan->longitude)
                                        <a href="https://www.google.com/maps?q={{ $laporan->latitude }},{{ $laporan->longitude }}"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-primary mt-1">
                                            Lihat Lokasi
                                        </a>
                                    @endif
                                </td>

                                <!-- Foto -->
                                <td>
                                    @if($laporan->foto)
                                        <img src="{{ asset('storage/' . $laporan->foto) }}"
                                             width="100"
                                             class="img-thumbnail"
                                             alt="Foto Laporan">
                                    @else
                                        <span class="text-muted">Tidak ada foto</span>
                                    @endif
                                </td>

                                <!-- Status -->
                                <td>
                                    <form action="{{ route('admin.updateStatus', $laporan->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('PUT')

                                        <select name="status"
                                                class="form-select form-select-sm">
                                            <option value="Menunggu"
                                                {{ $laporan->status == 'Menunggu' ? 'selected' : '' }}>
                                                Menunggu
                                            </option>
                                            <option value="Diproses"
                                                {{ $laporan->status == 'Diproses' ? 'selected' : '' }}>
                                                Diproses
                                            </option>
                                            <option value="Selesai"
                                                {{ $laporan->status == 'Selesai' ? 'selected' : '' }}>
                                                Selesai
                                            </option>
                                        </select>
                                </td>

                                <!-- Tombol Update -->
                                <td>
                                        <button type="submit"
                                                class="btn btn-success btn-sm">
                                            Update
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9"
                                    class="text-center text-muted">
                                    Belum ada laporan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection