@extends('admin.layout')
@section('content')

<h4 class="fw-bold mb-3">Data Kondisi Sosial (K)</h4>

<a href="{{ route('admin.kondisi.create') }}" class="btn btn-primary mb-3">
    + Tambah Kondisi
</a>

<table class="table table-bordered bg-white">
    <tr>
        <th>Kode</th>
        <th>Nama</th>
        <th>Aksi</th>
    </tr>
    @foreach($kondisi as $k)
    <tr>
        <td>{{ $k->kode }}</td>
        <td>{{ $k->nama }}</td>
        <td>
            <a href="{{ route('admin.kondisi.edit',$k->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <form method="POST" action="{{ route('admin.kondisi.destroy',$k->id) }}" class="d-inline">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection
