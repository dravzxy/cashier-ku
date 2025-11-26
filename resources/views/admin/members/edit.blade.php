@extends('layouts.app')

@section('title', 'Edit Member - Kasir-ku')

@section('content')
<div class="section-header">
    <h1>Edit Member</h1>
</div>

<form method="POST" action="{{ route('admin.members.update', $member) }}" class="form-container">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Nama Member</label>
        <input type="text" name="nama_member" value="{{ old('nama_member', $member->nama_member) }}"  class="form-control">
    </div>

    <div class="form-group">
        <label>No. Telepon</label>
        <input type="text" name="no_telepon" value="{{ old('no_telepon', $member->no_telepon) }}"  class="form-control">
    </div>

    <div class="form-group">
        <label>Alamat</label>
        <textarea name="alamat"  class="form-control">{{ old('alamat', $member->alamat) }}</textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.members.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection