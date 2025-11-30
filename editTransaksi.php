<?php
include("config.php"); 

$kd_tr = $_GET['kd_tr'];
$sql = mysqli_query($con, "SELECT * FROM transaksi WHERE kd_tr='$kd_tr'");
$data = mysqli_fetch_assoc($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Formulir Edit Data Transaksi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body,
        html {
            height: 100%;
        }
    </style>
</head>
<body>
    
    <div class="d-flex justify-content-center align-items-center" style="height: 90vh;">
        <div class="card shadow p-4" style="min-width: 400px;">
            <h3 class="text-center mb-4">Edit Data Transaksi</h3>
            <form action="proseseditTr.php" method="POST">
                <div class="mb-3">
                    <label for="kd_transaksi" class="form-label">Kode Transaksi</label>
                    <input type="text" class="form-control" name="kd_tr" value="<?php echo $data['kd_tr'] ?>" readonly>
                </div>
                <div class="mb-3">
                    <label for="nama_brg" class="form-label">Kode Barang</label>
                    <input type="text" class="form-control" name="kd_brg" value="<?php echo $data['kd_brg'] ?>"
                        readonly>
                </div>
                <div class="mb-3">
                    <label for="jumlah" class="form-label">Jumlah</label>
                    <input type="number" class="form-control" name="jumlah" value="<?php echo $data['jumlah'] ?>"
                        min="1" required>
                </div>
                <button type="submit" class="btn btn-warning w-100" name="update">Update</button>
            </form>
        </div>
    </div>

</body>

</html>