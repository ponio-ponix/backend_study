<?php

namespace Database\Dao;

use Database\MySQLWrapper;

class CarsDao
{
    private MySQLWrapper $db;

    public function __construct()
    {
        $this->db = new MySQLWrapper();
    }

    /** 全件取得 */
    public function findAll(): array
    {
        $result = $this->db->query("SELECT * FROM cars");
        return $result->fetch_all(\MYSQLI_ASSOC);
    }
}