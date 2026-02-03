@extends('layouts.main')

@section('judul')
    Dashboard Utama
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">

            {{-- Header --}}
            <div class="row mb-4 text-center">
                <div class="col-12">
                    <h1 class="fw-bold mb-2" style="font-size: 2rem;">
                        👋 Selamat Datang di <span class="text-primary">Dashboard Klinik!</span>
                    </h1>
                    <p class="text-muted fs-5">Ringkasan data dan informasi terbaru untuk operasional klinik Anda.</p>
                    <hr class="w-25 mx-auto">
                </div>
            </div>

            {{-- Info Box --}}
            <div class="row g-4">

                {{-- Total Karyawan --}}
                <div class="col-md-3">
                    <div class="card border-0 shadow-lg text-white bg-gradient-info position-relative overflow-hidden hover-scale"
                        style="border-radius: 20px;">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-3x mb-3"></i>
                            <h3 class="fw-bold">{{ $totalKaryawan ?? '0' }}</h3>
                            <p>Total Karyawan</p>
                            <a href="{{ route('karyawan.index') }}" class="stretched-link text-white fw-semibold">Lihat
                                Detail</a>
                        </div>
                    </div>
                </div>

                {{-- Total Jenis Karyawan --}}
                <div class="col-md-3">
                    <div class="card border-0 shadow-lg text-white bg-gradient-success position-relative overflow-hidden hover-scale"
                        style="border-radius: 20px;">
                        <div class="card-body text-center">
                            <i class="fas fa-briefcase fa-3x mb-3"></i>
                            <h3 class="fw-bold">{{ $totalJenisKaryawan ?? '0' }}</h3>
                            <p>Total Jenis Karyawan</p>
                            <a href="{{ route('jeniskaryawan.index') }}" class="stretched-link text-white fw-semibold">Lihat
                                Detail</a>
                        </div>
                    </div>
                </div>

                {{-- Tunjangan Aktif --}}
                <div class="col-md-3">
                    <div class="card border-0 shadow-lg text-white bg-gradient-warning position-relative overflow-hidden hover-scale"
                        style="border-radius: 20px;">
                        <div class="card-body text-center">
                            <i class="fas fa-money-check-alt fa-3x mb-3"></i>
                            <h3 class="fw-bold">{{ $totalTunjanganAktif ?? '0' }}</h3>
                            <p>Tunjangan Aktif</p>
                            <a href="{{ route('tunjangan.index') }}" class="stretched-link text-white fw-semibold">Lihat
                                Detail</a>
                        </div>
                    </div>
                </div>

                {{-- Total Jasa Medis --}}
                <div class="col-md-3">
                    <div class="card border-0 shadow-lg text-white bg-gradient-danger position-relative overflow-hidden hover-scale"
                        style="border-radius: 20px;">
                        <div class="card-body text-center">
                            <i class="fas fa-hand-holding-medical fa-3x mb-3"></i>
                            <h3 class="fw-bold">{{ $totalJasaMedis ?? '0' }}</h3>
                            <p>Total Jenis Jasa Medis</p>
                            <a href="{{ route('jasa_medis.index') }}" class="stretched-link text-white fw-semibold">Lihat
                                Detail</a>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Statistik Section --}}
            <div class="row mt-5">
                <div class="col-md-12">
                    <div class="card shadow border-0" style="border-radius: 20px;">
                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center"
                            style="border-radius: 20px 20px 0 0;">
                            <h4 class="mb-0"><i class="fas fa-chart-line me-2"></i> Statistik Utama Klinik</h4>
                            <small>{{ \Carbon\Carbon::now('Asia/Jakarta')->format('d F Y H:i') }}</small>
                        </div>
                        <div class="card-body">
                            <p class="text-muted">Berikut ini beberapa informasi penting untuk Anda:</p>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item"><i class="fas fa-chart-bar text-primary me-2"></i> Grafik
                                    pendapatan/pengeluaran bulanan</li>
                                <li class="list-group-item"><i class="fas fa-clock text-success me-2"></i> Tabel ringkasan
                                    absensi karyawan</li>
                                <li class="list-group-item"><i class="fas fa-bell text-warning me-2"></i> Pengumuman penting
                                    atau notifikasi</li>
                                <li class="list-group-item"><i class="fas fa-link text-danger me-2"></i> Akses cepat ke
                                    modul utama</li>
                            </ul>

                            {{-- Tambahkan ini untuk grafik --}}
                            <hr class="my-4">
                            <h5 class="fw-semibold mb-3 text-center">📈 Grafik Statistik Klinik</h5>
                            <canvas id="dashboardChart" height="120"></canvas>

                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

<style>
    .hover-scale {
        transition: all 0.3s ease;
    }

    .hover-scale:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .bg-gradient-info {
        background: linear-gradient(135deg, #00c6ff, #0072ff);
    }

    .bg-gradient-success {
        background: linear-gradient(135deg, #28a745, #218838);
    }

    .bg-gradient-warning {
        background: linear-gradient(135deg, #ffc107, #ff9800);
    }

    .bg-gradient-danger {
        background: linear-gradient(135deg, #ff4b1f, #ff9068);
    }

    .list-group-item {
        border: none;
        padding: 10px 0;
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('dashboardChart').getContext('2d');

        new Chart(ctx, {
            type: 'line', // ubah dari 'bar' menjadi 'line'
            data: {
                labels: ['Karyawan', 'Jenis Karyawan', 'Tunjangan Aktif', 'Jasa Medis'],
                datasets: [{
                    label: 'Jumlah Data',
                    data: [
                        {{ $totalKaryawan ?? 0 }},
                        {{ $totalJenisKaryawan ?? 0 }},
                        {{ $totalTunjanganAktif ?? 0 }},
                        {{ $totalJasaMedis ?? 0 }}
                    ],
                    borderColor: '#007bff', // warna garis
                    backgroundColor: 'rgba(0, 123, 255, 0.1)', // warna area bawah garis
                    fill: true,
                    tension: 0.4, // bikin garis melengkung halus
                    pointBackgroundColor: '#007bff',
                    pointRadius: 5,
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    title: {
                        display: true,
                        text: 'Grafik Statistik Data Klinik Utama dr. Misbah',
                        font: {
                            size: 16
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 13
                            }
                        }
                    }
                }
            }
        });
    });
</script>



<script>
    console.log('Dashboard modern aktif!');
</script>
