@extends('templates.app')

@section('content')
<div class="w-75 d-block mx-auto my-5 p-4">
    <div class="card">
        <div class="m-3 form-label">Pengguna / Data / Edit</div>
    </div>
    <div class="card mt-4">
        <div class="card-body">
            <h5 class="text-center my-3">Edit Data Anggota</h5>
            <form method="POST" action="{{ route('admin.users.update', $user['id']) }}">
                @csrf
                <!-- mengubah method="POST" jadi put seperti route nya -->
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label">Nama :</label>
                    <input type="text" class="form-control @error('name') is-invalid
            @enderror" id="name" name="name" value="{{ old('name', $user['name']) }}">
                    @error('name')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email :</label>
                    <input id="email" cols="30" rows="5" class="form-control @error('email') is-invalid
            @enderror" name="email" value="{{ old('email', $user['email']) }}"></input>
                    @error('email')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <!-- <div class="mb-3">
                    <label for="interest" class="form-label fw-medium">Bidang yang Diminati</label>
                    <select name="interest" id="interest" class="form-select" required>
                        <option value="">-- Pilih bidang --</option>
                        <option value="pendidikan">Pendidikan</option>
                        <option value="lingkungan">Lingkungan</option>
                        <option value="sosial">Sosial & Kemanusiaan</option>
                        <option value="teknologi">Teknologi</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label fw-medium">Motivasi Kamu</label>
                    <textarea name="message" id="message" rows="4" class="form-control" placeholder="Ceritakan mengapa kamu ingin menjadi relawan..." required></textarea>
                </div> -->
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">Edit Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection