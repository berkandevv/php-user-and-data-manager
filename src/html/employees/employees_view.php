<?php
require_once __DIR__ . '/../../../vendor/autoload.php';

use models\Employee;

$pageTitle = "HR Management - Employee Details";

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';

$error = '';
$employee = null;

// Obtener empleado por ID
if (isset($_GET['id'])) {
    try {
        $employees = Employee::all();
        foreach ($employees as $emp) {
            if ((string)$emp->employee_id === (string)$_GET['id']) {
                $employee = $emp;
                break;
            }
        }

        if (!$employee) {
            $error = 'Employee not found';
        }
    } catch (Exception $e) {
        $error = 'Error loading employee: ' . $e->getMessage();
    }
}

if (!$employee && !$error) {
    $error = 'Employee ID not provided';
}
?>

<style>
    .employee-details {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 20px;
    }

    .detail-row {
        border-bottom: 1px solid #dee2e6;
        padding: 10px 0;
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        font-weight: bold;
        color: #495057;
    }

    .detail-value {
        color: #212529;
    }

    .container {
        margin-bottom: 1em;
    }
</style>

<div id="content">
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="fa fa-user"></i> Employee Information
                        </h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error && !$employee): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                            <div class="text-center">
                                <a href="employees_list.php" class="btn btn-secondary">
                                    <i class="fa fa-arrow-left"></i> Back to List
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="employee-details">
                                <h5 class="text-primary mb-3">
                                    <i class="fa fa-id-card"></i> Personal Information
                                </h5>
                                <div class="row detail-row">
                                    <div class="col-md-4 detail-label">Employee ID:</div>
                                    <div class="col-md-8 detail-value"><?= htmlspecialchars($employee->employee_id) ?></div>
                                </div>
                                <div class="row detail-row">
                                    <div class="col-md-4 detail-label">First Name:</div>
                                    <div class="col-md-8 detail-value"><?= htmlspecialchars($employee->first_name) ?></div>
                                </div>
                                <div class="row detail-row">
                                    <div class="col-md-4 detail-label">Last Name:</div>
                                    <div class="col-md-8 detail-value"><?= htmlspecialchars($employee->last_name) ?></div>
                                </div>
                                <div class="row detail-row">
                                    <div class="col-md-4 detail-label">Email:</div>
                                    <div class="col-md-8 detail-value">
                                        <a href="mailto:<?= htmlspecialchars($employee->email) ?>">
                                            <?= htmlspecialchars($employee->email) ?>
                                        </a>
                                    </div>
                                </div>
                                <div class="row detail-row">
                                    <div class="col-md-4 detail-label">Hire Date:</div>
                                    <div class="col-md-8 detail-value"><?= htmlspecialchars($employee->hire_date) ?></div>
                                </div>
                                <div class="row detail-row">
                                    <div class="col-md-4 detail-label">Job ID:</div>
                                    <div class="col-md-8 detail-value"><?= htmlspecialchars($employee->job_id) ?></div>
                                </div>
                                <div class="row detail-row">
                                    <div class="col-md-4 detail-label">Salary:</div>
                                    <div class="col-md-8 detail-value">$<?= number_format($employee->salary, 2) ?></div>
                                </div>
                                <div class="row detail-row">
                                    <div class="col-md-4 detail-label">Department ID:</div>
                                    <div class="col-md-8 detail-value"><?= htmlspecialchars($employee->department_id ?? 'N/A') ?></div>
                                </div>
                            </div>
                            <!-- Acciones -->
                            <div class="text-center mt-4">
                                <?php if (!$isGuest): ?>
                                    <a href="employees_update.php?id=<?= (int)$employee->employee_id ?>" class="btn btn-warning">
                                        <i class="fa fa-edit"></i> Edit Employee
                                    </a>

                                    <a href="employees_delete.php?id=<?= (int)$employee->employee_id ?>"
                                        class="btn btn-danger"
                                        onclick="return confirm('¿Seguro que quieres eliminar este empleado?');">
                                        <i class="fa fa-trash"></i> Delete Employee
                                    </a>
                                <?php endif; ?>

                                <a href="employees_list.php" class="btn btn-secondary">
                                    <i class="fa fa-arrow-left"></i> Back to List
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
