<!DOCTYPE html> 
<html>
<head>
<title>VulnApp Blog</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* Judul */
h5{
    background:white;
    font-weight:bold;
    color:#110f0f; /* Recent Posts hitam tebal */
}

h4{
    font-weight:bold;
}

/* Body */
body{
    background:white;
    color:#0e0d0d;
    font-family:Arial, Helvetica, sans-serif;
}

/* Container */
.container{
    max-width:900px;
}

/* Card utama */
.card{
    background:rgb(244, 242, 242);
    color:rgb(17, 16, 16);
    border:none;
    box-shadow:0 0 10px rgb(255, 251, 251);
}

/* ================= ALERT WARNING ================= */
.alert-warning{
    background:red !important;     /* kolom WARNING merah */
    border:none;
    color:white !important;         /* tulisan putih */
    font-weight:bold;               /* tulisan tebal */
}

/* ================= JUDUL APLIKASI ================= */
h3{
    color:#1e90ff; /* VulnApp warna biru */
    font-weight:bold;
}

/* ================= BUTTON NAVIGASI ================= */
a.btn{
    margin-right:5px;
    background:#ccc !important;     /* abu-abu */
    color:#1e90ff !important;        /* tulisan biru */
    font-weight:bold;
}

/* Tombol Logout / Reset Sistem */
a.btn-danger{
    background:red !important;      /* merah */
    color:white !important;         /* tulisan putih */
    font-weight:bold;
}

/* ================= SEARCH ================= */
form .btn-primary{
    background:#1e90ff;             /* biru */
    color:white;                    /* tulisan putih */
    font-weight:bold;
    border:none;
}

/* ================= JUDUL POST ================= */
.text-danger{
    background:red;                 /* kolom SQL Injection */
    color:white !important;         /* tulisan putih */
    padding:8px;
    border-radius:5px;
    font-weight:bold;
}

/* ================= AUTH BOX ================= */
.auth-box{
    width:320px;
    margin:80px auto;
    background:#1859c1;
    color:rgb(212, 31, 85)
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px red;
    text-align:center;
}

.auth-box input{
    width:100%;
    padding:10px;
    margin:8px 0;
    border:none;
    border-radius:5px;
}

.auth-box button{
    width:100%;
    padding:10px;
    background:red;
    border:none;
    color:white;
    border-radius:5px;
    cursor:pointer;
    font-weight:bold;
}

.auth-box button:hover{
    background:darkred;
}
</style>

</head>
<body>

<div class="container mt-4">

<div class="alert alert-warning text-center">
⚠ WARNING: This is a VULNERABLE application for EDUCATIONAL purposes ONLY! DO NOT deploy in production
</div>

<h3>🔓 VulnApp - Vulnerable Blog</h3>
<p>A deliberately vulnerable web application for cybersecurity training</p>

<div class="d-flex justify-content-between align-items-center mb-3">

<div>
<a href="{{ route('home') }}" class="btn btn-sm">🏠 Home</a>
<a href="{{ route('login') }}" class="btn btn-sm">🔑 Login</a>
<a href="{{ route('register') }}" class="btn btn-sm">📝 Register</a>

@if(session('user'))
<a href="{{ route('logout') }}" class="btn btn-sm text-danger">🚪 Logout</a>
@endif
</div>

<form action="{{ route('search') }}" method="GET" class="d-flex">
<input name="q" class="form-control me-2" placeholder="Search posts...">
<button class="btn btn-primary">🔍 Search</button>
</form>

</div>

<div class="card p-4 mt-3">

<div class="mb-4 border-bottom pb-3">
<h5>📰 Postingan Terbaru</h5>
<h4>SQL Injection & Stored XSS</h4>
<p class="mb-1">Ditulis oleh <b>Godbless</b></p>
<p class="text-muted">📅 4 Januari 2026, pukul 16.00</p>
</div>

@yield('content')

</div>

</div>

</body>
</html>
