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
  <h1>Dashboard ATK</h1>
 
</header>

<!-- Navigasi -->
<nav>
  <a href="dashboard.php" class="<?= $menu == 'stok' ? 'active' : '' ?>"><b>📦 Total Stok</b></a>
   <a href="tambahstok.php" class="<?= $menu == 'stok' ? 'active' : '' ?>"><b>➕ Tambah Stok</b></a>
    <a href="keluarstok.php" class="<?= $menu == 'stok' ? 'active' : '' ?>"><b>➖ Keluar Stok</b></a>
</nav>

<div class="container">

  <h2>Selamat Datang di Sistem ATK</h2>
  <p>Gunakan menu di atas untuk melihat data total stok alat tulis kantor (ATK).</p>


  <h2>Data Total Stok ATK</h2>
<center>
  <form action="export_excel.php" method="post">
  <button type="submit"> Unduh Data ke Excel</button>
</form>

  <table border="1" cellspacing="0" cellpadding="8">
    <tr>
      <th>No</th>
      <th>Kode Barang</th>
      <th>Nama Barang</th>
      <th>Total Stok</th>
    </tr>
   
    <?php
   
    $menu = 'stok';

// Pagination
$limit = 20; // jumlah data per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1; // halaman saat ini
$offset = ($page - 1) * $limit;

// Query total data
$total_sql = "
    SELECT COUNT(DISTINCT m.kodeBarang) AS total
    FROM stok_masuk m
";
$total_result = $koneksi->query($total_sql);
$total_row = $total_result->fetch_assoc();
$total_data = $total_row['total'];
$total_pages = ceil($total_data / $limit);

    // Query gabungan stok masuk & stok keluar
    $sql = "
      SELECT 
        m.kodeBarang,
        m.namaBarang,
        IFNULL(SUM(m.jumlah), 0) AS total_masuk,
        IFNULL((
          SELECT SUM(k.jumlah)
          FROM stok_keluar k
          WHERE k.kodeBarang = m.kodeBarang
        ), 0) AS total_keluar,
        (IFNULL(SUM(m.jumlah), 0) - IFNULL((
          SELECT SUM(k.jumlah)
          FROM stok_keluar k
          WHERE k.kodeBarang = m.kodeBarang
        ), 0)) AS total_stok
      FROM stok_masuk m
      GROUP BY m.kodeBarang, m.namaBarang
      LIMIT $limit OFFSET $offset
    ";

    $result = $koneksi->query($sql);

    if ($result && $result->num_rows > 0) {
         $no = $offset + 1;
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . htmlspecialchars($row['kodeBarang']) . "</td>";
            echo "<td>" . htmlspecialchars($row['namaBarang']) . "</td>";
            echo "<td>" . htmlspecialchars($row['total_stok']) . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4'>Tidak ada data ditemukan</td></tr>";
    }
    ?>

  </table>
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
</center>




</div>

</body>
</html>
