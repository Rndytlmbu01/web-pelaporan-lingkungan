@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <!-- Statistik -->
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

    <!-- Grafik -->
    <div class="card">
        <div class="card-body">
            <h5 class="fw-bold mb-4">Grafik Status Laporan</h5>

            <div style="max-width: 500px; margin: auto;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('statusChart');

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Menunggu', 'Diproses', 'Selesai'],
                datasets: [{
                    data: [
                        {{ $menunggu }},
                        {{ $diproses }},
                        {{ $selesai }}
                    ],
                    backgroundColor: [
                        '#ffc107',
                        '#0d6efd',
                        '#198754'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
@endpush