@extends('layouts.main')
@section('judul', 'Manajemen Rekap Presensi')

@section('content')
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                Terjadi kesalahan validasi. Silakan periksa form edit.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-calendar-alt me-2"></i> Rekap Presensi Bulan
                    {{ \Carbon\Carbon::create($tahun, $bulan)->translatedFormat('F Y') }}
                </h4>
            </div>
            <div class="card-body">

                {{-- Form Filter Bulan/Tahun --}}
                <form method="GET" action="{{ route('rekappresensi.index') }}"
                    class="mb-4 d-flex gap-2 align-items-center">
                    <label class="mb-0 me-2">Filter Periode:</label>
                    <select name="bulan" class="form-select w-auto">
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ $i == $bulan ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create(null, $i)->translatedFormat('F') }}
                            </option>
                        @endfor
                    </select>
                    <select name="tahun" class="form-select w-auto">
                        @for ($i = Carbon\Carbon::now()->year; $i >= Carbon\Carbon::now()->year - 5; $i--)
                            <option value="{{ $i }}" {{ $i == $tahun ? 'selected' : '' }}>{{ $i }}
                            </option>
                        @endfor
                    </select>
                    <button type="submit" class="btn btn-secondary"><i class="fas fa-filter me-1"></i> Tampilkan</button>
                </form>

                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-striped table-hover" id="presensiTable">
                        <thead class="table-secondary">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Karyawan</th>
                                <th>Jam Masuk</th>
                                <th>Jam Keluar</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                                <th style="width: 120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($dataPresensi as $presensi)
                                @php
                                    $jamMasuk = $presensi->jam_masuk
                                        ? \Carbon\Carbon::parse($presensi->jam_masuk)->format('H:i:s')
                                        : '-';
                                    $jamKeluar = $presensi->jam_keluar
                                        ? \Carbon\Carbon::parse($presensi->jam_keluar)->format('H:i:s')
                                        : '-';
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $presensi->tanggal->translatedFormat('d M Y') }}</td>
                                    <td>{{ $presensi->user->name ?? 'User Dihapus' }}</td>
                                    <td>{{ $jamMasuk }}</td>
                                    <td>{{ $jamKeluar }}</td>
                                    <td><span
                                            class="badge bg-{{ $presensi->status == 'Hadir' ? 'success' : ($presensi->status == 'Tidak Lengkap' ? 'danger' : 'warning') }}">{{ $presensi->status }}</span>
                                    </td>
                                    <td>{{ $presensi->keterangan ?? '-' }}</td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            {{-- Tombol Edit --}}
                                            <button type="button" class="btn btn-warning btn-sm btn-edit-presensi"
                                                data-bs-toggle="modal" data-bs-target="#editPresensiModal"
                                                data-id="{{ $presensi->id }}"
                                                data-nama="{{ $presensi->user->name ?? 'N/A' }}"
                                                data-tanggal="{{ $presensi->tanggal->format('Y-m-d') }}"
                                                data-jammasuk="{{ $presensi->jam_masuk }}"
                                                data-jamkeluar="{{ $presensi->jam_keluar }}"
                                                data-status="{{ $presensi->status }}"
                                                data-keterangan="{{ $presensi->keterangan }}">
                                                <i class="fas fa-edit"></i>
                                            </button>

                                            {{-- Form Hapus --}}
                                            <form action="{{ route('rekappresensi.destroy', $presensi->id) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus data presensi ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">Tidak ada data presensi pada periode yang
                                        dipilih.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Ringkasan Cuti (Opsional) --}}
                <h5 class="mt-4">Ringkasan Cuti Disetujui Bulan Ini:</h5>
                <p>Total cuti disetujui: {{ $dataCuti->count() }} Permohonan.</p>
            </div>
        </div>
    </div>

    {{-- MODAL EDIT PRESENSI --}}
    <div class="modal fade" id="editPresensiModal" tabindex="-1" aria-labelledby="editPresensiModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="editPresensiModalLabel">Koreksi Data Presensi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formEditPresensi" method="POST" action="">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body">
                        <p class="mb-1"><strong>Nama Karyawan:</strong> <span id="modalKaryawanName"></span></p>
                        <p class="mb-3"><strong>Tanggal:</strong> <span id="modalTanggal"></span></p>

                        <div class="mb-3">
                            <label for="jam_masuk" class="form-label">Jam Masuk</label>
                            <input type="time" class="form-control" name="jam_masuk" id="jam_masuk" step="1">
                        </div>
                        <div class="mb-3">
                            <label for="jam_keluar" class="form-label">Jam Keluar</label>
                            <input type="time" class="form-control" name="jam_keluar" id="jam_keluar" step="1">
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">Status Presensi</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="Hadir">Hadir</option>
                                <option value="Terlambat">Terlambat</option>
                                <option value="Pulang Cepat">Pulang Cepat</option>
                                <option value="Tidak Lengkap">Tidak Lengkap</option>
                                <option value="Izin">Izin</option>
                                <option value="Cuti">Cuti</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan (Opsional)</label>
                            <textarea name="keterangan" id="keterangan" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning">Simpan Koreksi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

{{-- PANGGIL SEMUA SKRIP DISINI MENGGUNAKAN @push('js') --}}
@push('js')
    <script>
        $(document).ready(function() {
            // INISIALISASI DATATABLES
            if (typeof $.fn.DataTable !== 'undefined') {
                $('#presensiTable').DataTable({
                    "paging": true,
                    "lengthChange": true,
                    "searching": true,
                    "ordering": true,
                    "info": true,
                    "autoWidth": false,
                    "responsive": true,
                    "pageLength": 10
                });
            }

            // LOGIKA MODAL EDIT PRESENSI
            $('#editPresensiModal').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                const presensiId = button.data('id');
                const nama = button.data('nama');
                const tanggal = button.data('tanggal');
                const jamMasuk = button.data('jammasuk');
                const jamKeluar = button.data('jamkeluar');
                const status = button.data('status');
                const keterangan = button.data('keterangan');

                // 1. Set Judul dan Aksi Form
                const modal = $(this);
                modal.find('#modalKaryawanName').text(nama);
                modal.find('#modalTanggal').text(tanggal);

                // Set action URL untuk update
                const updateUrl = `/rekappresensi/${presensiId}`;
                modal.find('#formEditPresensi').attr('action', updateUrl);

                // 2. Isi Input Fields
                modal.find('#jam_masuk').val(jamMasuk);
                modal.find('#jam_keluar').val(jamKeluar);
                modal.find('#status').val(status);
                modal.find('#keterangan').val(keterangan);
            });
        });
    </script>
@endpush
