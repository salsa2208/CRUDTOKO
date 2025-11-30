<?php
include("config.php");

if (isset($_GET['kd_tr'])) {
    $kd_tr = $_GET['kd_tr'];

    $getData = mysqli_query($con, "SELECT jumlah, kd_brg FROM transaksi WHERE kd_tr = '$kd_tr'");
    $row = mysqli_fetch_assoc($getData);
    $jumlah = $row['jumlah'];
    $kd_brg = $row['kd_brg'];

    mysqli_query($con, "UPDATE barang SET stok = stok + $jumlah WHERE kd_brg = '$kd_brg'");

    $delete = mysqli_query($con, "DELETE FROM transaksi WHERE kd_tr = '$kd_tr'");

    if ($delete) {
        header('Location: menampilkanTransaksi.php');
    } else {
        echo "Gagal menghapus transaksi: " . mysqli_error($con);
    }
} else {
    echo "Kode transaksi tidak ditemukan.";
}
?>