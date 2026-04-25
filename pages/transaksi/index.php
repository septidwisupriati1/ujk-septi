<?php include '../../assets/layout/header.php'; ?>
<?php include '../../config/database.php'; ?>

<div class="card p-4 shadow">
<h4>Transaksi</h4>
<a href="tambah.php" class="btn btn-primary mb-3">+ Tambah</a>

<table class="table table-striped">
<tr><th>Barang</th><th>Jumlah</th><th>Total</th><th>Tanggal</th></tr>

<?php
$q=mysqli_query($conn,"SELECT t.*,b.nama_barang FROM transaksi t JOIN barang b ON t.id_barang=b.id");
while($d=mysqli_fetch_array($q)){
?>
<tr>
<td><?= $d['nama_barang'] ?></td>
<td><?= $d['jumlah'] ?></td>
<td><?= $d['total'] ?></td>
<td><?= $d['tanggal'] ?></td>
</tr>
<?php } ?>
</table>
</div>

<?php include '../../assets/layout/footer.php'; ?>