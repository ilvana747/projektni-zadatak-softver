<?php
require_once __DIR__ . '/../models/Student.php';
require_once __DIR__ . '/../models/Course.php';

class StudentController {
    private Student $studentModel;
    private Course $courseModel;

    public function __construct() {
        $this->studentModel = new Student();
        $this->courseModel  = new Course();
    }

    public function index(): void {
        $search   = $_GET['search'] ?? '';
        $students = $search
            ? $this->studentModel->search($search)
            : $this->studentModel->getAll();
        $courses  = $this->courseModel->getAllSimple();
        require_once __DIR__ . '/../views/students/index.php';
    }

    public function create(): void {
        $courses = $this->courseModel->getAllSimple();
        $errors  = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data   = $this->sanitize($_POST);
            $errors = $this->validate($data);
            if (empty($errors)) {
                $this->studentModel->create($data);
                header('Location: index.php?page=students&success=added');
                exit;
            }
        }
        require_once __DIR__ . '/../views/students/create.php';
    }

    public function edit(): void {
        $id      = (int)($_GET['id'] ?? 0);
        $student = $this->studentModel->getById($id);
        if (!$student) { header('Location: index.php?page=students'); exit; }
        $courses = $this->courseModel->getAllSimple();
        $errors  = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data   = $this->sanitize($_POST);
            $errors = $this->validate($data);
            if (empty($errors)) {
                $this->studentModel->update($id, $data);
                header('Location: index.php?page=students&success=updated');
                exit;
            }
        }
        require_once __DIR__ . '/../views/students/edit.php';
    }

    public function delete(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id) $this->studentModel->delete($id);
        header('Location: index.php?page=students&success=deleted');
        exit;
    }

    public function show(): void {
        $id      = (int)($_GET['id'] ?? 0);
        $student = $this->studentModel->getById($id);
        if (!$student) { header('Location: index.php?page=students'); exit; }
        require_once __DIR__ . '/../views/students/show.php';
    }

    private function sanitize(array $data): array {
        return array_map(fn($v) => htmlspecialchars(trim($v)), $data);
    }

    private function validate(array $data): array {
        $errors = [];
        if (empty($data['ime']))     $errors[] = 'Ime je obavezno.';
        if (empty($data['prezime'])) $errors[] = 'Prezime je obavezno.';
        if (empty($data['razred']))  $errors[] = 'Razred je obavezan.';
        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL))
            $errors[] = 'Email adresa nije ispravna.';
        if (!empty($data['jmbg']) && strlen($data['jmbg']) !== 13)
            $errors[] = 'JMBG mora imati tačno 13 cifara.';
        return $errors;
    }
}
