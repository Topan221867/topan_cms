# TopanTAI - CMS Plant A PT Gajah Tunggal Tbk

Aplikasi Web Content Management System (CMS) internal operasional Plant A PT Gajah Tunggal Tbk.

Dirancang untuk:
- Display Slide Informasi Showcase Otomatis & Fullscreen untuk TV / Monitor Pabrik.
- Portal Berita, Instruksi Kerja, SOP, K3, dan Pengumuman Operasional Pabrik.
- Manajemen Pengguna Karyawan & Administrator Departemen Barcode / Divisi Operasional.

---

## 🚀 Cara Menjalankan Website

### Opsi 1: Mode Server Lokal PowerShell (Instan, Tanpa Perlu XAMPP)
1. Cukup klik ganda file **`KLIK_UNTUK_BUKA_WEBSITE.bat`**.
2. Browser akan otomatis terbuka ke:
   - Login: [http://localhost:8000/login.html](http://localhost:8000/login.html)
   - Dashboard Showcase: [http://localhost:8000/index.html](http://localhost:8000/index.html)
   - Lupa Password: [http://localhost:8000/lupa-password.html](http://localhost:8000/lupa-password.html)
3. Atau jalankan via terminal PowerShell:
   ```powershell
   powershell -ExecutionPolicy Bypass -File .\server.ps1
   ```

### Opsi 2: Mode PHP MVC + MySQL (Apache / XAMPP)
1. Letakkan folder project ini di dalam direktori htdocs XAMPP:
   `C:\xampp\htdocs\TopanTAI`
2. Nyalakan modul **Apache** dan **MySQL** di XAMPP Control Panel.
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`) lalu buat database `db_topantai_cms`.
4. Import file migrasi dan seeder:
   - `database/migrations/schema.sql`
   - `database/seeder.sql`
5. Buka di browser:
   - [http://localhost/TopanTAI/public](http://localhost/TopanTAI/public)

---

## 🔑 Akun Default Terdaftar

| Username | Password | Role | Departemen |
| :--- | :--- | :--- | :--- |
| **`saya`** | `21092005` | Admin | Departemen Barcode |
| **`topan123`** | `admin123` | Admin | Departemen Barcode |
| **`topan wijaksono`** | `topan123` | Admin | Departemen Barcode |
| **`admin`** | `admin123` | Admin | GT Barcode & Ops |
| **`user`** | `user123` | Operator / Karyawan | Divisi Operasional |

---

## 📁 Struktur Direktori Project

```text
TopanTAI/
├── KLIK_UNTUK_BUKA_WEBSITE.bat       # Launcher 1-klik untuk start server & buka browser
├── server.ps1                        # Web server lokal PowerShell + REST API
├── README.md                         # Dokumentasi lengkap
├── .htaccess                         # URL Rewrite root untuk Apache
├── .vscode/
│   └── launch.json                   # Konfigurasi debugger Chrome
├── app/
│   ├── config/
│   │   ├── config.php                # Pengaturan Base URL & konstanta
│   │   └── database.php              # Pengaturan koneksi MySQL
│   ├── controllers/
│   │   ├── AuthController.php        # Autentikasi login & logout
│   │   ├── DashboardController.php   # Tampilan dashboard utama
│   │   ├── InformasiController.php   # CRUD pengumuman, SOP, & instruksi kerja
│   │   ├── InputModelController.php  # Master input model ban
│   │   └── UserController.php        # Manajemen pengguna
│   ├── core/
│   │   ├── App.php                   # Core Routing & URL Parser
│   │   ├── Controller.php            # Base Controller
│   │   ├── Database.php              # PDO Database Wrapper
│   │   └── Flasher.php               # Flash Notification Messages
│   ├── models/
│   │   ├── InformasiModel.php        # Model database pengumuman
│   │   ├── InputModel.php            # Model data model ban
│   │   └── UserModel.php             # Model data akun pengguna
│   └── views/
│       ├── auth/login.php
│       ├── dashboard/index.php
│       ├── informasi/
│       │   ├── index.php
│       │   ├── create.php
│       │   ├── edit.php
│       │   └── detail.php
│       ├── input_model/
│       │   ├── index.php
│       │   └── modal_input.php
│       ├── layouts/
│       │   ├── header.php
│       │   ├── navbar.php
│       │   ├── sidebar.php
│       │   └── footer.php
│       └── users/
│           ├── index.php
│           ├── edit.php
│           └── delete_modal.php
├── database/
│   ├── announcements.json            # Database JSON pengumuman (server.ps1)
│   ├── users.json                    # Database JSON akun (server.ps1)
│   ├── seeder.sql                    # Data seeder MySQL
│   └── migrations/
│       └── schema.sql                # Skema tabel database MySQL
└── public/
    ├── .htaccess                     # URL rewrite public untuk Apache
    ├── index.php                     # Front controller PHP MVC
    ├── index.html                    # Dashboard Slide TV Fullscreen standalone
    ├── login.html                    # Halaman Login Glassmorphism standalone
    ├── lupa-password.html            # Halaman reset kata sandi
    ├── reset-password.html           # Halaman reset kata sandi
    └── assets/
        ├── css/
        │   └── style.css             # Stylesheet tema dark mode responsif
        └── js/
            └── script.js             # Skrip interaksi & datatables
```
