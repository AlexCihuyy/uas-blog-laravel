@extends('layout')

@section('content')

<a
    href="/admin/artikel"
    class="btn btn-secondary mb-3">

    ← Kembali

</a>

<h1>Edit Artikel</h1>

<form
    action="/admin/artikel/update/{{ $artikel->id }}"
    method="POST"
    enctype="multipart/form-data">

    @csrf

    <div class="mb-3">

        <label>Judul</label>

        <input
            type="text"
            name="judul"
            value="{{ $artikel->judul }}"
            class="form-control">

    </div>

    <div class="mb-3">

        <label>Isi</label>

        <textarea
            name="isi"
            rows="5"
            class="form-control">{{ $artikel->isi }}</textarea>

    </div>

    <div class="mb-3">

        <label>Kategori</label>

        <select
            name="id_kategori"
            class="form-control">

            @foreach($kategori as $k)

            <option
                value="{{ $k->id }}"

                @if(
                    $k->id ==
                    $artikel->id_kategori
                )
                    selected
                @endif>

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

        Update

    </button>

</form>

@endsection