@extends('admin.layout')
@section('content')

<h4 class="fw-bold mb-3">Rule Forward Chaining</h4>

<form method="POST" action="{{ route('admin.rule.store') }}">
@csrf

<table class="table table-bordered bg-white text-center">
    <tr>
        <th>Kondisi</th>
        @foreach($kategori as $k)
            <th>{{ $k->kode }}</th>
        @endforeach
    </tr>

    @foreach($kondisi as $ks)
    <tr>
        <td class="text-start">{{ $ks->kode }} - {{ $ks->nama }}</td>
        @foreach($kategori as $kg)
        <td>
            <input type="checkbox"
                   name="rule[{{ $kg->kode }}][]"
                   value="{{ $ks->kode }}"
                   {{ in_array($ks->kode, $rules[$kg->kode] ?? []) ? 'checked' : '' }}>
        </td>
        @endforeach
    </tr>
    @endforeach
</table>

<button class="btn btn-primary mt-3">Simpan Rule</button>
</form>

@endsection
