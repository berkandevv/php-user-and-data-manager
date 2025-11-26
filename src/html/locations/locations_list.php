<?php
require_once __DIR__ . '/../../../vendor/autoload.php';

use models\Location;

$pageTitle = "HR Management - Locations";

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>

<div id="content">
    <div id="section">
        <div class="container mt-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2>Locations List</h2>
                <?php if (!$isGuest): ?>
                    <a href="locations_create.php" class="btn btn-success">New Location</a>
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
                $locations = Location::all();

                if (empty($locations)) {
                    echo '<div class="alert alert-info">No locations found.</div>';
                } else {
            ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover table-sm align-middle">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Location ID</th>
                                    <th>Street Address</th>
                                    <th>City</th>
                                    <th>State/Province</th>
                                    <th>Postal Code</th>
                                    <th>Country ID</th>
                                    <th class="text-right text-nowrap">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($locations as $location): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($location->location_id) ?></td>
                                        <td><?= htmlspecialchars($location->street_address ?? 'N/A') ?></td>
                                        <td><?= htmlspecialchars($location->city ?? 'N/A') ?></td>
                                        <td><?= htmlspecialchars($location->state_province ?? 'N/A') ?></td>
                                        <td><?= htmlspecialchars($location->postal_code ?? 'N/A') ?></td>
                                        <td><?= htmlspecialchars($location->country_id ?? 'N/A') ?></td>
                                        <td class="text-right text-nowrap">
                                            <?php if (!$isGuest): ?>
                                                <a href="locations_update.php?id=<?= (int)$location->location_id ?>"
                                                    class="btn btn-warning btn-sm px-3 mr-2" title="Edit">
                                                    <i class="fa fa-edit mr-1"></i> Edit
                                                </a>
                                                <a href="locations_delete.php?id=<?= (int)$location->location_id ?>"
                                                    class="btn btn-danger btn-sm px-3" title="Delete"
                                                    onclick="return confirm('¿Está seguro de eliminar esta ubicación?')">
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
