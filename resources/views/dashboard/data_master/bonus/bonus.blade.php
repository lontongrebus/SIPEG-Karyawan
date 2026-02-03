@extends('layouts.main')

@section('judul')
    Halaman Bonus
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    {{-- Tombol Tambah Bonus --}}
                    <div class="d-flex justify-content-end mb-3">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bonusModal"
                            data-mode="create">
                            <i class="fas fa-plus-circle me-1"></i> Tambah Bonus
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
                                    <h4 class="mb-0"><i class="fas fa-gift me-2"></i> Daftar Bonus</h4>
                                </div>

                                <div class="table-responsive p-3">
                                    {{-- TAMBAHKAN ID UNTUK DATATABLES --}}
                                    <table class="table table-sm table-bordered table-striped table-hover" id="bonusTable"
                                        style="width:100%">
                                        {{-- UBAH class THEAD menjadi table-secondary --}}
                                        <thead class="table-secondary">
                                            <tr>
                                                <th style="width: 10px" class="text-center">No</th>
                                                <th class="text-center">Nama Bonus</th>
                                                <th class="text-center">Nominal Bonus</th>
                                                <th class="text-center">Deskripsi</th>
                                                <th style="width: 120px; text-align: center;" class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($bonuses as $item)
                                                <tr class="align-middle">
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td>{{ $item->nama_bonus }}</td>
                                                    <td class="text-center">Rp
                                                        {{ number_format($item->nominal_bonus, 2, ',', '.') }}</td>
                                                    <td>{{ $item->desk ?? '-' }}</td> {{-- Menggunakan field 'desk' --}}

                                                    {{-- KOLOM AKSI DENGAN PERBAIKAN TATA LETAK --}}
                                                    <td class="text-center align-middle">
                                                        <div class="d-flex justify-content-center gap-1">
                                                            <button type="button" class="btn btn-warning btn-sm"
                                                                data-bs-toggle="modal" data-bs-target="#bonusModal"
                                                                data-mode="edit" data-id="{{ $item->id }}"
                                                                data-nama="{{ $item->nama_bonus }}"
                                                                data-nominal="{{ $item->nominal_bonus }}"
                                                                data-desk="{{ $item->desk }}">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <form action="{{ route('bonus.destroy', $item->id) }}"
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
                                                    <td colspan="5" class="text-center">Tidak ada data bonus.</td>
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

    {{-- MODAL TUNGGAL UNTUK TAMBAH DAN EDIT DATA BONUS --}}
    <div class="modal fade" id="bonusModal" tabindex="-1" aria-labelledby="bonusModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h1 class="modal-title fs-5" id="bonusModalLabel"></h1>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <form id="bonusForm" method="post">
                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="POST">

                    <div class="modal-body">
                        <div class="card card-primary card-outline mb-4">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="nama_bonus" class="form-label fw-bold">Nama Bonus</label>
                                    <input type="text" class="form-control" name="nama_bonus" id="nama_bonus" required
                                        placeholder="Contoh: Bonus Kinerja Tahunan" />
                                </div>
                                <div class="mb-3">
                                    <label for="nominal_bonus" class="form-label fw-bold">Nominal Bonus</label>
                                    <input type="number" class="form-control" name="nominal_bonus" id="nominal_bonus"
                                        required step="0.01" min="0" placeholder="Contoh: 1500000.00" />
                                </div>
                                <div class="mb-3">
                                    <label for="desk" class="form-label fw-bold">Deskripsi</label>
                                    <textarea name="desk" id="desk" class="form-control"
                                        placeholder="Keterangan tambahan mengenai bonus (opsional)"></textarea>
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

            // INISIALISASI DATATABLES UNTUK BONUS
            $('#bonusTable').DataTable({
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

            // --- LOGIKA MODAL BONUS ---

            var bonusModal = document.getElementById('bonusModal');
            var bonusForm = document.getElementById('bonusForm');
            var formMethod = document.getElementById('formMethod');
            var modalTitle = document.getElementById('bonusModalLabel');
            var namaBonusInput = document.getElementById('nama_bonus');
            var nominalBonusInput = document.getElementById('nominal_bonus');
            var deskInput = document.getElementById('desk');
            var submitButton = document.getElementById('submitButton');

            // FUNGSI UNTUK MENGHAPUS PATCH HIDDEN INPUT
            function removePatchMethod() {
                const patchInput = bonusForm.querySelector('input[name="_method"][value="PATCH"]');
                if (patchInput) {
                    patchInput.remove();
                }
            }

            $(bonusModal).on('show.bs.modal', function(event) {
                removePatchMethod(); // Hapus yang lama jika ada

                var button = event.relatedTarget;
                var mode = button.getAttribute('data-mode');
                var id = button.getAttribute('data-id');

                bonusForm.reset();
                bonusForm.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                bonusForm.querySelectorAll('.invalid-feedback').forEach(el => el.remove());


                if (mode === 'create') {
                    modalTitle.textContent = 'Form Tambah Bonus';
                    bonusForm.action = '{{ route('bonus.store') }}';
                    formMethod.value = 'POST';
                    submitButton.textContent = 'Simpan';
                } else if (mode === 'edit') {
                    modalTitle.textContent = 'Form Edit Bonus';
                    bonusForm.action = `/bonus/${id}`;
                    formMethod.value = 'POST';
                    submitButton.textContent = 'Update';

                    // Tambahkan input _method=PATCH
                    const hiddenMethod = document.createElement('input');
                    hiddenMethod.setAttribute('type', 'hidden');
                    hiddenMethod.setAttribute('name', '_method');
                    hiddenMethod.setAttribute('value', 'PATCH');
                    bonusForm.appendChild(hiddenMethod);

                    // Isi form dengan data
                    namaBonusInput.value = button.getAttribute('data-nama');
                    nominalBonusInput.value = button.getAttribute('data-nominal');
                    deskInput.value = button.getAttribute('data-desk');
                }
            });

            // Event saat modal tertutup (membersihkan input PATCH jika mode 'edit' dibatalkan)
            $(bonusModal).on('hidden.bs.modal', function() {
                removePatchMethod();
            });
        });
    </script>
@endpush
