@extends('layouts.app')

@section('content')
<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="{{ url('/#berita') }}" class="btn btn-outline-secondary mb-4">← Kembali</a>

            @if($berita->foto)
            <img src="{{ asset('storage/' . $berita->foto) }}" class="w-100 rounded mb-4">
            @endif

            <h1 class="fw-bold">{{ $berita->judul }}</h1>
            <p class="text-muted">{{ $berita->created_at->format('d M Y') }}</p>
            <hr>

            <div class="isi-berita mt-4">
                {!! $berita->isi !!} </div>
        </div>
    </div>
</div>
@endsection