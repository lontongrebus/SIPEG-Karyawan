<!DOCTYPE html>
<html>

<head>
    <title>Slip Gaji - {{ $gaji->periode_gaji }}</title>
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
            border: 2px solid #333;
            padding: 20px;
            box-sizing: border-box;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 1px solid #333;
            padding-bottom: 10px;
        }

        .header h2 {
            margin: 0;
            font-size: 16pt;
        }

        .header p {
            margin: 5px 0 0 0;
            font-size: 10pt;
        }

        .info table {
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
        }

        .info table td {
            padding: 2px 0;
        }

        .details table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .details th,
        .details td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .details th {
            background-color: #f2f2f2;
            font-size: 9pt;
        }

        .details .total {
            background-color: #e0e0e0;
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }

        .signature {
            width: 45%;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h2>SLIP GAJI KARYAWAN</h2>
            <p>Periode: **{{ $gaji->periode_gaji }}**</p>
            <p>Tanggal Pembayaran: **{{ \Carbon\Carbon::parse($gaji->tanggal_pembayaran)->format('d F Y') }}**</p>
        </div>

        <div class="info">
            <table>
                <tr>
                    <td style="width: 20%;">Nama Karyawan</td>
                    <td style="width: 3%;">:</td>
                    <td style="width: 77%;">{{ $gaji->karyawan->nama ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td>NIP</td>
                    <td>:</td>
                    <td>{{ $gaji->karyawan->nip ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Jabatan</td>
                    <td>:</td>
                    <td>{{ $gaji->karyawan->jenisKaryawan->nama_jenis ?? '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="details">
            <table>
                <thead>
                    <tr>
                        <th style="width: 60%;">KOMPONEN PENDAPATAN</th>
                        <th style="width: 40%; text-align: right;">NOMINAL</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- 1. Gaji Pokok --}}
                    <tr>
                        <td>Gaji Pokok</td>
                        <td style="text-align: right;">{{ $formatRupiah($gaji->gaji_pokok) }}</td>
                    </tr>

                    {{-- 2. Tunjangan (Loop Many-to-Many) --}}
                    @php $totalTunjangan = 0; @endphp
                    @forelse ($gaji->tunjangans as $tunjangan)
                        <tr>
                            <td>Tunjangan {{ $tunjangan->nama_tunjangan }}</td>
                            <td style="text-align: right;">{{ $formatRupiah($tunjangan->besar_tunjangan) }}</td>
                        </tr>
                        @php $totalTunjangan += $tunjangan->besar_tunjangan; @endphp
                    @empty
                        <tr>
                            <td>Total Tunjangan (Nihil)</td>
                            <td style="text-align: right;">{{ $formatRupiah(0) }}</td>
                        </tr>
                    @endforelse

                    {{-- 3. Jasa Medis (Bonus) --}}
                    <tr>
                        <td>{{ $gaji->jasaMedis->nama_jasa_medis ?? 'Jasa Medis (Nihil)' }}</td>
                        <td style="text-align: right;">
                            {{ $formatRupiah($gaji->jasaMedis->total_jasa_medis ?? 0) }}
                        </td>
                    </tr>

                    {{-- TOTAL PENDAPATAN --}}
                    <tr class="total">
                        <td>GRAND TOTAL PENDAPATAN</td>
                        <td style="text-align: right;">{{ $formatRupiah($gaji->total_gaji) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Penanda tangan --}}
        <div class="footer">
            <div class="signature" style="text-align: left;">
                <p>Karyawan,</p>
                <br><br><br>
                <p>( {{ $gaji->karyawan->nama ?? 'N/A' }} )</p>
            </div>
            <div class="signature" style="text-align: right;">
                <p>Menyetujui,</p>
                <br><br><br>
                <p>( HRD / Pimpinan )</p>
            </div>
        </div>

        <p style="font-size: 8pt; margin-top: 50px; text-align: center; color: #777;">
            Slip gaji ini dicetak melalui sistem pada
            {{ \Carbon\Carbon::now()->setTimezone('Asia/Jakarta')->format('d F Y H:i:s') }} WIB
        </p>
    </div>
</body>

</html>
