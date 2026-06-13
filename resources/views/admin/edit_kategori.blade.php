@extends('layout')

@section('content')

<a
    href="/admin/kategori"
    class="btn btn-secondary mb-3">

    ← Kembali

</a>

<h1>Edit Kategori</h1>

<form
    action="/admin/kategori/update/{{ $kategori->id }}"
    method="POST">

    @csrf

    <div class="mb-3">

        <label>
            Nama Kategori
        </label>

        <input
            type="text"
            name="nama_kategori"
            value="{{ $kategori->nama_kategori }}"
            class="form-control">

    </div>

    <button
        class="btn btn-success">

        Update

    </button>

</form>

@endsection