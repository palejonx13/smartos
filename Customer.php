<?php
class Customer {
    private $db;

    public function __construct() {
        global $pdo;
        require_once 'config.php';
        $this->db = $pdo;
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM customers ORDER BY name ASC")->fetchAll();
    }

    public function create($name, $email) {
        $stmt = $this->db->prepare("INSERT INTO customers (name, email) VALUES (?, ?)");
        return $stmt->execute([$name, $email]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM customers WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>
