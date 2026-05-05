<?php 
include 'koneksi.php';
include 'header.php';
?>

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <h4>📦 Data Barang</h4>
        <a href="admin.php" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    <!-- FORM -->
    <div class="card p-3 mb-3 shadow-sm">
        <form method="POST" action="simpan_barang.php">
            <div class="row">
                <div class="col-md-4">
                    <input type="text" name="nama" class="form-control" placeholder="Nama Barang" required>
                </div>
                <div class="col-md-3">
                    <input type="number" name="harga" class="form-control" placeholder="Harga" required>
                </div>
                <div class="col-md-3">
                    <input type="number" name="stok" class="form-control" placeholder="Stok" required>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-success w-100">Tambah</button>
                </div>
            </div>
        </form>
    </div>

    <!-- TABEL -->
    <div class="card shadow-sm">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
            <?php
            $no = 1;
            $data = mysqli_query($conn, "SELECT * FROM barang");
            while ($d = mysqli_fetch_array($data)) {
            ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $d['nama_barang'] ?></td>
                    <td>Rp <?= number_format($d['harga']) ?></td>
                    <td><?= $d['stok'] ?></td>
                    <td>
                        <a href="hapus_barang.php?id=<?= $d['id'] ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin hapus?')">
                           Hapus
                        </a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>

        </table>
    </div>

</div>

<?php include 'footer.php'; ?>