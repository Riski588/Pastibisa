@extends('templates.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-lg p-4">
                <h4 class="text-center mb-3">Pembayaran Donasi</h4>

                <p><strong>Nama Donatur:</strong> {{ $donation->donor_name }}</p>
                <p><strong>Email:</strong> {{ $donation->donor_email }}</p>
                <p><strong>Jumlah Donasi:</strong> Rp {{ number_format($donation->amount, 0, ',', '.') }}</p>

                <hr>

                <h5 class="text-center">Scan QR untuk Membayar</h5>

                <div class="text-center my-3">
                    {!! $qrcode !!}
                </div>

                @if(session('success'))
                <div class="alert alert-success text-center">
                    {{ session('success') }}
                </div>
                @endif

                @if($donation->status !== 'paid')
                <form action="{{ route('donasi.paid', $donation->id) }}" method="POST" class="text-center mt-3">
                    @csrf
                    <button type="submit" class="btn btn-success px-4">
                        Saya sudah transfer
                    </button>
                </form>
                @endif

            </div>

        </div>
    </div>
</div>
@endsection