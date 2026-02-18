<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stock;
use App\Models\Masuk;
use App\Models\Keluar;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Card Statistik
        $totalBarang = Stock::count();
        $totalStock = Stock::sum('stock');
        $masukBulanIni = Masuk::whereMonth('tanggal', date('m'))
                              ->whereYear('tanggal', date('Y'))
                              ->sum('qty');
        $keluarBulanIni = Keluar::whereMonth('tanggal', date('m'))
                                ->whereYear('tanggal', date('Y'))
                                ->sum('qty');

        // Stock Menipis (kurang dari 10)
        $stockMenipis = Stock::where('stock', '<', 10)
                            ->orderBy('stock', 'asc')
                            ->limit(5)
                            ->get();

        // Barang Terlaris (paling sering keluar)
        $barangTerlaris = DB::table('keluar')
            ->join('stock', 'keluar.idbarang', '=', 'stock.idbarang')
            ->select('stock.namabarang', DB::raw('SUM(keluar.qty) as total'))
            ->groupBy('stock.idbarang', 'stock.namabarang')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();

        // ✅ Data untuk Chart - Stock per Barang (Top 10) - FIXED
        $chartStock = Stock::orderBy('stock', 'desc')
                          ->limit(10)
                          ->get()
                          ->map(function($item) {
                              return (object)[
                                  'namabarang' => $item->namabarang,
                                  'stock' => (int)$item->stock  // ← PAKSA INTEGER
                              ];
                          });

        // Data untuk Chart - Trend 6 Bulan Terakhir
        $trendData = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = date('Y-m', strtotime("-$i months"));

            $masuk = Masuk::whereYear('tanggal', date('Y', strtotime("-$i months")))
                         ->whereMonth('tanggal', date('m', strtotime("-$i months")))
                         ->sum('qty');

            $keluar = Keluar::whereYear('tanggal', date('Y', strtotime("-$i months")))
                           ->whereMonth('tanggal', date('m', strtotime("-$i months")))
                           ->sum('qty');

            $trendData[] = [
                'bulan' => date('M Y', strtotime("-$i months")),
                'masuk' => (int)($masuk ?? 0),  // ← PAKSA INTEGER
                'keluar' => (int)($keluar ?? 0) // ← PAKSA INTEGER
            ];
        }

        return view('dashboard.index', compact(
            'totalBarang',
            'totalStock',
            'masukBulanIni',
            'keluarBulanIni',
            'stockMenipis',
            'barangTerlaris',
            'chartStock',
            'trendData'
        ));
    }
}
