<?php


include "koneksi.php";

// Tangkap menu aktif

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard ATK</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #ffffff;
      margin: 0;
      padding: 0;
      background-image: url('Subject Background Design.jpg');
    }
    header {
      background: linear-gradient(135deg, #007bff, #00b4ff);
      color: white;
      padding: 20px 0;
      text-align: center;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    nav {
      background: #fff;
      display: flex;
      justify-content: center;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    nav a {
      color: #333;
      text-decoration: none;
      padding: 14px 25px;
      display: block;
      transition: all 0.3s ease;
      font-weight: 500;
    }
    nav a:hover, nav a.active {
      background: #005ecb;
    }
    .container {
      width: 80%;
      margin: 50px auto;
      padding: 20px;
      background-color: #f9f9f9;
      border-radius: 30px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
      text-align: center;


    }
    table {
      width: 80%;
      border-collapse: collapse;
      margin: 50px auto;
      text-align: center;
    }
    th, td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: center;
    }
    th {
      background: #007bff;
      color: white;
    }
    
    form {
      margin-top: 20px;
      background: #f9f9f9;
      padding: 10px;
      border-radius: 5px;
      display: inline-block;
    }
    input {
      padding: 8px;
      margin: 5px;
    }
    button {
      padding: 8px 15px;
      background: deepskyblue;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    button:hover {
      background: dodgerblue;
    }

    .pagination a {
  margin: 0 5px;
  padding: 8px 12px;
  background: deepskyblue;
  color: white;
  text-decoration: none;
  border-radius: 5px;
  transition: background 0.3s ease;
}
.pagination a:hover {
  background: dodgerblue;
}
.pagination a.active {
  background: #005ecb;
}
  </style>
</head>
<body>

<header>
  <h1>Tambah Stok ATK</h1>
 
</header>

<!-- Navigasi -->
<nav>
  <a href="dashboard.php" class="<?= $menu == 'stok' ? 'active' : '' ?>"><b>📦 Total Stok</b></a>
   <a href="tambahstok.php" class="<?= $menu == 'stok' ? 'active' : '' ?>"><b>➕ Tambah Stok</b></a>
    <a href="keluarstok.php" class="<?= $menu == 'stok' ? 'active' : '' ?>"><b>➖ Keluar Stok</b></a>
</nav>


<div class="container">
  <!-- Form Tambah Data -->
  <center>
    <h3>Tambah Data Stok</h3>
    <form action="export_datastokmasuk.php" method="post">
  <button type="submit"> Unduh Data ke Excel</button>
</form>
</center>
   <center> 
  <form method="POST" action="proses_tambah_stok.php" enctype="multipart/form-data">
    <input type="text" id="kodeBarang" name="kodeBarang" placeholder="Kode Barang" required>
    <input type="text" id="namaBarang" name="namaBarang" placeholder="Nama Barang" required>
    <input type="date" name="tanggal_masuk" placeholder="Tanggal Tambah Stok" >
    <input type="number" name="jumlah" placeholder="Jumlah" >
    <button type="submit">Tambah</button>
  </form>
    <form method="POST" action="proses_tambah_stok_excel.php" enctype="multipart/form-data">
    <input class="form-control" type="file" name="filexls" accept=".xls,.xlsx" >
    <input type="submit" name="submit" class="btn btn-primary" value=" Upload File XLS/XLSX"/>
  </form>

<h2>Riwayat Stok Masuk</h2>

  <table>
    <tr>
      <th>No</th>
      <th>Kode Barang</th>
      <th>Nama Barang</th>
      <th>Tanggal Stok Masuk</th>
      <th>Total</th>
    </tr>
   
   <?php

$menu = 'stok';
$limit = 20; // jumlah data per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1; // halaman saat ini
$offset = ($page - 1) * $limit;

// Query total data
$total_sql = "SELECT COUNT(*) AS total FROM stok_masuk";
$total_result = $koneksi->query($total_sql);
$total_row = $total_result->fetch_assoc();
$total_data = $total_row['total'];
$total_pages = ceil($total_data / $limit);

// Ambil data stok_masuk dengan limit & offset
$sql = "SELECT * FROM stok_masuk   LIMIT $limit OFFSET $offset";
$result = $koneksi->query($sql);

if ($result->num_rows > 0) {
  $no = $offset + 1;
    while ($row = $result->fetch_assoc()) {
        $kode = $row['no_urut'];
        $kodeKaryawan = $row['kodeBarang'];
        $nama = $row['namaBarang'];
        $tanggal = $row['tanggalMasuk'];
        $jabatan = $row['jumlah'];

        echo "<tr>";
         echo "<td>$kode</td>";
        echo "<td>$kodeKaryawan</td>";
        echo "<td>$nama</td>";
        echo "<td>$tanggal</td>";
        echo "<td>$jabatan</td>";
        
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='5'>Tidak ada data ditemukan</td></tr>";
}
?>
  </table>
</center>
<div class="pagination">
    <?php
    if ($total_pages > 1) {
        for ($i = 1; $i <= $total_pages; $i++) {
            $class = ($i == $page) ? 'active' : '';
            echo "<a class='$class' href='?page=$i'>$i</a>";
        }
    }
    ?>
  </div>
</div>
<script>
document.getElementById("kodeBarang").addEventListener("keyup", function () {
    let kode = this.value;

    if (kode.length > 0) {
        fetch("get_barangmasuk.php?kode=" + kode)
            .then(response => response.json())
            .then(data => {
                if (data && data.namaBarang) {
                    document.getElementById("namaBarang").value = data.namaBarang;
                } else {
                    document.getElementById("namaBarang").value = ""; // User bisa isi manual
                }
            })
            .catch(() => {
                document.getElementById("namaBarang").value = "";
            });
    } else {
        document.getElementById("namaBarang").value = "";
    }
});
</script>

</body>
</html>
