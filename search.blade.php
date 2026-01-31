<!DOCTYPE html>
<html>
<head>
<title>Search Result - VulnApp</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#6a63c5;}
.card{border-radius:12px;}
</style>
</head>
<body>

<div class="container mt-5">

<div class="card p-4">

<h3>🔍 Search Result</h3>
<hr>

<p><b>Keyword:</b> {{ $q }}</p>

<div class="alert alert-info">
This is where matching posts would appear.
</div>

<!-- Contoh hasil dummy -->
<ul class="list-group">
<li class="list-group-item">Post related to "{{ $q }}"</li>
<li class="list-group-item">Another post with "{{ $q }}"</li>
</ul>

<br>

<a href="{{ route('home') }}" class="btn btn-secondary">⬅ Back to Home</a>

</div>

</div>

</body>
</html>
