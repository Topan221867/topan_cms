<?php
/**
 * PDO Database Wrapper
 * File: app/core/Database.php
 */

class Database
{
    private $host = DB_HOST;
    private $user = DB_USER;
    private $pass = DB_PASS;
    private $dbname = DB_NAME;
    private $port = DB_PORT;

    private $dbh;
    private $stmt;
    private $error;
    private $connected = false;

    public function __construct()
    {
        $dsn = 'mysql:host=' . $this->host . ';port=' . $this->port . ';dbname=' . $this->dbname . ';charset=utf8mb4';
        $options = [
            PDO::ATTR_PERSISTENT => false,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT => 2
        ];

        try {
            $this->dbh = new PDO($dsn, $this->user, $this->pass, $options);
            $this->connected = true;
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            $this->connected = false;
        }
    }

    public function isConnected()
    {
        return $this->connected;
    }

    public function getError()
    {
        return $this->error;
    }

    public function query($query)
    {
        if (!$this->connected) return;
        $this->stmt = $this->dbh->prepare($query);
    }

    public function bind($param, $value, $type = null)
    {
        if (!$this->connected) return;
        if (is_null($type)) {
            switch (true) {
                case is_int($value):
                    $type = PDO::PARAM_INT;
                    break;
                case is_bool($value):
                    $type = PDO::PARAM_BOOL;
                    break;
                case is_null($value):
                    $type = PDO::PARAM_NULL;
                    break;
                default:
                    $type = PDO::PARAM_STR;
            }
        }
        $this->stmt->bindValue($param, $value, $type);
    }

    public function execute()
    {
        if (!$this->connected) return false;
        try {
            return $this->stmt->execute();
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            return false;
        }
    }

    public function resultSet()
    {
        $this->execute();
        return $this->stmt ? $this->stmt->fetchAll() : [];
    }

    public function single()
    {
        $this->execute();
        return $this->stmt ? $this->stmt->fetch() : null;
    }

    public function rowCount()
    {
        return $this->stmt ? $this->stmt->rowCount() : 0;
    }

    public function lastInsertId()
    {
        return $this->dbh ? $this->dbh->lastInsertId() : 0;
    }
}

