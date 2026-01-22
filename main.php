<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "proses/konek.php";

$protected_page = ['user', 'menu', 'home'];

$x = $_GET['x'] ?? 'pesan';

if (in_array($x, $protected_page)) {
    if (!isset($_SESSION['username'])) {
        header("Location: login");
        exit;
    }
}

$data = null;
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    $sql   = "SELECT * FROM user WHERE username='$username'";
    $query = mysqli_query($koneksi, $sql);
    $data  = mysqli_fetch_assoc($query);
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pak Gendit Resto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body style="height: 1000px">



    <!-- header -->
    <?php include "Header.php"; ?>
    <!-- end header -->

    <div class="container-lg mt-1">
        <div class="row">
            <!-- sidebar -->
            <?php include "sidebar.php"; ?>
            <!-- end sidebar -->

            <!-- content -->
            <?php include $page; ?>
            <!-- end content -->
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var toastElList = [].slice.call(document.querySelectorAll('.toast'))
            var toastList = toastElList.map(function(toastEl) {
                var toast = new bootstrap.Toast(toastEl, {
                    autohide: true,
                    delay: 5000
                });
                toast.show();
                return toast;
            });
        });
    </script>

</body>