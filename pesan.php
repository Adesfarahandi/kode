<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'proses/konek.php';

function rupiah($angka)
{
    return number_format($angka, 0, ',', '.');
}

if (isset($_SESSION['user_phone'])) {
    $phone = $_SESSION['user_phone'];
    $sql_cek = "SELECT p.id 
                FROM pesanan p 
                JOIN user u ON p.user_id = u.id 
                WHERE u.no_hp = '$phone' AND p.status = 'Diproses' 
                LIMIT 1";

    $cek = mysqli_query($koneksi, $sql_cek);

    if ($cek && mysqli_num_rows($cek) > 0) {
        $data = mysqli_fetch_assoc($cek);
        $_SESSION['order_active'] = $data['id'];
        include "detail_pesan.php";
        return;
    }
}

// --- LOGIKA AMBIL DAFTAR MEJA KOSONG ---
// Hanya menampilkan meja yang tidak sedang ada di pesanan aktif (Masuk/Diproses)
$sql_meja = "SELECT * FROM daftar_meja 
            WHERE id_meja NOT IN (
                SELECT no_meja FROM pesanan 
                WHERE status IN ('Masuk', 'Diproses')
            ) ORDER BY id_meja ASC";
$meja_kosong = mysqli_query($koneksi, $sql_meja);
// ---------------------------------------

if (isset($_POST['tambah'])) {
    $id = (int)$_POST['id_menu'];
    $q = mysqli_query($koneksi, "SELECT * FROM daftar_menu WHERE id=$id");
    $m = mysqli_fetch_assoc($q);

    if ($m) {
        if (!isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] = [
                'nama'  => $m['nama_menu'],
                'harga' => $m['harga'],
                'qty'   => 1
            ];
        } else {
            $_SESSION['cart'][$id]['qty']++;
        }
    }
}

if (isset($_POST['plus'])) {
    $id = (int)$_POST['id'];
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['qty']++;
    }
}

if (isset($_POST['minus'])) {
    $id = (int)$_POST['id'];
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['qty']--;
        if ($_SESSION['cart'][$id]['qty'] <= 0) {
            unset($_SESSION['cart'][$id]);
        }
    }
}

$kategori_aktif = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;
$sql = "SELECT * FROM daftar_menu";
if ($kategori_aktif != 0) {
    $sql .= " WHERE kategori = $kategori_aktif";
}
$sql .= " ORDER BY kategori, nama_menu";
$menu = mysqli_query($koneksi, $sql);
?>

<style>
    .btn-category {
        border-radius: 8px;
        padding: 6px 15px;
        margin-right: 5px;
        border: 1px solid #dee2e6;
        color: #6c757d;
        text-decoration: none;
        background-color: #f8f9fa;
        transition: 0.3s;
    }

    .btn-category.active {
        background-color: #0d6efd;
        color: white;
        border-color: #0d6efd;
    }

    .menu-card,
    .cart-card {
        border-radius: 10px;
    }

    .sticky-cart {
        top: 90px;
    }

    .btn-xs {
        padding: 2px 6px;
        font-size: 0.75rem;
    }
</style>

