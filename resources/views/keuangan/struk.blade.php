<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - Klinik Bonam Medika</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
            margin: 0;
            padding: 10px;
        }

        .struk {
            width: 72mm;
            margin: 0 auto;
        }

        .text-center {
            text-align: center;
        }

        .garis {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }

        .header h2 {
            font-size: 17px;
            margin: 0;
            font-weight: bold;
        }

        .judul {
            font-size: 14px;
            font-weight: bold;
            margin: 12px 0;
        }

        .layanan {
            line-height: 1.6;
        }

        .total-label {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .total-nominal {
            font-size: 20px;
            font-weight: bold;
        }

        .footer {
            line-height: 1.6;
        }

        .alamat {
            line-height: 1.5;
        }

        @media print {
            @page {
                size: 80mm auto;
                margin: 3mm;
            }

            body {
                padding: 0;
                margin: 0;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

    <div class="struk">

        {{-- Nama Klinik --}}
        <div class="header text-center">
            <h2>KLINIK BONAM MEDIKA</h2>
        </div>

        <div class="garis"></div>

        {{-- Judul Struk --}}
        <div class="text-center judul">
            BUKTI PEMBAYARAN
        </div>

        <div class="garis"></div>

        {{-- Layanan --}}
        <div class="layanan">
            <div>Layanan</div>
            <strong>{{ $data->jenis_kunjungan ?? 'Berobat Umum' }}</strong>
        </div>

        <div class="garis"></div>

        {{-- Total Pembayaran --}}
        <div class="text-center">
            <div class="total-label">TOTAL PEMBAYARAN</div>

            <div class="total-nominal">
                Rp {{ number_format($data->jumlah_dibayar, 0, ',', '.') }}
            </div>
        </div>

        <div class="garis"></div>

        {{-- Ucapan Terima Kasih --}}
        <div class="footer text-center">
            <strong>Terima Kasih</strong><br>
            Atas Kunjungan Anda

            <br><br>

            <i>
                "Kesehatan Anda,<br>
                Prioritas Kami."
            </i>

            <br><br>

            Semoga Lekas Sembuh

            <br><br>

            Instagram : @BONAMMEDIKA<br>
            WhatsApp : 0895 2922 5253
        </div>

        <br>

        {{-- Alamat Klinik (Bagian Paling Bawah) --}}
        <div class="alamat text-center">
            Jl. Bitungsari Hegarmanah<br>
            RT 01/RW 05, Kec. Ciawi<br>
            Kab. Bogor
        </div>

        <div class="garis"></div>

        {{-- Tombol Cetak --}}
        <div class="text-center no-print">
            <button onclick="window.print()">Cetak Struk</button>
        </div>

    </div>

    <script>
        window.addEventListener('load', function() {
            window.print();
        });
    </script>

</body>

</html>