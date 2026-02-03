@extends('layouts.main')

@section('judul')
    Daftar Karyawan (Read-Only)
@endsection

@section('content')
    <div class="app-content">
        <div class="container-fluid">
            <div class="card shadow border-0" style="border-radius: 15px;">
                <div class="card-header bg-success text-white" style="border-radius: 15px 15px 0 0;">
                    <h5 class="mb-0"><i class="fas fa-users me-2"></i> Daftar Data Karyawan (Total:
                        {{ $karyawan->count() }})</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small">Tabel ini menyajikan daftar lengkap data karyawan dan status akun mereka
                        dalam mode hanya baca (Read-Only).</p>

                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle" id="karyawan-pimpinan-datatable">
                            <thead class="table-dark">
                                <tr>
                                    <th style="width: 50px" class="text-center">No</th>
                                    <th class="text-start">NIP</th>
                                    <th class="text-start">Nama</th>
                                    <th class="text-center">Jenis Kelamin</th>
                                    <th class="text-start">Jenis Karyawan</th>
                                    <th class="text-start">Email Akun</th>
                                    <th class="text-center">Status Akun</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($karyawan as $item)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>{{ $item->nip }}</td>
                                        <td>{{ $item->nama }}</td>
                                        <td class="text-center">{{ $item->jenis_kelamin }}</td>
                                        <td>{{ $item->jenisKaryawan->nama_jenis ?? '-' }}</td>
                                        <td>{{ $item->user->email ?? 'N/A' }}</td>
                                        <td class="text-center">
                                            @if ($item->user_id)
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-danger">Non-Aktif</span>
                                            @endif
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
@endsection

@push('js')
    <script>
        // Inisialisasi DataTables untuk Pimpinan
        $(document).ready(function() {
            $('#karyawan-pimpinan-datatable').DataTable({
                "order": [
                    [2, 'asc']
                ], // Urutkan berdasarkan Nama Karyawan
                "paging": true,
                "searching": true,
                "info": true,
            });
        });
    </script>
@endpush
