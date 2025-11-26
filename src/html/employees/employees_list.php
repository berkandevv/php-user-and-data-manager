<?php
require_once __DIR__ . '/../../../vendor/autoload.php';

use models\Employee;

$pageTitle = "HR Management - Employees";

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>

<div id="content">
    <div id="section">
        <div class="container mt-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>Employees List</h2>
                <?php if (!$isGuest): ?>
                    <a href="employees_create.php" class="btn btn-success">New Employee</a>
                <?php else: ?>
                    <span class="badge badge-warning">Solo lectura</span>
                <?php endif; ?>
            </div>

            <?php
            // Mostrar mensajes de éxito o error
            if (isset($_GET['message'])) {
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">'
                    . htmlspecialchars($_GET['message']) .
                    '<button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>';
            }
            if (isset($_GET['error'])) {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">'
                    . htmlspecialchars($_GET['error']) .
                    '<button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>';
            }

            try {
                $employees = Employee::all();

                if (empty($employees)) {
                    echo '<div class="alert alert-info">No employees found.</div>';
                } else {
            ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover table-sm align-middle">
                            <thead class="thead-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Department</th>
                                    <th class="text-right text-nowrap">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($employees as $employee): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($employee->employee_id) ?></td>
                                        <td><?= htmlspecialchars($employee->first_name) ?></td>
                                        <td><?= htmlspecialchars($employee->last_name) ?></td>
                                        <td><?= htmlspecialchars($employee->department_id ?? 'N/A') ?></td>
                                        <td class="text-right text-nowrap">
                                            <a href="employees_view.php?id=<?= (int)$employee->employee_id ?>" class="btn btn-info btn-sm">View</a>
                                            <?php if (!$isGuest): ?>
                                                <a href="employees_update.php?id=<?= (int)$employee->employee_id ?>" class="btn btn-warning btn-sm">Edit</a>
                                                <a href="employees_delete.php?id=<?= (int)$employee->employee_id ?>"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('¿Está seguro de eliminar este empleado?');">
                                                    Delete
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
            <?php
                }
            } catch (Exception $e) {
                echo '<div class="alert alert-danger">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
            ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
