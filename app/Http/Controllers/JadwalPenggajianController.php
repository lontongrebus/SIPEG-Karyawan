<?php

namespace App\Http\Controllers;

use App\Models\JadwalPenggajian;
use Illuminate\Http\Request;

class JadwalPenggajianController extends Controller
{
    /**
     * Menampilkan dan mengedit jadwal penggajian (asumsi hanya ada satu record).
     */
    public function index()
    {
        // Ambil record pertama atau buat baru jika belum ada
        $jadwal = JadwalPenggajian::firstOrNew([]);
        return view('dashboard.transaksi.jadwalpenggajian', compact('jadwal'));
    }

    /**
     * Menyimpan/memperbarui jadwal penggajian.
     */
    public function update(Request $request)
    {
        $request->validate([
            'tanggal_potong_gaji' => 'required|integer|between:1,31',
            'tanggal_pembayaran_gaji' => 'required|integer|between:1,31',
            'catatan' => 'nullable|string',
        ], [
            'tanggal_potong_gaji.between' => 'Tanggal potong gaji harus antara 1 sampai 31.',
            'tanggal_pembayaran_gaji.between' => 'Tanggal pembayaran gaji harus antara 1 sampai 31.',
        ]);

        // Cari record pertama atau buat jika belum ada
        $jadwal = JadwalPenggajian::firstOrNew([]);

        $jadwal->tanggal_potong_gaji = $request->tanggal_potong_gaji;
        $jadwal->tanggal_pembayaran_gaji = $request->tanggal_pembayaran_gaji;
        $jadwal->catatan = $request->catatan;
        $jadwal->save();

        return redirect()->route('jadwal.index')->with('success', 'Jadwal penggajian berhasil diperbarui.');
    }
}
