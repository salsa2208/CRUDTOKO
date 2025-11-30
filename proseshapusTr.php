<?php
include("config.php");

if (isset($_GET['id'])) {

    $id = mysqli_real_escape_string($con, $_GET['id']);
    $sql = "DELETE FROM transaksi WHERE id = '$id'";
    $query = mysqli_query($con, $sql);

    if ($query) {
        header('Location: menampilkanTransaksi.php?status=sukses_hapus');
        exit();
    } else {
        die("Gagal menghapus data: " . mysqli_error($con));
    }
} else {
    die("Akses dilarang...");
}
?>