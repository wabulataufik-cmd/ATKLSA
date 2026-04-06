<?php
include "koneksi.php";

if (isset($_GET['kode'])) {
    $kode = $_GET['kode'];

    $query = $koneksi->query("SELECT namaBarang FROM stok_masuk WHERE kodeBarang = '$kode'");
    $data = $query->fetch_assoc();

    echo json_encode($data);
}
?>
