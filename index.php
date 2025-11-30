<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard - Bellezee</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
      margin-top: 30px;
      padding: 20px;
    }

    .card-tabel {
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      border: 1px solid #e5e5e5;
      padding: 10px;
      border-radius: 15px;
      background-color: #fff;
    }

    .table-container {
      border-radius: 12px;
      padding: 10px;
      overflow-x: auto;
    }

    .table-data {
      width: 100%;
      border-collapse: collapse;
      font-family: "Poppins", sans-serif;
    }

    .table-data thead {
      border-bottom: 2px solid #046B67;
      background-color: #f9f9f9;
    }

    .table-data th,
    .table-data td {
      padding: 12px 14px;
      font-size: 14px;
      text-align: center;
    }

    .table-data tbody tr:hover {
      background-color: #ecfaf9;
      transition: all 0.3s ease;
    }
  </style>
</head>

<body>

  <div class="sidebar">
    <img src="logofix.png" alt="">
    <br>
    <a href="index.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="menampilkanBarang.php"><i class="bi bi-box-seam me-3"></i> Data Barang</a>
    <a href="menampilkanTransaksi.php"><i class="bi bi-wallet2 me-3"></i> Transaksi</a>
  </div>
  </div>

  <div class="main">
    <h2>Dashboard</h2>
    <p class="text-muted mb-4">Berikut data barang dan transaksi</p>
    <div class="row g-4">
      <div class="col-md-6">
        <div class="card-tabel">
          <div class="table-container">
            <table class="table-data">
              <thead>
                <tr>
                  <th>Kode Barang</th>
                  <th>Nama Barang</th>
                  <th>Merk</th>
                  <th>Stok</th>
                </tr>
              </thead>
              <tbody>
                <?php
                include("config.php");
                $sql = "SELECT * FROM barang";
                $query = mysqli_query($con, $sql);
                while ($data = mysqli_fetch_array($query)) {
                  echo "<tr>";
                  echo "<td>{$data['kd_brg']}</td>";
                  echo "<td>{$data['nama_brg']}</td>";
                  echo "<td>{$data['merk']}</td>";
                  echo "<td>{$data['stok']}</td>";
                  echo "</tr>";
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="card-tabel">
          <div class="table-container">
            <table class="table-data">
              <thead>
                <tr>
                  <th>Kode Transaksi</th>
                  <th>Kode Barang</th>
                  <th>Nama Barang</th>
                  <th>Jumlah</th>
                </tr>
              </thead>
              <tbody>

                <?php
                include("config.php");
                $sql = "SELECT transaksi.kd_tr, transaksi.kd_brg, barang.nama_brg, transaksi.jumlah 
                    FROM transaksi 
                    INNER JOIN barang ON transaksi.kd_brg = barang.kd_brg";
                $query = mysqli_query($con, $sql);
                while ($data = mysqli_fetch_array($query)) {
                  echo "<tr>";
                  echo "<td>{$data['kd_tr']}</td>";
                  echo "<td>{$data['kd_brg']}</td>";
                  echo "<td>{$data['nama_brg']}</td>";
                  echo "<td>{$data['jumlah']}</td>";
                  echo "</tr>";
                }
                ?>
                
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>

</html>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>