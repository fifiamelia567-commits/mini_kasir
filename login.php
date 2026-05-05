<?php include 'header.php'; ?>

<div class="d-flex justify-content-center align-items-center" style="height:100vh;">
    <div class="card shadow p-4" style="width:350px;">
        <h3 class="text-center mb-3">🛒 Mini Kasir</h3>

        <form method="POST" action="proses_login.php">
            <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
            <button class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>