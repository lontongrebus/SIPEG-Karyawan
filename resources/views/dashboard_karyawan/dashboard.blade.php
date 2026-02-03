@extends('layouts.main')

@section('judul')
    Dashboard Karyawan
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">
            <h1 class="mb-4 display-6 fw-bold text-primary">
                Selamat Datang, {{ Auth::user()->name }}
            </h1>

            <div class="row mb-4">
                {{-- 1. KARTU STATUS PRESENSI HARI INI --}}
                @php
                    // Logika pewarnaan berdasarkan status presensi
                    $presensiColor =
                        $statusPresensi == 'Hadir' || $statusPresensi == 'Selesai Hari Ini'
                            ? '#28a745'
                            : ($statusPresensi == 'Belum Presensi Masuk'
                                ? '#dc3545'
                                : '#ffc107');
                    $presensiIcon =
                        $statusPresensi == 'Hadir' || $statusPresensi == 'Selesai Hari Ini'
                            ? 'fas fa-check-circle'
                            : 'fas fa-exclamation-triangle';
                @endphp
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card shadow border-left-success h-100 py-2"
                        style="border-left: 5px solid {{ $presensiColor }};">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col me-2">
                                    <div class="text-xs font-weight-bold text-uppercase mb-1"
                                        style="color: {{ $presensiColor }}">
                                        Status Presensi Hari Ini
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $statusPresensi }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="{{ $presensiIcon }} fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2. KARTU TOTAL CUTI TERSISA --}}
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card shadow border-left-info h-100 py-2" style="border-left: 5px solid #17a2b8;">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col me-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Total Cuti Tahunan Tersisa
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $totalCutiTersisa }} Hari
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 3. KARTU GAJI TERAKHIR --}}
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card shadow border-left-warning h-100 py-2" style="border-left: 5px solid #ffc107;">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col me-2">
                                    <div class="text-xs font-weight-bold text-warning mb-1">
                                        GAJI TERAKHIR ({{ $gajiTerakhirPeriode }})
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        Rp {{ number_format($gajiTerakhir, 0, ',', '.') }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 4. KARTU CUTI PENDING --}}
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card shadow border-left-danger h-100 py-2" style="border-left: 5px solid #dc3545;">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col me-2">
                                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                        Pengajuan Cuti Pending
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $jumlahCutiPending }} Permohonan
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-exclamation-circle fa-2x text-gray-300"></i>
                                </div>
                            </div>
                            @if ($jumlahCutiPending > 0)
                                <small class="text-danger">Menunggu Persetujuan Atasan</small>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

            <div class="row">
                {{-- INFORMASI PRESENSI & TAUTAN CEPAT --}}
                <div class="col-lg-6 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-header py-3 bg-primary text-white">
                            <h6 class="m-0 font-weight-bold">Presensi Cepat</h6>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <h1 class="display-4" id="current-time">00:00:00</h1>
                                <p class="text-muted" id="current-date">
                                    {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
                            </div>
                            <div class="d-flex justify-content-center gap-3">
                                <a href="{{ route('presensi.masuk') }}" class="btn btn-success btn-lg flex-fill">
                                    <i class="fas fa-sign-in-alt me-1"></i> Presensi Masuk
                                </a>
                                <a href="{{ route('presensi.keluar') }}" class="btn btn-danger btn-lg flex-fill">
                                    <i class="fas fa-sign-out-alt me-1"></i> Presensi Keluar
                                </a>
                            </div>
                            <hr>
                            <a href="{{ route('rekap.saya') }}" class="text-primary mt-2 d-block text-center">Lihat Rekap
                                Presensi Saya &rarr;</a>
                        </div>
                    </div>
                </div>

                {{-- INFORMASI PROFIL RINGKAS & DATA MASTER TAMBAHAN --}}
                <div class="col-lg-6 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-header py-3 bg-info text-white">
                            <h6 class="m-0 font-weight-bold">Data Saya & Tautan Aksi</h6>
                        </div>
                        <div class="card-body">

                            {{-- BLOK DATA MASTER KARYAWAN --}}
                            <ul class="list-group list-group-flush mb-4">
                                <li class="list-group-item disabled" aria-disabled="true">
                                    <h6 class="mb-0 text-dark">Data Master Terkait</h6>
                                </li>
                                <li class="list-group-item">
                                    <i class="fas fa-user-tag me-2 text-primary"></i> Jabatan:
                                    {{ $karyawan->jenisKaryawan->nama_jenis ?? 'N/A' }}
                                </li>
                                <li class="list-group-item">
                                    <i class="fas fa-hand-holding-medical me-2 text-primary"></i> Jasa Medis Tetap:
                                    {{ $dataBonus->nama_bonus ?? 'Tidak Ada' }} (Rp
                                    {{ number_format($dataBonus->nominal_bonus ?? 0, 0, ',', '.') }})
                                </li>
                                <li class="list-group-item">
                                    <i class="fas fa-hand-holding-usd me-2 text-primary"></i> Tunjangan Tetap:
                                    {{ $dataTunjangan->nama_tunjangan ?? 'Tidak Ada' }} (Rp
                                    {{ number_format($dataTunjangan->besar_tunjangan ?? 0, 0, ',', '.') }})
                                </li>
                            </ul>

                            {{-- BLOK TAUTAN AKSI --}}
                            <h6 class="mt-3">Tautan Aksi Cepat:</h6>
                            <div class="d-grid gap-2">
                                <a href="{{ route('gaji.saya') }}" class="btn btn-outline-primary">
                                    <i class="fas fa-file-invoice-dollar me-1"></i> Lihat Slip Gaji Saya
                                </a>
                                {{-- <a href="{{ route('ketidakhadiran.create') }}" class="btn btn-outline-warning">
                                    <i class="fas fa-plane-departure me-1"></i> Ajukan Cuti/Izin
                                </a> --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        // Fungsi untuk memperbarui jam setiap detik
        function updateClock() {
            var now = new Date();
            var hours = now.getHours().toString().padStart(2, '0');
            var minutes = now.getMinutes().toString().padStart(2, '0');
            var seconds = now.getSeconds().toString().padStart(2, '0');

            document.getElementById('current-time').textContent = hours + ':' + minutes + ':' + seconds;
        }

        // Panggil fungsi saat dokumen siap
        $(document).ready(function() {
            updateClock();
            setInterval(updateClock, 1000); // Perbarui setiap 1 detik
        });
    </script>
@endpush
