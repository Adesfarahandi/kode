<?php
include 'proses/konek.php';

$tgl_filter = isset($_GET['tgl']) ? $_GET['tgl'] : date('Y-m-d');
$metode_filter = isset($_GET['metode']) ? $_GET['metode'] : '';

$data_total = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) total FROM pesanan"));
$data_duit = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total) total FROM pesanan WHERE status_bayar='Lunas'"));

// --- 1. PESANAN MASUK ---
$sql_masuk = mysqli_query($koneksi, "SELECT p.*, u.nama AS nama_user FROM pesanan p LEFT JOIN user u ON p.user_id = u.id WHERE p.status = 'Masuk' ORDER BY p.id DESC");

// --- 2. DIPROSES ---
$sql_proses = mysqli_query($koneksi, "SELECT p.*, u.nama AS nama_user FROM pesanan p LEFT JOIN user u ON p.user_id = u.id WHERE p.status = 'Diproses' ORDER BY p.id DESC");

// --- 3. PEMBAYARAN ---
$sql_pembayaran = mysqli_query($koneksi, "SELECT p.*, u.nama AS nama_user FROM pesanan p LEFT JOIN user u ON p.user_id = u.id WHERE p.status_bayar != 'Lunas' AND p.status != 'Selesai' ORDER BY p.id DESC");

// --- 4. RIWAYAT PESANAN ---
$query_riwayat = "SELECT p.*, u.nama AS nama_user FROM pesanan p 
                LEFT JOIN user u ON p.user_id = u.id 
                WHERE p.status = 'Selesai' AND p.status_bayar = 'Lunas'";

$query_riwayat .= " AND DATE(p.created_at) = '$tgl_filter'";

if ($metode_filter != '') {
    $query_riwayat .= " AND p.metode_bayar LIKE '$metode_filter'";
}

$query_riwayat .= " ORDER BY p.id DESC";
$sql_riwayat = mysqli_query($koneksi, $query_riwayat);
?>

