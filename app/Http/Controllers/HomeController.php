<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Karyawan;
use App\Models\JenisKaryawan;
use App\Models\Tunjangan;
use App\Models\JasaMedis;
use App\Models\User; // Import Model User untuk konstanta Role
use App\Models\Presensi;
use App\Models\Gaji;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman dashboard default (fallback / index).
     * Bertanggung jawab untuk mengarahkan user setelah login.
     */
    // app/Http/Controllers/HomeController.php

    public function index()
    {
        $user = Auth::user();

        if ($user->role === User::ROLE_SUPER_ADMIN || $user->role === User::ROLE_ADMIN) {
            // Hanya Admin diarahkan ke dashboard.admin
            return redirect()->route('dashboard.admin');

        } elseif ($user->role === User::ROLE_PIMPINAN) {
            // Pimpinan diarahkan ke dashboard.pimpinan
            return redirect()->route('dashboard.pimpinan');

        } elseif ($user->role === User::ROLE_USER) {
            return redirect()->route('dashboard.karyawan');
        }

        // Fallback
        return view('welcome');
    }

    /**
     * Menampilkan halaman dashboard untuk ADMIN dan PIMPINAN.
     * Menggunakan logika ringkasan data umum.
     */
    public function admin()
    {
        // 1. Mengambil Jumlah Total Karyawan
        $totalKaryawan = Karyawan::count();

        // 2. Mengambil Jumlah Total Jenis Karyawan
        $totalJenisKaryawan = JenisKaryawan::count();

        // 3. Mengambil Jumlah Tunjangan yang Aktif 
        //    (Asumsi kolom 'is_active' ada di tabel tunjangan)
        $totalTunjanganAktif = Tunjangan::where('is_active', true)->count();

        // 4. Mengambil Jumlah Total Jenis Jasa Medis
        $totalJasaMedis = JasaMedis::count();

        // Mengirimkan data-data yang sudah diambil ke view utama Admin/Pimpinan
        return view('dashboard.dashboard', compact('totalKaryawan', 'totalJenisKaryawan', 'totalTunjanganAktif', 'totalJasaMedis'));
    }

    /**
     * Menampilkan halaman dashboard untuk KARYAWAN.
     * Mengambil data spesifik berdasarkan Karyawan ID.
     */
    public function karyawan()
    {
        $user = Auth::user();

        // Asumsi: relasi user->karyawan sudah dibuat dan kolom 'user_id' di tabel karyawans terisi
        $karyawan = $user->karyawan;
        $karyawanId = $karyawan->id ?? null;

        // Inisialisasi default metrik
        $statusPresensi = 'Belum Presensi Masuk';
        $totalCutiTersisa = 12;
        $gajiTerakhir = 0;
        $gajiTerakhirPeriode = 'N/A';
        $dataTunjangan = null;
        $dataJasaMedis = null;
        $jumlahCutiPending = 0;


        if ($karyawanId) {

            // --- DATA MASTER TAMBAHAN ---
            $jenisKaryawan = $karyawan->jenisKaryawan;
            if ($jenisKaryawan) {
                // Mengambil data Tunjangan dan Jasa Medis terkait dengan Jenis Karyawan
                $dataTunjangan = Tunjangan::find(id: $jenisKaryawan->tunjangan_id ?? null);
                $dataJasaMedis = JasaMedis::find($jenisKaryawan->jasaMedis_id ?? null);
            }

            // // --- STATUS PERMOHONAN CUTI ---
            // $jumlahCutiPending = Ketidakhadiran::where('user_id', $user->id)
            //     ->where('status', 'Pending')
            //     ->count();

            // --- LOGIKA METRIK ---

            // 1. STATUS PRESENSI HARI INI
            $presensiHariIni = Presensi::where('user_id', $user->id)
                ->whereDate('tanggal', Carbon::today())
                ->first();

            if ($presensiHariIni) {
                if ($presensiHariIni->jam_keluar) {
                    $statusPresensi = 'Selesai Hari Ini';
                } elseif ($presensiHariIni->jam_masuk) {
                    $statusPresensi = 'Hadir';
                }
            }

            // // 2. TOTAL CUTI TERSISA
            // $cutiDiambil = Ketidakhadiran::where('user_id', $user->id)
            //     ->where('jenis', 'Cuti Tahunan')
            //     ->where('status', 'Disetujui')
            //     ->sum('jumlah_hari');

            // $totalCutiTersisa = max(0, 12 - $cutiDiambil);

            // 3. GAJI TERAKHIR
            $gajiTerakhirData = Gaji::where('karyawan_id', $karyawanId)
                ->latest('tanggal_pembayaran')
                ->first();

            if ($gajiTerakhirData) {
                // Menggunakan floatval() untuk keamanan konversi
                $gajiTerakhir = floatval($gajiTerakhirData->total_gaji);
                $gajiTerakhirPeriode = $gajiTerakhirData->periode_gaji;
            }
        }

        // Mengirimkan semua data metrik ke view
        return view('dashboard_karyawan.dashboard', compact(
            'karyawan',
            'statusPresensi',
            'totalCutiTersisa',
            'gajiTerakhir',
            'gajiTerakhirPeriode',
            'dataTunjangan',
            'dataJasaMedis',
            'jumlahCutiPending'
        ));
    }

    /**
     * Method untuk menampilkan halaman profil (dipanggil dari rute /profil)
     */
    public function profil()
    {
        $user = Auth::user();
        return view('dashboard.profile.index', compact('user'));
    }
}
