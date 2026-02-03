<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all(); // Ambil semua jabatan untuk mengisi dropdown di formulir
        return view('dashboard.data_master.user.user', compact('users'));
    }

    public function store(Request $request)
    {
        $allowedRoles = ['admin', 'pimpinan', 'karyawan'];

        // Jika yang sedang login adalah Super Admin, izinkan semua role, termasuk super_admin
        if (Auth::user()->isSuperAdmin()) {
            $allowedRoles[] = 'super_admin';
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            // Gunakan $allowedRoles yang sudah disaring
            'role' => ['required', Rule::in($allowedRoles)],
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $allowedRoles = ['admin', 'pimpinan', 'karyawan'];
        if (Auth::user()->isSuperAdmin()) {
            $allowedRoles[] = 'super_admin';
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            // Gunakan $allowedRoles yang sudah disaring
            'role' => ['required', Rule::in($allowedRoles)],
            'password' => 'nullable|min:6',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('user.index')->with('success', 'User berhasil diperbarui');
    }


    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('user.index')->with('success', 'User berhasil dihapus');
    }

}
