@extends('templates.app')

@section('content')

@if (Session::get('success'))
{{-- Auth::user()->field : mengambil data orang yg login, field dari fillable model user --}}
<div class="alert alert-success w-100">{{ Session::get('success') }} <b>Selamat Datang {{ Auth::user()->name }}</b></div>
@endif
@if (Session::get('logout'))
<div class="alert alert-warning">{{ Session::get('logout') }}</div>
@endif
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Bersama Membangun Kebaikan</h1>
                <p class="lead mb-4">Bergabunglah dengan kami dalam menciptakan perubahan positif melalui donasi dan aksi relawan untuk masyarakat yang membutuhkan.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('campaigns.list') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-donate me-2"></i>Donasi Sekarang
                    </a>
                    <a href="{{ route('form') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-hands-helping me-2"></i>Jadi Relawan
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                    alt="Hero Image" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 mb-4">
                <div class="stat-card p-4 bg-white rounded shadow">
                    <i class="fas fa-donate fa-3x text-primary mb-3"></i>
                    <h3 class="fw-bold">0</h3>
                    <p class="text-muted">Donasi Terkumpul</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card p-4 bg-white rounded shadow">
                    <i class="fas fa-hands-helping fa-3x text-success mb-3"></i>
                    <h3 class="fw-bold">0</h3>
                    <p class="text-muted">Relawan Aktif</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card p-4 bg-white rounded shadow">
                    <i class="fas fa-project-diagram fa-3x text-warning mb-3"></i>
                    <h3 class="fw-bold">0</h3>
                    <p class="text-muted">Kampanye Selesai</p>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card p-4 bg-white rounded shadow">
                    <i class="fas fa-users fa-3x text-info mb-3"></i>
                    <h3 class="fw-bold">10+</h3>
                    <p class="text-muted">Penerima Manfaat</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Projects -->
<section class="py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="fw-bold">Kampanye Yang Butuh Dukungan Darurat</h2>
                <p class="text-muted">Pilih kampanye yang ingin Anda dukung</p>
            </div>
        </div>

        <div class="row">
            <!-- Project 1 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card project-card h-100">
                    <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
                        class="card-img-top" alt="Bantuan Pendidikan" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">Pendidikan</span>
                        <h5 class="card-title fw-bold">Bantuan Pendidikan Anak Marjinal</h5>
                        <p class="card-text text-muted">Menyediakan akses pendidikan untuk anak-anak dari keluarga kurang mampu di daerah terpencil.</p>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <small>Terkumpul</small>
                                <small><strong>Rp 45.000.000</strong></small>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-success" style="width: 75%"></div>
                            </div>
                            <small class="text-muted">Target: Rp 60.000.000</small>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-light text-dark">
                                <i class="fas fa-map-marker-alt me-1"></i>Jakarta
                            </span>
                            <a href="/proyek/1" class="btn btn-primary btn-sm">
                                Detail <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project 2 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card project-card h-100">
                    <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
                        class="card-img-top" alt="Bantuan Kesehatan" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <span class="badge bg-success mb-2">Kesehatan</span>
                        <h5 class="card-title fw-bold">Pos Kesehatan Gratis</h5>
                        <p class="card-text text-muted">Menyediakan layanan kesehatan gratis untuk masyarakat tidak mampu di daerah pedesaan.</p>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <small>Terkumpul</small>
                                <small><strong>Rp 80.000.000</strong></small>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-success" style="width: 53%"></div>
                            </div>
                            <small class="text-muted">Target: Rp 150.000.000</small>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-light text-dark">
                                <i class="fas fa-map-marker-alt me-1"></i>Bogor
                            </span>
                            <a href="/proyek/2" class="btn btn-primary btn-sm">
                                Detail <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project 3 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card project-card h-100">
                    <img src="https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
                        class="card-img-top" alt="Bantuan Lingkungan" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <span class="badge bg-warning mb-2">Lingkungan</span>
                        <h5 class="card-title fw-bold">Penghijauan Kota</h5>
                        <p class="card-text text-muted">Program penanaman pohon dan pembersihan lingkungan di area perkotaan.</p>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <small>Terkumpul</small>
                                <small><strong>Rp 25.000.000</strong></small>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-success" style="width: 50%"></div>
                            </div>
                            <small class="text-muted">Target: Rp 50.000.000</small>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-light text-dark">
                                <i class="fas fa-map-marker-alt me-1"></i>Bandung
                            </span>
                            <a href="/proyek/3" class="btn btn-primary btn-sm">
                                Detail <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="/proyek" class="btn btn-outline-primary">
                Lihat Semua Kampanye <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="fw-bold">Cara Berkontribusi</h2>
                <p class="text-muted">Mudah dan transparan</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 text-center mb-4">
                <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                    style="width: 80px; height: 80px;">
                    <i class="fas fa-search fa-2x text-white"></i>
                </div>
                <h5>Pilih Kampanye</h5>
                <p class="text-muted">Temukan kampanye sosial yang sesuai dengan passion dan keinginan Anda</p>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                    style="width: 80px; height: 80px;">
                    <i class="fas fa-hand-holding-heart fa-2x text-white"></i>
                </div>
                <h5>Berikan Kontribusi</h5>
                <p class="text-muted">Donasi dana atau daftar menjadi relawan untuk kampanye yang dipilih</p>
            </div>
            <div class="col-md-4 text-center mb-4">
                <div class="bg-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                    style="width: 80px; height: 80px;">
                    <i class="fas fa-chart-line fa-2x text-white"></i>
                </div>
                <h5>Lihat Perkembangan</h5>
                <p class="text-muted">Pantau perkembangan kampanye dan dampak yang telah diciptakan</p>
            </div>
        </div>
    </div>
</section>

<!-- Volunteer Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                    alt="Volunteer" class="img-fluid rounded shadow">
            </div>
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">Jadi Bagian dari Perubahan</h2>
                <p class="text-muted mb-4">Bergabunglah sebagai relawan dan berikan kontribusi langsung untuk masyarakat. Bakat dan waktu Anda sangat berharga.</p>

                <div class="mb-4">
                    <h6><i class="fas fa-check text-success me-2"></i>Pengalaman berharga</h6>
                    <h6><i class="fas fa-check text-success me-2"></i>Jaringan sosial yang luas</h6>
                    <h6><i class="fas fa-check text-success me-2"></i>Dampak langsung ke masyarakat</h6>
                    <h6><i class="fas fa-check text-success me-2"></i>Flexible time commitment</h6>
                </div>

                <a href="{{ route('form') }}" class="btn btn-success btn-lg">
                    <i class="fas fa-user-plus me-2"></i>Daftar Jadi Relawan
                </a>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row text-center">
            <div class="col-12">
                <h2 class="fw-bold mb-3">Siap Membuat Perubahan?</h2>
                <p class="lead mb-4">Bergabunglah dengan komunitas kami dan mulai berkontribusi hari ini</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="{{ route('donation') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-donate me-2"></i>Donasi Sekarang
                    </a>
                    <a href="{{ route('form') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-hands-helping me-2"></i>Jadi Relawan
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="bg-body-tertiary text-center text-lg-start mt-5">
    <!-- Copyright -->
    <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.0
5);">
        © 2025 Copyright:
        <a class="text-body" href="">Pastibisa</a>
    </div>
    <!-- Copyright -->
</footer>
@endsection