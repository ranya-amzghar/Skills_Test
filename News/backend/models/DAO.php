<?php

require_once dirname(__DIR__) . '/config/config.php';

class DAO
{
    protected PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::getConnection();
    }

    // GET ALL RECORDS
    public function findAll(string $table): array
    {
        $sql = "SELECT * FROM $table ORDER BY id ASC";

        return $this->db
            ->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    // FIND ONE RECORD
    public function findById(string $table, int $id): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM $table WHERE id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // INSERT RECORD
    public function insert(string $sql, array $data): bool
    {
        $stmt = $this->db->prepare($sql);

        return $stmt->execute($data);
    }
}
?>