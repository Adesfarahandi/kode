<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "konek.php";

if (isset($_POST['submit_edit'])) {

    $id         = mysqli_real_escape_string($koneksi, $_POST['id']);
    $nama       = mysqli_real_escape_string($koneksi, $_POST['nama_menu']);
    $ket        = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    $kategori   = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $harga      = mysqli_real_escape_string($koneksi, $_POST['harga']);
    $foto_lama  = $_POST['foto_lama'];

    $foto_baru = $foto_lama;

    // CEK JIKA ADA FOTO BARU
    if (!empty($_FILES['foto']['name'])) {

        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_baru = uniqid() . "." . $ext;
        $path = "../assets/img/" . $foto_baru;

        // Upload foto baru
        if (move_uploaded_file($_FILES['foto']['tmp_name'], $path)) {

            // Hapus foto lama
            if (!empty($foto_lama) && file_exists("../assets/img/" . $foto_lama)) {
                unlink("../assets/img/" . $foto_lama);
            }

        } else {
            $_SESSION['status'] = "danger";
            $_SESSION['pesan'] = "Gagal upload foto!";
            header("Location: ../index.php?x=menu");
            exit();
        }
    }

    // UPDATE DATA
    $sql = "UPDATE daftar_menu SET
                nama_menu='$nama',
                keterangan='$ket',
                kategori='$kategori',
                harga='$harga',
                foto='$foto_baru'
            WHERE id='$id'";

    if (mysqli_query($koneksi, $sql)) {
        $_SESSION['status'] = "success";
        $_SESSION['pesan']  = "Menu berhasil diperbarui!";
    } else {
        $_SESSION['status'] = "danger";
        $_SESSION['pesan']  = "Gagal edit menu: " . mysqli_error($koneksi);
    }

    header("Location: ../index.php?x=menu");
    exit();
}
