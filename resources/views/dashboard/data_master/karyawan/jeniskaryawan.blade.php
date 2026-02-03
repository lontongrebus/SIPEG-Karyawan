@extends('layouts.main')

@section('judul')
    Halaman Jenis Karyawan
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    {{-- Tombol Tambah Jenis Karyawan --}}
                    <div class="d-flex justify-content-end mb-3">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#jenisKaryawanModal" data-mode="create">
                            <i class="fas fa-plus-circle me-1"></i> Tambah Jenis Karyawan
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
                                    <h4 class="mb-0"><i class="fas fa-sitemap me-2"></i> Daftar Jenis Karyawan</h4>
                                </div>

                                <div class="table-responsive p-3">
                                    {{-- TAMBAH ID UNTUK DATATABLES --}}
                                    <table class="table table-sm table-bordered table-striped table-hover"
                                        id="jenisKaryawanTable" style="width:100%">
                                        <thead class="table-secondary">
                                            <tr>
                                                <th style="width: 10px" class="text-center">No</th>
                                                <th class="text-center">Nama Jenis</th>
                                                <th class="text-center">Lama Kerja (Hari)</th>
                                                <th class="text-center">Potongan Absen (Rp)</th>
                                                <th class="text-center">Potongan Target/Jam (Rp)</th>
                                                <th class="text-center">Uang Lembur (Rp)</th>
                                                <th class="text-center">Waktu Kerja (Jam)</th>
                                                <th class="text-center">Deskripsi</th>
                                                <th class="text-center">Status Aktif</th>
                                                <th style="width: 120px; text-align: center;" class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($jenisKaryawans as $item)
                                                <tr class="align-middle">
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td>{{ $item->nama_jenis }}</td>
                                                    <td class="text-center">{{ $item->lama_kerja }}</td>
                                                    <td>{{ number_format($item->potongan_absen_harian, 0, ',', '.') }}</td>
                                                    <td>{{ number_format($item->potongan_target_per_jam, 0, ',', '.') }}
                                                    </td>
                                                    <td>{{ number_format($item->uang_lembur_harian, 0, ',', '.') }}</td>
                                                    <td class="text-center">{{ $item->waktu_kerja_harian }}</td>
                                                    <td>{{ $item->deskripsi ?? '-' }}</td>
                                                    <td class="text-center">
                                                        @if ($item->is_active)
                                                            <span class="badge bg-success">Aktif</span>
                                                        @else
                                                            <span class="badge bg-danger">Tidak Aktif</span>
                                                        @endif
                                                    </td>

                                                    {{-- PERBAIKAN KOLOM AKSI (Sejajar dan Rapi) --}}
                                                    <td class="text-center align-middle">
                                                        <div class="d-flex gap-1 justify-content-center align-items-center">
                                                            <button type="button" class="btn btn-warning btn-sm edit-btn"
                                                                data-bs-toggle="modal" data-bs-target="#jenisKaryawanModal"
                                                                data-mode="edit" data-id="{{ $item->id }}"
                                                                data-nama-jenis="{{ $item->nama_jenis }}"
                                                                data-lama-kerja="{{ $item->lama_kerja }}"
                                                                data-potongan-absen-harian="{{ $item->potongan_absen_harian }}"
                                                                data-potongan-target-per-jam="{{ $item->potongan_target_per_jam }}"
                                                                data-uang-lembur-harian="{{ $item->uang_lembur_harian }}"
                                                                data-waktu-kerja-harian="{{ $item->waktu_kerja_harian }}"
                                                                data-deskripsi="{{ $item->deskripsi }}"
                                                                data-is-active="{{ $item->is_active }}">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <form action="{{ route('jeniskaryawan.destroy', $item->id) }}"
                                                                method="POST"
                                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini? Aksi ini tidak dapat dibatalkan!');"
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
                                                    <td colspan="11" class="text-center">Tidak ada data jenis karyawan.
                                                    </td>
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

    {{-- Modal untuk Tambah dan Edit Jenis Karyawan (diperbarui header warnanya) --}}
    <div class="modal fade" id="jenisKaryawanModal" tabindex="-1" aria-labelledby="jenisKaryawanModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                {{-- Gunakan bg-primary (Biru Tua) --}}
                <div class="modal-header bg-primary text-white">
                    <h1 class="modal-title fs-5" id="jenisKaryawanModalLabel"></h1>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <form id="jenisKaryawanForm" method="POST">
                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama_jenis" class="form-label fw-bold">Nama Jenis Karyawan</label>
                            <input type="text" class="form-control" name="nama_jenis" id="nama_jenis" required
                                placeholder="Masukkan Nama Jenis Karyawan" />
                        </div>
                        <div class="mb-3">
                            <label for="lama_kerja" class="form-label fw-bold">Lama Kerja (Hari)</label>
                            <input type="number" class="form-control" name="lama_kerja" id="lama_kerja" required
                                placeholder="Masukkan Lama Kerja Bulanan" />
                        </div>
                        <div class="mb-3">
                            <label for="potongan_absen_harian" class="form-label fw-bold">Potongan Absen Harian</label>
                            <input type="number" class="form-control" name="potongan_absen_harian"
                                id="potongan_absen_harian" required placeholder="Masukkan Potongan Absen Harian" />
                        </div>
                        <div class="mb-3">
                            <label for="potongan_target_per_jam" class="form-label fw-bold">Potongan Target Per
                                Jam</label>
                            <input type="number" class="form-control" name="potongan_target_per_jam"
                                id="potongan_target_per_jam" required placeholder="Masukkan Potongan Target Per Jam" />
                        </div>
                        <div class="mb-3">
                            <label for="uang_lembur_harian" class="form-label fw-bold">Uang Lembur Harian</label>
                            <input type="number" class="form-control" name="uang_lembur_harian" id="uang_lembur_harian"
                                required placeholder="Masukkan Uang Lembur Harian" />
                        </div>
                        <div class="mb-3">
                            <label for="waktu_kerja_harian" class="form-label fw-bold">Waktu Kerja Harian</label>
                            <input type="number" class="form-control" name="waktu_kerja_harian" id="waktu_kerja_harian"
                                required placeholder="Masukkan Waktu Kerja Harian" />
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label fw-bold">Deskripsi</label>
                            <textarea class="form-control" name="deskripsi" id="deskripsi" rows="3"
                                placeholder="Deskripsi singkat jenis karyawan (opsional)"></textarea>
                        </div>

                        <div class="mb-3 form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                value="1">
                            <label class="form-check-label" for="is_active">Aktif</label>
                            <small class="form-text text-muted">Nonaktifkan jika jenis karyawan ini tidak lagi
                                digunakan.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i
                                class="fas fa-times me-1"></i> Tutup</button>
                        <button type="submit" class="btn btn-primary" id="submitButton"><i
                                class="fas fa-save me-1"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

