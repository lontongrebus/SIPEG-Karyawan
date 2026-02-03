@extends('layouts.main')

@section('judul')
    Halaman Tunjangan
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    {{-- Tombol Tambah Tunjangan --}}
                    <div class="d-flex justify-content-end mb-3">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tunjanganModal"
                            data-mode="create">
                            <i class="fas fa-plus-circle me-1"></i> Tambah Tunjangan
                        </button>
                    </div>

                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            {{-- Notifikasi Sukses --}}
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif
                            {{-- Notifikasi Error Validasi --}}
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
                                    <h4 class="mb-0"><i class="fas fa-hand-holding-usd me-2"></i> Daftar Tunjangan</h4>
                                </div>

                                <div class="table-responsive p-3">
                                    {{-- TAMBAHKAN ID UNTUK DATATABLES --}}
                                    <table class="table table-sm table-bordered table-striped table-hover"
                                        id="tunjanganTable" style="width:100%">
                                        {{-- UBAH class THEAD menjadi table-secondary --}}
                                        <thead class="table-secondary">
                                            <tr>
                                                <th style="width: 10px" class="text-center">No</th>
                                                <th class="text-center">Nama Tunjangan</th>
                                                <th class="text-center">Tipe Tunjangan</th>
                                                <th class="text-center">Besar Tunjangan</th>
                                                <th class="text-center">Deskripsi</th>
                                                <th style="width: 120px; text-align: center;" class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($tunjangans as $item)
                                                <tr class="align-middle">
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td>{{ $item->nama_tunjangan }}</td>
                                                    <td class="text-center">{{ ucfirst($item->tipe_tunjangan) }}</td>
                                                    <td>
                                                        @if ($item->tipe_tunjangan === 'persentase')
                                                            {{ number_format($item->besar_tunjangan, 2, ',', '.') }} %
                                                        @else
                                                            Rp {{ number_format($item->besar_tunjangan, 2, ',', '.') }}
                                                        @endif
                                                    </td>
                                                    <td>{{ $item->deskripsi ?? '-' }}</td>

                                                    {{-- KOLOM AKSI DENGAN PERBAIKAN TATA LETAK --}}
                                                    <td class="text-center align-middle">
                                                        <div class="d-flex justify-content-center gap-1">
                                                            <button type="button" class="btn btn-warning btn-sm"
                                                                data-bs-toggle="modal" data-bs-target="#tunjanganModal"
                                                                data-mode="edit" data-id="{{ $item->id }}"
                                                                data-nama="{{ $item->nama_tunjangan }}"
                                                                data-tipe="{{ $item->tipe_tunjangan }}"
                                                                data-besar="{{ $item->besar_tunjangan }}"
                                                                data-deskripsi="{{ $item->deskripsi }}">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <form action="{{ route('tunjangan.destroy', $item->id) }}"
                                                                method="POST"
                                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');"
                                                                class="m-0 p-0 d-inline"> {{-- Penting: m-0 p-0 d-inline --}}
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
                                                    <td colspan="6" class="text-center">Tidak ada data tunjangan.</td>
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

    {{-- MODAL TUNGGAL UNTUK TAMBAH DAN EDIT DATA TUNJANGAN --}}
    <div class="modal fade" id="tunjanganModal" tabindex="-1" aria-labelledby="tunjanganModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h1 class="modal-title fs-5" id="tunjanganModalLabel"></h1>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <form id="tunjanganForm" method="post">
                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="POST">

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama_tunjangan" class="form-label fw-bold">Nama Tunjangan</label>
                            <input type="text" class="form-control" name="nama_tunjangan" id="nama_tunjangan" required
                                placeholder="Contoh: Tunjangan Makan, Tunjangan Jabatan" />
                        </div>

                        <div class="mb-3">
                            <label for="tipe_tunjangan" class="form-label fw-bold">Tipe Perhitungan Tunjangan</label>
                            <select class="form-select" name="tipe_tunjangan" id="tipe_tunjangan" required>
                                <option value="">-- Pilih Tipe --</option>
                                <option value="fixed">Fixed (Nominal Tetap)</option>
                                <option value="persentase">Persentase (dari Gaji Pokok/Lainnya)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="besar_tunjangan" class="form-label fw-bold">Besaran Tunjangan</label>
                            <input type="number" class="form-control" name="besar_tunjangan" id="besar_tunjangan"
                                required step="0.01" min="0"
                                placeholder="Jika Fixed: 500000.00 | Jika Persentase: 5.00 (untuk 5%)" />
                            <small class="form-text text-muted">Isi nominal rupiah jika 'Fixed', atau nilai persen jika
                                'Persentase'.</small>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label fw-bold">Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" class="form-control"
                                placeholder="Penjelasan detail tunjangan, kriteria, dll. (opsional)"></textarea>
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

            // INISIALISASI DATATABLES UNTUK TUNJANGAN
            // Menggunakan id-ID.json yang benar
            $('#tunjanganTable').DataTable({
                // "language": {
                //     "url": "https://cdn.datatables.net/plug-ins/2.0.8/i18n/id-ID.json"
                // },
                "paging": true,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
                "pageLength": 10
            });

            // --- VARIABEL DAN LOGIKA MODAL TUNJANGAN ---

            var tunjanganModal = document.getElementById('tunjanganModal');
            var tunjanganForm = document.getElementById('tunjanganForm');
            var formMethod = document.getElementById('formMethod');
            var modalTitle = document.getElementById('tunjanganModalLabel');
            var namaTunjanganInput = document.getElementById('nama_tunjangan');
            var tipeTunjanganSelect = document.getElementById('tipe_tunjangan');
            var deskripsiInput = document.getElementById('deskripsi');
            var besarTunjanganInput = document.getElementById('besar_tunjangan');
            var submitButton = document.getElementById('submitButton');

            // FUNGSI UNTUK MENGHAPUS PATCH HIDDEN INPUT
            function removePatchMethod() {
                const patchInput = tunjanganForm.querySelector('input[name="_method"][value="PATCH"]');
                if (patchInput) {
                    patchInput.remove();
                }
            }

            // Event saat modal terbuka
            $(tunjanganModal).on('show.bs.modal', function(event) {
                removePatchMethod(); // Hapus yang lama jika ada

                var button = event.relatedTarget;
                var mode = button.getAttribute('data-mode');
                var id = button.getAttribute('data-id');

                tunjanganForm.reset();
                tunjanganForm.querySelectorAll('.is-invalid').forEach(el => el.classList.remove(
                    'is-invalid'));
                tunjanganForm.querySelectorAll('.invalid-feedback').forEach(el => el.remove());


                if (mode === 'create') {
                    modalTitle.textContent = 'Form Tambah Tunjangan';
                    tunjanganForm.action = '{{ route('tunjangan.store') }}';
                    formMethod.value = 'POST';
                    submitButton.textContent = 'Simpan';
                } else if (mode === 'edit') {
                    modalTitle.textContent = 'Form Edit Tunjangan';
                    tunjanganForm.action = `/tunjangan/${id}`;
                    formMethod.value = 'POST';
                    submitButton.textContent = 'Update';

                    // Tambahkan input _method=PATCH
                    const hiddenMethod = document.createElement('input');
                    hiddenMethod.setAttribute('type', 'hidden');
                    hiddenMethod.setAttribute('name', '_method');
                    hiddenMethod.setAttribute('value', 'PATCH');
                    tunjanganForm.appendChild(hiddenMethod);

                    // Isi form dengan data
                    namaTunjanganInput.value = button.getAttribute('data-nama');
                    tipeTunjanganSelect.value = button.getAttribute('data-tipe');
                    deskripsiInput.value = button.getAttribute('data-deskripsi');
                    besarTunjanganInput.value = button.getAttribute('data-besar');
                }
            });

            // Event saat modal tertutup (membersihkan input PATCH jika mode 'edit' dibatalkan)
            $(tunjanganModal).on('hidden.bs.modal', function() {
                removePatchMethod();
            });

            // Hapus event listener submit yang lama karena logikanya sudah dipindahkan.
            // $(tunjanganForm).on('submit', function(event) { ... }); <-- Dihapus

        });
    </script>
@endpush
