<?php
namespace App\Models;

class Product extends Database {
    private $table = 'products';

    public function getAll() {
        $this->prepare("SELECT * FROM {$this->table} WHERE active = 1 ORDER BY created_at DESC");
        return $this->stmt->fetchAll();
    }

    public function getById($id) {
        $this->prepare("SELECT * FROM {$this->table} WHERE id = ? AND active = 1");
        $this->stmt->execute([$id]);
        return $this->stmt->fetch();
    }

    public function getByType($type) {
        $this->prepare("SELECT * FROM {$this->table} WHERE type = ? AND active = 1 ORDER BY created_at DESC");
        $this->stmt->execute([$type]);
        return $this->stmt->fetchAll();
    }

    public function getByVendor($vendor_id) {
        $this->prepare("SELECT * FROM {$this->table} WHERE created_by = ? ORDER BY created_at DESC");
        $this->stmt->execute([$vendor_id]);
        return $this->stmt->fetchAll();
    }

    public function create($name, $description, $price, $type, $stock, $image_url, $created_by) {
        $this->prepare("INSERT INTO {$this->table} (name, description, price, type, stock, image_url, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
        return $this->stmt->execute([$name, $description, $price, $type, $stock, $image_url, $created_by]);
    }

    public function update($id, $name, $description, $price, $type, $stock, $image_url) {
        $this->prepare("UPDATE {$this->table} SET name = ?, description = ?, price = ?, type = ?, stock = ?, image_url = ?, updated_at = NOW() WHERE id = ?");
        return $this->stmt->execute([$name, $description, $price, $type, $stock, $image_url, $id]);
    }

    public function delete($id) {
        $this->prepare("UPDATE {$this->table} SET active = 0, updated_at = NOW() WHERE id = ?");
        return $this->stmt->execute([$id]);
    }

    public function getStock($id) {
        $this->prepare("SELECT stock FROM {$this->table} WHERE id = ?");
        $this->stmt->execute([$id]);
        $result = $this->stmt->fetch();
        return $result ? $result['stock'] : 0;
    }

    public function updateStock($id, $quantity) {
        $this->prepare("UPDATE {$this->table} SET stock = stock - ? WHERE id = ?");
        return $this->stmt->execute([$quantity, $id]);
    }

    public function countAll() {
        $this->prepare("SELECT COUNT(*) as total FROM {$this->table} WHERE active = 1");
        $result = $this->stmt->fetch();
        return $result['total'];
    }
}
?>