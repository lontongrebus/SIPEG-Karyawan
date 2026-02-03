@extends('layouts.main')

@section('judul')
    Daftar Penggajian (Read-Only)
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">
            <div class="card shadow border-0" style="border-radius: 15px;">
                <div class="card-header bg-primary text-white" style="border-radius: 15px 15px 0 0;">
                    <h5 class="mb-0"><i class="fas fa-wallet me-2"></i> Data Penggajian Karyawan (Total:
                        {{ $gaji->count() }})</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small">Tabel ini menyajikan rekapitulasi data pembayaran gaji
                        dalam mode hanya baca
                        (Read-Only).</p>

                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle" id="gaji-pimpinan-datatable">
                            <thead class="table-dark">
                                <tr>
                                    <th style="width: 50px" class="text-center">No</th>
                                    <th class="text-start">Nama Karyawan</th>
                                    <th class="text-start">Periode</th>
                                    <th class="text-center">Tgl Bayar</th>
                                    <th class="text-end">Gaji Pokok</th>
                                    <th class="text-end">Tunjangan</th>
                                    <th class="text-end">Jasa Medis</th>
                                    <th class="text-end">TOTAL Gaji</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($gaji as $item)
                                    @php
                                        // 1. Hitung total tunjangan dari relasi Many-to-Many
                                        $totalTunjangan = $item->tunjangans->sum('besar_tunjangan');
                                        // 2. Ambil nominal Jasa Medis (Pastikan relasi jasaMedis tersedia)
                                        $jasaMedisNominal = $item->jasaMedis->total_jasa_medis ?? 0;
                                    @endphp
                                    <tr>
                                        <td class="text-center">
                                            {{ $loop->iteration }}</td>
                                        <td>{{ $item->karyawan->nama ?? 'N/A' }}
                                        </td>
                                        <td>{{ $item->periode_gaji }}</td>
                                        <td class="text-center">

                                            {{ \Carbon\Carbon::parse($item->tanggal_pembayaran)->translatedFormat('d M Y') }}
                                        </td>
                                        <td class="text-end">Rp
                                            {{ number_format($item->gaji_pokok, 0, ',', '.') }}</td>

                                        <td class="text-end">Rp

                                            {{ number_format($totalTunjangan, 0, ',', '.') }}
                                            <small class="text-muted d-block">({{ $item->tunjangans->count() }}
                                                jenis)</small>
                                        </td>

                                        <td class="text-end">Rp

                                            {{ number_format($jasaMedisNominal, 0, ',', '.') }}
                                            <small
                                                class="text-muted d-block">({{ $item->jasaMedis->nama_jasa_medis ?? '-' }})</small>
                                        </td>

                                        <td class="text-end fw-bold text-success">Rp

                                            {{ number_format($item->total_gaji, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        // Inisialisasi DataTables untuk Pimpinan
        $(document).ready(function() {
            $('#gaji-pimpinan-datatable').DataTable({
                "order": [
                    [3, 'desc']
                ], // Urutkan berdasarkan Tanggal Bayar
                "paging": true,
                "searching": true,
                "info": true,
                "autoWidth": true, // Diubah menjadi true agar layout tabel bekerja lebih baik
            });
        });
    </script>
@endpush
