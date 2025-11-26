<?php
require_once __DIR__ . '/../../../vendor/autoload.php';

use models\Customer;
use models\Employee;

$pageTitle = "OE Management - Create New Customer";

require_once __DIR__ . '/../../includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (empty($_POST['date_of_birth'])) {
            throw new Exception("Date of birth is required.");
        }
        if (empty($_POST['marital_status'])) {
            throw new Exception("Marital status is required.");
        }

        $customer = new Customer(
            (int) $_POST['customer_id'],
            $_POST['cust_first_name'],
            $_POST['cust_last_name'],
            $_POST['cust_street_address'],
            $_POST['cust_postal_code'],
            $_POST['cust_city'],
            $_POST['cust_state'],
            $_POST['cust_country'],
            $_POST['phone_numbers'],
            $_POST['nls_language'],
            $_POST['nls_territory'],
            (float) $_POST['credit_limit'],
            $_POST['cust_email'],
            $_POST['account_mgr_id'] ? (int) $_POST['account_mgr_id'] : null,
            $_POST['cust_geo_location'],
            $_POST['date_of_birth'],
            $_POST['marital_status'],
            $_POST['gender'],
            $_POST['income_level']
        );

        $customer->save();
        $success = 'Customer created successfully!';
        // Limpiar formulario tras éxito
        $_POST = [];
    } catch (Exception $e) {
        $error = 'Error creating customer: ' . $e->getMessage();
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
                <h4 class="mb-0">Customer Information</h4>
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
                            <!-- ID -->
                            <div class="form-group">
                                <label for="customer_id">Customer ID *</label>
                                <input type="number" class="form-control" id="customer_id" name="customer_id"
                                    required min="1"
                                    value="<?= htmlspecialchars($_POST['customer_id'] ?? '') ?>">
                            </div>

                            <!-- Nombre -->
                            <div class="form-group">
                                <label for="cust_first_name">First Name *</label>
                                <input type="text" class="form-control" id="cust_first_name" name="cust_first_name"
                                    required
                                    value="<?= htmlspecialchars($_POST['cust_first_name'] ?? '') ?>">
                            </div>

                            <!-- Apellidos -->
                            <div class="form-group">
                                <label for="cust_last_name">Last Name *</label>
                                <input type="text" class="form-control" id="cust_last_name" name="cust_last_name"
                                    required
                                    value="<?= htmlspecialchars($_POST['cust_last_name'] ?? '') ?>">
                            </div>

                            <!-- Email -->
                            <div class="form-group">
                                <label for="cust_email">Email *</label>
                                <input type="email" class="form-control" id="cust_email" name="cust_email"
                                    required
                                    value="<?= htmlspecialchars($_POST['cust_email'] ?? '') ?>">
                            </div>

                            <!-- Teléfono -->
                            <div class="form-group">
                                <label for="phone_numbers">Phone Numbers</label>
                                <input type="text" class="form-control" id="phone_numbers" name="phone_numbers"
                                    value="<?= htmlspecialchars($_POST['phone_numbers'] ?? '') ?>">
                            </div>

                            <!-- Account Manager -->
                            <div class="form-group">
                                <label for="account_mgr_id">Account Manager</label>
                                <select class="form-control" id="account_mgr_id" name="account_mgr_id">
                                    <option value="">Select an Account Manager...</option>
                                    <?php
                                    try {
                                        $employees = Employee::all();
                                        foreach ($employees as $employee): ?>
                                            <option value="<?= (int)$employee->employee_id ?>"
                                                <?= (isset($_POST['account_mgr_id']) && $_POST['account_mgr_id'] == $employee->employee_id) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($employee->employee_id . ' - ' . $employee->first_name . ' ' . $employee->last_name) ?>
                                            </option>
                                    <?php endforeach;
                                    } catch (Exception $e) {
                                        echo '<option value="">Error loading employees</option>';
                                    }
                                    ?>
                                </select>
                                <small class="form-text text-muted">Optional: assign an employee as account manager</small>
                            </div>
                        </div>

                        <!-- Columna derecha -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="cust_street_address">Street Address</label>
                                <input type="text" class="form-control" id="cust_street_address" name="cust_street_address"
                                    value="<?= htmlspecialchars($_POST['cust_street_address'] ?? '') ?>">
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="cust_postal_code">Postal Code</label>
                                        <input type="text" class="form-control" id="cust_postal_code" name="cust_postal_code"
                                            value="<?= htmlspecialchars($_POST['cust_postal_code'] ?? '') ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="cust_city">City</label>
                                        <input type="text" class="form-control" id="cust_city" name="cust_city"
                                            value="<?= htmlspecialchars($_POST['cust_city'] ?? '') ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="cust_state">State</label>
                                        <input type="text" class="form-control" id="cust_state" name="cust_state"
                                            value="<?= htmlspecialchars($_POST['cust_state'] ?? '') ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="cust_country">Country</label>
                                        <input type="text" class="form-control" id="cust_country" name="cust_country"
                                            value="<?= htmlspecialchars($_POST['cust_country'] ?? '') ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="credit_limit">Credit Limit</label>
                                <input type="number" step="0.01" class="form-control" id="credit_limit" name="credit_limit"
                                    value="<?= htmlspecialchars($_POST['credit_limit'] ?? '0') ?>" min="0">
                            </div>

                            <div class="form-group">
                                <label for="date_of_birth">Date of Birth</label>
                                <input type="date" class="form-control" id="date_of_birth" name="date_of_birth"
                                    value="<?= htmlspecialchars($_POST['date_of_birth'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Fila: estado civil / género / income -->
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="marital_status">Marital Status</label>
                                <select class="form-control" id="marital_status" name="marital_status">
                                    <option value="">Select...</option>
                                    <option value="single" <?= (($_POST['marital_status'] ?? '') === 'single') ? 'selected' : '' ?>>Single</option>
                                    <option value="married" <?= (($_POST['marital_status'] ?? '') === 'married') ? 'selected' : '' ?>>Married</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="gender">Gender</label>
                                <select class="form-control" id="gender" name="gender">
                                    <option value="">Select...</option>
                                    <option value="M" <?= (($_POST['gender'] ?? '') === 'M') ? 'selected' : '' ?>>Male</option>
                                    <option value="F" <?= (($_POST['gender'] ?? '') === 'F') ? 'selected' : '' ?>>Female</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="income_level">Income Level</label>
                                <input type="text" class="form-control" id="income_level" name="income_level"
                                    value="<?= htmlspecialchars($_POST['income_level'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Language / Territory -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nls_language">Language</label>
                                <input type="text" class="form-control" id="nls_language" name="nls_language"
                                    value="<?= htmlspecialchars($_POST['nls_language'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nls_territory">Territory</label>
                                <input type="text" class="form-control" id="nls_territory" name="nls_territory"
                                    value="<?= htmlspecialchars($_POST['nls_territory'] ?? '') ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Geo Location -->
                    <div class="form-group">
                        <label for="cust_geo_location">Geo Location</label>
                        <input type="text" class="form-control" id="cust_geo_location" name="cust_geo_location"
                            placeholder='Optional - JSON format: {"lat": 40.7128, "lng": -74.0060}'
                            value="<?= htmlspecialchars($_POST['cust_geo_location'] ?? '') ?>">
                        <small class="form-text text-muted">
                            Optional field. Leave it empty if you don't need it.
                        </small>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">Create Customer</button>
                        <a href="customers_list.php" class="btn btn-back btn-lg">
                            <i class="fa fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>