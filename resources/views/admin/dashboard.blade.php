@extends('layouts.app')

@section('title', 'Dashboard Admin - Kasir-ku')

@section('content')
<div class="dashboard-grid">
    <div class="stat-card">
        <h3>Total Penjualan</h3>
        <p class="stat-value">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</p>
        <span class="stat-label">Keseluruhan</span>
    </div>

    <div class="stat-card">
        <h3>Total Transaksi</h3>
        <p class="stat-value">{{ $totalTransaksi }}</p>
        <span class="stat-label">Keseluruhan</span>
    </div>

    <div class="stat-card">
        <h3>Penjualan Hari Ini</h3>
        <p class="stat-value">Rp {{ number_format($penjualanHariIni, 0, ',', '.') }}</p>
        <span class="stat-label">{{ date('d M Y') }}</span>
    </div>

    <div class="stat-card">
        <h3>Total Member</h3>
        <p class="stat-value">{{ $totalMember }}</p>
        <span class="stat-label">Member terdaftar</span>
    </div>

    <div class="stat-card">
        <h3>Total Barang</h3>
        <p class="stat-value">{{ $totalBarang }}</p>
        <span class="stat-label">SKU aktif</span>
    </div>

    <div class="stat-card warning">
        <h3>Barang Stok Minimum</h3>
        <p class="stat-value">{{ $barangStokMinimum->count() }}</p>
        <span class="stat-label">Barang perlu restock</span>
    </div>
</div>

@if($barangStokMinimum->count() > 0)
    <div class="section">
        <h2>Barang Stok Minimum</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Stok Saat Ini</th>
                    <th>Stok Minimum</th>
                    <th>Kategori</th>
                </tr>
            </thead>
            <tbody>
                @foreach($barangStokMinimum as $barang)
                    <tr class="table-warning">
                        <td>{{ $barang->kode_barang }}</td>
                        <td>{{ $barang->nama_barang }}</td>
                        <td><strong>{{ $barang->stok }}</strong></td>
                        <td>{{ $barang->stok_minimum }}</td>
                        <td>{{ $barang->category->name }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@endsection