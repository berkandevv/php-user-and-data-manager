<?php
require_once __DIR__ . '/../../../vendor/autoload.php';

use models\Job;

$pageTitle = "HR Management - Jobs";

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>

<div id="content">
    <div id="section">
        <div class="container mt-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>Jobs List</h2>
                <?php if (!$isGuest): ?>
                    <a href="jobs_create.php" class="btn btn-success">New Job</a>
                <?php else: ?>
                    <span class="badge badge-warning">Solo lectura</span>
                <?php endif; ?>
            </div>

            <?php
            // Mensajes de éxito/error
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
                $jobs = Job::all();

                if (empty($jobs)) {
                    echo '<div class="alert alert-info">No jobs found.</div>';
                } else {
            ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover table-sm align-middle">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Job ID</th>
                                    <th>Job Title</th>
                                    <th class="text-right">Min Salary</th>
                                    <th class="text-right">Max Salary</th>
                                    <th class="text-right text-nowrap">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($jobs as $job): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($job->job_id) ?></td>
                                        <td><?= htmlspecialchars($job->job_title) ?></td>
                                        <td class="text-right">$<?= number_format((float)$job->min_salary, 2) ?></td>
                                        <td class="text-right">$<?= number_format((float)$job->max_salary, 2) ?></td>
                                        <td class="text-right text-nowrap">
                                            <?php if (!$isGuest): ?>
                                                <a href="jobs_update.php?id=<?= urlencode($job->job_id) ?>"
                                                    class="btn btn-warning btn-sm px-3 mr-2" title="Edit">
                                                    <i class="fa fa-edit mr-1"></i> Edit
                                                </a>
                                                <a href="jobs_delete.php?id=<?= urlencode($job->job_id) ?>"
                                                    class="btn btn-danger btn-sm px-3" title="Delete"
                                                    onclick="return confirm('¿Está seguro de eliminar este trabajo?')">
                                                    <i class="fa fa-trash mr-1"></i> Delete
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
