<?php
/**
 * Model User Plant A PT Gajah Tunggal Tbk
 * File: app/models/UserModel.php
 */

class UserModel
{
    private $db;
    private $table = 'users';

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getAllUsers()
    {
        if (!$this->db->isConnected()) return [];
        $this->db->query("SELECT u.*, d.nama_departemen FROM {$this->table} u LEFT JOIN departemen d ON u.departemen_id = d.id ORDER BY u.id ASC");
        return $this->db->resultSet();
    }

    public function getUserById($id)
    {
        if (!$this->db->isConnected()) return null;
        $this->db->query("SELECT * FROM {$this->table} WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function getUserByUsername($username)
    {
        if (!$this->db->isConnected()) return null;
        $this->db->query("SELECT * FROM {$this->table} WHERE username = :username");
        $this->db->bind(':username', $username);
        return $this->db->single();
    }

    public function getUserByNik($nik)
    {
        if (!$this->db->isConnected()) return null;
        $this->db->query("SELECT * FROM {$this->table} WHERE nik = :nik");
        $this->db->bind(':nik', $nik);
        return $this->db->single();
    }

    public function updatePassword($id, $newPasswordHash)
    {
        if (!$this->db->isConnected()) return false;
        $this->db->query("UPDATE {$this->table} SET password = :password WHERE id = :id");
        $this->db->bind(':password', $newPasswordHash);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}

