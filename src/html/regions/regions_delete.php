<?php
require_once __DIR__ . '/../../../vendor/autoload.php';
require_once __DIR__ . '/../../includes/header.php';

use models\Region;

try {
    $region = new Region(region_id: (int)$_GET['id']);
    $region->destroy();
    header('Location: regions_list.php?message=Region+deleted+successfully');
    exit;
} catch (Exception $e) {
    header('Location: regions_list.php?error=' . urlencode($e->getMessage()));
    exit;
}
