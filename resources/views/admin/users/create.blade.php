@extends('layouts.app')

@section('title', 'Tambah User - Kasir-ku')

@section('content')
<div class="section-header">
    <h1>Tambah User</h1>
</div>

<form method="POST" action="{{ route('admin.users.store') }}" class="form-container">
    @csrf

    <div class="form-group">
        <label>Nama</label>
        <input type="text" name="name" value="{{ old('name') }}" class="form-control">
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control">
    </div>

    <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" class="form-control">
    </div>

    <div class="form-group">
        <label>Role</label>
        <select name="role"  class="form-control">
            <option value="">-- Pilih Role --</option>
            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="kasir" {{ old('role') === 'kasir' ? 'selected' : '' }}>Kasir</option>
        </select>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection