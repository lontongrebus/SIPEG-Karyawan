@extends('layouts.main')

@section('judul')
    Laporan Penggajian
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">
            <div class="card shadow border-0" style="border-radius: 15px;">
                <div class="card-header bg-primary text-white" style="border-radius: 15px 15px 0 0;">
                    <h5 class="mb-0"><i class="fas fa-file-invoice-dollar me-2"></i> Filter Laporan Gaji
                    </h5>
                </div>
                <div class="card-body">
                    {{-- ⭐ LOKASI PERUBAHAN 1: Action Form disesuaikan untuk Pimpinan ⭐ --}}
                    <form method="GET" action="{{ route('pimpinan.laporan.gaji.hasil') }}" id="filterForm">
                        @csrf
                        <div class="row">
                            {{-- Filter Periode Gaji --}}
                            <div class="col-md-6 mb-3">
                                <label for="periode_gaji" class="form-label fw-bold">Periode
                                    Gaji</label>
                                <select name="periode_gaji" id="periode_gaji" class="form-select">
                                    <option value="">-- Semua Periode --</option>
                                    @foreach ($periodeList as $periode)
                                        <option value="{{ $periode }}">{{ $periode }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Filter Nama Karyawan --}}
                            <div class="col-md-6 mb-3">
                                <label for="karyawan_id" class="form-label fw-bold">Karyawan</label>
                                <select name="karyawan_id" id="karyawan_id" class="form-select">
                                    <option value="">-- Semua Karyawan --</option>
                                    @foreach ($karyawanList as $karyawan)
                                        <option value="{{ $karyawan->id }}">{{ $karyawan->nama }} (NIP:
                                            {{ $karyawan->nip }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- <div class="d-flex justify-content-between mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-1"></i> Tampilkan Laporan
                                </button> --}}

                        {{-- Tombol Cetak PDF (Gunakan JavaScript untuk menyalin filter) --}}
                        <button type="button" class="btn btn-danger" onclick="printReport()">
                            <i class="fas fa-file-pdf me-1"></i> Cetak PDF
                        </button>
                </div>
                </form>
            </div>
        </div>
    </div>
    </div>
@endsection

@push('js')
    <script>
        // Fungsi untuk mencetak PDF dengan menyalin parameter filter dari form utama
        function printReport() {
            const form = document.getElementById('filterForm');
            // ⭐ LOKASI PERUBAHAN 2: Aksi diarahkan ke route cetak PDF Pimpinan
            form.action = "{{ route('pimpinan.laporan.gaji.hasil') }}";
            // Method diubah menjadi GET
            form.method = "GET";
            // Target diubah agar membuka di tab baru
            form.target = "_blank";

            // Submit form
            form.submit();

            // Kembalikan form ke keadaan semula untuk tampilan HTML
            // Kembalikan action ke rute tampilkan hasil yang benar (untuk Pimpinan)
            form.action = "{{ route('pimpinan.laporan.gaji.hasil') }}";
            form.method = "GET";
            form.target = "_self";
        }
    </script>
@endpush
