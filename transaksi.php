<?php 
include __DIR__ . '/koneksi.php';
include 'header.php';
?>

<div class="container mt-4">
    <h4>🧾 Transaksi</h4>

    <div class="card p-3 shadow-sm">
        <form method="POST">
            <div class="row">
                <div class="col-md-6">
                    <select name="barang" class="form-control" required>
                        <option value="">-- Pilih Barang --</option>
                        <?php
                        $barang = mysqli_query($conn, "SELECT * FROM barang");
                        while ($b = mysqli_fetch_array($barang)) {
                            echo "<option value='".$b['id']."'>".$b['nama_barang']."</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <input type="number" name="jumlah" class="form-control" placeholder="Jumlah" required>
                </div>

                <div class="col-md-3">
                    <button class="btn btn-success w-100" name="beli">Beli</button>
                </div>
            </div>
        </form>
    </div>

    <?php
    if (isset($_POST['beli'])) {

        $id_barang = $_POST['barang'];
        $jumlah = (int) $_POST['jumlah']; // 🔥 FIX: ubah ke integer

        // ambil data barang
        $query = mysqli_query($conn, "SELECT * FROM barang WHERE id='$id_barang'");
        $b = mysqli_fetch_assoc($query);

        if ($b) {
            $harga = (int) $b['harga']; // 🔥 FIX
            $stok  = (int) $b['stok'];

            // validasi stok
            if ($jumlah > $stok) {
                echo "<div class='alert alert-danger mt-3'>Stok tidak cukup!</div>";
            } else {

                $subtotal = $harga * $jumlah;

                // simpan transaksi
                mysqli_query($conn, "INSERT INTO transaksi () VALUES ()");
                $id_transaksi = mysqli_insert_id($conn);

                // simpan detail
                mysqli_query($conn, "INSERT INTO detail_transaksi 
                (id_transaksi, id_barang, jumlah, subtotal)
                VALUES ('$id_transaksi','$id_barang','$jumlah','$subtotal')");

                // 🔥 BONUS: kurangi stok
                $sisa = $stok - $jumlah;
                mysqli_query($conn, "UPDATE barang SET stok='$sisa' WHERE id='$id_barang'");

                echo "<div class='alert alert-success mt-3'>
                        Transaksi berhasil!<br>
                        Total: Rp ".number_format($subtotal)."
                      </div>";
            }
        } else {
            echo "<div class='alert alert-danger mt-3'>Barang tidak ditemukan!</div>";
        }
    }
    ?>

</div>

<?php include 'footer.php'; ?>