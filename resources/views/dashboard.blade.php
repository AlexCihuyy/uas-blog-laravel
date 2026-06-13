@extends('layout')
@section('content')

<h1>
    Dashboard Admin
</h1>

<h3>
    Selamat Datang,
    {{ session('nama') }}
</h3>

<div class="row">

    <div class="col-md-4">

        <div class="card text-center">

            <div class="card-body">

                <h3>
                    {{ $jumlahArtikel }}
                </h3>

                <p>
                    Artikel
                </p>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card text-center">

            <div class="card-body">

                <h3>
                    {{ $jumlahKategori }}
                </h3>

                <p>
                    Kategori
                </p>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card text-center">

            <div class="card-body">

                <h3>
                    {{ $jumlahPenulis }}
                </h3>

                <p>
                    Penulis
                </p>

            </div>

        </div>

    </div>

</div>

<div class="row">

    <div class="col-md-4">

        <div class="card">

            <div class="card-body">

                <a href="/admin/artikel"
                    class="btn btn-primary w-100">

                    Kelola Artikel

                </a>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card">

            <div class="card-body">

                <a href="/admin/kategori"
                class="btn btn-success w-100">

                Kelola Kategori

                </a>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card">

            <div class="card-body">

                <a href="/admin/penulis"
                class="btn btn-warning w-100">

                Kelola Penulis

                </a>

            </div>

        </div>

    </div>

</div>
<hr>

@endsection