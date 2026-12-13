<?php

class Koneksi
{

    public object $db;

    public function __construct()
    {
        $this->db = new PDO("mysql:host=localhost;dbname=db_akademik", "root", "BelajarDB2026!");
    }

    public function getKoneksi()
    {
        return $this->db;
    }
}
