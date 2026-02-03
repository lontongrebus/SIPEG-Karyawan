<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\JenisKaryawanController;
use App\Http\Controllers\GajiController;
use App\Http\Controllers\TunjanganController;
use App\Http\Controllers\BonusController;
use App\Http\Controllers\JasaMedisController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\JadwalPenggajianController;
use App\Http\Controllers\KalenderController;
// Tambahkan Controllers Presensi
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\RekapPresensiController;
// Tambahkan Controllers Auth untuk Password Reset
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ResetPasswordController;
use Illuminate\Support\Facades\Auth;


/*
|--------------------------------------------------------------------------
| Rute Autentikasi (Tanpa Login)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard.index');
    }
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('processlogin');

Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/processregister', [AuthController::class, 'processRegister'])->name('processregister');

Route::post('/logout', [AuthController::class, 'processlogout'])->name('logout');

// Rute Password Reset (Lupa Kata Sandi) - Diakses oleh Guest
Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');


/*
|--------------------------------------------------------------------------
| Rute Dashboard Berdasarkan Role
|--------------------------------------------------------------------------
*/

// Rute Umum Terautentikasi (Profil)
Route::middleware(['auth'])->group(function () {
    // PROFIL (Akses oleh SEMUA role)
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile/update', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Default Dashboard (fallback) - Akan di-redirect dari AuthController
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard.index');
});


// ✅ ADMIN (Hak Akses Penuh / CRUD)
Route::middleware(['auth', 'role:super_admin,admin'])->group(function () {
    Route::get('/dashboard/admin', [HomeController::class, 'admin'])->name('dashboard.admin');

    // DATA MASTER FUNDAMENTAL (Admin: CRUD Penuh)
    Route::resource('jeniskaryawan', JenisKaryawanController::class);
    Route::resource('user', UserController::class);
    Route::resource('bonus', BonusController::class);
    Route::resource('tunjangan', TunjanganController::class);
    Route::resource('jasa_medis', JasaMedisController::class);

    // DATA MASTER OPERASIONAL (Admin: CRUD Penuh)
    Route::resource('karyawan', KaryawanController::class);
    Route::get('gaji/cetak-pdf', [GajiController::class, 'cetakPdf'])->name('gaji.cetak_pdf');
    Route::resource('gaji', GajiController::class);
    Route::resource('pinjaman-admin', PinjamanController::class)->names('pinjaman');

    // JADWAL & KALENDER
    Route::get('jadwalpenggajian', [JadwalPenggajianController::class, 'index'])->name('jadwal.index');
    Route::put('jadwalpenggajian', [JadwalPenggajianController::class, 'update'])->name('jadwal.update');
    Route::resource('kalender-admin', KalenderController::class)->names('kalender');

    // PRESENSI & CUTI (Persetujuan)
    Route::resource('presensi-admin', PresensiController::class)->names('presensi');

    // LAPORAN
    Route::get('laporan/karyawan', [LaporanController::class, 'laporanKaryawan'])->name('laporan.karyawan');
    Route::get('laporan/gaji', [LaporanController::class, 'laporanGaji'])->name('laporan.gaji');
    Route::get('laporan/karyawan/pdf', [LaporanController::class, 'cetakLaporanKaryawanPdf'])->name('laporan.karyawan.pdf');
    Route::get('laporan/gaji/pdf', [LaporanController::class, 'cetakLaporanGajiPdf'])->name('laporan.gaji.hasil');

});


Route::middleware(['auth', 'role:pimpinan'])->group(function () {
    Route::get('/dashboard/pimpinan', [HomeController::class, 'admin'])->name('dashboard.pimpinan');
    // 1. Mengedit Profile (Sudah ada di rute umum, tapi pastikan aksesnya)
    //    Tidak perlu ditambahkan di sini karena sudah tercakup di middleware 'auth' umum.

    // 2. Melihat Kalender
    Route::get('kalender-view', [KalenderController::class, 'index'])->name('pimpinan.kalender.index');    // Catatan: Jika Kalender hanya menampilkan events tanpa CRUD, 'index' sudah cukup.

    Route::get('laporan/pimpinan/karyawan', [LaporanController::class, 'laporanKaryawan'])->name('pimpinan.laporan.karyawan');
    Route::get('laporan/pimpinan/gaji', [LaporanController::class, 'laporanGaji'])->name('pimpinan.laporan.gaji');

    // Rute PDF Pimpinan
    Route::get('laporan/pimpinan/karyawan/pdf', [LaporanController::class, 'cetakLaporanKaryawanPdf'])->name('pimpinan.laporan.karyawan.pdf');
    Route::get('laporan/pimpinan/gaji/pdf', [LaporanController::class, 'cetakLaporanGajiPdf'])->name('pimpinan.laporan.gaji.hasil');

    // 5. Melihat Data Pinjaman (Read-Only)
    // Asumsi: Kita akan buatkan method khusus di PinjamanController untuk Read-Only
    Route::get('pinjaman-view', [PinjamanController::class, 'index'])->name('pimpinan.pinjaman.index');

    // 6. Melihat Data Gaji (Penggajian)
    // Asumsi: Kita akan buatkan method khusus di GajiController untuk Read-Only
    Route::get('penggajian', [GajiController::class, 'indexPimpinan'])->name('pimpinan.penggajian.index');

    // 7. Melihat Data Karyawan (Sebagai Laporan/Daftar Karyawan)
    // Asumsi: Kita akan buatkan method khusus di KaryawanController untuk Read-Only
    Route::get('data/karyawan', [KaryawanController::class, 'indexPimpinan'])->name('pimpinan.data.karyawan');

    // 8. Melihat Presensi
    Route::get('presensi', [PresensiController::class, 'indexPimpinan'])->name('pimpinan.presensi.index');
});


// ✅ Hanya Karyawan
Route::middleware(['auth', 'role:karyawan'])->group(function () {
    Route::get('/dashboard/karyawan', [HomeController::class, 'karyawan'])->name('dashboard.karyawan');

    // PRESENSI HARIAN
    Route::controller(PresensiController::class)->prefix('presensi')->name('presensi.')->group(function () {
        Route::get('/masuk', 'createMasuk')->name('masuk');
        Route::post('/store-masuk', 'storeMasuk')->name('store.masuk');
        Route::get('/keluar', 'createKeluar')->name('keluar');
        Route::post('/store-keluar', 'storeKeluar')->name('store.keluar');
    });

    // DATA PRIBADI KARYAWAN
    Route::get('/gaji-saya/{gaji_id}/slip-pdf', [GajiController::class, 'cetakSlipGajiKaryawan'])
        ->name('gaji.cetak.slip');
    Route::get('/gaji-saya', [GajiController::class, 'indexKaryawan'])->name('gaji.saya');
    Route::get('/rekap-presensi-saya', [RekapPresensiController::class, 'indexKaryawan'])->name('rekap.saya');
});
