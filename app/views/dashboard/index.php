<?php
/**
 * View Dashboard Utama & Slide Informasi Plant A
 * File: app/views/dashboard/index.php
 * Fitur: Stat Cards, Interactive Announcement Feed, dan Slide Informasi Showcase
 * dengan Auto-Slide, Fullscreen Mode, Deskripsi Lengkap, dan Animasi Gambar 3D Floating.
 */
?>

<div class="content-wrapper">
    <!-- 1. Header Greeting Section -->
    <div class="page-greeting d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h1>Halo, Karyawan Plant A PT Gajah Tunggal Tbk 👋</h1>
            <p>Pusat informasi resmi, instruksi kerja, SOP, K3, dan pengumuman operasional pabrik.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <!-- Tombol Cepat Buka Fullscreen Slide Display -->
            <button type="button" class="btn btn-outline-light rounded-pill px-3 py-2 d-flex align-items-center gap-2" onclick="toggleShowcaseFullscreen()" title="Buka Slide Mode Layar Penuh">
                <i class="fa-solid fa-expand text-primary"></i>
                <span class="d-none d-sm-inline">Mode Layar Penuh</span>
            </button>
            <div id="adminCreateBtnGroup">
                <button type="button" class="btn-primary-white" data-bs-toggle="modal" data-bs-target="#modalTambahPengumuman">
                    <i class="fa-solid fa-plus"></i> Buat Pengumuman
                </button>
            </div>
        </div>
    </div>

    <!-- 2. Stat Cards Grid -->
    <div class="stats-grid">
        <div class="stat-card-custom stat-card-blue" onclick="filterByCustom('all')" style="cursor: pointer;">
            <span class="card-top-tag">Total Pengumuman</span>
            <div class="card-main-data">
                <div class="big-number" id="statTotal"><?= count($announcements ?? []) ?: 5 ?></div>
                <span class="sub-badge badge-trend-up"><i class="fa-solid fa-layer-group"></i> Arsip</span>
            </div>
            <div class="card-footer-caption">Semua data informasi tercatat</div>
        </div>

        <div class="stat-card-custom stat-card-mint" onclick="filterByCustom('terbit')" style="cursor: pointer;">
            <span class="card-top-tag">Pengumuman Terbit</span>
            <div class="card-main-data">
                <div class="big-number" id="statTerbit">4</div>
                <span class="sub-badge badge-trend-up"><i class="fa-solid fa-circle-check"></i> Aktif</span>
            </div>
            <div class="card-footer-caption">Dapat diakses seluruh karyawan</div>
        </div>

        <div class="stat-card-custom stat-card-peach" onclick="filterByPriority('Mendesak')" style="cursor: pointer;">
            <span class="card-top-tag">Prioritas Mendesak</span>
            <div class="card-main-data">
                <div class="big-number" id="statMendesak">1</div>
                <span class="sub-badge badge-trend-alert"><i class="fa-solid fa-triangle-exclamation"></i> K3 & Ops</span>
            </div>
            <div class="card-footer-caption">Wajib ditindaklanjuti segera</div>
        </div>

        <div class="stat-card-custom stat-card-yellow" onclick="filterByCustom('draft')" style="cursor: pointer;">
            <span class="card-top-tag">Status Draft</span>
            <div class="card-main-data">
                <div class="big-number" id="statDraft">1</div>
                <span class="sub-badge badge-trend-alert"><i class="fa-solid fa-pen-ruler"></i> Review</span>
            </div>
            <div class="card-footer-caption">Belum dipublikasikan ke publik</div>
        </div>
    </div>

    <!-- ==========================================================================
         3. HERO SLIDE INFORMASI SHOWCASE (AUTO SLIDE + FULLSCREEN + ANIMATED IMAGE)
         Inspirasi Estetika: High-End Presentation Card (Modern Industrial Showcase)
         ========================================================================== -->
    <section class="info-showcase-wrapper" id="dashboardShowcase" aria-label="Showcase Informasi Plant A">
        <!-- Top Toolbar -->
        <div class="showcase-header-bar">
            <div class="d-flex align-items-center gap-3">
                <div class="showcase-live-pill">
                    <span class="pulse-dot-green"></span>
                    <span>INFORMASI UTAMA PLANT A</span>
                </div>
                <span class="d-none d-md-inline text-muted small">| PT Gajah Tunggal Tbk</span>
            </div>

            <div class="showcase-header-actions">
                <!-- Tombol Exit Fullscreen (Hanya muncul saat Fullscreen) -->
                <button type="button" class="fullscreen-exit-pill" id="exitFullscreenBtn" onclick="exitShowcaseFullscreen()">
                    <i class="fa-solid fa-compress"></i>
                    <span>Keluar Layar Penuh (Esc)</span>
                </button>

                <!-- Tombol Play / Pause Auto Slide -->
                <button type="button" class="showcase-action-btn" id="showcasePlayPauseBtn" onclick="toggleShowcasePlayPause()" title="Jeda / Lanjutkan Auto Slide">
                    <i class="fa-solid fa-pause" id="showcasePlayPauseIcon"></i>
                </button>

                <!-- Tombol Fullscreen -->
                <button type="button" class="showcase-action-btn" id="showcaseFullscreenBtn" onclick="toggleShowcaseFullscreen()" title="Layar Penuh (F)">
                    <i class="fa-solid fa-expand" id="showcaseFullscreenIcon"></i>
                </button>

                <!-- Counter Tag -->
                <div class="showcase-counter-tag" id="showcaseCounter">
                    01 / 04
                </div>
            </div>
        </div>

        <!-- Viewport Slides -->
        <div class="showcase-slides-viewport" id="showcaseSlidesContainer">
            
            <!-- SLIDE 1: K3 & KESELAMATAN (Zero Accident) -->
            <div class="showcase-slide-item active" data-slide-index="0" data-theme="k3">
                <div class="showcase-grid-inner">
                    <!-- Left: Description & Specs -->
                    <div class="showcase-text-col">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="showcase-category-badge badge-cat-k3">
                                <i class="fa-solid fa-shield-halved"></i> K3 & Keselamatan Kerja
                            </span>
                            <span class="badge-priority priority-mendesak">
                                <i class="fa-solid fa-fire"></i> Mendesak
                            </span>
                        </div>

                        <h2 class="showcase-title">SOSIALISASI STANDAR BARU KESELAMATAN & WAJIB APD</h2>
                        <div class="showcase-subtitle">
                            <i class="fa-solid fa-helmet-safety text-success"></i>
                            <span>Zero Accident Protocol 2026 • Area Produksi & Workshop Plant A</span>
                        </div>

                        <div class="showcase-desc-box">
                            Wajib mengenakan Sepatu Safety baja, kacamata pelindung (Safety Goggles), dan ear plug di atas 85 dB. Dilarang keras membawa smartphone ke lintasan conveyor aktif tanpa izin supervisor.
                        </div>

                        <!-- Specs Badges Grid (Audi RS e-tron Reference Style) -->
                        <div class="showcase-specs-grid">
                            <div class="showcase-spec-card">
                                <div class="showcase-spec-value text-success">Zero Accident</div>
                                <div class="showcase-spec-label">Target Keselamatan</div>
                            </div>
                            <div class="showcase-spec-card">
                                <div class="showcase-spec-value text-white">100% Wajib</div>
                                <div class="showcase-spec-label">Kepatuhan APD</div>
                            </div>
                            <div class="showcase-spec-card">
                                <div class="showcase-spec-value text-info">3 Shift</div>
                                <div class="showcase-spec-label">Seluruh Shift Kerja</div>
                            </div>
                            <div class="showcase-spec-card">
                                <div class="showcase-spec-value text-warning">20 Okt 2026</div>
                                <div class="showcase-spec-label">Mulai Efektif</div>
                            </div>
                        </div>

                        <div class="showcase-action-row">
                            <button type="button" class="btn-showcase-primary" onclick="openShowcaseDetail(1)">
                                <i class="fa-solid fa-file-lines"></i> Baca Instruksi Lengkap
                            </button>
                            <button type="button" class="btn-showcase-secondary" onclick="simulateDownload('Protokol_K3_PlantA_2026.pdf')">
                                <i class="fa-solid fa-file-pdf text-danger"></i> Unduh SOP K3
                            </button>
                        </div>
                    </div>

                    <!-- Right: Animated Image Hero -->
                    <div class="showcase-image-col">
                        <div class="image-glow-aura glow-k3"></div>
                        <div class="showcase-image-frame" onmousemove="handleImageTilt(event, this)" onmouseleave="resetImageTilt(this)">
                            <img src="<?= asset('img/slide_k3_safety.jpg') ?>" onerror="this.src='assets/img/slide_k3_safety.jpg'" alt="K3 Keselamatan Plant A" class="showcase-hero-img">
                            <div class="image-corner-tag">
                                <i class="fa-solid fa-camera"></i> Workshop Plant A
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SLIDE 2: PRODUKSI & BARCODE (Laser Dual Scan) -->
            <div class="showcase-slide-item" data-slide-index="1" data-theme="prod">
                <div class="showcase-grid-inner">
                    <!-- Left: Description & Specs -->
                    <div class="showcase-text-col">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="showcase-category-badge badge-cat-prod">
                                <i class="fa-solid fa-barcode"></i> Produksi & Finishing
                            </span>
                            <span class="badge-priority priority-penting">
                                <i class="fa-solid fa-circle-exclamation"></i> Penting
                            </span>
                        </div>

                        <h2 class="showcase-title">PEMBARUAN PEMINDAIAN BARCODE BAN JADI (FINISHING)</h2>
                        <div class="showcase-subtitle">
                            <i class="fa-solid fa-microchip text-primary"></i>
                            <span>Firmware Scanner v4.2.1 • Validasi Ganda Serial & DOT Ban</span>
                        </div>

                        <div class="showcase-desc-box">
                            Label barcode ban wajib di-scan dua kali untuk mencocokkan serial number dan DOT produksi. Jika indikator berbunyi bip 3 kali, alihkan produk ke rak kuning untuk inspeksi ulang tim QC.
                        </div>

                        <!-- Specs Badges Grid -->
                        <div class="showcase-specs-grid">
                            <div class="showcase-spec-card">
                                <div class="showcase-spec-value text-primary">&lt; 0.3s</div>
                                <div class="showcase-spec-label">Kecepatan Scan</div>
                            </div>
                            <div class="showcase-spec-card">
                                <div class="showcase-spec-value text-white">v4.2.1</div>
                                <div class="showcase-spec-label">Versi Firmware</div>
                            </div>
                            <div class="showcase-spec-card">
                                <div class="showcase-spec-value text-info">Dual Laser</div>
                                <div class="showcase-spec-label">Sistem Validasi</div>
                            </div>
                            <div class="showcase-spec-card">
                                <div class="showcase-spec-value text-warning">Dept Barcode</div>
                                <div class="showcase-spec-label">Divisi Pelaksana</div>
                            </div>
                        </div>

                        <div class="showcase-action-row">
                            <button type="button" class="btn-showcase-primary" onclick="openShowcaseDetail(2)">
                                <i class="fa-solid fa-file-lines"></i> Baca Prosedur Scan
                            </button>
                            <button type="button" class="btn-showcase-secondary" onclick="simulateDownload('SOP_Barcode_Finishing_v4.pdf')">
                                <i class="fa-solid fa-file-pdf text-danger"></i> Panduan Firmware
                            </button>
                        </div>
                    </div>

                    <!-- Right: Animated Image Hero -->
                    <div class="showcase-image-col">
                        <div class="image-glow-aura glow-prod"></div>
                        <div class="showcase-image-frame" onmousemove="handleImageTilt(event, this)" onmouseleave="resetImageTilt(this)">
                            <img src="<?= asset('img/slide_barcode_tech.jpg') ?>" onerror="this.src='assets/img/slide_barcode_tech.jpg'" alt="Barcode Scanner Lini Ban" class="showcase-hero-img">
                            <div class="image-corner-tag">
                                <i class="fa-solid fa-satellite-dish"></i> Smart Line 02
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SLIDE 3: MAINTENANCE (Mesin Curing) -->
            <div class="showcase-slide-item" data-slide-index="2" data-theme="maint">
                <div class="showcase-grid-inner">
                    <!-- Left: Description & Specs -->
                    <div class="showcase-text-col">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="showcase-category-badge badge-cat-maint">
                                <i class="fa-solid fa-gears"></i> Maintenance & Mesin
                            </span>
                            <span class="badge-priority priority-normal">
                                <i class="fa-solid fa-check"></i> Normal
                            </span>
                        </div>

                        <h2 class="showcase-title">PREVENTIVE MAINTENANCE MESIN CURING UNIT 3 & 4</h2>
                        <div class="showcase-subtitle">
                            <i class="fa-solid fa-wrench text-warning"></i>
                            <span>Kalibrasi Tekanan Vulkanisasi • Optimalisasi Kualitas Cetak Ban</span>
                        </div>

                        <div class="showcase-desc-box">
                            Pemeliharaan rutin semesteran mesin cetak vulkanisasi hidrolik. Jalur conveyor line C-4 dialihkan sementara saat proses berlangsung mulai Sabtu malam pukul 22.00 WIB.
                        </div>

                        <!-- Specs Badges Grid -->
                        <div class="showcase-specs-grid">
                            <div class="showcase-spec-card">
                                <div class="showcase-spec-value text-warning">175°C</div>
                                <div class="showcase-spec-label">Suhu Presisi</div>
                            </div>
                            <div class="showcase-spec-card">
                                <div class="showcase-spec-value text-white">2 Unit</div>
                                <div class="showcase-spec-label">Mesin Curing 3 & 4</div>
                            </div>
                            <div class="showcase-spec-card">
                                <div class="showcase-spec-value text-info">Weekend</div>
                                <div class="showcase-spec-label">Jadwal Eksekusi</div>
                            </div>
                            <div class="showcase-spec-card">
                                <div class="showcase-spec-value text-danger">Line C-4</div>
                                <div class="showcase-spec-label">Pengalihan Jalur</div>
                            </div>
                        </div>

                        <div class="showcase-action-row">
                            <button type="button" class="btn-showcase-primary" onclick="openShowcaseDetail(3)">
                                <i class="fa-solid fa-file-lines"></i> Rincian Pemeliharaan
                            </button>
                            <button type="button" class="btn-showcase-secondary" onclick="showNavAlert('Jadwal Teknisi Terlampir')">
                                <i class="fa-solid fa-calendar-days text-warning"></i> Jadwal Regu
                            </button>
                        </div>
                    </div>

                    <!-- Right: Animated Image Hero -->
                    <div class="showcase-image-col">
                        <div class="image-glow-aura glow-maint"></div>
                        <div class="showcase-image-frame" onmousemove="handleImageTilt(event, this)" onmouseleave="resetImageTilt(this)">
                            <img src="<?= asset('img/slide_curing_press.jpg') ?>" onerror="this.src='assets/img/slide_curing_press.jpg'" alt="Mesin Curing Ban Plant A" class="showcase-hero-img">
                            <div class="image-corner-tag">
                                <i class="fa-solid fa-industry"></i> Curing Bay Unit 4
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SLIDE 4: HRD & MCU KESEHATAN -->
            <div class="showcase-slide-item" data-slide-index="3" data-theme="hrd">
                <div class="showcase-grid-inner">
                    <!-- Left: Description & Specs -->
                    <div class="showcase-text-col">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="showcase-category-badge badge-cat-hrd">
                                <i class="fa-solid fa-heart-pulse"></i> HRD & Kesehatan Kerja
                            </span>
                            <span class="badge-priority priority-penting">
                                <i class="fa-solid fa-circle-exclamation"></i> Penting
                            </span>
                        </div>

                        <h2 class="showcase-title">MEDICAL CHECK-UP (MCU) TAHUNAN KARYAWAN 2026</h2>
                        <div class="showcase-subtitle">
                            <i class="fa-solid fa-stethoscope text-info"></i>
                            <span>Pemeriksaan Kesehatan Berkala Seluruh Personel Plant A</span>
                        </div>

                        <div class="showcase-desc-box">
                            Pemeriksaan medis tahunan bekerja sama dengan Klinik Perusahaan PT Gajah Tunggal Tbk. Peserta wajib berpuasa minimal 8-10 jam sebelum tes darah dan membawa ID Card Karyawan.
                        </div>

                        <!-- Specs Badges Grid -->
                        <div class="showcase-specs-grid">
                            <div class="showcase-spec-card">
                                <div class="showcase-spec-value text-info">100% Free</div>
                                <div class="showcase-spec-label">Fasilitas Medis</div>
                            </div>
                            <div class="showcase-spec-card">
                                <div class="showcase-spec-value text-white">8-10 Jam</div>
                                <div class="showcase-spec-label">Wajib Puasa</div>
                            </div>
                            <div class="showcase-spec-card">
                                <div class="showcase-spec-value text-success">Klinik Utama</div>
                                <div class="showcase-spec-label">Lokasi Tes</div>
                            </div>
                            <div class="showcase-spec-card">
                                <div class="showcase-spec-value text-warning">All Division</div>
                                <div class="showcase-spec-label">Sasaran Peserta</div>
                            </div>
                        </div>

                        <div class="showcase-action-row">
                            <button type="button" class="btn-showcase-primary" onclick="openShowcaseDetail(4)">
                                <i class="fa-solid fa-file-lines"></i> Jadwal per Departemen
                            </button>
                            <button type="button" class="btn-showcase-secondary" onclick="simulateDownload('Jadwal_MCU_PlantA_2026.pdf')">
                                <i class="fa-solid fa-file-pdf text-danger"></i> Unduh Kupon MCU
                            </button>
                        </div>
                    </div>

                    <!-- Right: Animated Image Hero -->
                    <div class="showcase-image-col">
                        <div class="image-glow-aura glow-hrd"></div>
                        <div class="showcase-image-frame" onmousemove="handleImageTilt(event, this)" onmouseleave="resetImageTilt(this)">
                            <img src="<?= asset('img/slide_mcu_checkup.jpg') ?>" onerror="this.src='assets/img/slide_mcu_checkup.jpg'" alt="MCU Kesehatan Karyawan" class="showcase-hero-img">
                            <div class="image-corner-tag">
                                <i class="fa-solid fa-notes-medical"></i> GT Medical Center
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Bottom Controls Bar -->
        <div class="showcase-bottom-bar">
            <!-- Progress Countdown Line (0% to 100% per slide) -->
            <div class="showcase-progress-line-track">
                <div class="showcase-progress-line-fill" id="showcaseProgressFill"></div>
            </div>

            <!-- Dots Pagination Indicator -->
            <div class="showcase-nav-dots" id="showcaseDotsContainer">
                <div class="showcase-dot active" onclick="jumpToShowcaseSlide(0)" title="Slide 1: K3 & Keselamatan"></div>
                <div class="showcase-dot" onclick="jumpToShowcaseSlide(1)" title="Slide 2: Barcode Finishing"></div>
                <div class="showcase-dot" onclick="jumpToShowcaseSlide(2)" title="Slide 3: Mesin Curing"></div>
                <div class="showcase-dot" onclick="jumpToShowcaseSlide(3)" title="Slide 4: MCU Karyawan"></div>
            </div>

            <!-- Navigation Arrows -->
            <div class="showcase-arrows">
                <button type="button" class="showcase-arrow-btn" onclick="prevShowcaseSlide()" title="Slide Sebelumnya (Arrow Left)">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <button type="button" class="showcase-arrow-btn" onclick="nextShowcaseSlide()" title="Slide Selanjutnya (Arrow Right)">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </section>

    <!-- 4. Overview Dashboard: Pengumuman Terkini & Widgets Cepat -->
    <div class="dashboard-overview-section mt-4 mb-2">
        <div class="row g-4">
            <!-- Kolom Kiri: Pengumuman Terkini -->
            <div class="col-lg-7">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <h3 class="fs-5 fw-bold text-white mb-0"><i class="fa-solid fa-bullhorn text-primary me-2"></i>Pengumuman Terkini</h3>
                        <span class="badge bg-primary bg-opacity-25 text-primary rounded-pill small px-2">Update Terkini</span>
                    </div>
                    <a href="<?= url('informasi') ?>" class="btn btn-sm btn-outline-light rounded-pill px-3">
                        Lihat Semua Pengumuman <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                </div>
                <div id="dashboardRecentList" class="d-flex flex-column gap-3">
                    <!-- Pengumuman Terkini di-render dinamis oleh script -->
                </div>
            </div>

            <!-- Kolom Kanan: Panduan K3 & Kontak Darurat -->
            <div class="col-lg-5">
                <!-- Widget: Panduan K3 Plant A -->
                <div class="pinned-event-card mb-3">
                    <div class="pinned-card-header mb-3">
                        <h4 class="mb-0 text-success"><i class="fa-solid fa-shield-halved text-success me-2"></i>Panduan K3 Plant A</h4>
                        <span class="badge bg-success bg-opacity-25 text-success small px-2 py-1 rounded-pill">Zero Accident</span>
                    </div>
                    <div class="d-flex flex-column gap-2 small text-secondary">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-circle-check text-success"></i>
                            <span class="text-white">Wajib APD Helm & Sepatu Safety di workshop</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-circle-check text-success"></i>
                            <span class="text-white">Ear plug wajib di zona bising (>85 dB)</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-circle-check text-success"></i>
                            <span class="text-white">Patuhi jalur lintasan forklift bergaris kuning</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-triangle-exclamation text-warning"></i>
                            <span class="text-white">Dilarang membawa gadget ke lintasan conveyor</span>
                        </div>
                    </div>
                </div>

                <!-- Widget: Kontak Darurat -->
                <div class="pinned-event-card">
                    <div class="pinned-card-header mb-3">
                        <h4 class="mb-0 text-danger"><i class="fa-solid fa-phone-volume text-danger me-2"></i>Kontak Darurat Pabrik</h4>
                        <span class="badge bg-danger bg-opacity-25 text-danger small px-2 py-1 rounded-pill">24 Jam</span>
                    </div>
                    <div class="d-flex flex-column gap-2 small">
                        <div class="d-flex align-items-center justify-content-between p-2 rounded" style="background: rgba(255,255,255,0.03); border: 1px solid var(--border-subtle);">
                            <div>
                                <div class="fw-bold text-white">Posko K3 & HSE</div>
                                <span class="text-muted" style="font-size: 0.75rem;">Ext. 2011 / 2012</span>
                            </div>
                            <a href="tel:2011" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-1"><i class="fa-solid fa-phone"></i> Panggil</a>
                        </div>
                        <div class="d-flex align-items-center justify-content-between p-2 rounded" style="background: rgba(255,255,255,0.03); border: 1px solid var(--border-subtle);">
                            <div>
                                <div class="fw-bold text-white">Klinik Plant A</div>
                                <span class="text-muted" style="font-size: 0.75rem;">Ext. 1104 (UGD 24 Jam)</span>
                            </div>
                            <a href="tel:1104" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-1"><i class="fa-solid fa-phone"></i> Panggil</a>
                        </div>
                        <div class="d-flex align-items-center justify-content-between p-2 rounded" style="background: rgba(255,255,255,0.03); border: 1px solid var(--border-subtle);">
                            <div>
                                <div class="fw-bold text-white">Ruang Kontrol Barcode</div>
                                <span class="text-muted" style="font-size: 0.75rem;">Ext. 3409 (Shift Operator)</span>
                            </div>
                            <a href="tel:3409" class="btn btn-sm btn-outline-primary rounded-pill px-2 py-1"><i class="fa-solid fa-phone"></i> Panggil</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================================================
     MODAL TAMBAH PENGUMUMAN BARU (ADMIN ONLY)
     ========================================================================== -->
