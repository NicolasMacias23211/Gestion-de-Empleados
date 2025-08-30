<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/src/Models/Employee.php';
$employee = new Employee();
$employees = [];
$error = '';
$success = '';

// Handle search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

try {
    if (!empty($search)) {
        $employees = $employee->search($search);
    } else {
        $employees = $employee->getAll();
    }
} catch (Exception $e) {
    $error = $e->getMessage();
}

// Handle success messages
if (isset($_GET['success'])) {
    switch ($_GET['success']) {
        case 'created':
            $success = 'Empleado creado exitosamente';
            break;
        case 'updated':
            $success = 'Empleado actualizado exitosamente';
            break;
        case 'deleted':
            $success = 'Empleado eliminado exitosamente';
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo getenv('APP_NAME'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="src/Styles/style.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h2"><i class="fas fa-users me-2"></i><?php echo getenv('APP_NAME'); ?></h1>
                    <a href="src/Views/employees/create.php" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Nuevo Empleado
                    </a>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i><?php echo htmlspecialchars($error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                 Search Form 
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-10">
                                <input type="text" class="form-control" name="search" 
                                       placeholder="Buscar por nombre o correo electrónico..." 
                                       value="<?php echo htmlspecialchars($search); ?>">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-search me-1"></i>Buscar
                                </button>
                            </div>
                        </form>
                        <?php if (!empty($search)): ?>
                            <div class="mt-2">
                                <a href="index.php" class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-times me-1"></i>Limpiar búsqueda
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                 Employees Table 
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            Lista de Empleados 
                            <span class="badge bg-secondary"><?php echo count($employees); ?></span>
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($employees)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No hay empleados registrados</h5>
                                <p class="text-muted">Comienza agregando tu primer empleado</p>
                                <a href="src/Views/employees/create.php" class="btn btn-primary">
                                    <i class="fas fa-plus me-1"></i>Agregar Empleado
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre Completo</th>
                                            <th>Cargo</th>
                                            <th>Correo Electrónico</th>
                                            <th>Fecha de Ingreso</th>
                                            <th width="120">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($employees as $emp): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($emp['id']); ?></td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($emp['full_name']); ?></strong>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info"><?php echo htmlspecialchars($emp['position']); ?></span>
                                                </td>
                                                <td>
                                                    <a href="mailto:<?php echo htmlspecialchars($emp['email']); ?>">
                                                        <?php echo htmlspecialchars($emp['email']); ?>
                                                    </a>
                                                </td>
                                                <td>
                                                    <?php 
                                                    $date = new DateTime($emp['hire_date']);
                                                    echo $date->format('d/m/Y'); 
                                                    ?>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <a href="src/Views/employees/edit.php?id=<?php echo $emp['id']; ?>" 
                                                           class="btn btn-outline-primary" title="Editar">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <a href="src/Views/employees/delete.php?id=<?php echo $emp['id']; ?>" 
                                                           class="btn btn-outline-danger" title="Eliminar"
                                                           onclick="return confirm('¿Estás seguro de que deseas eliminar este empleado?')">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
