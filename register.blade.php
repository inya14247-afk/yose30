@extends('layout')

@section('content')
<div class="auth-box">

<h3>📝 Register</h3>

@if($errors->any())
<div class="alert alert-danger">
@foreach($errors->all() as $e)
{{ $e }}<br>
@endforeach
</div>
@endif

<form method="POST" action="{{ route('register.store') }}">
@csrf

<input name="name" placeholder="Name">
<input name="email" placeholder="Email">
<input type="password" name="password" placeholder="Password">

<button>Register</button>

</form>
</div>
@endsection
