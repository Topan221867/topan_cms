<!-- Sidebar Navigation -->
<aside class="sidebar-wrapper">
    <div class="sidebar-nav-list py-3">
        <a href="<?= url('dashboard') ?>" class="nav-link-custom <?= (strpos($_SERVER['REQUEST_URI'] ?? '', 'dashboard') !== false) ? 'active' : '' ?>">
            <i class="fa-solid fa-gauge-high"></i>
            <span>Dashboard Slide</span>
        </a>
        <a href="<?= url('informasi') ?>" class="nav-link-custom <?= (strpos($_SERVER['REQUEST_URI'] ?? '', 'informasi') !== false) ? 'active' : '' ?>">
            <i class="fa-solid fa-bullhorn"></i>
            <span>Informasi & SOP</span>
        </a>
        <a href="<?= url('users') ?>" class="nav-link-custom <?= (strpos($_SERVER['REQUEST_URI'] ?? '', 'users') !== false) ? 'active' : '' ?>">
            <i class="fa-solid fa-users-gear"></i>
            <span>Pengguna</span>
        </a>
    </div>
</aside>

