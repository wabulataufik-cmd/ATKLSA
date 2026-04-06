<?php
include "koneksi.php";

// Set header untuk download file Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Data_Stok_keluar.xls");
header("Pragma: no-cache");
header("Expires: 0");

$sql = "SELECT * FROM stok_keluar";
$result = $koneksi->query($sql);

// Output tabel ke Excel
echo "<table border='1'>";
echo "<tr>
        <th>No</th>
        <th>Kode Barang</th>
        <th>Nama Barang</th>
        <th>Tanggal Keluar</th>
        <th>Jumlah</th>
        <th>Nama Pengambil</th>
      </tr>";

if ($result && $result->num_rows > 0) {
    $no = 1;
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$no++."</td>";
        echo "<td>".htmlspecialchars($row['kodeBarang'])."</td>";
        echo "<td>".htmlspecialchars($row['namaBarang'])."</td>";
        echo "<td>".htmlspecialchars($row['tanggalKeluar'])."</td>";
         echo "<td>".htmlspecialchars($row['jumlah'])."</td>";
          echo "<td>".htmlspecialchars($row['nama_pengambil'])."</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='4'>Tidak ada data ditemukan</td></tr>";
}
echo "</table>";
?>