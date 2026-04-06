<?php
include "koneksi.php";

// Set header untuk download file Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Data_Stok_ATK.xls");
header("Pragma: no-cache");
header("Expires: 0");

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
  ORDER BY m.namaBarang ASC
";

$result = $koneksi->query($sql);

// Output tabel ke Excel
echo "<table border='1'>";
echo "<tr>
        <th>No</th>
        <th>Kode Barang</th>
        <th>Nama Barang</th>
        <th>Total Stok</th>
      </tr>";

if ($result && $result->num_rows > 0) {
    $no = 1;
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$no++."</td>";
        echo "<td>".htmlspecialchars($row['kodeBarang'])."</td>";
        echo "<td>".htmlspecialchars($row['namaBarang'])."</td>";
        echo "<td>".htmlspecialchars($row['total_stok'])."</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='4'>Tidak ada data ditemukan</td></tr>";
}
echo "</table>";
?>
