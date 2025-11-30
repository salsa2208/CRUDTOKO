<?php
include("config.php");

if (isset($_POST['update'])) {
    $kd_brg = $_POST['kd_brg'];
    $nama_brg = $_POST['nama_brg'];
    $merk = $_POST['merk'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $sql = "UPDATE barang SET nama_brg='$nama_brg', merk='$merk', harga='$harga', stok='$stok' WHERE kd_brg='$kd_brg'";
    $query = mysqli_query($con, $sql);

    if ($query) {
        header('Location: menampilkanBarang.php');
    } else {
        header('Gagal menyimpan perubahan...');
    }

}

?>