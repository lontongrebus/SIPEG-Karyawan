@extends('layouts.main')

@section('judul')
    Slip Gaji Saya
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">
            <div class="card shadow border-0" style="border-radius: 15px;">
                <div class="card-header bg-success text-white" style="border-radius: 15px 15px 0 0;">
                    <h4 class="mb-0"><i class="fas fa-money-check-alt me-2"></i> Riwayat Penggajian Saya</h4>
                </div>

                <div class="card-body">
                    {{-- Tombol Cetak Massal Dihapus / Diabaikan di sini --}}
                    {{-- @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif --}}

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-striped table-hover" id="gajiSayaTable"
                            style="width:100%">
                            <thead class="table-secondary">
                                <tr>
                                    <th style="width: 10px" class="text-center">No</th>
                                    <th class="text-center">Periode Gaji</th>
                                    <th class="text-center">Tanggal Pembayaran</th>
                                    <th class="text-center">Gaji Pokok</th>
                                    <th class="text-center">Total Gaji</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($gaji as $item)
                                    <tr class="align-middle">
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>{{ $item->periode_gaji ?? '-' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pembayaran)->format('d-m-Y') ?? '-' }}
                                        </td>
                                        <td>Rp {{ number_format($item->gaji_pokok ?? 0, 2, ',', '.') }}</td>
                                        <td style="font-weight: bold;">Rp
                                            {{ number_format($item->total_gaji ?? 0, 2, ',', '.') }}
                                        </td>
                                        <td class="text-center" style="text-wrap: nowrap;">
                                            <a href="{{ route('gaji.cetak.slip', $item->id) }}" target="_blank"
                                                class="btn btn-danger btn-sm me-1">
                                                <i class="fas fa-file-pdf"></i> Cetak
                                            </a>

                                            {{-- Tombol Rincian (Modal) --}}
                                            <button type="button" class="btn btn-info btn-sm text-white"
                                                data-bs-toggle="modal" data-bs-target="#rincianGajiModal"
                                                data-periode="{{ $item->periode_gaji }}"
                                                data-gajipokok="{{ number_format($item->gaji_pokok ?? 0, 2, ',', '.') }}"
                                                data-jasamedisnama="{{ $item->jasaMedis->nama_jasa_medis ?? '-' }}"
                                                data-jasamedisnominal="{{ number_format($item->jasaMedis->total_jasa_medis ?? 0, 2, ',', '.') }}"
                                                data-tunjangandetail="{{ json_encode($item->tunjangans->map(function ($t) {return ['nama' => $t->nama_tunjangan, 'nominal' => number_format($t->besar_tunjangan ?? 0, 2, ',', '.')];})) }}"
                                                data-total="{{ number_format($item->total_gaji ?? 0, 2, ',', '.') }}">
                                                <i class="fas fa-search"></i> Lihat
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada data penggajian untuk Anda.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL RINCIAN GAJI --}}
    <div class="modal fade" id="rincianGajiModal" tabindex="-1" aria-labelledby="rincianGajiModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="rincianGajiModalLabel">Rincian Gaji</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6 class="text-center fw-bold mb-3" id="rincianPeriode"></h6>

                    {{-- Komponen Pendapatan --}}
                    <div class="card card-outline card-success mb-3">
                        <div class="card-header">
                            <h5 class="card-title"><i class="fas fa-plus-circle me-1 text-success"></i> Penghasilan</h5>
                        </div>
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    Gaji Pokok
                                    <span class="fw-bold text-success" id="rincianGajiPokok"></span>
                                </li>
                                <div id="rincianTunjanganList">
                                    {{-- Daftar Tunjangan akan diisi oleh JS --}}
                                </div>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span id="rincianJasaMedisNama">Jasa Medis</span>
                                    <span class="fw-bold text-success" id="rincianJasaMedisNominal"></span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <hr>
                    <p class="fs-5 d-flex justify-content-between">
                        <strong>Total Gaji Diterima:</strong>
                        <span id="rincianTotal" class="fw-bold text-primary"></span>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            // INISIALISASI DATATABLES
            if (typeof $.fn.DataTable !== 'undefined') {
                $('#gajiSayaTable').DataTable({
                    "paging": true,
                    "lengthChange": false,
                    "searching": true,
                    "ordering": true,
                    "info": true,
                    "autoWidth": false,
                    "responsive": true,
                    "pageLength": 10,
                    "columnDefs": [{
                            "orderable": false,
                            "targets": [0, 5]
                        }, // Kolom No dan Rincian tidak bisa diurutkan
                        {
                            "searchable": false,
                            "targets": [0, 5]
                        } // Kolom No dan Rincian tidak bisa dicari
                    ]
                });
            }

            // LOGIKA MODAL RINCIAN GAJI (Diperbaiki untuk Tunjangan Many-to-Many)
            $('#rincianGajiModal').on('show.bs.modal', function(event) {
                const button = event.relatedTarget;

                // Ambil data dari tombol yang memicu modal
                const periode = button.getAttribute('data-periode');
                const gajiPokok = button.getAttribute('data-gajipokok');
                const jasaMedisNama = button.getAttribute('data-jasamedisnama');
                const jasaMedisNominal = button.getAttribute('data-jasamedisnominal');
                const tunjanganDetailJson = button.getAttribute('data-tunjangandetail');
                const total = button.getAttribute('data-total');

                // Isi header
                $('#rincianPeriode').text(`Periode ${periode}`);

                // Isi Gaji Pokok
                $('#rincianGajiPokok').text('Rp ' + gajiPokok);

                // Isi Jasa Medis
                $('#rincianJasaMedisNama').text(jasaMedisNama);
                $('#rincianJasaMedisNominal').text('Rp ' + jasaMedisNominal);

                // Isi Tunjangan (Many-to-Many)
                const tunjanganListContainer = $('#rincianTunjanganList');
                tunjanganListContainer.empty(); // Kosongkan daftar lama

                try {
                    const tunjanganDetails = JSON.parse(tunjanganDetailJson);
                    if (tunjanganDetails.length > 0) {
                        tunjanganDetails.forEach(tunjangan => {
                            const listItem = `
                                <li class="list-group-item d-flex justify-content-between align-items-center ms-3">
                                    - Tunjangan ${tunjangan.nama}
                                    <span class="fw-normal text-success">Rp ${tunjangan.nominal}</span>
                                </li>
                            `;
                            tunjanganListContainer.append(listItem);
                        });
                    } else {
                        const emptyItem = `
                            <li class="list-group-item d-flex justify-content-between align-items-center ms-3 text-muted">
                                - Tidak ada tunjangan yang diberikan
                                <span class="fw-normal">Rp 0,00</span>
                            </li>
                        `;
                        tunjanganListContainer.append(emptyItem);
                    }
                } catch (e) {
                    console.error("Gagal memproses data tunjangan:", e);
                }

                // Isi Total
                $('#rincianTotal').text('Rp ' + total);
            });
        });
    </script>
@endpush
