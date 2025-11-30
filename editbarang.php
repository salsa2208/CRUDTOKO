<?php
include("config.php");

$kd_brg = $_GET['kd_brg'];
$sql = mysqli_query($con, "SELECT * FROM barang WHERE kd_brg='$kd_brg'");
$data = mysqli_fetch_assoc($sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Formulir Edit Data Barang</title>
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
            <h3 class="text-center mb-4">Edit Data Barang</h3>
            <form action="proseseditBarang.php" method="POST">
                <div class="mb-3">
                    <label for="kd_brg" class="form-label">Kode Barang</label>
                    <input type="text" class="form-control" name="kd_brg" value="<?php echo $data['kd_brg'] ?>"
                        readonly>
                </div>
                <div class="mb-3">
                    <label for="nama_brg" class="form-label">Nama Barang</label>
                    <input type="text" class="form-control" name="nama_brg" value="<?php echo $data['nama_brg'] ?>"
                        required>
                </div>
                <div class="mb-3">
                    <label for="merk" class="form-label">Merk</label>
                    <input type="text" class="form-control" name="merk" value="<?php echo $data['merk'] ?>" required>
                </div>
                <div class="mb-3">
                    <label for="harga" class="form-label">Harga</label>
                    <input type="number" class="form-control" name="harga" value="<?php echo $data['harga'] ?>" min="0"
                        required>
                </div>
                <div class="mb-3">
                    <label for="stok" class="form-label">Stok Barang</label>
                    <input type="number" class="form-control" name="stok" value="<?php echo $data['stok'] ?>" min="0"
                        required>
                </div>
                <button type="submit" class="btn btn-warning w-100" name="update">Update</button>
            </form>
        </div>
    </div>

</body>

</html>