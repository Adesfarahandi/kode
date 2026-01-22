<?php
include 'konek.php';

$id = $_GET['id'];
$aksi = $_GET['aksi'];
$uang = isset($_GET['uang']) ? (int)$_GET['uang'] : 0;
$kembali = isset($_GET['kembali']) ? (int)$_GET['kembali'] : 0;

if ($aksi == 'proses') {
    mysqli_query($koneksi, "UPDATE pesanan SET status = 'Diproses' WHERE id = '$id'");
} elseif ($aksi == 'siap_saji') {
    mysqli_query($koneksi, "UPDATE pesanan SET status = 'Siap Saji' WHERE id = '$id'");
} elseif ($aksi == 'bayar_final') {
    // Simpan status lunas, status selesai, DAN nominal uang
    mysqli_query($koneksi, "UPDATE pesanan SET 
        status = 'Selesai', 
        status_bayar = 'Lunas', 
        uang_bayar = '$uang', 
        uang_kembali = '$kembali' 
        WHERE id = '$id'");
}

header("Location: ../index.php?x=home");
exit();
