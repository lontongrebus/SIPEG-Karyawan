@extends('layouts.main')

@section('judul')
    Laporan Data Karyawan
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">
            <div class="card shadow border-0" style="border-radius: 15px;">
                <div class="card-header bg-primary text-white" style="border-radius: 15px 15px 0 0;">
                    <h5 class="mb-0"><i class="fas fa-users me-2"></i> Filter Laporan Data Karyawan</h5>
                </div>
                <div class="card-body">
                    {{-- Form ini akan memiliki action yang sama untuk Tampilkan dan Cetak PDF --}}
                    <form method="GET" action="{{ route('laporan.karyawan') }}" id="filterKaryawanForm">
                        @csrf
                        <div class="row">
                            {{-- Filter Jenis Karyawan --}}
                            <div class="col-md-6 mb-3">
                                <label for="jenis_karyawan_id" class="form-label fw-bold">Jenis Karyawan</label>
                                <select name="jenis_karyawan_id" id="jenis_karyawan_id" class="form-select">
                                    <option value="">-- Semua Jenis --</option>
                                    {{-- $jenisList dikirim dari Controller --}}
                                    @foreach ($jenisList as $jenis)
                                        <option value="{{ $jenis->id }}">{{ $jenis->nama_jenis }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Filter Status Kepegawaian (Contoh: Aktif/Nonaktif) --}}
                            <div class="col-md-6 mb-3">
                                <label for="status_pegawai" class="form-label fw-bold">Status Kepegawaian</label>
                                <select name="status_pegawai" id="status_pegawai" class="form-select">
                                    <option value="">-- Semua Status --</option>
                                    <option value="aktif">Aktif</option>
                                    <option value="nonaktif">Non-Aktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-3">
                            {{-- <button type="submit" class="btn btn-primary" id="tampilkanButton">
                                <i class="fas fa-search me-1"></i> Tampilkan Laporan
                            </button> --}}

                            {{-- Tombol Cetak PDF --}}
                            <button type="button" class="btn btn-danger" onclick="printKaryawanReport()">
                                <i class="fas fa-file-pdf me-1"></i> Cetak PDF
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Tempat menampilkan Hasil Laporan Karyawan --}}
            @isset($dataKaryawan)
                <div class="card shadow mt-4">
                    <div class="card-header bg-secondary text-white">
                        Hasil Laporan
                    </div>
                    <div class="card-body">
                        @include('dashboard.laporan.laporankaryawanhasil')
                    </div>
                </div>
            @endisset
        </div>
    </div>
@endsection

@push('js')
    <script>
        // Fungsi untuk mencetak PDF dengan menyalin parameter filter dari form utama
        function printKaryawanReport() {
            const form = document.getElementById('filterKaryawanForm');

            // Simpan aksi asli
            const originalAction = form.action;
            const originalMethod = form.method;
            const originalTarget = form.target;

            // Aksi diarahkan ke route cetak PDF
            form.action = "{{ route('laporan.karyawan.pdf') }}";
            form.method = "GET";
            form.target = "_blank";

            // Submit form
            form.submit();

            // Kembalikan form ke keadaan semula setelah submit
            form.action = originalAction;
            form.method = originalMethod;
            form.target = originalTarget;
        }

        // Pastikan tombol 'Tampilkan Laporan' menggunakan route default
        document.addEventListener('DOMContentLoaded', function() {
            const tampilkanButton = document.getElementById('tampilkanButton');
            if (tampilkanButton) {
                tampilkanButton.addEventListener('click', function() {
                    document.getElementById('filterKaryawanForm').action =
                        "{{ route('laporan.karyawan') }}";
                    document.getElementById('filterKaryawanForm').method = "GET";
                    document.getElementById('filterKaryawanForm').target = "_self";
                });
            }
        });
    </script>
@endpush
