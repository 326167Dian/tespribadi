<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
    <title>Masuk Admin · {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=2">
</head>
<body>
<div style="min-height:100vh; display:grid; place-items:center; padding:20px">
    <form method="POST" action="{{ route('admin.login.proses') }}" class="kartu" style="width:min(400px,100%)">
        @csrf
        <div class="logo" style="margin-bottom:18px"><span class="logo-tanda">☾</span>{{ config('app.name') }} · Admin</div>
        @include('partials.pesan')
        <div class="isian"><label for="email">Email</label><input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus></div>
        <div class="isian"><label for="password">Password</label><input type="password" id="password" name="password" required></div>
        <label class="centang" style="margin-bottom:16px"><input type="checkbox" name="ingat" value="1"> Ingat saya</label>
        <button class="tombol tombol-utama tombol-blok">Masuk</button>
    </form>
</div>
</body>
</html>
