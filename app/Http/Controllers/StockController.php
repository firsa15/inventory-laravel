<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use Illuminate\Http\Request;
use App\Exports\StockExport;
use Maatwebsite\Excel\Facades\Excel;

class StockController extends Controller
{
    // tampilan semua stock
    public function index()
    {
        $stocks = Stock::all();
        return view('stock.index', compact('stocks'));
    }



    // update
    public function update(Request $request, $id)
    {
        $request->validate([
            'namabarang' => 'required|string|max:25',
            'deskripsi' => 'nullable|string|max:25',
        ]);

        $stock = Stock::findOrFail($id);
        $stock->update($request->only(['namabarang', 'deskripsi']));

        return redirect()->route('stock.index')->with('success', 'Barang berhasil diupdate');
    }

    // hapus
    public function destroy($id)
    {
        $stock = Stock::findOrFail($id);
        $stock->delete();

        return redirect()->route('stock.index')->with('success', 'Barang berhasil dihapus');
    }

    public function export()
    {
        return Excel::download(new StockExport, 'Laporan_Stock_Barang_' . date('Ymd') . '.xlsx');
    }

    // halaman Export/Laporan
public function exportPage(Request $request)
{
    $query = Stock::query();

    // Filter berdasarkan bulan jika ada
    if ($request->filled('bulan_dari') && $request->filled('tahun_dari')) {
        $tanggalDari = $request->tahun_dari . '-' . $request->bulan_dari . '-01';
        $query->where('created_at', '>=', $tanggalDari);
    }

    if ($request->filled('bulan_sampai') && $request->filled('tahun_sampai')) {
        $tanggalSampai = $request->tahun_sampai . '-' . $request->bulan_sampai . '-31';
        $query->where('created_at', '<=', $tanggalSampai);
    }

    $stocks = $query->get();

    return view('export.index', compact('stocks'));
}

// Export Excel dengan Filter
public function exportExcel(Request $request)
{
    // Ambil filter dari request
    $bulanDari = $request->bulan_dari;
    $tahunDari = $request->tahun_dari;
    $bulanSampai = $request->bulan_sampai;
    $tahunSampai = $request->tahun_sampai;

    // Query stock dengan relasi
    $query = Stock::with(['masuk', 'keluar']);

    // Filter jika ada
    if ($bulanDari && $tahunDari && $bulanSampai && $tahunSampai) {
        $tanggalDari = "$tahunDari-$bulanDari-01";
        $tanggalSampai = date('Y-m-t', strtotime("$tahunSampai-$bulanSampai-01"));

        $query->whereHas('masuk', function($q) use ($tanggalDari, $tanggalSampai) {
            $q->whereBetween('tanggal', [$tanggalDari, $tanggalSampai]);
        })->orWhereHas('keluar', function($q) use ($tanggalDari, $tanggalSampai) {
            $q->whereBetween('tanggal', [$tanggalDari, $tanggalSampai]);
        });
    }

    $stocks = $query->get();

    // Buat Excel menggunakan PhpSpreadsheet
    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Header
    $sheet->setCellValue('A1', 'No');
    $sheet->setCellValue('B1', 'Kode Barang');
    $sheet->setCellValue('C1', 'Nama Barang');
    $sheet->setCellValue('D1', 'Deskripsi');
    $sheet->setCellValue('E1', 'Stock Awal');
    $sheet->setCellValue('F1', 'Barang Masuk');
    $sheet->setCellValue('G1', 'Barang Keluar');
    $sheet->setCellValue('H1', 'Stock Akhir');
    $sheet->setCellValue('I1', 'Pengambil Terakhir');
    $sheet->setCellValue('J1', 'Tanggal Terakhir');


    $headerStyle = [
        'font' => ['bold' => true],
        'fill' => [
            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
            'startColor' => ['rgb' => '4472C4']
        ],
        'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]
    ];
    $sheet->getStyle('A1:J1')->applyFromArray($headerStyle);

    // Data
    $row = 2;
    $no = 1;
    foreach ($stocks as $stock) {
        // Hitung stock awal, masuk, keluar
        $barangMasuk = $stock->masuk->sum('qty');
        $barangKeluar = $stock->keluar->sum('qty');
        $stockAwal = $stock->stock - $barangMasuk + $barangKeluar;

        // Ambil data keluar terakhir
        $lastKeluar = $stock->keluar->sortByDesc('tanggal')->first();

        $sheet->setCellValue('A' . $row, $no);
        $sheet->setCellValue('B' . $row, $stock->kode ?? '-');
        $sheet->setCellValue('C' . $row, $stock->namabarang);
        $sheet->setCellValue('D' . $row, $stock->deskripsi ?? '-');
        $sheet->setCellValue('E' . $row, $stockAwal);
        $sheet->setCellValue('F' . $row, $barangMasuk);
        $sheet->setCellValue('G' . $row, $barangKeluar);
        $sheet->setCellValue('H' . $row, $stock->stock);
        $sheet->setCellValue('I' . $row, $lastKeluar->penerima ?? '-');
        $sheet->setCellValue('J' . $row, $lastKeluar ? $lastKeluar->tanggal->format('d-m-Y') : '-');

        $row++;
        $no++;
    }


    foreach(range('A','J') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }


    $sheet->setCellValue('D' . $row, 'TOTAL:');
    $sheet->setCellValue('F' . $row, '=SUM(F2:F' . ($row-1) . ')');
    $sheet->setCellValue('G' . $row, '=SUM(G2:G' . ($row-1) . ')');
    $sheet->setCellValue('H' . $row, '=SUM(H2:H' . ($row-1) . ')');

    // Styling baris TOTAL
    $sheet->getStyle('D' . $row . ':H' . $row)->applyFromArray([
        'font' => ['bold' => true],
        'fill' => [
            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
            'startColor' => ['rgb' => 'D9D9D9']
        ]
    ]);

    // Border untuk semua cell (dari A1 sampai J + row total)
    $sheet->getStyle('A1:J' . $row)->applyFromArray([
        'borders' => [
            'allBorders' => [
                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                'color' => ['rgb' => '000000']
            ]
        ]
    ]);


    $sheet->getStyle('H2:H' . ($row-1))->applyFromArray([
        'fill' => [
            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
            'startColor' => ['rgb' => 'FFEB9C']
        ],
        'font' => ['bold' => true]
    ]);

    $sheet->freezePane('A2');

    foreach(range('A','J') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    // download
    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $filename = 'Laporan_Stock_' . date('Ymd_His') . '.xlsx';

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $writer->save('php://output');
    exit;
}

public function exportPrint(Request $request)
{
    $bulanDari = $request->bulan_dari;
    $tahunDari = $request->tahun_dari;
    $bulanSampai = $request->bulan_sampai;
    $tahunSampai = $request->tahun_sampai;

    $query = Stock::with(['masuk', 'keluar']);

    if ($bulanDari && $tahunDari && $bulanSampai && $tahunSampai) {
        $tanggalDari = "$tahunDari-" . str_pad($bulanDari, 2, '0', STR_PAD_LEFT) . "-01";
        $tanggalSampai = date('Y-m-t', strtotime("$tahunSampai-" . str_pad($bulanSampai, 2, '0', STR_PAD_LEFT) . "-01"));

        $query->whereHas('masuk', function($q) use ($tanggalDari, $tanggalSampai) {
            $q->whereBetween('tanggal', [$tanggalDari, $tanggalSampai]);
        })->orWhereHas('keluar', function($q) use ($tanggalDari, $tanggalSampai) {
            $q->whereBetween('tanggal', [$tanggalDari, $tanggalSampai]);
        });
    }

    $stocks = $query->get();

    return view('stock.print-laporan', compact('stocks'));
}



public function checkBarcode(Request $request)
{
    $kode = $request->get('kode');

    // Cek berdasarkan kode_barcode (bukan kode biasa)
    $stock = Stock::where('kode_barcode', $kode)->first();

    if ($stock) {
        return response()->json([
            'exists' => true,
            'data' => [
                'idbarang' => $stock->idbarang,
                'kode' => $stock->kode,
                'kode_barcode' => $stock->kode_barcode,
                'namabarang' => $stock->namabarang,
                'deskripsi' => $stock->deskripsi,
                'stock' => $stock->stock
            ]
        ]);
    } else {
        return response()->json([
            'exists' => false
        ]);
    }
}

public function store(Request $request)
{
    $request->validate([
        'kode' => 'required|string|max:50',
        'kode_barcode' => 'nullable|string|max:50|unique:stock,kode_barcode',
        'namabarang' => 'required|string|max:25',
        'deskripsi' => 'nullable|string|max:25',
        'stock' => 'required|integer|min:0'
    ]);

    Stock::create($request->all());

    return redirect()->route('stock.index')->with('success', 'Barang berhasil ditambahkan');
}



}
