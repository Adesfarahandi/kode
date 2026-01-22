<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "konek.php";

if (isset($_POST['submit_delete'])) {

    $id = mysqli_real_escape_string($koneksi, $_POST['id']);
    $cek = mysqli_query($koneksi, "SELECT foto FROM daftar_menu WHERE id='$id'");
    $data = mysqli_fetch_assoc($cek);

    // hapus foto dari folder
    if ($data && !empty($data['foto'])) {
        $file = "../assets/img/" . $data['foto'];
        if (file_exists($file)) {
            unlink($file);
        }
    }

    $sql = "DELETE FROM daftar_menu WHERE id='$id'";

    if (mysqli_query($koneksi, $sql)) {
        $_SESSION['status'] = "success";
        $_SESSION['pesan']  = "Menu berhasil dihapus!";
    } else {
        $_SESSION['status'] = "danger";
        $_SESSION['pesan']  = "Gagal menghapus menu: " . mysqli_error($koneksi);
    }

    header("Location: ../index.php?x=menu");
    exit();

} else {
    $_SESSION['status'] = "danger";
    $_SESSION['pesan']  = "Akses tidak valid!";
    header("Location: ../index.php?x=menu");
    exit();
}
