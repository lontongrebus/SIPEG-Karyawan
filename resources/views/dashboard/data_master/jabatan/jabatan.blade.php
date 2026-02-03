@extends('layouts.main')
@section('judul')
    Halaman Jabatan
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">
            <div class="col-md-12">
                <div class="d-flex justify-content-end mb-3">
                    {{-- Tombol untuk membuka modal Tambah Data --}}
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#jabatanModal"
                        data-mode="create" data-kode-otomatis="{{ $kode_jabatan_otomatis }}">
                        Tambah Data
                    </button>
                </div>
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="table-responsive"> {{-- Menambahkan div responsive untuk tabel --}}
                            <table class="table table-hover table-striped"> {{-- Menggunakan table-hover dan table-striped --}}
                                <thead class="table-dark"> {{-- Header tabel dengan background gelap --}}
                                    <tr>
                                        <th style="width: 10px" class="text-center">No</th>
                                        <th class="text-center">Kode Jabatan</th>
                                        <th class="text-center">Nama Jabatan</th>
                                        <th class="text-center">Deskripsi</th>
                                        <th style="width: 150px; text-align: center;" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($jabatan as $item)
                                        <tr class="align-middle">
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->kode_jabatan }}</td>
                                            <td>{{ $item->nama_jabatan }}</td>
                                            <td>{{ $item->deskripsi }}</td>
                                            <td class="text-center"> {{-- Menambahkan text-center untuk sejajarkan tombol --}}
                                                <div class="d-flex justify-content-center gap-2"> {{-- Menggunakan d-flex dan gap untuk sejajar --}}
                                                    {{-- Tombol Edit yang memicu modal yang sama --}}
                                                    {{-- Menambahkan data-mode="edit" dan data-id, data-nama, dll. --}}
                                                    <button type="button" class="btn btn-warning btn-sm edit-btn"
                                                        data-bs-toggle="modal" data-bs-target="#jabatanModal"
                                                        data-mode="edit" data-id="{{ $item->id }}"
                                                        data-kode="{{ $item->kode_jabatan }}"
                                                        data-nama="{{ $item->nama_jabatan }}"
                                                        data-deskripsi="{{ $item->deskripsi }}">
                                                        Edit
                                                    </button>
                                                    {{-- Formulir Delete --}}
                                                    <form action="{{ route('jabatan.destroy', $item->id) }}" method="POST"
                                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                        {{-- Mengganti "Delete" menjadi "Hapus" --}}
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- --- MODAL TUNGGAL UNTUK TAMBAH DAN EDIT DATA --- --}}
    <div class="modal fade" id="jabatanModal" tabindex="-1" aria-labelledby="jabatanModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="jabatanModalLabel"></h1> {{-- Judul akan diisi JS --}}
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                {{-- Form ini akan diisi dan aksi/metode akan diatur oleh JavaScript --}}
                <form id="jabatanForm" method="post">
                    @csrf
                    {{-- Field ini akan diisi PUT/PATCH oleh JS jika mode edit --}}
                    <input type="hidden" name="_method" id="formMethod" value="POST">

                    <div class="modal-body">
                        <div class="card card-primary card-outline mb-4">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="kode_jabatan" class="form-label">Kode Jabatan</label>
                                    {{-- Atribut readonly akan diatur oleh JS --}}
                                    <input type="text" class="form-control" name="kode" id="kode_jabatan" required />
                                </div>
                                <div class="mb-3">
                                    <label for="nama_jabatan" class="form-label">Nama Jabatan</label>
                                    <input type="text" class="form-control" name="nama" id="nama_jabatan" required />
                                </div>
                                <div class="mb-3">
                                    <label for="deskripsi" class="form-label">Deskripsi</label>
                                    <textarea name="desk" id="deskripsi" class="form-control"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary" id="submitButton">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var jabatanModal = document.getElementById('jabatanModal');
        var jabatanForm = document.getElementById('jabatanForm');
        var formMethod = document.getElementById('formMethod');
        var modalTitle = document.getElementById('jabatanModalLabel');
        var kodeJabatanInput = document.getElementById('kode_jabatan');
        var namaJabatanInput = document.getElementById('nama_jabatan');
        var deskripsiInput = document.getElementById('deskripsi');
        var submitButton = document.getElementById('submitButton');

        jabatanModal.addEventListener('show.bs.modal', function(event) {
            var button = event.relatedTarget; // Tombol yang memicu modal
            var mode = button.getAttribute('data-mode'); // Ambil mode: 'create' atau 'edit'

            // Reset form terlebih dahulu untuk memastikan bersih
            jabatanForm.reset();
            kodeJabatanInput.readOnly = false; // Defaultnya tidak readonly

            if (mode === 'create') {
                // Mode Tambah Data
                modalTitle.textContent = 'Form Tambah Jabatan';
                jabatanForm.action = '{{ url('jabatan') }}'; // Aksi untuk menyimpan data baru
                formMethod.value = 'POST'; // Metode untuk menyimpan data baru
                submitButton.textContent = 'Simpan';

                // Set kode otomatis (jika ada)
                var kodeOtomatis = button.getAttribute('data-kode-otomatis');
                if (kodeOtomatis) {
                    kodeJabatanInput.value = kodeOtomatis;
                    kodeJabatanInput.readOnly = true; // Jadikan readonly
                }

            } else if (mode === 'edit') {
                // Mode Edit Data
                var id = button.getAttribute('data-id');
                var kode = button.getAttribute('data-kode');
                var nama = button.getAttribute('data-nama');
                var deskripsi = button.getAttribute('data-deskripsi');

                modalTitle.textContent = 'Form Edit Jabatan';
                jabatanForm.action = `/jabatan/${id}`; // Aksi untuk update data
                formMethod.value = 'PUT'; // Metode untuk update data
                submitButton.textContent = 'Update';

                // Isi form dengan data yang ada
                kodeJabatanInput.value = kode;
                namaJabatanInput.value = nama;
                deskripsiInput.value = deskripsi;

                kodeJabatanInput.readOnly = true; // Kode jabatan biasanya tidak bisa diubah saat edit
            }
        });
    });
</script>