<div class="col-lg-10 mt-3">
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="alert alert-primary d-flex align-items-center shadow-sm">
                <i class="bi bi-cart4 fs-4 me-3"></i>
                <div>
                    <strong>Selamat datang di Pak Gendit Resto</strong><br>
                    <small>Pilih menu favorit Anda. Harga kaki lima rasa bintang lima.</small>
                </div>
            </div>

            <div class="mb-3">
                <a href="index.php?x=pesan" class="btn-category <?= $kategori_aktif == 0 ? 'active' : '' ?>">Semua</a>
                <a href="index.php?x=pesan&kategori=1" class="btn-category <?= $kategori_aktif == 1 ? 'active' : '' ?>">Makanan</a>
                <a href="index.php?x=pesan&kategori=2" class="btn-category <?= $kategori_aktif == 2 ? 'active' : '' ?>">Minuman</a>
                <a href="index.php?x=pesan&kategori=3" class="btn-category <?= $kategori_aktif == 3 ? 'active' : '' ?>">Cemilan</a>
            </div>

            <div class="row row-cols-1 row-cols-md-2 g-3">
                <?php while ($row = mysqli_fetch_assoc($menu)): ?>
                    <div class="col">
                        <div class="card menu-card h-100 border-1 shadow-sm">
                            <div class="row g-0 h-100">
                                <div class="col-4 p-2">
                                    <img src="assets/img/<?= $row['foto'] ?: 'no-image.png' ?>" class="img-fluid rounded" style="height:110px; width:100%; object-fit:cover;">
                                </div>
                                <div class="col-8">
                                    <div class="card-body p-2 d-flex flex-column h-100">
                                        <h6 class="fw-bold mb-1"><?= $row['nama_menu'] ?></h6>
                                        <small class="text-muted mb-2"><?= $row['keterangan'] ?></small>
                                        <div class="mt-auto d-flex justify-content-between align-items-center">
                                            <span class="fw-bold text-success">Rp <?= rupiah($row['harga']) ?></span>
                                            <form method="post">
                                                <input type="hidden" name="id_menu" value="<?= $row['id'] ?>">
                                                <button type="submit" name="tambah" class="btn btn-primary btn-sm rounded-pill"><i class="bi bi-plus-lg"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card sticky-top sticky-cart border-2 shadow-sm">
                <div class="card-header bg-white text-center fw-bold py-3">Keranjang Pesanan</div>
                <div class="card-body p-3" style="max-height:450px; overflow-y:auto;">
                    <?php
                    $total = 0;
                    if (!empty($_SESSION['cart'])):
                        foreach ($_SESSION['cart'] as $id => $item):
                            $subtotal = $item['harga'] * $item['qty'];
                            $total += $subtotal;
                    ?>
                            <div class="border-bottom mb-2 pb-2">
                                <div class="d-flex justify-content-between">
                                    <span class="fw-bold small"><?= $item['nama'] ?></span>
                                    <span class="small">Rp <?= rupiah($subtotal) ?></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <small class="text-muted">Rp <?= rupiah($item['harga']) ?></small>
                                    <div class="d-flex align-items-center gap-2">
                                        <form method="post" class="d-inline">
                                            <input type="hidden" name="id" value="<?= $id ?>">
                                            <button name="minus" class="btn btn-outline-danger btn-xs"><i class="bi bi-dash"></i></button>
                                        </form>
                                        <span class="fw-bold small"><?= $item['qty'] ?></span>
                                        <form method="post" class="d-inline">
                                            <input type="hidden" name="id" value="<?= $id ?>">
                                            <button name="plus" class="btn btn-outline-success btn-xs"><i class="bi bi-plus"></i></button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center text-muted py-5">Keranjang kosong</div>
                    <?php endif; ?>
                </div>

                <div class="card-footer bg-white border-0 p-3">
                    <div class="d-flex justify-content-between fw-bold mb-3 fs-5">
                        <span>Total</span>
                        <span class="text-primary">Rp <?= rupiah($total) ?></span>
                    </div>

                    <button class="btn btn-primary w-100 mb-2 py-2 fw-bold" data-bs-toggle="modal" data-bs-target="#modalPelanggan" onclick="setMetode('qris')" <?= empty($_SESSION['cart']) ? 'disabled' : '' ?>>
                        <i class="bi bi-qr-code-scan me-2"></i> Bayar QRIS
                    </button>

                    <button class="btn btn-outline-primary w-100 py-2 fw-bold" data-bs-toggle="modal" data-bs-target="#modalPelanggan" onclick="setMetode('nanti')" <?= empty($_SESSION['cart']) ? 'disabled' : '' ?>>
                        <i class="bi bi-cash me-2"></i> Bayar Di Kasir
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalPelanggan" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form method="POST" action="proses/proses_pelanggan.php" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Konfirmasi Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="metode" id="input_metode">

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Pemesan</label>
                        <input type="text" name="nama" class="form-control" value="<?= $_SESSION['nama_user'] ?? '' ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nomor WhatsApp</label>
                        <input type="text" name="no_hp" class="form-control" value="<?= $_SESSION['user_phone'] ?? '' ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-danger">Nomor Meja (Pilih Meja Yang Masih Kosong)</label>
                        <select name="no_meja" class="form-select" required>
                            <option value="">Pilih Meja</option>
                            <?php if (mysqli_num_rows($meja_kosong) > 0): ?>
                                <?php while ($m = mysqli_fetch_assoc($meja_kosong)): ?>
                                    <option value="<?= $m['id_meja'] ?>">Nomor <?= $m['id_meja'] ?></option>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <option value="" disabled>Maaf, semua meja penuh.</option>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div id="kontainer_qris" style="display: none;">
                        <div class="text-center p-3 bg-light rounded border mb-3">
                            <strong>Scan QRIS:</strong><br>
                            <img src="assets/img/qris1.jpeg" style="max-width:200px;" class="img-thumbnail my-2">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Upload Bukti Pembayaran</label>
                            <input type="file" name="bukti_bayar" id="input_bukti" class="form-control" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" name="buat_pelanggan" class="btn btn-primary w-100 py-2 fw-bold">Kirim Pesanan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function setMetode(val) {
        document.getElementById('input_metode').value = val;
        const qrisSection = document.getElementById('kontainer_qris');
        const inputBukti = document.getElementById('input_bukti');
        if (val === 'qris') {
            qrisSection.style.display = 'block';
            inputBukti.required = true;
        } else {
            qrisSection.style.display = 'none';
            inputBukti.required = false;
        }
    }
</script>