<?php
session_start();
include 'konek.php';

if (isset($_POST['buat_pelanggan'])) {
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $no_hp    = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $no_meja  = (int)$_POST['no_meja'];
    $metode   = mysqli_real_escape_string($koneksi, $_POST['metode']);
    
    $cek_meja = mysqli_query($koneksi, "SELECT id FROM pesanan WHERE no_meja = '$no_meja' AND status IN ('Masuk', 'Diproses')");

    if (mysqli_num_rows($cek_meja) > 0) {
        echo "<script>alert('Maaf, meja nomor $no_meja baru saja dipesan oleh pelanggan lain. Silahkan pilih meja lain.'); window.history.back();</script>";
        exit();
    }

    // Persiapan bukti qris
    $nama_file_bukti = null;
    $status_bayar = 'Belum Bayar';

    if ($metode == 'qris') {
        $status_bayar = 'Menunggu Verifikasi';
        if (isset($_FILES['bukti_bayar']) && $_FILES['bukti_bayar']['error'] == 0) {
            $target_dir = "../assets/img/bukti/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            $ext = pathinfo($_FILES["bukti_bayar"]["name"], PATHINFO_EXTENSION);
            $nama_file_bukti = "BUKTI_" . time() . "_" . rand(100, 999) . "." . $ext;
            move_uploaded_file($_FILES["bukti_bayar"]["tmp_name"], $target_dir . $nama_file_bukti);
        }
    }

    // Proses User (Login/Register otomatis)
    $cek_user = mysqli_query($koneksi, "SELECT id FROM user WHERE no_hp = '$no_hp'");
    if (mysqli_num_rows($cek_user) > 0) {
        $user_id = mysqli_fetch_assoc($cek_user)['id'];
    } else {
        $pass = password_hash('12345', PASSWORD_DEFAULT);
        mysqli_query($koneksi, "INSERT INTO user (nama, username, password, level, no_hp) VALUES ('$nama', '$no_hp', '$pass', '3', '$no_hp')");
        $user_id = mysqli_insert_id($koneksi);
    }

    // Hitung total belanja dari session cart
    $total = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total += ($item['harga'] * $item['qty']);
        }
    }

    // Simpan data ke tabel pesanan
    $query_pesan = "INSERT INTO pesanan (user_id, no_meja, total, status, metode_bayar, bukti_bayar, status_bayar, created_at) 
                    VALUES ('$user_id', '$no_meja', '$total', 'Masuk', '$metode', '$nama_file_bukti', '$status_bayar', NOW())";

    if (mysqli_query($koneksi, $query_pesan)) {
        $pesanan_id = mysqli_insert_id($koneksi);
        $_SESSION['order_active'] = $pesanan_id;
        $_SESSION['user_phone'] = $no_hp;
        $_SESSION['nama_user'] = $nama;

        // Simpan detail pesanan (item per item)
        foreach ($_SESSION['cart'] as $id_menu => $item) {
            $h = $item['harga'];
            $q = $item['qty'];
            $s = $h * $q;
            mysqli_query($koneksi, "INSERT INTO detail_pesanan (pesanan_id, user_id, menu_id, harga, qty, subtotal) 
                        VALUES ('$pesanan_id', '$user_id', '$id_menu', '$h', '$q', '$s')");
        }

        // Hapus keranjang setelah sukses
        unset($_SESSION['cart']);
        header("Location: ../index.php?x=detail_pesan&id=$pesanan_id");
        exit();
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
