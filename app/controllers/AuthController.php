<?php
/**
 * Controller Autentikasi Pengguna
 * File: app/controllers/AuthController.php
 */

class AuthController extends Controller
{
    public function index()
    {
        if (isset($_SESSION['user'])) {
            header('Location: ' . url('dashboard'));
            exit;
        }

        $data = [
            'title' => 'Login - CMS Plant A PT Gajah Tunggal Tbk'
        ];

        $this->view('auth/login', $data);
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');

            $userModel = $this->model('UserModel');
            $user = $userModel->getUserByUsername($username);

            if (!$user) {
                $user = $userModel->getUserByNik($username);
            }

            if ($user) {
                // Verifikasi password (plain atau hash)
                if ($password === $user['password'] || password_verify($password, $user['password'])) {
                    $_SESSION['user'] = [
                        'id' => $user['id'],
                        'nik' => $user['nik'],
                        'nama' => $user['nama'],
                        'username' => $user['username'],
                        'role' => $user['role'],
                        'avatar' => $user['avatar']
                    ];
                    header('Location: ' . url('dashboard'));
                    exit;
                }
            }

            Flasher::setFlash('Username / NIK atau Password', 'salah!', 'danger');
            header('Location: ' . url('auth'));
            exit;
        }
    }

    public function logout()
    {
        unset($_SESSION['user']);
        session_destroy();
        header('Location: ' . url('auth'));
        exit;
    }
}

