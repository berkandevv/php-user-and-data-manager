<?php
require_once __DIR__ . '/../../../vendor/autoload.php';

use models\Location;
use models\Country;

$pageTitle = "HR Management - Edit Location";
require_once __DIR__ . '/../../includes/header.php';

$error = '';
$success = '';
$location = null;

// Obtener ubicación por ID
if (isset($_GET['id'])) {
    try {
        $locations = Location::all();
        foreach ($locations as $loc) {
            if ($loc->location_id == $_GET['id']) {
                $location = $loc;
                break;
            }
        }

        if (!$location) {
            $error = 'Location not found';
        }
    } catch (Exception $e) {
        $error = 'Error loading location: ' . $e->getMessage();
    }
}

if (!$location && !$error) {
    $error = 'Location ID not provided';
}


// Cargar lista de países

$countries = [];
try {
    $countries = Country::all();
} catch (Exception $e) {
    $error = 'Error loading countries: ' . $e->getMessage();
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $location) {
    try {
        $location->street_address  = $_POST['street_address'] ?? null;
        $location->postal_code     = $_POST['postal_code'] ?? null;
        $location->city            = $_POST['city'] ?? null;
        $location->state_province  = $_POST['state_province'] ?? null;

        // Convertir vacío a NULL para evitar errores de FK
        $location->country_id = trim($_POST['country_id']) !== ''
            ? trim($_POST['country_id'])
            : null;

        $location->save();
        $success = 'Location updated successfully!';
    } catch (Exception $e) {
        $error = 'Error updating location: ' . $e->getMessage();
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
                <h4 class="mb-0">Edit Location Information</h4>
            </div>
            <div class="card-body">
                <?php if ($error && !$location): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <div class="text-center">
                        <a href="locations_list.php" class="btn btn-back btn-lg">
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

                    <?php if ($location): ?>
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Location ID</label>
                                        <input type="text" class="form-control readonly-field"
                                            value="<?= htmlspecialchars($location->location_id) ?>" readonly>
                                        <small class="form-text text-muted">Location ID cannot be modified</small>
                                    </div>
                                    <div class="form-group">
                                        <label for="street_address">Street Address</label>
                                        <input type="text" class="form-control" id="street_address"
                                            name="street_address"
                                            value="<?= htmlspecialchars($location->street_address ?? '') ?>"
                                            maxlength="40">
                                        <small class="form-text text-muted">Street address (max 40 characters)</small>
                                    </div>
                                    <div class="form-group">
                                        <label for="postal_code">Postal Code</label>
                                        <input type="text" class="form-control" id="postal_code"
                                            name="postal_code"
                                            value="<?= htmlspecialchars($location->postal_code ?? '') ?>"
                                            maxlength="12">
                                        <small class="form-text text-muted">Postal code (max 12 characters)</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="city">City</label>
                                        <input type="text" class="form-control" id="city"
                                            name="city"
                                            value="<?= htmlspecialchars($location->city ?? '') ?>"
                                            maxlength="30">
                                        <small class="form-text text-muted">City name (max 30 characters)</small>
                                    </div>
                                    <div class="form-group">
                                        <label for="state_province">State/Province</label>
                                        <input type="text" class="form-control" id="state_province"
                                            name="state_province"
                                            value="<?= htmlspecialchars($location->state_province ?? '') ?>"
                                            maxlength="25">
                                        <small class="form-text text-muted">State or province (max 25 characters)</small>
                                    </div>
                                    <div class="form-group">
                                        <label for="country_id">Country</label>
                                        <select class="form-control" id="country_id" name="country_id">
                                            <option value="">Select a Country...</option>

                                            <?php foreach ($countries as $country): ?>
                                                <option value="<?= htmlspecialchars($country->country_id) ?>"
                                                    <?= ($location->country_id === $country->country_id) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($country->country_id . ' - ' . $country->country_name) ?>
                                                </option>
                                            <?php endforeach; ?>

                                        </select>
                                        <small class="form-text text-muted">
                                            Select a valid country from the list
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-4">
                                <button type="submit" class="btn btn-primary btn-lg">Update Location</button>
                                <a href="locations_list.php" class="btn btn-back btn-lg">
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
