@extends('layout')

@section('content')

<div class="row">

    <div class="col-md-8">

        <a href="/"
           class="btn btn-secondary mb-3">

            ← Kembali

        </a>

        <div class="card shadow">

            @if($artikel->gambar)

            <img
                src="{{ asset('upload/artikel/'.$artikel->gambar) }}"
                class="card-img-top"
                style="height:400px; object-fit:cover;">

            @endif

            <div class="card-body">

                <h2>
                    {{ $artikel->judul }}
                </h2>

                <hr>

                <div class="d-flex align-items-center mb-3">

                    @if($artikel->penulis->foto)

                    <img
                        src="{{ asset('upload/penulis/'.$artikel->penulis->foto) }}"
                        width="60"
                        height="60"
                        class="rounded-circle me-3"
                        style="object-fit:cover;">

                    @else

                    <img
                        src="https://cdn-icons-png.flaticon.com/512/149/149071.png"
                        width="60"
                        height="60"
                        class="rounded-circle me-3">

                    @endif

                    <div>

                        <strong>

                            {{ $artikel->penulis->nama_depan }}
                            {{ $artikel->penulis->nama_belakang }}

                        </strong>

                        <br>

                        <small class="text-muted">

                            {{ date('d M Y', strtotime($artikel->created_at)) }}

                        </small>

                    </div>

                </div>

                <p>

                    <span class="badge bg-primary">

                        {{ $artikel->kategori->nama_kategori }}

                    </span>

                </p>

                <hr>

                <p>
                    {{ $artikel->isi }}
                </p>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div
            class="card shadow-lg border-primary mb-3 sticky-top"
            style="top:20px;">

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

        <div class="card shadow sticky-top" style="top:240px;">

            <div class="card-header">

                Artikel Terkait

            </div>

            <div class="list-group list-group-flush">

                @forelse($terkait as $t)

                <a
                    href="/artikel/{{ $t->id }}"
                    class="list-group-item">

                    {{ $t->judul }}

                </a>

                @empty

                <div class="list-group-item">

                    Tidak ada artikel terkait

                </div>

                @endforelse

            </div>

        </div>

    </div>

</div>

@endsection