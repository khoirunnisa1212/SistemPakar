@extends('layouts.app')

@section('content')

<style>
/* ================= HASIL PENILAIAN ================= */

.result-wrapper {
    max-width: 800px;
    margin: auto;
}

.result-header {
    text-align: center;
    margin-bottom: 30px;
}

.result-header h2 {
    font-weight: 700;
    color: #111;
}

.result-header p {
    font-size: 14px;
    color: #6b7280;
}

.result-card {
    border-radius: 20px;
    border: 1px solid #e5e7eb;
    background: #fff;
    padding: 32px;
}

/* Alert */
.alert-custom {
    border-radius: 14px;
    font-size: 14px;
    padding: 14px 18px;
    margin-bottom: 20px;
}

.alert-success-custom {
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    color: #166534;
}

.alert-error-custom {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
}

/* Data pemohon */
.result-info {
    background: #fafafa;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    padding: 16px 20px;
    font-size: 14px;
    margin-bottom: 24px;
}

.result-info b {
    color: #111;
}

/* Status */
.status-box {
    text-align: center;
    padding: 30px 20px;
    border-radius: 18px;
    border: 1px solid #e5e7eb;
    background: #f9fafb;
    margin-bottom: 20px;
}

.status-label {
    font-size: 13px;
    text-transform: uppercase;
    color: #6b7280;
    letter-spacing: .6px;
    margin-bottom: 10px;
}

.status-badge {
    display: inline-block;
    background: #111;
    color: #fff;
    font-size: 16px;
    font-weight: 600;
    padding: 10px 36px;
    border-radius: 999px;
    margin-bottom: 14px;
}

.status-desc {
    font-size: 14px;
    color: #6b7280;
    max-width: 520px;
    margin: auto;
}

/* Button */
.result-action {
    text-align: center;
    margin-top: 30px;
}

.btn-outline-success {
    border-radius: 999px;
    padding: 10px 30px;
    font-size: 14px;
    font-weight: 500;
    border-color: #111;
    color: #111;
}

.btn-outline-success:hover {
    background: #111;
    color: #fff;
}
</style>

<div class="result-wrapper">

    <!-- HEADER -->
    <div class="result-header">
        <h2>Hasil Penilaian Kelayakan</h2>
        <p>
            Berikut adalah hasil analisis sistem pakar berdasarkan data
            dan kondisi yang telah dipilih.
        </p>
    </div>

    <!-- CARD HASIL -->
    <div class="card result-card">

        {{-- VALIDASI EMAIL --}}
        @if(session('success'))
            <div class="alert-custom alert-success-custom">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert-custom alert-error-custom">
                ❌ {{ session('error') }}
            </div>
        @endif

        <!-- DATA PEMOHON -->
        <div class="result-info">
            <b>Nama</b> : {{ session('nama') }} <br>
            <b>Email</b> : {{ session('email_tujuan') }}
        </div>

        <!-- STATUS -->
        <div class="status-box">
            <div class="status-label">Status Kelayakan</div>

            <div class="status-badge">
                {{ $kategori->nama }}
            </div>

            <div class="status-desc">
                {{ $kategori->deskripsi }}
            </div>
        </div>

        <!-- ACTION -->
        <div class="result-action">
            <form method="POST" action="{{ route('user.kirim.email') }}">
                @csrf
                <button class="btn btn-outline-success">
                    📧 Kirim Hasil ke Email
                </button>
            </form>
        </div>

    </div>
</div>

@endsection
