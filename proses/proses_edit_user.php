<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "konek.php";

if (isset($_POST['submit_edit'])) {

    // ambil data
    $id     = mysqli_real_escape_string($koneksi, $_POST['id']);
    $nama   = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $level  = mysqli_real_escape_string($koneksi, $_POST['level']);
    $no_hp  = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    if (empty($id)) {
        $_SESSION['status'] = "danger";
        $_SESSION['pesan']  = "ID user tidak ditemukan!";
        header("Location: ../index.php?x=user");
        exit();
    }

    $sql = "UPDATE user SET 
                nama   = '$nama',
                level  = '$level',
                no_hp  = '$no_hp',
                alamat = '$alamat'
            WHERE id = '$id'";

    if (mysqli_query($koneksi, $sql)) {
        $_SESSION['status'] = "success";
        $_SESSION['pesan']  = "Data user berhasil diperbarui!";
    } else {
        $_SESSION['status'] = "danger";
        $_SESSION['pesan']  = "Gagal memperbarui data: " . mysqli_error($koneksi);
    }

    header("Location: ../index.php?x=user");
    exit();

} else {
    header("Location: ../index.php?x=user");
    exit();
}
