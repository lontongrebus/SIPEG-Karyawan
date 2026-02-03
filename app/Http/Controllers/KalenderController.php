<?php

namespace App\Http\Controllers;

use App\Models\Kalender;
use Illuminate\Http\Request;

class KalenderController extends Controller
{
    /**
     * Menampilkan Kalender dan daftar event.
     */
    public function index()
    {
        // Mengambil semua event yang akan ditampilkan di kalender
        $events = Kalender::orderBy('tanggal')->get();
        $tipeOptions = ['LIBUR_NASIONAL', 'CUTI_BERSAMA', 'EVENT_PENTING'];

        // Format data untuk FullCalendar (jika menggunakan JS library)
        $eventsJson = $events->map(function ($event) {
            $color = match ($event->tipe) {
                'LIBUR_NASIONAL' => '#dc3545', // Merah
                'CUTI_BERSAMA' => '#ffc107', // Kuning
                'EVENT_PENTING' => '#17a2b8', // Biru Muda
                default => '#6c757d',
            };
            return [
                'id' => $event->id,
                'title' => $event->nama_event,
                'start' => $event->tanggal->format('Y-m-d'),
                'color' => $color,
            ];
        })->toJson();

        return view('dashboard.kalender.kalender', compact('events', 'eventsJson', 'tipeOptions'));
    }

    /**
     * Menyimpan event baru.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([ // Simpan hasil validasi
            'tanggal' => 'required|date|unique:kalender,tanggal',
            'nama_event' => 'required|string|max:255',
            'tipe' => 'required|in:LIBUR_NASIONAL,CUTI_BERSAMA,EVENT_PENTING',
            'keterangan' => 'nullable|string',
        ], [
            'tanggal.unique' => 'Sudah ada event pada tanggal tersebut.',
            // ... (Pesan validasi lainnya, jika perlu)
        ]);

        // Gunakan $validatedData untuk memastikan hanya data yang valid yang di-create
        Kalender::create($validatedData);

        return redirect()->route('kalender.index')->with('success', 'Event kalender berhasil ditambahkan.');
    }

    /**
     * Menghapus event.
     */
    public function destroy(Kalender $kalender)
    {
        $kalender->delete();
        return back()->with('success', 'Event berhasil dihapus.');
    }
}
