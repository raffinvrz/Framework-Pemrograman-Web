<?php include 'config.php'; ?>

<h2>Tambah Produk</h2>

<form method="POST" action="">
    Nama Produk: <input type="text" name="nama" required><br><br>
    Harga: <input type="number" name="harga" required><br><br>
    <input type="submit" name="submit" value="Simpan">
</form>

<?php
if (isset($_POST['submit'])) {
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];

    $query = "INSERT INTO products (nama, harga) VALUES ('$nama', '$harga')";
    if (mysqli_query($conn, $query)) {
        echo "Produk berhasil disimpan.";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<br><a href="index.php">Lihat Daftar Produk</a>
