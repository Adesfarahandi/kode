<?php
// 1. Inisialisasi Session agar keranjang belanja bisa tersimpan
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'proses/konek.php';

// 2. FUNGSI INTI: LOGIKA KERANJANG (Proses saat tombol Pesan diklik)
if (isset($_POST['tambah_ke_keranjang'])) {
    $id_menu = (int)$_POST['menu_id'];

    // Ambil data menu dari database berdasarkan ID yang dikirim
    $q = mysqli_query($koneksi, "SELECT * FROM daftar_menu WHERE id=$id_menu");
    $m = mysqli_fetch_assoc($q);

    if ($m) {
        // Jika menu belum ada di keranjang, buat data baru
        if (!isset($_SESSION['cart'][$id_menu])) {
            $_SESSION['cart'][$id_menu] = [
                'nama'  => $m['nama_menu'],
                'harga' => $m['harga'],
                'qty'   => 1
            ];
        } else {
            // Jika menu sudah ada, cukup tambah jumlahnya (Quantity)
            $_SESSION['cart'][$id_menu]['qty']++;
        }

        // Refresh halaman agar data tersimpan dan menghindari pengiriman ulang form
        echo "<script>alert('Berhasil ditambah ke keranjang!'); window.location.href='index.php?x=kategori&kategori=" . ($_GET['kategori'] ?? 0) . "';</script>";
    }
}

// 3. FUNGSI INTI: FILTER KATEGORI (Mengatur menu apa yang muncul)
$kategori_aktif = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;
$sql = "SELECT * FROM daftar_menu";

if ($kategori_aktif != 0) {
    // Jika user memilih kategori (bukan 'Semua'), tambahkan perintah WHERE
    $sql .= " WHERE kategori = $kategori_aktif";
}
$sql .= " ORDER BY nama_menu ASC";
$menu = mysqli_query($koneksi, $sql);
?>

<div class="col-lg-10 mt-3">
    <div class="alert alert-primary border shadow-sm d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0 text-navy"><i class="bi bi-book"></i> Daftar Menu</h3>
            <p class="text-muted mb-0">
                Pilih makanan favorit Anda di Pak Gendit Resto
            </p>
        </div>
    </div>

    <div class="mb-2 pb-2 text-nowrap">
        <a href="index.php?x=kategori" class="btn-category <?= $kategori_aktif == 0 ? 'active' : '' ?>">
            <i class="bi bi-collection me-1"></i> Semua
        </a>
        <a href="index.php?x=kategori&kategori=1" class="btn-category <?= $kategori_aktif == 1 ? 'active' : '' ?>"> Makanan </a>
        <a href="index.php?x=kategori&kategori=2" class="btn-category <?= $kategori_aktif == 2 ? 'active' : '' ?>"> Minuman </a>
        <a href="index.php?x=kategori&kategori=3" class="btn-category <?= $kategori_aktif == 3 ? 'active' : '' ?>"> Cemilan </a>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-2">
        <?php if (mysqli_num_rows($menu) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($menu)): ?>
                <div class="col">
                    <div class="card h-100 border-1 shadow-sm card-hover">
                        <div class="position-relative">
                            <img src="assets/img/<?= $row['foto'] ?: 'no-image.png' ?>"
                                class="card-img-top"
                                style="height: 180px; object-fit: cover;">
                        </div>

                        <div class="card-body d-flex flex-column p-3">
                            <h6 class="fw-bold text-dark mb-1"><?= $row['nama_menu'] ?></h6>
                            <p class="small text-muted mb-3 flex-grow-1">
                                <?= substr($row['keterangan'], 0, 70) ?>...
                            </p>

                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <span class="fw-bold text-success fs-5">
                                    Rp <?= number_format($row['harga'], 0, ',', '.') ?>
                                </span>

                                <div class="d-flex gap-1">
                                    <button class="btn btn-warning btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#ModalLiatMenu"
                                        data-nama="<?= htmlspecialchars($row['nama_menu']) ?>"
                                        data-keterangan="<?= htmlspecialchars($row['keterangan']) ?>"
                                        data-harga="<?= $row['harga'] ?>"
                                        data-foto="<?= $row['foto'] ?>">
                                        <i class="bi bi-eye"></i>
                                    </button>

                                    <form method="POST" class="m-0">
                                        <input type="hidden" name="menu_id" value="<?= $row['id'] ?>">
                                        <button type="submit" name="tambah_ke_keranjang" class="btn btn-primary btn-sm px-3">
                                            Pesan
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5 bg-white rounded shadow-sm">
                <i class="bi bi-search fs-1 text-muted"></i>
                <p class="text-muted mt-2">Menu belum tersedia</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal fade" id="ModalLiatMenu" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title fw-bold text-dark">Detail Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body pt-0">
                <div class="text-center mb-4">
                    <img id="lihat-foto" src="" class="img-fluid rounded shadow-sm"
                        style="max-height: 250px; width: 100%;">
                </div>

                <div class="px-2">
                    <div class="d-flex justify-content-between border-bottom pb-2 mb-3">
                        <span class="text-muted small">Nama Menu</span>
                        <span id="lihat-nama" class="fw-bold text-dark text-end"></span>
                    </div>

                    <div class="d-flex justify-content-between border-bottom pb-2 mb-3">
                        <span class="text-muted small">Harga</span>
                        <span id="lihat-harga" class="fw-bold text-success fs-5"></span>
                    </div>

                    <div class="mt-3">
                        <span class="text-muted small d-block mb-1">Keterangan</span>
                        <p id="lihat-keterangan" class="text-dark small lh-sm bg-light p-3 rounded" style="min-height: 80px;"></p>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-category {
        border-radius: 12px;
        padding: 10px 20px;
        margin-right: 8px;
        border: 1px solid #dee2e6;
        color: #495057;
        text-decoration: none;
        background-color: #fff;
        display: inline-block;
        transition: 0.3s;
    }

    .btn-category.active {
        background-color: #0d6efd;
        color: white !important;
        border-color: #0d6efd;
        box-shadow: 0 4px 10px rgba(13, 110, 253, 0.2);
    }
</style>

<script>
    const modalLihat = document.getElementById('ModalLiatMenu')
    if (modalLihat) {
        modalLihat.addEventListener('show.bs.modal', function(event) {
            const btn = event.relatedTarget

            // 1. Tampilkan Nama
            document.getElementById('lihat-nama').innerText = btn.getAttribute('data-nama')

            // 2. Tampilkan Harga (Format Rupiah)
            const harga = btn.getAttribute('data-harga');
            document.getElementById('lihat-harga').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(harga)

            // 3. Tampilkan Keterangan
            const ket = btn.getAttribute('data-keterangan') ? btn.getAttribute('data-keterangan') : "Tidak ada keterangan.";
            document.getElementById('lihat-keterangan').innerText = ket

            // 4. Tampilkan Foto
            const foto = btn.getAttribute('data-foto');
            // Jika kolom foto di database kosong, gunakan gambar default (no-image.png)
            const fotoPath = foto ? 'assets/img/' + foto : 'assets/img/no-image.png';
            document.getElementById('lihat-foto').src = fotoPath;
        })
    }
</script>