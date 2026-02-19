@extends('admin.layout')
@section('content')

<h4>Kategori Kelayakan</h4>

<a href="{{ route('admin.kategori.create') }}" class="btn btn-primary mb-3">
    + Tambah Kategori
</a>

<table class="table table-bordered bg-white">
<tr>
    <th>Kode</th>
    <th>Nama</th>
    <th>Bantuan</th>
    <th>Aksi</th>
</tr>
@foreach($kategori as $k)
<tr>
    <td>{{ $k->kode }}</td>
    <td>{{ $k->nama }}</td>
    <td>{{ $k->bantuan }}</td>
    <td>
        <a href="{{ route('admin.kategori.edit',$k->id) }}" class="btn btn-warning btn-sm">Edit</a>
    </td>
</tr>
@endforeach
</table>

@endsection
