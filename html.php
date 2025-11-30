<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>coba</title>
    <link rel="stylesheet" href="assetc/css/bootstrap.min.css">
    <style>
        body{
            margin: 0;
            padding: 0;
            height: 100%;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <img src="logofix.png" alt="">
        <a href="index.php"><i class="bi bi-speedometer2 me-3"></i>Dashboard</a>
        <a href="tampilBarang.php"><i class="bi bi-box-seam m-3"></i>Data Barang</a>
        <a href="tampilTransaksi.php"><i class="bi bi-wallet2 me-3"></i>Data Transaksi</a>
    </div>
    <div class="main">
        <h2>Data Barang</h2>
        <div class="button">
            <a href="tambahBarang.php">
            <button type="boder-radius:8px;" class="button1">Tambah barang</button>
            </a>
        </div>
        <div class="card" style="border-radius:15px;">
            <div class="table-container">
              <table class="table-data">
                <thead>
                    <tr>
                        <td>ID</td>
                        <td>KODE BARANG</td>
                        <td>NAMA BARANG</td>
                        <td>MERK</td>
                        <td>HARGA</td>
                        <td>STOK</td>
                        <td>AKSI</td>
                    </tr>
                </thead>
            </table>
            <tbody>
                <?php 
                include("config.php");
                $sql="SELECT *FROM barang";
                $query=mysqli_query($con,$sql);
                if(!$query){
                    die("akses gagal:". mysqli_error($con));
                }
                while($data=mysqli_fetch_array($query)){
                    echo"<tr>";
                    echo"<td>".$data['id']."</td>";
                    echo"<td>".$data['kd_brg']."</td>";
                    echo"<td>".$data['nama_brg']."</td>";
                    echo"<td>".$data['merk']."</td>";
                    echo"<td>Rp".number_format($data['harga'],0,',','.')."</td>";
                    echo"<td>".$data['stok']."</td>";
                    echo"<td>
                    <a href='editBarang.php?kd_brg=".$data ['kd_brg']."' class='btn-edit'><i class='bi bi-pencil'></i></a>
                    <a href='hapusBarang.php?kd_brg=".$data ['kd_brg']."' class='btn-delete onclick=\"returnconfirm(yakin ingin menghapus?)\"'><i class='bi bi-trash'></i></a>
                    </td>";
                    echo"</tr>";
                }
                ?>
            </tbody>
            </div>
        </div>
    </div>
</body>
</html>