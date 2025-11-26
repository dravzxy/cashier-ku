<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiscountController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('barang', BarangController::class);
        Route::get('/barang/search', [BarangController::class, 'search'])->name('barang.search');
        
        Route::resource('users', UserController::class);
        
        Route::resource('members', MemberController::class);
        
        Route::resource('discounts', DiscountController::class);
        
        Route::get('/reports/stock', [ReportController::class, 'stockReport'])->name('report.stock');
        Route::post('/reports/stock/filter', [ReportController::class, 'stockReportFilter'])->name('report.stock.filter');
        Route::get('/reports/stock/print', [ReportController::class, 'printStockReport'])->name('report.stock.print');
        
        Route::get('/reports/sales', [ReportController::class, 'salesReportAdmin'])->name('report.sales');
        Route::post('/reports/sales/filter', [ReportController::class, 'salesReportFilter'])->name('report.sales.filter');
        Route::get('/reports/sales/print', [ReportController::class, 'printSalesReport'])->name('report.sales.print');
    });

    Route::middleware(['kasir'])->prefix('kasir')->name('kasir.')->group(function () {
        Route::get('/transaksi/buat', [TransactionController::class, 'create'])->name('transaction.create');
        Route::post('/transaksi/simpan', [TransactionController::class, 'store'])->name('transaction.store');
        Route::get('/transaksi/riwayat', [TransactionController::class, 'history'])->name('transaction.history');
        Route::get('/transaksi/{transaction}', [TransactionController::class, 'show'])->name('transaction.show');
        Route::get('/transaksi/{transaction}/invoice', [TransactionController::class, 'printInvoice'])->name('transaction.invoice');
        
        Route::get('/member/baru', [MemberController::class, 'create'])->name('member.create');
        Route::post('/member/simpan', [MemberController::class, 'createFromKasir'])->name('member.store');
        Route::get('/member/cari', [MemberController::class, 'searchByPhone'])->name('member.search');
        
        Route::get('/reports/sales', [ReportController::class, 'salesReportKasir'])->name('report.sales');
        Route::post('/reports/sales/filter', [ReportController::class, 'salesReportKasirFilter'])->name('report.sales.filter');
        Route::get('/reports/sales/print', [ReportController::class, 'printSalesReportKasir'])->name('report.sales.print');
    });
});