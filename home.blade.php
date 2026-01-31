@extends('layout')

@section('content')

<h4>📰 Postingan Terbaru</h4>

@foreach($posts as $p)

<div class="card mb-3 p-3">

    <h5>{{ $p->title }}</h5>

    @if(\Illuminate\Support\Str::contains($p->content, 'XSS ATTACK'))
        <div class="alert alert-danger">
            ⚠ WEBSITE COMPROMISED (SIMULATION)
        </div>
    @endif

    <div>
        {!! $p->content !!}
    </div>

    <div class="alert alert-warning mt-2">
        Ini adalah simulasi Stored XSS.<br>
        Konten dari database dirender tanpa sanitasi.
    </div>

    <small>
        Ditulis oleh {{ $p->author }} |
        📅 {{ $p->created_at->format('d F Y, H:i') }}
    </small>

</div>

@endforeach

@endsection
