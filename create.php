<?php
require_once __DIR__ . '/../config/database.php';

class Student {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(): array {
        $stmt = $this->db->query("
            SELECT s.*, c.naziv AS course_naziv
            FROM students s
            LEFT JOIN courses c ON s.course_id = c.id
            ORDER BY s.prezime, s.ime
        ");
        return $stmt->fetchAll();
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare("
            SELECT s.*, c.naziv AS course_naziv
            FROM students s
            LEFT JOIN courses c ON s.course_id = c.id
            WHERE s.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function search(string $term): array {
        $like = "%$term%";
        $stmt = $this->db->prepare("
            SELECT s.*, c.naziv AS course_naziv
            FROM students s
            LEFT JOIN courses c ON s.course_id = c.id
            WHERE s.ime LIKE ? OR s.prezime LIKE ? OR s.razred LIKE ? OR s.email LIKE ?
            ORDER BY s.prezime, s.ime
        ");
        $stmt->execute([$like, $like, $like, $like]);
        return $stmt->fetchAll();
    }

    public function create(array $data): bool {
        $stmt = $this->db->prepare("
            INSERT INTO students (ime, prezime, jmbg, datum_rodjenja, razred, email, telefon, course_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['ime'], $data['prezime'], $data['jmbg'] ?: null,
            $data['datum_rodjenja'] ?: null, $data['razred'],
            $data['email'], $data['telefon'],
            $data['course_id'] ?: null
        ]);
    }

    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare("
            UPDATE students SET ime=?, prezime=?, jmbg=?, datum_rodjenja=?,
            razred=?, email=?, telefon=?, course_id=?
            WHERE id=?
        ");
        return $stmt->execute([
            $data['ime'], $data['prezime'], $data['jmbg'] ?: null,
            $data['datum_rodjenja'] ?: null, $data['razred'],
            $data['email'], $data['telefon'],
            $data['course_id'] ?: null, $id
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM students WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function count(): int {
        return (int)$this->db->query("SELECT COUNT(*) FROM students")->fetchColumn();
    }
}
