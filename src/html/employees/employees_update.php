<?php
require_once __DIR__ . '/../../../vendor/autoload.php';

use models\Employee;

$pageTitle = "HR Management - Edit Employee";

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';

$error = '';
$success = '';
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

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $employee) {
    try {
        $employee->first_name      = $_POST['first_name'] ?? $employee->first_name;
        $employee->last_name       = $_POST['last_name'] ?? $employee->last_name;
        $employee->email           = $_POST['email'] ?? $employee->email;
        $employee->phone_number    = $_POST['phone_number'] ?? $employee->phone_number;
        $employee->hire_date       = $_POST['hire_date'] ?? $employee->hire_date;
        $employee->job_id          = $_POST['job_id'] ?? $employee->job_id;
        $employee->salary          = isset($_POST['salary']) ? (float)$_POST['salary'] : $employee->salary;
        $employee->commission_pct  = isset($_POST['commission_pct']) ? (float)$_POST['commission_pct'] : $employee->commission_pct;
        $employee->manager_id      = $_POST['manager_id'] !== '' ? (int)$_POST['manager_id'] : null;
        $employee->department_id   = $_POST['department_id'] !== '' ? (int)$_POST['department_id'] : null;

        $employee->save();
        $success = 'Employee updated successfully!';
    } catch (Exception $e) {
        $error = 'Error updating employee: ' . $e->getMessage();
    }
}
?>

<style>
    .form-container {
        max-width: 900px;
        margin: 20px auto;
        padding: 0 15px;
    }

    .card {
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        border: none;
        border-radius: 10px;
    }

    .card-header {
        background-color: #007bff;
        color: white;
        border-radius: 10px 10px 0 0 !important;
        padding: 15px 20px;
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
    }

    .btn-back {
        background-color: #6c757d;
        border-color: #6c757d;
        color: white;
    }

    .btn-back:hover {
        background-color: #5a6268;
        border-color: #545b62;
        color: white;
    }
</style>

<div id="content">
    <div class="form-container">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Edit Employee Information</h4>
            </div>
            <div class="card-body">
                <?php if ($error && !$employee): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <div class="text-center">
                        <a href="employees_list.php" class="btn btn-secondary btn-lg">
                            <i class="fa fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                <?php else: ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                    <?php endif; ?>

                    <?php if ($employee): ?>
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="employee_id">Employee ID</label>
                                        <input type="text" class="form-control"
                                            value="<?= htmlspecialchars($employee->employee_id) ?>" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="first_name">First Name *</label>
                                        <input type="text" class="form-control" id="first_name" name="first_name"
                                            value="<?= htmlspecialchars($employee->first_name) ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="last_name">Last Name *</label>
                                        <input type="text" class="form-control" id="last_name" name="last_name"
                                            value="<?= htmlspecialchars($employee->last_name) ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="email">Email *</label>
                                        <input type="email" class="form-control" id="email" name="email"
                                            value="<?= htmlspecialchars($employee->email) ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="phone_number">Phone Number</label>
                                        <input type="text" class="form-control" id="phone_number" name="phone_number"
                                            value="<?= htmlspecialchars($employee->phone_number) ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="hire_date">Hire Date *</label>
                                        <input type="date" class="form-control" id="hire_date" name="hire_date"
                                            value="<?= htmlspecialchars($employee->hire_date) ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="job_id">Job ID *</label>
                                        <input type="text" class="form-control" id="job_id" name="job_id"
                                            value="<?= htmlspecialchars($employee->job_id) ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="salary">Salary *</label>
                                        <input type="number" step="0.01" class="form-control" id="salary" name="salary"
                                            value="<?= htmlspecialchars($employee->salary) ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="commission_pct">Commission %</label>
                                        <input type="number" step="0.01" class="form-control" id="commission_pct"
                                            name="commission_pct"
                                            value="<?= htmlspecialchars($employee->commission_pct) ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="manager_id">Manager ID</label>
                                        <input type="number" class="form-control" id="manager_id" name="manager_id"
                                            value="<?= htmlspecialchars($employee->manager_id) ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="department_id">Department ID</label>
                                        <input type="number" class="form-control" id="department_id"
                                            name="department_id"
                                            value="<?= htmlspecialchars($employee->department_id) ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="text-center mt-4">
                                <?php if (empty($isGuest)): ?>
                                    <button type="submit" class="btn btn-primary btn-lg">Update Employee</button>
                                <?php endif; ?>
                                <a href="employees_list.php" class="btn btn-back btn-lg">
                                    <i class="fa fa-arrow-left"></i> Back to List
                                </a>
                            </div>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>