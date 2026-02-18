<?php

namespace App\Http\Controllers;

use App\Models\Keluar;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KeluarController extends Controller
{
    public function index()
    {
        $keluars = Keluar::with('stock')->orderBy('idkeluar', 'desc')->get();
        $stocks = Stock::all();
        return view('keluar.index', compact('keluars', 'stocks'));
    }

    // Tambah barang keluar
// Tambah barang keluar
public function store(Request $request)
{
    $request->validate([
        'barangnya' => 'required|exists:stock,idbarang',
        'qty' => 'required|integer|min:1',
        'penerima' => 'required|string|max:25'
    ]);

    try {
        DB::transaction(function () use ($request) {
            // Cek stok cukup atau tidak
            $stock = Stock::findOrFail($request->barangnya);

            if ($stock->stock < $request->qty) {
                throw new \Exception('Stok tidak cukup! Stok tersedia: ' . $stock->stock . ' unit');
            }

            Keluar::create([
                'idbarang' => $request->barangnya,
                'penerima' => $request->penerima,
                'qty' => $request->qty
            ]);

            $stock->decrement('stock', $request->qty);
        });

        return redirect()->route('keluar.index')->with('success', 'Barang keluar berhasil ditambahkan');

    } catch (\Exception $e) {
        return redirect()->route('keluar.index')->with('error', $e->getMessage());
    }
}


    // Hapus barang keluar (rollback stock)
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $keluar = Keluar::findOrFail($id);

            // Tambah stock kembali
            $stock = Stock::findOrFail($keluar->idbarang);
            $stock->increment('stock', $keluar->qty);

            $keluar->delete();
        });

        return redirect()->route('keluar.index')->with('success', 'Barang keluar berhasil dihapus');
    }

    // Export PDF
    public function print($id)
    {
        $keluar = Keluar::with('stock')->findOrFail($id);

    // Ambil semua barang keluar dengan penerima & tanggal yang sama
    $items = Keluar::with('stock')
        ->where('penerima', $keluar->penerima)
        ->whereDate('tanggal', $keluar->tanggal->format('Y-m-d'))
        ->get();

    return view('keluar.print', compact('keluar', 'items'));
    }
}
