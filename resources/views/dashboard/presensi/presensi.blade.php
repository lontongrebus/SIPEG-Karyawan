@extends('layouts.main')
@section('judul', 'Manajemen Data Presensi')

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
                Terjadi kesalahan validasi. Silakan periksa form.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="fas fa-calendar-check me-2"></i> Data Presensi Harian</h4>
                <button type="button" class="btn btn-warning text-dark" data-bs-toggle="modal"
                    data-bs-target="#presensiModal" data-mode="create">
                    <i class="fas fa-plus-circle me-1"></i> Tambah Data Presensi
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-striped table-hover" id="presensiCRUDTable">
                        <thead class="table-secondary">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Karyawan</th>
                                <th>Jam Masuk</th>
                                <th>Jam Keluar</th>
                                <th>Status</th>
                                <th style="width: 120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($dataPresensi as $presensi)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $presensi->tanggal->translatedFormat('d M Y') }}</td>
                                    <td>{{ $presensi->user->name ?? 'N/A' }}</td>
                                    <td>{{ $presensi->jam_masuk ?? '-' }}</td>
                                    <td>{{ $presensi->jam_keluar ?? '-' }}</td>
                                    <td><span
                                            class="badge bg-{{ $presensi->status == 'Hadir' ? 'success' : ($presensi->status == 'Tidak Lengkap' ? 'danger' : 'warning') }}">{{ $presensi->status }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            {{-- Tombol Edit/Detail --}}
                                            <button type="button" class="btn btn-info btn-sm btn-edit-presensi"
                                                data-bs-toggle="modal" data-bs-target="#presensiModal" data-mode="edit"
                                                data-id="{{ $presensi->id }}" data-user-id="{{ $presensi->user_id }}"
                                                data-tanggal="{{ $presensi->tanggal->format('Y-m-d') }}"
                                                data-jammasuk="{{ $presensi->jam_masuk }}"
                                                data-jamkeluar="{{ $presensi->jam_keluar }}"
                                                data-status="{{ $presensi->status }}"
                                                data-keterangan="{{ $presensi->keterangan }}">
                                                <i class="fas fa-edit"></i>
                                            </button>

                                            {{-- Form Hapus --}}
                                            <form action="{{ route('presensi.destroy', $presensi->id) }}" method="POST"
                                                class="d-inline"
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
                                    <td colspan="7" class="text-center">Tidak ada data presensi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL TAMBAH/EDIT PRESENSI --}}
    <div class="modal fade" id="presensiModal" tabindex="-1" aria-labelledby="presensiModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="presensiModalLabel"></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form id="formPresensi" method="POST" action="">
                    @csrf
                    <input type="hidden" name="_method" id="formMethod" value="POST">

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="user_id" class="form-label">Karyawan</label>
                            <select name="user_id" id="user_id" class="form-select" required>
                                <option value="">-- Pilih Karyawan --</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->role }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" name="tanggal" id="tanggal" required>
                        </div>
                        <div class="mb-3">
                            <label for="jam_masuk" class="form-label">Jam Masuk (Koreksi)</label>
                            <input type="time" class="form-control" name="jam_masuk" id="jam_masuk" step="1">
                            <small class="text-muted">Kosongkan jika belum masuk.</small>
                        </div>
                        <div class="mb-3">
                            <label for="jam_keluar" class="form-label">Jam Keluar (Koreksi)</label>
                            <input type="time" class="form-control" name="jam_keluar" id="jam_keluar"
                                step="1">
                            <small class="text-muted">Kosongkan jika belum keluar.</small>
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
                        <button type="submit" class="btn btn-primary" id="submitButton">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            // INISIALISASI DATATABLES
            if (typeof $.fn.DataTable !== 'undefined') {
                $('#presensiCRUDTable').DataTable();
            }

            // LOGIKA MODAL TAMBAH/EDIT PRESENSI
            $('#presensiModal').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                const mode = button.data('mode');

                const form = $('#formPresensi');
                const modalTitle = $('#presensiModalLabel');
                const formMethod = $('#formMethod');
                const submitButton = $('#submitButton');

                // Input fields
                const userIdInput = $('#user_id');
                const tanggalInput = $('#tanggal');
                const jamMasukInput = $('#jam_masuk');
                const jamKeluarInput = $('#jam_keluar');
                const statusInput = $('#status');
                const keteranganInput = $('#keterangan');

                // Reset form
                form[0].reset();
                formMethod.val('POST');
                userIdInput.prop('disabled', false); // Default: bisa diubah

                if (mode === 'create') {
                    modalTitle.text('Tambah Data Presensi Baru');
                    form.attr('action', '{{ route('presensi.store') }}');
                    submitButton.text('Simpan');

                } else if (mode === 'edit') {
                    const id = button.data('id');
                    const userId = button.data('user-id');
                    const tanggal = button.data('tanggal');
                    const jamMasuk = button.data('jammasuk');
                    const jamKeluar = button.data('jamkeluar');
                    const status = button.data('status');
                    const keterangan = button.data('keterangan');

                    modalTitle.text('Edit Data Presensi');
                    form.attr('action', `/presensi/${id}`);
                    formMethod.val('PATCH');
                    submitButton.text('Update');

                    // Isi data
                    userIdInput.val(userId).prop('disabled', true); // User tidak bisa diubah saat edit
                    tanggalInput.val(tanggal);
                    jamMasukInput.val(jamMasuk);
                    jamKeluarInput.val(jamKeluar);
                    statusInput.val(status);
                    keteranganInput.val(keterangan);
                }
            });
        });
    </script>
@endpush
