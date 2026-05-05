<?php 
session_start();
include 'header.php';
?>

<nav class="navbar navbar-dark bg-primary px-3">
    <span class="navbar-brand">🛒 Kasir</span>
    <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
</nav>

<div class="container mt-4">
    <div class="card p-4 shadow">
        <h4>Menu Kasir</h4>
        <hr>

        <a href="transaksi.php" class="btn btn-success">
            <i class="bi bi-cart"></i> Transaksi
        </a>
    </div>
</div>

<?php include 'footer.php'; ?>