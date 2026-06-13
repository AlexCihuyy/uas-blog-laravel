@extends('layout')

@section('content')

<h1>Kelola Penulis</h1>

<a href="/dashboard"
   class="btn btn-secondary mb-3">

   ← Kembali

</a>

<a
    href="/admin/penulis/tambah"
    class="btn btn-primary mb-3">

    Tambah Penulis

</a>

<table class="table table-bordered">

<tr>

    <th>ID</th>
    <th>Nama Depan</th>
    <th>Nama Belakang</th>
    <th>Username</th>
    <th>Aksi</th>

</tr>

@foreach($penulis as $p)

<tr>

    <td>{{ $p->id }}</td>

    <td>{{ $p->nama_depan }}</td>

    <td>{{ $p->nama_belakang }}</td>

    <td>{{ $p->user_name }}</td>

    <td>

        <a
            href="/admin/penulis/edit/{{ $p->id }}"
            class="btn btn-warning">

            Edit

        </a>

        <a
            href="/admin/penulis/hapus/{{ $p->id }}"
            class="btn btn-danger"
            onclick="return confirm('Yakin hapus penulis?')">

            Hapus

        </a>

    </td>

</tr>

@endforeach

</table>

@endsection