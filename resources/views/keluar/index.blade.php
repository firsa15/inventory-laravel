@extends('layouts.app')

@section('title', 'Barang Keluar')

@section('content')
<h1 class="mt-4">Barang Keluar</h1>

{{-- Alert Success/Error --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card mb-4">
    <div class="card-header">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus"></i> Tambah Barang Keluar
        </button>
    </div>

    <div class="card-body">
        <table id="datatablesSimple" class="table table-striped">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Penerima</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($keluars as $item)
                <tr>
                    <td>{{ $item->tanggal->format('d/m/Y H:i') }}</td>
                    <td>{{ $item->stock->namabarang }}</td>
                    <td>{{ $item->qty }}</td>
                    <td>{{ $item->penerima }}</td>
                    <td>
                        <a href="{{ route('keluar.print', $item->idkeluar) }}" class="btn btn-success btn-sm" target="_blank">
                            <i class="fas fa-print"></i>
                        </a>
                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $item->idkeluar }}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>

                <!-- Delete Modal -->
                <div class="modal fade" id="deleteModal{{ $item->idkeluar }}">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Hapus Barang Keluar</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST" action="{{ route('keluar.destroy', $item->idkeluar) }}">
                                @csrf
                                @method('DELETE')
                                <div class="modal-body">
                                    Apakah Anda yakin ingin menghapus transaksi barang <strong>{{ $item->stock->namabarang }}</strong> sebanyak <strong>{{ $item->qty }}</strong> unit?
                                    <br><br>
                                    <small class="text-danger">*Stock akan ditambah kembali</small>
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
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Barang Keluar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('keluar.store') }}" id="formKeluar">
                @csrf
                <div class="modal-body">

                    <!-- ✅ SEARCHABLE INPUT with DROPDOWN -->
                    <div class="mb-3">
                        <label>Pilih Barang <span class="text-danger">*</span></label>

                        <!-- Search Input -->
                        <input
                            type="text"
                            id="search-barang"
                            class="form-control mb-2"
                            placeholder="🔍 Ketik untuk mencari barang..."
                            autocomplete="off"
                        >

                        <!-- Hidden Input untuk ID Barang -->
                        <input type="hidden" name="barangnya" id="selected-barang-id" required>

                        <!-- Dropdown List Barang -->
                        <div id="barang-list" class="list-group" style="max-height: 250px; overflow-y: auto; display: none;">
                            @foreach($stocks as $stock)
                            <button
                                type="button"
                                class="list-group-item list-group-item-action barang-item"
                                data-id="{{ $stock->idbarang }}"
                                data-nama="{{ $stock->namabarang }}"
                                data-stock="{{ $stock->stock }}"
                            >
                                <strong>{{ $stock->namabarang }}</strong>
                                <span class="badge bg-primary float-end">Stock: {{ $stock->stock }}</span>
                            </button>
                            @endforeach
                        </div>

                        <small class="text-muted">Ketik nama barang untuk mencari</small>
                    </div>

                    <div class="mb-3">
                        <label>Jumlah <span class="text-danger">*</span></label>
                        <input type="number" name="qty" id="qty-keluar" class="form-control" min="1" required>
                        <small class="text-muted" id="stock-info"></small>
                    </div>

                    <div class="mb-3">
                        <label>Penerima <span class="text-danger">*</span></label>
                        <input type="text" name="penerima" id="penerima-keluar" class="form-control" required>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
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
// ===================================================
// 🔍 SEARCHABLE DROPDOWN + VALIDASI QTY
// ===================================================
document.addEventListener('DOMContentLoaded', function() {
    const addModal = document.getElementById('addModal');
    const searchInput = document.getElementById('search-barang');
    const barangList = document.getElementById('barang-list');
    const selectedBarangId = document.getElementById('selected-barang-id');
    const barangItems = document.querySelectorAll('.barang-item');
    const qtyInput = document.getElementById('qty-keluar');
    const formKeluar = document.getElementById('formKeluar');
    const stockInfo = document.getElementById('stock-info');

    let currentStock = 0; // Store stock barang yang dipilih

    // Show list saat input diklik
    searchInput.addEventListener('focus', function() {
        barangList.style.display = 'block';
        filterBarang('');
    });

    // Filter barang saat mengetik
    searchInput.addEventListener('input', function() {
        const searchText = this.value.toLowerCase();
        filterBarang(searchText);
        barangList.style.display = 'block';
    });

    // Function filter barang
    function filterBarang(searchText) {
        let hasResults = false;

        barangItems.forEach(item => {
            const namaBarang = item.getAttribute('data-nama').toLowerCase();

            if (namaBarang.includes(searchText)) {
                item.style.display = 'block';
                hasResults = true;
            } else {
                item.style.display = 'none';
            }
        });

        // Tampilkan pesan jika tidak ada hasil
        if (!hasResults && searchText !== '') {
            barangList.innerHTML = '<div class="list-group-item text-muted">Barang tidak ditemukan</div>';
        }
    }

    // Pilih barang saat diklik
    barangItems.forEach(item => {
        item.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const nama = this.getAttribute('data-nama');
            const stock = this.getAttribute('data-stock');

            // Simpan stock untuk validasi
            currentStock = parseInt(stock);

            // Set value
            searchInput.value = nama + ' (Stock: ' + stock + ')';
            selectedBarangId.value = id;

            // Update max attribute qty input
            qtyInput.setAttribute('max', currentStock);
            qtyInput.value = '';

            // Tampilkan info stock
            stockInfo.textContent = 'Stock tersedia: ' + currentStock + ' unit';
            stockInfo.classList.add('text-info');

            // Hide list
            barangList.style.display = 'none';

            // Focus ke input qty
            qtyInput.focus();
        });
    });

    // ✅ VALIDASI QTY SAAT INPUT
    qtyInput.addEventListener('input', function() {
        const qty = parseInt(this.value);

        if (qty > currentStock) {
            this.value = currentStock;
            stockInfo.textContent = '⚠️ Jumlah tidak boleh melebihi stock! Maksimal: ' + currentStock + ' unit';
            stockInfo.classList.remove('text-info');
            stockInfo.classList.add('text-danger');
            alert('⚠️ Jumlah tidak boleh melebihi stock!\n\nStock tersedia: ' + currentStock + ' unit');
        } else {
            stockInfo.textContent = 'Stock tersedia: ' + currentStock + ' unit';
            stockInfo.classList.remove('text-danger');
            stockInfo.classList.add('text-info');
        }

        if (qty < 1 && this.value !== '') {
            this.value = 1;
        }
    });

    // ✅ VALIDASI SEBELUM SUBMIT
    formKeluar.addEventListener('submit', function(e) {
        const qty = parseInt(qtyInput.value);

        if (!selectedBarangId.value) {
            e.preventDefault();
            alert('❌ Silakan pilih barang terlebih dahulu!');
            searchInput.focus();
            return false;
        }

        if (qty > currentStock) {
            e.preventDefault();
            alert('❌ Stok tidak cukup!\n\nStock tersedia: ' + currentStock + ' unit\nJumlah diminta: ' + qty + ' unit');
            qtyInput.focus();
            return false;
        }

        if (qty < 1) {
            e.preventDefault();
            alert('❌ Jumlah minimal 1 unit!');
            qtyInput.focus();
            return false;
        }
    });

    // Hide list saat klik di luar
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !barangList.contains(e.target)) {
            barangList.style.display = 'none';
        }
    });

    // Reset form saat modal ditutup
    addModal.addEventListener('hidden.bs.modal', function() {
        formKeluar.reset();
        searchInput.value = '';
        selectedBarangId.value = '';
        barangList.style.display = 'none';
        currentStock = 0;
        stockInfo.textContent = '';

        // Reset tampilan list
        barangItems.forEach(item => {
            item.style.display = 'block';
        });
    });

    // Auto focus ke search saat modal dibuka
    addModal.addEventListener('shown.bs.modal', function() {
        searchInput.focus();
    });
});
</script>

<style>
/* Custom styling untuk dropdown list */
#barang-list {
    border: 1px solid #ced4da;
    border-radius: 0.375rem;
    margin-top: 5px;
}

#barang-list .list-group-item:hover {
    background-color: #e7f1ff;
    cursor: pointer;
}

#search-barang:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

/* Styling untuk input qty dengan warning */
#qty-keluar:invalid {
    border-color: #dc3545;
}
</style>
@endpush
