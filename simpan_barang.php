<?php
include __DIR__ . '/koneksi.php';

// ambil data dari form
$nama  = $_POST['nama'] ?? '';
$harga = $_POST['harga'] ?? 0;
$stok  = $_POST['stok'] ?? 0;

// validasi sederhana
if ($nama == '' || $harga <= 0 || $stok < 0) {
    echo "<script>
        alert('Data tidak valid!');
        window.location='barang.php';
    </script>";
    exit;
}

// simpan ke database
$query = mysqli_query($conn, "INSERT INTO barang (nama_barang, harga, stok) 
VALUES ('$nama','$harga','$stok')");

// cek berhasil atau tidak
if ($query) {
    echo "<script>
        alert('Data berhasil disimpan!');
        window.location='barang.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal menyimpan data!');
        window.location='barang.php';
    </script>";
}
?>