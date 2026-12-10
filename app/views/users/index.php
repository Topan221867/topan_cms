<?php 
require_once dirname(__DIR__) . '/layouts/header.php';
require_once dirname(__DIR__) . '/layouts/sidebar.php';
require_once dirname(__DIR__) . '/layouts/navbar.php';
?>

<div class="content-wrapper p-4">
    <div class="card bg-dark border border-secondary border-opacity-25 rounded-4 shadow p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h4 class="text-white fw-bold mb-0"><i class="fa-solid fa-users text-primary me-2"></i>Daftar Pengguna Sistem</h4>
        </div>
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>NIK</th>
                        <th>Nama Pengguna</th>
                        <th>Username</th>
                        <th>Departemen</th>
                        <th>Role</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                    <tr>
                        <td><code><?= htmlspecialchars($u['nik']) ?></code></td>
                        <td><?= htmlspecialchars($u['nama']) ?></td>
                        <td><?= htmlspecialchars($u['username']) ?></td>
                        <td><?= htmlspecialchars($u['nama_departemen'] ?? $u['dept'] ?? '-') ?></td>
                        <td><span class="badge bg-primary"><?= htmlspecialchars($u['role']) ?></span></td>
                        <td><span class="badge bg-success"><?= htmlspecialchars($u['status']) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>

