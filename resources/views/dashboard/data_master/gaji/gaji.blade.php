@extends('layouts.main')

@section('judul')
    Halaman Penggajian
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    {{-- Tombol Tambah Gaji - Ditempatkan di luar card untuk konsistensi --}}
                    <div class="d-flex justify-content-end mb-3 gap-2">
                        <a href="{{ route('gaji.cetak_pdf') }}" class="btn btn-danger" target="_blank">
                            <i class="fas fa-file-pdf me-1"></i> Cetak PDF
                        </a>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#gajiModal"
                            data-mode="create">
                            <i class="fas fa-plus-circle me-1"></i> Tambah Gaji
                        </button>
                    </div>

                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            {{-- Notifikasi Sukses (jika ada) --}}
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif
                            {{-- Notifikasi Error Validasi (jika ada) --}}
                            @if ($errors->any())
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif

                            <div class="card shadow border-0" style="border-radius: 15px;">
                                <div class="card-header bg-primary text-white text-center"
                                    style="border-radius: 15px 15px 0 0;">
                                    <h4 class="mb-0"><i class="fas fa-money-bill-wave me-2"></i> Daftar Penggajian</h4>
                                </div>

                                <div class="table-responsive p-3">
                                    <table class="table table-sm table-bordered table-striped table-hover" id="gajiTable"
                                        style="width:100%">
                                        <thead class="table-secondary">
                                            <tr>
                                                <th style="width: 10px" class="text-center">No</th>
                                                <th class="text-center">Nama Karyawan</th>
                                                <th class="text-center">Periode Gaji</th>
                                                <th class="text-center">Tanggal Pembayaran</th>
                                                <th class="text-center">Gaji Pokok</th>
                                                <th class="text-center">Tunjangan (Paket)</th>
                                                <th class="text-center">Jasa Medis</th>
                                                <th class="text-center">Total Gaji</th>
                                                <th style="width: 120px; text-align: center;" class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($gaji as $item)
                                                {{-- Hitung total tunjangan dari relasi many-to-many untuk ditampilkan di baris tabel --}}
                                                @php
                                                    $totalTunjangan = $item->tunjangans->sum('besar_tunjangan');
                                                    $jasaMedisNominal = $item->jasaMedis->total_jasa_medis ?? 0;
                                                    $gajiPokok = $item->gaji_pokok ?? 0;
                                                    $grandTotal = $gajiPokok + $totalTunjangan + $jasaMedisNominal;
                                                @endphp
                                                <tr class="align-middle">
                                                    {{-- 1. No --}}
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    {{-- 2. Nama Karyawan --}}
                                                    <td>{{ $item->karyawan->nama ?? 'N/A' }}</td>
                                                    {{-- 3. Periode Gaji --}}
                                                    <td>{{ $item->periode_gaji ?? '-' }}</td>
                                                    {{-- 4. Tanggal Pembayaran --}}
                                                    <td>{{ \Carbon\Carbon::parse($item->tanggal_pembayaran)->format('d-m-Y') ?? '-' }}
                                                    </td>
                                                    {{-- 5. Gaji Pokok --}}
                                                    <td class="text-end">Rp {{ number_format($gajiPokok, 2, ',', '.') }}
                                                    </td>
                                                    {{-- 6. Tunjangan (N:N Display) --}}
                                                    <td class="text-wrap">
                                                        <span class="fw-bold">Rp
                                                            {{ number_format($totalTunjangan, 2, ',', '.') }}</span>
                                                        <br>
                                                        <small class="text-muted">
                                                            ({{ $item->tunjangans->pluck('nama_tunjangan')->implode(', ') ?: '-' }})
                                                        </small>
                                                    </td>
                                                    {{-- 7. Jasa Medis --}}
                                                    <td class="text-wrap">
                                                        {{ $item->jasaMedis->nama_jasa_medis ?? '-' }} (Rp
                                                        {{ number_format($jasaMedisNominal, 2, ',', '.') }})
                                                    </td>
                                                    {{-- 8. Total Gaji --}}
                                                    <td class="text-end fw-bold" style="text-wrap: nowrap;">Rp
                                                        {{ number_format($grandTotal, 2, ',', '.') }}
                                                    </td>
                                                    {{-- 9. Aksi --}}
                                                    <td class="text-center align-middle">
                                                        <div class="d-flex justify-content-center gap-1">
                                                            <button type="button" class="btn btn-warning btn-sm"
                                                                data-bs-toggle="modal" data-bs-target="#gajiModal"
                                                                data-mode="edit" data-id="{{ $item->id }}"
                                                                data-karyawanid="{{ $item->karyawan_id }}"
                                                                data-periode="{{ $item->periode_gaji }}"
                                                                data-tanggalpembayaran="{{ $item->tanggal_pembayaran }}"
                                                                data-gajipokok="{{ $item->gaji_pokok }}"
                                                                data-tunjanganids="{{ $item->tunjangans->pluck('id')->toJson() }}"
                                                                data-jasamedisid="{{ $item->jasa_medis_id }}">
                                                                <i class="fas fa-edit"></i>
                                                            </button>

                                                            <form action="{{ route('gaji.destroy', $item->id) }}"
                                                                method="POST"
                                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');"
                                                                class="m-0 p-0 d-inline">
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
                                                    <td colspan="9" class="text-center">Tidak ada data gaji.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL TUNGGAL UNTUK TAMBAH DAN EDIT DATA GAJI --}}
    <div class="modal fade" id="gajiModal" tabindex="-1" aria-labelledby="gajiModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h1 class="modal-title fs-5" id="gajiModalLabel"></h1>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <form id="gajiForm" method="post">
                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="POST">

                    <div class="modal-body">
                        <div class="card card-primary card-outline mb-4">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="karyawan_id" class="form-label fw-bold">Nama Karyawan</label>
                                    <select class="form-select" name="karyawan_id" id="karyawan_id" required>
                                        <option value="">-- Pilih Karyawan --</option>
                                        @foreach ($karyawanList as $karyawan)
                                            <option data-gajipokok="{{ $karyawan->gaji_pokok_bulanan ?? 0 }}"
                                                value="{{ $karyawan->id }}">{{ $karyawan->nama }} (NIP:
                                                {{ $karyawan->nip }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="periode_gaji" class="form-label fw-bold">Periode Gaji</label>
                                    <input type="text" class="form-control" name="periode_gaji" id="periode_gaji"
                                        required placeholder="Contoh: April 2025" />
                                </div>
                                <div class="mb-3">
                                    <label for="tanggal_pembayaran" class="form-label fw-bold">Tanggal
                                        Pembayaran</label>
                                    <input type="date" class="form-control" name="tanggal_pembayaran"
                                        id="tanggal_pembayaran" required />
                                </div>
                                <div class="mb-3">
                                    <label for="gaji_pokok" class="form-label fw-bold">Gaji Pokok</label>
                                    <input type="number" class="form-control" name="gaji_pokok" id="gaji_pokok"
                                        required step="0.01" min="0" placeholder="Contoh: 5000000.00" />
                                </div>

                                {{-- PERUBAHAN: MULTI-SELECT TUNJANGAN (N:N) --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Tunjangan (Bisa Pilih Banyak)</label>
                                    <div id="tunjangan_checkboxes" class="border p-2 rounded"
                                        style="max-height: 200px; overflow-y: auto;">
                                        @forelse ($tunjanganList as $tunjangan)
                                            <div class="form-check">
                                                <input class="form-check-input tunjangan-checkbox" type="checkbox"
                                                    name="tunjangan_ids[]" value="{{ $tunjangan->id }}"
                                                    id="tunjangan_{{ $tunjangan->id }}"
                                                    data-nominal="{{ $tunjangan->besar_tunjangan }}">
                                                <label class="form-check-label" for="tunjangan_{{ $tunjangan->id }}">
                                                    {{ $tunjangan->nama_tunjangan }} (Rp
                                                    {{ number_format($tunjangan->besar_tunjangan, 2, ',', '.') }})
                                                </label>
                                            </div>
                                        @empty
                                            <p class="text-muted mb-0">Tidak ada data tunjangan.</p>
                                        @endforelse
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="jasa_medis_id" class="form-label fw-bold">Jasa Medis</label>
                                    <select class="form-select" name="jasa_medis_id" id="jasa_medis_id">
                                        <option value="">-- Pilih Jasa Medis (Opsional) --</option>
                                        @foreach ($jasaMedisList as $jm)
                                            <option value="{{ $jm->id }}"
                                                data-nominal="{{ $jm->total_jasa_medis }}">
                                                {{ $jm->nama_jasa_medis }} (Rp
                                                {{ number_format($jm->total_jasa_medis, 2, ',', '.') }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="total_gaji_display" class="form-label fw-bold">Total Gaji
                                        (Otomatis)</label>
                                    {{-- Tambahkan field display --}}
                                    <p id="total_gaji_display" class="form-control-plaintext fw-bold">Rp 0,00</p>
                                    <small class="form-text text-muted">Nilai ini dihitung otomatis dan disimpan ke
                                        database.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i
                                class="fas fa-times me-1"></i> Tutup</button>
                        <button type="submit" class="btn btn-primary" id="submitButton">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            // Fungsi helper untuk format rupiah (dibiarkan sama)
            function formatRupiah(angka) {
                var number_string = (parseFloat(angka) || 0).toFixed(2).toString(),
                    split = number_string.split('.'),
                    rupiah = split[0],
                    desimal = split[1],
                    sisa = rupiah.length % 3,
                    rupiah_final = rupiah.substr(0, sisa),
                    ribuan = rupiah.substr(sisa).match(/\d{3}/gi);

                if (ribuan) {
                    separator = sisa ? '.' : '';
                    rupiah_final += separator + ribuan.join('.');
                }
                return 'Rp ' + rupiah_final + ',' + desimal.replace('.', '');
            }

            // ... (Inisialisasi DataTables tetap di sini) ...
            if (typeof $.fn.DataTable !== 'undefined') {
                $('#gajiTable').DataTable({ // Menggunakan ID yang benar: #gajiTable
                    "columnDefs": [{
                        // Targets: Kolom 0 (No) dan Kolom 8 (Aksi)
                        "targets": [0, 8],
                        "orderable": false,
                        "searchable": false
                    }],
                    "pageLength": 10 // Atur jumlah baris default
                });
            }

            // --- VARIABEL DOM ---
            var gajiModal = document.getElementById('gajiModal');
            var gajiForm = document.getElementById('gajiForm');
            var formMethod = document.getElementById('formMethod');
            var modalTitle = document.getElementById('gajiModalLabel');
            var karyawanIdSelect = document.getElementById('karyawan_id');
            var periodeGajiInput = document.getElementById('periode_gaji');
            var tanggalPembayaranInput = document.getElementById('tanggal_pembayaran');
            var gajiPokokInput = document.getElementById('gaji_pokok');
            // Hapus tunjanganIdSelect karena kita akan berinteraksi dengan checkboxes
            var jasaMedisIdSelect = document.getElementById('jasa_medis_id');
            var submitButton = document.getElementById('submitButton');
            var totalGajiDisplay = document.getElementById('total_gaji_display');

            // --- FUNGSI UTAMA: MENGHITUNG TOTAL GAJI DI CLIENT ---
            function calculateAndDisplayTotal() {
                let gajiPokok = parseFloat(gajiPokokInput.value) || 0;
                let tunjanganTotal = 0;
                let jasaMedisValue = 0;

                // 1. Hitung Total Tunjangan (dari CHECKBOXES yang dicentang)
                // Kita cari semua checkbox dengan class .tunjangan-checkbox yang :checked
                $('.tunjangan-checkbox:checked').each(function() {
                    let nominal = parseFloat($(this).data('nominal')) || 0;
                    tunjanganTotal += nominal;
                });

                // 2. Ambil Nilai Jasa Medis
                let selectedJasaMedisOption = $(jasaMedisIdSelect).find('option:selected');
                jasaMedisValue = parseFloat(selectedJasaMedisOption.data('nominal')) || 0;

                // 3. Hitung Total Akhir
                let totalGaji = gajiPokok + tunjanganTotal + jasaMedisValue;

                // 4. Menampilkan Total
                totalGajiDisplay.textContent = formatRupiah(totalGaji);
            }


            // --- Event Listener untuk PENGHITUNGAN OTOMATIS ---
            $(gajiPokokInput).on('input', calculateAndDisplayTotal);
            // Tambahkan listener untuk setiap perubahan pada checkbox tunjangan
            $(document).on('change', '.tunjangan-checkbox', calculateAndDisplayTotal);
            $(jasaMedisIdSelect).on('change', calculateAndDisplayTotal);

            // Event listener untuk perubahan pada dropdown karyawan (memicu pengisian gaji pokok)
            $(karyawanIdSelect).on('change', function() {
                var selectedOption = this.options[this.selectedIndex];
                var gajiPokok = $(selectedOption).data('gajipokok');

                // ISI GAJI POKOK OTOMATIS
                gajiPokokInput.value = gajiPokok;
                calculateAndDisplayTotal();
            });


            $(gajiModal).on('show.bs.modal', function(event) {
                var button = event.relatedTarget;
                var mode = button.getAttribute('data-mode');

                // Reset form, error, dan hapus PATCH method yang mungkin ada
                gajiForm.reset();
                $('.tunjangan-checkbox').prop('checked', false); // PENTING: Reset semua checkbox
                const existingPatchMethod = gajiForm.querySelector('input[name="_method"][value="PATCH"]');
                if (existingPatchMethod) {
                    existingPatchMethod.remove();
                }

                // Tampilkan total gaji 0 saat form kosong
                totalGajiDisplay.textContent = formatRupiah(0);

                if (mode === 'create') {
                    // ... (Logika mode create) ...

                } else if (mode === 'edit') {
                    var id = button.getAttribute('data-id');
                    var karyawanId = button.getAttribute('data-karyawanid');
                    var periode = button.getAttribute('data-periode');
                    var tanggalPembayaran = button.getAttribute('data-tanggalpembayaran');
                    var gajiPokok = button.getAttribute('data-gajipokok');
                    var tunjanganIdsJson = button.getAttribute('data-tunjanganids'); // JSON array string
                    var jasaMedisId = button.getAttribute('data-jasamedisid');

                    modalTitle.textContent = 'Form Edit Gaji';
                    // Sesuaikan action URL
                    gajiForm.action = `{{ url('gaji') }}/${id}`;
                    formMethod.value = 'PATCH';
                    submitButton.textContent = 'Update';

                    // Tambahkan input _method=PATCH
                    const hiddenMethod = document.createElement('input');
                    hiddenMethod.setAttribute('type', 'hidden');
                    hiddenMethod.setAttribute('name', '_method');
                    hiddenMethod.setAttribute('value', 'PATCH');
                    gajiForm.appendChild(hiddenMethod);

                    // Isi form field
                    $(karyawanIdSelect).val(karyawanId).change();
                    periodeGajiInput.value = periode;
                    tanggalPembayaranInput.value = tanggalPembayaran;
                    gajiPokokInput.value = gajiPokok;
                    $(jasaMedisIdSelect).val(jasaMedisId);

                    // ⭐ LOGIKA UTAMA PERBAIKAN TUNJANGAN (CHECKBOXES) ⭐
                    try {
                        let selectedTunjanganIds = JSON.parse(tunjanganIdsJson);

                        // Iterasi setiap ID tunjangan yang didapat dari data
                        selectedTunjanganIds.forEach(tunjanganId => {
                            // Centang checkbox yang sesuai dengan ID tersebut
                            $(`#tunjangan_${tunjanganId}`).prop('checked', true);
                        });

                    } catch (e) {
                        console.error("Gagal parse data-tunjanganids:", e);
                        // Jika gagal, pastikan semua tidak tercentang
                        $('.tunjangan-checkbox').prop('checked', false);
                    }

                    // Panggil kalkulasi final setelah semua data terisi dan checkbox tercentang
                    setTimeout(function() {
                        calculateAndDisplayTotal();
                    }, 50); // Delay singkat untuk memastikan DOM sudah terupdate
                }
            });

            $(gajiModal).on('hidden.bs.modal', function() {
                // ... (Cleanup setelah modal tertutup) ...
            });
        });
    </script>
@endpush
