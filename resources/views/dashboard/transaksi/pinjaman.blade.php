@extends('layouts.main')

@section('judul', 'Transaksi Pinjaman Karyawan')

@section('content')
    <div class="container-fluid py-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <!-- Formulir Tambah Pinjaman Baru -->
        <div class="card shadow border-0 mb-4" style="border-radius: 15px;">
            <div class="card-header bg-warning text-dark" style="border-radius: 15px 15px 0 0;">
                <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i> Tambah Pinjaman Baru</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('pinjaman.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="user_id">Nama Karyawan</label>
                            <select name="user_id" id="user_id" class="form-control" required>
                                <option value="">-- Pilih Karyawan --</option>
                                @foreach ($karyawanList as $karyawan)
                                    <option data-pinjaman="{{ $karyawan->jenisKaryawan ?? 0 }}"
                                        value="{{ $karyawan->user_id }}">
                                        {{ $karyawan->nama }} (NIP:
                                        {{ $karyawan->nip }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_pinjam">Tanggal Pinjam</label>
                            <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" class="form-control"
                                value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
                            @error('tanggal_pinjam')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="jumlah_pinjaman">Jumlah Pinjaman (Rp)</label>
                            <input type="number" name="jumlah_pinjaman" id="jumlah_pinjaman" class="form-control"
                                value="{{ old('jumlah_pinjaman') }}" required min="1000">
                            @error('jumlah_pinjaman')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="jumlah_cicilan_per_bulan">Cicilan per Bulan (Rp)</label>
                            <input type="number" name="jumlah_cicilan_per_bulan" id="jumlah_cicilan_per_bulan"
                                class="form-control" value="{{ old('jumlah_cicilan_per_bulan') }}" required min="1000">
                            @error('jumlah_cicilan_per_bulan')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 mb-3">
                            <label for="keterangan">Keterangan</label>
                            <textarea name="keterangan" id="keterangan" class="form-control">{{ old('keterangan') }}</textarea>
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-warning text-dark"><i class="fas fa-save me-2"></i> Simpan
                                Pinjaman</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Daftar Pinjaman Aktif -->
        <div class="card shadow border-0" style="border-radius: 15px;">
            <div class="card-header bg-primary text-white" style="border-radius: 15px 15px 0 0;">
                <h4 class="mb-0"><i class="fas fa-hand-holding-usd me-2"></i> Daftar Pinjaman Belum Lunas</h4>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="pinjamanTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Karyawan</th>
                                <th>Tgl Pinjam</th>
                                <th>Jumlah Pinjaman</th>
                                <th>Sisa Pinjaman</th>
                                <th>Cicilan/Bulan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($listPinjaman as $pinjaman)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $pinjaman->user->name ?? 'N/A' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($pinjaman->tanggal_pengajuan)->format('d/m/Y') }}</td>
                                    <td>Rp {{ number_format($pinjaman->jumlah_pinjaman, 0, ',', '.') }}</td>
                                    <td>Rp <span
                                            class="fw-bold text-danger">{{ number_format($pinjaman->sisa_pinjaman, 0, ',', '.') }}</span>
                                    </td>
                                    <td>Rp {{ number_format($pinjaman->jumlah_cicilan_per_bulan, 0, ',', '.') }}</td>
                                    <td>
                                        <span
                                            class="badge @if ($pinjaman->status == 'Lunas') bg-success @elseif($pinjaman->status == 'Disetujui') bg-info @else bg-warning @endif">{{ $pinjaman->status }}</span>
                                    </td>
                                    <td>
                                        {{-- TOMBOL LIHAT DETAIL (Memicu Modal) --}}
                                        <button type="button" class="btn btn-info btn-sm btn-detail" data-bs-toggle="modal"
                                            data-bs-target="#detailPinjamanModal" data-id="{{ $pinjaman->id }}"
                                            data-nomor="{{ $pinjaman->nomor_pinjaman }}"
                                            data-karyawan="{{ $pinjaman->user->name ?? 'N/A' }}"
                                            data-jumlah="{{ number_format($pinjaman->jumlah_pinjaman, 0, ',', '.') }}"
                                            data-hutang="{{ number_format($pinjaman->total_hutang, 0, ',', '.') }}"
                                            data-sisa="{{ number_format($pinjaman->sisa_pinjaman, 0, ',', '.') }}"
                                            data-tenor="{{ $pinjaman->tenor_bulan }}"
                                            data-status="{{ $pinjaman->status }}"
                                            data-tanggal="{{ \Carbon\Carbon::parse($pinjaman->tanggal_pengajuan)->format('d/m/Y') }}">
                                            <i class="fas fa-eye"></i>
                                        </button>

                                        {{-- Hapus Form Delete yang mengarah ke show --}}
                                        <form action="{{ route('pinjaman.destroy', $pinjaman->id) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pinjaman ini? (Hanya bisa jika belum ada cicilan)');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">Tidak ada pinjaman karyawan yang belum lunas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center">
                    {{ $listPinjaman->links() }}
                </div>
            </div>
        </div>
    </div>


    <!-- ======================================================== -->
    <!-- MODAL DETAIL PINJAMAN DAN CICILAN -->
    <!-- ======================================================== -->
    <div class="modal fade" id="detailPinjamanModal" tabindex="-1" aria-labelledby="detailPinjamanModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="detailPinjamanModalLabel"><i class="fas fa-info-circle me-1"></i> Detail
                        Pinjaman<span id="modalNomorPinjaman"></span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">

                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card card-body bg-light h-100">
                                <h6>Informasi Dasar</h6>
                                <p><strong>Karyawan:</strong> <span id="modalKaryawanName"></span></p>
                                <p><strong>Tgl Pengajuan:</strong> <span id="modalTglPengajuan"></span></p>
                                <p><strong>Tenor:</strong> <span id="modalTenor"></span> Bulan</p>
                                <p><strong>Status:</strong> <span id="modalStatus" class="badge"></span></p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card card-body bg-light h-100">
                                <h6>Nilai Pinjaman</h6>
                                <p><strong>Jumlah Pinjaman Awal:</strong> <span id="modalJumlahAwal"
                                        class="fw-bold text-success"></span></p>
                                <p><strong>Total Hutang</strong> <span id="modalTotalHutang" class="fw-bold"></span></p>
                                <p><strong>Sisa Hutang:</strong> <span id="modalSisaHutang"
                                        class="fw-bold text-danger"></span></p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card card-body bg-light h-100">
                                <h6>Aksi & Otorisasi</h6>
                                <p id="modalApproval" class="text-warning">Status persetujuan belum tersedia.</p>
                                <button id="btnApprove" class="btn btn-success btn-sm mt-2" style="display:none;"><i
                                        class="fas fa-check-circle"></i> Setujui Pinjaman</button>
                                <button id="btnReject" class="btn btn-danger btn-sm mt-2" style="display:none;"><i
                                        class="fas fa-times-circle"></i> Tolak Pinjaman</button>
                            </div>
                        </div>
                    </div>

                    <h5 class="mt-4 text-primary">Riwayat Pembayaran Cicilan</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm" id="cicilanTable">
                            <thead class="table-info">
                                <tr>
                                    <th>No</th>
                                    <th>Jatuh Tempo</th>
                                    <th>Total Cicilan</th>
                                    <th>Status Pembayaran</th>
                                    <th>Aksi Pembayaran</th>
                                </tr>
                            </thead>
                            <tbody id="cicilanBody">
                                <!-- Data cicilan akan dimuat oleh JavaScript -->
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL BAYAR CICILAN -->
    <!-- ======================================================== -->
    <div class="modal fade" id="bayarCicilanModal" tabindex="-1" role="dialog"
        aria-labelledby="bayarCicilanModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="bayarCicilanModalLabel">Konfirmasi Pembayaran Cicilan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form id="formBayar" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <p>Anda akan mencatat pembayaran untuk cicilan sebesar <strong id="modal_bayar_total"
                                class="text-success"></strong>.</p>

                        <div class="mb-3">
                            <label for="tanggal_pembayaran">Tanggal Pembayaran:</label>
                            <input type="date" class="form-control" id="tanggal_pembayaran" name="tanggal_pembayaran"
                                value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}" required>
                        </div>
                        {{-- Field tersembunyi untuk ID cicilan --}}
                        <input type="hidden" name="cicilan_id" id="modal_cicilan_id">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Catat Lunas</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


