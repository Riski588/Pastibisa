<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon"
        href="https://i.pinimg.com/736x/70/93/40/70934032b032c3805f990684f9d05fd2.jpg"
        type="image/x-icon">
    <title>Pastibisa</title>

    <!-- Font Awesome -->
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
        rel="stylesheet" />
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap"
        rel="stylesheet" />
    <!-- MDB -->
    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css"
        rel="stylesheet" />
</head>

<body>
    <div class="container mt-5">
        <div class="card mt-4">
            <div class="card-body">
                <form action="https://formspree.io/f/myzozokr" method="POST">
                    <h5 class="card-title text-center">Daftar Jadi Relawan</h5>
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
                        <label for="bidang" class="form-label fw-medium">Bidang yang Diminati</label>
                        <select name="bidang" id="bidang" class="form-select @error('bidang') is-invalid
            @enderror" required>
                            <option value="">-- Pilih bidang --</option>
                            @foreach ($volunfields as $item)
                            <option value="{{ $item->name }}">{{ $item->name }}</option>
                            @endforeach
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
                        <button type="submit" class="btn btn-primary">Kirim</button>
                        <a href="{{ route('home') }}" class="btn btn-secondary mt-2">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" integrity="sha384-7qAoOXltbVP82dhxHAUje59V5r2YsVfBafyUDxEdApLPmcdhBPg1DKg1ERo0BZlK" crossorigin="anonymous"></script>
    <!-- MDB -->
    <script
        type="text/javascript"
        src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"></script>

</body>

</html>