<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password; // Wajib

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | Controller ini bertanggung jawab untuk menangani email reset password
    | dan mengirimkan tautan ke pengguna. Implementasi manual ini
    | menggantikan trait SendsPasswordResetEmails.
    |
    */

    public function showLinkRequestForm()
    {
        // View yang sudah kita buat sebelumnya: auth/forgot-password
        return view('auth.lupapassword');
    }

    /**
     * Kirim tautan reset password melalui email.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function sendResetLinkEmail(Request $request)
    {
        // 1. Validasi email yang dimasukkan.
        $request->validate(['email' => 'required|email'], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        // 2. Kirim tautan reset password.
        // Metode sendResetLink dipanggil pada broker password (default: 'users').
        $response = Password::broker()->sendResetLink(
            $request->only('email')
        );

        // 3. Tentukan respons berdasarkan hasil dari broker.
        // $response akan bernilai Password::RESET_LINK_SENT (sukses) atau Password::INVALID_USER (gagal)

        if ($response == Password::RESET_LINK_SENT) {
            // Sukses: Redirect ke halaman sebelumnya dengan pesan sukses.
            return back()->with('status', trans($response));
        }

        // Gagal: Redirect kembali dengan error.
        return back()->withErrors(
            ['email' => trans($response)]
        )->onlyInput('email');
    }
}
