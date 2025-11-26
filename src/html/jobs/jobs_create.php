<?php
require_once __DIR__ . '/../../../vendor/autoload.php';

use models\Job;

$pageTitle = "HR Management - Create New Job";

require_once __DIR__ . '/../../includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Normalizamos
        $jobId    = trim($_POST['job_id']);
        $jobTitle = trim($_POST['job_title']);
        $minSalary = (float) $_POST['min_salary'];
        $maxSalary = (float) $_POST['max_salary'];

        // Validación sencilla: min <= max
        if ($minSalary > $maxSalary) {
            throw new Exception('Minimum salary cannot be greater than maximum salary.');
        }

        $job = new Job(
            $jobId,
            $jobTitle,
            $minSalary,
            $maxSalary
        );

        $job->save();
        $success = 'Job created successfully!';
        // Limpiar formulario tras éxito
        $_POST = [];
    } catch (Exception $e) {
        $error = 'Error creating job: ' . $e->getMessage();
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

    .salary-input {
        text-align: right;
    }
</style>

<div id="content">
    <div class="form-container">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Job Information</h4>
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
                                <!-- Job ID -->
                                <div class="form-group">
                                    <label for="job_id">Job ID *</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="job_id"
                                        name="job_id"
                                        required
                                        maxlength="10"
                                        value="<?= htmlspecialchars($_POST['job_id'] ?? '') ?>">
                                    <small class="form-text text-muted">
                                        Unique job identifier (max 10 characters)
                                    </small>
                                </div>

                                <!-- Job Title -->
                                <div class="form-group">
                                    <label for="job_title">Job Title *</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="job_title"
                                        name="job_title"
                                        required
                                        value="<?= htmlspecialchars($_POST['job_title'] ?? '') ?>">
                                    <small class="form-text text-muted">
                                        Full job title description
                                    </small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <!-- Min Salary -->
                                <div class="form-group">
                                    <label for="min_salary">Minimum Salary *</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">$</span>
                                        </div>
                                        <input
                                            type="number"
                                            step="0.01"
                                            class="form-control salary-input"
                                            id="min_salary"
                                            name="min_salary"
                                            required
                                            min="0"
                                            value="<?= htmlspecialchars($_POST['min_salary'] ?? '') ?>">
                                    </div>
                                    <small class="form-text text-muted">
                                        Minimum salary for this position
                                    </small>
                                </div>

                                <!-- Max Salary -->
                                <div class="form-group">
                                    <label for="max_salary">Maximum Salary *</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">$</span>
                                        </div>
                                        <input
                                            type="number"
                                            step="0.01"
                                            class="form-control salary-input"
                                            id="max_salary"
                                            name="max_salary"
                                            required
                                            min="0"
                                            value="<?= htmlspecialchars($_POST['max_salary'] ?? '') ?>">
                                    </div>
                                    <small class="form-text text-muted">
                                        Maximum salary for this position
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Nota -->
                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <small>
                                        <i class="fa fa-info-circle"></i>
                                        <strong>Note:</strong>
                                        Maximum salary should be greater than or equal to minimum salary.
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Create Job</button>
                            <a href="jobs_list.php" class="btn btn-back btn-lg">
                                <i class="fa fa-arrow-left"></i> Back to List
                            </a>
                        </div>
                    </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
