@extends('layout')

@section('content')

<a href="javascript:history.back()"
   class="btn btn-secondary mb-3">

   ← Kembali

</a>

<h1>Tambah Artikel</h1>

<form
    action="/admin/artikel/simpan"
    method="POST"
    enctype="multipart/form-data">

    @csrf

    <div class="mb-3">

        <label>Judul Artikel</label>

        <input
            type="text"
            name="judul"
            class="form-control">

    </div>

    <div class="mb-3">

        <label>Isi Artikel</label>

        <textarea
            name="isi"
            rows="6"
            class="form-control"></textarea>

    </div>

    <div class="mb-3">

        <label>Kategori</label>

        <select
            name="id_kategori"
            class="form-control">

            @foreach($kategori as $k)

            <option
                value="{{ $k->id }}">

                {{ $k->nama_kategori }}

            </option>

            @endforeach

        </select>

    </div>

    <div class="mb-3">

        <label>Thumbnail Artikel</label>

        <input
            type="file"
            name="gambar"
            class="form-control">

    </div>

    <button
        class="btn btn-success">

        Simpan

    </button>

</form>

@endsection