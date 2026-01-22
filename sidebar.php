<div class="col-lg-2">
    <nav class="navbar navbar-expand-lg bg-body-tertiary rounded border mt-2">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar"
                aria-labelledby="offcanvasNavbarLabel" style="width: 200px;">
                <div class="offcanvas-body">
                    <ul class="navbar-nav nav-pills flex-column">
                        <?php if (isset($_SESSION['level']) && $_SESSION['level'] == 1): ?>
                            <li class="nav-item">
                                <a class="nav-link ps-2 
                            <?php echo (isset($_GET['x']) && $_GET['x'] == 'home') ? 'active link-light' : 'link-dark'; ?> " href="home">
                                    <i class="bi bi-house-door"></i> Dashboard </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link ps-2
                            <?php echo (isset($_GET['x']) && $_GET['x'] == 'menu') ? 'active link-light' : 'link-dark'; ?>" href="menu">
                                    <i class="bi bi-clipboard"></i> Edit Daftar Menu </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link ps-2
                                    <?= (isset($_GET['x']) && $_GET['x'] == 'user') ? 'active link-light' : 'link-dark'; ?>" href="user">
                                    <i class="bi bi-person-fill"></i> User </a>
                            </li>
                        <?php endif; ?>

                        <li class="nav-item">
                            <a class="nav-link ps-2
                            <?php echo (isset($_GET['x']) && $_GET['x'] == 'pesan') ? 'active link-light' : 'link-dark'; ?>" href="pesan">
                                <i class="bi bi-cart-plus"></i> Pesan </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link ps-2
                            <?php echo (isset($_GET['x']) && $_GET['x'] == 'kategori') ? 'active link-light' : 'link-dark'; ?>" href="kategori">
                                <i class="bi bi-list-ul"></i></i> Daftar Menu </a>
                        </li>

                        <li class="nav-item">
                            <?php
                            $link_detail = "index.php?x=detail_pesan";
                            if (isset($_SESSION['order_active'])) {
                                $link_detail .= "&id=" . $_SESSION['order_active'];
                            }
                            ?>
                            <a class="nav-link ps-2 <?= (isset($_GET['x']) && $_GET['x'] == 'detail_pesan') ? 'active link-light' : 'link-dark'; ?>"
                                href="<?= $link_detail ?>">
                                <i class="bi bi-card-checklist"></i></i> Detail Pesanan </a>
                        </li>

                    </ul>
                </div>
            </div>
        </div>
    </nav>
</div>