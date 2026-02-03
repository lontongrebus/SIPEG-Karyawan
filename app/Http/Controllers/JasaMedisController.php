<?php

namespace App\Http\Controllers;

use App\Models\JasaMedis;
// Hapus import App\Models\Karyawan; karena tidak lagi relevan
use Illuminate\Http\Request;

class JasaMedisController extends Controller
{
    /**
     * Tampilkan daftar Jasa Medis (Read).
     */
    public function index()
    {
        // Mengambil semua data Jasa Medis terbaru. Tidak perlu 'with(karyawan)'.
        $jasaMedis = JasaMedis::latest()->get();

        // Hanya mengirim data Jasa Medis ke view.
        return view('dashboard.data_master.jasa_medis.jasa_medis', compact('jasaMedis'));
    }

    /* Metode 'create' tidak diperlukan. */

    /**
     * Simpan Jasa Medis baru ke database (Create/Store).
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'nama_jasa_medis' => 'required|string|max:255|unique:jasa_medis,nama_jasa_medis', // Tambahkan validasi unik untuk nama JM
            'total_jasa_medis' => 'required|numeric|min:0',
            // 'tanggal_hitung' dan 'periode' dihapus karena ini data master
            'deskripsi' => 'nullable|string|max:255',
        ]);

        // 2. Simpan data
        JasaMedis::create($request->all());

        return redirect()->route('jasa_medis.index')->with('success', 'Data Jasa Medis berhasil ditambahkan.');
    }

    /* Metode 'show' dan 'edit' tidak diperlukan. */

    /**
     * Perbarui Jasa Medis di database (Update).
     */
    public function update(Request $request, JasaMedis $jasaMedis)
    {
        // 1. Validasi input
        $request->validate([
            // Validasi unik, kecuali untuk dirinya sendiri
            'nama_jasa_medis' => 'required|string|max:255|unique:jasa_medis,nama_jasa_medis,' . $jasaMedis->id,
            'total_jasa_medis' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string|max:255',
        ]);

        // 2. Perbarui data
        $jasaMedis->update($request->all());

        return redirect()->route('jasa_medis.index')->with('success', 'Data Jasa Medis berhasil diperbarui.');
    }

    /**
     * Hapus Jasa Medis dari database (Delete).
     */
    public function destroy(JasaMedis $jasaMedis)
    {
        $jasaMedis->delete();

        return redirect()->route('jasa_medis.index')->with('success', 'Data Jasa Medis berhasil dihapus.');
    }
}