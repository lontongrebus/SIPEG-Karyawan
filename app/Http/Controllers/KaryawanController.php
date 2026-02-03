<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\JenisKaryawan; // Diperlukan untuk dropdown
use App\Models\User;         // Diperlukan untuk akun login
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class KaryawanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Eager load relasi jenisKaryawan dan user untuk tampilan tabel
        $karyawan = Karyawan::with(['jenisKaryawan', 'user'])->latest()->get();
        $jenis = JenisKaryawan::all();

        return view('dashboard.data_master.karyawan.karyawan', compact('karyawan', 'jenis'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            // NIP tidak divalidasi karena dibuat otomatis di backend
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_karyawan_id' => 'required|exists:jenis_karyawans,id',
            'gaji_pokok_bulanan' => 'required|integer|min:0',
            'terhitung_mulai_dinas' => 'required|date',
            'masa_berlaku_str' => 'nullable|date',
            'masa_berlaku_sip' => 'nullable|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB Max

            // Validasi Akun Login Baru
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        // 1. BUAT AKUN USER DULU
        $user = User::create([
            'name' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'karyawan', // Asumsi role default adalah 'karyawan'
        ]);

        // Tentukan ID yang akan digunakan untuk NIP. 
        // Karyawan::max('id') + 1 mengasumsikan ID selanjutnya (nomor urut).
        $nextId = Karyawan::max('id') + 1;

        // 2. GENERATE NIP OTOMATIS
        $tmdDate = Carbon::parse($request->terhitung_mulai_dinas);
        $bulanTMD = $tmdDate->format('m');
        $tahunTMD = $tmdDate->format('Y');

        // Format NIP: NIP-[Nomor Urut 3 Digit]-[Bulan TMD]-[Tahun TMD]
        $nipBaru = "NIP-" . sprintf("%03d-%s-%s", $nextId, $bulanTMD, $tahunTMD);

        // 3. HANDLE UPLOAD FOTO
        $path = null;
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('public/karyawan_photos');
        }

        // 4. SIMPAN DATA KARYAWAN
        Karyawan::create([
            'user_id' => $user->id, // Tautkan ke user yang baru dibuat
            'nip' => $nipBaru, // NIP yang digenerate
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_karyawan_id' => $request->jenis_karyawan_id,
            'gaji_pokok_bulanan' => $request->gaji_pokok_bulanan,
            'terhitung_mulai_dinas' => $request->terhitung_mulai_dinas,
            'masa_berlaku_str' => $request->masa_berlaku_str,
            'masa_berlaku_sip' => $request->masa_berlaku_sip,
            'foto' => $path,
        ]);

        return redirect()->route('karyawan.index')->with('success', 'Data karyawan dan NIP otomatis berhasil ditambahkan: ' . $nipBaru);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Karyawan $karyawan)
    {
        $rules = [
            // NIP tidak divalidasi karena readonly
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_karyawan_id' => 'required|exists:jenis_karyawans,id',
            'gaji_pokok_bulanan' => 'required|integer|min:0',
            'terhitung_mulai_dinas' => 'required|date',
            'masa_berlaku_str' => 'nullable|date',
            'masa_berlaku_sip' => 'nullable|date',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB Max

            // Validasi Akun Login (Email harus readonly di form, Password optional)
            'email' => 'required|string|email|max:255|unique:users,email,' . $karyawan->user_id,
            'password' => 'nullable|string|min:8',
        ];

        $request->validate($rules);

        // 1. UPDATE DATA USER (Jika ada perubahan password)
        $user = $karyawan->user;
        if ($user) {
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }
            // Email seharusnya tidak berubah karena sudah diset readonly di form, tapi kita update jika perlu
            $user->name = $request->nama;
            $user->save();
        }

        // 2. HANDLE PENGHAPUSAN/PERGANTIAN FOTO
        $newPath = $karyawan->foto;

        if ($request->has('delete_current_foto') && $karyawan->foto) {
            // Hapus foto lama dari storage
            Storage::delete($karyawan->foto);
            $newPath = null;
        }

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($karyawan->foto) {
                Storage::delete($karyawan->foto);
            }
            // Simpan foto baru
            $newPath = $request->file('foto')->store('public/karyawan_photos');
        }

        // 3. UPDATE DATA KARYAWAN
        $karyawan->update([
            // NIP dan user_id tidak diubah
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_karyawan_id' => $request->jenis_karyawan_id,
            'gaji_pokok_bulanan' => $request->gaji_pokok_bulanan,
            // NIP tidak di-regenerate, namun TMD mungkin diubah
            'terhitung_mulai_dinas' => $request->terhitung_mulai_dinas,
            'masa_berlaku_str' => $request->masa_berlaku_str,
            'masa_berlaku_sip' => $request->masa_berlaku_sip,
            'foto' => $newPath,
        ]);

        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Karyawan $karyawan)
    {
        // 1. Hapus Foto (jika ada)
        if ($karyawan->foto) {
            Storage::delete($karyawan->foto);
        }

        // 2. Hapus User terkait
        if ($karyawan->user) {
            $karyawan->user->delete();
        }

        // 3. Hapus Karyawan
        $karyawan->delete();

        return redirect()->route('karyawan.index')->with('success', 'Data karyawan berhasil dihapus!');
    }
}