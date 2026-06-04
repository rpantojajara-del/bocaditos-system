<?php
namespace App\Models;

class Cart extends Database {
    private $table = 'cart_items';

    public function getByUserId($user_id) {
        $sql = "SELECT ci.*, p.name, p.price, p.image_url, p.type FROM {$this->table} ci 
                JOIN products p ON ci.product_id = p.id 
                WHERE ci.user_id = ? ORDER BY ci.created_at DESC";
        $this->prepare($sql);
        $this->stmt->execute([$user_id]);
        return $this->stmt->fetchAll();
    }

    public function getItem($user_id, $product_id) {
        $this->prepare("SELECT * FROM {$this->table} WHERE user_id = ? AND product_id = ?");
        $this->stmt->execute([$user_id, $product_id]);
        return $this->stmt->fetch();
    }

    public function add($user_id, $product_id, $quantity = 1) {
        $item = $this->getItem($user_id, $product_id);
        
        if ($item) {
            return $this->update($user_id, $product_id, $item['quantity'] + $quantity);
        } else {
            $this->prepare("INSERT INTO {$this->table} (user_id, product_id, quantity) VALUES (?, ?, ?)");
            return $this->stmt->execute([$user_id, $product_id, $quantity]);
        }
    }

    public function update($user_id, $product_id, $quantity) {
        if ($quantity <= 0) {
            return $this->remove($user_id, $product_id);
        }
        
        $this->prepare("UPDATE {$this->table} SET quantity = ? WHERE user_id = ? AND product_id = ?");
        return $this->stmt->execute([$quantity, $user_id, $product_id]);
    }

    public function remove($user_id, $product_id) {
        $this->prepare("DELETE FROM {$this->table} WHERE user_id = ? AND product_id = ?");
        return $this->stmt->execute([$user_id, $product_id]);
    }

    public function clear($user_id) {
        $this->prepare("DELETE FROM {$this->table} WHERE user_id = ?");
        return $this->stmt->execute([$user_id]);
    }

    public function getTotal($user_id) {
        $sql = "SELECT SUM(ci.quantity * p.price) as total FROM {$this->table} ci 
                JOIN products p ON ci.product_id = p.id 
                WHERE ci.user_id = ?";
        $this->prepare($sql);
        $this->stmt->execute([$user_id]);
        $result = $this->stmt->fetch();
        return $result['total'] ?? 0;
    }

    public function count($user_id) {
        $this->prepare("SELECT SUM(quantity) as count FROM {$this->table} WHERE user_id = ?");
        $this->stmt->execute([$user_id]);
        $result = $this->stmt->fetch();
        return $result['count'] ?? 0;
    }
}
?>