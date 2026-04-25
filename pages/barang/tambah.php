<?php include '../../assets/layout/header.php'; ?>
<?php include '../../config/database.php'; ?>

<div class="card p-4 shadow">
<h4>Tambah Barang</h4>

<form method="POST">
<input name="nama" class="form-control mb-2" placeholder="Nama">
<input name="harga" class="form-control mb-2" placeholder="Harga">
<input name="stok" class="form-control mb-2" placeholder="Stok">
<button name="simpan" class="btn btn-success">Simpan</button>
</form>
</div>

<?php
if(isset($_POST['simpan'])){
mysqli_query($conn,"INSERT INTO barang VALUES('','$_POST[nama]','$_POST[harga]','$_POST[stok]')");
echo "<script>location='index.php'</script>";
}
?>

<?php include '../../assets/layout/footer.php'; ?>