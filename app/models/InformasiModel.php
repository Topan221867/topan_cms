<?php
/**
 * Model Pengumuman / Informasi Plant A PT Gajah Tunggal Tbk
 * File: app/models/InformasiModel.php
 */

class InformasiModel
{
    private $db;
    private $table = 'pengumuman';

    public function __construct()
    {
        $this->db = new Database();
    }

    public function isDbConnected()
    {
        return $this->db->isConnected();
    }

    public function getDbError()
    {
        return $this->db->getError();
    }

    /**
     * Ambil semua pengumuman dengan filter fleksibel
     */
    public function getAll($filters = [])
    {
        if (!$this->db->isConnected()) {
            return [];
        }

        $sql = "SELECT p.*, COALESCE(p.penulis_nama, 'Admin Plant A') as author 
                FROM {$this->table} p 
                WHERE 1=1";
        
        $params = [];

        // Filter berdasarkan status
        if (!empty($filters['status'])) {
            $sql .= " AND p.status = :status";
            $params[':status'] = $filters['status'];
        }

        // Filter berdasarkan jangkauan
        if (!empty($filters['jangkauan']) && $filters['jangkauan'] !== 'Semua') {
            $sql .= " AND (p.jangkauan = :jangkauan OR p.jangkauan = 'Seluruh Karyawan Plant A')";
            $params[':jangkauan'] = $filters['jangkauan'];
        }

        // Filter berdasarkan kategori
        if (!empty($filters['kategori']) && $filters['kategori'] !== 'Semua') {
            $sql .= " AND p.kategori = :kategori";
            $params[':kategori'] = $filters['kategori'];
        }

        // Filter prioritas
        if (!empty($filters['prioritas']) && $filters['prioritas'] !== 'Semua') {
            $sql .= " AND p.prioritas = :prioritas";
            $params[':prioritas'] = $filters['prioritas'];
        }

        // Search query
        if (!empty($filters['q'])) {
            $sql .= " AND (p.judul LIKE :q OR p.ringkasan LIKE :q OR p.isi LIKE :q)";
            $params[':q'] = '%' . $filters['q'] . '%';
        }

        $sql .= " ORDER BY p.id DESC";

        $this->db->query($sql);
        foreach ($params as $k => $v) {
            $this->db->bind($k, $v);
        }

        return $this->db->resultSet();
    }

    public function getById($id)
    {
        if (!$this->db->isConnected()) return null;
        $this->db->query("SELECT * FROM {$this->table} WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getBySlug($slug)
    {
        if (!$this->db->isConnected()) return null;
        $this->db->query("SELECT * FROM {$this->table} WHERE slug = :slug");
        $this->db->bind(':slug', $slug);
        return $this->db->single();
    }

    public function tambah($data)
    {
        if (!$this->db->isConnected()) return false;
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $data['judul'])));
        $sql = "INSERT INTO {$this->table} 
                (judul, slug, kategori, prioritas, jangkauan, isi, ringkasan, gambar, lampiran, nama_lampiran, status, tanggal_publikasi, penulis_id, penulis_nama, views_count)
                VALUES 
                (:judul, :slug, :kategori, :prioritas, :jangkauan, :isi, :ringkasan, :gambar, :lampiran, :nama_lampiran, :status, :tanggal_publikasi, :penulis_id, :penulis_nama, 0)";
        
        $this->db->query($sql);
        $this->db->bind(':judul', $data['judul']);
        $this->db->bind(':slug', $slug);
        $this->db->bind(':kategori', $data['kategori'] ?? 'Umum');
        $this->db->bind(':prioritas', $data['prioritas'] ?? 'Normal');
        $this->db->bind(':jangkauan', $data['jangkauan'] ?? 'Seluruh Karyawan Plant A');
        $this->db->bind(':isi', $data['isi'] ?? '');
        $this->db->bind(':ringkasan', $data['ringkasan'] ?? '');
        $this->db->bind(':gambar', $data['gambar'] ?? null);
        $this->db->bind(':lampiran', $data['lampiran'] ?? null);
        $this->db->bind(':nama_lampiran', $data['nama_lampiran'] ?? null);
        $this->db->bind(':status', $data['status'] ?? 'Terbit');
        $this->db->bind(':tanggal_publikasi', $data['tanggal_publikasi'] ?? date('Y-m-d'));
        $this->db->bind(':penulis_id', $data['penulis_id'] ?? 1);
        $this->db->bind(':penulis_nama', $data['penulis_nama'] ?? 'Admin Plant A');

        return $this->db->execute();
    }

    public function update($data)
    {
        if (!$this->db->isConnected()) return false;
        $sql = "UPDATE {$this->table} SET
                judul = :judul,
                kategori = :kategori,
                prioritas = :prioritas,
                jangkauan = :jangkauan,
                isi = :isi,
                ringkasan = :ringkasan,
                status = :status,
                tanggal_publikasi = :tanggal_publikasi
                WHERE id = :id";
        
        $this->db->query($sql);
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':judul', $data['judul']);
        $this->db->bind(':kategori', $data['kategori']);
        $this->db->bind(':prioritas', $data['prioritas']);
        $this->db->bind(':jangkauan', $data['jangkauan']);
        $this->db->bind(':isi', $data['isi']);
        $this->db->bind(':ringkasan', $data['ringkasan']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':tanggal_publikasi', $data['tanggal_publikasi']);

        return $this->db->execute();
    }

    public function delete($id)
    {
        if (!$this->db->isConnected()) return false;
        $this->db->query("DELETE FROM {$this->table} WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function incrementViews($id)
    {
        if (!$this->db->isConnected()) return false;
        $this->db->query("UPDATE {$this->table} SET views_count = views_count + 1 WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function getStatistics()
    {
        if (!$this->db->isConnected()) {
            return ['total' => 5, 'terbit' => 4, 'mendesak' => 1];
        }

        $all = $this->getAll();
        $total = count($all);
        $terbit = 0;
        $mendesak = 0;

        foreach ($all as $item) {
            if (($item['status'] ?? '') === 'Terbit') $terbit++;
            if (($item['prioritas'] ?? '') === 'Mendesak') $mendesak++;
        }

        return [
            'total' => $total,
            'terbit' => $terbit,
            'mendesak' => $mendesak
        ];
    }
}

