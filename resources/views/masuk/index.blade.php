@extends('layouts.app')

@section('title', 'Barang Masuk')

@section('content')
<h1 class="mt-4">Barang Masuk</h1>

<div class="card mb-4">
    <div class="card-header">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus"></i> Tambah Barang Masuk
        </button>
    </div>

    <div class="card-body">
        <table id="datatablesSimple" class="table table-striped">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($masuks as $item)
                <tr>
                    <td>{{ $item->tanggal->format('d/m/Y H:i') }}</td>
                    <td>{{ $item->stock->namabarang }}</td>
                    <td>{{ $item->qty }}</td>
                    <td>{{ $item->keterangan }}</td>
                    <td>
                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $item->idmasuk }}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>

                <!-- Delete Modal -->
                <div class="modal fade" id="deleteModal{{ $item->idmasuk }}">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Hapus Barang Masuk</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST" action="{{ route('masuk.destroy', $item->idmasuk) }}">
                                @csrf
                                @method('DELETE')
                                <div class="modal-body">
                                    Apakah Anda yakin ingin menghapus transaksi barang <strong>{{ $item->stock->namabarang }}</strong> sebanyak <strong>{{ $item->qty }}</strong> unit?
                                    <br><br>
                                    <small class="text-danger">*Stock akan dikurangi kembali</small>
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
                <h5 class="modal-title">Tambah Barang Masuk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('masuk.store') }}" id="formMasuk">
                @csrf
                <div class="modal-body">

                    <!-- Info USB Scanner -->
                    <div class="alert alert-info">
                        <i class="fas fa-barcode"></i> <strong>Gunakan USB Barcode Scanner</strong><br>
                        <small>Scan barcode barang untuk input otomatis</small>
                    </div>

                    <!-- Input Kode Barcode -->
                    <div class="mb-3">
                        <label>Kode Barcode <span class="text-danger">*</span></label>
                        <input type="text" id="kode-barcode" class="form-control" placeholder="Scan barcode atau ketik kode barang" required autofocus>
                        <small class="text-muted">Scan barcode untuk mencari barang otomatis</small>
                    </div>

                    <!-- Display Barang yang Ditemukan -->
                    <div id="info-barang" style="display: none;">
                        <div class="alert alert-success">
                            <strong>📦 Barang Ditemukan:</strong><br>
                            <span id="nama-barang-display"></span><br>
                            <small>Stock saat ini: <strong id="stock-display"></strong> unit</small>
                        </div>
                    </div>

                    <!-- Hidden Input untuk ID Barang -->
                    <input type="hidden" name="barangnya" id="idbarang-hidden" required>

                    <div class="mb-3">
                        <label>Jumlah Masuk <span class="text-danger">*</span></label>
                        <input type="number" name="qty" id="qty-input" class="form-control" min="1" placeholder="Jumlah barang yang masuk" required disabled>
                    </div>

                    <div class="mb-3">
                        <label>Penerima/Keterangan <span class="text-danger">*</span></label>
                        <input type="text" name="penerima" id="penerima-input" class="form-control" placeholder="Nama penerima atau keterangan" required disabled>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btn-simpan" disabled>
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
// ===================================================
// 🔥 FUNGSI CEK BARCODE DI DATABASE (BARANG MASUK)
// ===================================================
function checkBarangMasuk(kode) {
    const kodeInput = document.getElementById('kode-barcode');
    const infoBarang = document.getElementById('info-barang');
    const namaDisplay = document.getElementById('nama-barang-display');
    const stockDisplay = document.getElementById('stock-display');
    const idBarangHidden = document.getElementById('idbarang-hidden');
    const qtyInput = document.getElementById('qty-input');
    const penerimaInput = document.getElementById('penerima-input');
    const btnSimpan = document.getElementById('btn-simpan');

    // Tampilkan loading
    kodeInput.disabled = true;
    kodeInput.value = kode;
    infoBarang.style.display = 'none';

    // Panggil API
    fetch("{{ route('stock.checkBarcode') }}" + "?kode=" + encodeURIComponent(kode))
        .then(response => response.json())
        .then(data => {
            kodeInput.disabled = false;

            if (data.exists) {
                //  BARANG DITEMUKAN
                infoBarang.style.display = 'block';

                stockDisplay.textContent = data.data.stock;
                namaDisplay.textContent = data.data.namabarang + ' (Kode: ' + data.data.kode + ' | Barcode: ' + data.data.kode_barcode + ')';

                idBarangHidden.value = data.data.idbarang;

                // Enable input lainnya
                qtyInput.disabled = false;
                penerimaInput.disabled = false;
                btnSimpan.disabled = false;

                // Auto fokus ke qty
                qtyInput.focus();

            } else {
                // ❌ BARANG TIDAK DITEMUKAN
                alert('❌ Barcode tidak ditemukan!\n\n' +
                      'Kode: ' + kode + '\n\n' +
                      'Silakan daftarkan barang ini terlebih dahulu di menu Stock Barang.');

                // Reset form
                kodeInput.value = '';
                kodeInput.focus();
                infoBarang.style.display = 'none';
                qtyInput.disabled = true;
                penerimaInput.disabled = true;
                btnSimpan.disabled = true;
            }
        })
        .catch(error => {
            kodeInput.disabled = false;
            console.error('Error:', error);
            alert('❌ Gagal mengecek database. Silakan coba lagi.');
        });
}

