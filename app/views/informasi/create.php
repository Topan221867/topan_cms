<?php 
require_once dirname(__DIR__) . '/layouts/header.php';
require_once dirname(__DIR__) . '/layouts/sidebar.php';
require_once dirname(__DIR__) . '/layouts/navbar.php';
?>

<div class="content-wrapper p-4">
    <div class="card bg-dark border border-secondary border-opacity-25 rounded-4 shadow p-4 mx-auto" style="max-width: 800px;">
        <h4 class="text-white fw-bold mb-3"><i class="fa-solid fa-plus-circle text-primary me-2"></i>Buat Pengumuman Baru</h4>
        <form action="<?= url('informasi/create') ?>" method="POST">
            <div class="mb-3">
                <label class="form-label text-light">Judul Pengumuman</label>
                <input type="text" name="judul" class="form-control bg-dark text-white border-secondary" required placeholder="Contoh: Sosialisasi Standar K3 Baru">
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label text-light">Kategori</label>
                    <select name="kategori" class="form-select bg-dark text-white border-secondary">
                        <option value="K3 & Keselamatan">K3 & Keselamatan</option>
                        <option value="Produksi & Teknis">Produksi & Teknis</option>
                        <option value="Maintenance">Maintenance</option>
                        <option value="HRD & Personalia">HRD & Personalia</option>
                        <option value="SOP & Kebijakan">SOP & Kebijakan</option>
                        <option value="Umum">Umum</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-light">Prioritas</label>
                    <select name="prioritas" class="form-select bg-dark text-white border-secondary">
                        <option value="Normal">Normal</option>
                        <option value="Penting">Penting</option>
                        <option value="Mendesak">Mendesak</option>
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label text-light">Jangkauan Departemen</label>
                <input type="text" name="jangkauan" class="form-control bg-dark text-white border-secondary" value="Seluruh Karyawan Plant A">
            </div>
            <div class="mb-3">
                <label class="form-label text-light">Ringkasan Singkat</label>
                <textarea name="ringkasan" class="form-control bg-dark text-white border-secondary" rows="2" placeholder="Ringkasan poin penting pengumuman"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label text-light">Isi Lengkap</label>
                <textarea name="isi" class="form-control bg-dark text-white border-secondary" rows="5" required placeholder="Tuliskan detail pengumuman atau instruksi kerja"></textarea>
            </div>
            <div class="d-flex justify-content-end gap-2">
                <a href="<?= url('informasi') ?>" class="btn btn-secondary rounded-pill px-4">Batal</a>
                <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan & Terbitkan</button>
            </div>
        </form>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>

