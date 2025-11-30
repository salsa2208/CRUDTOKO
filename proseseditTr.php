<?php
include("config.php");

if (isset($_POST['update'])) {
    $kd_tr = $_POST['kd_tr'];
    $kd_brg = $_POST['kd_brg'];
    $jumlah_baru = (int) $_POST['jumlah'];

    $sql_lama = mysqli_query($con, "SELECT * FROM transaksi WHERE kd_tr='$kd_tr'");
    $data_lama = mysqli_fetch_assoc($sql_lama);

    if (!$data_lama) {
        echo "<script>alert('Transaksi tidak ditemukan!'); window.location.href='menampilkanTransaksi.php';</script>";
        exit();
    }

    $jumlah_lama = (int) $data_lama['jumlah'];
    $kd_brg_lama = $data_lama['kd_brg'];

    mysqli_query($con, "UPDATE barang SET stok = stok + $jumlah_lama WHERE kd_brg='$kd_brg_lama'");

    $cek_stok = mysqli_query($con, "SELECT stok FROM barang WHERE kd_brg='$kd_brg'");
    $stok_barang = mysqli_fetch_assoc($cek_stok);

    if (!$stok_barang) {
        echo "<script>alert('Kode barang tidak ditemukan!'); window.location.href='menampilkanTransaksi.php';</script>";
        exit();
    }

    if ($stok_barang['stok'] < $jumlah_baru) {
        echo "<script>alert('Stok tidak cukup!'); window.location.href='editTransaksi.php?kd_tr=$kd_tr';</script>";
        exit();
    }

    $result = mysqli_query($con, "SELECT harga FROM barang WHERE kd_brg='$kd_brg'");
    $data = mysqli_fetch_assoc($result);
    $harga = $data['harga'];
    $total = $harga * $jumlah;

    $update_transaksi = mysqli_query($con, "UPDATE transaksi SET jumlah=$jumlah_baru, total=$total WHERE kd_tr='$kd_tr'");

    if ($update_transaksi) {

        mysqli_query($con, "UPDATE barang SET stok = stok - $jumlah_baru WHERE kd_brg='$kd_brg'");
        echo "<script>alert('Transaksi berhasil diupdate!'); window.location.href='menampilkanTransaksi.php';</script>";
    } else {
        echo "Gagal update transaksi: " . mysqli_error($con);
    }
}
?>