@extends('layouts.app')

@section('title', 'Tambah Member - Kasir-ku')

@section('content')
<div class="section-header">
    <h1>Tambah Member</h1>
</div>

<form method="POST" action="{{ route('admin.members.store') }}" class="form-container">
    @csrf

    <div class="form-group">
        <label>Nama Member</label>
        <input type="text" name="nama_member" value="{{ old('nama_member') }}"  class="form-control">
    </div>

    <div class="form-group">
        <label>No. Telepon</label>
        <input type="text" name="no_telepon" value="{{ old('no_telepon') }}"  class="form-control">
    </div>

    <div class="form-group">
        <label>Alamat</label>
        <textarea name="alamat"  class="form-control">{{ old('alamat') }}</textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.members.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection