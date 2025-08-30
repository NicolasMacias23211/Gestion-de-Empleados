<?php
require_once __DIR__ . '/../../../bootstrap.php';
require_once __DIR__ . '/../../Models/Employee.php';

$employee = new Employee();
$errors = [];
$employeeId = $_GET['id'] ?? 0;

// Get employee data
$employeeData = $employee->getById($employeeId);
if (!$employeeData) {
    header('Location: /crud/index.php');
    exit;
}

$formData = [
    'full_name' => $employeeData['full_name'],
    'position' => $employeeData['position'],
    'email' => $employeeData['email'],
    'hire_date' => $employeeData['hire_date']
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $formData['full_name'] = $_POST['full_name'] ?? '';
    $formData['position'] = $_POST['position'] ?? '';
    $formData['email'] = $_POST['email'] ?? '';
    $formData['hire_date'] = $_POST['hire_date'] ?? '';
    
    // Set employee data
    $employee->setFullName($formData['full_name']);
    $employee->setPosition($formData['position']);
    $employee->setEmail($formData['email']);
    $employee->setHireDate($formData['hire_date']);
    
    try {
        $employee->update($employeeId);
        header('Location: /crud/index.php?success=updated');
        exit;
    } catch (Exception $e) {
        $errors[] = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Empleado - <?php echo $_ENV['APP_NAME'] ?? ''; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="src/Styles/style.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-user-edit me-2"></i>Editar Empleado
                            </h5>
                            <a href="/crud/index.php" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i>Volver
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Error:</strong>
                                <ul class="mb-0 mt-2">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form method="POST" novalidate>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="full_name" class="form-label">
                                        Nombre Completo <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="full_name" name="full_name" 
                                           value="<?php echo htmlspecialchars($formData['full_name']); ?>" 
                                           required maxlength="100">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="position" class="form-label">
                                        Cargo <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="position" name="position" 
                                           value="<?php echo htmlspecialchars($formData['position']); ?>" 
                                           required maxlength="100">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">
                                        Correo Electrónico <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?php echo htmlspecialchars($formData['email']); ?>" 
                                           required maxlength="150">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="hire_date" class="form-label">
                                        Fecha de Ingreso <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" class="form-control" id="hire_date" name="hire_date" 
                                           value="<?php echo htmlspecialchars($formData['hire_date']); ?>" 
                                           required max="<?php echo date('Y-m-d'); ?>">
                                </div>
                            </div>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="/crud/index.php" class="btn btn-secondary me-md-2">
                                    <i class="fas fa-times me-1"></i>Cancelar
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i>Actualizar Empleado
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
