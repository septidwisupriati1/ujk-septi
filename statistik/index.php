<?php include '../assets/layout/header.php'; ?>
<?php include '../config/database.php'; ?>

<div class="card p-4 shadow">
<h4>Statistik</h4>
<canvas id="chart"></canvas>
</div>

<?php
$q=mysqli_query($conn,"SELECT b.nama_barang,SUM(t.jumlah) as total FROM transaksi t JOIN barang b ON t.id_barang=b.id GROUP BY b.nama_barang");

$label=[]; $data=[];
while($r=mysqli_fetch_array($q)){
$label[]=$r['nama_barang'];
$data[]=$r['total'];
}
?>

<script>
new Chart(document.getElementById('chart'),{
type:'bar',
data:{
labels:<?= json_encode($label) ?>,
datasets:[{data:<?= json_encode($data) ?>}]
}
});
</script>

<?php include '../assets/layout/footer.php'; ?>