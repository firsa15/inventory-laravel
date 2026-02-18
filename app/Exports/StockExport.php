<?php

namespace App\Exports;

use App\Models\Stock;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StockExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Stock::all();
    }

    public function headings(): array
    {
        return [
            'No',
            'Kode Barang',
            'Nama Barang',
            'Deskripsi',
            'Stock'
        ];
    }

    public function map($stock): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $stock->kode ?? '-',
            $stock->namabarang,
            $stock->deskripsi ?? '-',
            $stock->stock
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style header row (bold)
            1 => ['font' => ['bold' => true]],
        ];
    }
}
