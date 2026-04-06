<?php
include "koneksi.php";

$kode = $_POST['kodeBarang'];
$nama = $_POST['namaBarang'];
$tanggal = $_POST['tanggal_keluar'];
$total = $_POST['jumlah'];
$nama_pengambil = $_POST['nama_pengambil'];

$query = "INSERT INTO stok_keluar (kodeBarang, namaBarang, tanggalKeluar, jumlah, nama_pengambil) VALUES ('$kode', '$nama', '$tanggal', '$total', '$nama_pengambil')";
if (mysqli_query($koneksi, $query)) {
  echo "<script>alert('Data berhasil ditambahkan!'); window.location='dashboard.php';</script>";
} else {
  echo "<script>alert('Gagal menambahkan data!'); window.location='dashboard.php';</script>";
}
?>
