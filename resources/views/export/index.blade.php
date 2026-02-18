@extends('layouts.app')

@section('title', 'Export Laporan Stock')

@section('content')
<h1 class="mt-4">Stock Barang</h1>

<!-- Filter Berdasarkan Bulan -->
<div class="card mb-4">
    <div class="card-header">
        <strong>Filter Berdasarkan Bulan</strong>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('export.page') }}" id="filterForm">
            <div class="row">
                <div class="col-md-3">
                    <label>Bulan Dari:</label>
                    <select name="bulan_dari" class="form-control">
                        <option value="">- Pilih Bulan -</option>
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ request('bulan_dari') == $i ? 'selected' : '' }}>
                                {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="col-md-2">
                    <label>Tahun:</label>
                    <input type="number" name="tahun_dari" class="form-control" value="{{ request('tahun_dari', date('Y')) }}" placeholder="2025">
                </div>

                <div class="col-md-3">
                    <label>Bulan Sampai:</label>
                    <select name="bulan_sampai" class="form-control">
                        <option value="">- Pilih Bulan -</option>
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ request('bulan_sampai') == $i ? 'selected' : '' }}>
                                {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="col-md-2">
                    <label>Tahun:</label>
                    <input type="number" name="tahun_sampai" class="form-control" value="{{ request('tahun_sampai', date('Y')) }}" placeholder="2025">
                </div>

                <div class="col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary form-control">Filter</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tombol Export & Tabel -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between">
        <div>
            <a href="{{ route('export.excel', request()->all()) }}" class="btn btn-success">
                <i class="fas fa-file-excel"></i> Excel
            </a>

            <a href="{{ route('export.print') }}?bulan_dari={{ request('bulan_dari') }}&tahun_dari={{ request('tahun_dari') }}&bulan_sampai={{ request('bulan_sampai') }}&tahun_sampai={{ request('tahun_sampai') }}"
                target="_blank"
                class="btn btn-primary">
                    <i class="fas fa-print"></i> Print
                </a>

        </div>

        <div>
            <input type="text" id="searchBox" class="form-control" placeholder="Search..." style="width: 300px;">
        </div>
    </div>

    <div class="card-body">
        <table id="exportTable" class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Deskripsi Barang</th>
                    <th>Stock Awal</th>
                    <th>Barang Masuk</th>
                    <th>Barang Keluar</th>
                    <th>Stock Akhir</th>
                    <th>Pengambil Terakhir</th>
                    <th>Tanggal Terakhir</th>
                </tr>
            </thead>
            <tbody>
                @foreach($stocks as $stock)
                @php
                    $barangMasuk = $stock->masuk()->sum('qty');
                    $barangKeluar = $stock->keluar()->sum('qty');
                    $lastKeluar = $stock->keluar()->orderBy('tanggal', 'desc')->first();  // ✅ PERBAIKAN
                @endphp

                <tr>
                    <td>{{ $stock->kode ?? '-' }}</td>
                    <td>{{ $stock->namabarang }}</td>
                    <td>{{ $stock->deskripsi ?? '-' }}</td>
                    <td>{{ $stock->stock - $barangMasuk + $barangKeluar }}</td>
                    <td>{{ $barangMasuk }}</td>
                    <td>{{ $barangKeluar }}</td>
                    <td><strong>{{ $stock->stock }}</strong></td>
                    <td>{{ $lastKeluar->penerima ?? '-' }}</td>
                    <td>{{ $lastKeluar ? $lastKeluar->tanggal->format('d-m-Y') : '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Simple search functionality
document.getElementById('searchBox').addEventListener('keyup', function() {
    const searchValue = this.value.toLowerCase();
    const table = document.getElementById('exportTable');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

    for (let row of rows) {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchValue) ? '' : 'none';
    }
});
</script>
@endpush
