@extends('layouts.app')

@section('title', 'Detail Transaksi - Kasir-ku')

@section('content')
<div class="section-header">
    <h1>Detail Transaksi: {{ $transaction->no_transaksi }}</h1>
    <a href="{{ route('kasir.transaction.invoice', $transaction) }}" class="btn btn-primary">Cetak Invoice</a>
</div>

<div class="detail-container">
    <div class="detail-section">
        <h2>Informasi Transaksi</h2>
        <table class="table-detail">
            <tr>
                <td><strong>No. Transaksi:</strong></td>
                <td>{{ $transaction->no_transaksi }}</td>
            </tr>
            <tr>
                <td><strong>Member:</strong></td>
                <td>{{ $transaction->member->nama_member ?? 'Non-Member' }}</td>
            </tr>
            <tr>
                <td><strong>Metode Pembayaran:</strong></td>
                <td>{{ ucfirst($transaction->metode_pembayaran) }}</td>
            </tr>
            <tr>
                <td><strong>Tanggal:</strong></td>
                <td>{{ $transaction->created_at->format('d M Y H:i:s') }}</td>
            </tr>
        </table>
    </div>

    <div class="detail-section">
        <h2>Detail Barang</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Qty</th>
                    <th>Harga Satuan</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaction->transactionDetails as $detail)
                    <tr>
                        <td>{{ $detail->barang->nama_barang }}</td>
                        <td>{{ $detail->jumlah }}</td>
                        <td>Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="summary-section">
        <table class="table-summary">
            <tr>
                <td>Total Harga:</td>
                <td>Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Diskon:</td>
                <td>-Rp {{ number_format($transaction->diskon, 0, ',', '.') }}</td>
            </tr>
            <tr class="summary-total">
                <td><strong>Total Bayar:</strong></td>
                <td><strong>Rp {{ number_format($transaction->total_bayar, 0, ',', '.') }}</strong></td>
            </tr>
            @if($transaction->metode_pembayaran === 'tunai')
                <tr>
                    <td>Jumlah Uang:</td>
                    <td>Rp {{ number_format($transaction->jumlah_uang, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Kembalian:</td>
                    <td>Rp {{ number_format($transaction->kembalian, 0, ',', '.') }}</td>
                </tr>
            @endif
        </table>
    </div>
</div>

<div style="margin-top: 20px;">
    <a href="{{ route('kasir.transaction.history') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection