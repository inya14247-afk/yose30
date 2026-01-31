<!-- resources/views/posts/show.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>{{ $post->title }}</h2>
    <p>{{ $post->content }}</p>
    <small>By {{ $post->author }} | {{ $post->created_at->format('d M Y') }}</small>
    <br><br>
    <a href="{{ route('posts.edit', $post->id) }}">Edit</a>
    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('Apakah yakin ingin dihapus?')">Hapus</button>
    </form>
    <br><br>
    <a href="{{ route('home') }}">Kembali</a>
</div>
@endsection
