@extends('layout')

@section('content')
    
<h1>Kelola Artikel</h1>

<a href="/dashboard"
   class="btn btn-secondary mb-3">

   ← Kembali

</a>

<a href="/admin/artikel/tambah" class="btn btn-primary mb-3">
    Tambah Artikel
</a>

<table class="table table-bordered">

    <tr>
        <th>ID</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Kategori</th>
        <th>Aksi</th>
    </tr>

    @foreach($artikel as $a)

    <tr>

        <td>{{ $a->id }}</td>

        <td>{{ $a->judul }}</td>

        <td>
            {{ $a->penulis->nama_depan }}
        </td>

        <td>
            {{ $a->kategori->nama_kategori }}
        </td>

        <td>
            <a
                href="/admin/artikel/edit/{{ $a->id }}"
                class="btn btn-warning">

                Edit

            </a>

            <a
                href="/admin/artikel/hapus/{{ $a->id }}"
                class="btn btn-danger"
                onclick="return confirm('Yakin ingin menghapus artikel ini?')">

                Hapus

            </a>
        </td>
    </tr>

    @endforeach

</table>

@endsection