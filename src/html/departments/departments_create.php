<?php
require_once __DIR__ . '/../../../vendor/autoload.php';

use models\Department;

$pageTitle = "HR Management - Create New Department";

require_once __DIR__ . '/../../includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $department = new Department(
            (int) $_POST['department_id'],
            $_POST['department_name'],
            $_POST['manager_id'] !== '' ? (int) $_POST['manager_id'] : null,
            $_POST['location_id'] !== '' ? (int) $_POST['location_id'] : null
        );

        $department->save();
        $success = 'Department created successfully!';
        // Limpia el formulario después del éxito
        $_POST = [];
    } catch (Exception $e) {
        $error = 'Error creating department: ' . $e->getMessage();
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
                <h4 class="mb-0">Department Information</h4>
            </div>
            <div class="card-body">

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>

                <form method="POST">

                    <div class="row">
                        <div class="col-md-6">

                            <div class="form-group">
                                <label for="department_id">Department ID *</label>
                                <input type="number" class="form-control" id="department_id" name="department_id"
                                    required min="1" value="<?= $_POST['department_id'] ?? '' ?>">
                            </div>

                            <div class="form-group">
                                <label for="department_name">Department Name *</label>
                                <input type="text" class="form-control" id="department_name" name="department_name"
                                    required value="<?= $_POST['department_name'] ?? '' ?>">
                            </div>

                        </div>
                        <div class="col-md-6">

                            <div class="form-group">
                                <label for="manager_id">Manager ID</label>
                                <input type="number" class="form-control" id="manager_id" name="manager_id"
                                    min="0" value="<?= $_POST['manager_id'] ?? '' ?>">
                            </div>

                            <div class="form-group">
                                <label for="location_id">Location ID</label>
                                <input type="number" class="form-control" id="location_id" name="location_id"
                                    min="0" value="<?= $_POST['location_id'] ?? '' ?>">
                            </div>

                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">Create Department</button>
                        <a href="departments_list.php" class="btn btn-back btn-lg">
                            <i class="fa fa-arrow-left"></i> Back to List
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
