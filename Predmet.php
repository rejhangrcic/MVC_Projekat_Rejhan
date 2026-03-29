<?php
require_once __DIR__ . '/../config/database.php';

class Predmet {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM predmeti ORDER BY naziv ASC");
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM predmeti WHERE id = ?");
        $stmt->execute(array($id));
        return $stmt->fetch();
    }

    public function create($naziv) {
        $stmt = $this->conn->prepare("INSERT INTO predmeti (naziv) VALUES (?)");
        return $stmt->execute(array($naziv));
    }

    public function update($id, $naziv) {
        $stmt = $this->conn->prepare("UPDATE predmeti SET naziv = ? WHERE id = ?");
        return $stmt->execute(array($naziv, $id));
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM predmeti WHERE id = ?");
        return $stmt->execute(array($id));
    }
}
