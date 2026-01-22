<?php
include 'proses/konek.php';

$result = [];

$where = "";
if (isset($_GET['kategori']) && $_GET['kategori'] != "") {
    $id_kat = (int) $_GET['kategori'];
    $where = " WHERE d.kategori = $id_kat";
}

$sql = "SELECT d.*, k.nama_kategori 
        FROM daftar_menu d
        LEFT JOIN kategori k ON d.kategori = k.id_kat
        $where
        ORDER BY d.id DESC";

$query = mysqli_query($koneksi, $sql);

if (!$query) {
    die("Query error: " . mysqli_error($koneksi));
}

while ($row = mysqli_fetch_assoc($query)) {
    $result[] = $row;
}
?>



<div class="col-lg-10 mt-2">
    <div class="card">
        <div class="card-header"> Daftar Menu</div>

        <div class="card-body">
            <div class="d-flex justify-content-end mb-2">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ModalTambahMenu">
                    Tambah Menu
                </button>
            </div>

            <!-- MODAL TAMBAH menu -->
            <div class="modal fade" id="ModalTambahMenu" tabindex="-1">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">

                        <form action="proses/proses_input_menu.php" method="post" enctype="multipart/form-data">

                            <div class="modal-body">
                                <div class="row g-2">
                                    <div class="col-md-12">
                                        <div class="form-floating">
                                            <input type="text" name="nama_menu" class="form-control" placeholder="Nama Menu" required>
                                            <label>Nama Menu</label>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-floating">
                                            <textarea name="keterangan" class="form-control" placeholder="Keterangan"></textarea>
                                            <label>Keterangan</label>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-floating">
                                            <select name="kategori" id="edit-level" class="form-select" required>
                                                <option value='1'>Makanan</option>
                                                <option value='2'>Minuman</option>
                                                <option value='3'>Cemilan</option>
                                            </select>
                                            <label>Katergori</label>
                                        </div>
                                    </div>

                                    <div class="col-md-8">
                                        <div class="form-floating">
                                            <input type="" name="harga" class="form-control" placeholder="Harga" required>
                                            <label>Harga</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Foto Menu</label>
                                            <input type="file" name="foto" class="form-control" accept="image/*">
                                        </div>
                                    </div>

                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" name="submit_validasi" class="btn btn-primary">Simpan</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- END MODAL Tambah menu  -->

            <!-- MODAL edit menu -->
            <div class="modal fade" id="ModalEditMenu" tabindex="-1">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">

                        <form action="proses/proses_edit_menu.php" method="post" enctype="multipart/form-data">

                            <div class="modal-header">
                                <h5 class="modal-title">Edit Menu</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <input type="hidden" name="id" id="edit-id">
                                <input type="hidden" name="foto_lama" id="edit-foto-lama">

                                <div class="row g-2">

                                    <div class="col-md-12">
                                        <div class="form-floating">
                                            <input type="text" name="nama_menu" id="edit-nama" class="form-control" required>
                                            <label>Nama Menu</label>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-floating">
                                            <input type="text" name="keterangan" id="edit-keterangan" class="form-control" required>
                                            <label>Keterangan</label>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-floating">
                                            <select name="kategori" id="edit-kategori" class="form-select" required>
                                                <option value="1">Makanan</option>
                                                <option value="2">Minuman</option>
                                                <option value="3">Cemilan</option>
                                            </select>
                                            <label>Kategori</label>
                                        </div>
                                    </div>

                                    <div class="col-md-8">
                                        <div class="form-floating">
                                            <input type="number" name="harga" id="edit-harga" class="form-control" required>
                                            <label>Harga</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Foto Menu</label>
                                        <input type="file" name="foto" class="form-control" accept="image/*">
                                        <small class="text-muted">Kosongkan jika tidak ingin mengganti foto</small>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" name="submit_edit" class="btn btn-primary">Simpan Perubahan</button>
                                    </div>

                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
            <!-- END MODAL Edit -->

            <!-- MODAL LIHAT MENU -->
            <div class="modal fade" id="ModalLiatMenu" tabindex="-1">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Detail Menu</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <div class="row g-3">

                                <!-- FOTO -->
                                <div class="col-md-4 text-center">
                                    <img id="lihat-foto"
                                        src="assets/img/no-image.png"
                                        class="img-fluid rounded border"
                                        style="max-height:200px">
                                </div>

                                <!-- DATA -->
                                <div class="col-md-8">
                                    <div class="mb-2">
                                        <label class="form-label">Nama Menu</label>
                                        <input type="text" id="lihat-nama" class="form-control" readonly>
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label">Keterangan</label>
                                        <textarea id="lihat-keterangan" class="form-control" rows="3" readonly></textarea>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label">Kategori</label>
                                            <input type="text" id="lihat-kategori" class="form-control" readonly>
                                        </div>

                                        <div class="col-md-6 mb-2">
                                            <label class="form-label">Harga</label>
                                            <input type="text" id="lihat-harga" class="form-control" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END MODAL LIHAT MENU -->


            <!-- MODAL HAPUS USER -->
            <div class="modal fade" id="ModalHapusMenu" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form action="proses/proses_hapus_menu.php" method="post">
                            <div class="modal-header">
                                <h5 class="modal-title">Konfirmasi Hapus Menu</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="id" id="delete-id"> Apakah Anda yakin ingin menghapus menu ini <b id="delete-nama"></b>?
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" name="submit_delete" class="btn btn-danger">Hapus Sekarang</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- END MODAL HAPUS USER -->

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto Menu</th>
                            <th>Nama Menu</th>
                            <th>Keterangan</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($result)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    Data menu belum tersedia
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1;
                            foreach ($result as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <?php if ($row['foto']): ?>
                                            <img src="assets/img/<?= $row['foto'] ?>" class="img-thumbnail" width="200">
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $row['nama_menu'] ?></td>
                                    <td><?= $row['keterangan'] ?></td>
                                    <td><?= $row['nama_kategori'] ?></td>
                                    <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                                    <td>
                                        <div class="d-flex justify-content-center align-items-center gap-1">
                                            <button class="btn btn-info btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#ModalLiatMenu"
                                                data-id="<?= $row['id'] ?>"
                                                data-nama="<?= $row['nama_menu'] ?>"
                                                data-keterangan="<?= $row['keterangan'] ?>"
                                                data-kategori="<?= $row['kategori'] ?>"
                                                data-harga="<?= $row['harga'] ?>"
                                                data-foto="<?= $row['foto'] ?>">
                                                <i class="bi bi-eye"></i>
                                            </button>

                                            <button class="btn btn-success btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#ModalEditMenu"
                                                data-id="<?= $row['id'] ?>"
                                                data-nama="<?= $row['nama_menu'] ?>"
                                                data-keterangan="<?= $row['keterangan'] ?>"
                                                data-kategori="<?= $row['kategori'] ?>"
                                                data-harga="<?= $row['harga'] ?>"
                                                data-foto="<?= $row['foto'] ?>">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <button class="btn btn-danger btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#ModalHapusMenu"
                                                data-id="<?= $row['id'] ?>"
                                                data-nama="<?= $row['nama_menu'] ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <?php if (isset($_SESSION['status'])) : ?>
        <div id="liveToast" class="toast show align-items-center text-white bg-<?= ($_SESSION['status'] == 'success') ? 'success' : 'danger' ?> border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <?= $_SESSION['pesan'] ?>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
        <?php
        unset($_SESSION['status']);
        unset($_SESSION['pesan']);
        ?>
    <?php endif; ?>
</div>

<script>
    const editModal = document.getElementById('ModalEditMenu')
    if (editModal) {
        editModal.addEventListener('show.bs.modal', e => {
            const btn = e.relatedTarget
            document.getElementById('edit-id').value = btn.dataset.id
            document.getElementById('edit-nama').value = btn.dataset.nama
            document.getElementById('edit-keterangan').value = btn.dataset.keterangan
            document.getElementById('edit-kategori').value = btn.dataset.kategori
            document.getElementById('edit-harga').value = btn.dataset.harga
            document.getElementById('edit-foto-lama').value = btn.dataset.foto
        })
    }


    const hapusModal = document.getElementById('ModalHapusMenu')
    if (hapusModal) {
        hapusModal.addEventListener('show.bs.modal', e => {
            const btn = e.relatedTarget
            document.getElementById('delete-id').value = btn.dataset.id
            document.getElementById('delete-nama').innerHTML = btn.dataset.nama
        })
    }

    document.addEventListener('DOMContentLoaded', function() {
        var toastElList = [].slice.call(document.querySelectorAll('.toast'))
        var toastList = toastElList.map(function(toastEl) {
            return new bootstrap.Toast(toastEl).show()
        })
    });


    const modalLihat = document.getElementById('ModalLiatMenu')
    if (modalLihat) {
        modalLihat.addEventListener('show.bs.modal', e => {
            const btn = e.relatedTarget

            document.getElementById('lihat-nama').value = btn.dataset.nama
            document.getElementById('lihat-keterangan').value = btn.dataset.keterangan

            let kategori = ''
            if (btn.dataset.kategori == 1) kategori = 'Makanan'
            else if (btn.dataset.kategori == 2) kategori = 'Minuman'
            else if (btn.dataset.kategori == 3) kategori = 'Cemilan'

            document.getElementById('lihat-kategori').value = kategori
            document.getElementById('lihat-harga').value =
                'Rp ' + new Intl.NumberFormat('id-ID').format(btn.dataset.harga)

            document.getElementById('lihat-foto').src =
                btn.dataset.foto ?
                'assets/img/' + btn.dataset.foto :
                'assets/img/no-image.png'
        })
    }
</script>