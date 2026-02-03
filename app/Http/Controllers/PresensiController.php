<?php

namespace App\Http\Controllers;

use App\Models\Presensi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Carbon\Carbon; // Tambahkan import Carbon

class PresensiController extends Controller
{
    /**
     * Menampilkan daftar data presensi (Index) untuk Admin.
     * Menggunakan tampilan presensi_data.blade.php yang menggunakan modal.
     */
    public function index()
    {
        // Ambil semua data presensi dengan relasi user
        $dataPresensi = Presensi::with('user')->orderBy('tanggal', 'desc')->get();
        // Ambil data user untuk dropdown di modal (asumsi role yang diizinkan)
        $users = User::where('role', 'karyawan')->get(['id', 'name', 'role']);

        return view('dashboard.presensi.presensi', compact('dataPresensi', 'users'));
    }

    /**
     * Menampilkan rekap data presensi read-only untuk PIMPINAN.
     * Menggunakan view yang berbeda (misal: presensi_rekap.blade.php).
     */
    public function indexPimpinan()
    {
        // Ambil data presensi yang dibutuhkan Pimpinan, mungkin hanya data bulan ini atau semua
        $dataPresensi = Presensi::with('user')
            ->whereMonth('tanggal', Carbon::now()->month)
            ->whereYear('tanggal', Carbon::now()->year)
            ->orderBy('tanggal', 'desc')
            ->get();

        // Di tampilan Pimpinan, tidak perlu data 'users' untuk dropdown input

        // PENTING: Anda harus membuat view ini
        return view('dashboard.presensi.presensirekap', compact('dataPresensi'));
    }

    /**
     * Menyimpan data presensi baru (Store).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'jam_masuk' => 'nullable|date_format:H:i:s',
            'jam_keluar' => 'nullable|date_format:H:i:s|after_or_equal:jam_masuk',
            'status' => 'required|string|max:50',
            'keterangan' => 'nullable|string|max:255',
            // Aturan unique di bawah di-comment, hati-hati jika terjadi duplikasi.
            // 'user_id' => [
            //     'required',
            //     Rule::unique('presensi')->where(function ($query) use ($request) {
            //         return $query->where('tanggal', $request->tanggal);
            //     }),
            // ],
        ], [
            'user_id.unique' => 'Karyawan ini sudah memiliki data presensi pada tanggal yang sama.',
            'jam_keluar.after_or_equal' => 'Jam keluar harus setelah atau sama dengan jam masuk.',
        ]);

        try {
            // Cek duplikasi manual jika Rule::unique di-comment
            $existing = Presensi::where('user_id', $validated['user_id'])
                ->where('tanggal', $validated['tanggal'])
                ->first();

            if ($existing) {
                return redirect()->route('presensi.index')->with('error', 'Karyawan ini sudah memiliki data presensi pada tanggal yang sama.');
            }

            Presensi::create($validated);
            return redirect()->route('presensi.index')->with('success', 'Data Presensi berhasil ditambahkan!');
        } catch (\Exception $e) {
            // Log the error (optional)
            return redirect()->route('presensi.index')->with('error', 'Gagal menambahkan Data Presensi. Error: ' . $e->getMessage());
        }
    }

    // Metode 'show' (untuk detail) dan 'create' (untuk form baru)
    // tidak diimplementasikan penuh karena menggunakan modal di halaman index.
    public function create()
    {
        abort(404);
    }
    public function show(string $id)
    {
        abort(404);
    }
    public function edit(string $id)
    {
        abort(404);
    }

    /**
     * Memperbarui data presensi yang ada (Update).
     */
    public function update(Request $request, string $id)
    {
        $presensi = Presensi::findOrFail($id);

        $validated = $request->validate([
            // user_id tidak perlu divalidasi unique lagi karena sudah ada
            'tanggal' => 'required|date',
            'jam_masuk' => 'nullable|date_format:H:i:s',
            'jam_keluar' => 'nullable|date_format:H:i:s|after_or_equal:jam_masuk',
            'status' => 'required|string|max:50',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'jam_keluar.after_or_equal' => 'Jam keluar harus setelah atau sama dengan jam masuk.',
        ]);

        try {
            $presensi->update($validated);
            return redirect()->route('presensi.index')->with('success', 'Data Presensi berhasil diperbarui!');
        } catch (\Exception $e) {
            // Log the error (optional)
            return redirect()->route('presensi.index')->with('error', 'Gagal memperbarui Data Presensi. Error: ' . $e->getMessage());
        }
    }

    /**
     * Menghapus data presensi (Destroy).
     */
    public function destroy(string $id)
    {
        try {
            $presensi = Presensi::findOrFail($id);
            $presensi->delete();
            return redirect()->route('presensi.index')->with('success', 'Data Presensi berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('presensi.index')->with('error', 'Gagal menghapus Data Presensi.');
        }
    }

    // --- Metode Karyawan (Asumsi ada di PresensiController) ---
    public function createMasuk()
    { /* ... */
        abort(404);
    }
    public function storeMasuk()
    { /* ... */
        abort(404);
    }
    public function createKeluar()
    { /* ... */
        abort(404);
    }
    public function storeKeluar()
    { /* ... */
        abort(404);
    }
}