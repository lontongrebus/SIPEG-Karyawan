@extends('layouts.main')

@section('judul')
    Halaman Karyawan
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    {{-- Tombol Tambah Karyawan --}}
                    <div class="d-flex justify-content-end mb-3">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#karyawanModal"
                            data-mode="create">
                            <i class="fas fa-plus-circle me-1"></i> Tambah Karyawan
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
                                    <h4 class="mb-0"><i class="fas fa-users me-2"></i> Daftar Karyawan</h4>
                                </div>

                                <div class="table-responsive p-3">
                                    {{-- TABLE DENGAN ID 'karyawanTable' UNTUK DATATABLES --}}
                                    <table class="table table-sm table-bordered table-striped table-hover"
                                        id="karyawanTable" style="width:100%">
                                        <thead class="table-secondary">
                                            <tr>
                                                <th style="width: 10px" class="text-center">No</th>
                                                <th class="text-center">NIP</th>
                                                <th class="text-center">Nama</th>
                                                <th class="text-center">Jenis Kelamin</th>
                                                <th class="text-center">TTL</th>
                                                <th class="text-center">Gaji Pokok (Rp)</th>
                                                <th class="text-center">TMD</th>
                                                <th class="text-center">Masa Berlaku STR</th>
                                                <th class="text-center">Masa Berlaku SIP/SIPA</th>
                                                <th class="text-center">Jenis Karyawan</th>
                                                <th class="text-center">Foto</th>
                                                <th style="width: 120px; text-align: center;" class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($karyawan as $item)
                                                <tr class="align-middle">
                                                    {{-- Penomoran di sini hanya menggunakan $loop->iteration karena DataTables yang akan mengurutkan --}}
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td>{{ $item->nip }}</td>
                                                    <td>{{ $item->nama }}</td>
                                                    <td>{{ $item->jenis_kelamin ?? '-' }}</td>
                                                    <td>{{ $item->tempat_lahir }},
                                                        {{ \Carbon\Carbon::parse($item->tanggal_lahir)->format('d-m-Y') }}
                                                    </td>
                                                    <td>{{ number_format($item->gaji_pokok_bulanan, 0, ',', '.') }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($item->terhitung_mulai_dinas)->format('d-m-Y') }}
                                                    </td>
                                                    <td>{{ $item->masa_berlaku_str ? \Carbon\Carbon::parse($item->masa_berlaku_str)->format('d-m-Y') : '-' }}
                                                    </td>
                                                    <td>{{ $item->masa_berlaku_sip ? \Carbon\Carbon::parse($item->masa_berlaku_sip)->format('d-m-Y') : '-' }}
                                                    </td>
                                                    <td>{{ $item->jenisKaryawan->nama_jenis ?? 'Tidak Ada Jenis Karyawan' }}
                                                    </td>
                                                    <td class="text-center">
                                                        @if ($item->foto)
                                                            <a href="#" class="view-photo" data-bs-toggle="modal"
                                                                data-bs-target="#photoModal"
                                                                data-photo-url="{{ Storage::url($item->foto) }}">
                                                                <img src="{{ Storage::url($item->foto) }}"
                                                                    alt="Foto Karyawan" class="img-thumbnail rounded-circle"
                                                                    style="width: 50px; height: 50px; object-fit: cover;">
                                                            </a>
                                                        @else
                                                            <span class="text-muted">Tidak ada foto</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center align-middle">
                                                        <div class="d-flex gap-1 justify-content-center align-items-center">
                                                            {{-- Tombol Edit yang memicu modal --}}
                                                            <button type="button" class="btn btn-warning btn-sm edit-btn"
                                                                data-bs-toggle="modal" data-bs-target="#karyawanModal"
                                                                data-mode="edit" data-id="{{ $item->id }}"
                                                                data-nip="{{ $item->nip }}"
                                                                data-nama="{{ $item->nama }}"
                                                                data-jeniskelamin="{{ $item->jenis_kelamin }}"
                                                                data-tempatlahir="{{ $item->tempat_lahir }}"
                                                                data-tanggallahir="{{ $item->tanggal_lahir }}"
                                                                data-jeniskaryawanid="{{ $item->jenis_karyawan_id }}"
                                                                data-gajipokokbulanan="{{ $item->gaji_pokok_bulanan }}"
                                                                data-tmd="{{ $item->terhitung_mulai_dinas }}"
                                                                data-mbstr="{{ $item->masa_berlaku_str }}"
                                                                data-mbsip="{{ $item->masa_berlaku_sip }}"
                                                                data-foto="{{ $item->foto }}"
                                                                data-email="{{ $item->user->email ?? '' }}">
                                                                <i class="fas fa-edit"></i>
                                                            </button>

                                                            <form action="{{ route('karyawan.destroy', $item->id) }}"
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
                                                    <td colspan="11" class="text-center">Tidak ada data karyawan.</td>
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

        {{-- Modal untuk Tambah dan Edit Karyawan (EXISTING MODAL) --}}
        <div class="modal fade" id="karyawanModal" tabindex="-1" aria-labelledby="karyawanModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h1 class="modal-title fs-5" id="karyawanModalLabel"></h1>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <form id="karyawanForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="_method" id="formMethod" value="POST">

                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3" id="nipGroup">
                                        <label for="nip" class="form-label fw-bold">NIP</label>
                                        {{-- MODIFIKASI: NIP sekarang diisi otomatis di mode CREATE --}}
                                        <input type="text" class="form-control" name="nip" id="nip"
                                            required placeholder="NIP akan diisi otomatis" readonly />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="nama" class="form-label fw-bold">Nama Karyawan</label>
                                        <input type="text" class="form-control" name="nama" id="nama"
                                            required placeholder="Masukkan Nama Karyawan" />
                                    </div>
                                </div>
                            </div>

                            {{-- START: INPUT FIELD AKUN LOGIN (PERBAIKAN) --}}
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-bold">Email Akun Login</label>
                                    <input type="email" class="form-control" name="email" id="email" required
                                        placeholder="Masukkan Email untuk login karyawan" />
                                </div>
                                <div class="col-md-6">
                                    <label for="password" class="form-label fw-bold">Kata Sandi Akun Login</label>
                                    <input type="password" class="form-control" name="password" id="password" required
                                        placeholder="Masukkan Kata Sandi Awal" />
                                    <small class="text-muted" id="passwordHint" style="display:none;">Kosongkan jika
                                        tidak ingin mengubah password.</small>
                                </div>
                            </div>
                            {{-- END: INPUT FIELD AKUN LOGIN --}}


                            <div class="mb-3">
                                <label class="form-label fw-bold">Jenis Kelamin</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="jenis_kelamin"
                                            id="jenis_kelamin_l" value="Laki-laki" required>
                                        <label class="form-check-label" for="jenis_kelamin_l">Laki-laki</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="jenis_kelamin"
                                            id="jenis_kelamin_p" value="Perempuan" required>
                                        <label class="form-check-label" for="jenis_kelamin_p">Perempuan</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="tempat_lahir" class="form-label fw-bold">Tempat Lahir</label>
                                        <input type="text" class="form-control" name="tempat_lahir" id="tempat_lahir"
                                            required placeholder="Masukkan Tempat Lahir" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="tanggal_lahir" class="form-label fw-bold">Tanggal Lahir</label>
                                        <input type="date" class="form-control" name="tanggal_lahir"
                                            id="tanggal_lahir" required />
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="jenis_karyawan_id" class="form-label fw-bold">Jenis Karyawan</label>
                                <select class="form-select" name="jenis_karyawan_id" id="jenis_karyawan_id" required>
                                    <option value="" disabled selected hidden>-- Pilih Jenis Karyawan--</option>
                                    @foreach ($jenis as $item)
                                        <option value="{{ $item->id }}">{{ $item->nama_jenis }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="gaji_pokok_bulanan" class="form-label fw-bold">Gaji Pokok Bulanan (Rp)</label>
                                <input type="number" class="form-control" name="gaji_pokok_bulanan"
                                    id="gaji_pokok_bulanan" required placeholder="Masukkan Gaji Pokok Bulanan Karyawan"
                                    min="0" />
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="terhitung_mulai_dinas" class="form-label fw-bold">Terhitung Mulai
                                            Dinas (TMD)</label>
                                        <input type="date" class="form-control" name="terhitung_mulai_dinas"
                                            id="terhitung_mulai_dinas" required />
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="masa_berlaku_str" class="form-label fw-bold">Masa Berlaku STR</label>
                                        <input type="date" class="form-control" name="masa_berlaku_str"
                                            id="masa_berlaku_str" />
                                        <small class="form-text text-muted">Opsional</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="masa_berlaku_sip" class="form-label fw-bold">Masa Berlaku
                                            SIP/SIPA</label>
                                        <input type="date" class="form-control" name="masa_berlaku_sip"
                                            id="masa_berlaku_sip" />
                                        <small class="form-text text-muted">Opsional</small>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="foto" class="form-label fw-bold">Foto</label>
                                <div class="input-group">
                                    <input type="file" class="form-control" name="foto" id="foto"
                                        accept="image/*" />
                                    <button class="btn btn-outline-secondary" type="button" id="clearFotoInput">
                                        <i class="fas fa-times"></i> Clear Pilihan
                                    </button>
                                </div>
                                <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah foto. Maksimal
                                    2MB.</small>

                                <div id="current_foto" class="mt-2">
                                    {{-- Gambar akan ditampilkan di sini saat mode edit --}}
                                </div>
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

        {{-- MODAL BARU UNTUK MENAMPILKAN FOTO LEBIH BESAR (No changes) --}}
        <div class="modal fade" id="photoModal" tabindex="-1" aria-labelledby="photoModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-dark text-white">
                        <h5 class="modal-title" id="photoModalLabel">Foto Karyawan</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img id="enlargedPhoto" src="" alt="Foto Karyawan" class="img-fluid rounded"
                            style="max-height: 80vh;">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @endsection

    {{-- PANGGIL SEMUA SKRIP DISINI MENGGUNAKAN @push('js') --}}
    @push('js')
        <script>
            // Pastikan DOM sudah dimuat
            $(document).ready(function() {
                // INISIALISASI DATATABLES
                if (typeof $.fn.DataTable !== 'undefined') {
                    $('#karyawanTable').DataTable({
                        // ... (konfigurasi DataTables)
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

                // --- LOGIKA MODAL KARYAWAN ---

                const karyawanModal = document.getElementById('karyawanModal');
                const karyawanForm = document.getElementById('karyawanForm');
                const modalTitle = document.getElementById('karyawanModalLabel');
                const formMethod = document.getElementById('formMethod');
                const nipGroup = document.getElementById('nipGroup'); // Grup NIP
                const nipInput = document.getElementById('nip');
                const namaInput = document.getElementById('nama');
                const jenisKelaminLInput = document.getElementById('jenis_kelamin_l');
                const jenisKelaminPInput = document.getElementById('jenis_kelamin_p');
                const tempatLahirInput = document.getElementById('tempat_lahir');
                const tanggalLahirInput = document.getElementById('tanggal_lahir');
                const jenisKaryawanIdSelect = document.getElementById('jenis_karyawan_id');
                const gajiPokokBulananInput = document.getElementById('gaji_pokok_bulanan');
                const tmdInput = document.getElementById('terhitung_mulai_dinas');
                const mbstrInput = document.getElementById('masa_berlaku_str');
                const mbsipInput = document.getElementById('masa_berlaku_sip');
                const currentFotoDiv = document.getElementById('current_foto');
                const fotoInput = document.getElementById('foto');
                const clearFotoInputBtn = document.getElementById('clearFotoInput');

                // Variabel baru untuk input Akun Login
                const emailInput = document.getElementById('email');
                const passwordInput = document.getElementById('password');
                const passwordHint = document.getElementById('passwordHint');

                $(karyawanModal).on('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const mode = button.getAttribute('data-mode');
                    const id = button.getAttribute('data-id');

                    karyawanForm.reset();
                    karyawanForm.querySelectorAll('.is-invalid').forEach(el => el.classList.remove(
                        'is-invalid'));
                    karyawanForm.querySelectorAll('.invalid-feedback').forEach(el => el.remove());

                    // Reset input file dan tampilan foto
                    fotoInput.value = '';
                    currentFotoDiv.innerHTML = '';
                    // Hapus input hidden 'delete_current_foto' jika ada
                    const existingDeleteFoto = karyawanForm.querySelector('input[name="delete_current_foto"]');
                    if (existingDeleteFoto) {
                        existingDeleteFoto.remove();
                    }

                    jenisKelaminLInput.checked = false;
                    jenisKelaminPInput.checked = false;

                    if (mode === 'create') {
                        modalTitle.textContent = 'Tambah Karyawan Baru';
                        karyawanForm.setAttribute('action', '{{ route('karyawan.store') }}');
                        formMethod.value = 'POST';

                        // LOGIC NIP BARU: NIP disembunyikan dan diisi 'otomatis'
                        nipInput.value = 'NIP akan diisi otomatis setelah data TMD terinput';
                        nipInput.setAttribute('readonly', true);
                        nipGroup.style.display = 'block';

                        currentFotoDiv.classList.add('d-none'); // Sembunyikan div foto lama
                        fotoInput.required = true;

                        // SETTING AKUN LOGIN (CREATE)
                        emailInput.removeAttribute('readonly'); // Pastikan bisa diisi
                        emailInput.required = true;
                        passwordInput.required = true;
                        passwordHint.style.display = 'none';

                    } else if (mode === 'edit') {
                        modalTitle.textContent = 'Edit Data Karyawan';
                        // Menggunakan PATCH untuk update resource
                        karyawanForm.setAttribute('action', `/karyawan/${id}`);
                        formMethod.value = 'PATCH';
                        fotoInput.required = false; // Foto tidak wajib saat edit

                        // NIP Tetap ditampilkan saat EDIT (sudah ada nilainya)
                        nipInput.value = button.getAttribute('data-nip');
                        nipInput.setAttribute('readonly', true);
                        nipGroup.style.display = 'block';

                        // Mengisi form dengan data dari data-attributes
                        namaInput.value = button.getAttribute('data-nama');

                        const jenisKelamin = button.getAttribute('data-jeniskelamin');
                        if (jenisKelamin === 'Laki-laki') {
                            jenisKelaminLInput.checked = true;
                        } else if (jenisKelamin === 'Perempuan') {
                            jenisKelaminPInput.checked = true;
                        }

                        // Mengisi input tanggal (penting untuk format yyyy-mm-dd)
                        tempatLahirInput.value = button.getAttribute('data-tempatlahir');
                        tanggalLahirInput.value = button.getAttribute('data-tanggallahir');
                        jenisKaryawanIdSelect.value = button.getAttribute('data-jeniskaryawanid');
                        gajiPokokBulananInput.value = button.getAttribute('data-gajipokokbulanan');
                        tmdInput.value = button.getAttribute('data-tmd');
                        mbstrInput.value = button.getAttribute('data-mbstr');
                        mbsipInput.value = button.getAttribute('data-mbsip');

                        // --- SETTING AKUN LOGIN (EDIT) ---
                        // Ambil data email dari data-attribute
                        emailInput.value = button.getAttribute('data-email');
                        emailInput.required = true;
                        emailInput.setAttribute('readonly', true); // Email tidak boleh diubah setelah dibuat

                        passwordInput.value = ''; // Kosongkan password
                        passwordInput.required = false; // Password TIDAK wajib
                        passwordHint.style.display = 'block'; // Tampilkan hint
                        // --- END SETTING AKUN LOGIN (EDIT) ---


                        const foto = button.getAttribute('data-foto');

                        // LOGIKA TAMPILAN FOTO LAMA (DISINKRONKAN DENGAN SKRIP GAJI)
                        if (foto && foto !== 'null' && foto !== '') {

                            let normalizedFoto = foto.startsWith('public/') ? foto.substring(7) : foto;
                            var storageUrl = "{{ Storage::url('') }}" + normalizedFoto;

                            currentFotoDiv.innerHTML =
                                `<p class="mb-1">Foto Saat Ini:</p>
                                <img src="${storageUrl}" alt="Foto Karyawan" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;" onerror="console.error('Gagal memuat gambar dari URL: ' + this.src); this.src='{{ asset('images/default-user.png') }}';">
                                <button type="button" class="btn btn-sm btn-outline-danger mt-1" id="removeCurrentFotoBtn">
                                    <i class="fas fa-times"></i> Hapus Foto Saat Ini
                                </button>`;
                            currentFotoDiv.classList.remove('d-none');

                            // Attach event listener to the dynamically created button
                            document.getElementById('removeCurrentFotoBtn').addEventListener('click',
                                function() {
                                    currentFotoDiv.innerHTML =
                                        '<p class="text-danger fw-bold">Foto akan dihapus. Upload foto baru atau biarkan kosong untuk tanpa foto.</p>';

                                    // Tambahkan hidden input ke form
                                    const deleteFotoHidden = document.createElement('input');
                                    deleteFotoHidden.setAttribute('type', 'hidden');
                                    deleteFotoHidden.setAttribute('name', 'delete_current_foto');
                                    deleteFotoHidden.setAttribute('value', '1');
                                    karyawanForm.appendChild(deleteFotoHidden);

                                    // Reset file input
                                    fotoInput.value = '';
                                });
                        } else {
                            currentFotoDiv.innerHTML = '<p class="text-muted">Tidak ada foto saat ini.</p>';
                            currentFotoDiv.classList.remove('d-none');
                        }
                    }
                });

                $(karyawanForm).on('submit', function(event) {
                    if (karyawanForm.getAttribute('action').includes('/karyawan/') && formMethod.value ===
                        'POST') {
                        const hiddenMethod = document.createElement('input');
                        hiddenMethod.setAttribute('type', 'hidden');
                        hiddenMethod.setAttribute('name', '_method');
                        hiddenMethod.setAttribute('value', 'PATCH');
                        karyawanForm.appendChild(hiddenMethod);
                    }
                });

                $(clearFotoInputBtn).on('click', function() {
                    fotoInput.value = '';
                });

                // LOGIC FOR PHOTO MODAL (View Photo)
                const photoModal = document.getElementById('photoModal');
                const enlargedPhoto = document.getElementById('enlargedPhoto');

                $(photoModal).on('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const photoUrl = button.getAttribute('data-photo-url');

                    if (photoUrl) {
                        enlargedPhoto.src = photoUrl;
                    } else {
                        enlargedPhoto.src = '';
                    }
                });
            });
        </script>
    @endpush
