@extends('layout')

@section('content')

<h1>Kelola Kategori</h1>

<a href="/dashboard"
   class="btn btn-secondary mb-3">

   ← Kembali

</a>

<a href="/admin/kategori/tambah"
   class="btn btn-primary mb-3">

   Tambah Kategori

</a>

<table class="table table-bordered">

    <tr>
        <th>ID</th>
        <th>Nama Kategori</th>
        <th>Aksi</th>
    </tr>

    @foreach($kategori as $k)

    <tr>

        <td>{{ $k->id }}</td>

        <td>{{ $k->nama_kategori }}</td>

        <td>

            <a
                href="/admin/kategori/edit/{{ $k->id }}"
                class="btn btn-warning">

                Edit

            </a>

            <a
                href="/admin/kategori/hapus/{{ $k->id }}"
                class="btn btn-danger"
                onclick="return confirm('Yakin hapus kategori?')">

                Hapus

            </a>

        </td>

    </tr>

    @endforeach

</table>

@endsection