// USB BARCODE SCANNER SUPPORT (BARANG MASUK)
document.addEventListener('DOMContentLoaded', function() {
    const addModal = document.getElementById('addModal');
    const kodeInput = document.getElementById('kode-barcode');
    const formMasuk = document.getElementById('formMasuk');

    let barcode = '';
    let timeout;
    let isChecking = false; //  FLAG UNTUK PREVENT DOUBLE CALL

    // Auto-focus saat modal dibuka
    addModal.addEventListener('shown.bs.modal', function () {
        if (kodeInput) {
            kodeInput.focus();
        }
    });

    // Reset form saat modal ditutup
    addModal.addEventListener('hidden.bs.modal', function () {
        barcode = '';
        isChecking = false; // RESET FLAG
        if (timeout) clearTimeout(timeout);

        // Reset semua field
        formMasuk.reset();
        document.getElementById('info-barang').style.display = 'none';
        document.getElementById('qty-input').disabled = true;
        document.getElementById('penerima-input').disabled = true;
        document.getElementById('btn-simpan').disabled = true;
    });

    // Listener GLOBAL untuk USB Scanner
    document.addEventListener('keydown', function(e) {
        const isModalOpen = addModal.classList.contains('show');

        if (!isModalOpen) return;

        if (timeout) {
            clearTimeout(timeout);
        }

        // Deteksi Enter = selesai scan
        if (e.key === 'Enter' || e.keyCode === 13) {
            if (barcode.length > 0 && !isChecking) { // CEK FLAG
                e.preventDefault();

                console.log('✅ USB Barcode terdeteksi:', barcode);

                // SET FLAG = true SEBELUM CEK DATABASE
                isChecking = true;

                // CEK DATABASE
                checkBarangMasuk(barcode);

                // RESET FLAG SETELAH 2 DETIK
                setTimeout(() => {
                    isChecking = false;
                }, 2000);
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

    // blur event untuk input manual
    if (kodeInput) {
        kodeInput.addEventListener('blur', function() {
            const kode = kodeInput.value.trim();
            const hasBarang = document.getElementById('idbarang-hidden').value;

            // cek hanya jika belum ada barang dan tidak sedang checking
            if (kode && !hasBarang && !isChecking) {
                isChecking = true;
                checkBarangMasuk(kode);
                setTimeout(() => {
                    isChecking = false;
                }, 2000);
            }
        });
    }
});
</script>
@endpush
