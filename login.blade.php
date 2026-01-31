@extends('layout')

@section('content')
<div class="auth-box">

<h4>🔑 Login</h4>

@if(session('error'))
<div class="alert alert-danger mt-2">
{{ session('error') }}
</div>
@endif

<form method="POST" action="{{ route('login.process') }}">
@csrf

<input name="email" placeholder="Email">

<input type="password" name="password" placeholder="Password">

<button>Login</button>

</form>

</div>
@endsection
