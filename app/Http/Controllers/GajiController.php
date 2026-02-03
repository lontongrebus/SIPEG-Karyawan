<?php

namespace App\Http\Controllers;

use App\Models\Gaji;
use App\Models\Karyawan;
use App\Models\Tunjangan;
use App\Models\JasaMedis;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class GajiController extends Controller
{
    /**
     * Display a listing of the resource (ADMIN VIEW).
     */
    public function index()
    {
        // Eager load relasi tunjangans (Many-to-Many) dan jasaMedis (One-to-Many)
        $gaji = Gaji::with(['karyawan', 'tunjangans', 'jasaMedis'])->latest()->get();
        $karyawanList = Karyawan::with('jenisKaryawan')->get();
        $tunjanganList = Tunjangan::all();
        $jasaMedisList = JasaMedis::all(); // Menggantikan $bonusList

        return view('dashboard.data_master.gaji.gaji', compact('gaji', 'karyawanList', 'tunjanganList', 'jasaMedisList'));
    }

    /**
     * Display a listing of the resource (PIMPINAN VIEW / Read-Only).
     */
    public function indexPimpinan()
    {
        // Ambil semua data gaji, dengan eager loading relasi
        $gaji = Gaji::with(['karyawan', 'tunjangans', 'jasaMedis'])->latest('tanggal_pembayaran')->get();

        // Arahkan ke view read-only
        return view('dashboard.data_master.gaji.gajipimpinan', compact('gaji'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawans,id',
            'periode_gaji' => 'required|string|max:255',
            'tanggal_pembayaran' => 'required|date',
            'gaji_pokok' => 'required|numeric|min:0',
            // Tunjangan sekarang berupa array, wajib diisi array meskipun kosong
            'tunjangan_ids' => 'nullable|array',
            'tunjangan_ids.*' => 'exists:tunjangans,id',
            // Jasa Medis (FK)
            'jasa_medis_id' => 'nullable|exists:jasa_medis,id',
            // Kolom 'bukti' dihapus dari validasi
        ]);

        $data = $request->except(['_token', '_method', 'tunjangan_ids']);

        // 1. HITUNG TOTAL GAJI SEBELUM DISIMPAN
        $total = $this->calculateTotalGaji($request);
        $data['total_gaji'] = $total;

        // 2. Buat data Gaji
        $gaji = Gaji::create($data);

        // 3. Simpan relasi Many-to-Many (Tunjangan)
        if ($request->has('tunjangan_ids')) {
            $gaji->tunjangans()->sync($request->tunjangan_ids);
        } else {
            $gaji->tunjangans()->sync([]);
        }

        return redirect()->route('gaji.index')->with('success', 'Data gaji berhasil ditambahkan!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Gaji $gaji)
    {
        $rules = [
            'karyawan_id' => 'required|exists:karyawans,id',
            'periode_gaji' => 'required|string|max:255',
            'tanggal_pembayaran' => 'required|date',
            'gaji_pokok' => 'required|numeric|min:0',
            // Tunjangan sekarang berupa array
            'tunjangan_ids' => 'nullable|array',
            'tunjangan_ids.*' => 'exists:tunjangans,id',
            // Jasa Medis (FK)
            'jasa_medis_id' => 'nullable|exists:jasa_medis,id',
            // Kolom 'bukti' dihapus dari validasi
        ];

        $request->validate($rules);

        $data = $request->except(['_token', '_method', 'tunjangan_ids']);

        // 1. HITUNG TOTAL GAJI SEBELUM DISIMPAN
        $total = $this->calculateTotalGaji($request);
        $data['total_gaji'] = $total;

        // 2. Update data Gaji
        $gaji->update($data);

        // 3. Update relasi Many-to-Many (Tunjangan)
        if ($request->has('tunjangan_ids')) {
            $gaji->tunjangans()->sync($request->tunjangan_ids);
        } else {
            $gaji->tunjangans()->sync([]);
        }

        return redirect()->route('gaji.index')->with('success', 'Data gaji berhasil diperbarui!');
    }

    /**
     * Method helper untuk menghitung total gaji dari request
     */
    private function calculateTotalGaji(Request $request)
    {
        // 1. Ambil nilai Gaji Pokok
        $gajiPokok = floatval($request->gaji_pokok);

        // 2. Hitung Total Tunjangan (dari array ID)
        $totalTunjangan = 0;
        if ($request->has('tunjangan_ids') && is_array($request->tunjangan_ids)) {
            $tunjanganNominals = Tunjangan::whereIn('id', $request->tunjangan_ids)->pluck('besar_tunjangan')->toArray();
            $totalTunjangan = array_sum($tunjanganNominals);
        }

        // 3. Ambil nilai Jasa Medis (dari satu FK)
        $jasaMedisNominal = 0;
        if ($request->jasa_medis_id) {
            $jm = JasaMedis::find($request->jasa_medis_id);
            $jasaMedisNominal = $jm->total_jasa_medis ?? 0;
        }

        // 4. Hitung total
        return $gajiPokok + $totalTunjangan + $jasaMedisNominal;
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gaji $gaji)
    {
        // Sebelum menghapus Gaji, relasi Many-to-Many di tabel pivot akan otomatis dihapus (cascade delete).
        $gaji->delete();

        return redirect()->route('gaji.index')->with('success', 'Data gaji berhasil dihapus!');
    }

    /**
     * Tampilkan data gaji HANYA untuk karyawan yang sedang login (KARYAWAN VIEW).
     */
    public function indexKaryawan()
    {
        // 1. Dapatkan Karyawan ID dari User yang login
        $user = Auth::user();
        // Asumsi model User memiliki relasi hasOne/One-to-One ke Karyawan
        $karyawan = $user->karyawan;

        if (!$karyawan) {
            return redirect('/dashboard/karyawan')->with('error', 'Data karyawan Anda belum terhubung. Silakan hubungi administrator.');
        }

        $karyawanId = $karyawan->id;

        // 2. Ambil semua data gaji berdasarkan Karyawan ID yang login
        $gaji = Gaji::where('karyawan_id', $karyawanId)
            ->with(['karyawan', 'tunjangans', 'jasaMedis'])
            ->latest()
            ->get();

        // 3. Tampilkan view khusus karyawan
        return view('dashboard_karyawan.gajisaya', compact('gaji'));
    }

    public function cetakSlipGajiKaryawan($gaji_id)
    {
        ini_set('memory_limit', '256M');

        // Cari data gaji
        $gaji = Gaji::with(['karyawan.jenisKaryawan', 'tunjangans', 'jasaMedis'])
            ->findOrFail($gaji_id);

        // Verifikasi bahwa gaji ini milik karyawan yang sedang login
        if ($gaji->karyawan->user_id !== Auth::id()) {
            return redirect()->route('gaji.saya')->with('error', 'Akses ditolak. Slip gaji ini bukan milik Anda.');
        }

        // Helper function untuk format rupiah
        $formatRupiah = function ($angka) {
            return 'Rp ' . number_format($angka, 2, ',', '.');
        };

        $pdf = Pdf::loadView('dashboard_karyawan.slipgaji', compact('gaji', 'formatRupiah'));

        $fileName = 'Slip-Gaji-' . $gaji->karyawan->nama . '-' . $gaji->periode_gaji . '.pdf';

        return $pdf->stream($fileName);
    }
    public function cetakPdf()
    {
        ini_set('memory_limit', '256M');
        // Ambil semua data gaji, dengan eagerly loading relasi
        $gaji = Gaji::with(['karyawan', 'tunjangans', 'jasaMedis'])->latest('tanggal_pembayaran')->get();

        $pdf = Pdf::loadView('dashboard.data_master.gaji.gajipdf', compact('gaji'));

        $fileName = 'Laporan-Penggajian-' . Carbon::now()->format('YmdHis') . '.pdf';

        return $pdf->stream($fileName);
    }
}