@extends('layouts.app')

@section('title', 'Edit User - Kasir-ku')

@section('content')
<div class="section-header">
    <h1>Edit User</h1>
</div>

<form method="POST" action="{{ route('admin.users.update', $user) }}" class="form-container">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Nama</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}"  class="form-control">
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}"  class="form-control">
    </div>

    <div class="form-group">
        <label>Password (Kosongkan jika tidak ingin mengubah)</label>
        <input type="password" name="password" class="form-control">
    </div>

    <div class="form-group">
        <label>Role</label>
        <select name="role"  class="form-control">
            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="kasir" {{ old('role', $user->role) === 'kasir' ? 'selected' : '' }}>Kasir</option>
        </select>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection