<?php
require_once __DIR__ . '/../../../vendor/autoload.php';

use models\Job;

$pageTitle = "HR Management - Edit Job";

require_once __DIR__ . '/../../includes/header.php';

$error = '';
$success = '';
$job = null;

// Obtener job por ID
if (isset($_GET['id'])) {
    try {
        $jobs = Job::all();
        foreach ($jobs as $j) {
            if ($j->job_id == $_GET['id']) {
                $job = $j;
                break;
            }
        }

        if (!$job) {
            $error = 'Job not found';
        }
    } catch (Exception $e) {
        $error = 'Error loading job: ' . $e->getMessage();
    }
}

if (!$job && !$error) {
    $error = 'Job ID not provided';
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $job) {
        try {
            $min  = (float) $_POST['min_salary'];
            $max  = (float) $_POST['max_salary'];

            // Validación en servidor: min <= max
            if ($min > $max) {
                $error = 'Maximum salary must be greater than or equal to minimum salary.';
            } else {
                $job->job_title   = $_POST['job_title'];
                $job->min_salary  = $min;
                $job->max_salary  = $max;

                $job->save();
                $success = 'Job updated successfully!';
            }
        } catch (Exception $e) {
            $error = 'Error updating job: ' . $e->getMessage();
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

    .readonly-field {
        background-color: #f8f9fa;
        cursor: not-allowed;
    }
</style>

<div id="content">
    <div class="form-container">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Edit Job Information</h4>
            </div>
            <div class="card-body">
                <?php if ($error && !$job): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <div class="text-center">
                        <a href="jobs_list.php" class="btn btn-back btn-lg">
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

                    <?php if ($job): ?>
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Job ID</label>
                                        <input type="text" class="form-control readonly-field"
                                            value="<?= htmlspecialchars($job->job_id) ?>" readonly>
                                        <small class="form-text text-muted">Job ID cannot be modified</small>
                                    </div>
                                    <div class="form-group">
                                        <label for="job_title">Job Title *</label>
                                        <input type="text" class="form-control" id="job_title"
                                            name="job_title"
                                            value="<?= htmlspecialchars($job->job_title) ?>" required>
                                        <small class="form-text text-muted">Full job title description</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="min_salary">Minimum Salary *</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">$</span>
                                            </div>
                                            <input type="number" step="0.01" class="form-control salary-input"
                                                id="min_salary" name="min_salary"
                                                value="<?= htmlspecialchars($job->min_salary) ?>" required min="0">
                                        </div>
                                        <small class="form-text text-muted">Minimum salary for this position</small>
                                    </div>
                                    <div class="form-group">
                                        <label for="max_salary">Maximum Salary *</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">$</span>
                                            </div>
                                            <input type="number" step="0.01" class="form-control salary-input"
                                                id="max_salary" name="max_salary"
                                                value="<?= htmlspecialchars($job->max_salary) ?>" required min="0">
                                        </div>
                                        <small class="form-text text-muted">Maximum salary for this position</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="alert alert-info">
                                        <small>
                                            <i class="fa fa-info-circle"></i>
                                            <strong>Note:</strong> Maximum salary should be greater than or equal to minimum salary.
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">Update Job</button>
                                <a href="jobs_list.php" class="btn btn-back btn-lg">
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
