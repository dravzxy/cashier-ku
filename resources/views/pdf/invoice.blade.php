<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $transaction->no_transaksi }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 28px; }
        .header p { margin: 5px 0; }
        .content { margin: 20px 0; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        table th, table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        table th { background-color: #f5f5f5; }
        .section-title { font-weight: bold; margin-top: 20px; margin-bottom: 10px; }
        .summary { width: 100%; margin-top: 20px; }
        .summary-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #ddd; }
        .summary-row.total { font-weight: bold; font-size: 16px; border-top: 2px solid #333; }
        .footer { text-align: center; margin-top: 30px; font-size: 12px; color: #666; }
        .info-row { display: flex; justify-content: space-between; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>RAJEN-STORE</h1>
        <p>Toko Retail Terpercaya</p>
        <p style="font-size: 12px;">Jl. Merdeka No. 1 | Telp: (021) 1234-5678</p>
    </div>

    <div class="content">
        <div class="section-title">BUKTI PEMBELIAN</div>
        
        <div class="info-row">
            <div>
                <p><strong>No. Invoice:</strong> {{ $transaction->no_transaksi }}</p>
                <p><strong>Tanggal:</strong> {{ $transaction->created_at->format('d M Y H:i:s') }}</p>
            </div>
            <div>
                <p><strong>Kasir:</strong> {{ $transaction->user->name }}</p>
                <p><strong>Metode Pembayaran:</strong> {{ ucfirst($transaction->metode_pembayaran) }}</p>
            </div>
        </div>

        @if($transaction->member)
            <p><strong>Member:</strong> {{ $transaction->member->nama_member }} ({{ $transaction->member->no_telepon }})</p>
        @else
            <p><strong>Pelanggan:</strong> Non-Member</p>
        @endif

        <table>
            <thead>
                <tr>
                    <th>Deskripsi</th>
                    <th style="text-align: center;">Qty</th>
                    <th style="text-align: right;">Harga Satuan</th>
                    <th style="text-align: right;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaction->transactionDetails as $detail)
                    <tr>
                        <td>{{ $detail->barang->nama_barang }}</td>
                        <td style="text-align: center;">{{ $detail->jumlah }}</td>
                        <td style="text-align: right;">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                        <td style="text-align: right;">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary">
            <div class="summary-row">
                <span>Subtotal:</span>
                <span>Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</span>
            </div>
            @if($transaction->diskon > 0)
                <div class="summary-row">
                    <span>Diskon:</span>
                    <span>-Rp {{ number_format($transaction->diskon, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="summary-row total">
                <span>TOTAL BAYAR:</span>
                <span>Rp {{ number_format($transaction->total_bayar, 0, ',', '.') }}</span>
            </div>

            @if($transaction->metode_pembayaran === 'tunai')
                <div class="summary-row">
                    <span>Jumlah Uang:</span>
                    <span>Rp {{ number_format($transaction->jumlah_uang, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row">
                    <span>Kembalian:</span>
                    <span>Rp {{ number_format($transaction->kembalian, 0, ',', '.') }}</span>
                </div>
            @endif
        </div>
    </div>

    <div class="footer">
        <p>Terima kasih telah berbelanja di RAJEN-STORE</p>
        <p>Dicetak pada: {{ now()->format('d M Y H:i:s') }}</p>
        <p>Semoga berkenan, sampai jumpa kembali!</p>
    </div>
</body>
</html>