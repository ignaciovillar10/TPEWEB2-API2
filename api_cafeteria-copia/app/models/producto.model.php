<?php
require_once 'app/config/config.php';
class Producto {
    private $db;
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    

    public function get($id) {
        $stmt = $this->db->prepare('SELECT * FROM productos WHERE id_producto = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}