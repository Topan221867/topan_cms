<?php 
require_once dirname(__DIR__) . '/layouts/header.php';
require_once dirname(__DIR__) . '/layouts/sidebar.php';
require_once dirname(__DIR__) . '/layouts/navbar.php';
?>

<div class="content-wrapper p-4">
    <div class="card bg-dark border border-secondary border-opacity-25 rounded-4 shadow p-4 mx-auto" style="max-width: 800px;">
        <h4 class="text-white fw-bold mb-3"><i class="fa-solid fa-pen-to-square text-warning me-2"></i>Edit Pengumuman</h4>
        <form action="<?= url('informasi/edit/' . $item['id']) ?>" method="POST">
            <div class="mb-3">
                <label class="form-label text-light">Judul Pengumuman</label>
                <input type="text" name="judul" class="form-control bg-dark text-white border-secondary" required value="<?= htmlspecialchars($item['judul']) ?>">
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label text-light">Kategori</label>
                    <select name="kategori" class="form-select bg-dark text-white border-secondary">
                        <option value="K3 & Keselamatan" <?= $item['kategori'] === 'K3 & Keselamatan' ? 'selected' : '' ?>>K3 & Keselamatan</option>
                        <option value="Produksi & Teknis" <?= $item['kategori'] === 'Produksi & Teknis' ? 'selected' : '' ?>>Produksi & Teknis</option>
                        <option value="Maintenance" <?= $item['kategori'] === 'Maintenance' ? 'selected' : '' ?>>Maintenance</option>
                        <option value="HRD & Personalia" <?= $item['kategori'] === 'HRD & Personalia' ? 'selected' : '' ?>>HRD & Personalia</option>
                        <option value="SOP & Kebijakan" <?= $item['kategori'] === 'SOP & Kebijakan' ? 'selected' : '' ?>>SOP & Kebijakan</option>
                        <option value="Umum" <?= $item['kategori'] === 'Umum' ? 'selected' : '' ?>>Umum</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-light">Prioritas</label>
                    <select name="prioritas" class="form-select bg-dark text-white border-secondary">
                        <option value="Normal" <?= $item['prioritas'] === 'Normal' ? 'selected' : '' ?>>Normal</option>
                        <option value="Penting" <?= $item['prioritas'] === 'Penting' ? 'selected' : '' ?>>Penting</option>
                        <option value="Mendesak" <?= $item['prioritas'] === 'Mendesak' ? 'selected' : '' ?>>Mendesak</option>
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label text-light">Jangkauan Departemen</label>
                <input type="text" name="jangkauan" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($item['jangkauan']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label text-light">Ringkasan Singkat</label>
                <textarea name="ringkasan" class="form-control bg-dark text-white border-secondary" rows="2"><?= htmlspecialchars($item['ringkasan'] ?? '') ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label text-light">Isi Lengkap</label>
                <textarea name="isi" class="form-control bg-dark text-white border-secondary" rows="5" required><?= htmlspecialchars($item['isi']) ?></textarea>
            </div>
            <div class="d-flex justify-content-end gap-2">
                <a href="<?= url('informasi') ?>" class="btn btn-secondary rounded-pill px-4">Batal</a>
                <button type="submit" class="btn btn-warning rounded-pill px-4 text-dark fw-bold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>

