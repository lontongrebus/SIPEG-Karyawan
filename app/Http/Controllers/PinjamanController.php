<?php

namespace App\Http\Controllers;

use App\Models\Pinjaman;
use App\Models\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PinjamanController extends Controller
{
    /**
     * Menampilkan daftar pinjaman aktif.
     */
    public function index()
    {
        $listPinjaman = Pinjaman::with('user')
            ->where('status', 'BELUM_LUNAS')
            ->latest()
            ->paginate(10);

        $karyawanList = Karyawan::with('jenisKaryawan')->get();

        return view('dashboard.transaksi.pinjaman', compact('listPinjaman', 'karyawanList'));
    }

    /**
     * Menyimpan pinjaman baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal_pinjam' => 'required|date',
            'jumlah_pinjaman' => 'required|integer|min:1000',
            'jumlah_cicilan_per_bulan' => 'required|integer|min:1000',
            'keterangan' => 'nullable|string|max:255',
        ]);

        // Sisa pinjaman awal sama dengan jumlah pinjaman
        Pinjaman::create(array_merge($request->all(), [
            'sisa_pinjaman' => $request->jumlah_pinjaman,
            'status' => 'BELUM_LUNAS',
        ]));

        return redirect()->route('pinjaman.index')->with('success', 'Data pinjaman berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail pinjaman (opsional: riwayat cicilan).
     */
    public function show(Pinjaman $pinjaman)
    {
        $karyawanList = Karyawan::with('jenisKaryawan')->get();

        return view('dashboard.transaksi.pinjaman', compact('pinjaman'));
    }

    /**
     * Menghapus pinjaman.
     */
    public function destroy(Pinjaman $pinjaman)
    {
        if ($pinjaman->sisa_pinjaman < $pinjaman->jumlah_pinjaman) {
            return back()->with('error', 'Pinjaman tidak dapat dihapus karena sudah ada cicilan yang dibayar.');
        }

        $pinjaman->delete();
        return back()->with('success', 'Data pinjaman berhasil dihapus.');
    }
}
