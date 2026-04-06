<?php
include "koneksi.php";
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if (isset($_POST['submit'])) {
    $err = "";
    $success = "";

    $file_name = $_FILES['filexls']['name'];
    $file_data = $_FILES['filexls']['tmp_name'];

    if (empty($file_name)) {
        $err .= "<li>Silakan masukkan file yang kamu inginkan.</li>";
    } else {
        $ekstensi = pathinfo($file_name, PATHINFO_EXTENSION);
        $ekstensi_allowed = array("xls", "xlsx");

        if (!in_array($ekstensi, $ekstensi_allowed)) {
            $err .= "<li>File harus bertipe xls atau xlsx. File yang kamu upload: <b>$file_name</b> bertipe <b>$ekstensi</b></li>";
        }
    }

    if (empty($err)) {
        try {
            $reader = IOFactory::createReaderForFile($file_data);
            $spreadsheet = $reader->load($file_data);
            $sheetData = $spreadsheet->getActiveSheet()->toArray();

            $jumlahData = 0;

            for ($i = 1; $i < count($sheetData); $i++) {
                $row = $sheetData[$i];

                $kodeBarang = isset($row[1]) ? mysqli_real_escape_string($koneksi, $row[1]) : '';
                $namaBarang         = isset($row[2]) ? mysqli_real_escape_string($koneksi, $row[2]) : '';
                $tanggalMasuk      = isset($row[3]) ? mysqli_real_escape_string($koneksi, $row[3]) : '';
                $jumlah      = isset($row[4]) ? mysqli_real_escape_string($koneksi, $row[4]) : '';


                // Lewati baris kosong
                if ($kodeBarang === "" && $namaBarang === "" && $tanggalMasuk === ""  && $jumlah === "") {
                    continue;
                }

                // Simpan ke database
                $query = "INSERT INTO stok_masuk (kodeBarang, namaBarang, tanggalMasuk, jumlah) VALUES ('$kodeBarang', '$namaBarang', '$tanggalMasuk', '$jumlah')";
                mysqli_query($koneksi, $query);

                $jumlahData++;
            }

            $success = "Berhasil menyimpan $jumlahData data ke database.";
            header("Location: dashboard.php?success= " . urlencode($success));
            exit;

        } catch (Exception $e) {
            $err .= "<li>Terjadi kesalahan saat membaca file: " . $e->getMessage() . "</li>";
        }
    }

    // Jika ada error, redirect dengan pesan error
    if (!empty($err)) {
        header("Location: dashboard.php?success=" . urlencode(strip_tags($err)));
        exit;
    }
}
?>