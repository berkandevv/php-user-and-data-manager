<?php
require_once __DIR__ . '/../../../vendor/autoload.php';
require_once __DIR__ . '/../../includes/header.php';

use models\Customer;

try {
    $customer = new Customer(customer_id: (int)$_GET['id']);
    $customer->destroy();
    header('Location: customers_list.php?message=Customer+deleted+successfully');
    exit;
} catch (Exception $e) {
    header('Location: customers_list.php?error=' . urlencode($e->getMessage()));
    exit;
}
