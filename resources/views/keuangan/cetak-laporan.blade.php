<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan - Klinik Bonam Medika</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: #222;
            font-size: 12px;
            margin: 30px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0 0 5px;
            font-size: 21px;
        }

        .header p {
            margin: 3px 0;
        }

        .judul {
            text-align: center;
            margin-bottom: 20px;
        }

        .judul h3 {
            margin-bottom: 5px;
        }

        .periode {
            margin-bottom: 20px;
        }

        .statistik {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .statistik {
            display: flex;
            gap: 12px;
            margin-bottom: 25px;
        }

        .statistik-item {
            flex: 1;
            border: 1.5px solid #555;
            padding: 14px 10px;
            text-align: center;
        }

        .statistik-item small {
            display: block;
            margin-bottom: 8px;
            color: #444;
            font-size: 11px;
        }

        .statistik-item strong {
            font-size: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
            border: 1.5px solid #444;
        }

        th,
        td {
            border: 1px solid #555;
            padding: 9px 8px;
            text-align: left;
        }

        th {
            background: #e2e2e2;
            text-align: center;
            font-weight: bold;
            border: 1.2px solid #444;
        }

        tbody tr:nth-child(even) {
            background: #f7f7f7;
        }

        tfoot td {
            background: #e8e8e8;
            border-top: 1.5px solid #444;
            font-weight: bold;
        }

        .footer {
            margin-top: 45px;
            display: flex;
            justify-content: flex-end;
            text-align: center;
        }

        .ttd {
            width: 240px;
        }

        @media print {
            body {
                margin: 0;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .no-print {
                display: none !important;
            }

            @page {
                size: A4 landscape;
                margin: 12mm;
            }

            thead {
                display: table-header-group;
            }

            tfoot {
                display: table-row-group;
            }

            tr {
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>KLINIK BONAM MEDIKA</h2>
        <p>Laporan Administrasi dan Keuangan Klinik</p>
    </div>

    <div class="judul">
        <h3>LAPORAN KEUANGAN</h3>
        <p>Riwayat Transaksi Pembayaran Pasien</p>
    </div>

    <div style="display: flex; justify-content: space-between; margin-bottom: 12px;">
        <div>
            <strong>Nomor Laporan:</strong> LK/{{ now()->format('Ymd') }}
        </div>

        <div>
            <strong>Tanggal Cetak:</strong> {{ now()->format('d-m-Y H:i') }}
        </div>
    </div>

    <div class="periode">
        <strong>Periode Laporan:</strong>

        {{ !empty($validated['tanggal_mulai'])
        ? \Carbon\Carbon::parse($validated['tanggal_mulai'])->format('d-m-Y')
        : 'Awal data' }}

        s.d.

        {{ !empty($validated['tanggal_akhir'])
        ? \Carbon\Carbon::parse($validated['tanggal_akhir'])->format('d-m-Y')
        : 'Tanggal terakhir' }}
    </div>

    {{-- Statistik --}}
    <div class="statistik">
        <div class="statistik-item">
            <small>Total Pendapatan</small>
            <strong>
                Rp {{ number_format($statistik['total_pendapatan'], 0, ',', '.') }}
            </strong>
        </div>

        <div class="statistik-item">
            <small>Total Transaksi</small>
            <strong>{{ $statistik['total_transaksi'] }}</strong>
        </div>

        <div class="statistik-item">
            <small>Transaksi Lunas</small>
            <strong>{{ $statistik['transaksi_lunas'] }}</strong>
        </div>

        <div class="statistik-item">
            <small>Belum Lunas</small>
            <strong>{{ $statistik['transaksi_belum_lunas'] }}</strong>
        </div>
    </div>

    {{-- Tabel Transaksi --}}
    <table>
        <thead>
            <tr>
                <th width="35">No.</th>
                <th>Tanggal</th>
                <th>No. RM</th>
                <th>No. Antrean</th>
                <th>Nama Pasien</th>
                <th>Total Tagihan</th>
                <th>Metode Pembayaran</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($laporan as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>

                <td>
                    {{ $item->tanggal
                            ? \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y H:i')
                            : '-' }}
                </td>

                <td>{{ $item->no_rm }}</td>

                <td>{{ $item->no_antrean }}</td>

                <td>{{ $item->nama_lengkap }}</td>

                <td class="text-end">
                    Rp {{ number_format($item->total_biaya ?? 0, 0, ',', '.') }}
                </td>

                <td class="text-center">
                    {{ $item->metode_pembayaran ?? '-' }}
                </td>

                <td class="text-center">
                    {{ $item->status_pembayaran ?? 'Belum Lunas' }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center !important; padding: 20px;">
                    Tidak ada data transaksi pada periode ini.
                </td>
            </tr>
            @endforelse

        </tbody>

        @if ($laporan->isNotEmpty())
        <tfoot>
            <tr>
                <td colspan="5" class="text-end total">
                    Total Pendapatan
                </td>
                <td colspan="3" class="text-end total">
                    Rp {{ number_format($statistik['total_pendapatan'], 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="footer">
        <div class="ttd">
            <p>Dicetak pada, {{ now()->format('d-m-Y') }}</p>
            <p>Mengetahui,</p>
            <p><strong>Penanggung Jawab Klinik</strong></p>

            <br><br><br>

            <p><strong>________________________</strong></p>
            <p>Nama dan tanda tangan</p>
        </div>
    </div>

    <div class="no-print text-center">
        <button onclick="window.print()">Cetak Laporan</button>
    </div>

    <script>
        window.addEventListener('load', function() {
            window.print();
        });
    </script>

</body>

</html>