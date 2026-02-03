<?php

namespace App\Http\Controllers;

use App\Models\Presensi;
use App\Models\Ketidakhadiran;
use App\Models\User; // Untuk eager loading nama karyawan
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class RekapPresensiController extends Controller
{
    /**
     * Tampilkan daftar presensi (ADMIN VIEW - CRUD).
     */
    public function index(Request $request)
    {
        // Default filter bulan dan tahun saat ini
        $bulan = $request->get('bulan', Carbon::now()->month);
        $tahun = $request->get('tahun', Carbon::now()->year);

        // Ambil data presensi untuk SEMUA USER dengan eager loading user (untuk nama)
        $dataPresensi = Presensi::with('user')
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->orderBy('tanggal', 'asc')
            ->get();

        // Ambil data cuti yang disetujui (untuk ringkasan di view, opsional)
        $dataCuti = Ketidakhadiran::whereYear('tanggal_mulai', $tahun)
            ->whereMonth('tanggal_mulai', $bulan)
            ->where('status', 'Disetujui')
            ->get();

        return view('dashboard.presensi.rekappresensi', compact('dataPresensi', 'dataCuti', 'bulan', 'tahun'));
    }

    /**
     * Method Show (Hanya untuk Admin/Pimpinan).
     */
    public function show($id)
    {
        $presensi = Presensi::with('user')->findOrFail($id);
        return view('dashboard.presensi.presensi_detail', compact('presensi')); // Membuat view baru
    }

    /**
     * Memproses update data presensi oleh Admin.
     */
    public function update(Request $request, Presensi $presensi)
    {
        $request->validate([
            'jam_masuk' => 'nullable|date_format:H:i:s',
            'jam_keluar' => 'nullable|date_format:H:i:s|after:jam_masuk',
            'status' => 'required|in:Hadir,Terlambat,Pulang Cepat,Tidak Lengkap,Izin,Cuti',
            'keterangan' => 'nullable|string',
        ]);

        $presensi->update($request->only('jam_masuk', 'jam_keluar', 'status', 'keterangan'));

        return back()->with('success', 'Data presensi berhasil dikoreksi.');
    }

    /**
     * Menghapus data presensi.
     */
    public function destroy(Presensi $presensi)
    {
        $presensi->delete();
        return back()->with('success', 'Data presensi berhasil dihapus.');
    }

    // ==================================================================================
    // KHUSUS KARYAWAN (Method indexKaryawan, Show, dll. harus didefinisikan terpisah 
    // jika menggunakan route yang berbeda, atau menggunakan Controller yang berbeda.)
    // Asumsi: Method indexKaryawan berada di RekapPresensiController (untuk karyawan)
    // ==================================================================================

    public function indexKaryawan(Request $request)
    {
        $userId = auth()->id();
        $bulan = $request->get('bulan', Carbon::now()->month);
        $tahun = $request->get('tahun', Carbon::now()->year);

        $dataPresensi = Presensi::where('user_id', $userId)
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->orderBy('tanggal', 'asc')
            ->get();

        $dataCuti = Ketidakhadiran::where('user_id', $userId)
            ->where('status', 'Disetujui')
            ->get();

        return view('dashboard.presensi.rekappresensi_karyawan', compact('dataPresensi', 'dataCuti', 'bulan', 'tahun'));
    }
}