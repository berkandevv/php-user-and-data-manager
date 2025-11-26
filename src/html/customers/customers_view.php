<?php
require_once __DIR__ . '/../../../vendor/autoload.php';

use models\Customer;

$pageTitle = "HR Management - Customer Details";

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';

$error = '';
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
?>

<style>
    .customer-details {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 20px;
    }

    .detail-row {
        border-bottom: 1px solid #dee2e6;
        padding: 10px 0;
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        font-weight: bold;
        color: #495057;
    }

    .detail-value {
        color: #212529;
    }

    .section-title {
        color: #007bff;
        border-bottom: 2px solid #007bff;
        padding-bottom: 5px;
        margin-bottom: 15px;
    }
</style>

<div id="content">
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-10 offset-md-1">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="fa fa-user"></i>
                            Customer Information
                        </h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error && !$customer): ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($error) ?>
                            </div>
                            <div class="text-center">
                                <a href="customers_list.php" class="btn btn-secondary">
                                    <i class="fa fa-arrow-left"></i> Back to List
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="customer-details">
                                <h5 class="section-title">
                                    <i class="fa fa-id-card"></i> Basic Information
                                </h5>
                                <div class="row detail-row">
                                    <div class="col-md-3 detail-label">Customer ID:</div>
                                    <div class="col-md-9 detail-value">
                                        <?= htmlspecialchars($customer->customer_id) ?>
                                    </div>
                                </div>
                                <div class="row detail-row">
                                    <div class="col-md-3 detail-label">Full Name:</div>
                                    <div class="col-md-9 detail-value font-weight-bold">
                                        <?= htmlspecialchars($customer->cust_first_name . ' ' . $customer->cust_last_name) ?>
                                    </div>
                                </div>
                                <div class="row detail-row">
                                    <div class="col-md-3 detail-label">Email:</div>
                                    <div class="col-md-9 detail-value">
                                        <a href="mailto:<?= htmlspecialchars($customer->cust_email) ?>">
                                            <?= htmlspecialchars($customer->cust_email) ?>
                                        </a>
                                    </div>
                                </div>
                                <div class="row detail-row">
                                    <div class="col-md-3 detail-label">Phone:</div>
                                    <div class="col-md-9 detail-value">
                                        <?= htmlspecialchars($customer->phone_numbers ?? 'N/A') ?>
                                    </div>
                                </div>
                                <h5 class="section-title mt-4">
                                    <i class="fa fa-map-marker"></i> Address Information
                                </h5>
                                <div class="row detail-row">
                                    <div class="col-md-3 detail-label">Street Address:</div>
                                    <div class="col-md-9 detail-value">
                                        <?= htmlspecialchars($customer->cust_street_address ?? 'N/A') ?>
                                    </div>
                                </div>
                                <div class="row detail-row">
                                    <div class="col-md-3 detail-label">City:</div>
                                    <div class="col-md-9 detail-value">
                                        <?= htmlspecialchars($customer->cust_city ?? 'N/A') ?>
                                    </div>
                                </div>
                                <div class="row detail-row">
                                    <div class="col-md-3 detail-label">State:</div>
                                    <div class="col-md-9 detail-value">
                                        <?= htmlspecialchars($customer->cust_state ?? 'N/A') ?>
                                    </div>
                                </div>
                                <div class="row detail-row">
                                    <div class="col-md-3 detail-label">Postal Code:</div>
                                    <div class="col-md-9 detail-value">
                                        <?= htmlspecialchars($customer->cust_postal_code ?? 'N/A') ?>
                                    </div>
                                </div>
                                <div class="row detail-row">
                                    <div class="col-md-3 detail-label">Country:</div>
                                    <div class="col-md-9 detail-value">
                                        <?= htmlspecialchars($customer->cust_country ?? 'N/A') ?>
                                    </div>
                                </div>
                                <h5 class="section-title mt-4">
                                    <i class="fa fa-money"></i> Financial Information
                                </h5>
                                <div class="row detail-row">
                                    <div class="col-md-3 detail-label">Credit Limit:</div>
                                    <div class="col-md-9 detail-value">
                                        $<?= number_format($customer->credit_limit, 2) ?>
                                    </div>
                                </div>
                                <div class="row detail-row">
                                    <div class="col-md-3 detail-label">Income Level:</div>
                                    <div class="col-md-9 detail-value">
                                        <?= htmlspecialchars($customer->income_level ?? 'N/A') ?>
                                    </div>
                                </div>
                                <div class="row detail-row">
                                    <div class="col-md-3 detail-label">Account Manager ID:</div>
                                    <div class="col-md-9 detail-value">
                                        <?= htmlspecialchars($customer->account_mgr_id ?? 'N/A') ?>
                                    </div>
                                </div>
                                <h5 class="section-title mt-4">
                                    <i class="fa fa-user-circle"></i> Personal Information
                                </h5>
                                <div class="row detail-row">
                                    <div class="col-md-3 detail-label">Date of Birth:</div>
                                    <div class="col-md-9 detail-value">
                                        <?= htmlspecialchars($customer->date_of_birth ?? 'N/A') ?>
                                    </div>
                                </div>
                                <div class="row detail-row">
                                    <div class="col-md-3 detail-label">Marital Status:</div>
                                    <div class="col-md-9 detail-value">
                                        <?= htmlspecialchars(ucfirst($customer->marital_status ?? 'N/A')) ?>
                                    </div>
                                </div>
                                <div class="row detail-row">
                                    <div class="col-md-3 detail-label">Gender:</div>
                                    <div class="col-md-9 detail-value">
                                        <?= $customer->gender == 'M' ? 'Male' : ($customer->gender == 'F' ? 'Female' : 'N/A') ?>
                                    </div>
                                </div>
                                <h5 class="section-title mt-4">
                                    <i class="fa fa-globe"></i> Additional Information
                                </h5>
                                <div class="row detail-row">
                                    <div class="col-md-3 detail-label">Language:</div>
                                    <div class="col-md-9 detail-value">
                                        <?= htmlspecialchars($customer->nls_language ?? 'N/A') ?>
                                    </div>
                                </div>
                                <div class="row detail-row">
                                    <div class="col-md-3 detail-label">Territory:</div>
                                    <div class="col-md-9 detail-value">
                                        <?= htmlspecialchars($customer->nls_territory ?? 'N/A') ?>
                                    </div>
                                </div>
                                <div class="row detail-row">
                                    <div class="col-md-3 detail-label">Geo Location:</div>
                                    <div class="col-md-9 detail-value">
                                        <?= htmlspecialchars($customer->cust_geo_location ?? 'N/A') ?>
                                    </div>
                                </div>
                            </div>
                            <!-- Acciones -->
                            <div class="text-center mt-4">
                                <?php if (!$isGuest): ?>
                                    <a href="customers_update.php?id=<?= (int)$customer->customer_id ?>"
                                        class="btn btn-warning">
                                        <i class="fa fa-edit"></i> Edit Customer
                                    </a>
                                    <a href="customers_delete.php?id=<?= (int)$customer->customer_id ?>"
                                        class="btn btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this customer?')">
                                        <i class="fa fa-trash"></i> Delete Customer
                                    </a>
                                <?php endif; ?>
                                <a href="customers_list.php" class="btn btn-secondary">
                                    <i class="fa fa-arrow-left"></i> Back to List
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
