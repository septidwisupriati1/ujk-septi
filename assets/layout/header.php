<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { background: #f4f6f9; }
        .card { border-radius: 15px; }
        .navbar { background: #4e73df; }
        .navbar a { color: white !important; }
    </style>
</head>
<body>

<nav class="navbar px-3">
    <a href="/crud-transaksi" class="navbar-brand text-white">Dashboard</a>
    <div>
        <a href="/pages/barang/index.php" class="me-3">Barang</a>
        <a href="/pages/transaksi/index.php" class="me-3">Transaksi</a>
        <a href="/statistik/index.php">Statistik</a>
    </div>
</nav>

<div class="container mt-4">