<!-- resources/views/posts/edit.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Post</h2>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('posts.update', $post->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label>Title:</label>
            <input type="text" name="title" value="{{ old('title', $post->title) }}" required>
        </div>
        <div>
            <label>Content:</label>
            <textarea name="content" rows="5" required>{{ old('content', $post->content) }}</textarea>
        </div>
        <div>
            <label>Author:</label>
            <input type="text" name="author" value="{{ old('author', $post->author) }}" required>
        </div>
        <button type="submit">Update</button>
    </form>
    <a href="{{ route('home') }}">Kembali</a>
</div>
@endsection
