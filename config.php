<?php
$server = "localhost";
$user = "root";
$pass = "";
$db = "penjualanukk";
$con = mysqli_connect($server, $user, $pass, $db);
if (!$con) {
    die("akses gagal:" . mysqli_connect_error());
}
?>