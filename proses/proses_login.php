<?php
session_start();
include "konek.php";

$username = $_POST['username'] ?? "";
$password = $_POST['password'] ?? "";

if (isset($_POST['submit_validasi'])) {

    // cek user
    $sql   = "SELECT * FROM user WHERE username='$username' AND password='$password'";
    $query = mysqli_query($koneksi, $sql);

    if (!$query) {
        die("Query Error: " . mysqli_error($koneksi));
    }

    $data = mysqli_fetch_assoc($query);

    if ($data) {

        $_SESSION['username'] = $data['username'];
        $_SESSION['level']    = $data['level'];

        header("Location: ../home");
        exit();

    } else {
        header("Location: ../login.php?pesan=gagal");
        exit();
    }
}
?>
