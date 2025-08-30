<?php
require_once __DIR__ . '/../Database/Database.php';

class EmployeeRepository {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create($full_name, $position, $email, $hire_date) {
        $query = "INSERT INTO employees (full_name, position, email, hire_date) VALUES (?, ?, ?, ?)";
        $params = [$full_name, $position, $email, $hire_date];
        $this->db->executeQuery($query, $params);
        return $this->db->getLastInsertId();
    }

    public function getAll() {
        $query = "SELECT * FROM employees ORDER BY hire_date DESC";
        $stmt = $this->db->executeQuery($query);
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $query = "SELECT * FROM employees WHERE id = ?";
        $stmt = $this->db->executeQuery($query, [$id]);
        return $stmt->fetch();
    }

    public function update($id, $full_name, $position, $email, $hire_date) {
        $query = "UPDATE employees SET full_name = ?, position = ?, email = ?, hire_date = ? WHERE id = ?";
        $params = [$full_name, $position, $email, $hire_date, $id];
        $stmt = $this->db->executeQuery($query, $params);
        return $stmt->rowCount() > 0;
    }

    public function delete($id) {
        $query = "DELETE FROM employees WHERE id = ?";
        $stmt = $this->db->executeQuery($query, [$id]);
        return $stmt->rowCount() > 0;
    }

    public function emailExists($email, $excludeId = null) {
        if ($excludeId) {
            $query = "SELECT COUNT(*) FROM employees WHERE email = ? AND id != ?";
            $params = [$email, $excludeId];
        } else {
            $query = "SELECT COUNT(*) FROM employees WHERE email = ?";
            $params = [$email];
        }
        $stmt = $this->db->executeQuery($query, $params);
        return $stmt->fetchColumn() > 0;
    }

    public function getCount() {
        $query = "SELECT COUNT(*) FROM employees";
        $stmt = $this->db->executeQuery($query);
        return $stmt->fetchColumn();
    }

    public function search($search) {
        $query = "SELECT * FROM employees WHERE full_name LIKE ? OR email LIKE ? ORDER BY hire_date DESC";
        $searchTerm = "%{$search}%";
        $stmt = $this->db->executeQuery($query, [$searchTerm, $searchTerm]);
        return $stmt->fetchAll();
    }
}
?>