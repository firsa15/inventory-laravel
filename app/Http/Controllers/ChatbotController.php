<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stock;
use App\Models\Masuk;
use App\Models\Keluar;
use App\Services\GeminiService;
use Illuminate\Support\Facades\DB;

class ChatbotController extends Controller
{
    protected GeminiService $gemini;

    public function __construct(GeminiService $gemini)
    {
        $this->gemini = $gemini;
    }

    public function index()
    {
        return view('chatbot.index');
    }

    public function send(Request $request)
    {
        $message = (string) $request->input('message', '');
        $message = trim($message);

        if ($message === '') {
            return response()->json(['reply' => 'Silakan ketik pertanyaan terlebih dahulu.']);
        }

        $databaseReply = $this->checkDatabase($message);
        if ($databaseReply !== null) {
            return response()->json(['reply' => $databaseReply]);

        }

        $reply = $this->gemini->askGeneral(
            "Kamu adalah asisten AI untuk sistem inventory barang kampus (UIN Malang). " .
            "Jawab dengan ramah dan jelas dalam bahasa Indonesia.\n\n" .
            "Pertanyaan user: \"{$message}\""
        );

        return response()->json(['reply' => $reply]);
    }

    private function checkDatabase(string $message): ?string
    {
        $msg = strtolower(trim($message));
        $msg = rtrim($msg, '?');

        // Sinonim sederhana (biar input user lebih fleksibel)
        $synonyms = [
            'ketersediaan' => 'stok',
            'persediaan'   => 'stok',
            'sisa'         => 'stok',
            'jumlah'       => 'stok',
        ];

        foreach ($synonyms as $key => $value) {
            if (strpos($msg, $key) !== false) {
                $msg = str_replace($key, $value, $msg);
            }
        }

        // 1) STOK BARANG TERTENTU
        if (preg_match('/(stok|stock)\s+([a-z0-9\s]+)/i', $msg, $matches)) {
            $barang = trim($matches[2]);

            // filter kata-kata yang sering ikut kebawa
            $barang = preg_replace('/\b(hari ini|today|minggu ini|terbaru|total|semua)\b/i', '', $barang);
            $barang = trim($barang);

            if ($barang === '') {
                return "Sebutkan nama barangnya, misalnya: \"stok pensil\" atau \"stok kertas\".";
            }

            $stock = Stock::where('namabarang', 'LIKE', "%{$barang}%")->first();

            if ($stock) {
                return "Stok {$stock->namabarang} saat ini ada {$stock->stock} unit.";
            }

            return "Barang \"{$barang}\" tidak ditemukan di database inventory.";
        }

        // 2) TOTAL STOK (semua barang)
        if (preg_match('/(total|jumlah).*(stok|stock)|(stok|stock).*(total|jumlah)/i', $msg)) {
            $totalStock = (int) Stock::sum('stock');
            $totalItems = (int) Stock::count();

            if ($totalItems > 0) {
                return "Total stok adalah {$totalStock} unit dari {$totalItems} jenis barang.";
            }
            return "Belum ada data stok barang di sistem.";
        }

        // 3) STOK RENDAH / MINIM / HABIS
        if (preg_match('/(stok|stock|barang).*(habis|minim|rendah|sedikit|kurang)/i', $msg)) {
            $lowStock = Stock::where('stock', '<', 20)->get();

            if ($lowStock->count() > 0) {
                $list = $lowStock->map(fn($item) => $item->namabarang . " ({$item->stock} unit)")->implode(', ');
                return "Barang dengan stok rendah (< 20 unit): {$list}.";
            }
            return "Tidak ada barang yang stoknya rendah, semua masih aman.";
        }

        // 4) BARANG MASUK HARI INI
        if (preg_match('/(barang|transaksi).*(masuk).*(hari ini|today)|masuk.*(hari ini|today)/i', $msg)) {
            $today = date('Y-m-d');
            $count = (int) Masuk::whereDate('tanggal', $today)->count();
            $totalQty = (int) Masuk::whereDate('tanggal', $today)->sum('qty');

            if ($count > 0) {
                return "Hari ini ada {$count} transaksi barang masuk dengan total {$totalQty} unit.";
            }
            return "Hari ini belum ada barang masuk.";
        }

        // 5) BARANG KELUAR HARI INI
        if (preg_match('/(barang|transaksi).*(keluar).*(hari ini|today)|keluar.*(hari ini|today)/i', $msg)) {
            $today = date('Y-m-d');
            $count = (int) Keluar::whereDate('tanggal', $today)->count();
            $totalQty = (int) Keluar::whereDate('tanggal', $today)->sum('qty');

            if ($count > 0) {
                return "Hari ini ada {$count} transaksi barang keluar dengan total {$totalQty} unit.";
            }
            return "Hari ini belum ada barang keluar.";
        }

        // 6) DAFTAR BARANG
        if (preg_match('/barang apa saja|daftar barang|list barang|barang yang ada/i', $msg)) {
            $stocks = Stock::take(5)->get();

            if ($stocks->count() > 0) {
                $list = $stocks->map(fn($item) => "{$item->namabarang} ({$item->stock} unit)")->implode(', ');
                $total = (int) Stock::count();
                return "barang di inventory: {$list}. Total ada {$total} jenis barang.";
            }

            return "Belum ada barang di inventory.";
        }

// 7) RINGKASAN TRANSAKSI MINGGU INI
if (preg_match('/(ringkasan|transaksi|rekapitulasi).*(minggu ini|this week)/i', $msg)) {
    $startOfWeek = now()->startOfWeek()->toDateString();
    $endOfWeek = now()->endOfWeek()->toDateString();

    $masuk = Masuk::whereBetween('tanggal', [$startOfWeek, $endOfWeek])->get();
    $keluar = Keluar::whereBetween('tanggal', [$startOfWeek, $endOfWeek])->get();

    $totalMasuk = $masuk->sum('qty');
    $totalKeluar = $keluar->sum('qty');
    $countMasuk = $masuk->count();
    $countKeluar = $keluar->count();

    if ($countMasuk > 0 || $countKeluar > 0) {
        return "📊 Ringkasan minggu ini:\n\n" .
               "📥 Barang Masuk: {$countMasuk} transaksi ({$totalMasuk} unit)\n" .
               "📤 Barang Keluar: {$countKeluar} transaksi ({$totalKeluar} unit)\n\n" .
               "Selisih: " . ($totalMasuk - $totalKeluar) . " unit";
    }

    return "Minggu ini belum ada transaksi barang masuk atau keluar.";
}

// 8) BARANG PALING SERING DIAMBIL
if (preg_match('/(barang|item).*(paling|sering|banyak).*(diambil|keluar|dipinjam)/i', $msg)) {
    $topBarang = Keluar::select('idbarang', DB::raw('SUM(qty) as total'))
        ->groupBy('idbarang')
        ->orderBy('total', 'desc')
        ->limit(5)
        ->with('stock')
        ->get();

    if ($topBarang->count() > 0) {
        $list = $topBarang->map(function($item) {
            return "{$item->stock->namabarang} ({$item->total} unit total keluar)";
        })->implode(', ');

        return "📦 Top 5 barang paling sering diambil: {$list}";
    }

    return "Belum ada data barang keluar.";
}

// 9) SIAPA YANG MENGAMBIL BARANG TERTENTU
if (preg_match('/(siapa|who).*(ambil|mengambil|pinjam|meminjam)\s+([a-z0-9\s]+)/i', $msg, $matches)) {
    $barang = trim($matches[3]);

    // Filter kata-kata umum
    $barang = preg_replace('/\b(terakhir|last|tadi|kemarin)\b/i', '', $barang);
    $barang = trim($barang);

    if ($barang === '') {
        return "Sebutkan nama barangnya, misalnya: \"siapa yang mengambil laptop?\"";
    }

    $stock = Stock::where('namabarang', 'LIKE', "%{$barang}%")->first();

    if (!$stock) {
        return "Barang \"{$barang}\" tidak ditemukan di database.";
    }

    $lastKeluar = Keluar::where('idbarang', $stock->idbarang)
        ->orderBy('tanggal', 'desc')
        ->first();

    if ($lastKeluar) {
        $tanggal = $lastKeluar->tanggal->format('d/m/Y H:i');
        return "Pengambil terakhir {$stock->namabarang}: {$lastKeluar->penerima} pada {$tanggal} ({$lastKeluar->qty} unit).";
    }

    return "Belum ada yang mengambil {$stock->namabarang}.";
}


        return null;
    }
}
