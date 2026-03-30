<?php
require_once __DIR__ . '/../models/Course.php';

class CourseController {
    private Course $courseModel;

    public function __construct() {
        $this->courseModel = new Course();
    }

    public function index(): void {
        $courses = $this->courseModel->getAll();
        require_once __DIR__ . '/../views/courses/index.php';
    }

    public function create(): void {
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data   = $this->sanitize($_POST);
            $errors = $this->validate($data);
            if (empty($errors)) {
                $this->courseModel->create($data);
                header('Location: index.php?page=courses&success=added');
                exit;
            }
        }
        require_once __DIR__ . '/../views/courses/create.php';
    }

    public function edit(): void {
        $id     = (int)($_GET['id'] ?? 0);
        $course = $this->courseModel->getById($id);
        if (!$course) { header('Location: index.php?page=courses'); exit; }
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data   = $this->sanitize($_POST);
            $errors = $this->validate($data);
            if (empty($errors)) {
                $this->courseModel->update($id, $data);
                header('Location: index.php?page=courses&success=updated');
                exit;
            }
        }
        require_once __DIR__ . '/../views/courses/edit.php';
    }

    public function delete(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id) $this->courseModel->delete($id);
        header('Location: index.php?page=courses&success=deleted');
        exit;
    }

    private function sanitize(array $data): array {
        return array_map(fn($v) => htmlspecialchars(trim($v)), $data);
    }

    private function validate(array $data): array {
        $errors = [];
        if (empty($data['naziv'])) $errors[] = 'Naziv predmeta je obavezan.';
        return $errors;
    }
}