<div class="col-lg-10 mt-3">
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="p-3 border-0 shadow-sm bg-warning rounded-3 text-white">
                <small class="d-block fw-bold opacity-75">TOTAL PESANAN</small>
                <h4 class="fw-bold mb-0"><?= $data_total['total'] ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3 border-0 shadow-sm bg-success rounded-3 text-white">
                <small class="d-block fw-bold opacity-75">TOTAL PENDAPATAN</small>
                <h4 class="fw-bold mb-0">Rp <?= number_format($data_duit['total'] ?? 0, 0, ',', '.') ?></h4>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <h6 class="fw-bold text-danger border-bottom pb-2"><i class="bi bi-plus-square-fill me-2"></i> 1. PESANAN MASUK</h6>
            <div class="row g-3">
                <?php if (mysqli_num_rows($sql_masuk) > 0): ?>
                    <?php while ($p = mysqli_fetch_assoc($sql_masuk)): ?>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm rounded-3">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span class="badge bg-danger">MEJA <?= $p['no_meja'] ?></span>
                                        <small class="text-muted"><?= date('H:i', strtotime($p['created_at'])) ?></small>
                                    </div>
                                    <h6 class="fw-bold small mb-3 text-truncate"><?= strtoupper($p['nama_user']) ?></h6>
                                    <div class="d-grid">
                                        <a href="proses/proses_validasi.php?id=<?= $p['id'] ?>&aksi=proses" class="btn btn-sm btn-success rounded-pill">Terima Pesanan</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-muted small px-3">Tidak ada pesanan masuk.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <h6 class="fw-bold text-primary border-bottom pb-2"><i class="bi bi-gear-fill me-2"></i> 2. SEDANG DIPROSES</h6>
            <div class="row g-3">
                <?php if (mysqli_num_rows($sql_proses) > 0): ?>
                    <?php while ($p = mysqli_fetch_assoc($sql_proses)): ?>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm rounded-3">
                                <div class="card-body p-3">
                                    <div class="fw-bold small mb-2">
                                        MEJA <?= $p['no_me_ja'] ?? $p['no_meja'] ?> - <span class="text-primary"><?= strtoupper($p['nama_user']) ?></span>
                                    </div>
                                    <div class="small text-muted bg-light p-2 rounded mb-3" style="font-size: 0.75rem;">
                                        <?php
                                        $idp = $p['id'];
                                        $items = mysqli_query($koneksi, "SELECT dp.qty, dm.nama_menu FROM detail_pesanan dp JOIN daftar_menu dm ON dp.menu_id = dm.id WHERE dp.pesanan_id = $idp");
                                        while ($it = mysqli_fetch_assoc($items)) echo "• " . $it['nama_menu'] . " (x" . $it['qty'] . ")<br>";
                                        ?>
                                    </div>
                                    <div class="d-grid">
                                        <a href="proses/proses_validasi.php?id=<?= $p['id'] ?>&aksi=siap_saji" class="btn btn-sm btn-primary rounded-pill text-white">Sajikan Pesanan</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-muted small px-3">Tidak ada pesanan diproses.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <h6 class="fw-bold text-success border-bottom pb-2"><i class="bi bi-cash-stack me-2"></i> 3. PEMBAYARAN</h6>
            <div class="row g-3">
                <?php if (mysqli_num_rows($sql_pembayaran) > 0): ?>
                    <?php while ($pb = mysqli_fetch_assoc($sql_pembayaran)): ?>
                        <div class="col-md-3">
                            <div class="card border-0 shadow-sm rounded-3">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                                        <span class="fw-bold text-success small">MEJA <?= $pb['no_meja'] ?> - <?= strtoupper($pb['nama_user']) ?></span>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Rp <?= number_format($pb['total'], 0, ',', '.') ?></span>
                                    </div>

                                    <?php if ($pb['status_bayar'] == 'Menunggu Verifikasi'): ?>
                                        <div class="d-grid gap-1">
                                            <a href="assets/img/bukti/<?= $pb['bukti_bayar'] ?>" target="_blank" class="btn btn-xs btn-info text-white py-1 rounded-pill" style="font-size: 0.65rem;">BUKTI TRANSAKSI</a>
                                            <a href="proses/proses_validasi.php?id=<?= $pb['id'] ?>&aksi=bayar_final" class="btn btn-xs btn-success py-1 rounded-pill" style="font-size: 0.65rem;">LUNAS</a>
                                        </div>
                                    <?php else: ?>
                                        <div class="p-2 rounded bg-light border border-success-subtle">
                                            <div class="input-group input-group-sm mb-1">
                                                <span class="input-group-text py-0 bg-white text-success fw-bold" style="font-size: 0.7rem;">Rp</span>
                                                <input type="number" class="form-control input-uang py-0 fw-bold" data-total="<?= $pb['total'] ?>" id="bayar_<?= $pb['id'] ?>" placeholder="Bayar..." style="font-size: 0.75rem;">
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center px-1">
                                                <small class="text-muted" style="font-size: 0.65rem;">Kembali: <span class="fw-bold text-danger" id="kembali_<?= $pb['id'] ?>">0</span></small>
                                                <a href="#" class="btn btn-xs btn-success fw-bold disabled btn-lunas py-1 px-3 rounded-pill" id="btn_<?= $pb['id'] ?>" style="font-size: 0.65rem;">LUNAS</a>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-muted small px-3">Tidak ada pembayaran masuk.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="d-md-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                <h6 class="fw-bold text-muted mb-0"><i class="bi bi-clock-history me-2"></i> 4. RIWAYAT PESANAN</h6>

                <form method="GET" action="" class="d-flex gap-2 mt-2 mt-md-0">
                    <?php if (isset($_GET['x'])): ?>
                        <input type="hidden" name="x" value="<?= $_GET['x'] ?>">
                    <?php endif; ?>

                    <input type="date" name="tgl" class="form-control form-control-sm" value="<?= $tgl_filter ?>">

                    <select name="metode" class="form-select form-select-sm">
                        <option value="">Semua Metode</option>
                        <option value="nanti" <?= ($metode_filter == 'nanti') ? 'selected' : '' ?>>KASIR</option>
                        <option value="qris" <?= ($metode_filter == 'qris') ? 'selected' : '' ?>>QRIS</option>
                    </select>

                    <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i> Cari </button>
                    <a href="index.php?x=<?= $_GET['x'] ?? 'dashboard' ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-arrow-clockwise"></i> Reset </a>
                </form>
            </div>

            <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 text-center small" style="font-size: 0.8rem;">
                        <thead class="table-light text-muted">
                            <tr>
                                <th class="py-3">MEJA</th>
                                <th class="py-3 text-start">PELANGGAN</th>
                                <th class="py-3">TOTAL</th>
                                <th class="py-3">METODE</th>
                                <th class="py-3">WAKTU</th>
                                <th class="py-3">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($sql_riwayat) > 0): ?>
                                <?php while ($r = mysqli_fetch_assoc($sql_riwayat)): ?>
                                    <tr class="align-middle">
                                        <td class="fw-bold text-success"><?= $r['no_meja'] ?></td>
                                        <td class="text-start fw-semibold"><?= strtoupper($r['nama_user']) ?></td>
                                        <td class="fw-bold">Rp <?= number_format($r['total'], 0, ',', '.') ?></td>
                                        <td>
                                            <span class="badge bg-light text-dark border fw-normal">
                                                <?= (strtolower($r['metode_bayar']) == 'nanti') ? 'KASIR' : 'QRIS' ?>
                                            </span>
                                        </td>
                                        <td class="text-muted"><?= date('H:i', strtotime($r['created_at'])) ?></td>
                                        <td><a href="index.php?x=detail_pesan&id=<?= $r['id'] ?>" class="btn btn-xs btn-outline-success rounded-pill px-3 py-1">Detail</a></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="py-4 text-muted">Belum ada transaksi sesuai filter.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.input-uang').forEach(input => {
        input.addEventListener('input', function() {
            const total = parseInt(this.getAttribute('data-total'));
            const bayar = parseInt(this.value) || 0;
            const id = this.id.split('_')[1];
            const kembaliSpan = document.getElementById('kembali_' + id);
            const btnLunas = document.getElementById('btn_' + id);
            const selisih = bayar - total;

            if (selisih >= 0) {
                kembaliSpan.innerText = new Intl.NumberFormat('id-ID').format(selisih);
                kembaliSpan.classList.remove('text-danger');
                btnLunas.classList.remove('disabled');
            } else {
                kembaliSpan.innerText = "Kurang!";
                kembaliSpan.classList.add('text-danger');
                btnLunas.classList.add('disabled');
            }
        });
    });

    document.querySelectorAll('.btn-lunas').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const id = this.id.split('_')[1];
            const uang = document.getElementById('bayar_' + id).value;
            const kembali = document.getElementById('kembali_' + id).innerText.replace(/\./g, '');
            window.location.href = `proses/proses_validasi.php?id=${id}&aksi=bayar_final&uang=${uang}&kembali=${kembali}`;
        });
    });

    <?php if ($tgl_filter == date('Y-m-d')): ?>
        setTimeout(() => {
            location.reload();
        }, 30000);
    <?php endif; ?>
</script>