<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;
use App\Models\User; // Pastikan model User terimport

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil user yang sedang login.
     * Dapat diakses oleh semua role (Admin, Pimpinan, Karyawan).
     */
    public function index()
    {
        // Mengambil data user yang sedang login
        $user = Auth::user();

        // View yang dikembalikan adalah view tunggal untuk semua role
        return view('dashboard.data_master.user.profile', compact('user'));
    }

    /**
     * Memproses pembaruan data profil (nama, email, dan foto).
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            // Email harus unik kecuali jika email tersebut adalah email user saat ini
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB Maks
        ]);

        $data = $request->only('name', 'email');

        // 1. Logika Pemrosesan Foto
        if ($request->hasFile('foto')) {
            if ($user->foto && file_exists(public_path($user->foto))) {
                unlink(public_path($user->foto));
            }

            $path = $request->file('foto')->store('profile_photos', 'public');
            $user->foto = 'storage/' . $path;
        }

        // 2. Simpan Perubahan Data
        $user->update($data);

        return redirect()->route('profile.index')->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Memproses pembaruan kata sandi.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = Auth::user();

        // 1. Verifikasi Password Lama
        if (!Hash::check($request->current_password, $user->password)) {
            // Jika password lama tidak cocok
            throw ValidationException::withMessages([
                'current_password' => ['Password lama tidak valid.'],
            ]);
        }

        // 2. Update Password
        $user->fill([
            'password' => Hash::make($request->password),
        ])->save();

        return redirect()->route('profile.index')->with('success', 'Kata sandi berhasil diperbarui!');
    }
}
