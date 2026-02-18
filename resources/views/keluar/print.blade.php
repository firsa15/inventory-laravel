<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Permintaan Barang - {{ $keluar->penerima }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            font-size: 12px;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h2 {
            font-size: 16px;
            margin: 3px 0;
        }

        .header h3 {
            font-size: 14px;
            margin: 3px 0;
        }

        .header p {
            font-size: 10px;
            margin: 2px 0;
        }

        .title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            margin: 20px 0;
        }

        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }

        .info-table td {
            padding: 5px;
            vertical-align: top;
        }

        .info-table td:first-child {
            width: 150px;
        }

        .info-table td:nth-child(2) {
            width: 20px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .items-table th {
            background-color: #e0e0e0;
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
            font-weight: bold;
        }

        .items-table td {
            border: 1px solid #000;
            padding: 8px;
        }

        .items-table td:first-child {
            text-align: center;
            width: 50px;
        }

        .items-table td:nth-child(2) {
            width: 100px;
        }

        .items-table td:last-child {
            text-align: center;
            width: 80px;
        }

        .signature {
            margin-top: 50px;
            width: 100%;
        }

        .signature table {
            width: 100%;
        }

        .signature td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            padding: 10px;
        }

        .signature-box {
            height: 80px;
            margin: 10px 0;
        }

        @media print {
            body {
                padding: 20px;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h2><strong>KEMENTERIAN AGAMA</strong></h2>
        <h2><strong>UNIVERSITAS ISLAM NEGERI MAULANA MALIK IBRAHIM MALANG</strong></h2>
        <h3><strong>KAMPUS 2 UIN MALANG</strong></h3>
        <p>Jalan Gajayana No. 50 Malang 65144 Telp. (0341) 572533</p>
        <p>Website: www.uin-malang.ac.id E-mail: info@uin-malang.ac.id</p>
    </div>

    <!-- Title -->
    <div class="title">FORM PERMINTAAN BARANG PERSEDIAAN</div>

    <!-- Info Pemohon -->
    <table class="info-table">
        <tr>
            <td colspan="3">Yang bertandatangan dibawah ini:</td>
        </tr>
        <tr>
            <td>Nama</td>
            <td>:</td>
            <td><strong>{{ $keluar->penerima }}</strong></td>
        </tr>
        <tr>
            <td>Unit/Divisi</td>
            <td>:</td>
            <td>....................................................................</td>
        </tr>
        <tr>
            <td>NIP/NIPT</td>
            <td>:</td>
            <td>....................................................................</td>
        </tr>
        <tr>
            <td colspan="3" style="padding-top: 10px;">
                Dengan ini mengajukan permohonan permintaan barang persediaan untuk keperluan ................................
            </td>
        </tr>
    </table>

    <!-- Tabel Barang -->
    <table class="items-table">
        <thead>
            <tr>
                <th>NO</th>
                <th>KODE</th>
                <th>DESKRIPSI BARANG</th>
                <th>JUMLAH</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach($items as $item)
            <tr>
                <td>{{ $no++ }}</td>
                <td>{{ $item->stock->kode ?? '-' }}</td>
                <td>{{ $item->stock->namabarang }} {{ $item->stock->deskripsi ? '- ' . $item->stock->deskripsi : '' }}</td>
                <td>{{ $item->qty }}</td>
            </tr>
            @endforeach

            <!-- Baris kosong -->
            @for($i = $no; $i <= 10; $i++)
            <tr>
                <td>{{ $i }}</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
            @endfor
        </tbody>
    </table>

    <!-- Tanda Tangan -->
    <div class="signature">
        <table>
            <tr>
                <td>
                    <strong>Mengetahui,</strong><br>
                    Penanggung Jawab Barang Persediaan
                    <div class="signature-box"></div>
                    <strong><u>Trianto</u></strong>
                </td>
                <td>
                    Malang, {{ $keluar->tanggal->isoFormat('D MMMM Y') }}<br>
                    <strong>Pemohon</strong>
                    <div class="signature-box"></div>
                    <strong><u>{{ $keluar->penerima }}</u></strong>
                </td>
            </tr>
        </table>
    </div>

    <!-- Tombol Print (hidden saat print) -->
    <div class="no-print" style="text-align: center; margin-top: 30px;">
        <button onclick="window.print()" style="padding: 10px 30px; font-size: 14px; cursor: pointer; background: #007bff; color: white; border: none; border-radius: 5px;">
            <i class="fas fa-print"></i> Print / Download PDF
        </button>
        <button onclick="window.close()" style="padding: 10px 30px; font-size: 14px; cursor: pointer; background: #6c757d; color: white; border: none; border-radius: 5px; margin-left: 10px;">
            Tutup
        </button>
    </div>
</body>
</html>
