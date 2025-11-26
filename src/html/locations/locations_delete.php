<?php
require_once __DIR__ . '/../../../vendor/autoload.php';
require_once __DIR__ . '/../../includes/header.php';

use models\Location;

try {
    $location = new Location(location_id: (int)$_GET['id']);
    $location->destroy();
    header('Location: locations_list.php?message=Location+deleted+successfully');
    exit;
} catch (Exception $e) {
    header('Location: locations_list.php?error=' . urlencode($e->getMessage()));
    exit;
}
