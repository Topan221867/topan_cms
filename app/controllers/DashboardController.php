<?php
/**
 * Controller Dashboard Utama
 * File: app/controllers/DashboardController.php
 */

class DashboardController extends Controller
{
    public function index()
    {
        $informasiModel = $this->model('InformasiModel');
        $announcements = $informasiModel->getAll(['status' => 'Terbit']);
        $statistics = $informasiModel->getStatistics();
        $isDbConnected = $informasiModel->isDbConnected();

        $data = [
            'title' => 'Dashboard - CMS Plant A PT Gajah Tunggal Tbk',
            'announcements' => $announcements,
            'statistics' => $statistics,
            'isDbConnected' => $isDbConnected,
            'user' => $_SESSION['user'] ?? null
        ];

        $this->view('dashboard/index', $data);
    }
}

