<?php
namespace App\Models;

class Database {
    protected $connection;
    protected $stmt;

    public function __construct() {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $this->connection = new \PDO($dsn, DB_USER, DB_PASS, [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                \PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (\PDOException $e) {
            die('Error de conexión a la base de datos: ' . $e->getMessage());
        }
    }

    public function prepare($sql) {
        $this->stmt = $this->connection->prepare($sql);
        return $this;
    }

    public function execute($data = []) {
        return $this->stmt->execute($data);
    }

    public function fetch() {
        $this->execute();
        return $this->stmt->fetch();
    }

    public function fetchAll() {
        $this->execute();
        return $this->stmt->fetchAll();
    }

    public function count() {
        return $this->stmt->rowCount();
    }

    public function lastInsertId() {
        return $this->connection->lastInsertId();
    }

    public function getConnection() {
        return $this->connection;
    }

    public function beginTransaction() {
        return $this->connection->beginTransaction();
    }

    public function commit() {
        return $this->connection->commit();
    }

    public function rollback() {
        return $this->connection->rollBack();
    }
}
?>