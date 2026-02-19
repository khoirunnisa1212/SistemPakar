@extends('admin.layout')

@section('content')

<h4 class="fw-bold mb-3">Edit Kondisi Sosial (K)</h4>

<div class="card p-4">
    <form method="POST" action="{{ route('admin.kondisi.update', $kondisi->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="fw-semibold">Kode Kondisi</label>
            <input type="text"
                   name="kode"
                   class="form-control"
                   value="{{ $kondisi->kode }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="fw-semibold">Nama Kondisi Sosial</label>
            <input type="text"
                   name="nama"
                   class="form-control"
                   value="{{ $kondisi->nama }}"
                   required>
        </div>

        <div class="text-end">
            <a href="{{ route('admin.kondisi.index') }}" class="btn btn-secondary">
                Kembali
            </a>
            <button class="btn btn-primary">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

@endsection
