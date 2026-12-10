<?php
/**
 * Controller Manajemen Pengguna
 * File: app/controllers/UserController.php
 */

class UserController extends Controller
{
    public function index()
    {
        $userModel = $this->model('UserModel');
        $users = $userModel->getAllUsers();

        $data = [
            'title' => 'Manajemen Pengguna - Plant A',
            'users' => $users,
            'user' => $_SESSION['user'] ?? null
        ];

        $this->view('users/index', $data);
    }
}

