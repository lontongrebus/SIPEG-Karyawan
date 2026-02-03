@extends('layouts.main')

@section('judul')
    Halaman Jasa Medis
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    {{-- Tombol Tambah Jasa Medis --}}
                    <div class="d-flex justify-content-end mb-3">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#jasaMedisModal"
                            data-mode="create">
                            <i class="fas fa-plus-circle me-1"></i> Tambah Jasa Medis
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
                                    <h4 class="mb-0"><i class="fas fa-hand-holding-medical me-2"></i> Daftar Jasa Medis
                                    </h4>
                                </div>

                                <div class="table-responsive p-3">
                                    {{-- ID UNTUK DATATABLES --}}
                                    <table class="table table-sm table-bordered table-striped table-hover"
                                        id="jasaMedisTable" style="width:100%">
                                        {{-- UBAH class THEAD menjadi table-secondary --}}
                                        <thead class="table-secondary">
                                            <tr>
                                                <th style="width: 10px" class="text-center">No</th>
                                                <th class="text-center">Nama Jasa Medis</th>
                                                <th class="text-center">Nominal Dasar</th>
                                                <th class="text-center">Deskripsi</th>
                                                <th style="width: 120px; text-align: center;" class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {{-- Data sekarang hanya $jasaMedis (tanpa $karyawans) --}}
                                            @forelse ($jasaMedis as $item)
                                                <tr class="align-middle">
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td>{{ $item->nama_jasa_medis }}</td> {{-- Field baru --}}
                                                    <td class="text-end">Rp
                                                        {{ number_format($item->total_jasa_medis, 2, ',', '.') }}</td>
                                                    <td>{{ $item->deskripsi ?? '-' }}</td>

                                                    {{-- KOLOM AKSI DENGAN DATA BARU --}}
                                                    <td class="text-center align-middle">
                                                        <div class="d-flex justify-content-center gap-1">
                                                            <button type="button" class="btn btn-warning btn-sm"
                                                                data-bs-toggle="modal" data-bs-target="#jasaMedisModal"
                                                                data-mode="edit" data-id="{{ $item->id }}"
                                                                data-nama="{{ $item->nama_jasa_medis }}"
                                                                data-nominal="{{ $item->total_jasa_medis }}"
                                                                data-deskripsi="{{ $item->deskripsi }}">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <form action="{{ route('jasa_medis.destroy', $item->id) }}"
                                                                method="POST"
                                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data Jasa Medis ini?');"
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
                                                    <td colspan="5" class="text-center">Tidak ada data Jasa Medis.</td>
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

    {{-- MODAL TUNGGAL UNTUK TAMBAH DAN EDIT DATA JASA MEDIS --}}
    <div class="modal fade" id="jasaMedisModal" tabindex="-1" aria-labelledby="jasaMedisModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h1 class="modal-title fs-5" id="jasaMedisModalLabel"></h1>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <form id="jasaMedisForm" method="post">
                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="POST"> {{-- Default POST --}}

                    <div class="modal-body">
                        <div class="card card-primary card-outline mb-4">
                            <div class="card-body">

                                {{-- 1. NAMA JASA MEDIS --}}
                                <div class="mb-3">
                                    <label for="nama_jasa_medis" class="form-label fw-bold">Nama Jasa Medis</label>
                                    <input type="text" class="form-control" name="nama_jasa_medis" id="nama_jasa_medis"
                                        required placeholder="Contoh: JM Dokter Umum" />
                                </div>

                                {{-- 2. NOMINAL DASAR --}}
                                <div class="mb-3">
                                    <label for="total_jasa_medis" class="form-label fw-bold">Nominal Dasar (Rp)</label>
                                    <input type="number" class="form-control" name="total_jasa_medis"
                                        id="total_jasa_medis" required step="0.01" min="0"
                                        placeholder="Contoh: 3500000.00" />
                                </div>

                                {{-- 3. DESKRIPSI --}}
                                <div class="mb-3">
                                    <label for="deskripsi" class="form-label fw-bold">Deskripsi</label>
                                    <textarea name="deskripsi" id="deskripsi" class="form-control"
                                        placeholder="Keterangan tambahan mengenai Jasa Medis (opsional)"></textarea>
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

{{-- PANGGIL SEMUA SCRIPT MODAL DAN DATATABLES DI SINI --}}
@push('js')
    <script>
        $(document).ready(function() {

            // INISIALISASI DATATABLES UNTUK JASA MEDIS
            if (typeof $.fn.DataTable !== 'undefined') {
                $('#jasaMedisTable').DataTable({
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

            // --- LOGIKA MODAL JASA MEDIS ---

            var jasaMedisModal = document.getElementById('jasaMedisModal');
            var jasaMedisForm = document.getElementById('jasaMedisForm');
            var modalTitle = document.getElementById('jasaMedisModalLabel');
            // Ambil input baru
            var namaJasaMedisInput = document.getElementById('nama_jasa_medis');
            var totalJmInput = document.getElementById('total_jasa_medis');
            var deskripsiInput = document.getElementById('deskripsi');
            var submitButton = document.getElementById('submitButton');
            var formMethodInput = jasaMedisForm.querySelector('#formMethod');


            // FUNGSI UNTUK MENGHAPUS PATCH HIDDEN INPUT
            function removePatchMethod() {
                const patchInput = jasaMedisForm.querySelector('input[name="_method"][value="PATCH"]');
                if (patchInput) {
                    patchInput.remove();
                }
            }

            $(jasaMedisModal).on('show.bs.modal', function(event) {
                removePatchMethod(); // Hapus yang lama jika ada

                var button = event.relatedTarget;
                var mode = button.getAttribute('data-mode');
                var id = button.getAttribute('data-id');

                jasaMedisForm.reset();
                jasaMedisForm.querySelectorAll('.is-invalid').forEach(el => el.classList.remove(
                    'is-invalid'));
                jasaMedisForm.querySelectorAll('.invalid-feedback').forEach(el => el.remove());


                if (mode === 'create') {
                    modalTitle.textContent = 'Form Tambah Data Master Jasa Medis';
                    jasaMedisForm.action = '{{ route('jasa_medis.store') }}';
                    formMethodInput.value = 'POST';
                    submitButton.textContent = 'Simpan';
                } else if (mode === 'edit') {
                    modalTitle.textContent = 'Form Edit Data Master Jasa Medis';
                    // [KOREKSI ROUTE] Menggunakan helper route yang sudah terdefinisi untuk update
                    // Asumsi: route 'jasa_medis.update' menerima ID
                    jasaMedisForm.action = '{{ route('jasa_medis.update', ':id') }}'.replace(':id', id);

                    formMethodInput.value = 'POST'; // method tetap POST
                    submitButton.textContent = 'Update';

                    // Tambahkan input _method=PATCH (sesuai standar Resource Controller Laravel)
                    const hiddenMethod = document.createElement('input');
                    hiddenMethod.setAttribute('type', 'hidden');
                    hiddenMethod.setAttribute('name', '_method');
                    hiddenMethod.setAttribute('value', 'PATCH');
                    jasaMedisForm.appendChild(hiddenMethod);

                    // Isi form dengan data dari data-attribute
                    namaJasaMedisInput.value = button.getAttribute('data-nama');
                    totalJmInput.value = button.getAttribute('data-nominal');
                    deskripsiInput.value = button.getAttribute('data-deskripsi');
                }
            });

            // Event saat modal tertutup (membersihkan input PATCH jika mode 'edit' dibatalkan)
            $(jasaMedisModal).on('hidden.bs.modal', function() {
                removePatchMethod();
            });
        });
    </script>
@endpush
