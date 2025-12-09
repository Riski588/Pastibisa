@extends ('templates.app')

@section('content')

<div class="container my-3">
    <div class="d-flex justify-content-end">
        <a href="{{ route('admin.campaigns.export.pdf') }}" class="btn btn-secondary me-2">Unduh (.pdf)</a>
        <a href="{{ route('admin.campaigns.export') }}" class="btn btn-secondary me-2">Export (.xlxs)</a>
        <a href="{{ route('admin.campaigns.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
        <a href="{{ route('admin.campaigns.create') }}" class="btn btn-success">Tambah Campaign</a>
    </div>
    @if (Session::get('success'))
    <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
    <h5 class="mb-3">Data Campaign</h5>
    <table class="table table-bordered">
        <tr>
            <th>#</th>
            <th>Poster</th>
            <th>Judul Campaign</th>
            <th>Target</th>
            <th>Status Aktif</th>
            <th>Aksi</th>
        </tr>
        @foreach ($campaigns as $key => $item)
        <tr>
            <th>{{ $key+1 }}</th>
            <!-- asset() : memanggil folder public -->
            <th>
                <img src="{{ asset('storage/' . $item['poster']) }}" alt="" width="120">
            </th>
            <th>{{ $item['title'] }}</th>
            <th>{{ number_format($item['target'], 0, ',', '.') }}</th>
            <th>
                @if ($item['actived'] == 1)
                <span class="badge badge-success">Aktif</span>
                @else
                <span class="badge badge-danger">Non-Aktif</span>
                @endif
            </th>
            <th class="d-flex">
                <!--  -->
                <button type="button" class="btn btn-secondary me-2" onclick="showModal({{ $item }})">Detail</button>
                <a href="{{ route('admin.campaigns.edit', $item['id']) }}" class="btn btn-primary me-2">Edit</a>
                <form action="{{ route('admin.campaigns.delete', $item['id']) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger me-2">Hapus</button>
                </form>
                @if ($item['actived'] == 1)
                <!-- hanya memunculkan button ini jika activednya bernilai 1 -->
                <form action="{{ route('admin.campaigns.actived', $item['id']) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-warning">Non-Aktif Campaign</button>
                </form>
                @endif
            </th>
        </tr>
        @endforeach
    </table>

    <!-- Modal -->
    <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Campaign</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modalDetailBody">
                    ...
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Save changes</button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('script')
<script>
    function showModal(item) {
        // item mengambil data film yg di klik dari kurawal$itemkurawal
        // menyiapkan gambar dengan asset
        // kurawal dua kali : mengambil fungsi php, kurawal satu kali : mengambil variable js 
        let image = "{{ asset('storage') }}" + "/" + item.poster;
        // menyiapkan konten HTML yang akan ditambahkan
        // backtip  (diatas tab) : menulis string lebih dari 1 baris
        let content = `
                <img src="${image}" width="120" class="d-block mx-auto my-3"/>
                <ul>
                    <li>Judul : ${item.title}</li>
                    <li>Target : ${item.target}</li>
                    <li>Bidang : ${item.major}</li>
                    <li>Deskripsi : ${item.description}</li>
                </ul>
            `;
        //document.querySelector() mengambil element HTML, # berdasarkan id
        let modalDetailBody = document.querySelector("#modalDetailBody");
        //innerHTML simpan konten HTML yg dibuat diatas ke element HTML id="modalDetailBody"
        modalDetailBody.innerHTML = content;
        let modalDetail = document.querySelector("#modalDetail");
        // munculkan modal bootstrap, modal yg id nya id="modalDetail
        new bootstrap.Modal(modalDetail).show();
    }
</script>
@endpush