{{-- PANGGIL SEMUA SKRIP DISINI MENGGUNAKAN @push('js') --}}
@push('js')
    <script>
        // Pastikan JQuery tersedia dari layout
        $(document).ready(function() {

            // INISIALISASI DATATABLES UNTUK JENIS KARYAWAN
            $('#jenisKaryawanTable').DataTable({
                // "language": {
                //     // Menggunakan URL yang pasti benar untuk terjemahan Bahasa Indonesia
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

            // --- LOGIKA MODAL JENIS KARYAWAN ---

            const jenisKaryawanModal = document.getElementById('jenisKaryawanModal');
            const jenisKaryawanForm = document.getElementById('jenisKaryawanForm');
            const modalTitle = document.getElementById('jenisKaryawanModalLabel');
            const formMethod = document.getElementById('formMethod');
            const namaJenisInput = document.getElementById('nama_jenis');
            const lamaKerjaInput = document.getElementById('lama_kerja');
            const potonganAbsenHarianInput = document.getElementById('potongan_absen_harian');
            const potonganTargetPerJamInput = document.getElementById('potongan_target_per_jam');
            const uangLemburHarianInput = document.getElementById('uang_lembur_harian');
            const waktuKerjaHarianInput = document.getElementById('waktu_kerja_harian');
            const deskripsiInput = document.getElementById('deskripsi');
            const isActiveCheckbox = document.getElementById('is_active');


            $(jenisKaryawanModal).on('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const mode = button.getAttribute('data-mode');
                const id = button.getAttribute('data-id');

                // Reset form dan hapus validasi sebelumnya
                jenisKaryawanForm.reset();
                jenisKaryawanForm.querySelectorAll('.is-invalid').forEach(el => el.classList.remove(
                    'is-invalid'));
                jenisKaryawanForm.querySelectorAll('.invalid-feedback').forEach(el => el.remove());

                // Set default checkbox state
                isActiveCheckbox.checked = true;

                // Hapus input _method PATCH sementara (Jika menggunakan PATCH di akhir form)
                const existingPatchMethod = jenisKaryawanForm.querySelector(
                    'input[name="_method"][value="PATCH"]');
                if (existingPatchMethod) {
                    existingPatchMethod.remove();
                }

                if (mode === 'create') {
                    modalTitle.textContent = 'Tambah Jenis Karyawan Baru';
                    jenisKaryawanForm.setAttribute('action', '{{ route('jeniskaryawan.store') }}');
                    formMethod.value = 'POST';
                    namaJenisInput.removeAttribute('readonly');
                } else if (mode === 'edit') {
                    modalTitle.textContent = 'Edit Data Jenis Karyawan';

                    // Set action URL secara dinamis
                    jenisKaryawanForm.setAttribute('action', `{{ url('jeniskaryawan') }}/${id}`);
                    formMethod.value = 'PATCH'; // Default method di input hidden, tapi kita gunakan PATCH

                    // Isi data
                    namaJenisInput.value = button.getAttribute('data-nama-jenis');
                    lamaKerjaInput.value = button.getAttribute('data-lama-kerja');
                    potonganAbsenHarianInput.value = button.getAttribute('data-potongan-absen-harian');
                    potonganTargetPerJamInput.value = button.getAttribute('data-potongan-target-per-jam');
                    uangLemburHarianInput.value = button.getAttribute('data-uang-lembur-harian');
                    waktuKerjaHarianInput.value = button.getAttribute('data-waktu-kerja-harian');
                    deskripsiInput.value = button.getAttribute('data-deskripsi');

                    const isActive = button.getAttribute('data-is-active') === '1' || button.getAttribute(
                        'data-is-active') === 'true';
                    isActiveCheckbox.checked = isActive;

                    // Tambahkan input hidden _method untuk method PATCH
                    const patchMethod = document.createElement('input');
                    patchMethod.setAttribute('type', 'hidden');
                    patchMethod.setAttribute('name', '_method');
                    patchMethod.setAttribute('value', 'PATCH');
                    jenisKaryawanForm.appendChild(patchMethod);
                }
            });
        });
    </script>
@endpush
