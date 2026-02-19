@extends('admin.layout')
@section('content')

<h4>Tambah Kondisi Sosial</h4>

<form method="POST" action="{{ route('admin.kondisi.store') }}">
@csrf
<div class="mb-3">
    <label>Kode (K)</label>
    <input class="form-control" name="kode" required>
</div>
<div class="mb-3">
    <label>Nama Kondisi</label>
    <input class="form-control" name="nama" required>
</div>
<button class="btn btn-primary">Simpan</button>
</form>

@endsection
