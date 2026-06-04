<?php
namespace App\Models;

class User extends Database {
    private $table = 'users';

    public function getByEmail($email) {
        $this->prepare("SELECT * FROM {$this->table} WHERE email = ?");
        $this->stmt->execute([$email]);
        return $this->stmt->fetch();
    }

    public function getById($id) {
        $this->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $this->stmt->execute([$id]);
        return $this->stmt->fetch();
    }

    public function getAll() {
        $this->prepare("SELECT id, email, full_name, role, created_at FROM {$this->table} ORDER BY created_at DESC");
        return $this->stmt->fetchAll();
    }

    public function create($email, $password, $full_name, $role = 'cliente') {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $this->prepare("INSERT INTO {$this->table} (email, password, full_name, role) VALUES (?, ?, ?, ?)");
        return $this->stmt->execute([$email, $hashedPassword, $full_name, $role]);
    }

    public function updateRole($id, $role) {
        $this->prepare("UPDATE {$this->table} SET role = ? WHERE id = ?");
        return $this->stmt->execute([$role, $id]);
    }

    public function verifyPassword($email, $password) {
        $user = $this->getByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function getByRole($role) {
        $this->prepare("SELECT * FROM {$this->table} WHERE role = ? ORDER BY created_at DESC");
        $this->stmt->execute([$role]);
        return $this->stmt->fetchAll();
    }

    public function countAll() {
        $this->prepare("SELECT COUNT(*) as total FROM {$this->table}");
        $result = $this->stmt->fetch();
        return $result['total'];
    }
}
?>