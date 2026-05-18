@extends('layouts.app')

@section('title', 'Data Laporan')

@section('content')

    <!-- Pesan sukses -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tabel Laporan -->
    <div class="card">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Riwayat Laporan Anda</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Tanggal</th>
                            <th>Lokasi</th>
                            <th>Foto</th>
                            <th>Status</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporans as $index => $laporan)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $laporan->judul }}</td>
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
                                    @php
                                        $badgeClass =
                                            $laporan->status == 'Menunggu' ? 'bg-warning text-dark' :
                                            ($laporan->status == 'Diproses' ? 'bg-primary' : 'bg-success');
                                    @endphp

                                    <span class="badge {{ $badgeClass }}">
                                        {{ $laporan->status }}
                                    </span>
                                </td>

                                <!-- Aksi -->
                                <td>
                                    <a href="{{ route('laporan.edit', $laporan->id) }}"
                                       class="btn btn-warning btn-sm mb-1">
                                        Edit
                                    </a>

                                    <form action="{{ route('laporan.destroy', $laporan->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7"
                                    class="text-center text-muted">
                                    Belum ada data laporan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection