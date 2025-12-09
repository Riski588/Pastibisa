@extends ('templates.app')

@section('content')

<div class="w-75 d-block mx-auto my-5">
    <form action="{{ route('admin.campaigns.update', $campaign['id']) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row mb-3">
            <div class="col-6">
                <label for="title" class="form-label">Judul Campaign</label>
                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid 
                    @enderror" value="{{ $campaign['title'] }}">
                @error('title')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="col-6">
                <label for="target" class="form-label">Target</label>
                <input type="string" name="target" id="target" class="form-control @error('target') is-invalid 
                    @enderror" value="{{ $campaign['target'] }}">
                @error('target')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-6">
                <label for="major" class="form-label">Major</label>
                <input type="text" name="major" id="major" placeholder="Pendidikan, Lingkungan ...." class="form-control @error('major') is-invalid 
                    @enderror" value="{{ $campaign['major'] }}">
                @error('major')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="col-6">
                <label for="poster" class="form-label">Poster File</label>
                <img src="{{ asset('storage/' . $campaign['poster']) }}" width="120" alt="">
                <input type="file" name="poster" id="poster" class="form-control @error('poster') is-invalid 
                    @enderror">
                @error('poster')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-12">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea name="description" id="description" rows="5" class="form-control @error('description')
                    @enderror">{{ $campaign['description'] }}</textarea>
                @error('description')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Kirim</button>
</div>
</form>
</div>

@endsection