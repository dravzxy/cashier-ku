@extends('layouts.app')

@section('title', 'Manajemen Diskon - Kasir-ku')

@section('content')
<div class="section-header">
    <h1>Manajemen Diskon</h1>
    <a href="{{ route('admin.discounts.create') }}" class="btn btn-primary">Tambah Diskon</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>Nama Diskon</th>
            <th>Persentase</th>
            <th>Min. Pembelian</th>
            <th>Kategori</th>
            <th>Tipe</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($discounts as $discount)
            <tr>
                <td>{{ $discount->nama_diskon }}</td>
                <td>{{ $discount->persentase }}%</td>
                <td>Rp {{ number_format($discount->min_pembelian, 0, ',', '.') }}</td>
                <td>{{ $discount->category->name ?? 'Global' }}</td>
                <td>
                    <span class="badge {{ $discount->is_global ? 'badge-primary' : 'badge-secondary' }}">
                        {{ $discount->is_global ? 'Global' : 'Kategori' }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.discounts.edit', $discount) }}" class="btn btn-sm btn-secondary">Edit</a>
                    <form method="POST" action="{{ route('admin.discounts.destroy', $discount) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada data diskon</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="d-flex justify-content-end mt-3">
    {{ $discounts->links('pagination::bootstrap-5') }}
</div>
@endsection