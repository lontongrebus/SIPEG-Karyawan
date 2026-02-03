<?php

namespace App\Http\Controllers;

use App\Models\Tunjangan; // Import model Tunjangan
use Illuminate\Http\Request;

class TunjanganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tunjangans = Tunjangan::latest()->get(); // Mengambil semua data tunjangan terbaru
        return view('dashboard.data_master.tunjangan.tunjangan', compact('tunjangans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_tunjangan' => 'required|string|max:255|unique:tunjangans,nama_tunjangan', // Nama tunjangan harus unik
            'tipe_tunjangan' => 'required|in:fixed,persentase', // Tipe hanya 'fixed' atau 'persentase'
            'besar_tunjangan' => 'required|numeric|min:0', // <-- Validasi baru
            'deskripsi' => 'nullable|string', // Deskripsi boleh kosong
            'is_active' => 'boolean', // <-- Validasi baru, opsional jika tidak ada di form atau jika checkbox tidak dicentang (false by default)
        ]);

        // Cek jika is_active tidak tercentang, set nilainya secara manual ke false
        // Karena checkbox tidak akan mengirim nilai jika tidak tercentang
        $data = $request->all();
        if (!$request->has('is_active')) {
            $data['is_active'] = false;
        }

        Tunjangan::create($data); // Gunakan $data yang sudah disesuaikan

        return redirect()->route('tunjangan.index')->with('success', 'Data tunjangan berhasil ditambahkan!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tunjangan $tunjangan)
    {
        $request->validate([
            'nama_tunjangan' => 'required|string|max:255|unique:tunjangans,nama_tunjangan,' . $tunjangan->id, // Unik kecuali untuk dirinya sendiri
            'tipe_tunjangan' => 'required|in:fixed,persentase',
            'besar_tunjangan' => 'required|numeric|min:0', // <-- Validasi baru
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean', // <-- Validasi baru
        ]);

        // Cek jika is_active tidak tercentang, set nilainya secara manual ke false
        $data = $request->all();
        if (!$request->has('is_active')) {
            $data['is_active'] = false;
        }

        $tunjangan->update($data); // Gunakan $data yang sudah disesuaikan

        return redirect()->route('tunjangan.index')->with('success', 'Data tunjangan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tunjangan $tunjangan)
    {
        $tunjangan->delete();
        return redirect()->route('tunjangan.index')->with('success', 'Data tunjangan berhasil dihapus!');
    }
}