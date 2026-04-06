<?php
include "koneksi.php";

$kode = $_POST['kodeBarang'];
$nama = $_POST['namaBarang'];
$tanggal = $_POST['tanggal_masuk'];
$total = $_POST['jumlah'];

$query = "INSERT INTO stok_masuk (kodeBarang, namaBarang, tanggalMasuk, jumlah) VALUES ('$kode', '$nama', '$tanggal', '$total')";
if (mysqli_query($koneksi, $query)) {
  echo "<script>alert('Data berhasil ditambahkan!'); window.location='dashboard.php';</script>";
} else {
  echo "<script>alert('Gagal menambahkan data!'); window.location='dashboard.php';</script>";
}
?>
