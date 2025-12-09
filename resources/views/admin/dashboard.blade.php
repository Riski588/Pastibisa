@extends('templates.app')

@section('content')
<div class="container">
    <h5 class="my-3">All Grafik</h5>
    @if (Session::get('success'))
    <div class="alert alert-success">{{ Session::get('success') }}
        <b>Selamat Datang, {{ Auth::user()->name }}</b>
    </div>
    @endif
    <div class="row mt-5">
        <div class="col-6">
            <canvas id="chartPie"></canvas>
        </div>
    </div>
</div>

@endsection 
@push('script')
<script>
    let dataPie = null;

    $(function() {
        // ajax yang ada di dalam dolar function akan dijalankan ketika htmlnya telah berhasil di render
        $.ajax({
            url: "{{ route('admin.campaigns.chart') }}",
            method: "GET",
            success: function(response) {
                dataPie = response.data;
                chartPie();
            },
            error: function(err) {
                alert('Gagal mengambil data kampanye untuk grafik!')
            }
        })

    });

    const ctx = document.getElementById('chartPie');

    function chartPie() {
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: [
                    'Kampanye Aktif',
                    'Kampanye Non-Aktif'
                ],
                datasets: [{
                    label: 'Perbandingan Kampanye Aktif dan Non-Aktif',
                    data: dataPie,
                    backgroundColor: [
                        'rgb(255, 99, 132)',
                        'rgba(54, 162, 235, 1)'
                    ],
                    hoverOffset: 4
                }]
            }
        });
    }
</script>
@endpush