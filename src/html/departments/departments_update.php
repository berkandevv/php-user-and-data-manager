<?php
require_once __DIR__ . '/../../../vendor/autoload.php';

use models\Department;

$pageTitle = "HR Management - Edit Department";

require_once __DIR__ . '/../../includes/header.php';

$error = '';
$success = '';
$department = null;

// Obtener departamento por ID
if (isset($_GET['id'])) {
    try {
        $departments = Department::all();
        foreach ($departments as $dept) {
            if ($dept->department_id == $_GET['id']) {
                $department = $dept;
                break;
            }
        }

        if (!$department) {
            $error = 'Department not found';
        }
    } catch (Exception $e) {
        $error = 'Error loading department: ' . $e->getMessage();
    }
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $department) {
    try {
        $department->department_name = $_POST['department_name'];
        $department->manager_id      = $_POST['manager_id'] ? (int) $_POST['manager_id'] : null;
        $department->location_id     = $_POST['location_id'] ? (int) $_POST['location_id'] : null;

        $department->save();
        $success = 'Department updated successfully!';
    } catch (Exception $e) {
        $error = 'Error updating department: ' . $e->getMessage();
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

    .readonly-field {
        background-color: #f8f9fa;
        cursor: not-allowed;
    }
</style>

<div id="content">
    <div class="form-container">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Edit Department Information</h4>
            </div>
            <div class="card-body">
                <?php if ($error && !$department): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <div class="text-center">
                        <a href="departments_list.php" class="btn btn-back btn-lg">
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

                    <?php if ($department): ?>
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Department ID</label>
                                        <input type="text" class="form-control readonly-field"
                                            value="<?= htmlspecialchars($department->department_id) ?>" readonly>
                                        <small class="form-text text-muted">Department ID cannot be modified</small>
                                    </div>
                                    <div class="form-group">
                                        <label for="department_name">Department Name *</label>
                                        <input type="text" class="form-control" id="department_name"
                                            name="department_name"
                                            value="<?= htmlspecialchars($department->department_name) ?>" required>
                                        <small class="form-text text-muted">Full department name</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="manager_id">Manager ID</label>
                                        <input type="number" class="form-control" id="manager_id"
                                            name="manager_id"
                                            value="<?= htmlspecialchars($department->manager_id ?? '') ?>"
                                            min="0">
                                        <small class="form-text text-muted">
                                            ID of the department manager (optional)
                                        </small>
                                    </div>
                                    <div class="form-group">
                                        <label for="location_id">Location ID</label>
                                        <input type="number" class="form-control" id="location_id"
                                            name="location_id"
                                            value="<?= htmlspecialchars($department->location_id ?? '') ?>"
                                            min="0">
                                        <small class="form-text text-muted">
                                            ID of the department location (optional)
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">Update Department</button>
                                <a href="departments_list.php" class="btn btn-back btn-lg">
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
