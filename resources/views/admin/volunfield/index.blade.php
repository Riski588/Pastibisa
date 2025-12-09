@extends('templates.app')

@section('content')
<div class="container my-3">
    @if (Session::get('success'))
    <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif

    <div class="d-flex justify-content-end">
        <a href="{{ route('admin.volunfields.create') }}" class="btn btn-success">Tambah Data</a>
    </div>

    <h5 class="mt-3">Data bidang relawan</h5>

    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($volunfields as $key => $item)
            <tr>
                <td>{{ $key+1 }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->desc }}</td>
                <td>
                    <a href="{{ route('admin.volunfields.edit', $item->id) }}" class="btn btn-secondary me-2">Edit</a>
                    <form action="{{ route('admin.volunfields.delete', $item->id) }}" method="POST" class="d-inline">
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