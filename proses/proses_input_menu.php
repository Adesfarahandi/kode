<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "konek.php";

if (isset($_POST['submit_validasi'])) {

    $nama_menu  = mysqli_real_escape_string($koneksi, $_POST['nama_menu']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    $kategori   = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $harga      = mysqli_real_escape_string($koneksi, $_POST['harga']);

    if (empty($nama_menu) || empty($harga) || empty($kategori)) {
        $_SESSION['status'] = "danger";
        $_SESSION['pesan']  = "Data wajib diisi!";
        header("Location: ../index.php?x=menu");
        exit();
    }

    $foto_nama = null;
    if (!empty($_FILES['foto']['name'])) {
        $folder = "../assets/img/";
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_nama = uniqid() . "." . $ext;

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array(strtolower($ext), $allowed)) {
            $_SESSION['status'] = "danger";
            $_SESSION['pesan']  = "Format foto tidak valid!";
            header("Location: ../index.php?x=menu");
            exit();
        }

        move_uploaded_file($_FILES['foto']['tmp_name'], $folder . $foto_nama);
    }


    $sql = "INSERT INTO daftar_menu (nama_menu, keterangan, kategori, harga, foto)
            VALUES ('$nama_menu', '$keterangan', '$kategori', '$harga', '$foto_nama')";

    if (mysqli_query($koneksi, $sql)) {
        $_SESSION['status'] = "success";
        $_SESSION['pesan']  = "Menu berhasil ditambahkan!";
    } else {
        $_SESSION['status'] = "danger";
        $_SESSION['pesan']  = "Gagal menambah menu: " . mysqli_error($koneksi);
    }

    header("Location: ../index.php?x=menu");
    exit();
}
