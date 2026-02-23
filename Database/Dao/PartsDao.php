<?php

namespace Database\Dao;

use Database\MySQLWrapper;

class PartsDao
{
    private MySQLWrapper $db;

    public function __construct()
    {
        $this->db = new MySQLWrapper();
    }

    // ランダムに1件
    public function findRandomPart(): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM computer_parts ORDER BY RAND() LIMIT 1");
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row ?: null;
    }

    // ID指定で1件
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM computer_parts WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row ?: null;
    }

    public function searchByKeyword(string $keyword): array
    {
        $sql = "
            SELECT *
            FROM computer_parts
            WHERE name LIKE ? OR description LIKE ?
        ";

        $stmt = $this->db->prepare($sql);
        $like = '%' . $keyword . '%';
        $stmt->bind_param('ss', $like, $like);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
