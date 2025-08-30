<?php
require_once __DIR__ . '/../Repositories/EmployeeRepository.php';

/**
 * Employee Model Class
 */
class Employee {
    private $repository;
    private $id;
    private $full_name;
    private $position;
    private $email;
    private $hire_date;
    private $created_at;
    private $updated_at;
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->repository = new EmployeeRepository();
    }
    
    // Getters
    public function getId() { return $this->id; }
    public function getFullName() { return $this->full_name; }
    public function getPosition() { return $this->position; }
    public function getEmail() { return $this->email; }
    public function getHireDate() { return $this->hire_date; }
    public function getCreatedAt() { return $this->created_at; }
    public function getUpdatedAt() { return $this->updated_at; }
    
    // Setters with validation
    public function setFullName($full_name) {
        $this->full_name = trim($full_name);
    }
    
    public function setPosition($position) {
        $this->position = trim($position);
    }
    
    public function setEmail($email) {
        $this->email = trim(strtolower($email));
    }
    
    public function setHireDate($hire_date) {
        $this->hire_date = $hire_date;
    }
    
    /**
     * Validate employee data
     * @return array Array of validation errors
     */
    public function validate() {
        $errors = [];
        
        // Validate full name
        if (empty($this->full_name)) {
            $errors[] = "El nombre completo es obligatorio";
        } elseif (strlen($this->full_name) < 2) {
            $errors[] = "El nombre completo debe tener al menos 2 caracteres";
        } elseif (strlen($this->full_name) > 100) {
            $errors[] = "El nombre completo no puede exceder 100 caracteres";
        }
        
        // Validate position
        if (empty($this->position)) {
            $errors[] = "El cargo es obligatorio";
        } elseif (strlen($this->position) > 100) {
            $errors[] = "El cargo no puede exceder 100 caracteres";
        }
        
        // Validate email
        if (empty($this->email)) {
            $errors[] = "El correo electrónico es obligatorio";
        } elseif (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "El formato del correo electrónico no es válido";
        } elseif (strlen($this->email) > 150) {
            $errors[] = "El correo electrónico no puede exceder 150 caracteres";
        }
        
        // Validate hire date
        if (empty($this->hire_date)) {
            $errors[] = "La fecha de ingreso es obligatoria";
        } elseif (!$this->isValidDate($this->hire_date)) {
            $errors[] = "La fecha de ingreso no es válida";
        } elseif (strtotime($this->hire_date) > time()) {
            $errors[] = "La fecha de ingreso no puede ser futura";
        }
        
        return $errors;
    }
    
    /**
     * Check if date is valid
     * @param string $date
     * @return bool
     */
    private function isValidDate($date) {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }
    
    /**
     * Create new employee
     * @return bool|int Returns employee ID on success, false on failure
     */
    public function create() {
        $errors = $this->validate();
        if (!empty($errors)) {
            throw new Exception(implode(', ', $errors));
        }
        if ($this->repository->emailExists($this->email)) {
            throw new Exception("Ya existe un empleado con este correo electrónico");
        }
        $this->id = $this->repository->create($this->full_name, $this->position, $this->email, $this->hire_date);
        return $this->id;
    }
    
    /**
     * Get all employees ordered by hire date (descending)
     * @return array
     */
    public function getAll() {
        return $this->repository->getAll();
    }
    
    /**
     * Get employee by ID
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        $employee = $this->repository->getById($id);
        if ($employee) {
            $this->loadFromArray($employee);
        }
        return $employee;
    }
    
    /**
     * Update employee
     * @param int $id
     * @return bool
     */
    public function update($id) {
        $errors = $this->validate();
        if (!empty($errors)) {
            throw new Exception(implode(', ', $errors));
        }
        if ($this->repository->emailExists($this->email, $id)) {
            throw new Exception("Ya existe otro empleado con este correo electrónico");
        }
        return $this->repository->update($id, $this->full_name, $this->position, $this->email, $this->hire_date);
    }
    
    /**
     * Delete employee
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        return $this->repository->delete($id);
    }
    
    /**
     * Load employee data from array
     * @param array $data
     */
    private function loadFromArray($data) {
        $this->id = $data['id'];
        $this->full_name = $data['full_name'];
        $this->position = $data['position'];
        $this->email = $data['email'];
        $this->hire_date = $data['hire_date'];
        $this->created_at = $data['created_at'];
        $this->updated_at = $data['updated_at'];
    }
    
    /**
     * Get employee count
     * @return int
     */
    public function getCount() {
        return $this->repository->getCount();
    }
    
    /**
     * Search employees by name or email
     * @param string $search
     * @return array
     */
    public function search($search) {
        return $this->repository->search($search);
    }
}
?>
