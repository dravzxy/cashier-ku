@extends('layouts.app')

@section('title', 'Data Member - Kasir-ku')

@section('content')
<div class="section-header">
    <h1>Data Member</h1>
    <a href="{{ route('admin.members.create') }}" class="btn btn-primary">Tambah Member</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>Nama Member</th>
            <th>No. Telepon</th>
            <th>Alamat</th>
            <th>Terdaftar</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($members as $member)
            <tr>
                <td>{{ $member->nama_member }}</td>
                <td>{{ $member->no_telepon }}</td>
                <td>{{ $member->alamat }}</td>
                <td>{{ $member->created_at->format('d M Y') }}</td>
                <td>
                    <a href="{{ route('admin.members.edit', $member) }}" class="btn btn-sm btn-secondary">Edit</a>
                    <form method="POST" action="{{ route('admin.members.destroy', $member) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada data member</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="d-flex justify-content-end mt-3">
    {{ $members->links('pagination::bootstrap-5') }}
</div>
@endsection