<div class="modal fade" id="modalTambahPengumuman" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content dark-modal">
            <div class="modal-header dark-modal-header">
                <h5 class="modal-title fw-bold text-white" id="modalTambahLabel">
                    <i class="fa-solid fa-bullhorn text-primary me-2"></i> Buat Pengumuman Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formTambahPengumuman" onsubmit="handleCreateAnnouncement(event)">
                <div class="modal-body dark-modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label-custom">Judul Pengumuman <span class="text-danger">*</span></label>
                            <input type="text" id="inputJudul" class="form-control-dark" placeholder="Contoh: Pembaruan SOP Pemindaian Barcode Ban Jadi" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Kategori <span class="text-danger">*</span></label>
                            <select id="inputKategori" class="form-select-dark" required>
                                <option value="K3 & Keselamatan">K3 & Keselamatan</option>
                                <option value="Produksi & Teknis" selected>Produksi & Teknis</option>
                                <option value="Maintenance">Maintenance</option>
                                <option value="HRD & Personalia">HRD & Personalia</option>
                                <option value="SOP & Kebijakan">SOP & Kebijakan</option>
                                <option value="Kegiatan & Agenda">Kegiatan & Agenda</option>
                                <option value="Umum">Umum</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Tingkat Prioritas <span class="text-danger">*</span></label>
                            <select id="inputPrioritas" class="form-select-dark" required>
                                <option value="Normal">Normal</option>
                                <option value="Penting" selected>Penting (Highlight Kuning)</option>
                                <option value="Mendesak">Mendesak (Darurat K3 & Produksi)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">Jangkauan Penerima <span class="text-danger">*</span></label>
                            <select id="inputJangkauan" class="form-select-dark" required>
                                <option value="Seluruh Karyawan Plant A" selected>Seluruh Karyawan Plant A</option>
                                <option value="Departemen Barcode">Departemen Barcode</option>
                                <option value="Departemen Produksi">Departemen Produksi</option>
                                <option value="Departemen Maintenance">Departemen Maintenance</option>
                                <option value="Departemen Quality Control">Departemen Quality Control</option>
                                <option value="Departemen HRD & GA">Departemen HRD & GA</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label-custom">Tanggal Publikasi <span class="text-danger">*</span></label>
                            <input type="date" id="inputTanggal" class="form-control-dark" value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label-custom">Status Publikasi <span class="text-danger">*</span></label>
                            <select id="inputStatus" class="form-select-dark" required>
                                <option value="Terbit">Terbit (Publikasikan)</option>
                                <option value="Draft">Draft (Simpan Dulu)</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label-custom">Isi Lengkap Pengumuman <span class="text-danger">*</span></label>
                            <textarea id="inputIsi" class="form-control-dark" rows="5" placeholder="Tuliskan detail pengumuman, instruksi SOP, atau informasi kegiatan..." required></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label-custom">Ringkasan Singkat (Opsional)</label>
                            <input type="text" id="inputRingkasan" class="form-control-dark" placeholder="Ringkasan 1-2 kalimat untuk preview feed">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom"><i class="fa-regular fa-image me-1"></i> Upload Gambar (Opsional)</label>
                            <input type="file" id="inputGambarDemo" class="form-control-dark" accept="image/*">
                            <small class="text-muted" style="font-size: 0.75rem;">Format: JPG, PNG, WEBP (Gambar akan tersimpan ke Database)</small>
                            <div id="imageUploadPreviewContainer" class="mt-2" style="display: none;">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <small class="text-success fw-semibold" style="font-size: 0.76rem;"><i class="fa-solid fa-circle-check me-1"></i> Foto Terhubung ke Database</small>
                                    <span id="imageUploadFileName" class="text-muted text-truncate" style="font-size: 0.72rem; max-width: 150px;"></span>
                                </div>
                                <div style="position: relative; border-radius: 8px; overflow: hidden; border: 1px solid rgba(59, 130, 246, 0.4); background: #0b0c10; max-height: 140px;">
                                    <img id="imageUploadPreviewImg" src="" alt="Preview Gambar" style="width: 100%; height: 140px; object-fit: cover;">
                                    <button type="button" id="btnHapusGambarUpload" class="btn btn-sm btn-danger rounded-pill" style="position: absolute; top: 6px; right: 6px; font-size: 0.72rem; padding: 2px 8px;">
                                        <i class="fa-solid fa-trash me-1"></i> Batal Pakai
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom"><i class="fa-solid fa-paperclip me-1"></i> Nama Dokumen Lampiran (Opsional)</label>
                            <input type="text" id="inputLampiranDemo" class="form-control-dark" placeholder="Contoh: Dokumen_SOP_K3.pdf">
                            <small class="text-muted" style="font-size: 0.75rem;">Lampiran dokumen resmi</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer dark-modal-footer">
                    <button type="button" class="btn btn-outline-dark rounded-pill px-4 text-white" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-primary-white">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan & Publikasikan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ==========================================================================
     MODAL DETAIL PENGUMUMAN
     ========================================================================== -->
