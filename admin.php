<?php 
session_start();
include 'header.php';
?>

<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand"><i class="bi bi-person"></i> Admin</span>
    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
</nav>

<div class="container mt-4">
    <div class="card p-4 shadow">
        <h4>Dashboard Admin</h4>
        <hr>

        <a href="barang.php" class="btn btn-primary">
            <i class="bi bi-box"></i> Kelola Barang
        </a>
    </div>
</div>

<?php include 'footer.php'; ?>