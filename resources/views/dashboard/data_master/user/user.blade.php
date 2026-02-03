@extends('layouts.main')
@section('judul')
    Kelola User
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">

            {{-- Notifikasi Flash Message --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-1"></i> Terjadi kesalahan validasi. Silakan periksa formulir.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow border-0" style="border-radius: 15px;">
                <div class="card-header bg-primary text-white" style="border-radius: 15px 15px 0 0;">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-users me-2"></i> Daftar Pengguna Sistem</h5>
                        {{-- Tombol untuk membuka modal Tambah Data --}}
                        <button type="button" class="btn btn-light text-primary" data-bs-toggle="modal"
                            data-bs-target="#userModal" data-mode="create">
                            <i class="fas fa-plus-circle me-1"></i> Tambah User
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle" id="user-datatable">
                            <thead class="table-dark">
                                <tr>
                                    <th style="width: 50px" class="text-center">No</th>
                                    <th class="text-start">Nama</th>
                                    <th class="text-start">Email</th>
                                    <th style="width: 120px" class="text-center">Role</th>
                                    <th style="width: 150px; text-align: center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $item)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td class="text-start">{{ $item->name }}</td>
                                        <td class="text-start">{{ $item->email }}</td>
                                        <td class="text-center">
                                            @php
                                                $badgeColor = match ($item->role) {
                                                    'admin' => 'bg-danger',
                                                    'pimpinan' => 'bg-warning text-dark',
                                                    'karyawan' => 'bg-info',
                                                    default => 'bg-secondary',
                                                };
                                            @endphp
                                            <span class="badge {{ $badgeColor }}">{{ ucwords($item->role) }}</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                {{-- Tombol Edit: data-attributes SANGAT PENTING --}}
                                                <button type="button" class="btn btn-warning btn-sm edit-btn"
                                                    data-bs-toggle="modal" data-bs-target="#userModal" data-mode="edit"
                                                    data-id="{{ $item->id }}" data-name="{{ $item->name }}"
                                                    data-email="{{ $item->email }}" data-role="{{ $item->role }}"
                                                    title="Edit Data">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                {{-- Formulir Delete --}}
                                                <form action="{{ route('user.destroy', $item->id) }}" method="POST"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus user {{ $item->name }}?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus Data">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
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

    {{-- --- MODAL TUNGGAL UNTUK TAMBAH DAN EDIT DATA --- --}}
    <div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h1 class="modal-title fs-5" id="userModalLabel"></h1>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                {{-- Hapus action attribute di sini, kita akan atur via JS --}}
                <form id="userForm" method="POST" action="{{ route('user.store') }}">
                    @csrf
                    {{-- Field ini akan diisi PUT/PATCH oleh JS jika mode edit --}}
                    <input type="hidden" name="_method" id="formMethod" value="POST">

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama User</label>
                            <input type="text" class="form-control" name="name" id="name" required />
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" id="email" required />
                        </div>
                        <div class="mb-3" id="passwordGroup">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" id="password" />
                            <small class="text-muted" id="passwordHint" style="display: none;">
                                Kosongkan jika tidak ingin mengganti password.
                            </small>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select name="role" id="role" class="form-control">
                                <option value="" disabled selected hidden>-- Pilih Role --</option>

                                {{-- LETAK PENGATURAN IF HANYA DI SINI --}}
                                @if (Auth::user()->isSuperAdmin())
                                    <option value="super_admin">Super Admin</option>
                                @endif

                                <option value="admin">Admin</option>
                                <option value="pimpinan">Pimpinan</option>
                                <option value="karyawan">Karyawan</option>
                            </select>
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

@push('js')
    <script>
        $(document).ready(function() {
            // --- 1. INISIALISASI DATATABLES ---
            $('#user-datatable').DataTable({
                "columnDefs": [{
                    "orderable": false,
                    "searchable": false,
                    "targets": [0, 4]
                }],
                // Tambahkan language jika Anda ingin Datatables berbahasa Indonesia
                // "language": { "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json" },
            });

            // --- 2. LOGIKA MODAL TUNGGAL (CRUD) ---
            const userModal = document.getElementById('userModal');
            const userForm = document.getElementById('userForm');
            const formMethod = document.getElementById('formMethod');
            const modalTitle = document.getElementById('userModalLabel');
            const submitButton = document.getElementById('submitButton');
            const passwordHint = document.getElementById('passwordHint');

            // Field inputs
            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');
            const roleInput = document.getElementById('role');
            const passwordInput = document.getElementById('password');
            const passwordGroup = document.getElementById('passwordGroup');

            // Menggunakan Vanilla JS listener pada Modal (Paling andal di Bootstrap 5)
            userModal.addEventListener('show.bs.modal', function(event) {
                let button = event.relatedTarget;
                let mode = button.getAttribute('data-mode');

                // 1. Reset Form & Clear Error
                userForm.reset();
                $('.is-invalid').removeClass('is-invalid'); // Hapus class error

                if (mode === "create") {
                    modalTitle.textContent = "Tambah User Baru";
                    submitButton.textContent = "Simpan Data";

                    // Set Rute & Method untuk CREATE
                    userForm.setAttribute('action', '{{ route('user.store') }}');
                    formMethod.value = "POST";

                    // Pengaturan Password untuk CREATE
                    passwordInput.required = true;
                    passwordHint.style.display = "none";
                    passwordGroup.classList.remove("d-none");


                } else if (mode === "edit") {
                    modalTitle.textContent = "Edit Data User";
                    submitButton.textContent = "Update Data";

                    // 2. Mengambil Data dari Data Attributes (Menggunakan .dataset yang modern)
                    let id = button.dataset.id;
                    let name = button.dataset.name;
                    let email = button.dataset.email;
                    let role = button.dataset.role;

                    // 3. Set Rute & Method untuk UPDATE
                    userForm.setAttribute('action', "{{ url('user') }}" + "/" + id);
                    formMethod.value = "PUT"; // Ganti method menjadi PUT/PATCH

                    // 4. Mengisi Form Input
                    nameInput.value = name;
                    emailInput.value = email;
                    roleInput.value = role;

                    // Pengaturan Password untuk EDIT
                    passwordInput.value = "";
                    passwordInput.required = false; // Tidak wajib update
                    passwordHint.style.display = "block"; // Tampilkan hint
                    passwordGroup.classList.remove("d-none"); // Pastikan field password tetap ada
                }
            });

            // Event listener untuk memastikan form di-reset saat modal ditutup
            userModal.addEventListener('hidden.bs.modal', function() {
                userForm.reset();
                $('.is-invalid').removeClass('is-invalid');
            });
        });
    </script>
@endpush
