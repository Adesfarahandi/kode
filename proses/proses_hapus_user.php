<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "konek.php";

if (isset($_POST['submit_delete'])) {

    $id = mysqli_real_escape_string($koneksi, $_POST['id']);

    $sql = "DELETE FROM user WHERE id='$id'";

    if (mysqli_query($koneksi, $sql)) {
        $_SESSION['status'] = "success";
        $_SESSION['pesan']  = "User berhasil dihapus!";
    } else {
        $_SESSION['status'] = "danger";
        $_SESSION['pesan']  = "Gagal menghapus user: " . mysqli_error($koneksi);
    }

    header("Location: ../index.php?x=user");
    exit();
} else {

    header("Location: ../index.php?x=user");
    exit();
}
?>