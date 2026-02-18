<?php

namespace App\Http\Controllers;

use App\Models\Masuk;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MasukController extends Controller
{
    public function index()
    {
        $masuks = Masuk::with('stock')->orderBy('idmasuk', 'desc')->get();
        $stocks = Stock::all();
        return view('masuk.index', compact('masuks', 'stocks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barangnya' => 'required|exists:stock,idbarang',
            'qty' => 'required|integer|min:1',
            'penerima' => 'required|string|max:25'
        ]);

        DB::transaction(function () use ($request) {
            // Tambah ke tabel masuk
            Masuk::create([
                'idbarang' => $request->barangnya,
                'keterangan' => $request->penerima,
                'qty' => $request->qty
            ]);

            // Update stock
            $stock = Stock::findOrFail($request->barangnya);
            $stock->increment('stock', $request->qty);
        });

        return redirect()->route('masuk.index')->with('success', 'Barang masuk berhasil ditambahkan');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $masuk = Masuk::findOrFail($id);

            // Kurangi stock kembali
            $stock = Stock::findOrFail($masuk->idbarang);
            $stock->decrement('stock', $masuk->qty);

            // Hapus record masuk
            $masuk->delete();
        });

        return redirect()->route('masuk.index')->with('success', 'Barang masuk berhasil dihapus');
    }
}
