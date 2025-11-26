<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Discount;
use App\Models\Member;
use App\Models\StockNotification;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    public function create()
    {
        $barangs = Barang::all();
        return view('kasir.transaction', compact('barangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.barang_id' => 'required|exists:barangs,id',
            'items.*.jumlah' => 'required|integer|min:1',
            'member_id' => 'nullable|exists:members,id',
            'metode_pembayaran' => 'required|in:tunai,debit,qris,transfer_bank',
            'jumlah_uang' => 'nullable|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $totalHarga = 0;
            $items = [];

            foreach ($request->items as $item) {
                $barang = Barang::findOrFail($item['barang_id']);
                if ($barang->stok < $item['jumlah']) {
                    return back()->withErrors(['error' => 'Stok ' . $barang->nama_barang . ' tidak cukup.']);
                }
                $subtotal = $barang->harga * $item['jumlah'];
                $totalHarga += $subtotal;
                $items[] = [
                    'barang_id' => $item['barang_id'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $barang->harga,
                    'subtotal' => $subtotal,
                ];
            }

            $diskon = 0;
            if ($request->member_id) {
                $member = Member::findOrFail($request->member_id);
                $discountRule = Discount::where('min_pembelian', '<=', $totalHarga)
                    ->orderBy('persentase', 'desc')
                    ->first();

                if ($discountRule) {
                    $diskon = ($totalHarga * $discountRule->persentase) / 100;
                }
            }

            $totalBayar = $totalHarga - $diskon;

            $transaction = Transaction::create([
                'no_transaksi' => Transaction::generateNoTransaksi(),
                'user_id' => Auth::id(),
                'member_id' => $request->member_id,
                'total_harga' => $totalHarga,
                'diskon' => $diskon,
                'total_bayar' => $totalBayar,
                'metode_pembayaran' => $request->metode_pembayaran,
                'jumlah_uang' => $request->jumlah_uang,
                'kembalian' => $request->metode_pembayaran === 'tunai' ? ($request->jumlah_uang - $totalBayar) : 0,
            ]);

            foreach ($items as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'barang_id' => $item['barang_id'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal' => $item['subtotal'],
                ]);

                $barang = Barang::find($item['barang_id']);
                $barang->decrement('stok', $item['jumlah']);

                if ($barang->isStokMinimum()) {
                    StockNotification::updateOrCreate(
                        ['barang_id' => $barang->id],
                        [
                            'stok_saat_ini' => $barang->stok,
                            'stok_minimum' => $barang->stok_minimum,
                            'status' => 'active',
                        ]
                    );
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'transaction_id' => $transaction->id,
                'no_transaksi' => $transaction->no_transaksi,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function history()
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('kasir.transaction-history', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        if ($transaction->user_id != Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        return view('kasir.transaction-detail', compact('transaction'));
    }

    public function printInvoice(Transaction $transaction)
    {
        if ($transaction->user_id != Auth::id() && !Auth::user()->isAdmin()) {
            abort(403);
        }

        $pdf = Pdf::loadView('pdf.invoice', compact('transaction'));
        return $pdf->stream('invoice-' . $transaction->no_transaksi . '.pdf');
    }
}