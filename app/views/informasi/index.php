<?php 
require_once dirname(__DIR__) . '/layouts/header.php';
require_once dirname(__DIR__) . '/layouts/sidebar.php';
require_once dirname(__DIR__) . '/layouts/navbar.php';
?>

<div class="content-wrapper p-4">
    <!-- Notice jika Database belum terhubung / belum di-import -->
    <?php if (!$isDbConnected): ?>
    <div class="alert alert-warning border-0 shadow-lg d-flex align-items-center mb-4" style="background-color: #2b2313; color: #fbbf24; border-radius: 16px;">
        <i class="fa-solid fa-triangle-exclamation fs-3 me-3"></i>
        <div>
            <strong>Perhatian: Database MySQL belum terhubung!</strong><br>
            <small class="text-white-50">Pastikan MySQL di XAMPP sudah di-start (Port 3306) dan database <code>db_topantai_cms</code> sudah di-import melalui file <code>database/migrations/schema.sql</code> dan <code>database/seeder.sql</code>.</small>
        </div>
    </div>
    <?php endif; ?>

    <!-- 1. Top Action Bar -->
    <div class="d-flex flex-wrap align-items-center justify-content-end gap-2 mb-3">
        <a href="<?= url('dashboard') ?>" class="btn btn-outline-light rounded-pill px-3 py-2 d-flex align-items-center gap-2" title="Kembali ke Dashboard">
            <i class="fa-regular fa-clock text-primary"></i>
            <span class="d-none d-sm-inline">Dashboard Utama</span>
        </a>
        <a href="<?= url('informasi/create') ?>" class="btn-primary-white">
            <i class="fa-solid fa-plus"></i> Buat Pengumuman
        </a>
    </div>

    <!-- 2. Stat Cards Grid -->
    <div class="stats-grid mb-4">
        <!-- Stat Card 1: Total Pengumuman -->
        <div class="stat-card-custom stat-card-blue">
            <span class="card-top-tag">Total Pengumuman</span>
            <div class="card-main-data">
                <div class="big-number"><?= $statistics['total'] ?? 0 ?></div>
                <span class="sub-badge badge-trend-up"><i class="fa-solid fa-layer-group"></i> Arsip</span>
            </div>
            <div class="card-footer-caption">Semua data informasi tercatat</div>
        </div>

        <!-- Stat Card 2: Pengumuman Terbit -->
        <div class="stat-card-custom stat-card-mint">
            <span class="card-top-tag">Pengumuman Terbit</span>
            <div class="card-main-data">
                <div class="big-number"><?= $statistics['terbit'] ?? 0 ?></div>
                <span class="sub-badge badge-trend-up"><i class="fa-solid fa-circle-check"></i> Aktif</span>
            </div>
            <div class="card-footer-caption">Dapat diakses seluruh karyawan</div>
        </div>

        <!-- Stat Card 3: Pengumuman Mendesak -->
        <div class="stat-card-custom stat-card-peach">
            <span class="card-top-tag">Prioritas Mendesak</span>
            <div class="card-main-data">
                <div class="big-number"><?= $statistics['mendesak'] ?? 0 ?></div>
                <span class="sub-badge badge-trend-alert"><i class="fa-solid fa-triangle-exclamation"></i> K3 & Ops</span>
            </div>
            <div class="card-footer-caption">Wajib ditindaklanjuti segera</div>
        </div>
    </div>

    <!-- 3. Tabel Data Pengumuman -->
    <div class="table-responsive bg-dark bg-opacity-50 p-4 rounded-4 border border-secondary border-opacity-25 shadow">
        <table class="table table-dark table-hover align-middle mb-0" id="tablePengumuman">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Judul Informasi</th>
                    <th>Kategori</th>
                    <th>Prioritas</th>
                    <th>Jangkauan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($announcements)): ?>
                <tr>
                    <td colspan="7" class="text-center py-4 text-secondary">Belum ada pengumuman yang terdaftar.</td>
                </tr>
                <?php else: ?>
                <?php foreach ($announcements as $idx => $row): ?>
                <tr>
                    <td><?= $idx + 1 ?></td>
                    <td>
                        <div class="fw-bold text-white"><?= htmlspecialchars($row['judul']) ?></div>
                        <small class="text-secondary"><?= htmlspecialchars($row['ringkasan'] ?? '') ?></small>
                    </td>
                    <td><span class="badge bg-secondary bg-opacity-50"><?= htmlspecialchars($row['kategori']) ?></span></td>
                    <td>
                        <?php if ($row['prioritas'] === 'Mendesak'): ?>
                        <span class="badge bg-danger">Mendesak</span>
                        <?php elseif ($row['prioritas'] === 'Penting'): ?>
                        <span class="badge bg-warning text-dark">Penting</span>
                        <?php else: ?>
                        <span class="badge bg-info text-dark">Normal</span>
                        <?php endif; ?>
                    </td>
                    <td><small><?= htmlspecialchars($row['jangkauan']) ?></small></td>
                    <td>
                        <span class="badge <?= ($row['status'] === 'Terbit') ? 'bg-success' : 'bg-secondary' ?>"><?= htmlspecialchars($row['status']) ?></span>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="<?= url('informasi/detail/' . $row['id']) ?>" class="btn btn-outline-info" title="Detail"><i class="fa-solid fa-eye"></i></a>
                            <a href="<?= url('informasi/edit/' . $row['id']) ?>" class="btn btn-outline-warning" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                            <a href="<?= url('informasi/delete/' . $row['id']) ?>" class="btn btn-outline-danger" onclick="return confirm('Hapus informasi ini?');" title="Hapus"><i class="fa-solid fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>

