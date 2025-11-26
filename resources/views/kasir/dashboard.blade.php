@extends('layouts.app')

@section('title', 'Dashboard Kasir - Kasir-ku')

@section('content')
<div class="dashboard-kasir">
    <div class="welcome-section">
        <h1>Selamat datang, {{ Auth::user()->name }}</h1>
        <p>Kelola transaksi penjualan Anda dengan mudah</p>
    </div>

    <div class="quick-actions">
        <a href="{{ route('kasir.transaction.create') }}" class="action-btn primary">
            <span class="icon">+</span>
            Buat Transaksi Baru
        </a>
        <a href="{{ route('kasir.transaction.history') }}" class="action-btn secondary">
            <span class="icon">📋</span>
            Riwayat Transaksi
        </a>
        <a href="{{ route('kasir.report.sales') }}" class="action-btn secondary">
            <span class="icon">📊</span>
            Laporan Penjualan
        </a>
    </div>

    <div class="stat-container">
        <div class="stat-card">
            <h3>Total Transaksi</h3>
            <p class="stat-value">{{ $totalTransaksiKasir }}</p>
            <span class="stat-label">Hari ini</span>
        </div>

        <div class="stat-card">
            <h3>Penjualan Hari Ini</h3>
            <p class="stat-value">Rp {{ number_format($penjualanHariIni, 0, ',', '.') }}</p>
            <span class="stat-label">Total</span>
        </div>
    </div>
</div>
@endsection