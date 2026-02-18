<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Stock Barang</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #333;
            padding-bottom: 15px;
        }

        .header h2 {
            font-size: 20px;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .header p {
            font-size: 12px;
            color: #666;
        }

        .info {
            margin-bottom: 20px;
            font-size: 11px;
        }

        .info table {
            border: none;
        }

        .info td {
            padding: 3px 10px;
            border: none;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table thead {
            background-color: #4472C4;
            color: white;
        }

        table th {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
            font-weight: bold;
            font-size: 11px;
        }

        table td {
            border: 1px solid #000;
            padding: 6px;
            font-size: 11px;
        }

        table td:nth-child(1),
        table td:nth-child(5),
        table td:nth-child(6),
        table td:nth-child(7),
        table td:nth-child(8) {
            text-align: center;
        }

        .total-row {
            background-color: #D9D9D9;
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }

        .no-print {
            margin: 20px 0;
            text-align: center;
        }

        .btn-print {
            background-color: #007bff;
            color: white;
            padding: 10px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-print:hover {
            background-color: #0056b3;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                padding: 0;
            }

            table {
                page-break-inside: auto;
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

            thead {
                display: table-header-group;
            }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="btn-print" onclick="window.print()">
            <i class="fas fa-print"></i> Print / Save as PDF
        </button>
    </div>

    <div class="header">
        <h2>Laporan Stock Barang</h2>
        <p>Inventory Barang - {{ date('Y') }}</p>
    </div>

    <div class="info">
        <table>
            <tr>
                <td style="width: 150px;"><strong>Tanggal Cetak:</strong></td>
                <td>{{ now()->format('d F Y, H:i:s') }}</td>
            </tr>
            @if(request('bulan_dari') && request('tahun_dari'))
            <tr>
                <td><strong>Periode:</strong></td>
                <td>
                    {{ \DateTime::createFromFormat('m', request('bulan_dari'))->format('F') }} {{ request('tahun_dari') }}
                    s/d
                    {{ \DateTime::createFromFormat('m', request('bulan_sampai'))->format('F') }} {{ request('tahun_sampai') }}
                </td>
            </tr>
            @else
            <tr>
                <td><strong>Periode:</strong></td>
                <td>Semua Data</td>
            </tr>
            @endif
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 8%">Kode</th>
                <th style="width: 18%">Nama Barang</th>
                <th style="width: 15%">Deskripsi</th>
                <th style="width: 8%">Stock<br>Awal</th>
                <th style="width: 8%">Barang<br>Masuk</th>
                <th style="width: 8%">Barang<br>Keluar</th>
                <th style="width: 8%">Stock<br>Akhir</th>
                <th style="width: 12%">Pengambil<br>Terakhir</th>
                <th style="width: 10%">Tanggal<br>Terakhir</th>
            </tr>
        </thead>
        <tbody>
            @php
                $no = 1;
                $totalMasuk = 0;
                $totalKeluar = 0;
                $totalStockAkhir = 0;
            @endphp
            @forelse($stocks as $stock)
                @php
                    $barangMasuk = $stock->masuk->sum('qty');
                    $barangKeluar = $stock->keluar->sum('qty');
                    $stockAwal = $stock->stock - $barangMasuk + $barangKeluar;
                    $lastKeluar = $stock->keluar->sortByDesc('tanggal')->first();

                    $totalMasuk += $barangMasuk;
                    $totalKeluar += $barangKeluar;
                    $totalStockAkhir += $stock->stock;
                @endphp
                <tr>
                    <td>{{ $no }}</td>
                    <td>{{ $stock->kode ?? '-' }}</td>
                    <td>{{ $stock->namabarang }}</td>
                    <td>{{ $stock->deskripsi ?? '-' }}</td>
                    <td>{{ $stockAwal }}</td>
                    <td>{{ $barangMasuk }}</td>
                    <td>{{ $barangKeluar }}</td>
                    <td><strong>{{ $stock->stock }}</strong></td>
                    <td>{{ $lastKeluar->penerima ?? '-' }}</td>
                    <td>{{ $lastKeluar ? $lastKeluar->tanggal->format('d-m-Y') : '-' }}</td>
                </tr>
                @php $no++; @endphp
            @empty
                <tr>
                    <td colspan="10" style="text-align: center; color: #999;">Tidak ada data</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="4" style="text-align: right;">TOTAL:</td>
                <td>-</td>
                <td><strong>{{ $totalMasuk }}</strong></td>
                <td><strong>{{ $totalKeluar }}</strong></td>
                <td><strong>{{ $totalStockAkhir }}</strong></td>
                <td colspan="2">-</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>© Inventory Barang {{ date('Y') }} | Dicetak pada {{ now()->format('d-m-Y H:i:s') }}</p>
    </div>

    <script>
        // Auto print ketika halaman dibuka (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
