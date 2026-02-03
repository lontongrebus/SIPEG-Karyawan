@extends('layouts.main')

@section('judul', 'Kalender Event & Hari Libur')

@section('content')
    <!-- Gaya CSS FullCalendar -->
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.css' rel='stylesheet' />

    <div class="app-content">
        <div class="container-fluid">
            <div class="row">

                {{-- Kolom Kiri: Tampilan Kalender --}}
                {{-- Lebar disesuaikan: 8 jika ada form, 12 jika form disembunyikan --}}
                <div class="col-lg-{{ Auth::user()->isAdmin() ? 8 : 12 }} mb-4">
                    <div class="card shadow border-0 h-100" style="border-radius: 15px;">
                        <div class="card-header bg-primary text-white" style="border-radius: 15px 15px 0 0;">
                            <h5 class="mb-0"><i class="fas fa-calendar me-2"></i> Tampilan Kalender</h5>
                        </div>
                        <div class="card-body">
                            <!-- Kontainer untuk FullCalendar -->
                            <div id='full_calendar_app'></div>
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan: Tambah Event Baru (HANYA UNTUK ADMIN) --}}
                @if (Auth::user()->isAdmin())
                    <div class="col-lg-4 mb-4">
                        <div class="card shadow border-0" style="border-radius: 15px;">
                            <div class="card-header bg-success text-white" style="border-radius: 15px 15px 0 0;">
                                <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i> Tambah Event Baru</h5>
                            </div>
                            <div class="card-body">
                                <form id="eventForm" action="{{ route('kalender.store') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="tanggal" class="form-label">Tanggal</label>
                                        <input type="date" name="tanggal" id="tanggal" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="nama_event_input" class="form-label">Nama Event</label>
                                        <input type="text" name="nama_event" id="nama_event_input" class="form-control"
                                            placeholder="Libur Idul Fitri" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="tipe" class="form-label">Tipe Event</label>
                                        <select name="tipe" id="tipe" class="form-select" required>
                                            <option value="LIBUR_NASIONAL">LIBUR NASIONAL</option>
                                            <option value="CUTI_BERSAMA">CUTI BERSAMA</option>
                                            <option value="EVENT_PENTING">EVENT PENTING</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="keterangan_input" class="form-label">Keterangan</label>
                                        <textarea name="keterangan" id="keterangan_input" class="form-control" rows="2"></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fas fa-save me-2"></i> Simpan Event
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
                {{-- Akhir Blok Form Tambah Event (Khusus Admin) --}}

                {{-- Daftar Event Tersimpan (Tabel) --}}
                <div class="col-lg-12">
                    <div class="card shadow border-0 mt-4" style="border-radius: 15px;">
                        <div class="card-header bg-info text-white" style="border-radius: 15px 15px 0 0;">
                            <h5 class="mb-0"><i class="fas fa-list-alt me-2"></i> Daftar Event Tersimpan</h5>
                        </div>
                        <div class="card-body">

                            {{-- Bagian untuk menampilkan notifikasi sukses --}}
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif

                            {{-- Tabel Daftar Event --}}
                            @if ($events->isEmpty())
                                <div class="alert alert-warning text-center">
                                    Belum ada event yang tersimpan.
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th scope="col" style="width: 5%;">No.</th>
                                                <th scope="col" style="width: 15%;">Tanggal</th>
                                                <th scope="col" style="width: 25%;">Nama Event</th>
                                                <th scope="col" style="width: 15%;">Tipe</th>
                                                <th scope="col" style="width: 30%;">Keterangan</th>
                                                {{-- Hanya tampilkan kolom Aksi jika Admin --}}
                                                @if (Auth::user()->isAdmin())
                                                    <th scope="col" style="width: 10%;">Aksi</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($events as $index => $event)
                                                <tr>
                                                    <th scope="row">{{ $index + 1 }}</th>
                                                    <td>{{ $event->tanggal->translatedFormat('d F Y') }}</td>
                                                    <td>{{ $event->nama_event }}</td>
                                                    <td>
                                                        @php
                                                            // Menampilkan Tipe dengan format yang lebih mudah dibaca
                                                            $tipeText = str_replace('_', ' ', $event->tipe);
                                                            $badgeColor = match ($event->tipe) {
                                                                'LIBUR_NASIONAL' => 'badge bg-danger',
                                                                'CUTI_BERSAMA' => 'badge bg-warning text-dark',
                                                                'EVENT_PENTING' => 'badge bg-info',
                                                                default => 'badge bg-secondary',
                                                            };
                                                        @endphp
                                                        <span class="{{ $badgeColor }}">{{ $tipeText }}</span>
                                                    </td>
                                                    <td>{{ $event->keterangan ?? '-' }}</td>

                                                    {{-- Tombol Hapus (HANYA UNTUK ADMIN) --}}
                                                    @if (Auth::user()->isAdmin())
                                                        <td>
                                                            <form action="{{ route('kalender.destroy', $event) }}"
                                                                method="POST"
                                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus event {{ $event->nama_event }}?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger"
                                                                    title="Hapus Event">
                                                                    <i class="fas fa-trash-alt"></i>
                                                                </button>
                                                            </form>
                                                        </td>
                                                    @endif
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

<!-- Script FullCalendar -->
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/locales/id.js'></script> <!-- Locale Indonesia -->

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Ambil data event dari Controller (sudah di-encode JSON)
        const eventsData = {!! $eventsJson ?? '[]' !!};

        // Transformasi data agar sesuai format FullCalendar
        const transformedEvents = eventsData.map(event => ({
            id: event.id,
            title: event.title,
            start: event.tanggal, // Format YYYY-MM-DD
            allDay: true,
            // Tambahkan warna berdasarkan tipe event
            backgroundColor: event.tipe === 'LIBUR_NASIONAL' ? '#dc3545' : event.tipe ===
                'CUTI_BERSAMA' ? '#ffc107' : '#0d6efd', // Menggunakan event.tipe
            borderColor: event.tipe === 'LIBUR_NASIONAL' ? '#dc3545' : event.tipe ===
                'CUTI_BERSAMA' ? '#ffc107' : '#0d6efd',
        }));

        var calendarEl = document.getElementById('full_calendar_app');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            // 2. Konfigurasi Kalender
            initialView: 'dayGridMonth',
            locale: 'id', // Menggunakan bahasa Indonesia
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            editable: false, // Tidak bisa digeser dari tampilan ini
            selectable: true,
            events: transformedEvents, // Memuat data event

            // 3. Menangani klik tanggal (hanya untuk Admin)
            @if (Auth::user()->isAdmin())
                dateClick: function(info) {
                    // Isi field tanggal dengan tanggal yang dipilih
                    document.getElementById('tanggal').value = info.dateStr;
                },
            @endif

            // 4. Menangani klik event (opsional)
            eventClick: function(info) {
                alert(
                    `Event: ${info.event.title}\nTanggal: ${info.event.startStr}\nTipe: ${info.event.extendedProps.tipe}` // Menggunakan .tipe
                );
            }
        });

        // 5. Render Kalender
        calendar.render();
    });
</script>
