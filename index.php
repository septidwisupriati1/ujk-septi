<?php include 'assets/layout/header.php'; ?>
<?php include 'config/database.php'; ?>

<?php
$b = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(*) as t FROM barang"));
$t = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(*) as t FROM transaksi"));
$p = mysqli_fetch_array(mysqli_query($conn,"SELECT SUM(total) as t FROM transaksi"));
?>

<div class="row">
    <div class="col-md-4">
        <div class="card p-3 text-center shadow">
            <h5>Barang</h5>
            <h2><?= $b['t']; ?></h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 text-center shadow">
            <h5>Transaksi</h5>
            <h2><?= $t['t']; ?></h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 text-center shadow">
            <h5>Pendapatan</h5>
            <h2>Rp <?= number_format($p['t'] ?? 0); ?></h2>
        </div>
    </div>
</div>

<?php include 'assets/layout/footer.php'; ?>