@endsection

@push('js')
    <script>
        // Inisialisasi DataTables untuk tabel utama (jika belum dilakukan)
        $(document).ready(function() {
            if (!$.fn.DataTable.isDataTable('#pinjamanTable')) {
                $('#pinjamanTable').DataTable({
                    "ordering": true,
                    "paging": true,
                    "searching": true,
                    "info": true
                });
            }

            // Fungsi helper untuk format Rupiah
            function formatRupiah(angka) {
                var number_string = angka.toString().replace(/[^,\d]/g, '').toString(),
                    split = number_string.split(','),
                    sisa = split[0].length % 3,
                    rupiah = split[0].substr(0, sisa),
                    ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                if (ribuan) {
                    separator = sisa ? '.' : '';
                    rupiah += separator + ribuan.join('.');
                }

                return 'Rp ' + rupiah;
            }

            // --- 1. LOGIKA MODAL DETAIL PINJAMAN ---
            $('.btn-detail').on('click', function() {
                const pinjamanId = $(this).data('id');

                // Mengisi data statis di modal (diambil dari data-attributes tombol)
                $('#modalNomorPinjaman').text($(this).data('nomor'));
                $('#modalKaryawanName').text($(this).data('karyawan'));
                $('#modalTglPengajuan').text($(this).data('tanggal'));
                $('#modalTenor').text($(this).data('tenor'));
                $('#modalJumlahAwal').text('Rp ' + $(this).data('jumlah'));
                $('#modalTotalHutang').text('Rp ' + $(this).data('hutang'));
                $('#modalSisaHutang').text('Rp ' + $(this).data('sisa'));

                // Mengatur badge status
                const status = $(this).data('status');
                let badgeClass = '';
                if (status === 'Lunas') badgeClass = 'bg-success';
                else if (status === 'Disetujui') badgeClass = 'bg-info';
                else badgeClass = 'bg-warning';

                $('#modalStatus').removeClass().addClass(`badge ${badgeClass}`).text(status);

                // Panggil API untuk mendapatkan data cicilan (asumsi endpoint /api/pinjaman/{id}/cicilan)
                // KARENA KITA MENGHINDARI API CALL BARU, KITA AKAN MENGAMBIL DATA DARI MODEL PINJAMAN YANG SUDAH DI-LOAD.

                // KITA HANYA BISA MENGAMBIL DATA PINJAMAN DENGAN AJAX KARENA DATA CICILAN KOMPLEKS.
                // UNTUK MENJAGA KODE TETAP DALAM BATASAN CONTROLLER LARAVEL, KITA AKAN MENGAMBIL DATA CICILAN DARI ROUTE SHOW.

                // KARENA KITA TIDAK INGIN MEMBUAT ROUTE API BARU, KITA AKAN MERUBAH CARA KERJA AGAR DATA CICILAN SUDAH ADA.

                // KARENA KITA TIDAK BISA MEMUAT DATA CICILAN DENGAN MUDAH DI HALAMAN INDEX TANPA API, 
                // KITA AKAN MEMBUAT API PALSUM YANG MERUJUK KE ROUTE SHOW.

                fetchCicilanData(pinjamanId);

            });

            // FUNGSI FETCH DATA CICILAN (MENGAMBIL DARI ROUTE PINJAMAN.SHOW)
            function fetchCicilanData(pinjamanId) {
                // Asumsi: Kita menggunakan endpoint /pinjaman/{id} yang mengembalikan data JSON
                // Jika Controller pinjaman.show mengembalikan View, ini TIDAK akan bekerja.
                // Anda perlu route API/JSON di Controller.
                const url = `/pinjaman/${pinjamanId}`;

                // UNTUK SEMENTARA: Kita akan menggunakan AJAX sederhana ke route SHOW untuk mengambil data JSON yang kompleks
                // (Anda harus memastikan PinjamanController@show mengembalikan respons JSON!)
                $.ajax({
                    url: url,
                    method: 'GET',
                    success: function(response) {
                        if (response.pinjaman && response.pinjaman.cicilans) {
                            renderCicilanTable(response.pinjaman.cicilans);
                            // Atur tombol approve/reject
                            $('#btnApprove').show();
                            $('#btnReject').show();
                            $('#modalApproval').hide();
                        } else {
                            $('#cicilanBody').html(
                                '<tr><td colspan="5" class="text-center">Pinjaman belum disetujui atau belum memiliki jadwal cicilan.</td></tr>'
                            );
                            $('#btnApprove').show(); // Tampilkan tombol untuk persetujuan
                            $('#btnReject').show();
                            $('#modalApproval').show().text('Menunggu persetujuan.');
                        }
                    },
                    error: function(xhr) {
                        console.error("Gagal memuat data cicilan:", xhr);
                        $('#cicilanBody').html(
                            '<tr><td colspan="5" class="text-center text-danger">Gagal memuat data. Pastikan PinjamanController@show mengembalikan JSON.</td></tr>'
                        );
                    }
                });
            }

            // FUNGSI MERENDER TABEL CICILAN
            function renderCicilanTable(cicilans) {
                let html = '';
                cicilans.forEach((cicilan, index) => {
                    const isLunas = cicilan.status_pembayaran === 'Lunas';
                    const badgeClass = isLunas ? 'bg-success' : 'bg-warning';
                    const buttonHtml = isLunas ?
                        `<button class="btn btn-sm btn-secondary" disabled>Lunas</button>` :
                        `<button class="btn btn-sm btn-success btn-bayar-modal" data-id="${cicilan.id}" data-total="${cicilan.jumlah_total}">
                        <i class="fas fa-hand-holding-usd"></i> Bayar
                    </button>`;

                    html += `
                    <tr>
                        <td class="text-center">${index + 1}</td>
                        <td>${cicilan.tanggal_jatuh_tempo}</td>
                        <td>Rp ${formatRupiah(cicilan.jumlah_total)}</td>
                        <td><span class="badge ${badgeClass}">${cicilan.status_pembayaran}</span></td>
                        <td>${buttonHtml}</td>
                    </tr>
                `;
                });
                $('#cicilanBody').html(html);
            }

            // --- 2. LOGIKA MODAL BAYAR CICILAN (Dynamically attached) ---
            // Kita menggunakan event delegation karena tombol '.btn-bayar-modal' dibuat secara dinamis
            $(document).on('click', '.btn-bayar-modal', function() {
                const cicilanId = $(this).data('id');
                const total = $(this).data('total');

                // Asumsi route PUT/PATCH untuk pembayaran cicilan
                const urlAction = `/pinjaman/bayar/${cicilanId}`;

                $('#formBayar').attr('action', urlAction);
                $('#modal_cicilan_id').val(cicilanId);
                $('#modal_bayar_total').text(formatRupiah(total));

                $('#bayarCicilanModal').modal('show');
            });

        });
    </script>
@endpush
