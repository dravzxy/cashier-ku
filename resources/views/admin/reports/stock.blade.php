@extends('layouts.app')

@section('title', 'Laporan Stok - Kasir-ku')

@section('content')
<div class="section-header">
    <h1>Laporan Stok Barang</h1>
</div>

<form method="GET" action="{{ route('admin.report.stock') }}" class="filter-section">

    <div class="filter-row">
        <div class="form-group">
            <label>Filter Kategori</label>
            <select name="category_id" class="form-control">
                <option value="">-- Semua Kategori --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" 
                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Cari Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" 
                   placeholder="Ketik nama barang..." 
                   value="{{ request('nama_barang') }}">
        </div>

        <button type="submit" class="btn btn-info mr-2">
            <i class="fas fa-search"></i> Tampilkan
        </button>

        <button type="submit" formaction="{{ route('admin.report.stock.print') }}" class="btn btn-primary">
            <i class="fas fa-print"></i> Cetak PDF
        </button>
    </div>
</form>

<table class="table">
    <thead>
        <tr>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Min Stok</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($barangs as $barang)
            <tr class="{{ $barang->isStokMinimum() ? 'table-warning' : '' }}">
                <td>{{ $barang->kode_barang }}</td>
                <td>{{ $barang->nama_barang }}</td>
                <td>{{ $barang->category->name }}</td>
                <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                <td><strong>{{ $barang->stok }}</strong></td>
                <td>{{ $barang->stok_minimum }}</td>
                <td>
                    @if($barang->isStokMinimum())
                        <span class="badge badge-warning">Minimum!</span>
                    @else
                        <span class="badge badge-success">Normal</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada data stok</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection