@extends('layouts.app')

@section('title', 'Stock Barang')

@section('content')
<h1 class="mt-4">Stock Barang</h1>

<div class="card mb-4">
    <div class="card-header">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus"></i> Tambah Barang
        </button>
        <a href="{{ route('export.page') }}" class="btn btn-success">
            <i class="fas fa-file-excel"></i> Download Laporan Excel
        </a>
    </div>

    <div class="card-body">
        <table id="datatablesSimple" class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Barang</th>
                    <th>Kode Barcode</th>
                    <th>Nama Barang</th>
                    <th>Deskripsi</th>
                    <th>Stock</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stocks as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->kode ?? '-' }}</td>
                    <td>{{ $item->kode_barcode ?? '-' }}</td>
                    <td>{{ $item->namabarang }}</td>
                    <td>{{ $item->deskripsi ?? '-' }}</td>
                    <td>{{ $item->stock }}</td>

                    <td>
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $item->idbarang }}">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $item->idbarang }}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>

                <!-- Edit Modal -->
                <div class="modal fade" id="editModal{{ $item->idbarang }}">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Barang</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST" action="{{ route('stock.update', $item->idbarang) }}">
                                @csrf
                                @method('PUT')
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label>Kode Barang (Manual)</label>
                                        <input type="text" name="kode" class="form-control" value="{{ $item->kode }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Kode Barcode (Scan)</label>
                                        <input type="text" name="kode_barcode" class="form-control" value="{{ $item->kode_barcode }}" readonly>
                                        <small class="text-muted">Kode barcode tidak bisa diubah</small>
                                    </div>
                                    <div class="mb-3">
                                        <label>Nama Barang</label>
                                        <input type="text" name="namabarang" class="form-control" value="{{ $item->namabarang }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Deskripsi</label>
                                        <input type="text" name="deskripsi" class="form-control" value="{{ $item->deskripsi }}">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Delete Modal -->
                <div class="modal fade" id="deleteModal{{ $item->idbarang }}">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Hapus Barang</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST" action="{{ route('stock.destroy', $item->idbarang) }}">
                                @csrf
                                @method('DELETE')
                                <div class="modal-body">
                                    Apakah Anda yakin ingin menghapus <strong>{{ $item->namabarang }}</strong>?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('stock.store') }}">
                @csrf
                <div class="modal-body">

                    <!-- Info USB Scanner -->
                    <div class="alert alert-info">
                        <i class="fas fa-barcode"></i> <strong>Gunakan USB Barcode Scanner</strong><br>
                        <small>Scan barcode untuk mengisi kode barcode otomatis</small>
                    </div>

                    <!-- Kode Barcode (dari scan) -->
                    <div class="mb-3">
                        <label>Kode Barcode (Scan) <span class="text-danger">*</span></label>
                        <input type="text" id="kode-barcode-input" name="kode_barcode" class="form-control" placeholder="Scan barcode atau ketik manual" required autofocus>
                        <small class="text-muted">Kode dari barcode fisik (Kemenag)</small>
                    </div>

                    <!-- Kode Barang (manual) -->
                    <div class="mb-3">
                        <label>Kode Barang (Manual) <span class="text-danger">*</span></label>
                        <input type="text" id="kode-manual-input" name="kode" class="form-control" placeholder="Contoh: BRG001, LPT-001" required>
                        <small class="text-muted">Kode internal buatan Anda sendiri</small>
                    </div>

                    <div class="mb-3">
                        <label>Nama Barang <span class="text-danger">*</span></label>
                        <input type="text" id="nama-input" name="namabarang" class="form-control" placeholder="Nama Barang" required>
                    </div>

                    <div class="mb-3">
                        <label>Deskripsi Barang</label>
                        <input type="text" id="deskripsi-input" name="deskripsi" class="form-control" placeholder="Deskripsi (opsional)">
                    </div>

                    <div class="mb-3">
                        <label>Stock Awal <span class="text-danger">*</span></label>
                        <input type="number" id="stock-input" name="stock" class="form-control" placeholder="Jumlah Stock" value="0" required min="0">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
