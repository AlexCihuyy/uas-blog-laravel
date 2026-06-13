@extends('layout')

@section('content')

<a href="javascript:history.back()"
   class="btn btn-secondary mb-3">

   ← Kembali

</a>

<h1>Tambah Penulis</h1>

<div class="mb-3">

    <label>Foto Profil</label>

    <input
        type="file"
        name="foto"
        class="form-control">

</div>

<form
    action="/admin/penulis/simpan"
    method="POST"
    enctype="multipart/form-data">

    @csrf

    <input
        type="text"
        name="nama_depan"
        class="form-control mb-2"
        placeholder="Nama Depan">

    <input
        type="text"
        name="nama_belakang"
        class="form-control mb-2"
        placeholder="Nama Belakang">

    <input
        type="text"
        name="user_name"
        class="form-control mb-2"
        placeholder="Username">

    <input
        type="password"
        name="password"
        class="form-control mb-2"
        placeholder="Password">

    <button
        class="btn btn-success">

        Simpan

    </button>

</form>

@endsection