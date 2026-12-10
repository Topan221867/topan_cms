<?php
/**
 * Model Input Model Plant A
 * File: app/models/InputModel.php
 */

class InputModel
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }
}