// 🔥 FUNGSI AJAX UNTUK CEK DATABASE
function checkBarcodeInDatabase(kodeBarcode) {
    const namaInput = document.getElementById('nama-input');
    const deskripsiInput = document.getElementById('deskripsi-input');
    const stockInput = document.getElementById('stock-input');
    const kodeManualInput = document.getElementById('kode-manual-input');

    // Tampilkan loading
    namaInput.value = 'Mencari data...';
    namaInput.disabled = true;

    // Panggil API Laravel
    fetch("{{ route('stock.checkBarcode') }}" + "?kode=" + encodeURIComponent(kodeBarcode))
        .then(response => response.json())
        .then(data => {
            namaInput.disabled = false;

            if (data.exists) {
                // ✅ BARANG DITEMUKAN - AUTO FILL
                namaInput.value = data.data.namabarang;
                deskripsiInput.value = data.data.deskripsi || '';
                stockInput.value = data.data.stock || 0;
                kodeManualInput.value = data.data.kode || '';

                alert('✅ Barcode sudah terdaftar!\n\n' +
                      'Kode Barcode: ' + data.data.kode_barcode + '\n' +
                      'Kode Barang: ' + data.data.kode + '\n' +
                      'Nama: ' + data.data.namabarang + '\n' +
                      'Stock saat ini: ' + data.data.stock + '\n\n' +
                      '⚠️ Anda sedang menambah barang yang sudah ada.');

                stockInput.focus();
                stockInput.select();

            } else {
                // ❌ BARANG TIDAK DITEMUKAN - INPUT MANUAL
                namaInput.value = '';
                deskripsiInput.value = '';
                stockInput.value = 0;
                kodeManualInput.value = '';

                alert('ℹ️ Barcode belum terdaftar.\n\n' +
                      'Silakan isi data barang baru:\n' +
                      '1. Kode Barang (manual)\n' +
                      '2. Nama Barang\n' +
                      '3. Deskripsi\n' +
                      '4. Stock Awal');

                kodeManualInput.focus();
            }
        })
        .catch(error => {
            namaInput.disabled = false;
            namaInput.value = '';
            console.error('Error:', error);
            alert('❌ Gagal mengecek database. Silakan coba lagi.');
        });
}

// ===================================================
// ✅ USB BARCODE SCANNER SUPPORT + AUTO-FILL DATABASE
// ===================================================
document.addEventListener('DOMContentLoaded', function() {
    const addModal = document.getElementById('addModal');
    const kodeBarcodeInput = document.getElementById('kode-barcode-input');

    let barcode = '';
    let timeout;
    let isChecking = false; // ← FLAG UNTUK PREVENT DOUBLE CALL

    // Auto-focus ke input kode barcode saat modal dibuka
    addModal.addEventListener('shown.bs.modal', function () {
        if (kodeBarcodeInput) {
            kodeBarcodeInput.focus();
        }
    });

    // Reset form saat modal ditutup
    addModal.addEventListener('hidden.bs.modal', function () {
        barcode = '';
        isChecking = false; // ← RESET FLAG
        if (timeout) clearTimeout(timeout);

        // Reset form
        document.querySelector('#addModal form').reset();
    });

    // Listener GLOBAL untuk deteksi USB Barcode Scanner
    document.addEventListener('keydown', function(e) {
        const isModalOpen = addModal.classList.contains('show');

        if (!isModalOpen) return;

        if (timeout) {
            clearTimeout(timeout);
        }

        // Deteksi tombol Enter = selesai scan
        if (e.key === 'Enter' || e.keyCode === 13) {
            if (barcode.length > 0 && !isChecking) { // ← CEK FLAG
                e.preventDefault();

                if (kodeBarcodeInput) {
                    kodeBarcodeInput.value = barcode;
                    console.log('✅ USB Barcode terdeteksi:', barcode);

                    // 🔥 SET FLAG = true SEBELUM CEK DATABASE
                    isChecking = true;

                    // PANGGIL AJAX UNTUK CEK DATABASE
                    checkBarcodeInDatabase(barcode);

                    // RESET FLAG SETELAH 2 DETIK (waktu untuk alert tampil)
                    setTimeout(() => {
                        isChecking = false;
                    }, 2000);
                }
            }
            barcode = '';
            return;
        }

        if (e.key.length === 1) {
            barcode += e.key;
        }

        timeout = setTimeout(() => {
            barcode = '';
        }, 50);
    });

    // ❌ HAPUS EVENT INI (INI PENYEBAB DUPLIKAT!)
    // kodeBarcodeInput.addEventListener('keypress', function(e) { ... });

    // ✅ GANTI DENGAN BLUR EVENT SAJA (untuk input manual)
    if (kodeBarcodeInput) {
        kodeBarcodeInput.addEventListener('blur', function() {
            const kode = kodeBarcodeInput.value.trim();
            if (kode && !isChecking) { // ← CEK FLAG JUGA
                isChecking = true;
                checkBarcodeInDatabase(kode);
                setTimeout(() => {
                    isChecking = false;
                }, 2000);
            }
        });
    }
});
</script>
@endpush

