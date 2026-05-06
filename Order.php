<?php
class Order {
    private $db;

    public function __construct() {
        global $pdo;
        require_once 'config.php';
        $this->db = $pdo;
    }

    public function create($cid, $prod, $qty, $uid) {
        $stmt = $this->db->prepare("INSERT INTO orders (customer_id, product, quantity, user_id) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$cid, $prod, $qty, $uid]);
    }

    public function getAllWithJoin() {
        return $this->db->query("
            SELECT o.id, c.name as customer, o.product, o.quantity, u.username 
            FROM orders o 
            JOIN customers c ON o.customer_id = c.id 
            JOIN users u ON o.user_id = u.id 
            ORDER BY o.id DESC
        ")->fetchAll();
    }
}
?>
