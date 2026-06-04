<?php
namespace App\Models;

class Order extends Database {
    private $table = 'orders';
    private $itemsTable = 'order_items';

    public function getAll() {
        $sql = "SELECT o.*, u.full_name, u.email, COUNT(oi.id) as items_count 
                FROM {$this->table} o 
                JOIN users u ON o.user_id = u.id 
                LEFT JOIN {$this->itemsTable} oi ON o.id = oi.order_id 
                GROUP BY o.id 
                ORDER BY o.created_at DESC";
        $this->prepare($sql);
        return $this->stmt->fetchAll();
    }

    public function getByUserId($user_id) {
        $sql = "SELECT o.*, COUNT(oi.id) as items_count 
                FROM {$this->table} o 
                LEFT JOIN {$this->itemsTable} oi ON o.id = oi.order_id 
                WHERE o.user_id = ? 
                GROUP BY o.id 
                ORDER BY o.created_at DESC";
        $this->prepare($sql);
        $this->stmt->execute([$user_id]);
        return $this->stmt->fetchAll();
    }

    public function getById($id) {
        $this->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $this->stmt->execute([$id]);
        return $this->stmt->fetch();
    }

    public function create($user_id, $total_price, $status = 'pendiente') {
        $this->prepare("INSERT INTO {$this->table} (user_id, total_price, status) VALUES (?, ?, ?)");
        $this->stmt->execute([$user_id, $total_price, $status]);
        return $this->lastInsertId();
    }

    public function updateStatus($id, $status) {
        $this->prepare("UPDATE {$this->table} SET status = ?, updated_at = NOW() WHERE id = ?");
        return $this->stmt->execute([$status, $id]);
    }

    public function addItem($order_id, $product_id, $quantity, $price) {
        $this->prepare("INSERT INTO {$this->itemsTable} (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        return $this->stmt->execute([$order_id, $product_id, $quantity, $price]);
    }

    public function getItems($order_id) {
        $sql = "SELECT oi.*, p.name, p.type FROM {$this->itemsTable} oi 
                JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = ?";
        $this->prepare($sql);
        $this->stmt->execute([$order_id]);
        return $this->stmt->fetchAll();
    }

    public function getStats() {
        $stats = [];
        
        $this->prepare("SELECT COUNT(*) as total FROM {$this->table}");
        $stats['total_orders'] = $this->stmt->fetch()['total'];
        
        $this->prepare("SELECT SUM(total_price) as total FROM {$this->table} WHERE status = 'completada'");
        $stats['total_revenue'] = $this->stmt->fetch()['total'] ?? 0;
        
        return $stats;
    }

    public function getSalesByVendor($vendor_id) {
        $sql = "SELECT o.*, u.full_name, u.email, COUNT(oi.id) as items_count 
                FROM {$this->table} o 
                JOIN users u ON o.user_id = u.id 
                JOIN {$this->itemsTable} oi ON o.id = oi.order_id 
                JOIN products p ON oi.product_id = p.id 
                WHERE p.created_by = ? 
                GROUP BY o.id 
                ORDER BY o.created_at DESC";
        $this->prepare($sql);
        $this->stmt->execute([$vendor_id]);
        return $this->stmt->fetchAll();
    }

    public function countAll() {
        $this->prepare("SELECT COUNT(*) as total FROM {$this->table}");
        $result = $this->stmt->fetch();
        return $result['total'];
    }
}
?>