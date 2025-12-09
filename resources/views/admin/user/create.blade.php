@extends('templates.app')

@section('content')
<div class="w-75 d-block mx-auto my-5 p-4">
    <div class="card">
        <div class="m-3 form-label">Pengguna / Data / Tambah</div>
    </div>
    <div class="card mt-4">
        <div class="card-body">
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <h5 class="card-title text-center">Buat Data Volunteer</h5>
                <div class="mb-3">
                    <label for="name" class="form-label">Nama :</label>
                    <input type="text" class="form-control @error('name') is-invalid
            @enderror" id="name" name="name">
                    @error('name')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email :</label>
                    <input id="email" cols="30" rows="5" class="form-control @error('email') is-invalid
            @enderror" name="email"></input>
                    @error('email')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password :</label>
                    <input type="password" id="password" cols="30" rows="5" class="form-control @error('password') is-invalid
            @enderror" name="password"></input>
                    @error('password')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="bidang" class="form-label fw-medium">Bidang yang Diminati</label>
                    <select name="bidang" id="bidang" class="form-select @error('bidang') is-invalid
            @enderror" required>
                        <option value="">-- Pilih bidang --</option>
                        <option value="pendidikan">Pendidikan</option>
                        <option value="lingkungan">Lingkungan</option>
                        <option value="sosial">Sosial & Kemanusiaan</option>
                        <option value="teknologi">Teknologi</option>
                    </select>
                    @error('bidang')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="motivasi" class="form-label fw-medium">Motivasi Kamu</label>
                    <textarea name="motivasi" id="motivasi" rows="4" class="form-control @error('motivasi') is-invalid
            @enderror" placeholder="Ceritakan mengapa kamu ingin menjadi relawan..." required></textarea>
                    @error('motivasi')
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