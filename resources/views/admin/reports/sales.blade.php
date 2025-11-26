@extends('layouts.app')

@section('title', 'Laporan Penjualan - Kasir-ku')

@section('content')
<div class="section-header">
    <h1>Laporan Penjualan</h1>
</div>

<form method="GET" action="{{ route('admin.report.sales') }}" class="filter-section">

    <div class="filter-row">
        <div class="form-group">
            <label>Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" class="form-control" value="{{ request('tanggal_mulai') }}">
        </div>

        <div class="form-group">
            <label>Tanggal Akhir</label>
            <input type="date" name="tanggal_akhir" class="form-control" value="{{ request('tanggal_akhir') }}">
        </div>

        <div class="form-group">
            <label>Metode Pembayaran</label>
            <select name="metode_pembayaran" class="form-control">
                <option value="">-- Semua Metode --</option>
                <option value="tunai" {{ request('metode_pembayaran') == 'tunai' ? 'selected' : '' }}>Tunai</option>
                <option value="debit" {{ request('metode_pembayaran') == 'debit' ? 'selected' : '' }}>Debit</option>
                <option value="qris" {{ request('metode_pembayaran') == 'qris' ? 'selected' : '' }}>Qris</option>
                <option value="transfer_bank" {{ request('metode_pembayaran') == 'transfer_bank' ? 'selected' : '' }}>Transfer Bank</option>
            </select>
        </div>

        <div class="form-group">
            <label>Kasir</label>
            <select name="user_id" class="form-control">
                <option value="">-- Semua Kasir --</option>
                @foreach($kasirs as $kasir)
                    <option value="{{ $kasir->id }}"{{ request('user_id') == $kasir->id ? 'selected' : '' }}>
                        {{ $kasir->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-info mr-2">
            <i class="fas fa-search"></i> Tampilkan
        </button>

        <button type="submit" formaction="{{ route('admin.report.sales.print') }}" class="btn btn-primary">
            <i class="fas fa-print"></i> Cetak PDF
        </button>
    </div>
</form>

<table class="table">
    <thead>
        <tr>
            <th>No. Transaksi</th>
            <th>Kasir</th>
            <th>Member</th>
            <th>Total Harga</th>
            <th>Diskon</th>
            <th>Total Bayar</th>
            <th>Metode</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @forelse($transactions as $transaction)
            <tr>
                <td>{{ $transaction->no_transaksi }}</td>
                <td>{{ $transaction->user->name }}</td>
                <td>{{ $transaction->member->nama_member ?? 'Non-Member' }}</td>
                <td>Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($transaction->diskon, 0, ',', '.') }}</td>
                <td><strong>Rp {{ number_format($transaction->total_bayar, 0, ',', '.') }}</strong></td>
                <td>{{ ucfirst($transaction->metode_pembayaran) }}</td>
                <td>{{ $transaction->created_at->format('d M Y H:i') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center">Tidak ada data penjualan</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection