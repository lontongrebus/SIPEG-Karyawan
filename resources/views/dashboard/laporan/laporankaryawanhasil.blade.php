@if ($dataKaryawan->isEmpty())
    <div class="alert alert-warning text-center">
        Tidak ada data karyawan yang ditemukan sesuai kriteria filter.
    </div>
@else
    <h5 class="mb-3">Tabel Data Karyawan (Total: {{ $dataKaryawan->count() }})</h5>

    {{-- Info Filter yang Aktif --}}
    <p class="text-muted small">
        Filter Aktif:
        Jenis Karyawan: <strong>{{ $dataKaryawan->first()->jenisKaryawan->nama_jenis ?? 'Semua' }}</strong> |
        Status: <strong>{{ ucfirst($statusPegawai) ?? 'Semua' }}</strong>
    </p>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover" id="laporanKaryawanTable">
            <thead class="table-dark">
                <tr>
                    <th style="width: 10px">No</th>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Jenis Kelamin</th>
                    <th>TTL</th>
                    <th>Jenis Karyawan</th>
                    <th>TMD</th>
                    <th>Status Akun</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($dataKaryawan as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->nip }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->jenis_kelamin }}</td>
                        <td>{{ $item->tempat_lahir }},
                            {{ \Carbon\Carbon::parse($item->tanggal_lahir)->format('d-m-Y') }}</td>
                        <td>{{ $item->jenisKaryawan->nama_jenis ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->terhitung_mulai_dinas)->format('d-m-Y') }}</td>
                        <td>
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

    {{-- Diperlukan JS untuk inisialisasi DataTables jika tidak ada di Blade utama --}}
    <script>
        $(document).ready(function() {
            if (!$.fn.DataTable.isDataTable('#laporanKaryawanTable')) {
                $('#laporanKaryawanTable').DataTable({
                    "paging": true,
                    "searching": true,
                    "ordering": true,
                    "info": true
                });
            }
        });
    </script>
@endif
