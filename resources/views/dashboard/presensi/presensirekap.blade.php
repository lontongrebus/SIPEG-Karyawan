@extends('layouts.main')

@section('judul')
    Rekapitulasi Presensi Karyawan
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">
            {{-- Tombol Filter/Aksi (jika Pimpinan ingin memfilter bulan/tahun) --}}
            <div class="row mb-3">
                <div class="col-12">
                    <h4 class="mb-3"><i class="fas fa-chart-line me-2"></i> Rekapitulasi Presensi</h4>
                    <p class="text-muted">Tampilan Ringkasan Presensi Karyawan (Mode Read-Only).</p>
                    {{-- Di sini Anda bisa menambahkan form filter berdasarkan Bulan/Tahun --}}
                </div>
            </div>

            <div class="card shadow border-0" style="border-radius: 15px;">
                <div class="card-header bg-primary text-white" style="border-radius: 15px 15px 0 0;">
                    <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i> Data Presensi Karyawan</h5>
                </div>
                <div class="card-body">
                    @if ($dataPresensi->isEmpty())
                        <div class="alert alert-warning text-center">
                            Tidak ada data presensi yang ditemukan untuk kriteria saat ini.
                        </div>
                    @else
                        <p class="text-muted small">
                            @if (isset($dataPresensi->first()->tanggal))
                                Menampilkan data presensi per bulan
                                {{ \Carbon\Carbon::parse($dataPresensi->first()->tanggal)->translatedFormat('F Y') }}.
                            @endif
                            Total data: **{{ $dataPresensi->count() }}**
                        </p>

                        <div class="table-responsive">
                            <table class="table table-hover table-striped align-middle" id="rekap-presensi-datatable">
                                <thead class="table-dark">
                                    <tr>
                                        <th style="width: 50px" class="text-center">No</th>
                                        <th>Nama Karyawan</th>
                                        <th>Tanggal</th>
                                        <th class="text-center">Jam Masuk</th>
                                        <th class="text-center">Jam Keluar</th>
                                        <th class="text-center">Status</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($dataPresensi as $item)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td>{{ $item->user->name ?? 'User Dihapus' }}</td>
                                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</td>
                                            <td class="text-center">
                                                {{ $item->jam_masuk ? \Carbon\Carbon::parse($item->jam_masuk)->format('H:i') : '-' }}
                                            </td>
                                            <td class="text-center">
                                                {{ $item->jam_keluar ? \Carbon\Carbon::parse($item->jam_keluar)->format('H:i') : '-' }}
                                            </td>
                                            <td class="text-center">
                                                @php
                                                    $status = strtolower($item->status);
                                                    $badgeColor = match ($status) {
                                                        'hadir' => 'bg-success',
                                                        'sakit', 'izin' => 'bg-warning text-dark',
                                                        'cuti' => 'bg-info',
                                                        default => 'bg-secondary',
                                                    };
                                                @endphp
                                                <span class="badge {{ $badgeColor }}">{{ ucwords($item->status) }}</span>
                                            </td>
                                            <td>{{ $item->keterangan ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        // Inisialisasi DataTables untuk Pimpinan
        $(document).ready(function() {
            $('#rekap-presensi-datatable').DataTable({
                "order": [
                    [2, 'desc']
                ], // Urutkan berdasarkan Tanggal (kolom ke-2)
                "paging": true,
                "searching": true,
                "info": true,
                // Opsional: Batasi fitur (misal: hilangkan tombol export jika ada)
                // "dom": 'lfrtip' 
            });
        });
    </script>
@endpush
