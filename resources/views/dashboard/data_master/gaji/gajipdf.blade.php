<!DOCTYPE html>
<html>

<head>
    <title>Laporan Penggajian Karyawan</title>
    {{-- Styling inline diperlukan agar DomPDF dapat merender dengan benar --}}
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 10pt;
            margin: 20px;
        }

        h3 {
            text-align: center;
            margin-bottom: 5px;
            font-size: 14pt;
        }

        h4 {
            text-align: center;
            margin-top: 0;
            margin-bottom: 25px;
            font-size: 12pt;
            font-weight: normal;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #e9ecef;
            text-align: center;
            font-weight: bold;
        }

        .total {
            font-weight: bold;
            background-color: #d1e7dd;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>

<body>

    <h3>REKAPITULASI PENGGAJIAN KARYAWAN</h3>
    <h4>KLINIK UTAMA DR. MISBAH YOSSUDARSO <br> PER TANGGAL
        {{ \Carbon\Carbon::now('Asia/Jakarta')->format('d F Y H:i:s') }} WIB</h4>
    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 20%">Nama Karyawan</th>
                <th style="width: 15%">Periode Gaji</th>
                <th style="width: 15%">Gaji Pokok (Rp)</th>
                <th style="width: 15%">Tunjangan (Rp)</th>
                <th style="width: 15%">Jasa Medis (Rp)</th>
                <th style="width: 15%">TOTAL BERSIH (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @forelse ($gaji as $item)
                @php
                    $gajiPokok = $item->gaji_pokok ?? 0;
                    $tunjangan = $item->tunjangans->sum('besar_tunjangan') ?? 0;
                    $jasaMedis = $item->jasaMedis->total_jasa_medis ?? 0;
                    $totalGaji = $gajiPokok + $tunjangan + $jasaMedis;
                    $grandTotal += $totalGaji;
                @endphp
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $item->karyawan->nama ?? 'N/A' }}</td>
                    <td class="text-center">{{ $item->periode_gaji ?? '-' }}</td>
                    <td class="text-right">{{ number_format($gajiPokok, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($tunjangan, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($jasaMedis, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($totalGaji, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data penggajian yang tersedia.</td>
                </tr>
            @endforelse
            <tr class="total">
                <td colspan="6" class="text-right">TOTAL KESELURUHAN PENGGAJIAN</td>
                <td class="text-right">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

</body>

</html>
