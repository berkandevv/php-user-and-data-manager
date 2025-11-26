<?php
require_once __DIR__ . '/../../../vendor/autoload.php';

use models\Department;

$pageTitle = "HR Management - Departments";

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>

<div id="content">
    <div id="section">
        <div class="container mt-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>Departments List</h2>
                <?php if (!$isGuest): ?>
                    <a href="departments_create.php" class="btn btn-success">New Department</a>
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
                $departments = Department::all();

                if (empty($departments)) {
                    echo '<div class="alert alert-info">No departments found.</div>';
                } else {
            ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover table-sm align-middle">
                            <thead class="thead-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Department Name</th>
                                    <th>Manager ID</th>
                                    <th>Location ID</th>
                                    <th class="text-right text-nowrap">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($departments as $department): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($department->department_id) ?></td>
                                        <td><?= htmlspecialchars($department->department_name) ?></td>
                                        <td><?= htmlspecialchars($department->manager_id ?? 'N/A') ?></td>
                                        <td><?= htmlspecialchars($department->location_id ?? 'N/A') ?></td>
                                        <td class="text-right text-nowrap">
                                            <?php if (!$isGuest): ?>
                                                <a href="departments_update.php?id=<?= (int)$department->department_id ?>"
                                                    class="btn btn-warning btn-sm px-3 mr-2" title="Edit">
                                                    <i class="fa fa-edit mr-1"></i> Edit
                                                </a>
                                                <a href="departments_delete.php?id=<?= (int)$department->department_id ?>"
                                                    class="btn btn-danger btn-sm px-3"
                                                    onclick="return confirm('¿Está seguro de eliminar este departamento?')">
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
