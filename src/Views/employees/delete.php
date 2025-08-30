<?php
require_once __DIR__ . '/../../../bootstrap.php';
require_once __DIR__ . '/../../Models/Employee.php';


$employee = new Employee();
$employeeId = $_GET['id'] ?? 0;

// Verify employee exists
$employeeData = $employee->getById($employeeId);
if (!$employeeData) {
    header('Location: /crud/index.php');
    exit;
}

try {
    $employee->delete($employeeId);
    header('Location: /crud/index.php?success=deleted');
    exit;
} catch (Exception $e) {
    header('Location: /crud/index.php?error=' . urlencode($e->getMessage()));
    exit;
}
?>
