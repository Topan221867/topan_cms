<?php 
require_once dirname(__DIR__) . '/layouts/header.php';
require_once dirname(__DIR__) . '/layouts/sidebar.php';
require_once dirname(__DIR__) . '/layouts/navbar.php';
?>

<div class="content-wrapper p-4">
    <div class="card bg-dark border border-secondary border-opacity-25 rounded-4 shadow p-4 mx-auto" style="max-width: 900px;">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <span class="badge bg-primary bg-opacity-25 text-primary border border-primary border-opacity-50 px-3 py-1 rounded-pill">
                <?= htmlspecialchars($item['kategori']) ?>
            </span>
            <small class="text-secondary"><?= htmlspecialchars($item['tanggal_publikasi'] ?? date('Y-m-d')) ?> &bull; <i class="fa-solid fa-eye ms-1"></i> <?= $item['views_count'] ?? 0 ?> views</small>
        </div>

        <h3 class="text-white fw-bold mb-3"><?= htmlspecialchars($item['judul']) ?></h3>

        <div class="p-3 mb-4 rounded-3 border-start border-4 border-primary bg-dark bg-opacity-75 text-light fst-italic">
            <?= htmlspecialchars($item['ringkasan'] ?? '') ?>
        </div>

        <div class="text-light leading-relaxed mb-4" style="line-height: 1.8; white-space: pre-line;">
            <?= htmlspecialchars($item['isi']) ?>
        </div>

        <?php if (!empty($item['nama_lampiran'])): ?>
        <div class="p-3 rounded-3 bg-dark border border-secondary border-opacity-25 d-flex align-items-center justify-content-between mb-4">
            <div class="d-flex align-items-center gap-2">
                <i class="fa-solid fa-file-pdf text-danger fs-4"></i>
                <span class="text-white small"><?= htmlspecialchars($item['nama_lampiran']) ?></span>
            </div>
            <a href="#" class="btn btn-sm btn-outline-primary rounded-pill px-3">Unduh</a>
        </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center border-top border-secondary border-opacity-25 pt-3">
            <small class="text-secondary">Diterbitkan oleh: <strong class="text-white"><?= htmlspecialchars($item['penulis_nama'] ?? 'Admin Plant A') ?></strong></small>
            <a href="<?= url('informasi') ?>" class="btn btn-outline-light rounded-pill px-4">Kembali</a>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>

