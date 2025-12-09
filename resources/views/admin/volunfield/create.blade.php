@extends('templates.app')

@section('content')
<div class="w-75 d-block mx-auto my-5 p-4">
    <div class="card">
        <div class="m-3 form-label">Bidang Relawan</div>
    </div>
    <div class="card mt-4">
        <div class="card-body">
            <form action="{{ route('admin.volunfields.store') }}" method="POST">
                @csrf
                <h5 class="card-title text-center">Buat Data Bidang Relawan</h5>
                <div class="mb-3">
                    <label for="name" class="form-label">Name :</label>
                    <input type="text" class="form-control @error('name') is-invalid
            @enderror" id="name" name="name">
                    @error('name')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="desc" class="form-label">Deskripsi :</label>
                    <textarea class="form-control @error('desc') is-invalid
            @enderror" id="desc" name="desc"></textarea>
                    @error('desc')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">Buat</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection