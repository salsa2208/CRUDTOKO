<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>menambahkan barang</title>
    <link rel="stylesheet" href="assetc/css/bootstrap.min.css">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background-color: #f8f9fa;
            margin-top: 30px;
        }
         .sidebar {
      width: 240px;
      background: #fff;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      border-right: 1px solid #e5e5e5;
      transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .sidebar a {
      text-decoration: none;
      color: #555;
      display: flex;
      align-items: center;
      padding: 12px 20px;
      font-weight: 500;
      transition: all 0.3s ease;
      border-radius: 8px;
      margin: 4px 10px;
    }

    .sidebar a:hover,
    .sidebar a.active {
      background-color: #0d9a95ff;
      color: #fff;
    }

    .sidebar i {
      margin-right: 12px;
      font-size: 18px;
    }

    .menu {
      margin-top: 30px;

    }

    .sidebar img {
      width: 190px;
      height: 70px;
      padding: 0px;
      margin-left: 20px;
      margin-top: 15px;
      margin-bottom: 30px;
    }

    .main {
      margin-left: 250px;
      margin-top: 10px;
      padding: 10px;
    }
       
        .card {
            margin-top: 10px;
            padding: 30px;
            margin-left: 30px;
            margin-right: 30px;
            width: 100vh;
        }

        .button {
            border: none;
            height: 60px;
            padding: 8px;
            justify-content: flex-end;
            text-align: center;
            text-decoration: none;
            display: flex;
            font-size: 14px;
            margin: 6px 3px;
            transition-duration: 0.45;
        }

        .button a {
            margin-right: 40px;
            margin-bottom: 20px;
        }

        .button1 {
            background-color: #0d9a95ff;
            font-weight: 600;
            color: #ffffffff;
            outline: none;
            border: none;
            padding: 8px;
            width: 91vh;
        }

        .button1:hover {
            background-color: #0d9a95ff;
            transform: scale(0.95);
        }
    </style>
</head>

<body>
     <div class="sidebar">
    <img src="logofix.png" alt="">
    <br>
    <a href="index.php"><i class="bi bi-speedometer2 me-3"></i> Dashboard</a>
    <a href="menampilkanBarang.php" class="active"><i class="bi bi-box-seam me-3"></i> Data Barang</a>
    <a href="menampilkanTransaksi.php"><i class="bi bi-wallet2 me-3"></i> Transaksi</a>
  </div>
  <div class="main">
    <div class="d-flex justify-content-center align-items-center" style="height:90vh;">
        <div class="card" style="border-radius: 15px;">
            <h2 class="mb-3 text-center">Tambah data barang</h2>
            </br>
            <form action="" method="POST">
                <div class="mb-3">
                    <label for="kd_brg" class="form-label">Kode Barang</label>
                    <input type="text" class="form-control" id="kd_brg" name="kd_brg" required>
                </div>
                <div class="mb-3">
                    <label for="nama_brg" class="form-label">Jenis Barang</label>
                    <input type="text" class="form-control" id="nama_brg" name="nama_brg" required>
                </div>
                <div class="mb-3">
                    <label for="merk" class="form-label">Merk</label>
                    <input type="text" class="form-control" id="merk" name="merk" required>
                </div>
                <div class="mb-3">
                    <label for="harga" class="form-label">Harga</label>
                    <input type="number" class="form-control" id="harga" name="harga" min="0" required>
                </div>
                <div class="mb-3">
                    <label for="stok" class="form-label">Stok</label>
                    <input type="number" class="form-control" id="stok" name="stok" min="0" required>
                </div>
                <button type="submit" name="submit" class="button1" style="border-radius:10px;">Simpan</button>
            </form>
            <?php
            include("config.php");
            if (isset($_POST['submit'])) {
                $kd_brg = mysqli_real_escape_string($con, $_POST['kd_brg']);
                $nama_brg = mysqli_real_escape_string($con, $_POST['nama_brg']);
                $merk = mysqli_real_escape_string($con, $_POST['merk']);
                $harga = (int) $_POST['harga'];
                $stok = (int) $_POST['stok'];

                $query = "INSERT INTO barang (kd_brg,nama_brg,merk,harga,stok) VALUES ('$kd_brg','$nama_brg','$merk','$harga','$stok')";
                if (mysqli_query($con, $query)) {
                    echo "<div class='alert alert-success mt-3 text-center'>Tambah barang Berhasil.<a href='menampilkanBarang.php' class='alert-link'>Lihat data.</a></div>";
                } else {
                    echo "<div class='alert alert-danger mt-3 text-center'>Terjadi kesalahan:" . mysqli_error($con) . "</div>";

                }
            }
            ?>
        </div>
    </div>
    </div>
</body>

</html>