<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function stockReport(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $categories = DB::table('categories')->select('id', 'name')->get();
        $query = Barang::with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('nama_barang')) {
            $query->where('nama_barang', 'like', '%' . $request->nama_barang . '%');
        }

        $barangs = $query->get();

        return view('admin.reports.stock', compact('barangs', 'categories'));
    }

    public function stockReportFilter(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $query = Barang::with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('nama_barang')) {
            $query->where('nama_barang', 'like', '%' . $request->nama_barang . '%');
        }

        $barangs = $query->get();

        return view('admin.reports.stock-filtered', compact('barangs'));
    }

    public function printStockReport(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $query = Barang::with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('nama_barang')) {
            $query->where('nama_barang', 'like', '%' . $request->nama_barang . '%');
        }

        $barangs = $query->get();
        $filters = [
            'category' => $request->category_id ? DB::table('categories')->find($request->category_id)->name : 'Semua',
            'nama_barang' => $request->nama_barang ?? 'Semua',
        ];

        $pdf = Pdf::loadView('pdf.stock-report', compact('barangs', 'filters'));
        return $pdf->download('laporan-stok-' . date('Y-m-d') . '.pdf');
    }

    public function salesReportAdmin(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $metodes = ['tunai', 'debit', 'qris', 'transfer_bank'];
        $kasirs = DB::table('users')->where('role', 'kasir')->select('id', 'name')->get();
        $query = Transaction::with('user', 'member');

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('created_at', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('metode_pembayaran')) {
            $query->where('metode_pembayaran', $request->metode_pembayaran);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $transactions = $query->latest()->get();

        return view('admin.reports.sales', compact('transactions', 'kasirs', 'metodes'));
    }

    public function salesReportFilter(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $query = Transaction::with('user', 'member');

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('created_at', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('metode_pembayaran')) {
            $query->where('metode_pembayaran', $request->metode_pembayaran);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $transactions = $query->get();

        return view('admin.reports.sales-filtered', compact('transactions'));
    }

    public function printSalesReport(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $query = Transaction::with('user', 'member');

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('created_at', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('metode_pembayaran')) {
            $query->where('metode_pembayaran', $request->metode_pembayaran);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $transactions = $query->get();

        $filters = [
            'tanggal_mulai' => $request->tanggal_mulai ?? 'Semua',
            'tanggal_akhir' => $request->tanggal_akhir ?? 'Semua',
            'metode' => $request->metode_pembayaran ?? 'Semua',
            'kasir' => $request->user_id ? DB::table('users')->find($request->user_id)->name : 'Semua',
        ];

        $pdf = Pdf::loadView('pdf.sales-report', compact('transactions', 'filters'));
        return $pdf->download('laporan-penjualan-' . date('Y-m-d') . '.pdf');
    }

    public function salesReportKasir(Request $request)
    {
        $query = Transaction::where('user_id', Auth::id())->with('member');

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('created_at', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('metode_pembayaran')) {
            $query->where('metode_pembayaran', $request->metode_pembayaran);
        }

        $transactions = $query->latest()->get();

        return view('kasir.reports.sales', compact('transactions'));
    }

    public function salesReportKasirFilter(Request $request)
    {
        $query = Transaction::where('user_id', Auth::id())->with('member');

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('created_at', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('metode_pembayaran')) {
            $query->where('metode_pembayaran', $request->metode_pembayaran);
        }

        $transactions = $query->get();

        return view('kasir.reports.sales-filtered', compact('transactions'));
    }

    public function printSalesReportKasir(Request $request)
    {
        $query = Transaction::where('user_id', Auth::id())->with('member');

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('created_at', '<=', $request->tanggal_akhir);
        }

        if ($request->filled('metode_pembayaran')) {
            $query->where('metode_pembayaran', $request->metode_pembayaran);
        }

        $transactions = $query->get();

        $filters = [
            'tanggal_mulai' => $request->tanggal_mulai ?? 'Semua',
            'tanggal_akhir' => $request->tanggal_akhir ?? 'Semua',
            'metode' => $request->metode_pembayaran ?? 'Semua',
        ];

        $pdf = Pdf::loadView('pdf.sales-report-kasir', compact('transactions', 'filters'));
        return $pdf->download('laporan-penjualan-' . date('Y-m-d') . '.pdf');
    }
}