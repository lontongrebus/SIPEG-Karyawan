@extends('layouts.main')

@section('judul')
    Dashboard Pimpinan
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">
            <div class="row mb-4">
                <div class="col-12">
                    <h4 class="mb-3">👋 Selamat Datang, {{ Auth::user()->name }} (Pimpinan)</h4>
                    <p class="text-muted">Ringkasan cepat sistem informasi penggajian dan karyawan.</p>
                </div>
            </div>

            {{-- --- KARTU METRIK UTAMA (INFO BOXES) --- --}}
            <div class="row">
                {{-- Karyawan Aktif --}}
                <div class="col-lg-3 col-6">
                    <div class="small-box text-white" style="background-color: #007bff; border-radius: 10px;">
                        <div class="inner">
                            <h3>{{ $totalKaryawan ?? 0 }}</h3>
                            <p>Total Karyawan</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <a href="{{ route('pimpinan.data.karyawan') }}" class="small-box-footer">
                            Lihat Daftar <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                {{-- Jenis Karyawan --}}
                <div class="col-lg-3 col-6">
                    <div class="small-box text-white" style="background-color: #28a745; border-radius: 10px;">
                        <div class="inner">
                            <h3>{{ $totalJenisKaryawan ?? 0 }}</h3>
                            <p>Total Jenis Jabatan</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-sitemap"></i>
                        </div>
                        <a href="#" class="small-box-footer">
                            Info Lebih Lanjut <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                {{-- Tunjangan Aktif --}}
                <div class="col-lg-3 col-6">
                    <div class="small-box text-white" style="background-color: #ffc107; border-radius: 10px;">
                        <div class="inner">
                            <h3>{{ $totalTunjanganAktif ?? 0 }}</h3>
                            <p>Jenis Tunjangan Aktif</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-money-check-alt"></i>
                        </div>
                        <a href="#" class="small-box-footer">
                            Info Lebih Lanjut <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>

                {{-- Total Bonus --}}
                <div class="col-lg-3 col-6">
                    <div class="small-box text-white" style="background-color: #dc3545; border-radius: 10px;">
                        <div class="inner">
                            <h3>{{ $totalBonus ?? 0 }}</h3>
                            <p>Total Jenis Bonus</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-gifts"></i>
                        </div>
                        <a href="#" class="small-box-footer">
                            Info Lebih Lanjut <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <hr>

            {{-- --- AREA LAPORAN CEPAT & AKSI --- --}}
            <div class="row">
                <div class="col-md-6">
                    <div class="card shadow border-0" style="border-radius: 15px;">
                        <div class="card-header bg-info text-white" style="border-radius: 15px 15px 0 0;">
                            <h5 class="card-title"><i class="fas fa-file-alt me-2"></i> Akses Laporan Cepat</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Laporan Data Karyawan
                                    <a href="{{ route('pimpinan.laporan.karyawan') }}"
                                        class="btn btn-sm btn-outline-primary">Buka</a>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Laporan Data Penggajian
                                    <a href="{{ route('pimpinan.laporan.gaji') }}"
                                        class="btn btn-sm btn-outline-primary">Buka</a>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Rekap Data Pinjaman Karyawan
                                    <a href="{{ route('pimpinan.pinjaman.index') }}"
                                        class="btn btn-sm btn-outline-primary">Buka</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card shadow border-0" style="border-radius: 15px;">
                        <div class="card-header bg-secondary text-white" style="border-radius: 15px 15px 0 0;">
                            <h5 class="card-title"><i class="fas fa-calendar-check me-2"></i> Pengawasan Presensi</h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text text-muted">Akses cepat untuk memantau rekap presensi seluruh karyawan.</p>
                            <a href="{{ route('pimpinan.presensi.index') }}" class="btn btn-primary w-100">
                                Lihat Rekap Presensi Hari Ini/Bulan Ini
                            </a>

                            <a href="{{ route('pimpinan.kalender.index') ?? url('kalender') }}"
                                class="btn btn-outline-secondary w-100 mt-2">
                                Lihat Kalender Kerja
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('js')
    {{-- Anda bisa menambahkan skrip untuk chart atau metrik dinamis di sini --}}
    <script>
        // Pastikan link footer di small-box mendapatkan warna yang tepat
        $(document).ready(function() {
            $('.small-box-footer').each(function() {
                var color = $(this).parent().css('background-color');
                $(this).css('color', color);
                $(this).parent().hover(function() {
                    $(this).find('.small-box-footer').css('background-color', 'rgba(0,0,0,0.1)');
                }, function() {
                    $(this).find('.small-box-footer').css('background-color', 'transparent');
                });
            });
        });
    </script>
@endpush
