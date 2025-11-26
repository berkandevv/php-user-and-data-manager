<?php
require_once __DIR__ . '/../../../vendor/autoload.php';

use models\Customer;
use models\Employee;

$pageTitle = "HR Management - Edit Customer";

require_once __DIR__ . '/../../includes/header.php';

$error = '';
$success = '';
$customer = null;

// Obtener customer por ID
if (isset($_GET['id'])) {
    try {
        $customers = Customer::all();
        foreach ($customers as $cust) {
            if ($cust->customer_id == $_GET['id']) {
                $customer = $cust;
                break;
            }
        }

        if (!$customer) {
            $error = 'Customer not found';
        }
    } catch (Exception $e) {
        $error = 'Error loading customer: ' . $e->getMessage();
    }
}

if (!$customer && !$error) {
    $error = 'Customer ID not provided';
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $customer) {
    try {
        $customer->cust_first_name     = $_POST['cust_first_name'];
        $customer->cust_last_name      = $_POST['cust_last_name'];
        $customer->cust_street_address = $_POST['cust_street_address'];
        $customer->cust_postal_code    = $_POST['cust_postal_code'];
        $customer->cust_city           = $_POST['cust_city'];
        $customer->cust_state          = $_POST['cust_state'];
        $customer->cust_country        = $_POST['cust_country'];
        $customer->phone_numbers       = $_POST['phone_numbers'];
        $customer->nls_language        = $_POST['nls_language'];
        $customer->nls_territory       = $_POST['nls_territory'];
        $customer->credit_limit        = (float) $_POST['credit_limit'];
        $customer->cust_email          = $_POST['cust_email'];
        $customer->account_mgr_id      = $_POST['account_mgr_id'] ? (int) $_POST['account_mgr_id'] : null;
        $customer->cust_geo_location   = $_POST['cust_geo_location'];
        $customer->date_of_birth       = $_POST['date_of_birth'];
        $customer->marital_status      = $_POST['marital_status'];
        $customer->gender              = $_POST['gender'];
        $customer->income_level        = $_POST['income_level'];

        $customer->save();
        $success = 'Customer updated successfully!';
    } catch (Exception $e) {
        $error = 'Error updating customer: ' . $e->getMessage();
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
                <h4 class="mb-0">Edit Customer Information</h4>
            </div>
            <div class="card-body">
                <?php if ($error && !$customer): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <div class="text-center">
                        <a href="customers_list.php" class="btn btn-back btn-lg">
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

                    <?php if ($customer): ?>
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6">
                                    <!-- ID -->
                                    <div class="form-group">
                                        <label for="customer_id">Customer ID</label>
                                        <input type="text" class="form-control readonly-field"
                                            value="<?= htmlspecialchars($customer->customer_id) ?>" readonly>
                                    </div>

                                    <!-- Nombre -->
                                    <div class="form-group">
                                        <label for="cust_first_name">First Name *</label>
                                        <input type="text" class="form-control" id="cust_first_name"
                                            name="cust_first_name"
                                            value="<?= htmlspecialchars($customer->cust_first_name) ?>" required>
                                    </div>

                                    <!-- Apellidos -->
                                    <div class="form-group">
                                        <label for="cust_last_name">Last Name *</label>
                                        <input type="text" class="form-control" id="cust_last_name"
                                            name="cust_last_name"
                                            value="<?= htmlspecialchars($customer->cust_last_name) ?>" required>
                                    </div>

                                    <!-- Email -->
                                    <div class="form-group">
                                        <label for="cust_email">Email *</label>
                                        <input type="email" class="form-control" id="cust_email"
                                            name="cust_email"
                                            value="<?= htmlspecialchars($customer->cust_email) ?>" required>
                                    </div>

                                    <!-- Teléfono -->
                                    <div class="form-group">
                                        <label for="phone_numbers">Phone Numbers</label>
                                        <input type="text" class="form-control" id="phone_numbers"
                                            name="phone_numbers"
                                            value="<?= htmlspecialchars($customer->phone_numbers) ?>">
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
                                                    <option value="<?= $employee->employee_id ?>"
                                                        <?= $customer->account_mgr_id == $employee->employee_id ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($employee->employee_id . ' - ' . $employee->first_name . ' ' . $employee->last_name) ?>
                                                    </option>
                                            <?php endforeach;
                                            } catch (Exception $e) {
                                                echo '<option value="">Error loading employees</option>';
                                            }
                                            ?>
                                        </select>
                                        <small class="form-text text-muted">
                                            Select an employee as account manager (optional)
                                        </small>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <!-- Dirección -->
                                    <div class="form-group">
                                        <label for="cust_street_address">Street Address</label>
                                        <input type="text" class="form-control" id="cust_street_address"
                                            name="cust_street_address"
                                            value="<?= htmlspecialchars($customer->cust_street_address) ?>">
                                    </div>

                                    <!-- Postal + Ciudad -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="cust_postal_code">Postal Code</label>
                                                <input type="text" class="form-control" id="cust_postal_code"
                                                    name="cust_postal_code"
                                                    value="<?= htmlspecialchars($customer->cust_postal_code) ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="cust_city">City</label>
                                                <input type="text" class="form-control" id="cust_city"
                                                    name="cust_city"
                                                    value="<?= htmlspecialchars($customer->cust_city) ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Estado + País -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="cust_state">State</label>
                                                <input type="text" class="form-control" id="cust_state"
                                                    name="cust_state"
                                                    value="<?= htmlspecialchars($customer->cust_state) ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="cust_country">Country</label>
                                                <input type="text" class="form-control" id="cust_country"
                                                    name="cust_country"
                                                    value="<?= htmlspecialchars($customer->cust_country) ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Crédito -->
                                    <div class="form-group">
                                        <label for="credit_limit">Credit Limit</label>
                                        <input type="number" step="0.01" class="form-control" id="credit_limit"
                                            name="credit_limit"
                                            value="<?= htmlspecialchars($customer->credit_limit) ?>" min="0">
                                    </div>

                                    <!-- Fecha nacimiento -->
                                    <div class="form-group">
                                        <label for="date_of_birth">Date of Birth</label>
                                        <input type="date" class="form-control" id="date_of_birth"
                                            name="date_of_birth"
                                            value="<?= htmlspecialchars($customer->date_of_birth) ?>">
                                    </div>
                                </div>
                            </div>

                            <!-- Marital / Gender / Income -->
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="marital_status">Marital Status</label>
                                        <select class="form-control" id="marital_status" name="marital_status">
                                            <option value="">Select...</option>
                                            <option value="single" <?= $customer->marital_status == 'single' ? 'selected' : '' ?>>Single</option>
                                            <option value="married" <?= $customer->marital_status == 'married' ? 'selected' : '' ?>>Married</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="gender">Gender</label>
                                        <select class="form-control" id="gender" name="gender">
                                            <option value="">Select...</option>
                                            <option value="M" <?= $customer->gender == 'M' ? 'selected' : '' ?>>Male</option>
                                            <option value="F" <?= $customer->gender == 'F' ? 'selected' : '' ?>>Female</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="income_level">Income Level</label>
                                        <input type="text" class="form-control" id="income_level"
                                            name="income_level"
                                            value="<?= htmlspecialchars($customer->income_level) ?>">
                                    </div>
                                </div>
                            </div>

                            <!-- Language / Territory -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nls_language">Language</label>
                                        <input type="text" class="form-control" id="nls_language"
                                            name="nls_language"
                                            value="<?= htmlspecialchars($customer->nls_language) ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nls_territory">Territory</label>
                                        <input type="text" class="form-control" id="nls_territory"
                                            name="nls_territory"
                                            value="<?= htmlspecialchars($customer->nls_territory) ?>">
                                    </div>
                                </div>
                            </div>

                            <!-- Geo location -->
                            <div class="form-group">
                                <label for="cust_geo_location">Geo Location</label>
                                <input type="text" class="form-control" id="cust_geo_location"
                                    name="cust_geo_location"
                                    value="<?= htmlspecialchars($customer->cust_geo_location ?? '') ?>"
                                    placeholder="Optional - leave empty if not needed">
                                <small class="form-text text-muted">
                                    Optional field. JSON format example: {"lat": 40.7128, "lng": -74.0060}
                                </small>
                            </div>

                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">Update Customer</button>
                                <a href="customers_list.php" class="btn btn-back btn-lg">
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
