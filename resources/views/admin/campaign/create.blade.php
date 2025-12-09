@extends ('templates.app')

@section('content')

<div class="w-75 d-block mx-auto my-5">
    <!-- enctype="multipart/form-data" : mengizinkan formulir mengirim file -->
    <form action="{{ route('admin.campaigns.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row mb-3">
            <div class="col-6">
                <label for="title" class="form-label">Judul Campaign</label>
                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid 
                    @enderror">
                @error('title')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="col-6">
                <label for="target" class="form-label">Target</label>
                <input type="string" name="target" id="target" class="form-control @error('target') is-invalid 
                    @enderror">
                @error('target')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-6">
                <label for="major" class="form-label">Major</label>
                <input type="text" name="major" id="major" class="form-control @error('major') is-invalid 
                    @enderror">
                @error('major')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="col-6">
                <label for="poster" class="form-label">File</label>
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
                    @enderror"></textarea>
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