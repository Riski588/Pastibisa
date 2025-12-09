<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campaign</title>
    <style>
        .campaign-wrapper {
            margin-left: 20%;
            width: 50%;
            margin-top: 5%;
        }

        .campaign {
            width: 100%;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="campaign-wrapper">
        @foreach ($campaigns as $kampanye)
        <div class="campaign">
            <div style="text-align: right;">
                <b>Campaign #{{ $kampanye['id'] }}</b>
            </div>
            <hr>
            <p>Judul : {{ $kampanye['title'] }}</p>
            <p>Target : {{ number_format($kampanye['target'], 0, ',', '.') }}</p>
            <p>Bidang : {{ $kampanye['major'] }}</p>
            <p>Deskripsi : {{ $kampanye['description'] }}</p>
            <p>
                <img src="{{ public_path('storage/' . $kampanye['poster']) }}" width="80">
            </p>
            <p>
                @if ($kampanye['actived'] == 1)
                <span class="badge badge-success">Aktif</span>
                @else
                <span class="badge badge-danger">Non-Aktif</span>
                @endif
            </p>
        </div>
        <hr style="margin-bottom: 20px;">
        @endforeach
    </div>
</body>

</html>