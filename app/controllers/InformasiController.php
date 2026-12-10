<?php
/**
 * Controller Manajemen Informasi & SOP
 * File: app/controllers/InformasiController.php
 */

class InformasiController extends Controller
{
    public function index()
    {
        $informasiModel = $this->model('InformasiModel');
        $filters = [
            'status' => $_GET['status'] ?? '',
            'kategori' => $_GET['kategori'] ?? '',
            'prioritas' => $_GET['prioritas'] ?? '',
            'jangkauan' => $_GET['jangkauan'] ?? '',
            'q' => $_GET['q'] ?? ''
        ];

        $announcements = $informasiModel->getAll($filters);
        $statistics = $informasiModel->getStatistics();
        $isDbConnected = $informasiModel->isDbConnected();

        $data = [
            'title' => 'Informasi & SOP - CMS Plant A PT Gajah Tunggal Tbk',
            'announcements' => $announcements,
            'statistics' => $statistics,
            'isDbConnected' => $isDbConnected,
            'filters' => $filters,
            'user' => $_SESSION['user'] ?? null
        ];

        $this->view('informasi/index', $data);
    }

    public function detail($id = 0)
    {
        $informasiModel = $this->model('InformasiModel');
        $item = $informasiModel->getById($id);

        if (!$item) {
            header('Location: ' . url('informasi'));
            exit;
        }

        $informasiModel->incrementViews($id);

        $data = [
            'title' => htmlspecialchars($item['judul']) . ' - Plant A',
            'item' => $item,
            'user' => $_SESSION['user'] ?? null
        ];

        $this->view('informasi/detail', $data);
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $informasiModel = $this->model('InformasiModel');
            if ($informasiModel->tambah($_POST)) {
                Flasher::setFlash('Pengumuman', 'berhasil ditambahkan!', 'success');
            } else {
                Flasher::setFlash('Pengumuman', 'gagal ditambahkan!', 'danger');
            }
            header('Location: ' . url('informasi'));
            exit;
        }

        $data = [
            'title' => 'Buat Pengumuman Baru - Plant A',
            'user' => $_SESSION['user'] ?? null
        ];

        $this->view('informasi/create', $data);
    }

    public function edit($id = 0)
    {
        $informasiModel = $this->model('InformasiModel');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_POST['id'] = $id;
            if ($informasiModel->update($_POST)) {
                Flasher::setFlash('Pengumuman', 'berhasil diperbarui!', 'success');
            } else {
                Flasher::setFlash('Pengumuman', 'gagal diperbarui!', 'danger');
            }
            header('Location: ' . url('informasi'));
            exit;
        }

        $item = $informasiModel->getById($id);
        if (!$item) {
            header('Location: ' . url('informasi'));
            exit;
        }

        $data = [
            'title' => 'Edit Pengumuman - Plant A',
            'item' => $item,
            'user' => $_SESSION['user'] ?? null
        ];

        $this->view('informasi/edit', $data);
    }

    public function delete($id = 0)
    {
        $informasiModel = $this->model('InformasiModel');
        if ($informasiModel->delete($id)) {
            Flasher::setFlash('Pengumuman', 'berhasil dihapus!', 'success');
        } else {
            Flasher::setFlash('Pengumuman', 'gagal dihapus!', 'danger');
        }
        header('Location: ' . url('informasi'));
        exit;
    }
}

