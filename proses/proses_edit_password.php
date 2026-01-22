<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'konek.php';

if (isset($_POST['id'], $_POST['password'], $_POST['konfirmasi'])) {

    $id         = mysqli_real_escape_string($koneksi, $_POST['id']);
    $password   = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    // cek konfirmasi password
    if ($password !== $konfirmasi) {
        $_SESSION['status'] = "danger";
        $_SESSION['pesan']  = "Konfirmasi password tidak sama!";
        header("Location: ../index.php?x=user");
        exit;
    }

    $sql = "UPDATE user SET password='$password' WHERE id='$id'";

    if (mysqli_query($koneksi, $sql)) {
        $_SESSION['status'] = "success";
        $_SESSION['pesan']  = "Password user berhasil diperbarui";
    } else {
        $_SESSION['status'] = "danger";
        $_SESSION['pesan']  = "Password gagal diperbarui: " . mysqli_error($koneksi);
    }

    header("Location: ../index.php?x=user");
    exit();
}
?>
