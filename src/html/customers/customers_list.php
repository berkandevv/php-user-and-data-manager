<?php
require_once __DIR__ . '/../../../vendor/autoload.php';

use models\Customer;

$pageTitle = "OE Management - Customers";

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>

<div id="content">
    <div id="section">
        <div class="container mt-4">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                <h2 class="mb-2">Customers List</h2>
                <?php if (!$isGuest): ?>
                    <a href="customers_create.php" class="btn btn-success">New Customer</a>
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
                $customers = Customer::all();

                if (empty($customers)) {
                    echo '<div class="alert alert-info">No customers found.</div>';
                } else {
            ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover table-sm align-middle mb-0">
                            <thead class="thead-dark">
                                <tr>
                                    <th class="text-nowrap">ID</th>
                                    <th class="text-nowrap">Name</th>
                                    <th class="text-nowrap">Email</th>
                                    <th class="text-nowrap">Phone</th>
                                    <th class="text-nowrap">City</th>
                                    <th class="text-right text-nowrap">Credit Limit</th>
                                    <th class="text-right text-nowrap">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($customers as $customer): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($customer->customer_id) ?></td>

                                        <td class="text-break" style="max-width: 180px;">
                                            <strong><?= htmlspecialchars($customer->cust_first_name . ' ' . $customer->cust_last_name) ?></strong>
                                        </td>

                                        <td class="text-truncate">
                                            <div class="d-inline-block text-truncate" style="max-width: 200px;">
                                                <a href="mailto:<?= htmlspecialchars($customer->cust_email) ?>">
                                                    <?= htmlspecialchars($customer->cust_email) ?>
                                                </a>
                                            </div>
                                        </td>

                                        <td class="text-break" style="max-width: 150px;">
                                            <?= htmlspecialchars($customer->phone_numbers) ?>
                                        </td>

                                        <td class="text-break" style="max-width: 150px;">
                                            <?= htmlspecialchars($customer->cust_city) ?>
                                        </td>

                                        <td class="text-right text-nowrap">
                                            <strong>$<?= number_format((float)$customer->credit_limit, 2) ?></strong>
                                        </td>

                                        <td class="text-right text-nowrap">
                                            <a href="customers_view.php?id=<?= (int)$customer->customer_id ?>"
                                                class="btn btn-info btn-sm px-3 mr-2" title="View Details">
                                                <i class="fa fa-eye mr-1"></i> View
                                            </a>
                                            <?php if (!$isGuest): ?>
                                                <a href="customers_update.php?id=<?= (int)$customer->customer_id ?>"
                                                    class="btn btn-warning btn-sm px-3 mr-2" title="Edit">
                                                    <i class="fa fa-edit mr-1"></i> Edit
                                                </a>
                                                <a href="customers_delete.php?id=<?= (int)$customer->customer_id ?>"
                                                    class="btn btn-danger btn-sm px-3" title="Delete"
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
