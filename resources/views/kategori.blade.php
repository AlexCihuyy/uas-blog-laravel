@extends('layout')

@section('content')

<a href="/" class="btn btn-secondary mb-3">
    ← Kembali
</a>

<h1>
    Kategori :
    {{ $kategori->nama_kategori }}
</h1>

<hr>

@foreach($kategori->artikel as $a)

<div class="card mb-3">

    <div class="card-body">

        <h4>

            <a href="/artikel/{{ $a->id }}">
                {{ $a->judul }}
            </a>

        </h4>

    </div>

</div>

@endforeach

@endsection