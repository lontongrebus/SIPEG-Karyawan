<!DOCTYPE html>
<html>

<head>
    <title>Laporan Penggajian {{ $periode ?? '' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10pt;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            margin: auto;
            padding: 20px 0;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }

        .header h2 {
            margin: 0;
            font-size: 14pt;
        }

        .header p {
            margin: 5px 0 0 0;
            font-size: 10pt;
        }

        .details table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .details th,
        .details td {
            border: 1px solid #333;
            padding: 6px;
            text-align: left;
            vertical-align: top;
            font-size: 8.5pt;
        }

        .details th {
            background-color: #f2f2f2;
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .footer-total td {
            background-color: #e0e0e0;
            font-weight: bold;
        }

        .info-filter {
            margin-bottom: 15px;
            border: 1px solid #ccc;
            padding: 10px;
            font-size: 9pt;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h2>LAPORAN REKAPITULASI PENGGAJIAN</h2>
            <p>Per Tanggal: {{ \Carbon\Carbon::now()->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i:s') }}
                WIB</p>
        </div>

        <div class="info-filter">
            Filter Laporan:
            <br>
            Periode Gaji: **{{ $periode ?? 'Semua Periode' }}** |
            Karyawan:
            **{{ $dataGaji->count() == 1 && $dataGaji->first()->karyawan ? $dataGaji->first()->karyawan->nama : 'Semua Karyawan' }}**
        </div>

        <div class="details">
            <table>
                <thead>
                    <tr>
                        <th style="width: 5%">No</th>
                        <th style="width: 20%">Nama Karyawan</th>
                        <th style="width: 10%">Periode</th>
                        <th style="width: 15%">Gaji Pokok</th>
                        <th style="width: 20%">Tunjangan</th>
                        <th style="width: 15%">Jasa Medis</th>
                        <th style="width: 15%">Total Gaji</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $grandTotal = 0;
                    @endphp
                    @forelse ($dataGaji as $item)
                        @php
                            $tunjangan_val = $item->tunjangans->sum('besar_tunjangan');
                            $jasa_medis_val = $item->jasaMedis->total_jasa_medis ?? 0;
                            $total_gaji_item = $item->total_gaji ?? 0;
                            $grandTotal += $total_gaji_item;
                        @endphp
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $item->karyawan->nama ?? 'N/A' }}</td>
                            <td>{{ $item->periode_gaji }}</td>
                            <td class="text-right">{{ $formatRupiah($item->gaji_pokok) }}</td>
                            <td class="text-right">
                                {{ $formatRupiah($tunjangan_val) }}
                                <br>
                                <small style="font-size: 7.5pt; color: #555;">
                                    ({{ $item->tunjangans->pluck('nama_tunjangan')->implode(', ') ?: '-' }})
                                </small>
                            </td>
                            <td class="text-right">
                                {{ $formatRupiah($jasa_medis_val) }}
                                <br>
                                <small style="font-size: 7.5pt; color: #555;">
                                    ({{ $item->jasaMedis->nama_jasa_medis ?? '-' }})
                                </small>
                            </td>
                            <td class="text-right" style="font-weight: bold;">
                                {{ $formatRupiah($total_gaji_item) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data penggajian yang ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($dataGaji->isNotEmpty())
                    <tfoot class="footer-total">
                        <tr>
                            <td colspan="6" class="text-right">GRAND TOTAL KESELURUHAN:</td>
                            <td class="text-right">{{ $formatRupiah($grandTotal) }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
</body>

</html>
