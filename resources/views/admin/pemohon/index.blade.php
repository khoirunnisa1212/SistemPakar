@extends('admin.layout')

@section('content')

<h4 class="mb-3">👥 Data Pemohon Bantuan Sosial</h4>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Pemohon</th>
            <th>Email</th>
            <th>Status Kelayakan</th>
            <th>Tanggal Penilaian</th>
        </tr>
    </thead>
    <tbody>
        @forelse($riwayat as $r)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $r->nama }}</td>
            <td>{{ $r->email }}</td>
            <td>{{ $r->kategori_nama }}</td>
            <td>{{ $r->created_at->format('d M Y H:i') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center text-muted">
                Belum ada data pemohon
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection
