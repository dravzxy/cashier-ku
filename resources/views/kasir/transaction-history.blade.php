@extends('layouts.app')

@section('title', 'Riwayat Transaksi - Kasir-ku')

@section('content')
<div class="section-header">
    <h1>Riwayat Transaksi</h1>
</div>

<table class="table">
    <thead>
        <tr>
            <th>No. Transaksi</th>
            <th>Member</th>
            <th>Total</th>
            <th>Diskon</th>
            <th>Bayar</th>
            <th>Metode</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($transactions as $transaction)
            <tr>
                <td>{{ $transaction->no_transaksi }}</td>
                <td>{{ $transaction->member->nama_member ?? 'Non-Member' }}</td>
                <td>Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($transaction->diskon, 0, ',', '.') }}</td>
                <td><strong>Rp {{ number_format($transaction->total_bayar, 0, ',', '.') }}</strong></td>
                <td>{{ ucfirst($transaction->metode_pembayaran) }}</td>
                <td>{{ $transaction->created_at->format('d M Y H:i') }}</td>
                <td>
                    <a href="{{ route('kasir.transaction.show', $transaction) }}" class="btn btn-sm btn-secondary">Detail</a>
                    <a href="{{ route('kasir.transaction.invoice', $transaction) }}" class="btn btn-sm btn-primary">Invoice</a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center">Tidak ada riwayat transaksi</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="d-flex justify-content-end mt-3">
    {{ $transactions->links('pagination::bootstrap-5') }}
</div>
@endsection