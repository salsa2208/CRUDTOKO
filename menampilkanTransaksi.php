<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>transaksi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" />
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

        .card {
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);

        }

        .judul h2 {
            margin-left: 270px;
            margin-top: 15px;
            padding: 4px;

        }

        .table-container {
            background-color: #fff;
            border-radius: 12px;
            padding: 20px;
            margin-top: 10px;
            overflow-x: auto;
            transition: 0.4s ease;

        }

        .table-data {
            width: 100%;
            border-collapse: collapse;
            font-family: "Poppins", sans-serif;

        }

        .table-data thead {
            background-color: #f9f9f9;
            border-bottom: 2px solid #046B67;

        }

        .table-data th {
            color: #333;
            text-align: left;
            padding: 12px 14px;
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 0.3px;
            text-align: center;
        }

        .table-data td {
            padding: 12px 14px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
            color: #555;
            text-align: center;
        }

        .table-data tbody tr:hover {
            background-color: #ecfaf9ff;
            transition: all 0.3s ease;
        }

        .btn-edit,
        .btn-delete {
            display: inline-block;
            border: none;
            border-radius: 8px;
            padding: 6px 10px;
            font-size: 14px;
            cursor: pointer;
            transition: 0.3s ease;
            text-decoration: none;
        }

        .btn-edit {
            background-color: #009dffff;
            color: #fff;
        }

        .btn-edit:hover {
            background-color: #0d9a95ff;
            transform: scale(1.05);
        }

        .btn-delete {
            background-color: #dc3545;
            color: #fff;
        }

        .btn-delete:hover {
            background-color: #0d9a95ff;
            transform: scale(1.05);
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
            width: 20vh;
        }

        .button1:hover {
            background-color: #0d9a95ff;
            transform: scale(0.95);
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <img src="logofix.png" alt="">
        <br>
        <a href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="menampilkanBarang.php"><i class="bi bi-box-seam me-3"></i> Data Barang</a>
        <a href="menampilkanTransaksi.php" class="active"><i class="bi bi-wallet2 me-3"></i> Transaksi</a>
    </div>
    <div class="main">
        <h2>List Transaksi</h2>

        <div class="button">
            <a href="menambahTransaksi.php">
                <button style="border-radius: 8px;" class="button1">Tambah Baru</button></a>
        </div>

        <div class="card" style="border-radius: 15px;">
            <!-- Table -->
            <div class="table-container">
                <table class="table-data">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Kode Transaksi</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Merk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include("config.php");
                        $sql = "SELECT transaksi.id, transaksi.kd_tr, transaksi.kd_brg, barang.nama_brg, barang.merk, barang.harga, transaksi.jumlah, (barang.harga * transaksi.jumlah) AS total 
                            FROM transaksi 
                            INNER JOIN barang ON transaksi.kd_brg = barang.kd_brg";

                        $query = mysqli_query($con, $sql);
                        if (!$query) {
                            die("Query gagal: " . mysqli_error($con));
                        }

                        while ($data = mysqli_fetch_array($query)) {
                            echo "<tr>";
                            echo "<td>" . $data['id'] . "</td>";
                            echo "<td>" . $data['kd_tr'] . "</td>";
                            echo "<td>" . $data['kd_brg'] . "</td>";
                            echo "<td>" . $data['nama_brg'] . "</td>";
                            echo "<td>" . $data['merk'] . "</td>";
                            echo "<td>Rp " . number_format($data['harga'], 0, ',', '.') . "</td>";
                            echo "<td>" . $data['jumlah'] . "</td>";
                            echo "<td>Rp " . number_format($data['total'], 0, ',', '.') . "</td>";
                            echo "<td>
                                <a href='editTransaksi.php?kd_tr=" . $data['kd_tr'] . "' class='btn btn-primary btn-sm me-1'><i class='bi bi-pencil'></i></a>
                                <a href='menghapusTransaksi.php?kd_tr=" . $data['kd_tr'] . "' class='btn btn-danger btn-sm' onclick=\"return confirm('Yakin ingin menghapus?');\"><i class='bi bi-trash'></i></a>
                              </td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>

                </table>

            </div>
        </div>
        <br>
        <p>Total Transaksi: <strong><?php echo mysqli_num_rows($query); ?></strong></p>

    </div>

</body>

</html>