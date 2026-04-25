<?php include '../../assets/layout/header.php'; ?>
<?php include '../../config/database.php'; ?>

<div class="card p-4 shadow">
<h4>Data Barang</h4>
<a href="tambah.php" class="btn btn-primary mb-3">+ Tambah</a>

<table class="table table-striped">
<tr><th>Nama</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>

<?php
$q = mysqli_query($conn,"SELECT * FROM barang");
while($d=mysqli_fetch_array($q)){
?>
<tr>
<td><?= $d['nama_barang'] ?></td>
<td><?= $d['harga'] ?></td>
<td><?= $d['stok'] ?></td>
<td>
<a href="edit.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="hapus.php?id=<?= $d['id'] ?>" class="btn btn-danger btn-sm">Hapus</a>
</td>
</tr>
<?php } ?>
</table>
</div>

<?php include '../../assets/layout/footer.php'; ?>