<div class="modal fade" id="modalDetailPengumuman" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content dark-modal">
            <div class="modal-header dark-modal-header">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge-priority priority-normal" id="detailModalPriorityBadge">Normal</span>
                    <span class="audience-pill audience-plant-a" id="detailModalAudienceBadge">Seluruh Karyawan</span>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body dark-modal-body">
                <h2 class="text-white fw-bold mb-3" id="detailModalTitle" style="font-size: 1.6rem; line-height: 1.35;"></h2>

                <div class="d-flex align-items-center gap-3 pb-3 mb-3 border-bottom" style="border-color: var(--border-subtle) !important;">
                    <div class="author-avatar" style="width: 44px; height: 44px;">
                        <i class="fa-solid fa-industry fs-5"></i>
                    </div>
                    <div>
                        <div class="text-white fw-bold small" id="detailModalAuthor">Admin Plant A</div>
                        <small class="text-secondary" id="detailModalDate"><i class="fa-regular fa-calendar me-1"></i> 19 Okt 2026</small>
                    </div>
                </div>

                <div class="announcement-bubble mb-4" id="detailModalBody" style="white-space: pre-line; line-height: 1.7; font-size: 0.95rem;"></div>

                <div id="detailModalAttachmentArea" class="mb-3" style="display: none;">
                    <div class="attachment-card-pill" style="cursor: pointer;" onclick="downloadCurrentAttachment()">
                        <div class="attachment-icon">
                            <i class="fa-solid fa-file-pdf"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold text-white" id="detailModalAttachmentName">Dokumen_SOP.pdf</div>
                            <small class="text-muted">Dokumen resmi lampiran pengumuman</small>
                        </div>
                        <i class="fa-solid fa-download text-muted ms-2"></i>
                    </div>
                </div>
            </div>
            <div class="modal-footer dark-modal-footer">
                <button type="button" class="btn btn-outline-dark rounded-pill px-4 text-white" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-outline-light rounded-pill px-4" onclick="window.print()">
                    <i class="fa-solid fa-print me-1"></i> Cetak
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================================================
     LOGIKA JAVASCRIPT: SLIDE INFORMASI, AUTO SLIDE, FULLSCREEN, & FEED
     ========================================================================== -->
