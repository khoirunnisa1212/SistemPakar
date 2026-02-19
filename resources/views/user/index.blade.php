@extends('layouts.app')

@section('content')

<style>
/* ===== HERO MEDINOVA STYLE ===== */
.hero-med {
    position: relative;
    border-radius: 22px;
    overflow: hidden;
    min-height: 420px;
    background: #0d4c92;
    box-shadow: 0 18px 40px rgba(0,0,0,.25);
}

.hero-med img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to right,
        rgba(13,76,146,.92),
        rgba(13,76,146,.65),
        rgba(13,76,146,.35)
    );
}

.hero-content {
    position: absolute;
    inset: 0;
    z-index: 2;
    display: flex;
    align-items: center;
    padding: 60px;
    color: #fff;
}

.hero-content h1 {
    font-weight: 700;
    line-height: 1.2;
}

.hero-content p {
    max-width: 520px;
    opacity: .95;
}

.hero-badge {
    display: inline-block;
    background: #0fb9b1;
    color: #003b3b;
    font-weight: 600;
    font-size: 12px;
    padding: 6px 14px;
    border-radius: 20px;
    margin-bottom: 15px;
}

.btn-hero {
    background: #0fb9b1;
    color: #003b3b;
    font-weight: 600;
    border-radius: 30px;
    padding: 12px 32px;
}

.btn-hero:hover {
    background: #12d6cd;
}

/* ===== INFO CARD ===== */
.info-card {
    background: #fff;
    border-radius: 14px;
    padding: 24px;
    border-left: 6px solid #0d4c92;
    height: 100%;
}

/* ===== FLOW ===== */
.flow-card {
    background: #fff;
    border-radius: 14px;
    padding: 30px 20px;
    text-align: center;
    border-top: 5px solid #0fb9b1;
}

.flow-number {
    width: 46px;
    height: 46px;
    background: #0d4c92;
    color: #fff;
    font-weight: 700;
    border-radius: 50%;
    line-height: 46px;
    margin: 0 auto 14px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .hero-content {
        padding: 30px;
    }
}
</style>

{{-- HERO --}}
<div class="hero-med mb-5">
    <img src="{{ asset('images/foto1.png') }}" alt="Bantuan Sosial">

    <div class="hero-overlay"></div>

    <div class="hero-content">
        <div>
            <span class="hero-badge">SISTEM PAKAR</span>

            <h1>
                Solusi Penentuan<br>
                Kelayakan Bantuan Sosial
            </h1>

            <p class="mt-3">
                Sistem pakar berbasis <b>Forward Chaining</b> untuk membantu
                menentukan penerima bantuan sosial secara objektif,
                transparan, dan tepat sasaran.
            </p>

            <a href="{{ route('user.form') }}" class="btn btn-hero mt-4">
                📝 Mulai Penilaian
            </a>
        </div>
    </div>
</div>

{{-- INFO --}}
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="info-card">
            <h6 class="fw-bold">Tentang Bantuan Sosial</h6>
            <p class="text-muted small">
                Bantuan sosial bertujuan membantu masyarakat kurang mampu
                agar dapat memenuhi kebutuhan dasar secara layak.
            </p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="info-card">
            <h6 class="fw-bold">Mengapa Sistem Pakar?</h6>
            <p class="text-muted small">
                Membantu pengambilan keputusan berbasis aturan
                sehingga lebih adil dan konsisten.
            </p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="info-card">
            <h6 class="fw-bold">Metode Forward Chaining</h6>
            <p class="text-muted small">
                Penarikan kesimpulan dimulai dari fakta menuju
                kesimpulan berdasarkan rule yang tersedia.
            </p>
        </div>
    </div>
</div>

{{-- FLOW --}}
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="flow-card">
            <div class="flow-number">1</div>
            <h6 class="fw-bold">Input Kondisi Sosial</h6>
            <p class="text-muted small">
                Pengguna memilih kondisi sosial yang sesuai.
            </p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="flow-card">
            <div class="flow-number">2</div>
            <h6 class="fw-bold">Proses Aturan</h6>
            <p class="text-muted small">
                Sistem mencocokkan fakta dengan basis pengetahuan.
            </p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="flow-card">
            <div class="flow-number">3</div>
            <h6 class="fw-bold">Hasil Kelayakan</h6>
            <p class="text-muted small">
                Menampilkan status kelayakan bantuan sosial.
            </p>
        </div>
    </div>
</div>

@endsection
