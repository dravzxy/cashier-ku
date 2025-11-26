<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Barang</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 1cm;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            font-size: 12px;
            line-height: 1.4;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .text-bold { font-weight: bold; }
        .text-uppercase { text-transform: uppercase; }

        .header-container {
            width: 100%;
            margin-bottom: 20px;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 10px;
        }
        
        .header-table {
            width: 100%;
        }

        .store-info h1 {
            margin: 0;
            color: #2c3e50;
            font-size: 24px;
            letter-spacing: 1px;
        }

        .store-info p {
            margin: 2px 0;
            color: #7f8c8d;
            font-size: 14px;
        }

        .meta-info {
            text-align: right;
            font-size: 11px;
        }

        .meta-info table {
            float: right;
            width: auto;
        }
        
        .meta-info td {
            padding: 2px 5px;
            text-align: right;
            color: #555;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 11px;
        }

        .data-table th {
            background-color: #2c3e50;
            color: #ffffff;
            padding: 10px;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 0.5px;
            border: 1px solid #2c3e50;
        }

        .data-table td {
            padding: 8px 10px;
            border: 1px solid #bdc3c7;
            vertical-align: middle;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #ecf0f1;
        }

        .data-table tbody tr.warning {
            background-color: #fff3cd !important;
        }

        .text-danger { color: #c0392b; }
        .text-success { color: #27ae60; }

        .summary-container {
            margin-top: 20px;
            page-break-inside: avoid;
        }

        .summary-table {
            width: 40%;
            float: right;
            border-collapse: collapse;
            font-size: 12px;
        }

        .summary-table td {
            padding: 5px 10px;
            border-bottom: 1px solid #eee;
        }

        .summary-table .label {
            font-weight: bold;
            color: #2c3e50;
        }

        .summary-table .value {
            text-align: right;
        }

        .grand-total {
            background-color: #2c3e50;
            color: white;
            font-weight: bold;
            font-size: 14px;
        }

        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 9px;
            color: #95a5a6;
            border-top: 1px solid #eee;
            padding-top: 5px;
        }
    </style>
</head>
<body>

    <div class="header-container">
        <table class="header-table">
            <tr>
                <td width="50%" class="store-info">
                    <h1>RAJEN-STORE</h1>
                    <p class="text-uppercase">Laporan Stok Barang</p>
                </td>
                <td width="50%" class="meta-info">
                    <table>
                        <tr>
                            <td class="text-bold">Kategori:</td>
                            <td>{{ $filters['category'] ?? 'Semua Kategori' }}</td>
                        </tr>
                        <tr>
                            <td class="text-bold">Item:</td>
                            <td>{{ $filters['nama_barang'] ?? 'Semua Item' }}</td>
                        </tr>
                        <tr>
                            <td class="text-bold">Dicetak:</td>
                            <td>{{ now()->format('d M Y H:i') }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="15%">Kode Barang</th>
                <th width="25%">Nama Barang</th>
                <th width="15%">Kategori</th>
                <th width="15%" class="text-right">Harga Satuan</th>
                <th width="8%" class="text-center">Stok</th>
                <th width="8%" class="text-center">Min. Stok</th>
                <th width="9%" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barangs as $key => $barang)
                <tr class="{{ $barang->isStokMinimum() ? 'warning' : '' }}">
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td><span class="text-bold">{{ $barang->kode_barang }}</span></td>
                    <td>{{ $barang->nama_barang }}</td>
                    <td>{{ $barang->category->name }}</td>
                    <td class="text-right">Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                    <td class="text-center text-bold">{{ $barang->stok }}</td>
                    <td class="text-center">{{ $barang->stok_minimum }}</td>
                    <td class="text-center">
                        @if($barang->isStokMinimum())
                            <span class="text-danger text-bold">MINIMUM</span>
                        @else
                            <span class="text-success">NORMAL</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 20px;">
                        <em>Tidak ada data barang yang ditemukan.</em>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary-container">
        <table class="summary-table">
            <tr>
                <td class="label">Total Item Barang</td>
                <td class="value">{{ $barangs->count() }} Item</td>
            </tr>
            <tr>
                <td class="label">Total Stok Fisik</td>
                <td class="value">{{ number_format($barangs->sum('stok'), 0, ',', '.') }} Unit</td>
            </tr>
            <tr>
                <td class="label">Item Stok Kritis (Minimum)</td>
                <td class="value" style="color: #c0392b;">{{ $barangs->filter(fn($b) => $b->isStokMinimum())->count() }} Item</td>
            </tr>
            <tr class="grand-total">
                <td style="padding: 10px;">TOTAL NILAI ASET</td>
                <td style="padding: 10px;" class="value">Rp {{ number_format($barangs->sum(fn($b) => $b->harga * $b->stok), 0, ',', '.') }}</td>
            </tr>
        </table>
        <div style="clear: both;"></div>
    </div>

    <div class="footer">
        <p>Dokumen ini dicetak otomatis oleh sistem RAJEN-STORE pada {{ now()->format('d/m/Y') }}. Halaman ini sah tanpa tanda tangan basah.</p>
    </div>

</body>
</html>