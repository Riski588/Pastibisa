@extends('templates.app')

@section('content')
<div class="container my-3">
    @if (Session::get('success'))
    <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif

    <div class="d-flex justify-content-end">
        <a href="{{ route('admin.users.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
        <a href="{{ route('admin.users.create') }}" class="btn btn-success">Tambah Data</a>
    </div>

    <h5 class="mt-3">Data Anggota</h5>
    @php
    $roleColors = ['admin' => 'danger','volunteer' => 'primary','user' => 'success'];
    @endphp

    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $key => $item)
            <tr>
                <td>{{ $key+1 }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->email }}</td>
                <td>
                    <span class="badge bg-{{ $roleColors[$item->role] ?? 'secondary' }}">
                        {{ ucfirst($item->role) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.users.edit', $item->id) }}" class="btn btn-secondary me-2">Edit</a>
                    <form action="{{ route('admin.users.delete', $item->id) }}" method="POST" class="d-inline">
                        @csrf 
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection