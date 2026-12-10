-- =================================================================
-- SEEDER DATA AWAL CMS GAJAH TUNGGAL PLANT A
-- File: database/seeder.sql
-- =================================================================

USE `db_topantai_cms`;

-- Data Departemen
INSERT INTO `departemen` (`id`, `kode`, `nama_departemen`, `deskripsi`) VALUES
(1, 'ALL', 'Seluruh Karyawan Plant A', 'Jangkauan umum ke seluruh area operasional Plant A'),
(2, 'BCD', 'Departemen Barcode', 'Divisi pemindaian barcode, verifikasi batch ban, dan sistem identifikasi produk'),
(3, 'PRD', 'Departemen Produksi', 'Divisi pengolahan kompon, perakitan ban, dan proses curing'),
(4, 'MTC', 'Departemen Maintenance', 'Divisi pemeliharaan mesin, mekanikal, dan electrical plant'),
(5, 'QC', 'Departemen Quality Control', 'Divisi pengujian mutu, lab fisik, dan inspeksi akhir ban'),
(6, 'HRD', 'Departemen HRD & GA', 'Divisi personalia, pelatihan, hubungan industrial, dan umum'),
(7, 'LOG', 'Departemen Logistik & Gudang', 'Divisi supply material dan penanganan distribusi produk')
ON DUPLICATE KEY UPDATE `nama_departemen`=VALUES(`nama_departemen`);

-- Data Akun Default (Password: admin123, user123, topan123, admin)
INSERT INTO `users` (`id`, `nik`, `nama`, `username`, `email`, `password`, `role`, `departemen_id`, `status`, `avatar`) VALUES
(1, 'GT-ADM-001', 'Administrator Plant A', 'admin', 'admin.planta@gt-tires.com', '$2y$10$Q7Ym1q4wJgY4QY/eJqLhEuW1VvGzVz6wGkG9g2k6iA6B/qG6tXfOm', 'Admin', 1, 'active', 'admin-avatar.png'),
(2, 'M26-0741', 'Topan Wijaksono', 'Topan Wijaksono', 'topan.barcode@gt-tires.com', '$2y$10$Q7Ym1q4wJgY4QY/eJqLhEuW1VvGzVz6wGkG9g2k6iA6B/qG6tXfOm', 'Admin', 2, 'active', 'admin-avatar.png'),
(3, 'GT-KRY-002', 'Karyawan Plant A', 'karyawan', 'karyawan.planta@gt-tires.com', '$2y$10$tJ92m8XN0QYqf7v4oO7aA.K2VfGzVz6wGkG9g2k6iA6B/user123', 'Karyawan', 1, 'active', 'user-avatar.png')
ON DUPLICATE KEY UPDATE `nama`=VALUES(`nama`), `nik`=VALUES(`nik`), `role`=VALUES(`role`);

-- Data Sampel Pengumuman Plant A PT Gajah Tunggal Tbk
INSERT INTO `pengumuman` (`id`, `judul`, `slug`, `kategori`, `prioritas`, `jangkauan`, `isi`, `ringkasan`, `gambar`, `lampiran`, `nama_lampiran`, `status`, `tanggal_publikasi`, `penulis_id`, `penulis_nama`, `views_count`) VALUES
(1, 
'Sosialisasi Standar Baru Keselamatan Kerja & Wajib APD di Area Produksi Plant A',
'sosialisasi-standar-baru-keselamatan-kerja-dan-wajib-apd-di-area-produksi-plant-a',
'K3 & Keselamatan',
'Mendesak',
'Seluruh Karyawan Plant A',
'Sehubungan dengan komitmen PT Gajah Tunggal Tbk dalam menjaga keselamatan kerja (Zero Accident), diberitahukan kepada seluruh karyawan Plant A (Shift 1, 2, dan 3) bahwa mulai tanggal 20 Oktober seluruh personel yang memasuki zona operasional diwajibkan mematuhi protokol keselamatan kerja terbaru:\n\n1. Menggunakan Sepatu Safety berstandar baja di seluruh area workshop dan lintasan forklift.\n2. Wajib memakai kacamata pelindung (Safety Goggles) pada lintasan mixing dan pemotongan cord.\n3. Ear plug wajib dikenakan pada area dengan kebisingan di atas 85 dB.\n4. Dilarang keras membawa smartphone ke lintasan conveyor aktif tanpa izin supervisor.\n\nPemeriksaan rutin oleh tim K3 & Security akan dilakukan secara berkala. Mohon kerjasamanya demi keselamatan dan kesehatan kita bersama.',
'Wajib mengenakan APD lengkap dan mematuhi regulasi Zero Accident terbaru bagi seluruh karyawan di lingkungan kerja Plant A.',
NULL,
NULL,
'Protokol_K3_PlantA_2026.pdf',
'Terbit',
CURDATE(),
1,
'HSE Team Plant A',
142),

(2, 
'Pembaruan Prosedur Pemindaian Barcode Batch Ban Jadi (Tire Finishing)',
'pembaruan-prosedur-pemindaian-barcode-batch-ban-jadi-tire-finishing',
'Produksi & Teknis',
'Penting',
'Departemen Barcode',
'Diberitahukan kepada rekan-rekan tim Departemen Barcode dan Verifikasi Plant A, terhitung mulai shift pagi esok hari, sistem barcode scanner genggam telah diperbarui ke firmware versi 4.2.1.\n\nBeberapa poin yang wajib diperhatikan:\n1. Pastikan setiap label barcode ban di-scan dua kali untuk validasi serial number dan tanggal produksi (DOT).\n2. Jika sistem scanner mengeluarkan bunyi bip panjang 3 kali, produk masuk ke status pending inspection dan wajib diletakkan di rak kuning.\n3. Laporkan segera ke teknisi IT jika terdapat delay transfer data ke server pusat lebih dari 10 detik.\n\nBriefing teknis akan diadakan 15 menit sebelum pergantian shift.',
'Pembaruan firmware scanner v4.2.1 dan alur validasi ganda barcode ban jadi pada divisi verifikasi barcode.',
NULL,
NULL,
'SOP_Barcode_Finishing_v4.pdf',
'Terbit',
CURDATE() - INTERVAL 1 DAY,
1,
'Tim Supervisor Barcode',
89),

(3, 
'Jadwal Pemeliharaan Preventif (Preventive Maintenance) Mesin Curing Unit 3 & 4',
'jadwal-pemeliharaan-preventif-preventive-maintenance-mesin-curing-unit-3-dan-4',
'Maintenance',
'Normal',
'Seluruh Karyawan Plant A',
'Departemen Maintenance akan melaksanakan agenda Preventive Maintenance rutin semesteran untuk mesin Curing Unit 3 dan 4 guna memastikan stabilitas tekanan uap dan performa pemanasan vulkanisasi ban.\n\nJadwal pengerjaan:\n- Hari/Tanggal: Sabtu - Minggu akhir pekan ini\n- Pukul: 22.00 WIB s/d selesai\n\nSelama proses maintenance berlangsung, jalur lintasan line C-4 akan dialihkan sementara. Operator yang bertugas harap berkoordinasi dengan kepala regu masing-masing.',
'Agenda maintenance berkala mesin curing unit 3 dan 4 untuk kalibrasi tekanan dan performa vulkanisasi.',
NULL,
NULL,
NULL,
'Terbit',
CURDATE() - INTERVAL 3 DAY,
1,
'Maintenance Dept',
64),

(4, 
'Pelaksanaan Medical Check-Up (MCU) Tahunan Karyawan Plant A Tahun 2026',
'pelaksanaan-medical-check-up-mcu-tahunan-karyawan-plant-a-tahun-2026',
'HRD & Personalia',
'Penting',
'Seluruh Karyawan Plant A',
'Manajemen PT Gajah Tunggal Tbk bekerjasama dengan Klinik Perusahaan menyelenggarakan Medical Check-Up (MCU) Tahunan bagi seluruh karyawan Plant A. MCU ini bertujuan untuk memantau kondisi kesehatan berkala seluruh pekerja.\n\nPersyaratan peserta MCU:\n1. Berpuasa minimal 8-10 jam sebelum pengambilan sampel darah (hanya diperbolehkan minum air putih).\n2. Membawa ID Card Karyawan dan lembar kupon pemeriksaan yang telah dibagikan HRD.\n3. Jadwal per departemen dapat dilihat pada lampiran pengumuman ini.',
'Pemeriksaan kesehatan tahunan untuk seluruh pekerja Plant A. Harap perhatikan jadwal per divisi dan instruksi puasa.',
NULL,
NULL,
'Jadwal_MCU_PlantA_2026.pdf',
'Terbit',
CURDATE() - INTERVAL 5 DAY,
1,
'HRD & Medical Center',
210),

(5, 
'[DRAFT] Rencana Efisiensi Penggunaan Energi Listrik dan Pengurangan Emisi Karbon',
'rencana-efisiensi-penggunaan-energi-listrik-dan-pengurangan-emisi-karbon',
'SOP & Kebijakan',
'Normal',
'Seluruh Karyawan Plant A',
'Dalam rangka mendukung keberlanjutan lingkungan dan efisiensi konsumsi daya di seluruh plant, departemen Engineering tengah menyusun draf SOP terkait pemadaman mesin bantu di waktu jeda produksi dan optimalisasi pencahayaan LED di hall produksi utama.',
'Rancangan kebijakan efisiensi energi listrik dan pengurangan emisi karbon di fasilitas pabrik.',
NULL,
NULL,
NULL,
'Draft',
CURDATE() - INTERVAL 7 DAY,
1,
'Sustainability Team',
15)
ON DUPLICATE KEY UPDATE `judul`=VALUES(`judul`);

