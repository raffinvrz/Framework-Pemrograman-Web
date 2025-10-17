// File: resources/views/products/create.blade.php

<h1>Tambah Produk Baru</h1>

{{-- Arahkan action ke rute yang benar dan gunakan method="POST" --}}
<form action="/product" method="POST">
    
    {{-- Ini SANGAT PENTING untuk keamanan di Laravel --}}
    @csrf

    {{-- Kolom-kolom input Anda --}}
    <div>
        <label for="product_name">Nama Produk:</label>
        <input type="text" id="product_name" name="product_name">
    </div>

    <button type="submit">Simpan Produk</button>
</form>
