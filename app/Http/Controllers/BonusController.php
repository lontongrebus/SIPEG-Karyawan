<?php

namespace App\Http\Controllers;

use App\Models\Bonus; // Import model Bonus
// Hapus import App\Models\Karyawan; karena tidak lagi relevan untuk tabel bonus ini
use Illuminate\Http\Request;

class BonusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil semua data bonus terbaru.
        // Hapus with('karyawan') karena tidak ada lagi karyawan_id di tabel bonus ini.
        $bonuses = Bonus::latest()->get();

        // Hapus pengiriman $karyawanList karena tidak ada dropdown karyawan di form bonus ini.
        return view('dashboard.data_master.bonus.bonus', compact('bonuses'));
    }

    /**
     * Show the form for creating a new resource.
     * Tidak digunakan.
     */
    public function create()
    {
        return redirect()->route('bonus.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_bonus' => 'required|string|max:255|unique:bonuses,nama_bonus', // Validasi nama_bonus unik
            'nominal_bonus' => 'required|numeric|min:0', // Nominal bonus harus angka
            'desk' => 'nullable|string', // Deskripsi boleh kosong
        ]);

        Bonus::create($request->all());

        return redirect()->route('bonus.index')->with('success', 'Data bonus berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     * Tidak digunakan.
     */
    public function show(string $id)
    {
        return redirect()->route('bonus.index');
    }

    /**
     * Show the form for editing the specified resource.
     * Tidak digunakan.
     */
    public function edit(string $id)
    {
        return redirect()->route('bonus.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $bonus = Bonus::find($id);
        $request->validate([
            'nama_bonus' => 'required|string|max:255|unique:bonuses,nama_bonus,' . $bonus->id, // Validasi unik, kecuali untuk dirinya sendiri
            'nominal_bonus' => 'required|numeric|min:0',
            'desk' => 'nullable|string',
        ]);

        $bonus->update($request->all());

        return redirect()->route('bonus.index')->with('success', 'Data bonus berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Bonus::find($id)->delete();
        return redirect()->route('bonus.index')->with('success', 'Data bonus berhasil dihapus!');
    }
}