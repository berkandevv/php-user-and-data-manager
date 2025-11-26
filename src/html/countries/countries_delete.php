<?php
require_once __DIR__ . '/../../../vendor/autoload.php';
require_once __DIR__ . '/../../includes/header.php';

use models\Country;

try {
    $id = strtoupper(trim((string)$_GET['id'])); // Normalizamos
    $country = new Country(country_id: $id);
    $country->destroy();
    header('Location: countries_list.php?message=Country+deleted+successfully');
    exit;
} catch (Exception $e) {
    header('Location: countries_list.php?error=' . urlencode($e->getMessage()));
    exit;
}
