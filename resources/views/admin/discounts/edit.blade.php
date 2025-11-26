@extends('layouts.app')

@section('title', 'Edit Diskon - Kasir-ku')

@section('content')
<div class="section-header">
    <h1>Edit Diskon</h1>
</div>

<form method="POST" action="{{ route('admin.discounts.update', $discount) }}" class="form-container">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Nama Diskon</label>
        <input type="text" name="nama_diskon" value="{{ old('nama_diskon', $discount->nama_diskon) }}"  class="form-control">
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Persentase (%)</label>
            <input type="number" name="persentase" value="{{ old('persentase', $discount->persentase) }}" step="0.01" min="0" max="100"  class="form-control">
        </div>

        <div class="form-group">
            <label>Minimum Pembelian (Rp)</label>
            <input type="number" name="min_pembelian" value="{{ old('min_pembelian', $discount->min_pembelian) }}" step="0.01" min="0"  class="form-control">
        </div>
    </div>

    <div class="form-group">
        <label>Tipe Diskon</label>
        <div class="checkbox-group">
            <label class="checkbox-label">
                <input type="checkbox" name="is_global" value="1" {{ old('is_global', $discount->is_global) ? 'checked' : '' }}>
                Diskon Global (Berlaku untuk semua kategori)
            </label>
        </div>
    </div>

    <div class="form-group">
        <label>Kategori (Jika bukan Global)</label>
        <select name="category_id" class="form-control">
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $discount->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.discounts.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection