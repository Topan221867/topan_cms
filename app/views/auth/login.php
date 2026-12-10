<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= APP_NAME ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Offline Downloaded CSS Libraries -->
    <link rel="stylesheet" href="<?= asset('css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/sweetalert2.min.css') ?>">

    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.12);
            --glass-border: rgba(255, 255, 255, 0.28);
            --glass-input-bg: rgba(255, 255, 255, 0.10);
            --glass-input-border: rgba(255, 255, 255, 0.22);
            --btn-gradient: linear-gradient(135deg, #a3e635 0%, #16a34a 100%);
            --btn-gradient-hover: linear-gradient(135deg, #bef264 0%, #15803d 100%);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: url('<?= asset('img/login-bg.jpg') ?>') no-repeat center center fixed;
            background-size: cover;
            position: relative;
            padding: 24px 16px;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at center, rgba(0, 0, 0, 0.15) 0%, rgba(0, 0, 0, 0.45) 100%);
            z-index: 1;
        }

        .login-wrapper {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 440px;
        }

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(28px) saturate(180%);
            -webkit-backdrop-filter: blur(28px) saturate(180%);
            border: 1px solid var(--glass-border);
            border-radius: 32px;
            padding: 42px 36px 36px 36px;
            box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.45), 
                        inset 0 1px 1px rgba(255, 255, 255, 0.4);
            color: #ffffff;
        }

        .login-header {
            text-align: center;
            margin-bottom: 24px;
        }

        .login-header h1 {
            font-size: 2.2rem;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 6px;
            letter-spacing: -0.5px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.25);
        }

        .login-header p {
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.85);
            font-weight: 400;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
            margin-bottom: 16px;
        }

        .login-brand-logo-wrapper {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 4px;
            transition: transform 0.3s ease;
        }

        .login-brand-logo-wrapper:hover {
            transform: scale(1.08);
        }

        .login-gt-logo {
            width: 76px;
            height: 76px;
            object-fit: contain;
            display: block;
            filter: drop-shadow(0 4px 12px rgba(0, 0, 0, 0.45));
        }

        .role-selector-pill {
            display: flex;
            background: rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 18px;
            padding: 4px;
            margin-bottom: 20px;
            gap: 4px;
        }

        .role-btn {
            flex: 1;
            padding: 10px 8px;
            border: none;
            background: transparent;
            color: rgba(255, 255, 255, 0.7);
            border-radius: 14px;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .role-btn:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.08);
        }

        .role-btn.active {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .role-info-badge {
            background: rgba(0, 0, 0, 0.28);
            border-left: 3px solid #a3e635;
            padding: 10px 14px;
            border-radius: 12px;
            font-size: 0.80rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 22px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.4;
        }

        .role-info-badge i {
            margin-top: 2px;
            color: #a3e635;
        }

        .form-group-custom {
            position: relative;
            margin-bottom: 18px;
        }

        .glass-input {
            width: 100%;
            height: 52px;
            background: var(--glass-input-bg);
            border: 1px solid var(--glass-input-border);
            border-radius: 18px;
            padding: 0 50px 0 20px;
            font-size: 0.95rem;
            color: #ffffff;
            font-weight: 500;
            outline: none;
            transition: all 0.25s ease;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .glass-input::placeholder {
            color: rgba(255, 255, 255, 0.65);
        }

        .glass-input:focus {
            background: rgba(255, 255, 255, 0.18);
            border-color: rgba(255, 255, 255, 0.55);
            box-shadow: 0 0 0 4px rgba(163, 230, 53, 0.25);
        }

        .input-icon-right {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.15rem;
            cursor: pointer;
            transition: color 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
        }

        .input-icon-right:hover {
            color: #ffffff;
        }

        .options-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 26px;
            font-size: 0.88rem;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            user-select: none;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
        }

        .checkbox-container input[type="checkbox"] {
            appearance: none;
            -webkit-appearance: none;
            width: 20px;
            height: 20px;
            border: 1.5px solid rgba(255, 255, 255, 0.4);
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.1);
            cursor: pointer;
            position: relative;
        }

        .checkbox-container input[type="checkbox"]:checked {
            background: #22c55e;
            border-color: #22c55e;
        }

        .checkbox-container input[type="checkbox"]:checked::after {
            content: '✓';
            position: absolute;
            color: #ffffff;
            font-size: 13px;
            font-weight: bold;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .btn-login-gradient {
            width: 100%;
            height: 54px;
            background: var(--btn-gradient);
            border: none;
            border-radius: 18px;
            color: #ffffff;
            font-size: 1.05rem;
            font-weight: 700;
            letter-spacing: 0.3px;
            cursor: pointer;
            box-shadow: 0 10px 25px -4px rgba(34, 197, 94, 0.45);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        }

        .btn-login-gradient:hover {
            background: var(--btn-gradient-hover);
            transform: translateY(-2px);
            box-shadow: 0 14px 30px -4px rgba(34, 197, 94, 0.55);
        }

        .login-footer {
            margin-top: 24px;
            text-align: center;
            font-size: 0.88rem;
            color: rgba(255, 255, 255, 0.8);
        }

        .login-footer a {
            color: #ffffff;
            font-weight: 700;
            text-decoration: none;
        }

        .creator-credit {
            margin-top: 28px;
            text-align: center;
            font-size: 0.78rem;
            color: rgba(255, 255, 255, 0.65);
        }

        .demo-helpers {
            display: flex;
            gap: 8px;
            margin-top: 14px;
        }

        .btn-demo-pill {
            flex: 1;
            padding: 6px 10px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px dashed rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.75rem;
            cursor: pointer;
            text-align: center;
        }

        .btn-demo-pill:hover {
            background: rgba(255, 255, 255, 0.18);
            border-color: #a3e635;
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <div class="glass-card">
            <div class="login-header">
                <h1>Login</h1>
                <p>Welcome back please login to your account</p>
                <div class="login-brand-logo-wrapper">
                    <img src="<?= asset('img/gt-logo.png') ?>" alt="Logo PT Gajah Tunggal Tbk" class="login-gt-logo">
                </div>
            </div>

            <!-- Role Selector: Admin (Buat Pengumuman) vs User (Hanya Lihat) -->
            <div class="role-selector-pill">
                <button type="button" class="role-btn active" id="btnRoleAdmin" onclick="selectRole('admin')">
                    <i class="fa-solid fa-shield-halved text-warning"></i>
                    <span>Admin (Buat Pengumuman)</span>
                </button>
                <button type="button" class="role-btn" id="btnRoleUser" onclick="selectRole('karyawan')">
                    <i class="fa-solid fa-user text-success"></i>
                    <span>User / Karyawan (Hanya Lihat)</span>
                </button>
            </div>

            <div class="role-info-badge" id="roleInfoBadge">
                <i class="fa-solid fa-circle-check"></i>
                <div id="roleInfoText">
                    <strong>Hak Akses Admin:</strong> Dapat membuat pengumuman baru, mengedit, menghapus, serta mengelola arsip draft pabrik.
                </div>
            </div>

            <form action="<?= url('auth/login_process') ?>" method="POST" id="loginForm">
                <input type="hidden" name="role_selected" id="roleSelected" value="admin">

                <div class="form-group-custom">
                    <input type="text" name="username" id="usernameInput" class="glass-input" placeholder="User Name" value="M26-0741" required autocomplete="username">
                    <span class="input-icon-right">
                        <i class="fa-regular fa-user"></i>
                    </span>
                </div>

                <div class="form-group-custom">
                    <input type="password" name="password" id="passwordInput" class="glass-input" placeholder="Password" value="hris21092005" required autocomplete="current-password">
                    <span class="input-icon-right" onclick="togglePasswordVisibility()" title="Lihat Password">
                        <i class="fa-regular fa-eye-slash" id="togglePasswordIcon"></i>
                    </span>
                </div>

                <div class="options-row">
                    <label class="checkbox-container">
                        <input type="checkbox" name="remember" id="rememberMe" checked>
                        <span>Remember me</span>
                    </label>
                    <a href="javascript:void(0)" onclick="forgotPasswordAlert()" style="color: rgba(255,255,255,0.75); text-decoration: none; font-size: 0.84rem;">
                        Lupa sandi?
                    </a>
                </div>

                <button type="submit" class="btn-login-gradient">
                    <span>Login</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

            <div class="demo-helpers">
                <div class="btn-demo-pill" onclick="selectRole('admin')">
                    <i class="fa-solid fa-key me-1 text-warning"></i> Isi Akun Admin
                </div>
                <div class="btn-demo-pill" onclick="selectRole('karyawan')">
                    <i class="fa-solid fa-user-check me-1 text-success"></i> Isi Akun User
                </div>
            </div>

            <div class="login-footer">
                Don't have an account? <a href="javascript:void(0)" onclick="signupAlert()">Signup</a>
            </div>

            <div class="creator-credit">
                <?= APP_NAME ?> &bull; <strong><?= COMPANY_NAME ?></strong>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="<?= asset('js/sweetalert2.all.min.js') ?>"></script>
    <script>
        function selectRole(role) {
            document.getElementById('roleSelected').value = role;
            const btnAdmin = document.getElementById('btnRoleAdmin');
            const btnUser = document.getElementById('btnRoleUser');
            const roleInfoText = document.getElementById('roleInfoText');
            const badge = document.getElementById('roleInfoBadge');

            if (role === 'admin') {
                btnAdmin.classList.add('active');
                btnUser.classList.remove('active');
                badge.style.borderLeftColor = '#a3e635';
                roleInfoText.innerHTML = '<strong>Hak Akses Admin:</strong> Dapat membuat pengumuman baru, mengedit, menghapus, serta mengelola arsip draft pabrik.';
                document.getElementById('usernameInput').value = 'M26-0741';
                document.getElementById('passwordInput').value = 'hris21092005';
            } else {
                btnUser.classList.add('active');
                btnAdmin.classList.remove('active');
                badge.style.borderLeftColor = '#22c55e';
                roleInfoText.innerHTML = '<strong>Hak Akses User / Karyawan:</strong> Hanya dapat membaca dan melihat pengumuman resmi yang sudah terbit (Read-Only).';
                document.getElementById('usernameInput').value = 'karyawan';
                document.getElementById('passwordInput').value = 'topan123';
            }
        }

        function togglePasswordVisibility() {
            const pwdInput = document.getElementById('passwordInput');
            const icon = document.getElementById('togglePasswordIcon');
            if (pwdInput.type === 'password') {
                pwdInput.type = 'text';
                icon.className = 'fa-regular fa-eye';
            } else {
                pwdInput.type = 'password';
                icon.className = 'fa-regular fa-eye-slash';
            }
        }

        function forgotPasswordAlert() {
            Swal.fire({
                title: 'Lupa Password?',
                html: 'Silakan hubungi <b>Departemen IT / HRD Plant A</b> ext. 204.',
                icon: 'info',
                background: '#14151b',
                color: '#ffffff',
                confirmButtonColor: '#16a34a'
            });
        }

        function signupAlert() {
            Swal.fire({
                title: 'Pendaftaran Akun Baru',
                html: 'Pendaftaran akun karyawan Plant A dilakukan terpusat melalui bagian personalia HRD.',
                icon: 'info',
                background: '#14151b',
                color: '#ffffff',
                confirmButtonColor: '#16a34a'
            });
        }
    </script>
</body>
</html>
