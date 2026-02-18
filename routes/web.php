<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\MasukController;
use App\Http\Controllers\KeluarController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Redirect ke login kalau belum login
Route::get('/', function () {
    return redirect()->route('login');
});

// Dashboard - Halaman utama setelah login
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    // ========== DASHBOARD ==========
    Route::get('/home', [DashboardController::class, 'index'])->name('dashboard.index');

    // ========== PROFILE ==========
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ========== STOCK BARANG ==========
    Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
    Route::get('/stock/check-barcode', [StockController::class, 'checkBarcode'])->name('stock.checkBarcode');
    Route::post('/stock', [StockController::class, 'store'])->name('stock.store');
    Route::put('/stock/{id}', [StockController::class, 'update'])->name('stock.update');
    Route::delete('/stock/{id}', [StockController::class, 'destroy'])->name('stock.destroy');



    // ========== EXPORT/LAPORAN ==========
    Route::get('/export', [StockController::class, 'exportPage'])->name('export.page');
    Route::get('/export/excel', [StockController::class, 'exportExcel'])->name('export.excel');
    Route::get('/export-print', [StockController::class, 'exportPrint'])->name('export.print');

    // ========== BARANG MASUK ==========
    Route::get('/masuk', [MasukController::class, 'index'])->name('masuk.index');
    Route::post('/masuk', [MasukController::class, 'store'])->name('masuk.store');
    Route::delete('/masuk/{id}', [MasukController::class, 'destroy'])->name('masuk.destroy');

    // ========== BARANG KELUAR ==========
    Route::get('/keluar', [KeluarController::class, 'index'])->name('keluar.index');
    Route::post('/keluar', [KeluarController::class, 'store'])->name('keluar.store');
    Route::delete('/keluar/{id}', [KeluarController::class, 'destroy'])->name('keluar.destroy');
    Route::get('/keluar/print/{id}', [KeluarController::class, 'print'])->name('keluar.print');

    // ========== CHATBOT ==========
    Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot.index');
    Route::post('/chatbot/send', [ChatbotController::class, 'send'])->name('chatbot.send');

    // ========== KELOLA ADMIN ==========
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/admin', [AdminController::class, 'store'])->name('admin.store');
    Route::put('/admin/{id}', [AdminController::class, 'update'])->name('admin.update');
    Route::delete('/admin/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');

    // ========== TEST GEMINI (UNTUK DEBUGGING) ==========
    Route::get('/test-gemini-direct', function() {
        $apiKey = env('GEMINI_API_KEY');

        if (!$apiKey) {
            return response()->json([
                'status' => 'ERROR',
                'message' => 'API KEY NOT FOUND IN .ENV'
            ]);
        }

        try {
            $response = \Illuminate\Support\Facades\Http::timeout(30)
                ->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key={$apiKey}", [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => 'Halo, jawab dengan bahasa Indonesia ya']
                            ]
                        ]
                    ]
                ]);

            if ($response->successful()) {
                return response()->json([
                    'status' => 'SUCCESS',
                    'status_code' => $response->status(),
                    'data' => $response->json()
                ]);
            } else {
                return response()->json([
                    'status' => 'ERROR',
                    'status_code' => $response->status(),
                    'error_body' => $response->body()
                ]);
            }

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'EXCEPTION',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    });
});

require __DIR__.'/auth.php';
