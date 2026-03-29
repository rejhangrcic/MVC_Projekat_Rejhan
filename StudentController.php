<?php
require_once __DIR__ . '/../models/Student.php';
require_once __DIR__ . '/../models/Predmet.php';

class StudentController {
    private $studentModel;
    private $predmetModel;

    public function __construct() {
        $this->studentModel = new Student();
        $this->predmetModel = new Predmet();
    }

    public function index() {
        $students = $this->studentModel->getAll();
        include __DIR__ . '/../views/students/index.php';
    }

    public function create() {
        $errors = array();
        $predmeti = $this->predmetModel->getAll();
        $student = array('name' => '', 'email' => '', 'predmet_id' => '');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = isset($_POST['name']) ? trim($_POST['name']) : '';
            $email = isset($_POST['email']) ? trim($_POST['email']) : '';
            $predmet_id = isset($_POST['predmet_id']) ? (int)$_POST['predmet_id'] : 0;

            $student = array(
                'name' => $name,
                'email' => $email,
                'predmet_id' => $predmet_id
            );

            if ($name === '') {
                $errors[] = 'Ime i prezime je obavezno.';
            }
            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Email nije ispravan.';
            }
            if ($predmet_id <= 0) {
                $errors[] = 'Odaberi predmet.';
            }

            if (empty($errors)) {
                $this->studentModel->create($name, $email, $predmet_id);
                header("Location: index.php?controller=student&action=index");
                exit;
            }
        }

        $formTitle = 'Dodaj učenika';
        $formAction = 'index.php?controller=student&action=create';
        $submitText = 'Sačuvaj';
        include __DIR__ . '/../views/students/form.php';
    }

    public function edit() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $student = $this->studentModel->getById($id);

        if (!$student) {
            header("Location: index.php?controller=student&action=index");
            exit;
        }

        $errors = array();
        $predmeti = $this->predmetModel->getAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = isset($_POST['name']) ? trim($_POST['name']) : '';
            $email = isset($_POST['email']) ? trim($_POST['email']) : '';
            $predmet_id = isset($_POST['predmet_id']) ? (int)$_POST['predmet_id'] : 0;

            $student = array(
                'id' => $id,
                'name' => $name,
                'email' => $email,
                'predmet_id' => $predmet_id
            );

            if ($name === '') {
                $errors[] = 'Ime i prezime je obavezno.';
            }
            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Email nije ispravan.';
            }
            if ($predmet_id <= 0) {
                $errors[] = 'Odaberi predmet.';
            }

            if (empty($errors)) {
                $this->studentModel->update($id, $name, $email, $predmet_id);
                header("Location: index.php?controller=student&action=index");
                exit;
            }
        }

        $formTitle = 'Uredi učenika';
        $formAction = 'index.php?controller=student&action=edit&id=' . $id;
        $submitText = 'Sačuvaj izmjene';
        include __DIR__ . '/../views/students/form.php';
    }

    public function delete() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            $this->studentModel->delete($id);
        }
        header("Location: index.php?controller=student&action=index");
        exit;
    }
}
