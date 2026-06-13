@extends('layout')

@section('content')

<div class="row">

    <div class="col-md-8">

        <div
            class="bg-primary text-white p-4 rounded mb-4">

            <h1>
                Blog Kami
            </h1>

            <p>
                Kumpulan artikel seputar teknologi,
                database, dan web development.
            </p>

        </div>

        <h2 class="mb-4">
            Artikel Terbaru
        </h2>

        @foreach($artikel as $a)

        <div class="card mb-4 shadow">

            <div class="card-body">

            @if($a->gambar)

            <img
                src="{{ asset('upload/artikel/'.$a->gambar) }}"
                class="card-img-top"
                style="height:300px; object-fit:cover;">

            @else

            <img
                src="https://placehold.co/800x300/0d6efd/ffffff?text=Blog+Artikel"
                class="card-img-top">

            @endif    

                <div class="mt-3">

                    <h4>
                        {{ $a->judul }}
                    </h4>

                </div>

                <p>

                    {{ Str::limit($a->isi, 150) }}

                </p>

                <p>

                    <small>

                        <div class="d-flex align-items-center mb-2">

                            @if($a->penulis->foto)

                            <img
                                src="{{ asset('upload/penulis/'.$a->penulis->foto) }}"
                                width="35"
                                height="35"
                                class="rounded-circle me-2"
                                style="object-fit:cover;">

                            @endif

                            <small class="text-muted">

                                {{ $a->penulis->nama_depan }}
                                {{ $a->penulis->nama_belakang }}

                                •

                                {{ date('d M Y', strtotime($a->created_at)) }}

                            </small>

                        </div>

                        <div class="mt-2">

                            <span class="badge bg-success">

                                {{ $a->kategori->nama_kategori }}

                            </span>

                        </div>

                    </small>

                </p>

                <a
                    href="/artikel/{{ $a->id }}"
                    class="btn btn-outline-primary">

                    Baca Selengkapnya

                </a>

            </div>

        </div>

        @endforeach

    </div>

    <div class="col-md-4">

        <div class="card shadow-lg border-primary sticky-top" style="top:20px;">

            <div
                class="card-header bg-primary text-white">

                Kategori Artikel

            </div>

            <div class="list-group list-group-flush">

                <a
                    href="/kategori/semua"
                    class="list-group-item list-group-item-action">

                    Semua Artikel

                </a>

                @foreach($kategori as $k)

                <a
                    href="/kategori/{{ $k->id }}"
                    class="list-group-item list-group-item-action">

                    {{ $k->nama_kategori }}

                </a>

                @endforeach

            </div>

        </div>

    </div>

</div>

@endsection