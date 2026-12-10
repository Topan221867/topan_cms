<!-- Top Navigation Bar -->
<header class="top-navbar d-flex align-items-center justify-content-between px-4 py-2 border-bottom border-dark">
    <div class="d-flex align-items-center gap-3">
        <a href="<?= url('dashboard') ?>" class="d-flex align-items-center gap-2 text-decoration-none">
            <div class="logo-box d-flex align-items-center justify-content-center bg-primary text-white rounded-3 px-2 py-1 fw-bold">
                <i class="fa-solid fa-industry me-1"></i> GT
            </div>
            <span class="fs-6 fw-bold text-white tracking-wide">CMS Plant A</span>
        </a>
    </div>

    <div class="d-flex align-items-center gap-3">
        <div class="user-profile-badge d-flex align-items-center gap-2 px-3 py-1 bg-dark bg-opacity-50 border border-secondary border-opacity-25 rounded-pill">
            <i class="fa-solid fa-user-shield text-primary"></i>
            <span class="small fw-semibold text-light"><?= htmlspecialchars($_SESSION['user']['nama'] ?? 'Topan Wijaksono') ?></span>
            <span class="badge bg-primary text-white ms-1 rounded-pill small"><?= htmlspecialchars($_SESSION['user']['role'] ?? 'Admin') ?></span>
        </div>
        <a href="<?= url('auth/logout') ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3" title="Keluar">
            <i class="fa-solid fa-right-from-bracket"></i>
        </a>
    </div>
</header>

