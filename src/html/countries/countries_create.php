<?php
require_once __DIR__ . '/../../../vendor/autoload.php';

use models\Country;
use models\Region;

$pageTitle = "HR Management - Create New Country";

require_once __DIR__ . '/../../includes/header.php';

$error = '';
$success = '';

// Obtener regiones
try {
    $regions = Region::all();
} catch (Exception $e) {
    $regions = [];
    $error = 'Error loading regions: ' . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Normalizar y validar datos
        $countryId   = strtoupper(trim($_POST['country_id']));
        $countryName = trim($_POST['country_name']);
        $regionId    = (int) $_POST['region_id'];

        $country = new Country(
            $countryId,
            $countryName,
            $regionId
        );

        $country->save();
        $success = 'Country created successfully!';
        // Limpiar el formulario después del éxito
        $_POST = [];

    } catch (Exception $e) {
        $error = 'Error creating country: ' . $e->getMessage();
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
                <h4 class="mb-0">Country Information</h4>
            </div>
            <div class="card-body">

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>

                <?php if ($isGuest ?? false): ?>
                    <div class="alert alert-warning text-center">
                        Guests have read-only access. Creating new countries is not allowed.
                    </div>
                    <div class="text-center mt-3">
                        <a href="countries_list.php" class="btn btn-back">Back to List</a>
                    </div>
                <?php else: ?>

                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="country_id">Country ID *</label>
                                    <input type="text" class="form-control" id="country_id" name="country_id"
                                        value="<?= htmlspecialchars($_POST['country_id'] ?? '') ?>"
                                        required maxlength="2" pattern="[A-Z]{2}"
                                        title="2 uppercase letters (e.g., US, UK, ES)">
                                    <small class="form-text text-muted">2-character country code</small>
                                </div>

                                <div class="form-group">
                                    <label for="country_name">Country Name *</label>
                                    <input type="text" class="form-control" id="country_name" name="country_name"
                                        value="<?= htmlspecialchars($_POST['country_name'] ?? '') ?>"
                                        required maxlength="40">
                                    <small class="form-text text-muted">Full country name</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="region_id">Region *</label>
                                    <select class="form-control" id="region_id" name="region_id" required>
                                        <option value="">Select a Region...</option>

                                        <?php foreach ($regions as $region): ?>
                                            <option value="<?= htmlspecialchars($region->region_id) ?>"
                                                <?= (!empty($_POST['region_id']) && $_POST['region_id'] == $region->region_id) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($region->region_name) ?>
                                                (ID: <?= htmlspecialchars($region->region_id) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <small class="form-text text-muted">Choose the corresponding region</small>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Create Country</button>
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
