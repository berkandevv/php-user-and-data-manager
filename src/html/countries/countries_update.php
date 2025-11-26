<?php
require_once __DIR__ . '/../../../vendor/autoload.php';

use models\Country;
use models\Region;

$pageTitle = "HR Management - Edit Country";

require_once __DIR__ . '/../../includes/header.php';

$error = '';
$success = '';
$country = null;

// Cargar regiones para el <select>
$regions = [];
try {
    $regions = Region::all();
} catch (Exception $e) {
    $error = 'Error loading regions: ' . $e->getMessage();
}

// Cargar país por ID (GET)
if (isset($_GET['id'])) {
    try {
        $countries = Country::all();
        foreach ($countries as $cnt) {
            if ($cnt->country_id == $_GET['id']) {
                $country = $cnt;
                break;
            }
        }

        if (!$country) {
            $error = 'Country not found';
        }
    } catch (Exception $e) {
        $error = 'Error loading country: ' . $e->getMessage();
    }
}

if (!$country && !$error) {
    $error = 'Country ID not provided';
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $country) {
    try {
        $country->country_name = $_POST['country_name'];
        $country->region_id    = (int) $_POST['region_id'];

        $country->save();
        $success = 'Country updated successfully!';
    } catch (Exception $e) {
        $error = 'Error updating country: ' . $e->getMessage();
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
                <h4 class="mb-0">Edit Country Information</h4>
            </div>
            <div class="card-body">
                <?php if ($error && !$country): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <div class="text-center">
                        <a href="countries_list.php" class="btn btn-back btn-lg">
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

                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <!-- Country ID solo lectura -->
                                <div class="form-group">
                                    <label for="country_id">Country ID</label>
                                    <input
                                        type="text"
                                        class="form-control readonly-field"
                                        value="<?= htmlspecialchars($country->country_id) ?>"
                                        readonly>
                                    <small class="form-text text-muted">Country ID cannot be modified</small>
                                </div>

                                <div class="form-group">
                                    <label for="country_name">Country Name *</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="country_name"
                                        name="country_name"
                                        value="<?= htmlspecialchars($country->country_name) ?>"
                                        required
                                        maxlength="40">
                                    <small class="form-text text-muted">
                                        Full country name (max 40 characters)
                                    </small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <!-- Select de regiones -->
                                <div class="form-group">
                                    <label for="region_id">Region *</label>
                                    <select
                                        class="form-control"
                                        id="region_id"
                                        name="region_id"
                                        required>
                                        <option value="">Select a Region...</option>
                                        <?php foreach ($regions as $region): ?>
                                            <option
                                                value="<?= htmlspecialchars($region->region_id) ?>"
                                                <?= $country->region_id == $region->region_id ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($region->region_name) ?>
                                                (ID: <?= htmlspecialchars($region->region_id) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <small class="form-text text-muted">
                                        Select the region for this country
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Update Country</button>
                            <a href="countries_list.php" class="btn btn-back btn-lg">
                                <i class="fa fa-arrow-left"></i> Back to List
                            </a>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
