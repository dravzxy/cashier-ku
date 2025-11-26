@extends('layouts.app')

@section('title', 'Data Barang - Kasir-ku')

@section('content')
<div class="section-header">
    <h1>Data Barang</h1>
    <a href="{{ route('admin.barang.create') }}" class="btn btn-primary">Tambah Barang</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Min Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($barangs as $barang)
            <tr class="{{ $barang->isStokMinimum() ? 'table-warning' : '' }}">
                <td>{{ $barang->kode_barang }}</td>
                <td>{{ $barang->nama_barang }}</td>
                <td>{{ $barang->category->name }}</td>
                <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                <td><strong>{{ $barang->stok }}</strong></td>
                <td>{{ $barang->stok_minimum }}</td>
                <td>
                    <a href="{{ route('admin.barang.edit', $barang) }}" class="btn btn-sm btn-secondary">Edit</a>
                    <form method="POST" action="{{ route('admin.barang.destroy', $barang) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada data barang</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="d-flex justify-content-end mt-3">
    {{ $barangs->links('pagination::bootstrap-5') }}
</div>
@endsection