<?php
require_once __DIR__ . '/../../../vendor/autoload.php';

use models\Region;

$pageTitle = "HR Management - Create New Region";

require_once __DIR__ . '/../../includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$isGuest) {
    try {
        $regionId   = isset($_POST['region_id']) ? (int) $_POST['region_id'] : 0;
        $regionName = trim($_POST['region_name'] ?? '');

        $region = new Region($regionId, $regionName);

        $region->save();
        $success = 'Region created successfully!';
        // Limpiar formulario tras éxito
        $_POST = [];
    } catch (Exception $e) {
        $error = 'Error creating region: ' . $e->getMessage();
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
                <h4 class="mb-0">Region Information</h4>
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
                                    <label for="region_id">Region ID *</label>
                                    <input
                                        type="number"
                                        class="form-control"
                                        id="region_id"
                                        name="region_id"
                                        required
                                        min="1"
                                        value="<?= htmlspecialchars($_POST['region_id'] ?? '') ?>">
                                    <small class="form-text text-muted">Unique region identifier</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="region_name">Region Name *</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="region_name"
                                        name="region_name"
                                        required
                                        maxlength="25"
                                        value="<?= htmlspecialchars($_POST['region_name'] ?? '') ?>">
                                    <small class="form-text text-muted">Full region name</small>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Create Region</button>
                            <a href="regions_list.php" class="btn btn-back btn-lg">
                                <i class="fa fa-arrow-left"></i> Back to List
                            </a>
                        </div>
                    </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
