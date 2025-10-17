<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
</head>
<body>
    <h1>Selamat Datang di Halaman Home</h1>
    <nav>
        <a href="{{ route('home') }}">Home</a> |
        <a href="{{ route('about') }}">About</a> |
        <a href="{{ route('profile.index') }}">Profile</a> |
        <a href="{{ route('products.detail', 1) }}">Produk #1</a>
    </nav>
</body>
</html>
