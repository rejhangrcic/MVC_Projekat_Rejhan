<?php
require_once __DIR__ . '/../models/Predmet.php';

class PredmetController {
    private $predmetModel;

    public function __construct() {
        $this->predmetModel = new Predmet();
    }

    public function index() {
        $predmeti = $this->predmetModel->getAll();
        include __DIR__ . '/../views/predmeti/index.php';
    }

    public function create() {
        $errors = array();
        $predmet = array('naziv' => '');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $naziv = isset($_POST['naziv']) ? trim($_POST['naziv']) : '';
            $predmet = array('naziv' => $naziv);

            if ($naziv === '') {
                $errors[] = 'Naziv predmeta je obavezan.';
            }

            if (empty($errors)) {
                $this->predmetModel->create($naziv);
                header("Location: index.php?controller=predmet&action=index");
                exit;
            }
        }

        $formTitle = 'Dodaj predmet';
        $formAction = 'index.php?controller=predmet&action=create';
        $submitText = 'Sačuvaj';
        include __DIR__ . '/../views/predmeti/form.php';
    }

    public function edit() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $predmet = $this->predmetModel->getById($id);

        if (!$predmet) {
            header("Location: index.php?controller=predmet&action=index");
            exit;
        }

        $errors = array();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $naziv = isset($_POST['naziv']) ? trim($_POST['naziv']) : '';
            $predmet = array('id' => $id, 'naziv' => $naziv);

            if ($naziv === '') {
                $errors[] = 'Naziv predmeta je obavezan.';
            }

            if (empty($errors)) {
                $this->predmetModel->update($id, $naziv);
                header("Location: index.php?controller=predmet&action=index");
                exit;
            }
        }

        $formTitle = 'Uredi predmet';
        $formAction = 'index.php?controller=predmet&action=edit&id=' . $id;
        $submitText = 'Sačuvaj izmjene';
        include __DIR__ . '/../views/predmeti/form.php';
    }

    public function delete() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            $this->predmetModel->delete($id);
        }
        header("Location: index.php?controller=predmet&action=index");
        exit;
    }
}
