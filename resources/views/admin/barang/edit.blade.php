@extends('layouts.app')

@section('title', 'Edit Barang - Kasir-ku')

@section('content')
<div class="section-header">
    <h1>Edit Barang</h1>
</div>

<form method="POST" action="{{ route('admin.barang.update', $barang) }}" class="form-container">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Kode Barang</label>
        <input type="text" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang) }}"  class="form-control">
    </div>

    <div class="form-group">
        <label>Nama Barang</label>
        <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}"  class="form-control">
    </div>

    <div class="form-group p-3 border rounded bg-light">
        <label class="font-weight-bold">Kategori</label>
        
        <select name="category_id" id="select-kategori" class="form-control mb-2">
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" 
                {{ (old('category_id', $barang->category_id)== $category->id) ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <div class="text-center text-muted mb-2">- ATAU -</div>

        <input type="text" name="new_category" id="input-kategori-baru" 
               class="form-control" 
               placeholder="Tambahkan kategori baru"
               value="{{ old('new_category') }}">
        <small class="text-muted">Jika diisi, pilihan di atas akan diabaikan.</small>
    </div>
    
    <div class="form-row mt-3">
        <div class="form-group">
            <label>Harga</label>
            <input type="number" name="harga" value="{{ old('harga', $barang->harga) }}" step="0.01"  class="form-control">
        </div>

        <div class="form-group">
            <label>Stok</label>
            <input type="number" name="stok" value="{{ old('stok', $barang->stok) }}"  class="form-control">
        </div>

        <div class="form-group">
            <label>Stok Minimum</label>
            <input type="number" name="stok_minimum" value="{{ old('stok_minimum', $barang->stok_minimum) }}"  class="form-control">
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>

<script>
    document.getElementById('input-kategori-baru').addEventListener('input', function() {
        const select = document.getElementById('select-kategori');
        if(this.value.length > 0) {
            select.value = "";
            select.disabled = true;
        } else {
            select.disabled = false;
        }
    });
</script>
@endsection