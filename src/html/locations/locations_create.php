<?php
require_once __DIR__ . '/../../../vendor/autoload.php';

use models\Location;

$pageTitle = "HR Management - Create New Location";

require_once __DIR__ . '/../../includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$isGuest) {
    try {
        $location = new Location(
            (int) $_POST['location_id'],
            $_POST['street_address'] ?: null,
            $_POST['postal_code'] ?: null,
            $_POST['city'] ?: null,
            $_POST['state_province'] ?: null,
            $_POST['country_id'] ?: null
        );

        $location->save();
        $success = 'Location created successfully!';
        // Limpiar formulario tras éxito
        $_POST = [];

    } catch (Exception $e) {
        $error = 'Error creating location: ' . $e->getMessage();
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
                <h4 class="mb-0">Location Information</h4>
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
                                    <label for="location_id">Location ID *</label>
                                    <input
                                        type="number"
                                        class="form-control"
                                        id="location_id"
                                        name="location_id"
                                        required
                                        min="1"
                                        value="<?= htmlspecialchars($_POST['location_id'] ?? '') ?>">
                                    <small class="form-text text-muted">Unique location identifier</small>
                                </div>

                                <div class="form-group">
                                    <label for="street_address">Street Address</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="street_address"
                                        name="street_address"
                                        maxlength="40"
                                        value="<?= htmlspecialchars($_POST['street_address'] ?? '') ?>">
                                    <small class="form-text text-muted">Street address (max 40 characters)</small>
                                </div>

                                <div class="form-group">
                                    <label for="postal_code">Postal Code</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="postal_code"
                                        name="postal_code"
                                        maxlength="12"
                                        value="<?= htmlspecialchars($_POST['postal_code'] ?? '') ?>">
                                    <small class="form-text text-muted">Postal code (max 12 characters)</small>
                                </div>
                            </div>

                            <div class="col-md-6">

                                <div class="form-group">
                                    <label for="city">City</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="city"
                                        name="city"
                                        maxlength="30"
                                        value="<?= htmlspecialchars($_POST['city'] ?? '') ?>">
                                    <small class="form-text text-muted">City name (max 30 characters)</small>
                                </div>

                                <div class="form-group">
                                    <label for="state_province">State/Province</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="state_province"
                                        name="state_province"
                                        maxlength="25"
                                        value="<?= htmlspecialchars($_POST['state_province'] ?? '') ?>">
                                    <small class="form-text text-muted">State or province (max 25 characters)</small>
                                </div>

                                <div class="form-group">
                                    <label for="country_id">Country ID</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="country_id"
                                        name="country_id"
                                        maxlength="2"
                                        value="<?= htmlspecialchars($_POST['country_id'] ?? '') ?>">
                                    <small class="form-text text-muted">
                                        2-character country code (e.g., US, UK)
                                    </small>
                                </div>

                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Create Location</button>
                            <a href="locations_list.php" class="btn btn-back btn-lg">
                                <i class="fa fa-arrow-left"></i> Back to List
                            </a>
                        </div>
                    </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
