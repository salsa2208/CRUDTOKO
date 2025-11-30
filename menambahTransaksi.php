<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi</title>
    <link rel="stylesheet" href="assetc/css/bootstrap.min.css">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background-color: #f8f9fa;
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
            margin-top: 5px;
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
            margin-bottom: 5px;
        }

        .button1:hover {
            background-color: #0d9a95ff;
            transform: scale(0.95);
        }

        .button-kembali {
            background-color: #b0b0b089;
            font-weight: 600;
            color: #ffffffff;
            outline: none;
            border: none;
            padding: 8px;
            width: 91vh;
        }

        .button-kembali:hover {
            background-color: #545454bd;
            transform: scale(0.95);
        }
    </style>
</head>
<body>
   <div class="sidebar">
    <img src="logofix.png" alt="">
    <br>
    <a href="index.php"><i class="bi bi-speedometer2 me-3"></i> Dashboard</a>
    <a href="menampilkanBarang.php" ><i class="bi bi-box-seam me-3"></i> Data Barang</a>
    <a href="menampilkanTransaksi.php" class="active"><i class="bi bi-wallet2 me-3"></i> Transaksi</a>
  </div>
  <div class="main">
    <div class="d-flex justify-content-center align-items-center" style="height:90vh;">
        <div class="card" style="border-radius: 15px;">
            <h2 class="mb-3 text-center">Tambah Transaksi Baru</h2>
            </br>
            <form action="" method="POST">
                <div class="mb-3">
                    <label for="kd_tr" class="form-label">Kode Transaksi</label>
                    <input type="text" class="form-control" id="kd_tr" name="kd_tr" required>
                </div>
                <div class="mb-3">
                    <label for="kd_brg" class="form-label">Kode Barang</label>
                    <input type="text" class="form-control" id="kd_brg" name="kd_brg" required>
                </div>
                <div class="mb-3">
                    <label for="jumlah" class="form-label">Jumlah</label>
                    <input type="number" class="form-control" id="jumlah" name="jumlah" min="1" required>
                </div>
                <button type="submit" name="submit" class="button1" style="border-radius:10px;">Simpan</button>
                <button type="button" class="button-kembali" style="border-radius:10px;" onclick="window.location.href='menampilkanTransaksi.php'">Batal</button>
            </form>
            <?php
            include("config.php");
            if (isset($_POST['submit'])) {
                $kd_tr = $_POST['kd_tr'];
                $kd_brg = $_POST['kd_brg'];
                $jumlah = (int) $_POST['jumlah'];

                $cek_stok = mysqli_query($con, "SELECT stok FROM barang WHERE kd_brg = '$kd_brg'");
                $data_stok = mysqli_fetch_assoc($cek_stok);

                if ($data_stok['stok'] < $jumlah) {
                    echo "<script>alert('Stok tidak cukup!'); window.location.href='menambahTransaksi.php';</script>";
                    exit();
                }
                $result = mysqli_query($con, "SELECT harga FROM barang WHERE kd_brg='$kd_brg'");
                $data = mysqli_fetch_assoc($result);
                $harga = $data['harga'];
                $total = $harga * $jumlah;

                $sql_transaksi = "INSERT INTO transaksi (kd_tr, kd_brg, jumlah,total) VALUES ('$kd_tr', '$kd_brg', '$jumlah','$total')";
                $query_transaksi = mysqli_query($con, $sql_transaksi);

                if ($query_transaksi) {
                    $sql_update = "UPDATE barang SET stok = stok - $jumlah WHERE kd_brg = '$kd_brg'";
                    mysqli_query($con, $sql_update);

                    echo "<script>alert('Transaksi berhasil!'); window.location.href='menampilkanTransaksi.php';</script>";
                } else {
                    echo "Gagal menyimpan transaksi: " . mysqli_error($con);
                }
            }
            ?>


        </div>
    </div>
</div>
</body>

</html>