<script>
    // Data Pengumuman Lengkap (Terkoneksi ke Database)
    let announcements = [];
    let uploadedImageBase64 = null;

    function processImageFile(file) {
        return new Promise((resolve) => {
            if (!file || !file.type.startsWith('image/')) {
                resolve(null);
                return;
            }
            const reader = new FileReader();
            reader.onload = (e) => {
                const img = new Image();
                img.onload = () => {
                    const maxDim = 1280;
                    let w = img.width;
                    let h = img.height;
                    if (w > maxDim || h > maxDim) {
                        if (w > h) {
                            h = Math.round((h * maxDim) / w);
                            w = maxDim;
                        } else {
                            w = Math.round((w * maxDim) / h);
                            h = maxDim;
                        }
                    }
                    const canvas = document.createElement('canvas');
                    canvas.width = w;
                    canvas.height = h;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, w, h);
                    const dataUrl = canvas.toDataURL('image/jpeg', 0.85);
                    resolve(dataUrl);
                };
                img.onerror = () => resolve(e.target.result);
                img.src = e.target.result;
            };
            reader.onerror = () => resolve(null);
            reader.readAsDataURL(file);
        });
    }

    async function fetchAnnouncements() {
        const apiBase = (window.location.protocol === 'file:' || !window.location.port) ? 'http://localhost:8000' : '';
        try {
            const res = await fetch(`${apiBase}/api/announcements`, { cache: 'no-store' });
            if (res.ok) {
                const data = await res.json();
                if (data.success && Array.isArray(data.announcements)) {
                    announcements = data.announcements;
                    updateStatistics();
                    renderDashboardRecent();
                    return;
                }
            }
        } catch (err) {}
    }

    let currentRole = 'admin';
    let currentFilter = 'all';
    let searchQuery = '';

    // =========================================================================
    // ENGINE SLIDE SHOWCASE (AUTO SLIDE, PROGRESS BAR, FULLSCREEN & 3D TILT)
    // =========================================================================
    let currentSlideIndex = 0;
    const totalSlides = 4;
    const slideDuration = 6000; // 6 detik per slide
    let slideTimer = null;
    let progressStartTime = null;
    let progressAnimationId = null;
    let isAutoSlidePaused = false;
    let currentAttachmentForModal = null;

    function initShowcaseSlider() {
        showSlide(0);
        startAutoSlideTimer();

        // Pause on Mouse Enter, Resume on Mouse Leave
        const showcaseElem = document.getElementById('dashboardShowcase');
        if (showcaseElem) {
            showcaseElem.addEventListener('mouseenter', () => {
                if (!isAutoSlidePaused) {
                    pauseAutoSlideVisuals();
                }
            });

            showcaseElem.addEventListener('mouseleave', () => {
                if (!isAutoSlidePaused) {
                    resumeAutoSlideVisuals();
                }
            });
        }

        // Fullscreen Change Listener
        document.addEventListener('fullscreenchange', handleFullscreenStatusChange);
        document.addEventListener('webkitfullscreenchange', handleFullscreenStatusChange);
        document.addEventListener('mozfullscreenchange', handleFullscreenStatusChange);
        document.addEventListener('MSFullscreenChange', handleFullscreenStatusChange);

        // Keyboard Navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight') {
                nextShowcaseSlide();
            } else if (e.key === 'ArrowLeft') {
                prevShowcaseSlide();
            } else if (e.key === ' ' && document.fullscreenElement) {
                e.preventDefault();
                toggleShowcasePlayPause();
            }
        });
    }

    function showSlide(index) {
        if (index < 0) index = totalSlides - 1;
        if (index >= totalSlides) index = 0;

        currentSlideIndex = index;

        // Update Slide Items
        const slides = document.querySelectorAll('.showcase-slide-item');
        slides.forEach((slide, i) => {
            if (i === currentSlideIndex) {
                slide.classList.add('active');
            } else {
                slide.classList.remove('active');
            }
        });

        // Update Dots
        const dots = document.querySelectorAll('.showcase-dot');
        dots.forEach((dot, i) => {
            if (i === currentSlideIndex) {
                dot.classList.add('active');
            } else {
                dot.classList.remove('active');
            }
        });

        // Update Counter (01 / 04)
        const counterElem = document.getElementById('showcaseCounter');
        if (counterElem) {
            counterElem.textContent = `0${currentSlideIndex + 1} / 0${totalSlides}`;
        }

        // Reset & Restart Progress Bar
        resetProgressBar();
    }

    function nextShowcaseSlide() {
        showSlide(currentSlideIndex + 1);
        if (!isAutoSlidePaused) {
            restartAutoSlideTimer();
        }
    }

    function prevShowcaseSlide() {
        showSlide(currentSlideIndex - 1);
        if (!isAutoSlidePaused) {
            restartAutoSlideTimer();
        }
    }

    function jumpToShowcaseSlide(index) {
        showSlide(index);
        if (!isAutoSlidePaused) {
            restartAutoSlideTimer();
        }
    }

    // Auto Slide Timer & Progress Bar Engine
    function startAutoSlideTimer() {
        clearTimeout(slideTimer);
        cancelAnimationFrame(progressAnimationId);

        progressStartTime = performance.now();
        animateProgressBar();

        slideTimer = setTimeout(() => {
            nextShowcaseSlide();
        }, slideDuration);
    }

    function restartAutoSlideTimer() {
        clearTimeout(slideTimer);
        cancelAnimationFrame(progressAnimationId);
        startAutoSlideTimer();
    }

    function animateProgressBar() {
        const fillBar = document.getElementById('showcaseProgressFill');
        if (!fillBar) return;

        const now = performance.now();
        const elapsed = now - progressStartTime;
        const progress = Math.min((elapsed / slideDuration) * 100, 100);

        fillBar.style.width = progress + '%';

        if (progress < 100 && !isAutoSlidePaused) {
            progressAnimationId = requestAnimationFrame(animateProgressBar);
        }
    }

    function resetProgressBar() {
        const fillBar = document.getElementById('showcaseProgressFill');
        if (fillBar) {
            fillBar.style.width = '0%';
        }
        progressStartTime = performance.now();
    }

    function pauseAutoSlideVisuals() {
        clearTimeout(slideTimer);
        cancelAnimationFrame(progressAnimationId);
        const fillBar = document.getElementById('showcaseProgressFill');
        if (fillBar) {
            fillBar.classList.add('paused');
        }
    }

    function resumeAutoSlideVisuals() {
        const fillBar = document.getElementById('showcaseProgressFill');
        if (fillBar) {
            fillBar.classList.remove('paused');
        }
        // Hitung sisa waktu
        const fillWidth = fillBar ? parseFloat(fillBar.style.width) || 0 : 0;
        const remainingTime = Math.max(slideDuration * (1 - fillWidth / 100), 500);

        clearTimeout(slideTimer);
        progressStartTime = performance.now() - (slideDuration * (fillWidth / 100));
        animateProgressBar();

        slideTimer = setTimeout(() => {
            nextShowcaseSlide();
        }, remainingTime);
    }

    function toggleShowcasePlayPause() {
        const btn = document.getElementById('showcasePlayPauseBtn');
        const icon = document.getElementById('showcasePlayPauseIcon');

        if (isAutoSlidePaused) {
            // Resume
            isAutoSlidePaused = false;
            if (icon) icon.className = 'fa-solid fa-pause';
            if (btn) btn.classList.remove('active');
            resumeAutoSlideVisuals();
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'info',
                title: 'Auto Slide Berjalan',
                timer: 1500,
                showConfirmButton: false,
                background: '#14151b',
                color: '#fff'
            });
        } else {
            // Pause
            isAutoSlidePaused = true;
            if (icon) icon.className = 'fa-solid fa-play';
            if (btn) btn.classList.add('active');
            pauseAutoSlideVisuals();
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'info',
                title: 'Auto Slide Dijeda',
                timer: 1500,
                showConfirmButton: false,
                background: '#14151b',
                color: '#fff'
            });
        }
    }

    // =========================================================================
    // FULLSCREEN DISPLAY MODE
    // =========================================================================
    function toggleShowcaseFullscreen() {
        const showcaseElem = document.getElementById('dashboardShowcase');
        if (!showcaseElem) return;

        if (!document.fullscreenElement && !document.webkitFullscreenElement && !showcaseElem.classList.contains('is-fullscreen')) {
            // Masuk Fullscreen
            if (showcaseElem.requestFullscreen) {
                showcaseElem.requestFullscreen().catch(err => {
                    // Fallback CSS Fullscreen jika browser batasi fullscreen otomatis
                    showcaseElem.classList.add('is-fullscreen');
                    handleFullscreenStatusChange();
                });
            } else if (showcaseElem.webkitRequestFullscreen) {
                showcaseElem.webkitRequestFullscreen();
            } else {
                showcaseElem.classList.add('is-fullscreen');
                handleFullscreenStatusChange();
            }
        } else {
            exitShowcaseFullscreen();
        }
    }

    function exitShowcaseFullscreen() {
        const showcaseElem = document.getElementById('dashboardShowcase');
        if (document.exitFullscreen) {
            document.exitFullscreen().catch(() => {});
        } else if (document.webkitExitFullscreen) {
            document.webkitExitFullscreen();
        }
        if (showcaseElem) {
            showcaseElem.classList.remove('is-fullscreen');
        }
        handleFullscreenStatusChange();
    }

    function handleFullscreenStatusChange() {
        const showcaseElem = document.getElementById('dashboardShowcase');
        const icon = document.getElementById('showcaseFullscreenIcon');
        const isFull = !!(document.fullscreenElement || document.webkitFullscreenElement || (showcaseElem && showcaseElem.classList.contains('is-fullscreen')));

        if (icon) {
            icon.className = isFull ? 'fa-solid fa-compress' : 'fa-solid fa-expand';
        }

        const exitBtn = document.getElementById('exitFullscreenBtn');
        if (exitBtn) {
            exitBtn.style.display = isFull ? 'inline-flex' : 'none';
        }
    }

    // Interactive 3D Perspective Tilt for Hero Images
    function handleImageTilt(e, card) {
        const rect = card.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        const centerX = rect.width / 2;
        const centerY = rect.height / 2;

        const deltaX = (x - centerX) / centerX;
        const deltaY = (y - centerY) / centerY;

        const rotateX = -deltaY * 8; // degrees
        const rotateY = deltaX * 10;

        card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.03, 1.03, 1.03)`;
    }

    function resetImageTilt(card) {
        card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)';
    }

    // Modal & Action Helpers
    function openShowcaseDetail(id) {
        openDetailModal(id);
    }

    function simulateDownload(filename) {
        Swal.fire({
            title: 'Unduh Dokumen',
            text: `Memulai pengunduhan file lampiran: ${filename}`,
            icon: 'success',
            background: '#14151b',
            color: '#fff',
            confirmButtonColor: '#3b82f6',
            confirmButtonText: 'OK'
        });
    }

    function downloadCurrentAttachment() {
        if (currentAttachmentForModal) {
            simulateDownload(currentAttachmentForModal);
        }
    }

    // =========================================================================
    // FEED & STATS RENDER LOGIC
    // =========================================================================
    document.addEventListener('DOMContentLoaded', () => {
        initShowcaseSlider();
        fetchAnnouncements();

        const urlParams = new URLSearchParams(window.location.search);
        const roleParam = urlParams.get('role');
        const savedRole = localStorage.getItem('view_mode');
        const authUser = JSON.parse(localStorage.getItem('cms_auth_user') || 'null');

        if (roleParam === 'karyawan' || (!roleParam && savedRole === 'karyawan')) {
            setRole('karyawan');
        } else {
            setRole('admin');
        }

        if (authUser && authUser.name) {
            const nameEl = document.getElementById('userNameLabel');
            const subEl = document.getElementById('userSubLabel');
            if (nameEl) nameEl.textContent = authUser.name;
            if (subEl) subEl.textContent = authUser.dept || (authUser.role === 'admin' ? 'GT Barcode & Ops' : 'Divisi Operasional');
        }

        // Listener untuk Upload Gambar di Modal Tambah Pengumuman
        const inputGambar = document.getElementById('inputGambarDemo');
        const previewBox = document.getElementById('imageUploadPreviewContainer');
        const previewImg = document.getElementById('imageUploadPreviewImg');
        const previewName = document.getElementById('imageUploadFileName');
        const btnHapusGambar = document.getElementById('btnHapusGambarUpload');

        if (inputGambar) {
            inputGambar.addEventListener('change', async (e) => {
                const file = e.target.files && e.target.files[0];
                if (file) {
                    const base64 = await processImageFile(file);
                    if (base64) {
                        uploadedImageBase64 = base64;
                        if (previewImg) previewImg.src = base64;
                        if (previewName) previewName.textContent = file.name;
                        if (previewBox) previewBox.style.display = 'block';
                    }
                }
            });
        }

        if (btnHapusGambar) {
            btnHapusGambar.addEventListener('click', () => {
                if (inputGambar) inputGambar.value = '';
                uploadedImageBase64 = null;
                if (previewImg) previewImg.src = '';
                if (previewName) previewName.textContent = '';
                if (previewBox) previewBox.style.display = 'none';
            });
        }

        renderFeed();
        updateStatistics();
    });

    function setRole(role) {
        currentRole = role;
        const roleLabel = document.getElementById('roleLabel');
        const roleIcon = document.getElementById('roleIcon');
        const quickPostCard = document.getElementById('quickPostCard');
        const adminCreateBtnGroup = document.getElementById('adminCreateBtnGroup');
        const draftPill = document.getElementById('draftPill');

        if (role === 'admin') {
            if (roleLabel) roleLabel.textContent = 'Admin';
            if (roleIcon) roleIcon.className = 'fa-solid fa-shield-halved text-primary me-1';
            if (quickPostCard) quickPostCard.style.display = 'block';
            if (adminCreateBtnGroup) adminCreateBtnGroup.style.display = 'block';
            if (draftPill) draftPill.style.display = 'inline-flex';
        } else {
            if (roleLabel) roleLabel.textContent = 'Karyawan';
            if (roleIcon) roleIcon.className = 'fa-solid fa-user text-success me-1';
            if (quickPostCard) quickPostCard.style.display = 'none';
            if (adminCreateBtnGroup) adminCreateBtnGroup.style.display = 'none';
            if (draftPill) draftPill.style.display = 'none';
            if (currentFilter === 'draft') currentFilter = 'all';
        }

        renderFeed();
        updateStatistics();
    }

    function renderFeed() {
        const feedContainer = document.getElementById('feedCardsList');
        const emptyFeedCard = document.getElementById('emptyFeedCard');
        if (!feedContainer) return;
        feedContainer.innerHTML = '';

        let filtered = announcements.filter(item => {
            if (currentRole === 'karyawan' && item.status === 'Draft') return false;

            if (currentFilter === 'mendesak' && item.prioritas !== 'Mendesak') return false;
            if (currentFilter === 'penting' && item.prioritas !== 'Penting') return false;
            if (currentFilter === 'plant-a' && item.jangkauan !== 'Seluruh Karyawan Plant A') return false;
            if (currentFilter === 'barcode' && item.jangkauan !== 'Departemen Barcode') return false;
            if (currentFilter === 'draft' && item.status !== 'Draft') return false;
            if (currentFilter === 'terbit' && item.status !== 'Terbit') return false;

            if (searchQuery.trim() !== '') {
                const q = searchQuery.toLowerCase();
                const match = item.judul.toLowerCase().includes(q) ||
                              item.isi.toLowerCase().includes(q) ||
                              item.kategori.toLowerCase().includes(q) ||
                              item.penulis.toLowerCase().includes(q);
                if (!match) return false;
            }
            return true;
        });

        if (filtered.length === 0) {
            if (emptyFeedCard) emptyFeedCard.style.display = 'block';
            return;
        } else {
            if (emptyFeedCard) emptyFeedCard.style.display = 'none';
        }

        filtered.forEach(item => {
            const card = document.createElement('article');
            card.className = 'announcement-card';
            card.id = `pengumuman-${item.id}`;

            let priorityBadge = '';
            if (item.prioritas === 'Mendesak') {
                priorityBadge = '<span class="badge-priority priority-mendesak"><i class="fa-solid fa-fire"></i> Mendesak</span>';
            } else if (item.prioritas === 'Penting') {
                priorityBadge = '<span class="badge-priority priority-penting"><i class="fa-solid fa-circle-exclamation"></i> Penting</span>';
            } else {
                priorityBadge = '<span class="badge-priority priority-normal"><i class="fa-solid fa-check"></i> Normal</span>';
            }

            const draftBadge = item.status === 'Draft' 
                ? '<span class="badge-status-draft"><i class="fa-solid fa-pencil me-1"></i> Draft</span>' 
                : '';

            const audienceClass = item.jangkauan === 'Seluruh Karyawan Plant A' ? 'audience-plant-a' : 'audience-dept';

            let adminDropdown = '';
            if (currentRole === 'admin') {
                adminDropdown = `
                    <div class="dropdown">
                        <button class="card-more-btn" data-bs-toggle="dropdown" aria-expanded="false" title="Menu Tindakan">
                            <i class="fa-solid fa-ellipsis"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow" style="background-color: var(--bg-surface-elevated); border: 1px solid var(--border-subtle);">
                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="toggleStatus(${item.id})"><i class="fa-solid fa-toggle-on me-2 text-warning"></i> Ubah Jadi ${item.status === 'Terbit' ? 'Draft' : 'Terbit'}</a></li>
                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="openDetailModal(${item.id})"><i class="fa-solid fa-eye me-2 text-info"></i> Lihat Rincian</a></li>
                            <li><hr class="dropdown-divider" style="border-color: var(--border-subtle);"></li>
                            <li><a class="dropdown-item text-danger" href="javascript:void(0)" onclick="deleteAnnouncement(${item.id})"><i class="fa-solid fa-trash me-2"></i> Hapus Pengumuman</a></li>
                        </ul>
                    </div>
                `;
            }

            let imageElement = '';
            if (item.gambar) {
                imageElement = `
                    <div class="announcement-card-media mb-3" style="border-radius: 12px; overflow: hidden; max-height: 240px; position: relative; border: 1px solid var(--border-subtle); background: #000; cursor: pointer;" onclick="openDetailModal(${item.id})">
                        <img src="${item.gambar}" alt="${item.judul}" style="width: 100%; height: 210px; object-fit: cover; transition: transform 0.3s ease;">
                    </div>
                `;
            }

            card.innerHTML = `
                <div class="card-top-meta">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        ${priorityBadge}
                        <span class="audience-pill ${audienceClass}">
                            <i class="fa-solid ${item.jangkauan === 'Seluruh Karyawan Plant A' ? 'fa-industry' : 'fa-barcode'} me-1"></i>
                            ${item.jangkauan}
                        </span>
                        ${draftBadge}
                    </div>
                    ${adminDropdown}
                </div>

                <h2 class="announcement-title" onclick="openDetailModal(${item.id})">
                    ${item.judul}
                </h2>

                ${imageElement}

                <div class="announcement-meta-row">
                    <div class="meta-left-group">
                        <div class="author-avatar"><i class="fa-solid fa-industry"></i></div>
                        <div>
                            <div class="meta-author">${item.penulis}</div>
                            <div class="meta-date"><i class="fa-regular fa-calendar me-1"></i> ${item.tanggal} • <span class="text-info">${item.kategori}</span></div>
                        </div>
                    </div>
                    <div class="meta-views"><i class="fa-regular fa-eye me-1"></i> ${item.views} Dilihat</div>
                </div>

                <div class="announcement-bubble">
                    ${item.ringkasan || item.isi.substring(0, 160) + '...'}
                </div>

                <div class="card-footer-actions">
                    <button type="button" class="btn btn-sm btn-outline-light rounded-pill px-3" onclick="openDetailModal(${item.id})">
                        <i class="fa-regular fa-file-lines me-1"></i> Baca Selengkapnya
                    </button>
                    ${item.lampiran ? `
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 text-white" onclick="simulateDownload('${item.lampiran}')">
                            <i class="fa-solid fa-file-pdf text-danger me-1"></i> ${item.lampiran}
                        </button>
                    ` : ''}
                </div>
            `;

            feedContainer.appendChild(card);
        });
    }

    function openDetailModal(id) {
        const item = announcements.find(a => a.id === id);
        if (!item) return;

        item.views += 1;
        updateStatistics();

        const titleEl = document.getElementById('detailModalTitle');
        const authorEl = document.getElementById('detailModalAuthor');
        const dateEl = document.getElementById('detailModalDate');
        const bodyEl = document.getElementById('detailModalBody');
        const priorityBadgeEl = document.getElementById('detailModalPriorityBadge');
        const audienceBadgeEl = document.getElementById('detailModalAudienceBadge');
        const attachmentArea = document.getElementById('detailModalAttachmentArea');
        const attachmentName = document.getElementById('detailModalAttachmentName');

        if (titleEl) titleEl.textContent = item.judul;
        if (authorEl) authorEl.textContent = item.penulis;
        if (dateEl) dateEl.innerHTML = `<i class="fa-regular fa-calendar me-1"></i> ${item.tanggal} • ${item.kategori}`;
        if (bodyEl) bodyEl.textContent = item.isi;

        if (priorityBadgeEl) {
            priorityBadgeEl.className = `badge-priority priority-${item.prioritas.toLowerCase()}`;
            priorityBadgeEl.textContent = item.prioritas;
        }

        if (audienceBadgeEl) {
            audienceBadgeEl.className = item.jangkauan === 'Seluruh Karyawan Plant A' ? 'audience-pill audience-plant-a' : 'audience-pill audience-dept';
            audienceBadgeEl.textContent = item.jangkauan;
        }

        if (item.lampiran && attachmentArea && attachmentName) {
            attachmentArea.style.display = 'block';
            attachmentName.textContent = item.lampiran;
            currentAttachmentForModal = item.lampiran;
        } else if (attachmentArea) {
            attachmentArea.style.display = 'none';
            currentAttachmentForModal = null;
        }

        const modal = new bootstrap.Modal(document.getElementById('modalDetailPengumuman'));
        modal.show();
    }

    async function handleCreateAnnouncement(e) {
        e.preventDefault();
        const judul = document.getElementById('inputJudul').value.trim();
        const kategori = document.getElementById('inputKategori').value;
        const prioritas = document.getElementById('inputPrioritas').value;
        const jangkauan = document.getElementById('inputJangkauan').value;
        const tanggal = document.getElementById('inputTanggal').value;
        const status = document.getElementById('inputStatus').value;
        const isi = document.getElementById('inputIsi').value.trim();
        const ringkasan = document.getElementById('inputRingkasan').value.trim();
        const lampiran = document.getElementById('inputLampiranDemo').value.trim() || null;

        let gambar = uploadedImageBase64 || null;
        const fileInput = document.getElementById('inputGambarDemo');
        if (!gambar && fileInput && fileInput.files && fileInput.files[0]) {
            gambar = await processImageFile(fileInput.files[0]);
        }

        const newId = announcements.length > 0 ? Math.max(...announcements.map(a => a.id)) + 1 : 1;

        const newAnnouncement = {
            id: newId,
            judul: judul,
            kategori: kategori,
            prioritas: prioritas,
            jangkauan: jangkauan,
            tanggal: tanggal,
            status: status,
            penulis: 'Admin Plant A',
            views: 1,
            ringkasan: ringkasan || (isi.substring(0, 150) + '...'),
            isi: isi,
            lampiran: lampiran,
            gambar: gambar
        };

        const apiBase = (window.location.protocol === 'file:' || !window.location.port) ? 'http://localhost:8000' : '';
        try {
            await fetch(`${apiBase}/api/announcements`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(newAnnouncement)
            });
        } catch (err) {}

        announcements.unshift(newAnnouncement);
        document.getElementById('formTambahPengumuman').reset();
        uploadedImageBase64 = null;
        const previewBox = document.getElementById('imageUploadPreviewContainer');
        if (previewBox) previewBox.style.display = 'none';
        const previewImg = document.getElementById('imageUploadPreviewImg');
        if (previewImg) previewImg.src = '';

        bootstrap.Modal.getInstance(document.getElementById('modalTambahPengumuman')).hide();

        renderFeed();
        updateStatistics();

        Swal.fire({
            icon: 'success',
            title: 'Berhasil Dipublikasikan!',
            text: 'Pengumuman baru telah berhasil disimpan ke feed informasi.',
            background: '#14151b',
            color: '#fff',
            confirmButtonColor: '#3b82f6'
        });
    }

    function toggleStatus(id) {
        const item = announcements.find(a => a.id === id);
        if (!item) return;

        item.status = item.status === 'Terbit' ? 'Draft' : 'Terbit';
        renderFeed();
        updateStatistics();

        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: `Status diubah menjadi: ${item.status}`,
            showConfirmButton: false,
            timer: 2000,
            background: '#14151b',
            color: '#fff'
        });
    }

    function deleteAnnouncement(id) {
        Swal.fire({
            title: 'Hapus Pengumuman?',
            text: 'Data yang dihapus tidak dapat dipulihkan kembali.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#2b2d38',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            background: '#14151b',
            color: '#fff'
        }).then((result) => {
            if (result.isConfirmed) {
                announcements = announcements.filter(a => a.id !== id);
                renderFeed();
                updateStatistics();
                Swal.fire({
                    icon: 'success',
                    title: 'Dihapus!',
                    text: 'Pengumuman telah dihapus.',
                    timer: 1500,
                    showConfirmButton: false,
                    background: '#14151b',
                    color: '#fff'
                });
            } 
        });
    }

    function updateStatistics() {
        const total = announcements.length;
        const terbit = announcements.filter(a => a.status === 'Terbit').length;
        const mendesak = announcements.filter(a => a.prioritas === 'Mendesak' && (currentRole === 'admin' || a.status === 'Terbit')).length;
        const draft = announcements.filter(a => a.status === 'Draft').length;

        const statTotal = document.getElementById('statTotal');
        const statTerbit = document.getElementById('statTerbit');
        const statMendesak = document.getElementById('statMendesak');
        const statDraft = document.getElementById('statDraft');

        if (statTotal) statTotal.textContent = total;
        if (statTerbit) statTerbit.textContent = terbit;
        if (statMendesak) statMendesak.textContent = mendesak;
        if (statDraft) statDraft.textContent = draft;
    }

    function applyPillFilter(filter) {
        currentFilter = filter;
        const pills = document.querySelectorAll('#filterPillsContainer .filter-badge-pill');
        pills.forEach(p => {
            if (p.getAttribute('data-filter') === filter) {
                p.classList.add('active');
            } else {
                p.classList.remove('active');
            }
        });

        const resetBtn = document.getElementById('resetFilterBtn');
        if (resetBtn) {
            resetBtn.style.display = filter === 'all' && !searchQuery ? 'none' : 'inline-flex';
        }
        renderFeed();
    }

    function applySideTab(tab, element) {
        const tabs = document.querySelectorAll('#sideTabsPill .side-tab-item');
        tabs.forEach(t => t.classList.remove('active'));
        if (element) element.classList.add('active');
        applyPillFilter(tab);
    }

    function handleSearch(val) {
        searchQuery = val;
        const resetBtn = document.getElementById('resetFilterBtn');
        if (resetBtn) {
            resetBtn.style.display = currentFilter === 'all' && !searchQuery ? 'none' : 'inline-flex';
        }
        renderFeed();
    }

    function resetFilters(showToast = false) {
        currentFilter = 'all';
        searchQuery = '';
        const searchInput = document.getElementById('searchPengumuman');
        if (searchInput) searchInput.value = '';

        applyPillFilter('all');
        const tabs = document.querySelectorAll('#sideTabsPill .side-tab-item');
        tabs.forEach((t, i) => {
            if (i === 0) t.classList.add('active');
            else t.classList.remove('active');
        });

        if (showToast) {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'info',
                title: 'Feed Pengumuman Diperbarui',
                showConfirmButton: false,
                timer: 1500,
                background: '#14151b',
                color: '#fff'
            });
        }
    }

    function showNavAlert(title) {
        Swal.fire({
            title: title,
            text: 'Menu ini aktif dan siap dihubungkan ke modul database CMS.',
            icon: 'info',
            background: '#14151b',
            color: '#fff',
            confirmButtonColor: '#3b82f6'
        });
    }
</script>
