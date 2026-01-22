<?php
include 'proses/konek.php';

$result = [];
$query = mysqli_query($koneksi, "SELECT * FROM user ORDER BY id DESC");

if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        $result[] = $row;
    }
}
?>


<div class="col-lg-10 mt-2">
    <div class="card">
        <div class="card-header">Halaman User</div>

        <div class="card-body">
            <div class="d-flex justify-content-end mb-2">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ModalTambahUser">
                    Tambah User
                </button>
            </div>

            <!-- MODAL TAMBAH USER -->
            <div class="modal fade" id="ModalTambahUser" tabindex="-1">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">

                        <form action="proses/proses_input_user.php" method="post">

                            <div class="modal-body">
                                <div class="row g-2">

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" name="nama" class="form-control" required>
                                            <label>Nama</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="email" name="username" class="form-control" required>
                                            <label>Username (Email)</label>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-floating">
                                            <input type="password" name="password" class="form-control" required>
                                            <label>Password</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <select name="level" class="form-select" required>
                                                <option value="" hidden>Pilih Level</option>
                                                <option value="1">Admin</option>
                                                <option value="2">Karyawan</option>
                                                <option value="3">User</option>
                                            </select>
                                            <label>Level</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" name="no_hp" class="form-control" required>
                                            <label>No HP</label>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-floating">
                                            <textarea name="alamat" class="form-control" style="height:100px" required></textarea>
                                            <label>Alamat</label>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" name="submit_validasi" class="btn btn-primary">Simpan</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
            <!-- END MODAL Tambah User  -->

            <!-- MODAL edit -->
            <div class="modal fade" id="ModalEditUser" tabindex="-1">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">

                        <form action="proses/proses_edit_user.php" method="post">

                            <div class="modal-header">
                                <h5 class="modal-title">Edit User</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <input type="hidden" name="id" id="edit-id">
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" name="nama" id="edit-nama" class="form-control" required>
                                            <label>Nama</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="email" id="edit-username" class="form-control" >
                                            <label>Username (Email)</label>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-floating">
                                            <select name="level" id="edit-level" class="form-select" required>
                                                <option value="1">Admin</option>
                                                <option value="2">Karyawan</option>
                                                <option value="3">User</option>
                                            </select>
                                            <label>Level</label>
                                        </div>
                                    </div>

                                    <div class="col-md-9">
                                        <div class="form-floating">
                                            <input type="text" name="no_hp" id="edit-no_hp" class="form-control" required>
                                            <label>No HP</label>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-floating">
                                            <textarea name="alamat" id="edit-alamat" class="form-control" style="height:100px" required></textarea>
                                            <label>Alamat</label>
                                        </div>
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

            <!-- MODAL ubah password user -->
            <div class="modal fade" id="ModalUbahPassword" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">

                        <form action="proses/proses_edit_password.php" method="post">

                            <div class="modal-header">
                                <h5 class="modal-title">Ubah Password User</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <input type="hidden" name="id" id="password-id">

                                <p class="mb-3">
                                    User: <b id="password-nama"></b>
                                </p>

                                <div class="col-12 mb-2">
                                    <div class="form-floating">
                                        <input type="password" name="password" class="form-control">
                                        <label>Password Baru</label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="password" name="konfirmasi" class="form-control">
                                        <label>Konfirmasi Password</label>
                                    </div>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" name="submit_edit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
            <!-- END MODAL ubah password -->


            <!-- MODAL HAPUS USER -->
            <div class="modal fade" id="ModalHapusUser" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form action="proses/proses_hapus_user.php" method="post">
                            <div class="modal-header">
                                <h5 class="modal-title">Konfirmasi Hapus</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="id" id="delete-id">
                                Apakah Anda yakin ingin menghapus user <b id="delete-nama"></b>?
                                <p class="text-danger small mt-2">*Tindakan ini tidak dapat dibatalkan.</p>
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

            <?php if (empty($result)) : ?>
                <div class="alert alert-warning">Data user tidak ada</div>
            <?php else : ?>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Level</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($result as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $row['nama'] ?></td>
                                    <td><?= $row['username'] ?></td>
                                    <td>
                                        <?= $row['level'] == 1 ? 'Admin' : ($row['level'] == 2 ? 'Karyawan' : 'User') ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-success btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#ModalEditUser"
                                            data-bs-id="<?= $row['id'] ?>"
                                            data-bs-nama="<?= $row['nama'] ?>"
                                            data-bs-username="<?= $row['username'] ?>"
                                            data-bs-level="<?= $row['level'] ?>"
                                            data-bs-no_hp="<?= $row['no_hp'] ?>"
                                            data-bs-alamat="<?= $row['alamat'] ?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <button class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#ModalUbahPassword"
                                            data-bs-id="<?= $row['id'] ?>"
                                            data-bs-nama="<?= $row['nama'] ?>">
                                            <i class="bi bi-key"></i>
                                        </button>

                                        <button class="btn btn-danger btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#ModalHapusUser"
                                            data-bs-id="<?= $row['id'] ?>"
                                            data-bs-nama="<?= $row['nama'] ?>">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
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
        // Penting: Hapus session agar tidak muncul lagi saat refresh halaman
        unset($_SESSION['status']);
        unset($_SESSION['pesan']);
        ?>
    <?php endif; ?>
</div>

<script>
    const modalEditUser = document.getElementById('ModalEditUser');
    if (modalEditUser) {
        modalEditUser.addEventListener('show.bs.modal', function(event) {
            // Tombol yang diklik
            const button = event.relatedTarget;

            // Ambil data dari atribut data-bs-* (harus sama dengan di tombol)
            const id = button.getAttribute('data-bs-id');
            const nama = button.getAttribute('data-bs-nama');
            const username = button.getAttribute('data-bs-username');
            const level = button.getAttribute('data-bs-level');
            const no_hp = button.getAttribute('data-bs-no_hp');
            const alamat = button.getAttribute('data-bs-alamat');

            // Masukkan ke dalam input modal
            document.getElementById('edit-id').value = id;
            document.getElementById('edit-nama').value = nama;
            document.getElementById('edit-username').value = username;
            document.getElementById('edit-level').value = level;
            document.getElementById('edit-no_hp').value = no_hp;
            document.getElementById('edit-alamat').value = alamat;
        });
    }

    const ModalHapusUser = document.getElementById('ModalHapusUser')
    if (ModalHapusUser) {
        ModalHapusUser.addEventListener('show.bs.modal', event => {
            const button = event.relatedTarget
            const id = button.getAttribute('data-bs-id')
            const nama = button.getAttribute('data-bs-nama')

            document.getElementById('delete-id').value = id
            document.getElementById('delete-nama').innerHTML = nama
        })
    }


    document.addEventListener('DOMContentLoaded', function() {
        var toastElList = [].slice.call(document.querySelectorAll('.toast'))
        var toastList = toastElList.map(function(toastEl) {
            return new bootstrap.Toast(toastEl).show()
        })
    });


    const ModalUbahPassword = document.getElementById('ModalUbahPassword')
    if (ModalUbahPassword) {
        ModalUbahPassword.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget

            const id = button.getAttribute('data-bs-id')
            const nama = button.getAttribute('data-bs-nama')

            document.getElementById('password-id').value = id
            document.getElementById('password-nama').innerHTML = nama
        })
    }
</script>