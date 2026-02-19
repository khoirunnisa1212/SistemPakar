@extends('admin.layout')

@section('content')

<h3 class="fw-bold mb-4">Dashboard Admin</h3>

<div class="row">
    <div class="col-md-4">
        <div class="card p-4">
            <h5>Total Kondisi</h5>
            <h2>{{ \App\Models\KondisiSosial::count() }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4">
            <h5>Total Kategori</h5>
            <h2>{{ \App\Models\KategoriKelayakan::count() }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4">
            <h5>Total Rule</h5>
            <h2>{{ \App\Models\Rule::count() }}</h2>
        </div>
    </div>
</div>

@endsection
