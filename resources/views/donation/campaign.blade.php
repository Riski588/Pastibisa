@extends('templates.app')
@section('content')
<div class="container my-5">
    <h5>Daftar Kampanye</h5>
    @foreach ($campaigns as $campaign)
    <a href="{{ route('donasi.index') }}" class="card mt-3">
        <div class="d-flex">
            <div class="flex-shrink-0 m-3">
                <img src="{{ asset('storage/' . $campaign['poster']) }}" alt="Generic placeholder image" width="200">
            </div>
            <div class="flex-grow-1 ms-3 m-3">
                <h4>{{ $campaign['title'] }}</h4>
                <p>Target : {{ number_format($campaign['target'], 0, ',', '.') }}</p>
                <p>Bidang : {{ $campaign['major'] }}</p>
                <p>Deskripsi : {{ $campaign['description'] }}</p>
            </div>
            <button type="button" class="btn btn-primary" data-mdb-ripple-init><i class="fa-solid fa-arrow-right text-white"></i></button>
        </div>
    </a>
    @endforeach
</div>
@endsection