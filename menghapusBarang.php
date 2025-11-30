<?php
include("config.php");

$kd_brg = $_GET['kd_brg'];

$sql = "DELETE FROM barang WHERE kd_brg = '$kd_brg'";
$query = mysqli_query($con, $sql);

if ($query) {
    header("Location: menampilkanBarang.php");
} else {
    echo "gagal menghapus... <br>";
    echo mysqli_error($con);
}
?>