<?php
require_once __DIR__ . '/../../../vendor/autoload.php';

use models\Employee;
use models\Department;
use models\Job;
use Carbon\Carbon;
use Faker\Factory;

$pageTitle = "HR Management - Create New Employee";

require_once __DIR__ . '/../../includes/header.php';

$error = '';
$success = '';

// Inicializar Faker para valores por defecto
$faker = Factory::create();

// Valores por defecto con Faker
$defaultFirstName = $faker->firstName();
$defaultLastName = $faker->lastName();
$defaultEmail = $faker->email();
$defaultPhone = $faker->phoneNumber();
$defaultSalary = $faker->numberBetween(3000, 8000);
// Fecha por defecto con Carbon (hace 2 semanas)
$defaultHireDate = Carbon::now()->subWeeks(2)->format('Y-m-d');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($isGuest)) {
    try {
        $employee = new Employee(
            (int) $_POST['employee_id'],
            $_POST['first_name'],
            $_POST['last_name'],
            $_POST['email'],
            $_POST['phone_number'],
            $_POST['hire_date'],
            $_POST['job_id'],
            (float) $_POST['salary'],
            $_POST['commission_pct'] ? (float) $_POST['commission_pct'] : null,
            $_POST['manager_id'] ? (int) $_POST['manager_id'] : null,
            $_POST['department_id'] ? (int) $_POST['department_id'] : null
        );

        $employee->save();
        $success = 'Employee created successfully!';
        // Limpiar el formulario después del éxito
        $_POST = [];
    } catch (Exception $e) {
        $error = 'Error creating employee: ' . $e->getMessage();
    }
}

// Obtener departamentos y jobs para los selects
$departments = [];
$jobs = [];
try {
    $departments = Department::all();
    $jobs = Job::all();
} catch (Exception $e) {
    $error = 'Error loading data: ' . $e->getMessage();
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

    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
    }

    .default-value {
        background-color: #e9f7ef;
        border-left: 4px solid #28a745;
    }

    .faker-badge {
        background-color: #17a2b8;
        color: white;
        padding: 2px 6px;
        border-radius: 3px;
        font-size: 0.75em;
    }
</style>

<div id="content">
    <div class="form-container">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Employee Information</h4>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>

                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i>
                    Los campos marcados con <span class="faker-badge">Faker</span> tienen valores generados automáticamente.
                    Puedes cambiarlos si lo deseas.
                </div>

                <form method="POST">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="employee_id">Employee ID *</label>
                                <input type="number" class="form-control" id="employee_id" name="employee_id"
                                    value="<?= isset($_POST['employee_id']) ? htmlspecialchars($_POST['employee_id']) : '' ?>"
                                    required min="1">
                                <small class="form-text text-muted">Unique employee identifier</small>
                            </div>
                            <div class="form-group">
                                <label for="first_name">First Name * <span class="faker-badge">Faker</span></label>
                                <input type="text" class="form-control default-value" id="first_name" name="first_name"
                                    value="<?= isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : $defaultFirstName ?>"
                                    required>
                                <small class="form-text text-muted">Employee first name (valor generado automáticamente)</small>
                            </div>
                            <div class="form-group">
                                <label for="last_name">Last Name * <span class="faker-badge">Faker</span></label>
                                <input type="text" class="form-control default-value" id="last_name" name="last_name"
                                    value="<?= isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : $defaultLastName ?>"
                                    required>
                                <small class="form-text text-muted">Employee last name (valor generado automáticamente)</small>
                            </div>
                            <div class="form-group">
                                <label for="email">Email * <span class="faker-badge">Faker</span></label>
                                <input type="email" class="form-control default-value" id="email" name="email"
                                    value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : $defaultEmail ?>"
                                    required>
                                <small class="form-text text-muted">Employee email (valor generado automáticamente)</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone_number">Phone Number <span class="faker-badge">Faker</span></label>
                                <input type="text" class="form-control default-value" id="phone_number" name="phone_number"
                                    value="<?= isset($_POST['phone_number']) ? htmlspecialchars($_POST['phone_number']) : $defaultPhone ?>">
                                <small class="form-text text-muted">Phone number (valor generado automáticamente)</small>
                            </div>
                            <div class="form-group">
                                <label for="hire_date">Hire Date * <span class="faker-badge">Carbon</span></label>
                                <input type="date" class="form-control default-value" id="hire_date" name="hire_date"
                                    value="<?= isset($_POST['hire_date']) ? htmlspecialchars($_POST['hire_date']) : $defaultHireDate ?>"
                                    required>
                                <small class="form-text text-muted">
                                    Fecha de contratación (por defecto: <?= Carbon::parse($defaultHireDate)->diffForHumans() ?>)
                                </small>
                            </div>
                            <div class="form-group">
                                <label for="salary">Salary * <span class="faker-badge">Faker</span></label>
                                <input type="number" step="0.01" class="form-control default-value" id="salary" name="salary"
                                    value="<?= isset($_POST['salary']) ? htmlspecialchars($_POST['salary']) : $defaultSalary ?>"
                                    required min="0">
                                <small class="form-text text-muted">Monthly salary (valor generado automáticamente)</small>
                            </div>
                            <div class="form-group">
                                <label for="commission_pct">Commission %</label>
                                <input type="number" step="0.01" class="form-control" id="commission_pct" name="commission_pct"
                                    value="<?= isset($_POST['commission_pct']) ? htmlspecialchars($_POST['commission_pct']) : '' ?>"
                                    min="0" max="1">
                                <small class="form-text text-muted">Commission percentage (0.00 to 1.00)</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="job_id">Job *</label>
                                <select class="form-control" id="job_id" name="job_id" required>
                                    <option value="">Select a Job...</option>
                                    <?php foreach ($jobs as $job): ?>
                                        <option value="<?= htmlspecialchars($job->job_id) ?>"
                                            <?= (isset($_POST['job_id']) && $_POST['job_id'] == $job->job_id) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($job->job_title) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="manager_id">Manager ID</label>
                                <input type="number" class="form-control" id="manager_id" name="manager_id"
                                    value="<?= isset($_POST['manager_id']) ? htmlspecialchars($_POST['manager_id']) : '' ?>"
                                    min="0">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="department_id">Department</label>
                                <select class="form-control" id="department_id" name="department_id">
                                    <option value="">Select a Department...</option>
                                    <?php foreach ($departments as $department): ?>
                                        <option value="<?= htmlspecialchars($department->department_id) ?>"
                                            <?= (isset($_POST['department_id']) && $_POST['department_id'] == $department->department_id) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($department->department_name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">Create Employee</button>
                        <button type="button" class="btn btn-secondary btn-lg" onclick="generateNewDefaults()">
                            <i class="fa fa-refresh"></i> Generar Nuevos Valores
                        </button>
                        <a href="employees_list.php" class="btn btn-back btn-lg">
                            <i class="fa fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function generateNewDefaults() {
        // Recargar la página para generar nuevos valores por defecto
        window.location.reload();
    }
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
