@extends('layout')

@section('content')

<a href="javascript:history.back()"
   class="btn btn-secondary mb-3">

   ← Kembali

</a>

<h1>Tambah Kategori</h1>

<form
    action="/admin/kategori/simpan"
    method="POST">

    @csrf

    <div class="mb-3">

        <label>
            Nama Kategori
        </label>

        <input
            type="text"
            name="nama_kategori"
            class="form-control">

    </div>

    <button
        class="btn btn-success">

        Simpan

    </button>

</form>

@endsection