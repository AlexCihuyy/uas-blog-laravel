@extends('layout')

@section('content')

<a
    href="/admin/penulis"
    class="btn btn-secondary mb-3">

    ← Kembali

</a>

<h1>Edit Penulis</h1>

<form
    action="/admin/penulis/update/{{ $penulis->id }}"
    method="POST"
    enctype="multipart/form-data">

    @csrf

    <input
        type="text"
        name="nama_depan"
        value="{{ $penulis->nama_depan }}"
        class="form-control mb-2">

    <input
        type="text"
        name="nama_belakang"
        value="{{ $penulis->nama_belakang }}"
        class="form-control mb-2">

    <input
        type="text"
        name="user_name"
        value="{{ $penulis->user_name }}"
        class="form-control mb-2">

    <input
        type="text"
        name="password"
        value="{{ $penulis->password }}"
        class="form-control mb-2">

    <div class="mb-3">

        <label>Foto Profil</label>

        <input
            type="file"
            name="foto"
            class="form-control">

    </div>

    <button
        class="btn btn-success">

        Update

    </button>

</form>

@endsection