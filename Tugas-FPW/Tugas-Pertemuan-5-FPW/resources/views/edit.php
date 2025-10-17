<?php
include 'config.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$data = mysqli_fetch_assoc($result);
?>

<h2>Edit Produk</h2>

<form method="POST" action="">
    Nama Produk: <input type="text" name="nama" value="<?= $data['nama']; ?>" required><br><br>
    Harga: <input type="number" name="harga" value="<?= $data['harga']; ?>" required><br><br>
    <input type="submit" name="update" value="Update">
</form>

<?php
if (isset($_POST['update'])) {
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];

    $query = "UPDATE products SET nama='$nama', harga='$harga' WHERE id=$id";
    if (mysqli_query($conn, $query)) {
        echo "Produk berhasil diupdate.";
        echo "<br><a href='index.php'>Kembali ke Daftar Produk</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
