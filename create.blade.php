@extends('layouts.app')

@section('content')
<div class="container">

<h3>Tambah Post</h3>

<form action="{{ route('posts.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="title" class="form-control">
    </div>

    <div class="mb-3">
        <label>Konten</label>
        <textarea name="content" class="form-control" rows="5"></textarea>
        [XSS ATTACK SIMULATION]
        <script>alert('XSS Executed')</script>

    </div>

    <div class="mb-3">
        <label>Author</label>
        <input type="text" name="author" class="form-control">
    </div>

    <button class="btn btn-primary">Simpan</button>

</form>

</div>
@endsection
