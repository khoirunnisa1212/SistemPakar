@extends('admin.layout')

@section('content')

<h4 class="fw-bold mb-3">Edit Kategori Kelayakan (A)</h4>

<div class="card p-4">
    <form method="POST" action="{{ route('admin.kategori.update', $kategori->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="fw-semibold">Kode Kategori</label>
            <input type="text"
                   name="kode"
                   class="form-control"
                   value="{{ $kategori->kode }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="fw-semibold">Nama Kategori</label>
            <input type="text"
                   name="nama"
                   class="form-control"
                   value="{{ $kategori->nama }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="fw-semibold">Deskripsi</label>
            <textarea name="deskripsi"
                      class="form-control"
                      rows="3"
                      required>{{ $kategori->deskripsi }}</textarea>
        </div>

        <div class="mb-3">
            <label class="fw-semibold">Bantuan yang Diterima</label>
            <input type="text"
                   name="bantuan"
                   class="form-control"
                   value="{{ $kategori->bantuan }}"
                   required>
        </div>

        <div class="text-end">
            <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">
                Kembali
            </a>
            <button class="btn btn-primary">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

@endsection
