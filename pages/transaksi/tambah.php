<?php include '../../assets/layout/header.php'; ?>
<?php include '../../config/database.php'; ?>

<div class="card p-4 shadow">
<h4>Tambah Transaksi</h4>

<form method="POST">
<select name="barang" class="form-control mb-2">
<?php
$b=mysqli_query($conn,"SELECT * FROM barang");
while($r=mysqli_fetch_array($b)){
echo "<option value='$r[id]'>$r[nama_barang]</option>";
}
?>
</select>

<input name="jumlah" class="form-control mb-2" placeholder="Jumlah">
<button name="simpan" class="btn btn-success">Simpan</button>
</form>
</div>

<?php
if(isset($_POST['simpan'])){
$d=mysqli_fetch_array(mysqli_query($conn,"SELECT harga FROM barang WHERE id=$_POST[barang]"));
$total=$d['harga']*$_POST['jumlah'];

mysqli_query($conn,"INSERT INTO transaksi VALUES('','$_POST[barang]','$_POST[jumlah]','$total',NOW())");
echo "<script>location='index.php'</script>";
}
?>

<?php include '../../assets/layout/footer.php'; ?>