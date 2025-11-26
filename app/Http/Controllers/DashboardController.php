<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Member;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $totalPenjualan = Transaction::sum('total_bayar');
            $totalTransaksi = Transaction::count();
            $totalBarang = Barang::count();
            $totalMember = Member::count();
            $barangStokMinimum = Barang::whereRaw('stok <= stok_minimum')->get();

            $penjualanHariIni = Transaction::whereDate('created_at', date('Y-m-d'))
                ->sum('total_bayar');

            $barangTerlaris = DB::table('transaction_details')
                ->join('barangs', 'transaction_details.barang_id', '=', 'barangs.id')
                ->select('barang_id', DB::raw('SUM(jumlah) as total_terjual'))
                ->groupBy('barang_id','barangs.nama_barang')
                ->orderBy('total_terjual', 'desc')
                ->limit(5)
                ->get();

            return view('admin.dashboard', [
                'totalPenjualan' => $totalPenjualan,
                'totalTransaksi' => $totalTransaksi,
                'totalBarang' => $totalBarang,
                'totalMember' => $totalMember,
                'penjualanHariIni' => $penjualanHariIni,
                'barangStokMinimum' => $barangStokMinimum,
                'barangTerlaris' => $barangTerlaris,
            ]);
        } else {
            $totalTransaksiKasir = Transaction::where('user_id', $user->id)
                ->whereDate('created_at', date('Y-m-d'))
                ->count();

            $penjualanHariIni = Transaction::where('user_id', $user->id)
                ->whereDate('created_at', date('Y-m-d'))
                ->sum('total_bayar');

            return view('kasir.dashboard', [
                'totalTransaksiKasir' => $totalTransaksiKasir,
                'penjualanHariIni' => $penjualanHariIni,
            ]);
        }
    }
}