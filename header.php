<nav class="navbar navbar-expand navbar-dark bg-primary sticky-top" style="z-index: 1050;">
    <div class="container">
        <a class="navbar-brand" href="pesan">
            <i class="bi bi-fork-knife"></i> Pak Gendit Resto
        </a>

        <div class="collapse navbar-collapse justify-content-end">
            <ul class="navbar-nav">
                <?php if (isset($_SESSION['username'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <?= htmlspecialchars($_SESSION['username']); ?>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end mt-3 border-2 shadow" style="z-index: 9999; position: absolute;">
                            <li>
                                <a class="dropdown-item" href="logout">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>