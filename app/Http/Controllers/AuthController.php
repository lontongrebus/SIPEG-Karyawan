<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function index()
    {
        return view('auth.login');
    }

    /**
     * Memproses permintaan login.
     */
    public function processLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            // KOREKSI LOGIKA REDIRECT: Admin dan Pimpinan diarahkan ke dashboard admin
            if ($user->role === User::ROLE_SUPER_ADMIN || $user->role === User::ROLE_ADMIN) {
                return redirect()->intended(route('dashboard.admin'));
            } elseif ($user->role === User::ROLE_PIMPINAN) {
                return redirect()->intended(route('dashboard.pimpinan'));
            } elseif ($user->role === User::ROLE_USER) {
                return redirect()->intended(route('dashboard.karyawan'));
            } else {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors([
                    'email' => 'Role pengguna tidak dikenali. Silakan hubungi administrator.',
                ])->onlyInput('email');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau Password salah.',
        ])->onlyInput('email');
    }

    /**
     * Menampilkan halaman registrasi.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Memproses permintaan registrasi pengguna baru.
     */
    public function processRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // 2. Buat Pengguna Baru menggunakan Eloquent Model
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => User::ROLE_USER, // Tetapkan role default 'karyawan'
        ]);

        // 3. Login Pengguna Setelah Registrasi
        Auth::login($user);

        // 4. Regenerasi sesi dan token
        $request->session()->regenerate();
        $request->session()->regenerateToken();

        // 5. Arahkan ke dashboard karyawan setelah registrasi dan login
        return redirect()->intended(route('dashboard.karyawan'))->with('success', 'Registrasi berhasil! Selamat datang.');
    }

    /**
     * Memproses permintaan logout.
     */
    public function processlogout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Anda telah berhasil logout.');
    }
}
