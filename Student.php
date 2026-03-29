<?php
require_once __DIR__ . '/../config/database.php';

class Student {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getAll() {
        $sql = "SELECT students.*, predmeti.naziv AS predmet_naziv
                FROM students
                INNER JOIN predmeti ON students.predmet_id = predmeti.id
                ORDER BY students.id DESC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->execute(array($id));
        return $stmt->fetch();
    }

    public function create($name, $email, $predmet_id) {
        $stmt = $this->conn->prepare("INSERT INTO students (name, email, predmet_id) VALUES (?, ?, ?)");
        return $stmt->execute(array($name, $email, $predmet_id));
    }

    public function update($id, $name, $email, $predmet_id) {
        $stmt = $this->conn->prepare("UPDATE students SET name = ?, email = ?, predmet_id = ? WHERE id = ?");
        return $stmt->execute(array($name, $email, $predmet_id, $id));
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM students WHERE id = ?");
        return $stmt->execute(array($id));
    }
}
