<?php
include 'proses/konek.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ambil ID dari URL (untuk riwayat) atau dari session (untuk pesanan aktif)
$id_pesanan = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_SESSION['order_active']) ? $_SESSION['order_active'] : 0);

if ($id_pesanan == 0) {
    echo "<div class='col-lg-10 mt-3'><div class='alert alert-info'>Silahkan pesan menu terlebih dahulu.</div></div>";
    return;
}

// Query data pesanan - Pastikan kolom uang_bayar dan uang_kembali sudah ada di DB
$query = mysqli_query($koneksi, "SELECT p.*, u.nama AS nama_pelanggan FROM pesanan p LEFT JOIN user u ON p.user_id = u.id WHERE p.id = '$id_pesanan' LIMIT 1");
$p = mysqli_fetch_assoc($query);

if (!$p) {
    echo "<div class='col-lg-10 mt-3'><div class='alert alert-danger'>Data pesanan #$id_pesanan tidak ditemukan.</div></div>";
    return;
}
?>

<style>
    .nota-container {
        max-width: 800px;
        margin: auto;
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
    }

    .nota-header {
        border-bottom: 2px dashed #dee2e6;
        padding-bottom: 20px;
    }

    .table-nota thead th {
        border-top: none;
        color: #6c757d;
        font-size: 0.8rem;
        text-transform: uppercase;
    }

    .bukti-bayar-img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 12px;
        border: 2px solid #f8f9fa;
    }

    .status-banner {
        border-radius: 10px;
        padding: 15px;
        font-weight: 600;
    }

    @media print {
        .no-print {
            display: none;
        }

        .nota-container {
            box-shadow: none;
            border: none;
        }
    }
</style>

<div class="col-lg-10 mt-3 mb-5">
    <div class="card nota-container border-1 shadow-sm">
        <div class="card-body p-4 p-md-5">
            <div class="nota-header d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h4 class="fw-bold text-primary mb-1">PAK GENDIT RESTO</h4>
                    <p class="text-muted small mb-0">Pesanan #<?= $id_pesanan ?></p>
                    <small class="text-muted"><?= date('d M Y, H:i', strtotime($p['created_at'])) ?></small>
                </div>
                <div class="text-end">
                    <span class="badge bg-light text-dark border p-2 px-3 rounded-pill mb-2 d-inline-block">
                        Meja <?= $p['no_meja'] ?>
                    </span>
                    <h6 class="fw-bold mb-0 text-uppercase"><?= htmlspecialchars($p['nama_pelanggan'] ?? 'Pelanggan') ?></h6>
                </div>
            </div>

            <div class="mb-4">
                <?php if ($p['status'] == 'Masuk'): ?>
                    <div class="status-banner bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 text-center text-uppercase">
                        <i class="bi bi-hourglass-split me-2"></i> PESANAN KAMI PROSES
                    </div>
                <?php elseif ($p['status'] == 'Diproses'): ?>
                    <div class="status-banner bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 text-center text-uppercase">
                        <i class="bi bi-fire me-2"></i> PESANAN SEDANG DI PROSES
                    </div>
                <?php elseif ($p['status'] == 'Siap Saji'): ?>
                    <div class="status-banner bg-info bg-opacity-10 text-info border border-info border-opacity-25 text-center text-uppercase">
                        <i class="bi bi-cash me-2"></i> MENUNGGU PEMBAYARAN KASIR
                    </div>
                <?php else: ?>
                    <div class="status-banner bg-success bg-opacity-10 text-success border border-success border-opacity-25 text-center text-uppercase">
                        <i class="bi bi-check-circle-fill me-2"></i> PESANAN SELESAI
                    </div>
                <?php endif; ?>
            </div>

            <div class="row mb-4">
                <div class="col-md-7">
                    <p class="text-muted small mb-1 text-uppercase fw-bold">Metode Pembayaran</p>
                    <h6 class="fw-bold">
                        <?= ($p['metode_bayar'] == 'qris') ? '<i class="bi bi-qr-code"></i> QRIS' : '<i class="bi bi-cash-stack"></i> BAYAR DI KASIR' ?>
                    </h6>
                    <div class="mt-2">
                        <?php if ($p['status_bayar'] == 'Lunas'): ?>
                            <span class="badge bg-success"><i class="bi bi-check-all"></i> PEMBAYARAN LUNAS</span>
                        <?php elseif ($p['status_bayar'] == 'Menunggu Verifikasi'): ?>
                            <span class="badge bg-info text-dark"><i class="bi bi-clock"></i> MENUNGGU VERIFIKASI ADMIN</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">BELUM DI BAYAR</span>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($p['bukti_bayar']): ?>
                    <div class="col-md-5 text-md-end mt-3 mt-md-0">
                        <p class="text-muted small mb-1 text-uppercase fw-bold">Bukti Transfer</p>
                        <img src="assets/img/bukti/<?= $p['bukti_bayar'] ?>" class="bukti-bayar-img shadow-sm cursor-pointer" onclick="window.open(this.src)">
                    </div>
                <?php endif; ?>
            </div>

            <div class="table-responsive">
                <table class="table table-nota mb-0">
                    <thead>
                        <tr>
                            <th>Item Menu</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res_items = mysqli_query($koneksi, "SELECT dp.*, dm.nama_menu FROM detail_pesanan dp JOIN daftar_menu dm ON dp.menu_id = dm.id WHERE dp.pesanan_id = '$id_pesanan'");
                        while ($i = mysqli_fetch_assoc($res_items)): ?>
                            <tr class="align-middle">
                                <td class="py-3">
                                    <div class="fw-bold"><?= $i['nama_menu'] ?></div>
                                    <small class="text-muted"> - Rp <?= number_format($i['harga'], 0, ',', '.') ?></small>
                                </td>
                                <td class="text-center">x<?= $i['qty'] ?></td>
                                <td class="text-end fw-bold">Rp <?= number_format($i['subtotal'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2" class="text-end pt-4 border-0">
                                <h5 class="fw-bold mb-0">TOTAL PEMBAYARAN</h5>
                            </td>
                            <td class="text-end pt-4 border-0">
                                <h5 class="fw-bold text-primary mb-0">Rp <?= number_format($p['total'], 0, ',', '.') ?></h5>
                            </td>
                        </tr>
                        <?php if ($p['status_bayar'] == 'Lunas' && $p['metode_bayar'] != 'qris'): ?>
                            <tr>
                                <td colspan="2" class="text-end py-1 border-0 text-muted">Uang Diterima</td>
                                <td class="text-end py-1 border-0 fw-bold text-dark">
                                    Rp <?= number_format($p['uang_bayar'] ?? 0, 0, ',', '.') ?>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2" class="text-end py-1 border-0 text-muted">Kembalian</td>
                                <td class="text-end py-1 border-0 fw-bold text-success">
                                    Rp <?= number_format($p['uang_kembali'] ?? 0, 0, ',', '.') ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tfoot>
                </table>
            </div>

            <div class="mt-5 text-center text-muted">
                <p class="small mb-1">Terima kasih telah berkunjung di Pak Gendit Resto!</p>
                <div class="mt-4 no-print">
                    <button onclick="window.print()" class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm">
                        <i class="bi bi-printer me-2"></i> Cetak Nota
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($p['status'] != 'Selesai'): ?>
    <script>
        setTimeout(() => {
            location.reload();
        }, 10000);
    </script>
<?php endif; ?>