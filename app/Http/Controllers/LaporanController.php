<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gaji;
use App\Models\Karyawan; // Diperlukan untuk dropdown filter
use App\Models\JenisKaryawan; // Diperlukan untuk dropdown filter
use Barryvdh\DomPDF\Facade\Pdf; // Diperlukan untuk mencetak PDF
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Menampilkan form filter untuk Laporan Gaji (HTML View).
     */
    public function laporanGaji()
    {
        // Ambil data untuk dropdown filter
        // Ambil semua karyawan yang sudah memiliki akun user
        $karyawanList = Karyawan::whereNotNull('user_id')->get();

        // Ambil semua periode gaji yang unik untuk filter
        $periodeList = Gaji::distinct()->pluck('periode_gaji');

        // Tampilkan halaman dengan form filter
        return view('dashboard.laporan.laporanpenggajian', compact('karyawanList', 'periodeList'));
    }

    /**
     * Memproses filter dan menampilkan hasil Laporan Gaji (HTML).
     */
    public function cetakHasilGaji(Request $request)
    {
        // 1. Ambil data dari form filter
        $periode = $request->input('periode_gaji');
        $karyawanId = $request->input('karyawan_id');

        // 2. Query database berdasarkan filter, termasuk eager loading relasi
        $dataGaji = Gaji::with(['karyawan', 'tunjangans', 'jasaMedis'])
            ->when($periode, function ($query, $periode) {
                return $query->where('periode_gaji', $periode);
            })
            ->when($karyawanId, function ($query, $karyawanId) {
                return $query->where('karyawan_id', $karyawanId);
            })
            ->latest('tanggal_pembayaran')
            ->get();

        // 3. Tampilkan data tersebut dalam format tabel hasil
        // View ini perlu dibuat jika Anda ingin menampilkan hasil di halaman terpisah
        return view('dashboard.laporan.laporanpenggajianhasil', compact('dataGaji', 'periode', 'karyawanId'));
    }

    /**
     * Memproses filter dan mencetak hasil Laporan Gaji (PDF).
     */
    public function cetakLaporanGajiPdf(Request $request)
    {
        // 1. Ambil data dari form filter (sama seperti cetakHasilGaji)
        $periode = $request->input('periode_gaji');
        $karyawanId = $request->input('karyawan_id');

        // 2. Query database
        $dataGaji = Gaji::with(['karyawan', 'tunjangans', 'jasaMedis'])
            ->when($periode, function ($query, $periode) {
                return $query->where('periode_gaji', $periode);
            })
            ->when($karyawanId, function ($query, $karyawanId) {
                return $query->where('karyawan_id', $karyawanId);
            })
            ->latest('tanggal_pembayaran')
            ->get();

        // Helper function untuk format rupiah (DIPERLUKAN DI PDF)
        $formatRupiah = function ($angka) {
            return 'Rp ' . number_format($angka, 2, ',', '.');
        };

        // Setup PDF
        ini_set('memory_limit', '256M');
        // Menggunakan path yang disesuaikan dengan asumsi Pimpinan
        $pdf = Pdf::loadView('dashboard.laporan.laporanpenggajianhasil', compact('dataGaji', 'periode', 'karyawanId', 'formatRupiah'));

        // Tentukan nama file yang akan diunduh
        $fileName = 'Laporan_Gaji_' . Carbon::now()->format('YmdHis') . '.pdf';

        // Kembalikan file PDF untuk stream/unduh
        return $pdf->stream($fileName);
    }

    public function laporanKaryawan(Request $request)
    {
        $jenisKaryawanId = $request->input('jenis_karyawan_id');
        $statusPegawai = $request->input('status_pegawai'); // 'aktif' atau 'nonaktif'

        // Ambil data untuk filter
        $jenisList = JenisKaryawan::all();

        $dataKaryawan = collect(); // Inisialisasi koleksi kosong

        // Hanya jalankan query jika ada filter yang disubmit atau saat pertama kali load
        if ($request->isMethod('GET')) {
            $query = Karyawan::with('jenisKaryawan')
                ->when($jenisKaryawanId, fn($query) => $query->where('jenis_karyawan_id', $jenisKaryawanId));

            // Asumsi: Status Karyawan ditentukan oleh keberadaan user_id (aktif) atau field status lain
            if ($statusPegawai === 'aktif') {
                $query->whereNotNull('user_id');
            } elseif ($statusPegawai === 'nonaktif') {
                $query->whereNull('user_id');
            }

            // Jika ada filter yang diset, atau ini adalah load awal, ambil data
            if ($jenisKaryawanId || $statusPegawai || !$request->hasAny(['jenis_karyawan_id', 'status_pegawai'])) {
                $dataKaryawan = $query->get();
            }
        }

        return view('dashboard.laporan.laporankaryawan', compact('dataKaryawan', 'jenisList', 'jenisKaryawanId', 'statusPegawai'));
    }

    // Method untuk cetak PDF Karyawan
    public function cetakLaporanKaryawanPdf(Request $request)
    {
        $jenisKaryawanId = $request->input('jenis_karyawan_id');
        $statusPegawai = $request->input('status_pegawai');

        $query = Karyawan::with('jenisKaryawan')
            ->when($jenisKaryawanId, fn($query) => $query->where('jenis_karyawan_id', $jenisKaryawanId));

        if ($statusPegawai === 'aktif') {
            $query->whereNotNull('user_id');
        } elseif ($statusPegawai === 'nonaktif') {
            $query->whereNull('user_id');
        }

        $dataKaryawan = $query->get();

        ini_set('memory_limit', '256M');
        $pdf = Pdf::loadView('dashboard.laporan.laporankaryawanhasil', compact('dataKaryawan', 'jenisKaryawanId', 'statusPegawai'));

        $fileName = 'Laporan_Karyawan_' . Carbon::now()->format('YmdHis') . '.pdf';
        return $pdf->stream($fileName);
    }
}
