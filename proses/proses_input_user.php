<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "konek.php";

if (isset($_POST['submit_validasi'])) {

    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];
    $alamat   = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $no_hp    = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $level    = mysqli_real_escape_string($koneksi, $_POST['level']);


    if (empty($nama) || empty($username) || empty($password) || empty($level)) {
        $_SESSION['status'] = "danger";
        $_SESSION['pesan']  = "Data wajib diisi!";
        header("Location: ../index.php?x=user");
        exit();
    }

    // cek username
    $cek = mysqli_query($koneksi, "SELECT id FROM user WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        $_SESSION['status'] = "danger";
        $_SESSION['pesan']  = "Username sudah digunakan!";
        header("Location: ../index.php?x=user");
        exit();
    }

    $sql = "INSERT INTO user (nama, username, password, level, alamat, no_hp)
            VALUES ('$nama', '$username', '$password', '$level', '$alamat', '$no_hp')";

    if (mysqli_query($koneksi, $sql)) {
        $_SESSION['status'] = "success";
        $_SESSION['pesan']  = "User berhasil ditambahkan!";
    } else {
        $_SESSION['status'] = "danger";
        $_SESSION['pesan']  = "Gagal: " . mysqli_error($koneksi);
    }

    header("Location: ../index.php?x=user");
    exit();
}