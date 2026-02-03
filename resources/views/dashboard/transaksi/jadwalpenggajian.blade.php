@extends('layouts.main')

@section('judul', 'Pengaturan Jadwal Penggajian')

@section('content')
    <div class="container-fluid py-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                **Error saat menyimpan!**
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow border-0" style="border-radius: 15px;">
            <div class="card-header bg-secondary text-white" style="border-radius: 15px 15px 0 0;">
                <h4 class="mb-0"><i class="fas fa-calendar-alt me-2"></i> Pengaturan Tanggal Gaji Bulanan</h4>
            </div>

            <div class="card-body">
                <form action="{{ route('jadwal.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <p class="text-muted">Atur hari dalam sebulan untuk batas akhir perhitungan gaji dan tanggal
                        pembayarannya.</p>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="tanggal_potong_gaji" class="form-label fw-bold">Tanggal Potong Gaji (Hari
                                ke-)</label>
                            <input type="number" name="tanggal_potong_gaji" id="tanggal_potong_gaji" class="form-control"
                                value="{{ $jadwal->tanggal_potong_gaji ?? 25 }}" min="1" max="31" required>
                            <div class="form-text">Contoh: 25. Artinya, gaji dihitung dari tanggal 26 bulan lalu hingga
                                tanggal 25 bulan ini.</div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="tanggal_pembayaran_gaji" class="form-label fw-bold">Tanggal Pembayaran Gaji (Hari
                                ke-)</label>
                            <input type="number" name="tanggal_pembayaran_gaji" id="tanggal_pembayaran_gaji"
                                class="form-control" value="{{ $jadwal->tanggal_pembayaran_gaji ?? 1 }}" min="1"
                                max="31" required>
                            <div class="form-text">Contoh: 1. Artinya, gaji dibayar pada tanggal 1 bulan berikutnya.</div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="catatan" class="form-label fw-bold">Catatan / Kebijakan Tambahan</label>
                        <textarea name="catatan" id="catatan" class="form-control" rows="3">{{ $jadwal->catatan }}</textarea>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-success"><i class="fas fa-save me-2"></i> Simpan Pengaturan
                            Jadwal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
