<?php

namespace App\Http\Controllers;

use App\Models\Ketidakhadiran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class KetidakhadiranController extends Controller
{
    // Menu: Ketidakhadiran
    public function index()
    {
        $ketidakhadiran = Ketidakhadiran::where('user_id', auth()->id())->orderBy('tanggal_mulai', 'desc')->get();
        return view('dashboard.presensi.ketidakhadiran', compact('ketidakhadiran'));
    }

    // Halaman Form Tambah/Create
    public function create()
    {
        // Anda bisa menambahkan data yang dibutuhkan di sini, misal jenis-jenis cuti
        return view('dashboard.ketidakhadiran.create');
    }

    // Proses Simpan
    public function store(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jenis' => 'required|in:Cuti Tahunan,Izin Sakit,Cuti Khusus,Izin Lain',
            'alasan' => 'required|string|max:500',
            // 'dokumen' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);

        $tglMulai = Carbon::parse($request->tanggal_mulai);
        $tglSelesai = Carbon::parse($request->tanggal_selesai);
        $jumlahHari = $tglMulai->diffInDays($tglSelesai) + 1;

        // Logika upload dokumen (jika ada)
        // $dokumenPath = $request->file('dokumen') ? $request->file('dokumen')->store('dokumen_izin', 'public') : null;

        Ketidakhadiran::create([
            'user_id' => auth()->id(),
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'jumlah_hari' => $jumlahHari,
            'jenis' => $request->jenis,
            'alasan' => $request->alasan,
            // 'dokumen' => $dokumenPath,
            'status' => 'Pending',
        ]);

        return redirect()->route('ketidakhadiran.index')->with('success', 'Permintaan ketidakhadiran berhasil diajukan.');
    }

    // ... Tambahkan method show, edit, update, destroy sesuai kebutuhan CRUD
}