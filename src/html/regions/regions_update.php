<?php
require_once __DIR__ . '/../../../vendor/autoload.php';

use models\Region;

$pageTitle = "HR Management - Edit Region";
require_once __DIR__ . '/../../includes/header.php';

$error = '';
$success = '';
$region = null;

// Obtener región por ID
if (isset($_GET['id'])) {
    try {
        $regions = Region::all();
        foreach ($regions as $reg) {
            if ($reg->region_id == $_GET['id']) {
                $region = $reg;
                break;
            }
        }

        if (!$region) {
            $error = 'Region not found';
        }
    } catch (Exception $e) {
        $error = 'Error loading region: ' . $e->getMessage();
    }
}

if (!$region && !$error) {
    $error = 'Region ID not provided';
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $region) {
    try {
        $region->region_name = $_POST['region_name'];

        $region->save();
        $success = 'Region updated successfully!';
    } catch (Exception $e) {
        $error = 'Error updating region: ' . $e->getMessage();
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
                <h4 class="mb-0">Edit Region Information</h4>
            </div>
            <div class="card-body">
                <?php if ($error && !$region): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <div class="text-center">
                        <a href="regions_list.php" class="btn btn-back btn-lg">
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

                    <?php if ($region): ?>
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Region ID</label>
                                        <input type="text" class="form-control readonly-field"
                                            value="<?= htmlspecialchars($region->region_id) ?>" readonly>
                                        <small class="form-text text-muted">Region ID cannot be modified</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="region_name">Region Name *</label>
                                        <input type="text" class="form-control" id="region_name"
                                            name="region_name"
                                            value="<?= htmlspecialchars($region->region_name) ?>"
                                            required maxlength="25">
                                        <small class="form-text text-muted">Full region name</small>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-4">
                                <button type="submit"
                                    class="btn btn-primary btn-lg">Update Region</button>
                                <a href="regions_list.php" class="btn btn-back btn-lg">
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
