<?php
require_once __DIR__ . '/../config/database.php';

class Course {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(): array {
        $stmt = $this->db->query("
            SELECT c.*, COUNT(s.id) AS broj_ucenika
            FROM courses c
            LEFT JOIN students s ON s.course_id = c.id
            GROUP BY c.id
            ORDER BY c.naziv
        ");
        return $stmt->fetchAll();
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getAllSimple(): array {
        return $this->db->query("SELECT id, naziv FROM courses ORDER BY naziv")->fetchAll();
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare("INSERT INTO courses (naziv, opis) VALUES (?, ?)");
        return $stmt->execute([$data['naziv'], $data['opis']]);
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare("UPDATE courses SET naziv=?, opis=? WHERE id=?");
        return $stmt->execute([$data['naziv'], $data['opis'], $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM courses WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function count(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM courses")->fetchColumn();
    }
}
