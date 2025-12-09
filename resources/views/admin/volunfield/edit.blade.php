@extends('templates.app')

@section('content')
<div class="w-75 d-block mx-auto my-5 p-4">
    <div class="card">
        <div class="m-3 form-label">Edit Bidang Relawan</div>
    </div>
    <div class="card mt-4">
        <div class="card-body">
            <h5 class="text-center my-3">Edit Bidang Relawan</h5>
            <form method="POST" action="{{ route('admin.volunfields.update', $volunfield['id']) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label">Name :</label>
                    <input type="text" class="form-control @error('name') is-invalid
            @enderror" id="name" name="name" value="{{ $volunfield['name'] }}">
                    @error('name')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="desc" class="form-label">Deskripsi :</label>
                    <textarea class="form-control @error('desc') is-invalid
            @enderror" id="desc" name="desc">{{ $volunfield['desc'] }}</textarea>
                    @error('desc')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">Edit Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection