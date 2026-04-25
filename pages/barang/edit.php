<?php include '../../config/database.php';

$data = mysqli_query($conn, "SELECT * FROM barang WHERE id=$_GET[id]");
$d = mysqli_fetch_array($data);
?>

<form method="POST">
    Nama: <input type="text" name="nama" value="<?= $d['nama_barang']; ?>"><br>
    Harga: <input type="number" name="harga" value="<?= $d['harga']; ?>"><br>
    Stok: <input type="number" name="stok" value="<?= $d['stok']; ?>"><br>
    <button name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE barang SET 
        nama_barang='$_POST[nama]',
        harga='$_POST[harga]',
        stok='$_POST[stok]'
        WHERE id=$_GET[id]");
    header("Location: index.php");
}
?>