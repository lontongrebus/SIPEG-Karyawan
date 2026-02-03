<?php

namespace App\Http\Controllers;

use App\Models\JenisKaryawan; // Import model JenisKaryawan
use Illuminate\Http\Request;
use Illuminate\Validation\Rule; // Import Rule untuk validasi unique saat update

class JenisKaryawanController extends Controller
{
    /**
     * Menampilkan daftar jenis karyawan.
     */
    public function index()
    {
        // Mengambil semua data jenis karyawan dari database
        $jenisKaryawans = JenisKaryawan::all();
        // Mengembalikan view dengan data jenis karyawan
        return view('dashboard.data_master.karyawan.jeniskaryawan', compact('jenisKaryawans'));
    }

    /**
     * Menampilkan formulir untuk membuat sumber daya baru.
     * (Metode ini bisa kosong jika Anda menggunakan modal di halaman index)
     */
    public function create()
    {
        // Karena Anda menggunakan modal untuk tambah/edit di halaman index,
        // metode ini biasanya tidak perlu mengembalikan view.
        // Jika Anda memiliki halaman pembuatan khusus, Anda akan mengembalikan view-nya di sini.
    }

    /**
     * Menyimpan jenis karyawan yang baru dibuat di penyimpanan.
     */
    public function store(Request $request)
    {
        // Mendefinisikan aturan validasi untuk input
        $rules = [
            'nama_jenis' => 'required|string|max:255|unique:jenis_karyawans,nama_jenis', // Nama jenis harus unik di tabel jenis_karyawans
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean', // Checkbox akan mengirim 1 atau 0, Laravel akan mengkonversinya ke boolean
            'lama_kerja' => 'required|integer|min:0',
            'potongan_absen_harian' => 'required|integer|min:0',
            'potongan_target_per_jam' => 'required|integer|min:0',
            'uang_lembur_harian' => 'required|integer|min:0',
            'waktu_kerja_harian' => 'required|integer|min:0',
        ];

        // Melakukan validasi request
        $request->validate($rules);

        // Mengambil semua data dari request kecuali token CSRF dan method spoofing
        $data = $request->except(['_token', '_method']);

        // Jika 'is_active' tidak dicentang (tidak ada di request), set nilainya menjadi false
        if (!isset($data['is_active'])) {
            $data['is_active'] = false;
        }

        // Membuat record baru di tabel jenis_karyawans
        JenisKaryawan::create($data);

        // Mengarahkan kembali ke halaman index dengan pesan sukses
        return redirect()->route('jeniskaryawan.index')->with('success', 'Jenis karyawan berhasil ditambahkan!');
    }

    /**
     * Menampilkan sumber daya yang ditentukan.
     * (Metode ini bisa kosong jika tidak ada halaman detail khusus)
     */
    public function show(JenisKaryawan $jenisKaryawan)
    {
        // Metode ini dapat diimplementasikan jika Anda memiliki halaman detail khusus untuk jenis karyawan.
        // return view('data_master.jenis_karyawan_show', compact('jenisKaryawan'));
    }

    /**
     * Menampilkan formulir untuk mengedit sumber daya yang ditentukan.
     * (Metode ini bisa kosong jika Anda menggunakan modal di halaman index)
     */
    public function edit(JenisKaryawan $jenisKaryawan)
    {
        // Metode ini bisa kosong jika Anda menggunakan modal untuk membuat dan mengedit.
        // Jika Anda memiliki halaman edit khusus, Anda akan mengembalikan view-nya di sini.
        // return view('data_master.jenis_karyawan_edit', compact('jenisKaryawan'));
    }

    /**
     * Memperbarui sumber daya yang ditentukan di penyimpanan.
     */
    public function update(Request $request, $id)
    {
        $jenisKaryawan = JenisKaryawan::findOrFail($id);
        // Mendefinisikan aturan validasi untuk input
        $rules = [
            // Nama jenis harus unik, kecuali untuk dirinya sendiri (saat update)
            'nama_jenis' => ['required', 'string', 'max:255', Rule::unique('jenis_karyawans', 'nama_jenis')->ignore($jenisKaryawan->id)],
            'deskripsi' => 'nullable|string',
            'is_active' => 'boolean',
            'lama_kerja' => 'required|integer|min:0',
            'potongan_absen_harian' => 'required|integer|min:0',
            'potongan_target_per_jam' => 'required|integer|min:0',
            'uang_lembur_harian' => 'required|integer|min:0',
            'waktu_kerja_harian' => 'required|integer|min:0',
        ];

        // Melakukan validasi request
        $request->validate($rules);

        // Mengambil semua data dari request kecuali token CSRF dan method spoofing
        $data = $request->except(['_token', '_method']);

        // Jika 'is_active' tidak dicentang (tidak ada di request), set nilainya menjadi false
        if (!isset($data['is_active'])) {
            $data['is_active'] = false;
        }

        // Memperbarui record di tabel jenis_karyawans
        $jenisKaryawan->update($data);

        // Mengarahkan kembali ke halaman index dengan pesan sukses
        return redirect()->route('jeniskaryawan.index')->with('success', 'Jenis karyawan berhasil diperbarui!');
    }

    /**
     * Menghapus sumber daya yang ditentukan dari penyimpanan.
     */
    public function destroy($id)
    {
        $jenisKaryawan = JenisKaryawan::findOrFail($id);
        $jenisKaryawan->delete();

        // Mengarahkan kembali ke halaman index dengan pesan sukses
        return redirect()->route('jeniskaryawan.index')->with('success', 'Jenis karyawan berhasil dihapus!');
    }
}
